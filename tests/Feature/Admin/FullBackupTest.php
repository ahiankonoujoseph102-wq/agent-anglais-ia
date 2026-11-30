<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Mail\FullBackupMail;
use App\Models\User;
use App\Support\Backup\FullBackup;
use App\Support\PrivateStorage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class FullBackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(PrivateStorage::name());
        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => 'smtp.example.test',
            'mail.mailers.smtp.username' => 'user',
            'mail.mailers.smtp.password' => 'secret',
            'mail.from.address' => 'site@example.test',
            'admin.recovery.email' => 'fondateur@example.test',
        ]);
        Mail::fake();
    }

    public function test_the_backup_holds_the_database_and_the_private_files_but_not_the_videos(): void
    {
        $user = User::factory()->create(['name' => "Kofi O'Neil"]);
        $disk = PrivateStorage::disk();
        $disk->put('attestations/1.pdf', 'pdf');
        $disk->put('videos/2026-11-30/1/video.mp4', 'video');

        $this->artisan('app:export-backup --once')->assertSuccessful();

        $last = FullBackup::last();
        $this->assertNotNull($last);
        $this->assertSame(1, $last['files']);
        $this->assertSame(1, $last['skipped']);

        $local = tempnam(sys_get_temp_dir(), 'zip');
        file_put_contents($local, $disk->get($last['path']));
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($local));
        $sql = $zip->getFromName('base-de-donnees.sql');
        $this->assertStringContainsString('INSERT INTO `users`', $sql);
        $this->assertStringContainsString($user->phone, $sql);
        $this->assertSame('pdf', $zip->getFromName('fichiers/attestations/1.pdf'));
        $this->assertFalse($zip->getFromName('fichiers/videos/2026-11-30/1/video.mp4'));
        $this->assertNotFalse($zip->getFromName('LISEZ-MOI.txt'));
        $zip->close();
        @unlink($local);

        Mail::assertSent(FullBackupMail::class, fn ($mail) => $mail->hasTo('fondateur@example.test')
            && str_contains($mail->link, '/admin/sauvegarde-complete'));
    }

    public function test_once_does_nothing_when_a_backup_already_exists(): void
    {
        $this->artisan('app:export-backup --once')->assertSuccessful();
        $first = FullBackup::last();

        $this->artisan('app:export-backup --once')->assertSuccessful();

        $this->assertSame($first, FullBackup::last());
        Mail::assertSentCount(1);
    }

    public function test_only_the_main_administrator_can_download_it(): void
    {
        $this->artisan('app:export-backup --no-mail')->assertSuccessful();

        $this->get(route('admin.backup.download'))->assertRedirect(route('login'));

        $assistant = User::factory()->create(['role' => Role::Assistant]);
        $this->actingAs($assistant)->get(route('admin.backup.download'))->assertForbidden();

        $admin = User::factory()->create(['role' => Role::Admin]);
        $response = $this->actingAs($admin)->get(route('admin.backup.download'));
        $this->assertContains($response->getStatusCode(), [200, 302]);
    }
}
