"""
Marque de l'édition partenaire MUTOVOX (PLATFORM_EDITION=partner), à lancer EN LOCAL : python3 tools/brand/partner-brand.py
Logos fournis par la partenaire (décembre 2026, bleu pétrole et corail), originaux dans docs/brand/mutovox/ :
logo-horizontal.png, logo-vertical.png, logo-blanc.png (sur fond bleu pétrole), symbole.png. Ils ne sont jamais
redessinés : le fond est seulement rendu transparent (bords adoucis), puis les fichiers du site sont produits :
public/brand/mutovox/, public/icons/mutovox/, resources/pdf/mutovox/, public/images/partage-mutovox.jpg.
Les fichiers de Talkami ne sont jamais touchés. Bibliothèques : Pillow et numpy (police Sora, OFL, resources/pdf).
"""
from pathlib import Path

import numpy as np
from PIL import Image, ImageDraw, ImageFilter, ImageFont

ROOT = Path(__file__).resolve().parents[2]
SOURCE = ROOT / 'docs/brand/mutovox'
BOLD = str(ROOT / 'resources/pdf/sora-bold.ttf')
REGULAR = str(ROOT / 'resources/pdf/sora-regular.ttf')

# Couleurs mesurées sur les logos fournis (gardées identiques à public/css/mutovox.css).
PETROL = (10, 79, 98)
CORAL = (255, 107, 74)
WHITE = (255, 255, 255)


def cut_out(path: Path, background, foregrounds, seal: int = 0) -> Image.Image:
    """Rend transparent le fond relié aux bords (jamais l'intérieur du dessin) et adoucit le bord :
    chaque pixel du bord est séparé entre le fond et la couleur du dessin la plus proche."""
    rgb = Image.open(path).convert('RGB')
    w, h = rgb.size
    marker = (1, 2, 3)
    filled = rgb.copy()
    for x, y in ((0, 0), (w - 1, 0), (0, h - 1), (w - 1, h - 1), (w // 2, 0), (w // 2, h - 1), (0, h // 2), (w - 1, h // 2)):
        if filled.getpixel((x, y)) != marker:
            ImageDraw.floodfill(filled, (x, y), marker, thresh=70)
    bg = np.all(np.asarray(filled) == marker, axis=2)

    # Bande du bord : quelques pixels de part et d'autre de la limite du fond.
    mask = Image.fromarray((bg * 255).astype(np.uint8))
    band = np.asarray(mask.filter(ImageFilter.MaxFilter(7))) > 0
    band &= ~(np.asarray(mask.filter(ImageFilter.MinFilter(7))) > 0)

    c = np.asarray(rgb).astype(np.float64)
    B = np.array(background, dtype=np.float64)
    alpha = np.where(bg, 0.0, 1.0)
    color = c.copy()
    best_err = np.full((h, w), np.inf)
    best_alpha = np.zeros((h, w))
    best_color = np.zeros((h, w, 3))
    for f in foregrounds:
        F = np.array(f, dtype=np.float64)
        d = F - B
        a = np.clip(((c - B) @ d) / (d @ d), 0.0, 1.0)
        err = np.linalg.norm(c - (B + a[..., None] * d), axis=2)
        better = err < best_err
        best_err = np.where(better, err, best_err)
        best_alpha = np.where(better, a, best_alpha)
        best_color = np.where(better[..., None], F, best_color)
    alpha = np.where(band, best_alpha, alpha)
    color = np.where(band[..., None], best_color, color)
    out = np.dstack([color, alpha * 255]).round().clip(0, 255).astype(np.uint8)
    im = Image.fromarray(out, 'RGBA')
    return im.crop(im.getbbox())


def pad(im: Image.Image, ratio: float, square: bool = False, fill=(0, 0, 0, 0)) -> Image.Image:
    m = round(max(im.size) * ratio)
    w, h = im.width + 2 * m, im.height + 2 * m
    if square:
        w = h = max(w, h)
    out = Image.new('RGBA', (w, h), fill)
    out.alpha_composite(im, ((w - im.width) // 2, (h - im.height) // 2))
    return out


def width(im: Image.Image, target: int) -> Image.Image:
    return im.resize((target, round(im.height * target / im.width)), Image.LANCZOS)


def save_webp(im: Image.Image, path: Path, target: int):
    width(im, target).save(path, 'WEBP', quality=92, method=6)


def segments(alpha: np.ndarray, axis: int) -> list[tuple[int, int]]:
    """Plages pleines (au moins un pixel visible) le long d'un axe : colonnes (axis=0) ou lignes (axis=1)."""
    full = (alpha > 40).any(axis=axis)
    out, start = [], None
    for i, on in enumerate(full):
        if on and start is None:
            start = i
        elif not on and start is not None:
            out.append((start, i))
            start = None
    if start is not None:
        out.append((start, len(full)))
    return out


def compact(logo: Image.Image, symbol: Image.Image) -> Image.Image:
    """Symbole et mot MUTOVOX sur une ligne, sans le slogan (illisible à la taille de l'en-tête)."""
    a = np.asarray(logo)[..., 3]
    cols = segments(a, 0)
    # Après le symbole : le trait de séparation éventuel (très fin), puis le texte.
    nxt = 2 if cols[1][1] - cols[1][0] < logo.width * 0.02 else 1
    text_x = cols[nxt][0]
    text = logo.crop((text_x, 0, logo.width, logo.height))
    rows = segments(np.asarray(text)[..., 3], 1)
    word = text.crop((0, rows[0][0], text.width, rows[0][1]))
    word = word.crop(word.getbbox())
    height = round(word.height * 1.55)
    mark = symbol.resize((round(symbol.width * height / symbol.height), height), Image.LANCZOS)
    gap = round(height * 0.22)
    out = Image.new('RGBA', (mark.width + gap + word.width, height), (0, 0, 0, 0))
    out.alpha_composite(mark, (0, 0))
    out.alpha_composite(word, (mark.width + gap, (height - word.height) // 2))
    return out


def on_color(symbol: Image.Image, size: int, ratio: float, fill) -> Image.Image:
    """Symbole centré sur un carré de couleur unie (icônes : Google n'aime pas la transparence)."""
    im = Image.new('RGBA', (size, size), fill + (255,) if len(fill) == 3 else fill)
    inner = round(size * ratio)
    s = symbol.copy()
    s.thumbnail((inner, inner), Image.LANCZOS)
    im.alpha_composite(s, ((size - s.width) // 2, (size - s.height) // 2))
    return im.convert('RGB')


def main():
    brand = ROOT / 'public/brand/mutovox'
    icons = ROOT / 'public/icons/mutovox'
    pdf = ROOT / 'resources/pdf/mutovox'
    for folder in (brand, icons, pdf):
        folder.mkdir(parents=True, exist_ok=True)

    on_white = [PETROL, CORAL, (5, 79, 98), (254, 106, 47), (252, 115, 78)]
    horizontal = cut_out(SOURCE / 'logo-horizontal.png', WHITE, on_white)
    vertical = cut_out(SOURCE / 'logo-vertical.png', WHITE, on_white)
    symbol = cut_out(SOURCE / 'symbole.png', WHITE, on_white)
    light = cut_out(SOURCE / 'logo-blanc.png', (10, 75, 92), [WHITE, CORAL, (252, 115, 78)])

    # En-tête (fond clair) et pied de page (fond bleu pétrole) : affichés à environ 130 pixels de large.
    light_symbol = light.crop((0, 0, segments(np.asarray(light)[..., 3], 0)[0][1], light.height))
    light_symbol = light_symbol.crop(light_symbol.getbbox())
    save_webp(compact(horizontal, symbol), brand / 'logo-horizontal-320.webp', 320)
    save_webp(compact(light, light_symbol), brand / 'logo-blanc-320.webp', 320)
    width(horizontal, 1200).save(brand / 'logo-horizontal.png', optimize=True)
    width(pad(vertical, 0.04), 800).save(brand / 'logo-vertical.png', optimize=True)
    width(symbol, 600).save(brand / 'symbole.png', optimize=True)

    # PDF (attestation, documents de révision) : logo blanc sur le bandeau bleu pétrole.
    width(light, 480).save(pdf / 'logo-blanc.png', optimize=True)

    # Icônes du site (fond blanc uni) et de l'application.
    for size in (48, 96, 192):
        on_color(symbol, size, 0.9, WHITE).save(icons / f'favicon-{size}.png', optimize=True)
    on_color(symbol, 48, 0.9, WHITE).save(icons / 'favicon.ico', sizes=[(16, 16), (32, 32), (48, 48)])
    on_color(symbol, 180, 0.82, WHITE).save(icons / 'apple-touch-icon.png', optimize=True)
    for size in (192, 512):
        on_color(symbol, size, 0.84, WHITE).save(icons / f'icon-{size}.png', optimize=True)
    # Adaptative : le dessin dans la zone sûre (environ 66 % au centre), fond blanc jusqu'aux bords.
    on_color(symbol, 512, 0.62, WHITE).save(icons / 'icon-maskable-512.png', optimize=True)

    # Image de partage 1200 × 630 : bleu pétrole, logo blanc, slogan, Teacher Joe en tenue MUTOVOX à droite
    # (public/images/mutovox/teacher-joe.webp : tools/brand/teacher-expressions.mjs --mutovox, à faire avant).
    share = Image.new('RGBA', (1200, 630), PETROL + (255,))
    teacher = Image.open(ROOT / 'public/images/mutovox/teacher-joe.webp').convert('RGBA').resize((500, 500), Image.LANCZOS)
    share.alpha_composite(teacher, (660, 130))
    logo = light.copy()
    logo.thumbnail((560, 190), Image.LANCZOS)
    share.alpha_composite(logo, (60, 110))
    d = ImageDraw.Draw(share)
    slogan = ImageFont.truetype(BOLD, 44)
    small = ImageFont.truetype(REGULAR, 30)
    d.text((64, 340), 'Trouve ta voix,', font=slogan, fill=WHITE)
    d.text((64, 395), 'et parle au monde', font=slogan, fill=CORAL)
    d.text((64, 480), 'Anglais · Allemand · Français', font=small, fill=WHITE)
    d.text((64, 525), 'Évaluation orale gratuite', font=small, fill=(205, 227, 232, 255))
    share.convert('RGB').save(ROOT / 'public/images/partage-mutovox.jpg', quality=86, optimize=True, progressive=True)
    print('MUTOVOX : logos, icônes, PDF et image de partage prêts.')


if __name__ == '__main__':
    main()
