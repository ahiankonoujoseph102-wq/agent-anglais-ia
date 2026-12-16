// « Voir comment ça marche » de l'accueil : la vidéo de présentation s'ouvre dans une fenêtre sur la page même et
// démarre aussitôt (le toucher autorise le son). Rien n'est téléchargé avant le toucher ; à la fermeture, la vidéo
// s'arrête et son téléchargement aussi. À la fin : le bouton de l'évaluation gratuite reçoit le focus.
// Sans JavaScript ou sans <dialog> : le lien mène à la page « Comment ça marche ».

export function open(link, dialog, doc = document) {
    const frame = dialog.querySelector('[data-how-frame]');
    const next = dialog.querySelector('[data-how-next]');
    const video = doc.createElement('video');
    video.className = 'video-dialog-player';
    video.controls = true;
    video.playsInline = true;
    video.setAttribute('playsinline', '');
    video.preload = 'auto';
    video.poster = link.dataset.poster || '';
    video.setAttribute('aria-label', dialog.querySelector('h2')?.textContent || 'Vidéo');
    video.src = link.dataset.src;
    frame.replaceChildren(video);
    dialog.classList.remove('is-ended');
    video.addEventListener('ended', () => {
        dialog.classList.add('is-ended');
        next?.querySelector('a')?.focus?.();
    });
    dialog.showModal();
    video.play?.()?.catch?.(() => {});

    return video;
}

export function close(dialog) {
    const video = dialog.querySelector('video');

    if (video) {
        video.pause?.();
        video.removeAttribute('src');
        video.load?.();
        video.remove();
    }

    if (dialog.open) {
        dialog.close();
    }
}

if (typeof document !== 'undefined') {
    const dialog = document.getElementById('how-dialog');

    if (dialog && typeof dialog.showModal === 'function') {
        for (const link of document.querySelectorAll('a[data-how-play]')) {
            link.addEventListener('click', (event) => {
                if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                    return;
                }

                event.preventDefault();
                open(link, dialog);
            });
        }

        dialog.querySelector('[data-how-close]')?.addEventListener('click', () => close(dialog));
        // Échap : le navigateur ferme la fenêtre ; on arrête aussi la vidéo.
        dialog.addEventListener('close', () => close(dialog));
        // Toucher à côté de la vidéo (sur le fond) : fermer.
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                close(dialog);
            }
        });
    }
}
