// EN LOCAL : fabrique la pastille « Teacher Joe pensif » de l'accueil (public/images/teacher-joe-pensif.webp) à
// partir de NOTRE modèle 3D (CC0), dans la même salle de classe que l'image fixe de l'accueil, cadrée sur le visage.
// Le site doit tourner (php artisan serve) : la page charge le vrai module des séances (public/js/teacher-3d.js).
// Usage : node tools/brand/teacher-expressions.mjs [adresse-du-site] [chemin-de-chromium] [--rose]
// --rose : fabrique aussi le portrait fixe de Teacher Rose (public/images/teacher-rose.webp).
// --mutovox : SEULEMENT les images de l'édition partenaire MUTOVOX (public/images/mutovox/ : portraits de Teacher Joe
// et de Teacher Rose, pastille « pensif »), avec les modèles en tenue MUTOVOX et les couleurs du décor.
import { chromium } from 'playwright-core';
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const here = fileURLToPath(new URL('.', import.meta.url));
const base = (process.argv[2] || 'http://localhost:8000').replace(/\/$/, '');
const browser = await chromium.launch({ executablePath: process.argv[3] || undefined, args: ['--use-gl=angle', '--use-angle=swiftshader', '--enable-unsafe-swiftshader'] });
const page = await browser.newPage({ viewport: { width: 576, height: 576 } });
await page.route(`${base}/__teacher-expressions`, (route) => route.fulfill({ contentType: 'text/html', body: readFileSync(here + 'teacher-expressions.html', 'utf8') }));
await page.goto(`${base}/__teacher-expressions`);
await page.waitForFunction(() => window.ready === true);

// Expression du module des séances (EXPRESSIONS de teacher-3d.js) ; nom du fichier ⇒ expression et cadrage
// (petit rond : visage seul).
const face = { target: [0, 0.70, 0], half_height: 0.2, half_width: 0.2, eye_height: 0.72 };
// Portraits fixes : cadrages EXACTS de public/images/teacher-joe.webp (retrouvé par comparaison des images) et de
// teacher-rose.webp. Les pages recadrent ces portraits sur le visage (CSS) : ne jamais changer ces cadrages.
const portrait = { target: [0, 0.47, 0], half_height: 0.45, half_width: 0.45, eye_height: 0.68 };
const rosePortrait = { target: [0, 0.47, 0], half_height: 0.42, half_width: 0.42, eye_height: 0.68 };

if (process.argv.includes('--mutovox')) {
    const palette = { accent: '#ff6b4a', primary: '#0a4f62', board: '#0d3f4d' };
    const out = here + '../../public/images/mutovox/';
    mkdirSync(out, { recursive: true });
    const jobs = [
        ['teacher-joe.webp', { names: ['neutral'], size: 560, quality: 0.8, camera: portrait, model: 'mutovox/teacher-joe', smile: 0.3 }],
        ['teacher-rose.webp', { names: ['neutral'], size: 560, quality: 0.8, camera: rosePortrait, model: 'mutovox/teacher-rose', smile: 0.45 }],
        ['teacher-joe-pensif.webp', { names: ['thinking'], size: 192, quality: 0.82, camera: face, model: 'mutovox/teacher-joe', smile: 0.3 }],
    ];
    for (const [file, options] of jobs) {
        const images = await page.evaluate((o) => window.renderExpressions(o), { settle: 1.2, palette, ...options });
        const data = Buffer.from(images[options.names[0]].split(',')[1], 'base64');
        writeFileSync(out + file, data);
        console.log('mutovox/' + file, data.length, 'octets');
    }
    await browser.close();
    process.exit(0);
}
const files = { pensif: ['thinking', face] };

for (const [file, [name, camera]] of Object.entries(files)) {
    const images = await page.evaluate((options) => window.renderExpressions(options), { names: [name], size: 192, quality: 0.82, settle: 1.2, camera });
    const data = Buffer.from(images[name].split(',')[1], 'base64');
    writeFileSync(here + `../../public/images/teacher-joe-${file}.webp`, data);
    console.log(`teacher-joe-${file}.webp`, data.length, 'octets');
}

// Portrait fixe de Teacher Rose (pages publiques, comme public/images/teacher-joe.webp) : même salle de classe,
// même cadrage que les séances (config/avatar.php → rose.camera), au repos.
if (process.argv.includes('--rose')) {
    const camera = { target: [0, 0.47, 0], half_height: 0.42, half_width: 0.42, eye_height: 0.68 };
    const images = await page.evaluate((options) => window.renderExpressions(options), { names: ['neutral'], size: 560, quality: 0.8, settle: 1.2, camera, model: 'teacher-rose', smile: 0.45 });
    const data = Buffer.from(images.neutral.split(',')[1], 'base64');
    writeFileSync(here + '../../public/images/teacher-rose.webp', data);
    console.log('teacher-rose.webp', data.length, 'octets');
}

await browser.close();
