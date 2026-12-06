@php
    use App\Enums\Skill;
    use App\Support\Duration;

    // Langue des erreurs (celle du programme de l'élève).
    $errorLang = \App\Support\Languages\Languages::targetOf(auth()->user());
@endphp

<x-layout title="Mes séances">
    <div class="page-head rise">
        <h1>{{ __('Mes séances') }}</h1>
        <p class="muted">{{ __('Vos bilans de séance : résumés, devoirs, tableaux à réviser, notes et erreurs à revoir.') }}</p>
    </div>

    {{-- Rien encore (aucune séance, aucune erreur) : l'état vide et son bouton passent en premier. --}}
    @if ($lessons->isNotEmpty() || $openErrors->isNotEmpty() || $resolvedCount > 0)
    <section class="card card-accent rise" style="--i: 1">
        <div class="card-title">
            <span class="icon-bubble icon-bubble-accent"><x-icon name="edit" /></span>
            <h2>{{ __('Mes erreurs à revoir (:count)', ['count' => $openErrors->count()]) }}</h2>
        </div>
        <p class="muted small">
            {{ __(':teacher vous les fait répéter à chaque séance. Une erreur disparaît quand vous dites la bonne forme deux séances de suite. Déjà corrigées : :count.', ['teacher' => \App\Support\Teachers\Teachers::forUser(auth()->user())->name(), 'count' => $resolvedCount]) }}
        </p>
        @forelse ($openErrors as $error)
            <p class="error-item">
                <span class="wrong" lang="{{ $errorLang }}">{{ $error->wrong }}</span> →
                <strong lang="{{ $errorLang }}">{{ $error->correct }}</strong>
                @if ($error->explanation)<br><span class="muted small">{{ $error->explanation }}</span>@endif
                @if ($error->correct_streak > 0)<br><span class="badge">{{ __('1 correction sur 2') }}</span>@endif
            </p>
        @empty
            <p>{{ __('Aucune erreur en cours. Bravo !') }}</p>
        @endforelse
    </section>
    @endif

    @if ($courseSessions->isNotEmpty())
        <section class="card rise" style="--i: 2" id="documents" aria-labelledby="documents-titre">
            <div class="card-title">
                <span class="icon-bubble"><x-icon name="file-text" /></span>
                <h2 id="documents-titre">{{ __('Mes cours : documents de révision') }}</h2>
            </div>
            @if (blank(auth()->user()?->email))
                <p class="muted small review-invite"><x-icon name="mail" /> {{ __('Ajoutez votre adresse e-mail dans') }} <a href="{{ route('account.edit') }}">« {{ __('Mon compte') }} »</a> {{ __('pour recevoir vos documents de révision par e-mail.') }}</p>
            @endif
            <ul class="review-list">
                @foreach ($courseSessions as $session)
                    <li>
                        <span class="review-date">{{ $session->lesson?->title ?? __('Leçon supprimée') }} · {{ \App\Support\Dates::day($session->ended_at->timezone(config('app.timezone'))) }}</span>
                        <x-course-review :session="$session" />
                    </li>
                @endforeach
            </ul>
        </section>
        <script type="module" src="{{ \App\Support\Asset::url('js/course-review.js') }}"></script>
    @endif

    <h2 class="next-step">{{ __('Historique') }}</h2>
    @forelse ($lessons as $lesson)
        <article class="card lesson-card reveal" id="seance-{{ $lesson->id }}">
            <h3>
                {{ ucfirst($lesson->date->copy()->locale(app()->getLocale())->dayName) }} {{ \App\Support\Dates::day($lesson->date) }}
                <span class="badge badge-muted"><x-icon name="clock" /> {{ Duration::formatPrecise($lesson->used_seconds) }}</span>
            </h3>
            @if ($lesson->programLesson)
                <p class="muted small">{{ __('Unité :unit, leçon :lesson', ['unit' => $lesson->programLesson->unit_number, 'lesson' => $lesson->programLesson->lesson_number]) }}
                    @if ($lesson->outcome) · {{ $lesson->outcome === 'completed' ? __('leçon terminée') : __('leçon à reprendre') }} @endif
                </p>
            @endif
            @if ($lesson->summary)
                <p>{{ $lesson->summary }}</p>
                {{-- Plusieurs professeurs proposés : le résumé est signé par le professeur de la séance. --}}
                @if (\App\Support\Teachers\Teachers::hasChoice())
                    <p class="muted small">{{ __('Résumé de :teacher', ['teacher' => $lesson->teacher()->name()]) }}</p>
                @endif
            @else
                <p class="muted">{{ __('Pas de résumé pour cette séance (interrompue avant la fin).') }}</p>
            @endif
            @if ($lesson->homework)
                <p><strong>{{ __('Devoir :') }}</strong> {{ $lesson->homework }}</p>
                <p class="muted small">{{ __('À dire à :teacher au début de la séance suivante.', ['teacher' => $lesson->teacher()->name()]) }}</p>
            @endif
            @if ($boards->has($lesson->id))
                <x-review-board :board="$boards[$lesson->id]" :open="(int) request()->query('reviser') === $lesson->id" />
                @if (\App\Support\Practice\PracticeAudio::enabled())
                    <a href="{{ route('practice.show', $lesson) }}" class="btn btn-outline btn-block practice-link"><x-icon name="headphones" /> {{ __('Réviser à voix haute') }}</a>
                @endif
            @endif
            @if ($lesson->reported_at)
                <ul class="scores">
                    @foreach (Skill::cases() as $skill)
                        <li>{{ $skill->label() }} {{ $lesson->{$skill->column()} }}/5</li>
                    @endforeach
                </ul>
            @endif
        </article>
    @empty
        <div class="card empty-state">
            <x-teacher-face size="72" />
            <p>{{ __('Aucune séance pour le moment.') }}</p>
            <div class="actions">
                @if (auth()->user()->activeSubscription && auth()->user()->activeProgram)
                    <a href="{{ route('lesson.show') }}" class="btn btn-accent btn-block"><x-icon name="mic" /> {{ __('Parler avec :teacher', ['teacher' => \App\Support\Teachers\Teachers::forUser(auth()->user())->name()]) }}</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-accent btn-block"><x-icon name="arrow-right" /> {{ __('Aller à mon espace') }}</a>
                @endif
            </div>
        </div>
    @endforelse

    {{ $lessons->links() }}
</x-layout>
