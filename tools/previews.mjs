/**
 * Dashboard thumbnails: photographs every element in Chromium and writes
 * assets/previews/<slug>.webp (560×350).
 *
 * Each element is shot three ways: at rest, while the pointer is still moving
 * (cursor trails), and on the opposite backdrop. The fullest picture wins;
 * small elements are cropped around their content. When the opposite
 * backdrop wins (light text on a light page…), manifest/themes.json records
 * it and `npm run generate` uses it for the dashboard's live preview too.
 *
 * Usage: npm run previews [-- slug,other-slug]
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
const pages = JSON.parse(fs.readFileSync(path.join(ROOT, 'tests/pages/index.json'), 'utf8')).filter(p => !filter || filter.split(',').some(f => p.slug.includes(f)));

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

// Layouts whose backdrop is a choice (backgrounds and fills paint their own).
const FLIPPABLE = ['block', 'inline', 'text', 'overlay'];
// Menus: a soft backdrop under the bar, then the state worth showing.
const STEPS = {
  'pill-navbar': { hover: '.pn-pill li:nth-child(3) a' },
  'split-nav': { hover: '.sn-side a' },
  'dropdown-nav': { hover: '.dn-parent' },
  'drawer-menu': { click: '.bm-burger' },
  'circle-menu': { click: '.cm-button' },
  'curtain-menu': { click: '.bm-burger' },
  'image-menu': { click: '.bm-burger', hover: '.im-links li:nth-child(2) a' },
  'tab-bar-nav': { hover: '.tbn li:nth-child(2) a' },
  // WooCommerce: small controls are enlarged, windows opened.
  'cart-button': { zoom: 3, bg: false },
  'add-to-cart-button': { zoom: 2, bg: false },
  'wishlist-button': { zoom: 3, click: '.wb', bg: false },
  'quantity-stepper': { zoom: 2.5, bg: false },
  'variation-swatches': { zoom: 2, bg: false },
  'quick-view': { click: '.qv-btn', bg: false },
  'account-menu': { zoom: 1.6, click: '.am-btn', bg: false },
  'sale-countdown': { zoom: 2, bg: false },
  'stock-bar': { zoom: 1.6, bg: false },
  'free-shipping-bar': { zoom: 1.4, bg: false },
  'sticky-add-to-cart': { zoom: 1.4, bg: false }
};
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
      // CORS header: WebGL components upload these photos as textures.
      return route.fulfill({
        path: path.join(PHOTOS, photos[hash(url) % photos.length]),
        contentType: 'image/jpeg',
        headers: { 'Access-Control-Allow-Origin': '*' }
      });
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
    const steps = STEPS[p.slug];
    if (steps) {
      if (steps.bg !== false) await page.evaluate(() => (document.body.style.background = 'linear-gradient(135deg, #dbeafe, #fce7f3)'));
      if (steps.zoom) await page.evaluate(z => (document.body.style.zoom = String(z)), steps.zoom);
      if (steps.click) await page.click(steps.click);
      if (steps.click) await page.waitForTimeout(1600);
      if (steps.hover) await page.hover(steps.hover);
      await page.waitForTimeout(900);
      await page.screenshot({ path: path.join(tmp, `${p.slug}.rest.png`) });
      return;
    }
    await page.screenshot({ path: path.join(tmp, `${p.slug}.rest.png`) });
    // Pointer still moving: trails and cursor effects are visible.
    for (let i = 0; i <= 16; i++) {
      const a = (i / 16) * Math.PI * 2;
      await page.mouse.move(480 + Math.cos(a) * 200, 300 + Math.sin(a) * 120);
      await page.waitForTimeout(16);
    }
    await page.screenshot({ path: path.join(tmp, `${p.slug}.motion.png`) });
    // CrafterUI elements switch palette with their Color scheme, not the page backdrop.
    if (FLIPPABLE.includes(p.layout) && p.library !== 'crafterui') {
      await page.mouse.move(-10, -10);
      await page.evaluate(dark => {
        document.documentElement.className = 'rbb-preview rbb-preview--' + (dark ? 'dark' : 'light');
        document.body.style.background = dark ? '#0b0b10' : '#f4f4f5';
        document.body.style.color = dark ? '#f4f4f5' : '#111';
      }, p.theme !== 'dark');
      await page.waitForTimeout(500);
      await page.screenshot({ path: path.join(tmp, `${p.slug}.flip.png`) });
    }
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

const themesFile = path.join(ROOT, 'manifest/themes.json');
const themes = fs.existsSync(themesFile) ? JSON.parse(fs.readFileSync(themesFile, 'utf8')) : {};
const picked = JSON.parse(
  execFileSync('python3', [path.join(ROOT, 'tools/previews-pick.py'), tmp, OUT, JSON.stringify(Object.fromEntries(pages.map(p => [p.slug, p.theme])))]).toString()
);
for (const [slug, theme] of Object.entries(picked)) themes[slug] = theme;
fs.writeFileSync(themesFile, JSON.stringify(Object.fromEntries(Object.entries(themes).sort()), null, 2) + '\n');
fs.rmSync(tmp, { recursive: true, force: true });

const size = fs.readdirSync(OUT).reduce((s, f) => s + fs.statSync(path.join(OUT, f)).size, 0);
const flipped = Object.entries(picked).filter(([slug, theme]) => pages.find(p => p.slug === slug).theme !== theme);
if (flipped.length) console.log(`\nBackdrop switched for ${flipped.map(([s]) => s).join(', ')}: run npm run generate.`);
console.log(`\n${pages.length - failed.length} thumbnails in assets/previews (${(size / 1024 / 1024).toFixed(1)} MB total)`);
if (failed.length) console.log('Failed:\n' + failed.join('\n'));
