"""Abstract stand-in photos for offline thumbnail captures (tools/previews.mjs).
Usage: python3 tools/fixture-photos.py <out-dir>"""
import math, random, sys, os
from PIL import Image, ImageFilter

out = sys.argv[1]
os.makedirs(out, exist_ok=True)
PALETTES = [
    [(255, 94, 58), (255, 149, 0), (40, 20, 70)], [(82, 39, 255), (124, 255, 103), (10, 10, 30)],
    [(0, 180, 216), (144, 224, 239), (3, 4, 94)], [(255, 0, 110), (131, 56, 236), (58, 134, 255)],
    [(244, 162, 97), (231, 111, 81), (38, 70, 83)], [(42, 157, 143), (233, 196, 106), (38, 70, 83)],
    [(255, 190, 11), (251, 86, 7), (255, 0, 110)], [(6, 214, 160), (17, 138, 178), (7, 59, 76)],
    [(239, 71, 111), (255, 209, 102), (6, 214, 160)], [(205, 180, 219), (255, 200, 221), (189, 224, 254)],
    [(20, 33, 61), (252, 163, 17), (229, 229, 229)], [(96, 108, 56), (221, 161, 94), (40, 54, 24)],
]
for i in range(24):
    rnd = random.Random(i)
    pal = PALETTES[i % len(PALETTES)]
    w = h = 400
    img = Image.new('RGB', (w, h))
    px = img.load()
    blobs = [(rnd.uniform(0, w), rnd.uniform(0, h), rnd.uniform(60, 170), pal[k % 3]) for k in range(7)]
    for y in range(h):
        for x in range(w):
            tot = 0.0; acc = [0.0, 0.0, 0.0]
            for bx, by, r, c in blobs:
                d = math.exp(-((x - bx) ** 2 + (y - by) ** 2) / (r * r))
                tot += d
                for k in range(3): acc[k] += c[k] * d
            base = pal[2]
            f = min(1.0, tot)
            px[x, y] = tuple(int(base[k] * (1 - f) + (acc[k] / tot if tot else 0) * f) for k in range(3))
    img = img.resize((800, 800), Image.BICUBIC).filter(ImageFilter.GaussianBlur(2))
    img.save(os.path.join(out, f'photo-{i:02d}.jpg'), quality=85)
print('ok', out)
