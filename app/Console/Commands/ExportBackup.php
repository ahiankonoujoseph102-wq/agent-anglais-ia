<?php

namespace App\Console\Commands;

use App\Support\Backup\FullBackup;
use Illuminate\Console\Command;

/**
 * Sauvegarde complète (base de données et fichiers privés) dans une archive du disque privé, puis
 * e-mail avec le lien de téléchargement. --once : rien si une sauvegarde existe déjà (planificateur).
 */
class ExportBackup extends Command
{
    protected $signature = 'app:export-backup {--once : Ne rien faire si une sauvegarde complète existe déjà} {--no-mail : Ne pas envoyer d\'e-mail}';

    protected $description = 'Sauvegarde complète du site (base de données et fichiers privés) avant un changement d\'hébergeur';

    public function handle(): int
    {
        [$ok, $message] = $this->option('once')
            ? FullBackup::runOnce()
            : FullBackup::run(! $this->option('no-mail'));

        $ok ? $this->info($message) : $this->error($message);

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
