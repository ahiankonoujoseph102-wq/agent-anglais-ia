<x-layout :title="'Payer la formule '.$plan->name">
    @include('payment.steps', ['current' => $operator ? 3 : 2])

    <div class="step-panel" data-pay-flow>
        <div class="page-head">
            <h1>Formule {{ $plan->name }}{{ $language !== \App\Enums\Language::English ? ' d\''.$language->label() : '' }} : {{ $plan->formattedPrice() }}</h1>
            <p class="muted">
                @if ($language !== \App\Enums\Language::English)
                    {{ $plan->dailyMinutes }} minutes par jour de séance orale d'{{ $language->label() }}, pendant {{ $plan->durationDays }} jours.
                @else
                    {{ $plan->dailyMinutes }} minutes par jour, à partager entre la séance orale et « Mes cours », pendant {{ $plan->durationDays }} jours.
                @endif
                <a href="{{ route('payment.plans') }}">Changer de formule</a>
            </p>
        </div>

        @if ($countries === [])
            {{-- Aucun numéro de réception saisi dans les Réglages : pas d'erreur, un message clair. --}}
            <section class="card card-accent" role="status">
                <div class="card-title">
                    <span class="icon-bubble icon-bubble-accent"><x-icon name="info" /></span>
                    <h2>Le paiement en ligne n'est pas encore ouvert</h2>
                </div>
                <p>Contactez notre équipe : nous vous expliquerons comment payer votre formule.</p>
                @if ($whatsappUrl)
                    <a class="btn btn-whatsapp btn-block btn-lg" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> Écrire sur WhatsApp</a>
                @endif
                <a @class(['btn', 'btn-block', 'btn-light' => $whatsappUrl, 'next-step' => $whatsappUrl]) href="{{ route('contact') }}">Voir nos coordonnées</a>
            </section>
        @else
            {{-- 1. Le pays (choisi d'avance d'après l'indicatif du téléphone). Déjà connu : replié, le choix suivant arrive
                 dans le premier écran ; « Modifier » le rouvre (payment-flow.js, ou ?changer=pays sans JavaScript). --}}
            <section class="card pay-section" id="pays" aria-labelledby="pays-titre" @if ($country && request('changer') !== 'pays') hidden @endif>
                <div class="card-title">
                    <span class="icon-bubble"><x-icon name="globe" /></span>
                    <h2 id="pays-titre" tabindex="-1">Dans quel pays payez-vous ?</h2>
                </div>
                @if ($country && $countryFromPhone)
                    <p class="muted small pay-hint">@if ($countryMatchesPhone)Choisi d'après votre numéro de téléphone.@else Choisi d'après le pays de votre compte.@endif Touchez un autre pays pour changer.</p>
                @endif
                <div class="choices">
                    @foreach ($countries as $option)
                        <a href="{{ route('payment.create', ['plan' => $plan->key, 'pays' => $option->code]) }}#{{ count($option->operators) === 1 ? 'paiement' : 'moyen' }}"
                           data-pay-country="{{ $option->code }}"
                           @class(['btn', 'btn-light' => $option->code !== $country?->code])
                           @if ($option->code === $country?->code) aria-current="true" @endif>{{ $option->name }}</a>
                    @endforeach
                </div>
            </section>

            {{-- 2. Le moyen de paiement du pays choisi (les autres pays restent cachés). --}}
            <section class="card pay-section" id="moyen" data-pay-methods @unless ($country) hidden @endunless>
                @foreach ($countries as $option)
                    <div data-pay-methods-for="{{ $option->code }}" @if ($option->code !== $country?->code) hidden @endif>
                        <p class="pay-choice"><x-icon name="pin" /> <strong>{{ $option->name }}</strong>@if ($countryFromPhone && $option->code === $country?->code) <span class="muted small">({{ $countryMatchesPhone ? 'd\'après votre numéro' : 'd\'après votre compte' }})</span>@endif · <a href="{{ route('payment.create', ['plan' => $plan->key, 'changer' => 'pays']) }}#pays" data-pay-edit="pays">Modifier</a></p>
                        <div class="card-title">
                            <span class="icon-bubble"><x-icon name="wallet" /></span>
                            <h2 tabindex="-1">Par quel moyen voulez-vous payer ?</h2>
                        </div>
                        <div class="choices">
                            @foreach ($option->operators as $method)
                                <a href="{{ route('payment.create', ['plan' => $plan->key, 'pays' => $option->code, 'moyen' => $method->key]) }}#paiement"
                                   data-pay-method="{{ $option->code }}.{{ $method->key }}"
                                   @class(['btn', 'btn-light' => ! ($option->code === $country?->code && $method->key === $operator?->key)])
                                   @if ($option->code === $country?->code && $method->key === $operator?->key) aria-current="true" @endif>{{ $method->name }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- 3. Le paiement en trois grandes étapes : ① le numéro, ② le montant, ③ revenir envoyer la capture.
                 Peu de mots : tout doit se comprendre d'un coup d'œil, et le bouton de l'étape ③ tient dans le premier
                 écran une fois le moyen de paiement choisi (payment-flow.js fait descendre la page jusque-là). --}}
            <form method="POST" action="{{ route('payment.store', $plan->key) }}" enctype="multipart/form-data"
                  class="card card-accent form-card pay-section pay-form" id="paiement" novalidate data-proof-form
                  @unless ($operator) hidden @endunless>
                @csrf
                <input type="hidden" name="country" value="{{ $country?->code }}" data-pay-country-input>
                <input type="hidden" name="operator" value="{{ $operator?->key }}" data-pay-method-input>

                @foreach ($countries as $option)
                    @foreach ($option->operators as $method)
                        @php($selected = $option->code === $country?->code && $method->key === $operator?->key)
                        <div class="pay-block" data-pay-block="{{ $option->code }}.{{ $method->key }}" @unless ($selected) hidden @endunless>
                            <h2 class="pay-choice" tabindex="-1"><x-icon name="pin" /> <strong>{{ $option->name }} · {{ $method->name }}</strong> · <a href="{{ route('payment.create', ['plan' => $plan->key, 'pays' => $option->code]) }}#moyen" data-pay-edit="moyen">Modifier</a></h2>

                            <div class="pay-step">
                                <h3 class="pay-step-title"><span class="pay-step-num" aria-hidden="true">1</span><span><span class="sr-only">Étape 1 sur 3 : </span>Copiez le numéro</span></h3>
                                <div class="pay-number">
                                    <span class="number">{{ $method->displayNumber() }}</span>
                                    @if ($method->holder)
                                        <span class="muted pay-holder">Au nom de <strong>{{ $method->holder }}</strong></span>
                                    @endif
                                    <button type="button" class="btn btn-light" data-copy="{{ $method->localNumber() }}"
                                            aria-label="Copier le numéro {{ $method->name }}"><x-icon name="copy" /> Copier le numéro</button>
                                </div>
                            </div>

                            <div class="pay-step">
                                <h3 class="pay-step-title"><span class="pay-step-num" aria-hidden="true">2</span><span><span class="sr-only">Étape 2 sur 3 : </span>Envoyez <strong class="pay-big">{{ $plan->formattedPrice() }}</strong> <span class="pay-with">avec {{ $method->name }}</span></span></h3>
                                <p class="pay-step-text">Vérifiez le nom affiché, puis validez avec votre code secret. Faites une capture de la confirmation.</p>
                            </div>
                        </div>
                    @endforeach
                @endforeach

                @error('operator')
                    <div class="error field">{{ $message }}</div>
                @enderror

                <div class="field pay-proof pay-step" id="capture" data-pay-last>
                    <h3 class="pay-step-title" tabindex="-1" data-pay-last-title><span class="pay-step-num" aria-hidden="true">3</span><span><span class="sr-only">Étape 3 sur 3 : </span><span class="pay-when-empty">Revenez ici et touchez ce bouton <span class="pay-arrow" aria-hidden="true"><x-icon name="arrow-right" /></span></span><span class="pay-when-file">Vérifiez votre capture, puis envoyez-la</span></span></h3>
                    {{-- Champ de fichier habillé en bouton français ; il ouvre directement la galerie du téléphone. --}}
                    <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,image/webp" required data-proof-input
                           class="file-pick-input"
                           data-max-bytes="{{ $maxMegabytes * 1024 * 1024 }}"
                           @error('proof') aria-invalid="true" aria-describedby="proof-error" @enderror>
                    <label for="proof" class="file-pick">
                        <span class="btn btn-accent btn-lg btn-block btn-plan pick-first" data-proof-pick><x-icon name="upload" /> J'ai payé, j'envoie ma capture</span>
                        <span class="btn btn-outline btn-block pick-again"><x-icon name="refresh" /> Choisir une autre capture</span>
                        <span class="file-pick-name" data-proof-name>Aucune capture choisie</span>
                    </label>
                    @error('proof')
                        <div class="error" id="proof-error">{{ $message }}</div>
                    @enderror
                    <img class="proof-preview" alt="Aperçu de votre capture" hidden data-proof-preview>
                    <div class="hint" hidden data-proof-status aria-live="polite"></div>
                </div>

                <button type="submit" class="btn btn-accent btn-block btn-lg btn-plan pay-submit" data-proof-submit>Envoyer ma capture</button>
                <p class="muted small pay-proof-hint">
                    Une image, {{ $maxMegabytes }} mégaoctets au maximum : le montant, la date et le numéro de transaction bien visibles.
                    Votre capture reste privée : seule notre équipe peut la voir.
                </p>
            </form>

            {{-- Premier paiement en ligne : où trouver de l'aide. --}}
            <aside class="card pay-help" aria-labelledby="pay-help-title" data-pay-help @unless ($operator) hidden @endunless>
                <h2 id="pay-help-title">C'est votre premier paiement par téléphone ?</h2>
                <ul class="check-list">
                    <li><x-icon name="check-circle" /> Vous payez depuis votre propre compte Mobile Money, comme pour envoyer de l'argent à un proche.</li>
                    <li><x-icon name="check-circle" /> Avant de valider, vérifiez que le nom affiché est bien celui indiqué ci-dessus.</li>
                    <li><x-icon name="check-circle" /> Pour la capture d'écran : sur la plupart des téléphones Android, appuyez en même temps sur le bouton de marche et le bouton « volume bas » ; sur iPhone, sur le bouton latéral et le bouton « volume haut ».</li>
                </ul>
                @if ($whatsappUrl)
                    <a class="btn btn-whatsapp btn-block" href="{{ $whatsappUrl }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> Une question ? WhatsApp</a>
                @endif
            </aside>

            <script src="{{ \App\Support\Asset::url('js/copy.js') }}" defer></script>
            <script type="module" src="{{ \App\Support\Asset::url('js/proof-upload.js') }}"></script>
            <script type="module" src="{{ \App\Support\Asset::url('js/payment-flow.js') }}"></script>
        @endif
    </div>
</x-layout>
