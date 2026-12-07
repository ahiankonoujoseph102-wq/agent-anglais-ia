{{-- Icônes du site (onglet, résultats de Google, écran d'accueil) : la bulle de Talkami sur fond blanc uni, carrées,
     tailles multiples de 48 pixels, adresses fixes (tools/brand/prepare-logos.py). --}}
@php($icons = config('platform.brand.icons', 'icons'))
<link rel="icon" href="{{ asset(config('platform.brand.favicon', 'favicon.ico')) }}" sizes="16x16 32x32 48x48">
<link rel="icon" href="{{ asset($icons.'/favicon-48.png') }}" type="image/png" sizes="48x48">
<link rel="icon" href="{{ asset($icons.'/favicon-96.png') }}" type="image/png" sizes="96x96">
<link rel="icon" href="{{ asset($icons.'/favicon-192.png') }}" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="{{ asset($icons.'/apple-touch-icon.png') }}" sizes="180x180">
