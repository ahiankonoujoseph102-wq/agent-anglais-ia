{{-- Formules et prix (configuration), publique : données structurées Service + Offer (App\Support\Seo::offers). --}}
@php
    use App\Support\Navigation;
    use App\Support\Seo;

    $teacher = config('avatar.model.name');
    $minutes = config('platform.assessment.max_minutes');
@endphp

@php($fr = app()->getLocale() === 'fr')
<x-layout :title="$fr ? 'Formules et prix des cours d\'anglais en ligne' : __('Formules et prix')"
          :description="($fr ? 'Prix des cours d\'anglais en ligne avec '.$teacher.' : ' : __('Prix des cours en ligne avec :teacher :', ['teacher' => $teacher]).' ').implode(', ', array_map(fn ($plan) => __($plan->name).' '.$plan->formattedPrice(), $plans)).'. '.__('Évaluation orale gratuite.')">
    <div class="auth-head rise">
        <span class="icon-bubble icon-bubble-primary"><x-icon name="wallet" /></span>
        <h1>{{ $fr ? 'Formules et prix des cours d\'anglais' : __('Formules et prix') }}</h1>
        <p>{{ __("Des formules à la semaine ou au mois, au même prix au Togo, au Bénin, au Burkina Faso et en Côte d'Ivoire.") }}</p>
    </div>

    <section class="section" aria-label="{{ __('Les formules') }}">
        <div class="plans">
            @foreach ($plans as $plan)
                {{-- Cartes compactes : les boutons « Choisir » arrivent vite, le détail est sous « Ce qui est compris ». --}}
                <x-plan-card compact :plan="$plan" :href="auth()->check() ? route('payment.create', $plan->key) : route('register')" class="reveal" style="--i: {{ $loop->index }}" />
            @endforeach
        </div>
        <p class="muted small next-step">{{ __('Chaque formule donne un temps par jour, à partager entre la séance orale et « Mes cours ». Il revient chaque jour à minuit, heure de Lomé.') }}</p>
        <x-plans-questions />
        <div class="faq plans-faq reveal" aria-label="{{ __('Quelle formule choisir ?') }}">
            <x-plan-faq />
        </div>
        <x-teacher-lineup compact class="plans-teachers reveal" />
        @if ($fr)
            <p class="muted small">Pour les francophones de tous les pays, en anglais américain, compris partout dans le monde.</p>
        @endif
    </section>

    <section class="section" aria-labelledby="formules-gratuit">
        <div class="cta-band reveal">
            <h2 id="formules-gratuit">{{ __("D'abord, une évaluation gratuite") }}</h2>
            <p>{{ __(":minutes minutes à l'oral avec :teacher pour connaître votre niveau, de A1 à C2, puis une mini-leçon et vos questions (:total minutes au plus en tout). Une seule par compte, sans paiement.", ['minutes' => $minutes, 'teacher' => $teacher, 'total' => \App\Models\Assessment::totalMinutes()]) }}</p>
            <div class="cta-actions">
                <a class="btn btn-accent btn-lg" href="{{ Navigation::assessmentUrl() }}"><x-icon name="mic" /> {{ __('Passer mon évaluation gratuite') }}</a>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="formules-paiement">
        <div class="section-head reveal">
            <span class="eyebrow">Mobile Money</span>
            <h2 id="formules-paiement">{{ __('Payer depuis votre pays') }}</h2>
            <p class="muted">{{ __("Vous envoyez le montant exact au numéro affiché, puis la capture d'écran de la confirmation.") }}</p>
        </div>
        @if ($fr)
            <x-country-links :pages="$countryPages" />
        @else
            <p>{{ __("Mobile Money au Togo, au Burkina Faso, au Bénin et en Côte d'Ivoire.") }}</p>
        @endif
        <p class="muted small next-step">{{ __("Dans les autres pays, le paiement en ligne n'est pas encore disponible : après votre inscription et votre évaluation gratuite, notre équipe vous explique sur WhatsApp comment vous abonner. Les prix restent en francs CFA.") }}</p>
    </section>

    @push('head')
        {!! Seo::jsonLd(Seo::offers()) !!}
    @endpush
</x-layout>
