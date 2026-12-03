/**
 * Dashboard thumbnails: photographs every element in Chromium and writes
 * assets/previews/<slug>.webp (560×350).
 *
 * Usage: npm run previews [-- slug-filter]
 * Needs PHP, Python 3 with Pillow, and Playwright's Chromium. Works offline:
 * remote images are replaced by local stand-ins (tools/fixture-photos.py).
 */
import fs from 'node:fs';
import http from 'node:http';
import path from 'node:path';
import os from 'node:os';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright');

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const OUT = path.join(ROOT, 'assets/previews');
const PHOTOS = path.join(ROOT, 'tests/fixtures/photos');
const filter = process.argv[2];

if (!fs.existsSync(PHOTOS)) execFileSync('python3', [path.join(ROOT, 'tools/fixture-photos.py'), PHOTOS], { stdio: 'inherit' });
execFileSync('php', [path.join(ROOT, 'tests/render-pages.php'), '--capture'], { stdio: 'inherit' });

const photos = fs.readdirSync(PHOTOS).filter(f => f.endsWith('.jpg')).sort();
const pages = JSON.parse(fs.readFileSync(path.join(ROOT, 'tests/pages/index.json'), 'utf8')).filter(p => !filter || p.slug.includes(filter));

const TYPES = { '.html': 'text/html', '.js': 'text/javascript', '.css': 'text/css', '.glb': 'model/gltf-binary', '.jpg': 'image/jpeg', '.png': 'image/png', '.svg': 'image/svg+xml' };
const server = http.createServer((req, res) => {
  const url = decodeURIComponent(new URL(req.url, 'http://x').pathname);
  const file = path.join(ROOT, url.startsWith('/assets/') || url.startsWith('/tests/') ? url : '/tests/pages' + url);
  if (!file.startsWith(ROOT) || !fs.existsSync(file) || fs.statSync(file).isDirectory()) return res.writeHead(404).end();
  res.writeHead(200, { 'Content-Type': TYPES[path.extname(file)] || 'application/octet-stream' });
  fs.createReadStream(file).pipe(res);
});
await new Promise(r => server.listen(0, r));
const base = `http://127.0.0.1:${server.address().port}`;

const hash = s => [...s].reduce((h, c) => (h * 31 + c.charCodeAt(0)) >>> 0, 7);
const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'rbb-previews-'));
fs.mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch({ args: ['--use-gl=swiftshader', '--enable-unsafe-swiftshader', '--ignore-gpu-blocklist'] });

async function shoot(p) {
  const page = await browser.newPage({ viewport: { width: 960, height: 600 }, deviceScaleFactor: 1 });
  await page.route('**/*', route => {
    const url = route.request().url();
    if (url.startsWith(base)) return route.continue();
    if (route.request().resourceType() === 'image' || /\.(jpe?g|png|webp|avif)(\?|$)/i.test(url)) {
      return route.fulfill({ path: path.join(PHOTOS, photos[hash(url) % photos.length]), contentType: 'image/jpeg' });
    }
    return route.abort();
  });
  try {
    await page.goto(`${base}/${p.slug}.html`, { waitUntil: 'load', timeout: 20000 });
    await page.waitForSelector('[data-rbb-state="mounted"], [data-rbb-state="error"]', { timeout: 15000 }).catch(() => {});
    // A short mouse path: cursor effects leave a trail, hover effects wake up.
    for (let i = 0; i <= 24; i++) {
      const a = (i / 24) * Math.PI * 1.6;
      await page.mouse.move(480 + Math.cos(a) * 260, 300 + Math.sin(a * 1.3) * 140);
      await page.waitForTimeout(45);
    }
    await page.waitForTimeout(1400);
    const file = path.join(tmp, `${p.slug}.png`);
    await page.screenshot({ path: file });
    return file;
  } finally {
    await page.close();
  }
}

let done = 0;
const queue = [...pages];
const failed = [];
await Promise.all(
  Array.from({ length: Math.min(4, os.cpus().length) }, async () => {
    for (let p; (p = queue.shift()); ) {
      try {
        await shoot(p);
      } catch (e) {
        failed.push(`${p.slug}: ${e.message.split('\n')[0]}`);
      }
      process.stdout.write(`\r${++done}/${pages.length}`);
    }
  })
);
await browser.close();
server.close();

execFileSync('python3', ['-c', `
import sys, os
from PIL import Image
src, out = sys.argv[1], sys.argv[2]
for f in sorted(os.listdir(src)):
    im = Image.open(os.path.join(src, f)).convert('RGB').resize((560, 350), Image.LANCZOS)
    im.save(os.path.join(out, f[:-4] + '.webp'), 'WEBP', quality=72, method=6)
`, tmp, OUT]);
fs.rmSync(tmp, { recursive: true, force: true });

const size = fs.readdirSync(OUT).reduce((s, f) => s + fs.statSync(path.join(OUT, f)).size, 0);
console.log(`\n${pages.length - failed.length} thumbnails in assets/previews (${(size / 1024 / 1024).toFixed(1)} MB total)`);
if (failed.length) console.log('Failed:\n' + failed.join('\n'));
