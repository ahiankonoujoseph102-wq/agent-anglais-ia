{{-- Conseils avant une conversation (« Avant de commencer », et sous Teacher Joe sur ordinateur). --}}
<li><x-icon name="pin" /> {{ __('Installez-vous dans un endroit calme.') }}</li>
<li><x-icon name="mic" /> {{ __("Le micro : après « Commencer », votre téléphone vous demande de l'autoriser. Touchez « Autoriser ». Il ne sert que pendant la séance, pour que :teacher vous entende.", ['teacher' => $teacherName ?? config('avatar.model.name')]) }}</li>
<li><x-icon name="headphones" /> {{ __('Avec des écouteurs, :teacher vous entendra mieux.', ['teacher' => $teacherName ?? config('avatar.model.name')]) }}</li>
<li><x-icon name="bubble" /> {{ __('Quand :teacher parle, votre micro est coupé : attendez « À vous de parler » pour répondre.', ['teacher' => $teacherName ?? config('avatar.model.name')]) }}</li>
<li><x-icon name="messages" /> {{ __('Vous pouvez parler français, demander de répéter ou de réexpliquer : vous avez le droit de vous tromper.') }}</li>
<li><x-icon name="wifi" /> {{ __((string) config('platform.live.disconnect_rule')) }}</li>
