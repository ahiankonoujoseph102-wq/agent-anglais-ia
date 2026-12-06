{{-- Langue de l'interface : « Français · English · Deutsch » (chaque nom dans sa propre langue), même page avec « ?lang= ». --}}
@props(['compact' => false])
@php($locales = \App\Support\Languages\Languages::locales())
@if (count($locales) > 1 && request()->route() !== null && ! request()->is('admin', 'admin/*'))
    <nav {{ $attributes->class(['lang-switch', 'lang-switch-compact' => $compact]) }} aria-label="{{ __('Langue du site') }}">
        @if (! $compact)
            <x-icon name="globe" />
        @endif
        @foreach ($locales as $locale)
            @php($label = $compact ? strtoupper($locale) : \App\Support\Languages\Languages::native($locale))
            @if (app()->getLocale() === $locale)
                {{-- Langue en cours : écrite, pas un lien. --}}
                <strong class="lang-current" lang="{{ $locale }}" title="{{ \App\Support\Languages\Languages::native($locale) }}">{{ $label }}</strong>
            @else
                <a href="{{ request()->route()->isFallback ? route('home', ['lang' => $locale]) : request()->fullUrlWithQuery(['lang' => $locale]) }}" hreflang="{{ $locale }}" lang="{{ $locale }}" title="{{ \App\Support\Languages\Languages::native($locale) }}">{{ $label }}</a>
            @endif
        @endforeach
    </nav>
@endif
