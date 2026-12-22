// « Essai des voix gratuites » (administration) : voix du téléphone (speechSynthesis) et Kokoro dans le navigateur.
// Page d'essai seulement : rien n'est envoyé au serveur, rien ne change pour les élèves.

const FR_TEXT = 'Très bien ! Maintenant, dites-le en anglais.';
const EN_TEXT = 'Great job! How much is it? Repeat after me: How much is it?';
const LESSON = [
    ['fr', 'Très bien ! Maintenant, dites-le en anglais.'],
    ['en', 'How much is it?'],
    ['fr', 'Répétez après moi.'],
    ['en', 'How much is it? Great job!'],
];

const synth = window.speechSynthesis;
let voices = [];

function say(text, voice) {
    return new Promise((resolve) => {
        const u = new SpeechSynthesisUtterance(text);
        if (voice) {
            u.voice = voice;
            u.lang = voice.lang;
        }
        u.rate = 0.9;
        u.onend = resolve;
        u.onerror = resolve;
        synth.speak(u);
    });
}

function fill() {
    voices = synth.getVoices().filter((v) => /^(fr|en)/i.test(v.lang));
    const none = document.getElementById('phone-voices-none');
    none.hidden = voices.length > 0;

    for (const [id, prefix] of [['phone-fr', 'fr'], ['phone-en', 'en']]) {
        const select = document.getElementById(id);
        const current = select.value;
        select.innerHTML = '';
        voices.filter((v) => v.lang.toLowerCase().startsWith(prefix)).forEach((v) => {
            const option = new Option(`${v.name} (${v.lang})`, v.voiceURI);
            select.add(option);
        });
        if (current) select.value = current;
    }

    const list = document.getElementById('phone-list');
    list.innerHTML = '';
    voices.forEach((v) => {
        const li = document.createElement('li');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-outline';
        button.textContent = `Écouter ${v.name} (${v.lang})`;
        button.addEventListener('click', () => {
            synth.cancel();
            say(v.lang.toLowerCase().startsWith('fr') ? FR_TEXT : EN_TEXT, v);
        });
        li.append(button);
        list.append(li);
    });
}

if (synth) {
    fill();
    synth.addEventListener?.('voiceschanged', fill);
    document.getElementById('phone-play').addEventListener('click', async () => {
        synth.cancel();
        const byUri = (id) => voices.find((v) => v.voiceURI === document.getElementById(id).value);
        for (const [lang, text] of LESSON) {
            await say(text, byUri(lang === 'fr' ? 'phone-fr' : 'phone-en'));
        }
    });
} else {
    document.getElementById('phone-voices-none').hidden = false;
}

// Kokoro : chargé seulement au toucher (environ 90 mégaoctets).
let tts = null;
let audioContext = null;
const status = document.getElementById('kokoro-status');

document.getElementById('kokoro-load').addEventListener('click', async (event) => {
    if (tts) return;
    event.currentTarget.disabled = true;
    status.textContent = 'Chargement de Kokoro… (la première fois peut prendre une à deux minutes)';
    try {
        const { KokoroTTS } = await import('https://cdn.jsdelivr.net/npm/kokoro-js@1/+esm');
        tts = await KokoroTTS.from_pretrained('onnx-community/Kokoro-82M-v1.0-ONNX', { dtype: 'q8', device: 'wasm' });
        status.textContent = 'Kokoro est prêt : touchez une voix.';
        document.getElementById('kokoro-list').hidden = false;
    } catch (error) {
        status.textContent = 'Kokoro n\'a pas pu se charger sur ce téléphone (' + (error?.message ?? 'erreur') + ').';
        event.currentTarget.disabled = false;
    }
});

document.getElementById('kokoro-list').addEventListener('click', async (event) => {
    const button = event.target.closest('[data-kokoro]');
    if (!button || !tts) return;
    audioContext ??= new AudioContext();
    await audioContext.resume();
    status.textContent = 'Préparation de la phrase…';
    try {
        const audio = await tts.generate(EN_TEXT, { voice: button.dataset.kokoro });
        const buffer = audioContext.createBuffer(1, audio.audio.length, audio.sampling_rate);
        buffer.copyToChannel(audio.audio, 0);
        const source = audioContext.createBufferSource();
        source.buffer = buffer;
        source.connect(audioContext.destination);
        source.start();
        status.textContent = '';
    } catch (error) {
        status.textContent = 'La phrase n\'a pas pu être préparée (' + (error?.message ?? 'erreur') + ').';
    }
});
