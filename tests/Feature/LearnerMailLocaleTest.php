<?php

namespace Tests\Feature;

use App\Enums\Level;
use App\Mail\FollowUpMail;
use App\Mail\LessonReminderMail;
use App\Models\LearnerMail;
use App\Models\LearnerReminder;
use App\Models\Subscription;
use App\Models\User;
use App\Support\Languages\Languages;
use App\Support\Reminders\FollowUps;
use App\Support\Reminders\LessonReminders;
use App\Support\Teachers\Teachers;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * E-mails et notifications envoyés hors d'une page (rappels, relances, bilans) : dans la langue du site de l'élève.
 * Le français de la paire d'origine (interface française, anglais appris) ne change pas.
 */
class LearnerMailLocaleTest extends TestCase
{
    use RefreshDatabase;

    private function learner(string $locale, string $target): User
    {
        $user = User::factory()->level(Level::A2)->create([
            'name' => 'Afi Mensah', 'email' => $locale.'-afi@example.test', 'country' => 'TG', 'locale' => $locale, 'target_language' => $target,
        ]);
        Subscription::factory()->for($user)->forPlan('essentiel')->create(['ends_at' => now()->addDay()]);

        return $user->fresh();
    }

    public function test_a_renewal_reminder_is_written_in_the_language_of_the_learner(): void
    {
        $english = $this->learner('en', 'fr');
        $html = html_entity_decode((new LessonReminderMail($english, Teachers::forUser($english), LearnerReminder::RENEW, ''))->render(), ENT_QUOTES);

        $this->assertStringContainsString('<html lang="en">', $html);
        $this->assertStringContainsString('Hello Afi,', $html);
        $this->assertStringContainsString('Renew my subscription', $html);
        $this->assertStringNotContainsString('Renouveler mon abonnement', $html);

        $german = $this->learner('de', 'en');
        $message = Languages::withLocaleOf($german, fn () => LessonReminders::message(LearnerReminder::RENEW, Teachers::forUser($german), '', $german));
        $this->assertSame('Ihr Abonnement endet morgen', $message['title']);
        $this->assertSame('fr', app()->getLocale(), 'La langue du serveur revient à la normale après l\'envoi.');
    }

    public function test_the_original_pair_keeps_its_french_text(): void
    {
        $french = $this->learner('fr', 'en');
        $message = Languages::withLocaleOf($french, fn () => LessonReminders::message(LearnerReminder::SOON, Teachers::forUser($french), '18 heures', $french));

        $this->assertStringContainsString('Votre séance d\'anglais commence dans', $message['body']);
    }

    public function test_a_follow_up_mail_goes_out_in_german(): void
    {
        $german = User::factory()->create(['name' => 'Kofi', 'email' => 'kofi@example.test', 'country' => 'TG', 'locale' => 'de', 'target_language' => 'en']);
        $content = Languages::withLocaleOf($german, fn () => FollowUps::content(LearnerMail::NO_ASSESSMENT, $german));

        $this->assertNotNull($content);
        $this->assertSame('Ihr kostenloser mündlicher Einstufungstest wartet auf Sie', $content['subject']);

        $mail = new FollowUpMail($german, $content + ['label' => 'test'], FollowUps::stopUrl($german));
        $html = html_entity_decode($mail->render(), ENT_QUOTES);
        $this->assertStringContainsString('Diese E-Mails nicht mehr erhalten', $html);
        $this->assertStringContainsString('<html lang="de">', $html);
    }
}
