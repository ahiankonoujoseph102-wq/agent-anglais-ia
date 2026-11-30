{{-- Sauvegarde complète prête (App\Mail\FullBackupMail) : une colonne, couleurs de la marque. --}}
@php
    $platform = config('platform.name');
    $size = \App\Support\Backup\FullBackup::size((int) $info['bytes']);
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Votre sauvegarde complète est prête</title>
</head>
<body style="margin:0;padding:0;background:#F4F6FB;font-family:Arial,Helvetica,sans-serif;color:#0E2A5C;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F4F6FB;">
    <tr><td align="center" style="padding:16px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:14px;overflow:hidden;">
            <tr><td style="background:#0E2A5C;padding:16px 20px;color:#ffffff;font-size:18px;font-weight:bold;border-bottom:4px solid #FF7A1A;">{{ $platform }} · Administration</td></tr>
            <tr><td style="padding:20px;">
                <h1 style="margin:0 0 8px;font-size:22px;line-height:1.3;color:#0E2A5C;">Votre sauvegarde complète est prête</h1>
                <p style="margin:0 0 12px;font-size:16px;line-height:1.5;">Tout le site est dans une seule archive de {{ $size }} : la base de données ({{ $info['tables'] }} tables, {{ $info['rows'] }} lignes) et {{ $info['files'] }} fichiers privés (captures de paiement, attestations, Mes cours…).</p>
                <p style="margin:0 0 20px;font-size:16px;line-height:1.5;">Touchez le bouton, connectez-vous avec votre compte administrateur, puis gardez le fichier en lieu sûr (Google Drive par exemple). Faites-le AVANT de supprimer l'application sur Laravel Cloud.</p>
                <a href="{{ $link }}" style="display:block;text-align:center;background:#FF7A1A;color:#0E2A5C;text-decoration:none;font-weight:bold;font-size:17px;padding:14px 18px;border-radius:12px;">Télécharger la sauvegarde</a>
                <p style="margin:20px 0 0;font-size:14px;line-height:1.5;color:#51607F;">Le fichier contient des données personnelles des élèves : ne le partagez avec personne. Le mode d'emploi pour remettre le site est dans le fichier LISEZ-MOI.txt de l'archive.</p>
            </td></tr>
        </table>
    </td></tr>
</table>
</body>
</html>
