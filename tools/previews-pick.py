"""Picks the best shot of each element and writes the dashboard thumbnails.

Usage: previews-pick.py <shots dir> <out dir> <json {slug: theme}>
Prints {slug: theme} for the elements shot on both backdrops: the one kept.
"""
import json
import os
import sys

from PIL import Image, ImageChops

src, out, themes = sys.argv[1], sys.argv[2], json.loads(sys.argv[3])
W, H = 560, 350


def background(im):
    """Most common colour along the border."""
    w, h = im.size
    border = [im.getpixel((x, y)) for x in range(0, w, 8) for y in (1, h - 2)]
    border += [im.getpixel((x, y)) for y in range(0, h, 8) for x in (1, w - 2)]
    return max(set(border), key=border.count)


def measure(im):
    """(coverage 0..1, content bounding box) against the backdrop."""
    small = im.resize((im.width // 4, im.height // 4))
    bg = Image.new('RGB', small.size, background(small))
    mask = ImageChops.difference(small, bg).convert('L').point(lambda v: 255 if v > 24 else 0)
    box = mask.getbbox()
    coverage = mask.histogram()[255] / (small.width * small.height)
    return coverage, (tuple(v * 4 for v in box) if box else None)


def crop(im, box):
    """Zooms on small content, keeping 16:10 and at most 3x."""
    if not box:
        return im
    x0, y0, x1, y1 = box
    bw, bh = x1 - x0, y1 - y0
    if bw > im.width * 0.55 or bh > im.height * 0.55:
        return im
    w = max(bw * 1.7, bh * 1.7 * 1.6, im.width / 3)
    w = min(w, im.width)
    h = w / 1.6
    cx, cy = (x0 + x1) / 2, (y0 + y1) / 2
    left = min(max(cx - w / 2, 0), im.width - w)
    top = min(max(cy - h / 2, 0), im.height - h)
    return im.crop((round(left), round(top), round(left + w), round(top + h)))


kept = {}
for slug, theme in themes.items():
    shots = {}
    for kind in ('rest', 'motion', 'flip'):
        f = os.path.join(src, f'{slug}.{kind}.png')
        if os.path.exists(f):
            im = Image.open(f).convert('RGB')
            shots[kind] = (im, *measure(im))
    if 'rest' not in shots:
        continue
    best = 'rest'
    rest = shots['rest'][1]
    if rest < 0.02:
        # Nearly empty at rest: a moving pointer or the other backdrop may show more.
        for kind in ('motion', 'flip'):
            if kind in shots and shots[kind][1] > max(shots[best][1] * 1.8, 0.0006):
                best = kind
    im, _, box = shots[best]
    crop(im, box).resize((W, H), Image.LANCZOS).save(os.path.join(out, f'{slug}.webp'), 'WEBP', quality=74, method=6)
    if 'flip' in shots:
        kept[slug] = ('light' if theme == 'dark' else 'dark') if best == 'flip' else theme

print(json.dumps(kept))
