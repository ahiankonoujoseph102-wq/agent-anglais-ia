<?php

namespace App\Support;

/**
 * Partenaire d'une édition partenaire (config/platform.php → partner, PLATFORM_EDITION=partner) : présentée sur
 * l'accueil, « À propos », Contact et le Club des abonnés. Le fondateur (App\Support\Founder) ne change pas.
 */
class Partner
{
    public static function active(): bool
    {
        return config('platform.edition') === 'partner' && filled(config('platform.partner.name'));
    }

    public static function name(): string
    {
        return (string) config('platform.partner.name');
    }

    public static function firstName(): string
    {
        return (string) (config('platform.partner.first_name') ?: Greeting::firstName(self::name()));
    }

    /** « fondatrice de MUTOVOX » dans la langue du site. */
    public static function role(): string
    {
        return __(':role de :platform', ['role' => __((string) config('platform.partner.role')), 'platform' => config('platform.name')]);
    }

    public static function headline(): string
    {
        return __((string) config('platform.partner.headline'), ['platform' => config('platform.name'), 'origin' => Founder::platform()]);
    }

    public static function bio(): ?string
    {
        $bio = trim((string) config('platform.partner.bio'));

        return $bio === '' ? null : __($bio);
    }

    public static function photoUrl(): ?string
    {
        $photo = (string) config('platform.partner.photo');

        return $photo !== '' && is_file(public_path($photo)) ? Asset::url($photo) : null;
    }

    public static function photoAlt(): string
    {
        return self::name().', '.self::role();
    }
}
