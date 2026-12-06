<x-layout title="Choisir ma formule">
    @include('payment.steps', ['current' => 1])

    <div class="step-panel">
        <div class="page-head">
            <h1>{{ __('Choisissez votre formule') }}</h1>
            @if ($subscription && auth()->user()->canPayOnline())
                {{-- Renouvellement : une seule phrase courte (à la place de l'encadré), pour que « Choisir … » reste visible sans défiler. --}}
                <p class="muted">{{ __("Votre formule :plan est valable jusqu'au :date. Le renouvellement commencera à cette date.", ['plan' => __($subscription->plan_name), 'date' => \App\Support\Dates::day($subscription->ends_at)]) }}</p>
            @elseif (auth()->user()->canPayOnline())
                {{-- Une phrase : le détail du paiement est sous les formules (liste juste en dessous). --}}
                <p class="muted">{{ __("Payez par Mobile Money, puis envoyez la capture d'écran de la confirmation.") }}</p>
            @else
                {{-- Pays sans paiement en ligne : l'équipe explique l'abonnement sur WhatsApp (bouton sur la page suivante). --}}
                <p class="muted">
                    {{ __("Choisissez votre formule : le paiement en ligne n'est pas encore disponible dans votre pays (:country), nous vous expliquons ensuite sur WhatsApp comment vous abonner. Les prix sont en francs CFA.", ['country' => \App\Support\Countries::localName(auth()->user()->countryCode())]) }}
                </p>
            @endif
        </div>

        @if ($rejected)
            <div class="alert alert-error" role="alert">
                <x-icon name="alert" />
                <div>
                    <strong>{{ __("Nous n'avons pas pu valider votre dernier paiement.") }}</strong><br>
                    @if ($rejected->rejection_reason)
                        {{ __('Motif :') }} {{ $rejected->rejection_reason }}<br>
                    @endif
                    {{ __('Écrivez-nous sur WhatsApp : nous regarderons ensemble. Vous pouvez aussi envoyer un nouveau paiement.') }}
                </div>
            </div>
            @if ($whatsappUrl)
                <a class="btn btn-whatsapp btn-block" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Écrire sur WhatsApp') }}</a>
            @endif
        @endif

        @if ($subscription && ! auth()->user()->canPayOnline())
            <div class="alert alert-info">
                <x-icon name="info" />
                <div>
                    {{ __("Votre formule :plan est valable jusqu'au :date. Le renouvellement commencera à cette date.", ['plan' => __($subscription->plan_name), 'date' => \App\Support\Dates::day($subscription->ends_at)]) }}
                </div>
            </div>
        @endif

        <div class="plans">
            @foreach ($plans as $plan)
                {{-- Cartes compactes : les trois boutons « Choisir » arrivent vite, le détail est sous « Ce qui est compris ». --}}
                <x-plan-card compact :plan="$plan" :href="route('payment.create', $plan->key)" heading="h2" :current="$subscription?->plan === $plan->key" />
            @endforeach
        </div>
        <x-plans-questions />

        <ul class="check-list next-step" aria-label="{{ __('Comment se passe le paiement') }}">
            <li><x-icon name="check-circle" /> {{ __('Paiement par Mobile Money depuis votre téléphone') }}{{ $countries ? ' ('.implode(', ', $countries).')' : '' }}.</li>
            <li><x-icon name="check-circle" /> {{ __("Montant exact, numéro et titulaire affichés à l'étape suivante, avec un bouton « Copier le numéro ».") }}</li>
            <li><x-icon name="check-circle" /> {{ __('Capture claire : vos séances peuvent commencer tout de suite, pendant la vérification.') }}</li>
        </ul>
    </div>
</x-layout>
