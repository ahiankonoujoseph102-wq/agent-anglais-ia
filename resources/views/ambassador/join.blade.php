{{--
    Page publique « Devenir ambassadeur » (AmbassadorJoinController). Compteur RÉEL : places de « Réglages » moins
    les ambassadeurs actifs (AmbassadorProgram::freePlaces), jamais un nombre écrit à la main. Plus de place :
    formulaire fermé, liste d'attente et lien vers les formules. Candidature : compte Talkami obligatoire.
    Montants, durées et pourcentage lus dans la configuration. Aucun chiffre inventé, aucune promesse de gain.
--}}
@php
    use App\Support\Money;

    $platform = config('platform.name');
    $teacher = config('avatar.model.name');
    $percent = config('platform.ambassadors.commission_percent');
    $days = config('platform.ambassadors.commission_days');
    $monthDays = config('platform.ambassadors.month_days');
    $maxMonths = config('platform.ambassadors.max_months');
    $linkDays = config('platform.ambassadors.link_days');
@endphp

<x-layout :title="__('Devenir ambassadeur, programme de parrainage')"
          :description="__('Programme d\'ambassadeurs de :platform : accès gratuit à la formule :plan et :percent % du premier paiement des personnes inscrites grâce à vous.', ['platform' => $platform, 'plan' => __((string) $plan?->name), 'percent' => $percent])">
    <section class="section page-hero" aria-labelledby="ambassadeur-titre">
        <span class="eyebrow"><x-icon name="award" /> {{ __("Programme d'ambassadeurs") }}</span>
        <h1 id="ambassadeur-titre">{{ __('Devenir ambassadeur de :platform', ['platform' => $platform]) }}</h1>
        <p class="lead">{{ __("Vous apprenez l'anglais avec :teacher et vous voulez en parler autour de vous ? Devenez ambassadeur : vous apprenez gratuitement et vous pouvez recevoir une commission.", ['teacher' => $teacher]) }}</p>
        <p class="places-counter" id="places">
            @if ($free > 0)
                <x-icon name="users" /> <strong>{{ $free > 1 ? __('Il reste :free places sur :places.', ['free' => $free, 'places' => $places]) : __('Il reste :free place sur :places.', ['free' => $free, 'places' => $places]) }}</strong>
            @else
                <x-icon name="users" /> <strong>{{ __("Toutes les places d'ambassadeurs sont prises.") }}</strong>
            @endif
        </p>
        {{-- Action principale visible sans défiler à 360 × 640 : mène à la candidature (ou à l'espace d'un ambassadeur). --}}
        @php($topAction = match ($state) {
            'open', 'guest' => ['#candidature', 'award', __('Poser ma candidature')],
            'full', 'full_guest' => ['#candidature', 'calendar-clock', __('Être prévenu quand une place se libère')],
            'ambassador' => [route('ambassador.show'), 'award', __('Ouvrir mon espace ambassadeur')],
            default => null,
        })
        @if ($topAction)
            <a class="btn btn-accent btn-lg join-top-cta" href="{{ $topAction[0] }}"><x-icon :name="$topAction[1]" /> {{ $topAction[2] }}</a>
        @endif
    </section>

    <section class="section reveal" aria-labelledby="ambassadeur-recoit">
        <h2 id="ambassadeur-recoit">{{ __('Ce que vous recevez') }}</h2>
        <ul class="check-list check-list-plain">
            <li><x-icon name="gift" /> {{ __("Un accès gratuit à la formule :plan (:minutes minutes par jour), :days jours renouvelés par notre équipe, jusqu'à :months mois.", ['plan' => __((string) $plan?->name), 'minutes' => $plan?->dailyMinutes, 'days' => $monthDays, 'months' => $maxMonths]) }}</li>
            <li><x-icon name="wallet" /> {{ __(":percent % du premier paiement de chaque personne inscrite grâce à vous, s'il est validé dans les :days jours après son inscription. Par exemple :", ['percent' => $percent, 'days' => $days]) }}
                @foreach ($examples as $example){{ __(':amount pour la formule :plan', ['amount' => Money::format($example['amount']), 'plan' => __($example['name'])]) }}{{ $loop->last ? '.' : ', ' }}@endforeach
                {{ __('Versé par Mobile Money.') }}</li>
            <li><x-icon name="share" /> {{ __('Votre lien, votre code et votre code QR personnels, dans votre espace ambassadeur.') }}</li>
        </ul>
    </section>

    <section class="section reveal" aria-labelledby="ambassadeur-fait">
        <h2 id="ambassadeur-fait">{{ __('Ce que vous faites') }}</h2>
        {{-- Une seule photo, sous le premier écran (chargée en approchant) : partager son lien, c'est d'abord montrer son téléphone à un proche. --}}
        <figure class="photo-frame join-photo"><x-photo name="amis-telephone" /></figure>
        <ul class="check-list check-list-plain">
            <li><x-icon name="mic" /> {{ __('Vous suivez vos séances avec :teacher régulièrement.', ['teacher' => $teacher]) }}</li>
            <li><x-icon name="users" /> {{ __('Vous parlez de :platform autour de vous et partagez votre lien ou votre code.', ['platform' => $platform]) }}</li>
            <li><x-icon name="whatsapp" /> {{ __("Vous suivez le groupe WhatsApp des ambassadeurs : c'est là que se fait le suivi avec notre équipe.") }}</li>
            <li><x-icon name="shield" /> {{ __('Vous restez honnête : une inscription ou un paiement arrangé annule la commission et peut mettre fin à votre place.') }}</li>
        </ul>
        <p class="muted small">{{ __("Moins de 18 ans : l'accord écrit d'un parent vous sera demandé. Notre équipe choisit les ambassadeurs parmi les candidatures.") }}</p>
    </section>

    <section class="section reveal" id="regles" aria-labelledby="ambassadeur-regles">
        <h2 id="ambassadeur-regles">{{ __('Les règles') }}</h2>
        <ul class="check-list check-list-plain">
            <li><x-icon name="wallet" /> <strong>{{ __('Seulement le premier paiement.') }}</strong> {{ __('La commission porte sur le premier paiement validé de chaque personne inscrite grâce à vous, jamais sur ses paiements suivants.') }}</li>
            <li><x-icon name="share" /> <strong>{{ __('Le code tapé, puis le premier lien.') }}</strong> {{ __("Le code ambassadeur tapé à l'inscription passe avant tout. Sans code, c'est le premier lien d'ambassadeur utilisé qui compte (gardé :days jours), même si la personne en ouvre un autre ensuite.", ['days' => $linkDays]) }}</li>
            <li><x-icon name="users" /> <strong>{{ __('Un seul niveau.') }}</strong> {{ __("Aucune commission sur les personnes inscrites par vos inscrits : seules comptent celles qui s'inscrivent grâce à vous.") }}</li>
        </ul>
        <p class="muted small">{{ __("Aucun revenu n'est promis : vous recevez une commission seulement quand une personne inscrite grâce à vous paie et que son paiement est validé.") }}</p>
    </section>

    <section class="section" id="candidature" aria-labelledby="candidature-titre">
        <h2 id="candidature-titre">{{ in_array($state, ['full', 'full_guest', 'waiting'], true) ? __('Toutes les places sont prises') : __('Poser ma candidature') }}</h2>

        @error('application')
            <p class="alert alert-error" role="alert"><x-icon name="alert" /><span>{{ $message }}</span></p>
        @enderror

        @switch($state)
            @case('ambassador')
                <div class="card">
                    <p>{{ __('Vous êtes déjà ambassadeur de :platform.', ['platform' => $platform]) }}</p>
                    <a class="btn btn-accent btn-lg" href="{{ route('ambassador.show') }}"><x-icon name="award" /> {{ __('Ouvrir mon espace ambassadeur') }}</a>
                </div>
                @break

            @case('admin')
                <div class="card">
                    <p>{{ __("Les candidatures se gèrent dans l'administration.") }}</p>
                    <a class="btn btn-outline" href="{{ route('admin.ambassadors.index') }}#candidatures">{{ __('Voir les candidatures') }}</a>
                </div>
                @break

            @case('pending')
                <div class="card">
                    <p><strong>{{ __('Votre candidature est envoyée.') }}</strong> {{ __("Notre équipe l'examine et vous répond sur WhatsApp.") }}</p>
                    <p class="muted small">{{ __('Envoyée le :date.', ['date' => \App\Support\Dates::day($application->created_at)]) }}</p>
                </div>
                @break

            @case('guest')
                <div class="card">
                    <p>{{ __('Pour poser votre candidature, il faut un compte :platform.', ['platform' => $platform]) }}</p>
                    <div class="actions actions-row">
                        <a class="btn btn-accent btn-lg btn-block" href="{{ route('ambassador.join.form') }}"><x-icon name="login" /> {{ __('Me connecter pour poser ma candidature') }}</a>
                        <a class="btn btn-outline btn-block" href="{{ route('register') }}"><x-icon name="user-plus" /> {{ __('Créer mon compte') }}</a>
                    </div>
                </div>
                @break

            @case('open')
                <form method="POST" action="{{ route('ambassador.apply') }}" class="card">
                    @csrf
                    @if ($application?->status === \App\Enums\ApplicationStatus::Rejected)
                        <p class="muted small">{{ __("Votre candidature précédente n'a pas été retenue. Vous pouvez en envoyer une nouvelle.") }}</p>
                    @endif
                    <div class="field">
                        <label for="motivation">{{ __('Pourquoi voulez-vous être ambassadeur ?') }}</label>
                        <textarea id="motivation" name="motivation" rows="4" maxlength="1000" required
                                  @error('motivation') aria-invalid="true" aria-describedby="motivation-error" @enderror
                                  @class(['is-invalid' => $errors->has('motivation')])>{{ old('motivation', $application?->motivation) }}</textarea>
                        @error('motivation') <div class="error" id="motivation-error">{{ $message }}</div> @enderror
                    </div>
                    <x-input name="channels" :label="__('À qui parlerez-vous de :platform ?', ['platform' => $platform])" maxlength="300" required
                             :value="$application?->channels" :hint="__('Par exemple : ma classe, mon université, mon église, mes collègues, ma famille, mes réseaux.')" />
                    <label class="checkbox option">
                        <input type="checkbox" name="minor" value="1" @checked(old('minor', $application?->minor))>
                        {{ __("J'ai moins de 18 ans") }}
                    </label>
                    <label class="checkbox option">
                        <input type="checkbox" name="rules" value="1" required @error('rules') aria-invalid="true" @enderror>
                        {{ __("J'accepte les règles du programme décrites sur cette page") }}
                    </label>
                    @error('rules') <div class="error">{{ $message }}</div> @enderror
                    <button type="submit" class="btn btn-accent btn-lg btn-block"><x-icon name="award" /> {{ __('Envoyer ma candidature') }}</button>
                </form>
                @break

            @case('waiting')
                <div class="card">
                    <p><strong>{{ __("Vous êtes sur la liste d'attente.") }}</strong> {{ __("Nous vous prévenons sur WhatsApp dès qu'une place se libère.") }}</p>
                    <form method="POST" action="{{ route('ambassador.waitlist.leave') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-light">{{ __("Quitter la liste d'attente") }}</button>
                    </form>
                    <p><a href="{{ route('plans') }}">{{ __('Voir les formules') }}</a></p>
                </div>
                @break

            @default
                {{-- full ou full_guest : formulaire fermé. --}}
                <div class="card">
                    <p>{{ __('Le formulaire de candidature est fermé. Une place se libère parfois : nous pouvons vous prévenir.') }}</p>
                    @if ($state === 'full')
                        <form method="POST" action="{{ route('ambassador.waitlist') }}">
                            @csrf
                            <button type="submit" class="btn btn-accent btn-lg btn-block"><x-icon name="calendar-clock" /> {{ __('Me prévenir quand une place se libère') }}</button>
                        </form>
                    @else
                        <a class="btn btn-accent btn-lg btn-block" href="{{ route('ambassador.join.form') }}"><x-icon name="login" /> {{ __('Me connecter pour être prévenu') }}</a>
                    @endif
                    <p>{{ __('En attendant, vous pouvez apprendre avec :teacher :', ['teacher' => $teacher]) }} <a href="{{ route('plans') }}">{{ __('voir les formules') }}</a>.</p>
                </div>
        @endswitch
    </section>
</x-layout>
