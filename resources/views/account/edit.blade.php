<x-layout title="Mon compte" narrow>
    <div class="auth-head rise">
        <span class="icon-bubble"><x-icon name="user" /></span>
        <h1>{{ __('Mon compte') }}</h1>
        <p>{{ __('Vous vous connectez toujours avec votre numéro de téléphone.') }}</p>
    </div>

    <section class="card form-card rise" style="--i: 1">
        <dl class="summary">
            <dt>{{ __('Nom') }}</dt><dd>{{ $user->name }}</dd>
            <dt>{{ __('Téléphone') }}</dt><dd>{{ \App\Support\PhoneNumber::display($user->phone) }}</dd>
        </dl>

        <form method="POST" action="{{ route('account.update') }}" class="next-step" novalidate>
            @csrf
            @method('PUT')

            <x-input name="email" label="Adresse e-mail" type="email" inputmode="email" autocomplete="email"
                     :value="$user->email" :hint="\App\Support\Reminders\LessonReminders::follows($user) ? \App\Support\EmailAddress::REQUIRED_HINT : \App\Support\EmailAddress::HINT" />

            <button type="submit" class="btn btn-accent btn-block btn-lg">{{ __('Enregistrer') }}</button>
        </form>
    </section>

    {{-- Langues : langue du site (et des explications du professeur) ; langue apprise avant l'évaluation seulement. --}}
    @php($canChangeTarget = \App\Support\Languages\Languages::canChangeTarget($user))
    @php($currentTarget = \App\Support\Languages\Languages::targetOf($user))
    <section class="card form-card rise" style="--i: 2" id="langues" aria-labelledby="langues-titre">
        <h2 id="langues-titre">{{ __('Mes langues') }}</h2>
        <form method="POST" action="{{ route('account.languages') }}" novalidate>
            @csrf
            @method('PUT')
            <fieldset class="field target-language">
                <legend>{{ __('Langue du site et des explications') }}</legend>
                <div class="choice-row">
                    @foreach (\App\Support\Languages\Languages::locales() as $code)
                        <label class="choice-pill" lang="{{ $code }}">
                            <input type="radio" name="locale" value="{{ $code }}" @checked(old('locale', \App\Support\Languages\Languages::localeOf($user)) === $code)>
                            <span>{{ \App\Support\Languages\Languages::native($code) }}</span>
                        </label>
                    @endforeach
                </div>
                @error('locale')
                    <p class="error">{{ $message }}</p>
                @enderror
            </fieldset>
            @if ($canChangeTarget)
                <fieldset class="field target-language">
                    <legend>{{ __('Langue que vous apprenez') }}</legend>
                    <div class="choice-row">
                        @foreach (['en', 'de', 'fr'] as $code)
                            <label class="choice-pill">
                                <input type="radio" name="target_language" value="{{ $code }}" @checked(old('target_language', $currentTarget) === $code)>
                                <span>{{ ucfirst(\App\Support\Languages\Languages::name($code)) }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="hint">{{ __('Vous pouvez la changer jusqu\'à votre évaluation gratuite.') }}</p>
                </fieldset>
            @else
                <p class="muted">{{ __('Vous apprenez :language. Pour apprendre une autre langue, écrivez-nous sur WhatsApp : votre évaluation sera remise à zéro.', ['language' => \App\Support\Languages\Languages::name($currentTarget)]) }}</p>
            @endif
            <button type="submit" class="btn btn-outline btn-block">{{ __('Enregistrer mes langues') }}</button>
        </form>
    </section>

    <div class="form-footer">
        <p><a class="back-link" href="{{ route('dashboard') }}"><x-icon name="arrow-left" /> {{ __('Retour à mon espace') }}</a></p>
    </div>
</x-layout>
