{{-- Panneau d'aide de la connexion et de l'inscription (grand écran) : Teacher Joe et trois faits vérifiés. --}}
@php($teacher = config('avatar.model.name'))
<figure class="aside-teacher">
    <span class="aside-face"><img src="{{ \App\Support\Asset::url(config('platform.brand.portrait')) }}" width="560" height="560" alt="" loading="lazy" decoding="async"></span>
    <figcaption><strong>{{ $teacher }}</strong> {{ __("Votre professeur d'anglais à l'oral") }}</figcaption>
</figure>
<ul class="hero-points">
    <li><x-icon name="check-circle" /> {{ __('Évaluation orale gratuite de :minutes minutes', ['minutes' => config('platform.assessment.max_minutes')]) }}</li>
    <li><x-icon name="check-circle" /> {{ __('Votre niveau, de A1 à C2') }}</li>
    <li><x-icon name="check-circle" /> {{ __('Paiement par Mobile Money') }}</li>
</ul>
