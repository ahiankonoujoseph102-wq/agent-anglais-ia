@php
    use App\Enums\ProgramStatus;
@endphp

<x-layout title="Mon programme">
    <div class="page-head rise">
        <span class="eyebrow"><x-icon name="target" /> {{ __('Objectif :') }} {{ app()->getLocale() === 'de' ? $program->goal->label() : \Illuminate\Support\Str::lcfirst($program->goal->label()) }}</span>
        <h1>{{ __('Mon programme :level', ['level' => $program->level->value]) }}</h1>
        <p class="muted">{{ $levelTitle }} · {{ $program->occupation }}</p>
    </div>

    {{-- La suite : TOUJOURS avant la présentation et les chiffres (visible sans faire défiler). --}}
    @if ($program->status === ProgramStatus::LevelTestDue)
        <x-next-step class="rise"
            :title="__('Bravo, vous avez terminé les 12 unités !')"
            :text="__('Passez le bilan oral de fin de niveau avec :teacher : vous obtiendrez votre attestation et passerez au niveau suivant.', ['teacher' => \App\Support\Teachers\Teachers::forUser(auth()->user())->name()])"
            :href="route('level-test.show')" :label="__('Passer mon bilan de fin de niveau')" icon="award" />
    @elseif ($current)
        <x-next-step class="rise next-step-compact"
            :title="$firstLesson ? __('Votre programme est prêt') : __('Votre prochaine leçon')"
            :text="__('Unité').' '.$current->unit_number.' · '.$units[$current->unit_number]->title.' — '.__('leçon').' '.$current->lesson_number.' : '.$current->focusLabel().'. '.__('Situation :').' '.$current->situation()->title.'.'.($current->highlighted ? ' '.__('Choisie pour vous.') : '')"
            :href="route('lesson.show')" :label="$firstLesson ? __('Commencer ma première leçon') : __('Commencer la séance')" icon="mic" />
    @endif

    {{-- Après la suite : changer ses objectifs reste à portée, sans repousser le bouton principal. --}}
    <p class="edit-goals-link"><a class="btn btn-outline" href="{{ route('program.answers.edit', [$program, 1]) }}"><x-icon name="target" /> {{ __('Modifier mes objectifs') }}</a></p>

    @if (! empty($program->content['intro']))
        <div class="card card-soft rise"><p>{{ $program->content['intro'] }}</p></div>
    @endif

    <div class="stats">
        <div class="stat rise" style="--i: 1">
            <div class="label"><x-icon name="chart" /> {{ __('Progression du niveau') }}</div>
            <div class="value">{{ $progress }} %</div>
            <div class="progress" role="progressbar" aria-label="{{ __('Progression du niveau') }}" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $progress }}%"></span></div>
        </div>
        <div class="stat rise" style="--i: 2">
            <div class="label"><x-icon name="book" /> {{ __('Unité en cours') }}</div>
            @if ($current)
                <div class="value">{{ $current->unit_number }} / {{ count($units) }}</div>
                <div class="detail">{{ $units[$current->unit_number]->title }} — {{ __('leçon') }} {{ $current->lesson_number }} : {{ $current->focusLabel() }}</div>
            @else
                <div class="value">{{ __('Terminé') }}</div>
                <div class="detail">{{ __('Les 12 unités sont faites') }}</div>
            @endif
        </div>
        <div class="stat rise" style="--i: 3">
            <div class="label"><x-icon name="calendar" /> {{ __('Mon rythme') }}</div>
            <div class="value small-value">{{ app()->getLocale() === 'fr' ? ucfirst($program->studyDaysLabel()) : ucfirst($program->studyDaysPhrase()) }}</div>
            <div class="detail">{{ $program->study_time ? __('vers').' '.\App\Support\Reminders\LessonReminders::timeLabel(substr((string) $program->study_time, 0, 5)) : '' }}</div>
        </div>
    </div>


    <h2 class="next-step reveal">{{ __('Mon calendrier') }}</h2>
    @if ($upcoming->isEmpty())
        <div class="card empty-state">
            <span class="icon-bubble"><x-icon name="calendar" /></span>
            <p>{{ __('Aucune leçon à venir.') }}</p>
        </div>
    @else
        <ul class="calendar card reveal">
            @foreach ($upcoming as $lesson)
                <li @class(['today' => $lesson->scheduled_on?->isToday()])>
                    <span class="date">@if ($lesson->scheduled_on){{ $lesson->scheduled_on->translatedFormat('l') }}<br>{{ $lesson->scheduled_on->translatedFormat('j F') }}@else — @endif</span>
                    <span>{{ __('Unité :unit, leçon :lesson', ['unit' => $lesson->unit_number, 'lesson' => $lesson->lesson_number]) }} — {{ $lesson->situation()->title }}
                        @if ($lesson->highlighted) <span class="badge badge-accent">{{ __('pour vous') }}</span> @endif
                    </span>
                </li>
            @endforeach
        </ul>
    @endif

    <h2 class="next-step reveal">{{ __('Les 12 unités du niveau :level', ['level' => $program->level->value]) }}</h2>
    <ol class="units">
        @foreach ($units as $number => $unit)
            @php
                $unitLessons = $byUnit[$number] ?? collect();
                $done = $unitLessons->filter->isCompleted()->count();
            @endphp
            <li @class(['card', 'card-link', 'reveal', 'unit-done' => $done === $unitLessons->count() && $done > 0, 'unit-current' => $current?->unit_number === $number])>
                <a class="unit-link" href="{{ route('program.unit', $number) }}">
                    <span class="unit-number">@if ($done === $unitLessons->count() && $done > 0)<x-icon name="check" />@else{{ $number }}@endif</span>
                    <span class="unit-body">
                        <strong>{{ $number }}. {{ $unit->title }}</strong>
                        <span class="muted small">{{ $done }} / {{ $unitLessons->count() }} {{ __('leçons') }}</span>
                    </span>
                    <x-icon name="chevron-right" />
                </a>
            </li>
        @endforeach
    </ol>
</x-layout>
