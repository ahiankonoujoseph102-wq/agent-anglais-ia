{{-- Club des abonnés : groupe WhatsApp réservé aux abonnés payants actifs (App\Support\SubscribersClub). --}}
@props(['user' => auth()->user()])
@php
    $clubLink = \App\Support\SubscribersClub::linkFor($user);
@endphp
@if ($clubLink)
    <section {{ $attributes->merge(['class' => 'card club-invite']) }} id="club-des-abonnes" aria-labelledby="club-title">
        <div class="card-title"><span class="icon-bubble icon-bubble-accent"><x-icon name="users" /></span><h2 id="club-title">{{ __('Club des abonnés :platform', ['platform' => config('platform.name')]) }}</h2></div>
        <p>{{ __("Le groupe WhatsApp réservé à nos abonnés : on pratique l'anglais ensemble.") }}</p>
        <a class="btn btn-whatsapp btn-block" href="{{ $clubLink }}" target="_blank" rel="noopener noreferrer"><x-icon name="whatsapp" /> {{ __('Rejoindre le Club des abonnés') }}</a>
        <details class="club-more">
            <summary>{{ __('Le mot de :name', ['name' => \App\Support\Partner::active() ? \App\Support\Partner::name() : config('platform.founder.name')]) }}</summary>
            <p>{{ __("Merci d'avoir choisi :platform pour apprendre l'anglais 🙏🇺🇸", ['platform' => config('platform.name')]) }}</p>
            <p>{{ __("J'ai créé un groupe WhatsApp réservé uniquement à nos abonnés : le Club des abonnés :platform.", ['platform' => config('platform.name')]) }}</p>
            <p>{{ __('Dans ce groupe :') }}</p>
            <ul class="club-list">
                <li>✅ {{ __("on pratique l'anglais ensemble ;") }}</li>
                <li>✅ {{ __('on partage nos progrès avec :teachers ;', ['teachers' => \App\Support\Teachers\Teachers::names(' '.__('et').' ')]) }}</li>
                <li>✅ {{ __('vous recevez en premier les nouveautés et les astuces pour progresser plus vite.') }}</li>
            </ul>
            <p class="muted small club-signature">{{ \App\Support\Partner::active() ? \App\Support\Partner::name().', '.\App\Support\Partner::role() : __('Coach :name, fondateur de :platform', ['name' => config('platform.founder.name'), 'platform' => config('platform.name')]) }}</p>
        </details>
    </section>
@endif
