{{-- Liens TikTok et chaîne WhatsApp de la plateforme (config/platform.php → contact), dans un nouvel onglet.
     Texte seul : aucune icône de marque, rien de plus à charger. --}}
@php
    $links = array_filter([
        __('Suivre :platform sur TikTok', ['platform' => config('platform.name')]) => config('platform.contact.tiktok'),
        __('Rejoindre la chaîne WhatsApp') => config('platform.contact.whatsapp_channel'),
    ]);
@endphp
@if ($links)
    <ul {{ $attributes->merge(['class' => 'social-links']) }} aria-label="{{ __(':platform sur les réseaux', ['platform' => config('platform.name')]) }}">
        @foreach ($links as $label => $url)
            <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $label }}<span class="sr-only"> {{ __("(s'ouvre dans un nouvel onglet)") }}</span></a></li>
        @endforeach
    </ul>
@endif
