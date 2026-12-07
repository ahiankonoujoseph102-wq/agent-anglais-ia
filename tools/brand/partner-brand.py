"""
Marque de l'édition partenaire MUTOVOX (PLATFORM_EDITION=partner), à lancer EN LOCAL : python3 tools/brand/partner-brand.py
Nom et slogan choisis par la partenaire : MUTO = le courage (allemand « Mut »), VOX = la voix (latin).
Dessin original (aucune ressource tierce) : un « M » blanc sur pastille bleu nuit et trois ondes de voix orange,
puis le mot MUTOVOX (« MUTO » bleu nuit ou blanc, « VOX » orange), police Sora (OFL, resources/pdf).
Fichiers produits : public/brand/mutovox/, public/icons/mutovox/, resources/pdf/mutovox/, public/images/partage-mutovox.jpg.
Les fichiers de Talkami ne sont jamais touchés.
"""
from pathlib import Path
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parents[2]
BOLD = str(ROOT / 'resources/pdf/sora-bold.ttf')
REGULAR = str(ROOT / 'resources/pdf/sora-regular.ttf')
NAVY = (14, 42, 92, 255)
ORANGE = (255, 122, 26, 255)
WHITE = (255, 255, 255, 255)
SS = 4  # suréchantillonnage : bords lisses après réduction


def mark(size: int, background=NAVY, radius_ratio=0.24, padding=0.0) -> Image.Image:
    """Pastille carrée arrondie : « M » blanc et trois ondes orange en haut à droite."""
    s = size * SS
    im = Image.new('RGBA', (s, s), (0, 0, 0, 0))
    d = ImageDraw.Draw(im)
    pad = int(s * padding)
    box = (pad, pad, s - pad, s - pad)
    inner = s - 2 * pad
    d.rounded_rectangle(box, radius=int(inner * radius_ratio), fill=background)
    font = ImageFont.truetype(BOLD, int(inner * 0.62))
    l, t, r, b = d.textbbox((0, 0), 'M', font=font)
    x = pad + inner * 0.40 - (r - l) / 2 - l
    y = pad + inner * 0.56 - (b - t) / 2 - t
    d.text((x, y), 'M', font=font, fill=WHITE)
    # Ondes de la voix : arcs concentriques autour d'un point en haut à droite.
    cx, cy = pad + inner * 0.72, pad + inner * 0.30
    width = max(SS, int(inner * 0.05))
    for k, rad in enumerate((0.07, 0.13, 0.19)):
        rr = inner * rad
        d.arc((cx - rr, cy - rr, cx + rr, cy + rr), start=-60, end=30, fill=ORANGE, width=width)
    return im.resize((size, size), Image.LANCZOS)


LIGHT_NAVY = (38, 72, 140, 255)  # pastille du logo blanc : visible sur le bandeau bleu nuit


def wordmark(height: int, muto=NAVY, with_mark=True) -> Image.Image:
    """Logo horizontal : pastille puis « MUTO » et « VOX » (orange), fond transparent."""
    h = height * SS
    font = ImageFont.truetype(BOLD, int(h * 0.62))
    probe = ImageDraw.Draw(Image.new('RGBA', (1, 1)))
    w1 = probe.textlength('MUTO', font=font)
    w2 = probe.textlength('VOX', font=font)
    gap = int(h * 0.22) if with_mark else 0
    m = h if with_mark else 0
    width = int(m + gap + w1 + w2 + h * 0.04)
    im = Image.new('RGBA', (width, h), (0, 0, 0, 0))
    if with_mark:
        badge = mark(height, background=LIGHT_NAVY if muto == WHITE else NAVY)
        im.alpha_composite(badge.resize((h, h), Image.LANCZOS), (0, 0))
    d = ImageDraw.Draw(im)
    l, t, r, b = d.textbbox((0, 0), 'MUTOVOX', font=font)
    y = (h - (b - t)) / 2 - t
    d.text((m + gap, y), 'MUTO', font=font, fill=muto)
    d.text((m + gap + w1, y), 'VOX', font=font, fill=ORANGE)
    return im.resize((max(1, width // SS), height), Image.LANCZOS)


def save_webp(im: Image.Image, path: Path, width: int):
    path.parent.mkdir(parents=True, exist_ok=True)
    ratio = width / im.width
    im.resize((width, round(im.height * ratio)), Image.LANCZOS).save(path, 'WEBP', quality=92, method=6)


def on_white(size: int, ratio=0.86) -> Image.Image:
    """Icône du site sur fond blanc uni (Google n'aime pas la transparence)."""
    im = Image.new('RGBA', (size, size), WHITE)
    inner = round(size * ratio)
    im.alpha_composite(mark(inner), ((size - inner) // 2, (size - inner) // 2))
    return im.convert('RGB')


def main():
    brand = ROOT / 'public/brand/mutovox'
    icons = ROOT / 'public/icons/mutovox'
    pdf = ROOT / 'resources/pdf/mutovox'
    for folder in (brand, icons, pdf):
        folder.mkdir(parents=True, exist_ok=True)

    dark = wordmark(220)
    light = wordmark(220, muto=WHITE)
    save_webp(dark, brand / 'logo-horizontal-320.webp', 320)
    save_webp(light, brand / 'logo-blanc-320.webp', 320)
    dark.save(brand / 'logo-horizontal.png', optimize=True)

    # Logo vertical (données structurées) : pastille au-dessus du mot.
    big = mark(560)
    word = wordmark(180, with_mark=False)
    vertical = Image.new('RGBA', (max(big.width, word.width) + 80, big.height + word.height + 120), (0, 0, 0, 0))
    vertical.alpha_composite(big, ((vertical.width - big.width) // 2, 20))
    vertical.alpha_composite(word, ((vertical.width - word.width) // 2, big.height + 70))
    vertical.save(brand / 'logo-vertical.png', optimize=True)

    # PDF (attestation, documents de révision) : logo blanc sur le bandeau bleu nuit.
    pdf_logo = wordmark(132, muto=WHITE)
    pdf_logo.resize((480, round(pdf_logo.height * 480 / pdf_logo.width)), Image.LANCZOS).save(pdf / 'logo-blanc.png', optimize=True)

    # Icônes du site et de l'application.
    for size in (48, 96, 192):
        on_white(size).save(icons / f'favicon-{size}.png', optimize=True)
    on_white(48).save(icons / 'favicon.ico', sizes=[(16, 16), (32, 32), (48, 48)])
    on_white(180, ratio=0.9).save(icons / 'apple-touch-icon.png', optimize=True)
    for size in (192, 512):
        mark(size, radius_ratio=0.0).convert('RGB').save(icons / f'icon-{size}.png', optimize=True)
    # Adaptative : le dessin dans la zone sûre (80 %), fond bleu nuit jusqu'aux bords.
    maskable = Image.new('RGBA', (512, 512), NAVY)
    maskable.alpha_composite(mark(410, radius_ratio=0.0), (51, 51))
    maskable.convert('RGB').save(icons / 'icon-maskable-512.png', optimize=True)

    # Image de partage 1200 × 630 : bleu nuit, mot MUTOVOX, slogan, Teacher Joe à droite (dans le carré central).
    share = Image.new('RGBA', (1200, 630), NAVY)
    teacher = Image.open(ROOT / 'public/images/teacher-joe.webp').convert('RGBA').resize((500, 500), Image.LANCZOS)
    share.alpha_composite(teacher, (640, 130))
    share.alpha_composite(wordmark(110, muto=WHITE), (70, 150))
    d = ImageDraw.Draw(share)
    slogan = ImageFont.truetype(BOLD, 44)
    small = ImageFont.truetype(REGULAR, 30)
    d.text((72, 310), 'Trouve ta voix,', font=slogan, fill=WHITE)
    d.text((72, 365), 'et parle au monde', font=slogan, fill=ORANGE)
    d.text((72, 450), 'Anglais · Allemand · Français', font=small, fill=WHITE)
    d.text((72, 495), 'Évaluation orale gratuite', font=small, fill=(200, 212, 235, 255))
    share.convert('RGB').save(ROOT / 'public/images/partage-mutovox.jpg', quality=86, optimize=True, progressive=True)
    print('MUTOVOX : logos, icônes, PDF et image de partage prêts.')


if __name__ == '__main__':
    main()
