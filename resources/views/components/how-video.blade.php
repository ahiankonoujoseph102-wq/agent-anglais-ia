{{--
    « Voir comment ça marche » de l'accueil : avec une vidéo de présentation prête (version « site »), le toucher ouvre
    une fenêtre sur la page même et la vidéo démarre aussitôt (public/js/how-dialog.js) ; rien n'est téléchargé avant.
    Sans JavaScript, ou sans vidéo : la page « Comment ça marche ». À la fin de la vidéo : le bouton de l'évaluation.
--}}
@props(['video' => null])
@php
    use App\Support\Asset;
    use App\Support\Duration;
    use App\Support\Navigation;
@endphp

@if ($video)
    <p class="hero-how hero-how-play">
        <a href="{{ route('how') }}#{{ $video->key }}" data-how-play data-src="{{ route('how.video', $video->key) }}" data-poster="{{ route('how.poster', $video->key) }}" aria-haspopup="dialog">
            <span class="how-play-icon" aria-hidden="true"><x-icon name="play" /></span>
            <span>{{ __('Voir comment ça marche') }}@if ($video->duration_seconds) <span class="how-play-time">· {{ Duration::formatPrecise($video->duration_seconds) }}</span>@endif</span>
        </a>
    </p>
    <dialog class="video-dialog" id="how-dialog" aria-labelledby="how-dialog-title">
        <div class="video-dialog-box">
            <div class="video-dialog-head">
                <h2 id="how-dialog-title">{{ __('Comment ça marche ?') }}</h2>
                <button type="button" class="video-dialog-close" data-how-close aria-label="{{ __('Fermer la vidéo') }}"><x-icon name="close" /></button>
            </div>
            <div class="video-dialog-frame" data-how-frame></div>
            <div class="video-dialog-next" data-how-next>
                <a class="btn btn-accent btn-block" href="{{ Navigation::assessmentUrl() }}"><x-icon name="mic" /> {{ __('Passer mon évaluation gratuite') }}</a>
            </div>
        </div>
    </dialog>
    <script type="module" src="{{ Asset::url('js/how-dialog.js') }}"></script>
@else
    <p class="hero-how"><a href="{{ route('how') }}">{{ __('Voir comment ça marche') }}</a></p>
@endif
