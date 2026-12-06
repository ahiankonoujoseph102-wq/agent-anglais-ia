<x-layout title="Mot de passe oublié ? On vous aide" :description="__('Mot de passe oublié sur :platform ? Écrivez-nous sur WhatsApp avec votre numéro : nous vous donnons un mot de passe provisoire.', ['platform' => config('platform.name')])" narrow>
    <div class="auth-head rise">
        <span class="icon-bubble icon-bubble-primary"><x-icon name="lock" /></span>
        <h1>{{ __('Mot de passe oublié ?') }}</h1>
        <p>{{ __("Pas de panique. Voici comment retrouver l'accès à votre compte.") }}</p>
    </div>

    <div class="card form-card rise" style="--i: 1">
        {{-- L'action d'abord : le numéro et « Préparer le message » ; les étapes sont rappelées dessous. --}}
        <form method="GET" action="{{ route('password.forgot') }}" novalidate>
            <div class="field">
                <label for="telephone">{{ __('Numéro de téléphone du compte') }}</label>
                <input id="telephone" name="telephone" type="tel" inputmode="tel" autocomplete="tel" value="{{ $input }}" required
                       @class(['is-invalid' => $invalid]) @if ($invalid) aria-invalid="true" aria-describedby="telephone-error" @endif>
                @if ($invalid)
                    <div class="error" id="telephone-error">{{ __("Ce numéro de téléphone n'est pas valide. Hors du Togo, écrivez-le avec l'indicatif de votre pays, par exemple +237 6 77 12 34 56.") }}</div>
                @endif
            </div>
            <button type="submit" class="btn btn-accent btn-block btn-lg">{{ __('Préparer le message') }}</button>
        </form>

        @if ($whatsappUrl)
            <div class="alert alert-success next-step rise">
                <x-icon name="check-circle" />
                <div>{{ __('Message prêt pour le compte') }} <strong>{{ $phone }}</strong>.</div>
            </div>
            <a class="btn btn-whatsapp btn-block btn-lg" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Demander sur WhatsApp') }}</a>
        @endif

        <h2 class="forgot-steps-title">{{ __('Comment ça se passe') }}</h2>
        <ol class="steps">
            <li>{{ __('Indiquez ci-dessus le numéro de téléphone de votre compte.') }}</li>
            <li>{{ __("Appuyez sur « Préparer le message », puis sur « Demander sur WhatsApp » : un message déjà rédigé s'ouvre, envoyez-le.") }}</li>
            <li>{{ __('Nous vous répondons avec un mot de passe provisoire (:hours).', ['hours' => \Illuminate\Support\Str::lcfirst(__((string) config('platform.contact.hours')))]) }}</li>
            <li>{{ __("Connectez-vous avec : le site vous demandera aussitôt d'en choisir un nouveau.") }}</li>
        </ol>
    </div>

    <div class="form-footer">
        <p>{{ __('Vous pouvez aussi nous appeler :') }} <a href="{{ route('contact') }}">{{ __('nos coordonnées') }}</a>.</p>
        <p><a class="back-link" href="{{ route('login') }}"><x-icon name="arrow-left" /> {{ __('Retour à la connexion') }}</a></p>
    </div>
</x-layout>
