import { test } from 'node:test';
import assert from 'node:assert/strict';
import { open, close } from '../../public/js/how-dialog.js';

function fakeDoc() {
    const made = [];
    const doc = {
        createElement(tag) {
            const el = { tag, attrs: {}, listeners: {}, removed: false, played: 0, paused: 0,
                setAttribute(k, v) { this.attrs[k] = v; }, removeAttribute(k) { delete this.attrs[k]; this.src = undefined; },
                addEventListener(type, fn) { this.listeners[type] = fn; }, play() { this.played++; return Promise.resolve(); },
                pause() { this.paused++; }, load() {}, remove() { this.removed = true; } };
            made.push(el);
            return el;
        },
    };
    return { doc, made };
}

function fakeDialog() {
    const frame = { children: [], replaceChildren(...c) { this.children = c; } };
    const link = { focused: false, focus() { this.focused = true; } };
    const classes = new Set();
    return {
        open: false, frame, link,
        classList: { add: (c) => classes.add(c), remove: (c) => classes.delete(c), has: (c) => classes.has(c) },
        querySelector(sel) {
            if (sel === '[data-how-frame]') return frame;
            if (sel === '[data-how-next]') return { querySelector: () => link };
            if (sel === 'h2') return { textContent: 'Comment ça marche ?' };
            if (sel === 'video') return frame.children[0] ?? null;
            return null;
        },
        showModal() { this.open = true; },
        close() { this.open = false; },
    };
}

test('le toucher ouvre la fenêtre et lance la vidéo, seulement à ce moment', () => {
    const { doc } = fakeDoc();
    const dialog = fakeDialog();
    const video = open({ dataset: { src: '/comment-ca-marche/mutovox/video', poster: '/apercu' } }, dialog, doc);

    assert.equal(dialog.open, true);
    assert.equal(video.src, '/comment-ca-marche/mutovox/video');
    assert.equal(video.played, 1);
    assert.equal(dialog.frame.children[0], video);
});

test('à la fin, le bouton de l\'évaluation reçoit le focus ; la fermeture arrête la vidéo', () => {
    const { doc } = fakeDoc();
    const dialog = fakeDialog();
    const video = open({ dataset: { src: '/v' } }, dialog, doc);

    video.listeners.ended();
    assert.equal(dialog.classList.has('is-ended'), true);
    assert.equal(dialog.link.focused, true);

    close(dialog);
    assert.equal(video.paused, 1);
    assert.equal(video.src, undefined);
    assert.equal(video.removed, true);
    assert.equal(dialog.open, false);
});
