{{--
    Site en anglais ou en allemand : équivalent en euros d'un prix en francs CFA (parité fixe : 1 euro = 655,957 francs
    CFA). Rien en français : les pages d'origine ne changent pas.
--}}
@props(['amount'])
@if (app()->getLocale() !== 'fr' && config('platform.currency') === 'FCFA')
    <span class="euro-equivalent small muted"> ({{ __('environ :amount €', ['amount' => number_format($amount / 655.957, 2, app()->getLocale() === 'de' ? ',' : '.', '')]) }})</span>
@endif
