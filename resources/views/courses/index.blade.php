<x-layout title="Mes cours" narrow>
    @php($language = \App\Support\Languages\Languages::learning())
    <div class="page-head rise">
        <div class="card-title">
            <span class="icon-bubble icon-bubble-primary"><x-icon name="book" /></span>
            <h1>{{ __('Mes cours') }}</h1>
        </div>
        {{-- Une phrase : la liste des fichiers acceptés est dans l'état vide et sur la page d'ajout. --}}
        <p class="muted">{{ __("Un complément facultatif pour vos leçons d':language de l'école, de l'université ou de votre formation.", ['language' => $language]) }}</p>
    </div>

    @unless ($access)
        <section class="card card-accent rise" style="--i: 1">
            <div class="card-title">
                <span class="icon-bubble"><x-icon name="lock" /></span>
                <h2>{{ __('Une formule active est nécessaire') }}</h2>
            </div>
            <p>{{ __("« Mes cours » est réservé aux apprenants qui ont une formule active (payée, ou accès provisoire de 24 heures après l'envoi de votre capture de paiement).") }}</p>
            <a href="{{ route('payment.plans') }}" class="btn btn-accent btn-block btn-lg btn-plan">{{ __('Choisir ma formule') }} <x-icon name="arrow-right" /></a>
        </section>
    @else
        {{-- L'action d'abord : « Ajouter une leçon » (sans leçon : l'état vide, avec son bouton), puis le temps du jour. --}}
        @if ($lessons->total() > 0)
            <a href="{{ route('courses.create') }}" class="btn btn-accent btn-block btn-lg courses-add rise"><x-icon name="plus" /> {{ __('Ajouter une leçon') }}</a>
        @else
            <div class="card empty-state rise">
                <x-teacher-face size="72" />
                <p><strong>{{ __("Vous n'avez pas encore ajouté de leçon.") }}</strong></p>
                <p class="muted">{{ \App\Support\CourseFiles::offer() }}.</p>
                <div class="actions">
                    <a href="{{ route('courses.create') }}" class="btn btn-accent btn-block"><x-icon name="plus" /> {{ __('Ajouter une leçon') }}</a>
                </div>
            </div>
        @endif

        <section class="card rise" style="--i: 1">
            <p class="course-counter" data-course-counter>
                <x-icon name="clock" />
                <span>{{ \App\Support\DailyTime::remainingSentence($counter['remaining']) }}</span>
            </p>
            <p class="muted small">{{ __("Votre temps du jour est partagé librement entre la séance orale et « Mes cours ». Une séance avec :teacher dure :duration au plus, jamais plus que le temps qu'il vous reste. Votre programme et votre séance orale du jour restent l'essentiel.", ['teacher' => \App\Support\Teachers\Teachers::forUser(auth()->user())->name(), 'duration' => \App\Support\Duration::format((int) config('platform.courses.max_session_minutes') * 60)]) }}</p>
        </section>

        @if ($lessons->total() > 0)
            <h2 class="next-step">{{ __('Mes leçons') }}</h2>

            @foreach ($lessons as $lesson)
                <article class="card course-card reveal">
                    <div class="course-card-body">
                        <h3><a href="{{ route('courses.show', $lesson) }}">{{ $lesson->title }}</a></h3>
                        <p class="muted small">
                            {{ \App\Support\Dates::day($lesson->created_at) }} · {{ $lesson->pagesLabel() }}
                            @if ($lesson->isPdf()) · PDF @endif
                        </p>
                    </div>
                    <div class="course-card-actions">
                        <a href="{{ route('courses.show', $lesson) }}" class="btn btn-outline"><x-icon name="arrow-right" /> {{ __('Ouvrir') }}</a>
                        <form method="POST" action="{{ route('courses.destroy', $lesson) }}" {!! \App\Support\Confirmation::attributes('course.delete') !!}>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline"><x-icon name="trash" /> {{ __('Supprimer') }}</button>
                        </form>
                    </div>
                </article>
            @endforeach

            {{ $lessons->links() }}
        @endif
    @endunless

    <div class="form-footer">
        <p><a class="back-link" href="{{ route('dashboard') }}"><x-icon name="arrow-left" /> {{ __('Retour à mon espace') }}</a></p>
    </div>
</x-layout>
