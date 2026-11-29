@props(['user'])

@php
    use App\Enums\Language;

    // Élève qui étudie une autre langue que l'anglais : une ligne en haut de « Mon espace », et le retour à l'anglais.
    $language = $user->studyLanguage();
@endphp

@if ($language !== Language::English)
    <section {{ $attributes->merge(['class' => 'card study-language']) }} aria-labelledby="langue-etudiee">
        <h2 id="langue-etudiee" class="small"><x-icon name="messages" /> Vous apprenez l'{{ $language->label() }}</h2>
        <p class="muted small">Formule, programme et séance du jour d'{{ $language->label() }}. Votre anglais est gardé.</p>
        <form method="POST" action="{{ route('language.choose') }}">
            @csrf
            <input type="hidden" name="langue" value="{{ Language::English->slug() }}">
            <button type="submit" class="btn btn-outline">Revenir à l'anglais</button>
        </form>
    </section>
@endif
