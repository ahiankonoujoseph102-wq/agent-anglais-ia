{{--
    « Inviter un ami sur WhatsApp » (page de résultat de l'évaluation, « Mon espace ») : discret, aucun envoi
    automatique, aucune donnée envoyée à la plateforme. WhatsApp s'ouvre avec le message prérempli
    (App\Support\FriendInvite : ni nom ni niveau), l'apprenant choisit le contact.
--}}
<section {{ $attributes->class(['invite-friend']) }} aria-labelledby="inviter-un-ami">
    <h2 id="inviter-un-ami">{{ __('Un ami veut parler anglais ?') }}</h2>
    <p class="muted small">{{ __("Invitez-le à passer l'évaluation orale gratuite avec :teachers. Vous choisissez le contact dans WhatsApp.", ['teachers' => \App\Support\Teachers\Teachers::names(' '.__('ou').' ')]) }}</p>
    <a class="btn btn-outline invite-friend-btn" href="{{ \App\Support\FriendInvite::url(auth()->user()) }}" target="_blank" rel="noopener"><x-icon name="whatsapp" /> {{ __('Inviter un ami sur WhatsApp') }}</a>
</section>
