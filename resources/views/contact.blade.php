@php($fr = app()->getLocale() === 'fr')
<x-layout :title="$fr ? 'Contact et WhatsApp, cours d\'anglais à Lomé' : __('Nous contacter')" narrow :description="$fr ? 'Contactez '.config('platform.name').' : bureau à Lomé, horaires, téléphones et WhatsApp pour vos questions sur les cours d\'anglais en ligne et le paiement.' : __('Contactez :platform : horaires, téléphones et WhatsApp pour vos questions sur votre compte, un paiement ou une séance.', ['platform' => config('platform.name')])">
    <div class="auth-head rise">
        <span class="icon-bubble"><x-icon name="bubble" /></span>
        <h1>{{ __('Nous contacter') }}</h1>
        <p>{{ __('Une question sur votre compte, un paiement ou une séance ? Écrivez-nous ou appelez-nous.') }}</p>
    </div>

    {{-- L'action d'abord : écrire sur WhatsApp, puis les coordonnées. --}}
    @if ($contact['whatsapp'])
        <a class="btn btn-whatsapp btn-block btn-lg contact-whatsapp rise" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Écrire sur WhatsApp') }}</a>
    @endif

    <x-social-links class="contact-social rise" />

    {{-- Un visage derrière le numéro : le fondateur (photo et nom de la configuration, rien d'inventé). --}}
    @if (\App\Support\Partner::active())
        <div class="contact-founder rise">
            @if (\App\Support\Partner::photoUrl())
                <img src="{{ \App\Support\Partner::photoUrl() }}" width="56" height="56" alt="">
            @endif
            <p><strong>{{ __(':name vous répond', ['name' => \App\Support\Partner::firstName()]) }}</strong>
                <span>{{ \App\Support\Partner::name() }}, {{ \App\Support\Partner::role() }}</span></p>
        </div>
    @elseif ($founderPhoto = \App\Support\Founder::photoUrl())
        <div class="contact-founder rise">
            <img src="{{ $founderPhoto }}" width="56" height="56" alt="">
            <p><strong>{{ __(':name vous répond', ['name' => \Illuminate\Support\Str::before(config('platform.founder.name'), ' ')]) }}</strong>
                <span>{{ config('platform.founder.name') }}, {{ __(':role de :platform', ['role' => __(mb_strtolower((string) config('platform.founder.role'))), 'platform' => config('platform.name')]) }}</span></p>
        </div>
    @endif

    <section class="card rise" style="--i: 1">
        <ul class="contact-list">
            @if ($contact['address'])
                <li><span class="icon-bubble"><x-icon name="pin" /></span><div><strong>{{ __('Bureau') }}</strong>{{ $contact['address'] }}</div></li>
            @endif
            <li><span class="icon-bubble"><x-icon name="clock" /></span><div><strong>{{ __('Horaires') }}</strong>{{ __($contact['hours']) }}</div></li>
            @if ($contact['phones'])
                <li><span class="icon-bubble"><x-icon name="phone" /></span>
                    <div>
                        <strong>{{ __('Téléphones') }}</strong>
                        @foreach ($contact['phones'] as $phone)
                            <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>@if (! $loop->last)<br>@endif
                        @endforeach
                    </div>
                </li>
            @endif
            @if ($contact['email'])
                <li><span class="icon-bubble"><x-icon name="mail" /></span><div><strong>E-mail</strong><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></div></li>
            @endif
        </ul>

    </section>
</x-layout>
