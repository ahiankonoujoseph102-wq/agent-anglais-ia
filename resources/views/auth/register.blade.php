<x-layout title="Inscription et évaluation d'anglais gratuite" narrow :description="__('Créez votre compte :platform avec votre nom et votre numéro de téléphone, puis passez votre évaluation d\'anglais orale gratuite avec :teacher.', ['platform' => config('platform.name'), 'teacher' => config('avatar.model.name')])">
    <x-form-aside :label="__('Votre professeur, :teacher', ['teacher' => config('avatar.model.name')])">
        <div class="auth-head register-head rise">
            <span class="icon-bubble icon-bubble-primary"><x-icon name="user-plus" /></span>
            <h1>{{ __('Créer mon compte gratuit') }}</h1>
        </div>

        <form method="POST" action="{{ route('register') }}" class="card form-card register-form rise" style="--i: 1" novalidate>
            @csrf

            {{-- Langue apprise (selon la langue de l'interface) : choisie d'après « ?apprendre= » ou le lien suivi. --}}
            @php($targets = \App\Support\Languages\Languages::targets(app()->getLocale()))
            @php($target = old('target_language', in_array(request('apprendre'), $targets, true) ? request('apprendre') : \App\Support\Languages\Languages::defaultTarget(app()->getLocale())))
            @if (count($targets) > 1)
                <fieldset class="field target-language">
                    <legend>{{ __('Quelle langue voulez-vous apprendre ?') }}</legend>
                    <div class="choice-row">
                        @foreach ($targets as $code)
                            <label class="choice-pill">
                                <input type="radio" name="target_language" value="{{ $code }}" @checked($target === $code)>
                                <span>{{ ucfirst(\App\Support\Languages\Languages::name($code)) }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('target_language')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </fieldset>
            @else
                <input type="hidden" name="target_language" value="{{ $target }}">
            @endif

            <x-input name="name" label="Nom complet" autocomplete="name" required autofocus />
            {{-- Pays : tous les pays du monde (pays de paiement d'abord, puis pays francophones), ou « Autre pays ».
                 Replié sur le Togo (public d'abord togolais) pour que « Créer mon compte » reste visible sans défiler ;
                 ouvert dès qu'un autre pays est choisi ou en cas d'erreur. Fermé, le champ est tout de même envoyé. --}}
            @php($homeCountry = ['fr' => 'TG', 'de' => 'DE'][app()->getLocale()] ?? null)
            @php($country = old('country', $homeCountry))
            <details class="optional-field country-field" @if ($homeCountry === null || $country !== $homeCountry || $errors->has('country')) open @endif>
                <summary>{{ $homeCountry === null ? __('Votre pays') : __('Pas au :country ? Choisir votre pays', ['country' => \App\Support\Countries::localName($homeCountry)]) }}</summary>
                <div class="field">
                    <label for="country">{{ __('Pays') }}</label>
                    <select id="country" name="country" autocomplete="country" required
                            @error('country') aria-describedby="country-error" aria-invalid="true" class="is-invalid" @enderror>
                        @if ($country === null)
                            <option value="" selected disabled>{{ __('Choisissez votre pays') }}</option>
                        @endif
                        @foreach (\App\Support\Countries::choices() as $group => $options)
                            <optgroup label="{{ $group }}">
                                @foreach ($options as $code => $name)
                                    <option value="{{ $code }}" @selected($country === $code)>{{ $name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('country')
                        <p id="country-error" class="error">{{ $message }}</p>
                    @enderror
                </div>
            </details>
            <x-input name="phone" label="Numéro de téléphone" type="tel" inputmode="tel" autocomplete="tel" required
                     :hint="app()->getLocale() === 'fr' ? 'Exemple : 90 12 34 56' : 'Avec l\'indicatif de votre pays, par exemple +49 151 23456789.'" />
            {{-- Obligatoire (décision du fondateur, 2 novembre 2026) : rappels, relances et documents de révision. --}}
            <x-input name="email" label="Adresse e-mail" type="email" inputmode="email" autocomplete="email" required
                     :hint="\App\Support\EmailAddress::REGISTER_HINT" />
            {{-- Un seul champ : le bouton « œil » permet de vérifier ce qui a été tapé. --}}
            <x-input name="password" label="Mot de passe" type="password" autocomplete="new-password" required
                     hint="8 caractères minimum." />

            {{-- Facultatif et replié : code ambassadeur. Ouvert et rempli quand la personne est arrivée par le lien
                 d'un ambassadeur (elle le voit et peut le changer), ou en cas d'erreur. --}}
            @php($ambassadorCode = old('ambassador_code', $suggestedCode ?? null))
            <details class="optional-field ambassador-field" @if (filled($ambassadorCode) || $errors->has('ambassador_code')) open @endif>
                <summary>{{ __('Facultatif : code ambassadeur') }}</summary>
                <x-input name="ambassador_code" label="Code ambassadeur" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="20"
                         :value="$ambassadorCode" hint="Facultatif. Tapez le code que vous a donné la personne qui vous a parlé de nous." />
            </details>

            <button type="submit" class="btn btn-accent btn-block btn-lg">{{ __('Créer mon compte') }}</button>
            <p class="muted small register-privacy">{{ __('En créant un compte, vous acceptez notre') }} <a href="{{ route('privacy') }}">{{ __('politique de confidentialité') }}</a>.</p>
        </form>

        <div class="form-footer">
            <p>{{ __('Déjà inscrit ?') }} <a href="{{ route('login') }}">{{ __('Se connecter') }}</a></p>
        </div>

        <x-slot:aside><x-auth-aside /></x-slot:aside>
    </x-form-aside>
</x-layout>
