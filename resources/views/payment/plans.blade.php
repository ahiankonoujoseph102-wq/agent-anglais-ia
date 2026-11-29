<x-layout title="Choisir ma formule">
    @include('payment.steps', ['current' => 1])

    <div class="step-panel">
        <div class="page-head">
            <h1>Choisissez votre formule{{ $language !== \App\Enums\Language::English ? ' d\''.$language->label() : '' }}</h1>
            @if ($language !== \App\Enums\Language::English)
                <p class="muted">Formule d'{{ $language->label() }}, à part de l'anglais : son temps par jour, son programme et ses séances.</p>
            @endif
            @if ($subscription && auth()->user()->canPayOnline())
                {{-- Renouvellement : une seule phrase courte (à la place de l'encadré), pour que « Choisir … » reste visible sans défiler. --}}
                <p class="muted">Votre formule {{ $subscription->plan_name }} est valable jusqu'au {{ $subscription->ends_at->translatedFormat('j F Y') }}. Le renouvellement commencera à cette date.</p>
            @elseif (auth()->user()->canPayOnline())
                {{-- Une phrase : le détail du paiement est sous les formules (liste juste en dessous). --}}
                <p class="muted">Payez par Mobile Money, puis envoyez la capture d'écran de la confirmation.</p>
            @else
                {{-- Pays sans paiement en ligne : l'équipe explique l'abonnement sur WhatsApp (bouton sur la page suivante). --}}
                <p class="muted">
                    Choisissez votre formule : le paiement en ligne n'est pas encore disponible dans votre pays ({{ auth()->user()->countryName() }}),
                    nous vous expliquons ensuite sur WhatsApp comment vous abonner. Les prix sont en francs CFA.
                </p>
            @endif
        </div>

        @if ($rejected)
            <div class="alert alert-error" role="alert">
                <x-icon name="alert" />
                <div>
                    <strong>Nous n'avons pas pu valider votre dernier paiement.</strong><br>
                    @if ($rejected->rejection_reason)
                        Motif : {{ $rejected->rejection_reason }}<br>
                    @endif
                    Écrivez-nous sur WhatsApp : nous regarderons ensemble. Vous pouvez aussi envoyer un nouveau paiement.
                </div>
            </div>
            @if ($whatsappUrl)
                <a class="btn btn-whatsapp btn-block" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> Écrire sur WhatsApp</a>
            @endif
        @endif

        @if ($subscription && ! auth()->user()->canPayOnline())
            <div class="alert alert-info">
                <x-icon name="info" />
                <div>
                    Votre formule {{ $subscription->plan_name }} est valable jusqu'au
                    {{ $subscription->ends_at->translatedFormat('j F Y') }}. Le renouvellement commencera à cette date.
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

        <ul class="check-list next-step" aria-label="Comment se passe le paiement">
            <li><x-icon name="check-circle" /> Paiement par Mobile Money depuis votre téléphone{{ $countries ? ' ('.implode(', ', $countries).')' : '' }}.</li>
            <li><x-icon name="check-circle" /> Montant exact, numéro et titulaire affichés à l'étape suivante, avec un bouton « Copier le numéro ».</li>
            <li><x-icon name="check-circle" /> Capture claire : vos séances peuvent commencer tout de suite, pendant la vérification.</li>
        </ul>
    </div>
</x-layout>
