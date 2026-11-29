@php
    use App\Support\Asset;

    // Résultat d'une évaluation dans une autre langue que l'anglais (allemand). Les formules, l'essai gratuit et le
    // choix du niveau de la page d'anglais concernent l'anglais : ils ne sont pas proposés ici tant que les formules
    // de cette langue ne sont pas ouvertes.
    $teacherModel = $assessment->teacher();
    $teacher = $teacherModel->name();
    $found = $assessment->level;
@endphp

<x-layout :title="'Votre résultat en '.$language->label()" :description="'Votre niveau '.($language === App\Enums\Language::German ? 'd\'allemand' : 'de '.$language->label()).' après l\'évaluation gratuite avec '.$teacher.'.'">
    <section class="result-hero rise" aria-labelledby="niveau">
        <div class="result-teacher">
            <img src="{{ Asset::url($teacherModel->portrait()) }}" width="560" height="560" alt="{{ $teacher }}">
        </div>
        <div class="result-main">
            @if ($found)
                <span class="eyebrow">Évaluation d'{{ $language->label() }} terminée</span>
                <h1 id="niveau">Votre niveau d'{{ $language->label() }} : <span class="result-level">{{ $found->value }}</span></h1>
                <p class="result-label">{{ $found->label() }}</p>
                @if ($assessment->feedback)
                    <div class="result-opinion">
                        <h2 class="result-opinion-title">L'avis de {{ $teacher }}</h2>
                        <p class="result-feedback">{{ $assessment->feedback }}</p>
                    </div>
                @endif
            @else
                <h1 id="niveau">Évaluation d'{{ $language->label() }} interrompue</h1>
                <p class="result-feedback">L'évaluation s'est arrêtée avant que {{ $teacher }} ait assez entendu votre {{ $language->label() }}.</p>
            @endif
            @if ($found)
                {{-- Une formule = une langue : l'élève passe à cette langue, puis choisit sa formule d'allemand. --}}
                <p class="muted">Pour apprendre l'{{ $language->label() }}, choisissez une formule d'{{ $language->label() }} : à part de l'anglais, avec son programme et ses séances.</p>
                <form method="POST" action="{{ route('language.choose') }}">
                    @csrf
                    <input type="hidden" name="langue" value="{{ $language->slug() }}">
                    <button type="submit" class="btn btn-accent btn-next"><x-icon name="arrow-right" /> Apprendre l'{{ $language->label() }}</button>
                </form>
                <a href="{{ route('dashboard') }}">Aller à mon espace</a>
            @else
                <a class="btn btn-accent btn-next" href="{{ route('dashboard') }}"><x-icon name="home" /> Aller à mon espace</a>
            @endif
        </div>
    </section>
</x-layout>
