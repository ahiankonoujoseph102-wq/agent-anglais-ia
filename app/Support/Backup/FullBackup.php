<?php

namespace App\Support\Backup;

use App\Mail\FullBackupMail;
use App\Models\Setting;
use App\Support\Admin\AdminRecovery;
use App\Support\Alerts\Redact;
use App\Support\PrivateStorage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;
use ZipArchive;

/**
 * Sauvegarde COMPLÈTE avant un changement d'hébergeur (Laravel Cloud → Hostinger, novembre 2026).
 *
 * Une seule archive ZIP, gardée sur le disque privé (backups/sauvegarde-complete-….zip) :
 *  - base-de-donnees.sql : structure (MySQL : SHOW CREATE TABLE) et données de toutes les tables,
 *    à importer telle quelle dans une base vide (phpMyAdmin de Hostinger) ; sessions et cache :
 *    structure seulement ;
 *  - fichiers/… : les fichiers privés (captures de paiement, attestations, « Mes cours », documents de
 *    révision, messages vocaux…), sauf les vidéos (refaites par GitHub) et les fichiers trop lourds ;
 *  - LISEZ-MOI.txt : comment remettre le tout.
 *
 * Lancée UNE fois toute seule par le planificateur (app:export-backup --once), puis un e-mail donne le
 * lien de téléchargement (page de l'administration, connexion demandée : jamais un lien public).
 */
final class FullBackup
{
    public const DONE_KEY = 'backup.full.last';

    private const ATTEMPTS_KEY = 'backup.full.attempts';

    /** Tables dont seule la structure est utile. */
    private const STRUCTURE_ONLY = ['sessions', 'cache', 'cache_locks', 'jobs'];

    /** Dossiers du disque privé laissés de côté : vidéos lourdes, refaites par GitHub. */
    public const SKIPPED_PREFIXES = ['videos/', 'presentations/', 'catalogue/', 'backups/sauvegarde-complete-'];

    public const MAX_FILE_BYTES = 50 * 1024 * 1024;

    /**
     * Dernière sauvegarde réussie : ['path', 'at', 'bytes', 'tables', 'rows', 'files', 'skipped', 'mail'] ou null.
     *
     * @return array<string, mixed>|null
     */
    public static function last(): ?array
    {
        $value = Setting::get(self::DONE_KEY);
        $data = $value ? json_decode($value, true) : null;

        return is_array($data) ? $data : null;
    }

    /**
     * Mode automatique : rien si une sauvegarde existe déjà, 5 essais au plus.
     *
     * @return array{0: bool, 1: string}
     */
    public static function runOnce(): array
    {
        if (self::last() !== null) {
            return [true, 'Sauvegarde déjà faite : rien à refaire.'];
        }

        $attempts = (int) Cache::get(self::ATTEMPTS_KEY, 0);

        if ($attempts >= 5) {
            return [false, 'Cinq essais ratés : lancez « php artisan app:export-backup » pour réessayer.'];
        }

        Cache::put(self::ATTEMPTS_KEY, $attempts + 1, now()->addDays(30));

        return self::run();
    }

    /**
     * @return array{0: bool, 1: string}
     */
    public static function run(bool $mail = true): array
    {
        @set_time_limit(0);

        $work = storage_path('framework/backup-'.bin2hex(random_bytes(6)));
        $zipPath = $work.'.zip';

        try {
            if (! is_dir($work) && ! mkdir($work, 0700, true)) {
                throw new RuntimeException('dossier de travail impossible à créer');
            }

            $zip = new ZipArchive;

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('archive impossible à créer');
            }

            [$tables, $rows] = self::dumpDatabase($work.'/base-de-donnees.sql');
            $zip->addFile($work.'/base-de-donnees.sql', 'base-de-donnees.sql');

            [$files, $skipped] = self::copyFiles($zip, $work);

            $zip->addFromString('LISEZ-MOI.txt', self::readme($tables, $rows, $files, $skipped));

            if (! $zip->close()) {
                throw new RuntimeException('archive impossible à terminer');
            }

            $name = 'backups/sauvegarde-complete-'.now()->format('Y-m-d-Hi').'.zip';
            $stream = fopen($zipPath, 'rb');

            if ($stream === false || ! PrivateStorage::disk()->writeStream($name, $stream)) {
                throw new RuntimeException('archive impossible à déposer sur le disque privé');
            }

            if (is_resource($stream)) {
                fclose($stream);
            }

            $info = [
                'path' => $name,
                'at' => now()->toIso8601String(),
                'bytes' => (int) filesize($zipPath),
                'tables' => $tables,
                'rows' => $rows,
                'files' => $files,
                'skipped' => $skipped,
                'mail' => null,
            ];

            if ($mail) {
                $info['mail'] = self::mail($info);
            }

            Setting::put(self::DONE_KEY, (string) json_encode($info));

            return [true, sprintf(
                'Sauvegarde prête : %s (%s). %d tables, %d lignes, %d fichiers ; %d fichiers laissés de côté (vidéos). %s',
                $name,
                self::size($info['bytes']),
                $tables,
                $rows,
                $files,
                $skipped,
                $info['mail'] ?? 'Aucun e-mail demandé.'
            )];
        } catch (Throwable $e) {
            Log::warning('Sauvegarde complète en échec.', ['raison' => Redact::reason($e->getMessage())]);

            return [false, 'Sauvegarde impossible : '.Redact::reason($e->getMessage())];
        } finally {
            self::clean($work);
            @unlink($zipPath);
        }
    }

    public static function size(int $bytes): string
    {
        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 1, ',', ' ').' mégaoctets'
            : max(1, (int) round($bytes / 1024)).' kilooctets';
    }

    /**
     * @return array{0: int, 1: int} tables, lignes
     */
    private static function dumpDatabase(string $file): array
    {
        $out = fopen($file, 'wb');

        if ($out === false) {
            throw new RuntimeException('fichier de la base impossible à écrire');
        }

        $connection = DB::connection();
        $pdo = $connection->getPdo();
        $mysql = in_array($connection->getDriverName(), ['mysql', 'mariadb'], true);

        fwrite($out, '-- Sauvegarde complète de '.config('platform.name').' du '.now()->format('d/m/Y H:i')."\n");
        fwrite($out, "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n");

        $tables = collect(Schema::getTables())->pluck('name')->sort()->values();
        $rows = 0;

        foreach ($tables as $table) {
            $quoted = '`'.str_replace('`', '``', $table).'`';

            if ($mysql) {
                $create = (array) DB::selectOne('SHOW CREATE TABLE '.$quoted);
                $sql = $create['Create Table'] ?? array_values($create)[1] ?? null;

                if ($sql) {
                    fwrite($out, "DROP TABLE IF EXISTS {$quoted};\n{$sql};\n\n");
                }
            }

            if (in_array($table, self::STRUCTURE_ONLY, true)) {
                continue;
            }

            $columns = null;

            foreach (DB::table($table)->cursor() as $row) {
                $row = (array) $row;
                $columns ??= '('.implode(', ', array_map(fn ($c) => '`'.str_replace('`', '``', $c).'`', array_keys($row))).')';

                $values = array_map(fn ($value) => match (true) {
                    $value === null => 'NULL',
                    is_bool($value) => $value ? '1' : '0',
                    is_int($value), is_float($value) => (string) $value,
                    default => $pdo->quote((string) $value),
                }, array_values($row));

                fwrite($out, "INSERT INTO {$quoted} {$columns} VALUES (".implode(', ', $values).");\n");
                $rows++;
            }

            fwrite($out, "\n");
        }

        fwrite($out, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($out);

        return [$tables->count(), $rows];
    }

    /**
     * @return array{0: int, 1: int} fichiers copiés, fichiers laissés de côté
     */
    private static function copyFiles(ZipArchive $zip, string $work): array
    {
        $disk = PrivateStorage::disk();
        $copied = 0;
        $skipped = 0;

        foreach ($disk->allFiles() as $index => $path) {
            if (str_starts_with($path, '.') || collect(self::SKIPPED_PREFIXES)->contains(fn ($prefix) => str_starts_with($path, $prefix))) {
                $skipped++;

                continue;
            }

            try {
                if ($disk->size($path) > self::MAX_FILE_BYTES) {
                    $skipped++;

                    continue;
                }

                $local = $work.'/f'.$index;
                $in = $disk->readStream($path);
                $target = fopen($local, 'wb');

                if (! is_resource($in) || $target === false) {
                    $skipped++;

                    continue;
                }

                stream_copy_to_stream($in, $target);
                fclose($in);
                fclose($target);

                $zip->addFile($local, 'fichiers/'.$path);
                $copied++;
            } catch (Throwable) {
                $skipped++;
            }
        }

        return [$copied, $skipped];
    }

    /**
     * @param  array<string, mixed>  $info
     */
    private static function mail(array $info): string
    {
        $address = (string) config('admin.recovery.email');

        if (! filter_var($address, FILTER_VALIDATE_EMAIL)) {
            return 'Aucune adresse e-mail (ADMIN_RECOVERY_EMAIL) : téléchargez-la depuis l\'administration.';
        }

        if (! AdminRecovery::mailReady()) {
            return 'L\'envoi des e-mails n\'est pas réglé : téléchargez-la depuis l\'administration.';
        }

        try {
            Mail::to($address)->send(new FullBackupMail($info, route('admin.backup.download')));
        } catch (Throwable $e) {
            return 'E-mail impossible ('.Redact::reason($e->getMessage()).') : téléchargez-la depuis l\'administration.';
        }

        return 'Lien envoyé à '.AdminRecovery::mask($address).'.';
    }

    private static function readme(int $tables, int $rows, int $files, int $skipped): string
    {
        $platform = config('platform.name');
        $date = now()->format('d/m/Y à H:i');

        return <<<TXT
        Sauvegarde complète de {$platform}, faite le {$date}

        Contenu
        - base-de-donnees.sql : {$tables} tables, {$rows} lignes (comptes, paiements, évaluations, programmes,
          séances, avis, ambassadeurs, réglages…). Structure et données.
        - fichiers/ : {$files} fichiers privés (captures de paiement, attestations, Mes cours, documents de
          révision, messages vocaux…). {$skipped} fichiers laissés de côté (vidéos, refaites par GitHub).

        Remettre le site (Hostinger)
        1. Créer une base MySQL vide, puis importer base-de-donnees.sql (phpMyAdmin, onglet « Importer »).
           Ne pas lancer « php artisan migrate:fresh » ensuite : la base est déjà complète.
        2. Copier le contenu du dossier fichiers/ dans storage/app/private/ du site.
        3. Garder la même APP_KEY qu'avant si possible (sinon, chacun se reconnecte : rien n'est perdu).

        Ce fichier contient des données personnelles (numéros, captures de paiement) : ne le partagez avec personne.
        TXT;
    }

    private static function clean(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        foreach (glob($dir.'/*') ?: [] as $file) {
            @unlink($file);
        }

        @rmdir($dir);
    }
}
