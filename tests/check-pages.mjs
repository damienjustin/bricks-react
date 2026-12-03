/**
 * Opens every page written by tests/render-pages.php in headless Chromium and
 * reports, per element: mount state, console errors, rendered size.
 * Screenshots go to tests/shots/ (git-ignored).
 *
 * Usage: node tests/check-pages.mjs [slug-filter] [--no-shots]
 */
import fs from 'node:fs';
import http from 'node:http';
import path from 'node:path';
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright');

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const filter = process.argv.slice(2).find(a => !a.startsWith('--'));
const shots = !process.argv.includes('--no-shots');
const pages = JSON.parse(fs.readFileSync(path.join(ROOT, 'tests/pages/index.json'), 'utf8')).filter(
  p => !filter || p.slug.includes(filter)
);

const TYPES = { '.html': 'text/html', '.js': 'text/javascript', '.css': 'text/css', '.json': 'application/json', '.svg': 'image/svg+xml', '.png': 'image/png', '.jpg': 'image/jpeg' };
const server = http.createServer((req, res) => {
  const url = decodeURIComponent(new URL(req.url, 'http://x').pathname);
  const file = path.join(ROOT, url.startsWith('/tests/') || url.startsWith('/assets/') ? url : '/tests/pages' + url);
  if (!file.startsWith(ROOT) || !fs.existsSync(file) || fs.statSync(file).isDirectory()) {
    res.writeHead(404).end();
    return;
  }
  res.writeHead(200, { 'Content-Type': TYPES[path.extname(file)] || 'application/octet-stream' });
  fs.createReadStream(file).pipe(res);
});
await new Promise(r => server.listen(0, r));
const base = `http://127.0.0.1:${server.address().port}`;

const browser = await chromium.launch({ args: ['--use-angle=swiftshader', '--enable-unsafe-swiftshader', '--ignore-gpu-blocklist'] });
const outDir = path.join(ROOT, 'tests/shots');
if (shots) fs.mkdirSync(outDir, { recursive: true });

const IGNORE = /Failed to load resource|net::ERR|picsum|GPU stall|WebGL: INVALID_OPERATION|GL_INVALID|Automatic fallback to software WebGL|favicon|swiftshader/i;

async function check(p) {
  const context = await browser.newContext({ viewport: { width: 1100, height: 720 }, deviceScaleFactor: 1 });
  const page = await context.newPage();
  const errors = [];
  page.on('console', m => m.type() === 'error' && !IGNORE.test(m.text()) && errors.push(m.text().slice(0, 300)));
  page.on('pageerror', e => errors.push(`pageerror: ${String(e.message).slice(0, 300)}`));
  try {
    await page.goto(`${base}/${p.slug}.html`, { waitUntil: 'load', timeout: 20000 });
    await page.waitForSelector('[data-rbb-state="mounted"], [data-rbb-state="error"]', { timeout: 15000 }).catch(() => {});
    await page.mouse.move(500, 360);
    await page.waitForTimeout(1800);
    await page.mouse.move(560, 400, { steps: 6 });
    await page.waitForTimeout(400);
    const info = await page.evaluate(() => {
      const el = document.querySelector('[data-rbb]');
      const r = el.getBoundingClientRect();
      const mount = el.querySelector(':scope > .rbb-mount');
      return {
        state: el.getAttribute('data-rbb-state'),
        w: Math.round(r.width),
        h: Math.round(r.height),
        nodes: mount ? mount.querySelectorAll('*').length : 0,
        canvas: el.querySelectorAll('canvas').length + document.querySelectorAll('body > canvas').length,
        fallback: Boolean(el.querySelector('.rbb-fallback'))
      };
    });
    if (shots) await page.screenshot({ path: path.join(outDir, `${p.slug}.png`) });
    return { ...p, ...info, errors };
  } catch (e) {
    return { ...p, state: 'timeout', errors: [...errors, String(e.message).slice(0, 200)] };
  } finally {
    await context.close();
  }
}

const results = [];
const queue = [...pages];
await Promise.all(
  Array.from({ length: 4 }, async () => {
    while (queue.length) {
      const p = queue.shift();
      const r = await check(p);
      results.push(r);
      const flag = r.state !== 'mounted' || r.errors.length || (!r.nodes && !r.canvas) ? '✗' : '✓';
      console.log(`${flag} ${r.slug.padEnd(22)} ${String(r.state).padEnd(8)} ${r.w}x${r.h} nodes=${r.nodes} canvas=${r.canvas}${r.errors.length ? '\n    ' + r.errors.join('\n    ') : ''}`);
    }
  })
);

await browser.close();
server.close();
results.sort((a, b) => a.slug.localeCompare(b.slug));
fs.writeFileSync(path.join(ROOT, 'tests/results.json'), JSON.stringify(results, null, 1));
const bad = results.filter(r => r.state !== 'mounted' || r.errors.length || (!r.nodes && !r.canvas));
console.log(`\n${results.length - bad.length}/${results.length} elements mounted cleanly.`);
if (bad.length) console.log('Problems:', bad.map(r => r.slug).join(', '));
