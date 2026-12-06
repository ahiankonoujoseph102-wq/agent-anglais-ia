<x-layout :title="__('Unité').' '.$unit->number">
    <a class="back-link" href="{{ route('program.show') }}"><x-icon name="arrow-left" /> {{ __('Mon programme') }}</a>
    <div class="page-head rise">
        <span class="eyebrow">{{ __('Niveau :level · unité :number sur 12', ['level' => $unit->level->value, 'number' => $unit->number]) }}</span>
        <h1>{{ $unit->title }}</h1>
    </div>

    <section class="card card-soft unit-section rise" style="--i: 1">
        <h2><x-icon name="target" /> {{ __('À la fin, vous saurez…') }}</h2>
        <ul>
            @foreach ($unit->objectives as $objective)
                <li>{{ $objective }}</li>
            @endforeach
        </ul>
    </section>

    <section class="card unit-section reveal">
        <h2><x-icon name="book" /> {{ __('Vocabulaire clé') }}</h2>
        <dl class="summary vocabulary">
            @foreach ($unit->vocabulary as $english => $french)
                <dt lang="{{ $unit->language }}">{{ $english }}</dt><dd>{{ $french }}</dd>
            @endforeach
        </dl>
    </section>

    <section class="card unit-section reveal">
        <h2><x-icon name="edit" /> {{ __('Grammaire') }}</h2>
        <ul>@foreach ($unit->grammar as $point)<li>{{ $point }}</li>@endforeach</ul>
        <h2><x-icon name="mic" /> {{ __("À l'oral") }}</h2>
        <ul>@foreach ($unit->functions as $point)<li>{{ $point }}</li>@endforeach</ul>
        <h2><x-icon name="headphones" /> {{ __('Prononciation') }}</h2>
        <ul>@foreach ($unit->pronunciation as $point)<li>{{ $point }}</li>@endforeach</ul>
        @if ($unit->spoken)
            <h2><x-icon name="bubble" /> {{ __('Comme les natifs') }}</h2>
            <ul>@foreach ($unit->spoken as $point)<li>{{ $point }}</li>@endforeach</ul>
        @endif
        @if ($unit->pitfalls)
            <h2><x-icon name="alert" /> {{ __('Attention, francophones !') }}</h2>
            <ul>@foreach ($unit->pitfalls as $point)<li>{{ $point }}</li>@endforeach</ul>
        @endif
    </section>

    <section class="card unit-section reveal">
        <h2><x-icon name="globe" /> {{ __('Situations de conversation') }}</h2>
        @foreach ($unit->situations as $situation)
            <h3>{{ $situation->title }}</h3>
            <p>{{ $situation->description }}</p>
        @endforeach
    </section>
</x-layout>
