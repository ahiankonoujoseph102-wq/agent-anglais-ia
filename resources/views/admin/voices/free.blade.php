<x-layout title="Essai des voix gratuites" :indexable="false">
    @include('admin.nav')

    <h1>Essai des voix gratuites</h1>
    <p>
        Écoutez ici, sur votre téléphone, des voix qui ne coûtent rien. Rien ne change pour les élèves : cette page sert
        seulement à choisir si l'une d'elles est assez belle pour les séances.
    </p>
    <p class="muted small">
        Pour comparer, la voix actuelle de {{ config('avatar.model.name') }} s'entend dans une séance ou dans
        « <a href="{{ route('admin.voices.index') }}">Essai des voix</a> » (« Écouter en séance »).
    </p>

    <section class="card" id="voix-telephone">
        <h2>1. Les voix de ce téléphone</h2>
        <p class="muted small">
            Fabriquées par le téléphone lui-même, gratuites. Elles changent d'un téléphone à l'autre : un élève avec un
            vieux téléphone peut avoir une voix moins belle.
        </p>
        <p id="phone-voices-none" class="alert" hidden>Ce navigateur ne propose aucune voix. Essayez avec Chrome sur votre téléphone.</p>

        <h3>Un moment de cours (français puis anglais)</h3>
        <label for="phone-fr">Voix française</label>
        <select id="phone-fr"></select>
        <label for="phone-en">Voix anglaise</label>
        <select id="phone-en"></select>
        <p><button type="button" class="btn btn-accent" id="phone-play"><x-icon name="play" /> Écouter un moment de cours</button></p>
        <p class="muted small" id="phone-script">
            « Très bien ! Maintenant, dites-le en anglais. » · « How much is it? » · « Répétez après moi. » · « How much is it? Great job! »
        </p>

        <h3>Toutes les voix, une par une</h3>
        <ul class="free-voice-list" id="phone-list"></ul>
    </section>

    <section class="card" id="voix-kokoro">
        <h2>2. Kokoro (voix libre, anglais seulement)</h2>
        <p class="muted small">
            Modèle de voix gratuit, utilisable pour un site commercial (licence Apache 2.0). Il tourne ici DANS le
            téléphone : le premier chargement télécharge environ 90 mégaoctets (une seule fois, de préférence en wifi),
            puis chaque phrase se prépare en quelques secondes. Il ne parle pas bien français.
        </p>
        <p><button type="button" class="btn btn-outline" id="kokoro-load"><x-icon name="download" /> Charger Kokoro (environ 90 mégaoctets)</button></p>
        <p class="muted small" id="kokoro-status" role="status"></p>
        <ul class="free-voice-list" id="kokoro-list" hidden>
            @foreach (['am_michael' => 'Michael (homme)', 'am_fenrir' => 'Fenrir (homme)', 'am_puck' => 'Puck (homme)', 'af_heart' => 'Heart (femme)', 'af_bella' => 'Bella (femme)', 'af_nicole' => 'Nicole (femme)'] as $voice => $label)
                <li><button type="button" class="btn btn-outline" data-kokoro="{{ $voice }}"><x-icon name="play" /> {{ $label }}</button></li>
            @endforeach
        </ul>
    </section>

    <script type="module" src="{{ \App\Support\Asset::url('js/free-voices.js') }}"></script>
</x-layout>
