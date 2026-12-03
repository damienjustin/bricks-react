"""Builds contact sheets (6x4 thumbnails) from tests/shots/*.png into tests/shots/sheets/."""
import json, os, sys
from PIL import Image, ImageDraw

root = os.path.dirname(os.path.abspath(__file__))
shots = os.path.join(root, 'shots')
out = os.path.join(shots, 'sheets')
os.makedirs(out, exist_ok=True)
only = sys.argv[1:] or None
files = sorted(f for f in os.listdir(shots) if f.endswith('.png') and (not only or f[:-4] in only))
W, H, COLS, ROWS = 330, 216, 6, 4
for page in range(0, len(files), COLS * ROWS):
    batch = files[page:page + COLS * ROWS]
    sheet = Image.new('RGB', (W * COLS, (H + 18) * ROWS), 'white')
    d = ImageDraw.Draw(sheet)
    for i, f in enumerate(batch):
        im = Image.open(os.path.join(shots, f)).convert('RGB').resize((W - 4, H - 4))
        x, y = (i % COLS) * W, (i // COLS) * (H + 18)
        sheet.paste(im, (x + 2, y + 2))
        d.text((x + 4, y + H), f[:-4], fill='black')
    name = os.path.join(out, f'sheet-{page // (COLS * ROWS) + 1:02d}.png')
    sheet.save(name)
    print(name)
