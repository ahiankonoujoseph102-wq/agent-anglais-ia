<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Backup\FullBackup;
use App\Support\PrivateStorage;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Téléchargement de la sauvegarde complète (administrateur principal seulement : hors de
 * AdminAccess::ASSISTANT_ROUTES). Bucket : adresse signée d'une heure ; sinon, envoi direct.
 */
class BackupController extends Controller
{
    public function download(): Response
    {
        $last = FullBackup::last();
        $disk = PrivateStorage::disk();

        abort_if($last === null || ! $disk->exists($last['path']), 404);

        $name = basename($last['path']);

        try {
            return redirect()->away($disk->temporaryUrl($last['path'], now()->addHour(), [
                'ResponseContentDisposition' => 'attachment; filename="'.$name.'"',
            ]));
        } catch (Throwable) {
            return $disk->download($last['path'], $name, ['Cache-Control' => 'no-store']);
        }
    }
}
