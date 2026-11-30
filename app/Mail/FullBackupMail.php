<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Sauvegarde complète prête (App\Support\Backup\FullBackup) : lien vers la page de téléchargement de
 * l'administration (connexion demandée), jamais l'archive elle-même ni un lien public.
 */
class FullBackupMail extends Mailable
{
    /**
     * @param  array<string, mixed>  $info
     */
    public function __construct(public array $info, public string $link) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: config('platform.name').' : votre sauvegarde complète est prête');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.full-backup');
    }
}
