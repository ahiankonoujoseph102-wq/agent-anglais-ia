@php
    use App\Enums\PaymentStatus;
@endphp

<x-layout title="Mon paiement">
    @include('payment.steps', ['current' => 4])

    <div class="step-panel">
        @if ($provisional)
            <div class="status-head">
                <span class="icon-bubble icon-bubble-primary"><x-icon name="check-circle" /></span>
                <h1>{{ __('Vous pouvez commencer') }}</h1>
            </div>
            <div class="alert alert-success">
                <x-icon name="check-circle" />
                <div>
                    {{ __('Votre capture a bien été lue. Votre formule :plan est ouverte', ['plan' => __($payment->plan_name)]) }}
                    <strong>{{ __('pour :duration', ['duration' => $provisionalLeft]) }}</strong>{{ __(', le temps que notre équipe vérifie votre paiement.') }}
                    {{ __("Une fois vérifié, il reste valable jusqu'au :date.", ['date' => \App\Support\Dates::day($provisional->ends_at)]) }}
                </div>
            </div>
            <a class="btn btn-accent btn-block btn-lg btn-next" href="{{ route('lesson.show') }}"><x-icon name="mic" /> {{ __('Parler avec :teacher', ['teacher' => \App\Support\Teachers\Teachers::forUser(auth()->user())->name()]) }}</a>
            <a class="btn btn-light btn-block next-step" href="{{ route('dashboard') }}">{{ __('Aller à mon espace') }}</a>
        @elseif ($payment->status === PaymentStatus::Pending)
            <div class="status-head">
                <span class="icon-bubble icon-bubble-accent"><x-icon name="clock" /></span>
                <h1>{{ __('Nous vérifions votre paiement') }}</h1>
            </div>
            <div class="card">
                <p>
                    {{ __("Merci ! Votre capture est bien arrivée. Notre équipe la vérifie (:hours) et active votre formule : vous n'avez rien d'autre à faire.", ['hours' => \Illuminate\Support\Str::lcfirst(__($hours))]) }}
                </p>
                <a class="btn btn-accent btn-block btn-lg btn-next" href="{{ route('dashboard') }}">{{ __('Revenir à mon espace') }} <x-icon name="arrow-right" /></a>
                @if ($whatsappUrl)
                    <p class="next-step">{{ __('Pour aller plus vite, vous pouvez aussi nous prévenir sur WhatsApp.') }}</p>
                    <a class="btn btn-block btn-whatsapp" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Prévenir sur WhatsApp') }}</a>
                @endif
            </div>
        @elseif ($payment->status === PaymentStatus::Validated)
            <div class="status-head">
                <span class="icon-bubble icon-bubble-primary"><x-icon name="badge-check" /></span>
                <h1>{{ __('Paiement validé') }}</h1>
            </div>
            <div class="alert alert-success">
                <x-icon name="check-circle" />
                <div>
                    @if ($payment->subscription)
                        {{ __('Votre formule :plan est active du :start au :end.', ['plan' => __($payment->plan_name), 'start' => \App\Support\Dates::day($payment->subscription->starts_at), 'end' => \App\Support\Dates::day($payment->subscription->ends_at)]) }}
                    @else
                        {{ __('Votre formule :plan est active.', ['plan' => __($payment->plan_name)]) }}
                    @endif
                </div>
            </div>
            <a class="btn btn-accent btn-block btn-lg btn-next" href="{{ route('dashboard') }}">{{ __('Aller à mon espace') }} <x-icon name="arrow-right" /></a>
            {{-- Confirmation du paiement validé : l'invitation au Club des abonnés (si la formule est en cours). --}}
            <x-club-invite :user="$payment->user" class="next-step" />
        @else
            <div class="status-head">
                <span class="icon-bubble icon-bubble-danger"><x-icon name="alert" /></span>
                <h1>{{ __('Paiement non validé') }}</h1>
            </div>
            <div class="card">
                <p>{{ __("Nous n'avons pas pu valider ce paiement. Écrivez-nous sur WhatsApp : nous regarderons ensemble ce qui s'est passé.") }}</p>
                @if ($payment->rejection_reason)
                    <p><strong>{{ __('Motif :') }}</strong> {{ $payment->rejection_reason }}</p>
                @endif
                @if ($whatsappUrl)
                    <a class="btn btn-block btn-whatsapp btn-lg" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Écrire sur WhatsApp') }}</a>
                @endif
            </div>
            <a class="btn btn-light btn-block next-step" href="{{ route('payment.create', $payment->plan) }}">{{ __('Envoyer un nouveau paiement') }}</a>
        @endif

        <section class="card next-step">
            <h2>{{ __('Récapitulatif') }}</h2>
            <dl class="summary">
                <dt>{{ __('Formule') }}</dt><dd>{{ __($payment->plan_name) }}</dd>
                <dt>{{ __('Montant') }}</dt><dd>{{ $payment->formattedAmount() }}</dd>
                <dt>{{ __('Moyen de paiement') }}</dt><dd>{{ $payment->operator_name }}</dd>
                <dt>{{ __('Envoyé le') }}</dt><dd>{{ \App\Support\Duration::at($payment->created_at) }}</dd>
                <dt>{{ __('État') }}</dt><dd>{{ $provisional ? __('Accès provisoire, vérification en cours') : $payment->status->label() }}</dd>
            </dl>
        </section>
    </div>
</x-layout>
