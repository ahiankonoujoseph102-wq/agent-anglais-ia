<?php

namespace App\Listeners;

use App\Support\BrandColors;
use Illuminate\Mail\Events\MessageSending;
use Symfony\Component\Mime\Email;

/**
 * Édition partenaire : les couleurs des e-mails suivent la marque (BrandColors). Talkami : rien ne change.
 */
class ApplyBrandColorsToMail
{
    public function handle(MessageSending $event): void
    {
        $message = $event->message;
        if (! $message instanceof Email || ! config('platform.brand.colors')) {
            return;
        }

        $html = $message->getHtmlBody();
        if (is_string($html) && $html !== '') {
            $message->html(BrandColors::apply($html), $message->getHtmlCharset() ?? 'utf-8');
        }
    }
}
