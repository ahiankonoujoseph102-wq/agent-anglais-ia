{{-- Partenaire de l'édition (App\Support\Partner) : photo, nom, présentation écrite par elle. Rien sans édition partenaire. --}}
@props(['heading' => null, 'id' => 'partenaire'])
@if (\App\Support\Partner::active())
    <section {{ $attributes->merge(['class' => 'section band founder-section']) }} aria-labelledby="{{ $id }}-titre" id="{{ $id }}">
        <div class="card founder-card reveal">
            @if (\App\Support\Partner::photoUrl())
                <img class="founder-photo" src="{{ \App\Support\Partner::photoUrl() }}" width="320" height="320" alt="{{ \App\Support\Partner::photoAlt() }}" loading="lazy" decoding="async">
            @endif
            <div>
                <h2 id="{{ $id }}-titre">{{ $heading ?? __('Votre interlocutrice') }}</h2>
                <p class="founder-name"><strong>{{ \App\Support\Partner::name() }}</strong>, {{ \App\Support\Partner::headline() }}</p>
                @if (\App\Support\Partner::bio())
                    <p class="founder-bio">{{ \App\Support\Partner::bio() }}</p>
                @endif
                <a href="{{ route('contact') }}" class="founder-more">{{ __(':name vous répond', ['name' => \App\Support\Partner::firstName()]) }} <x-icon name="arrow-right" /></a>
            </div>
        </div>
    </section>
@endif
