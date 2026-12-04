/**
 * Checks that the Style tab reaches the text of every element: injects the
 * CSS Bricks writes for "Component text" and for CrafterUI parts (with a class
 * root selector, the weakest Bricks can write), then compares the computed
 * style of every visible text node.
 *
 * Usage: php tests/render-pages.php && node tests/check-styles.mjs [slug-filter] [--save]
 *   --save  writes manifest/textless.json (elements without HTML text), read by
 *           tools/generate.mjs. Full runs only.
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
const all = JSON.parse(fs.readFileSync(path.join(ROOT, 'tests/pages/index.json'), 'utf8'));
const TEXTLESS = JSON.parse(fs.readFileSync(path.join(ROOT, 'manifest/textless.json'), 'utf8'));
// Measured textless elements are checked again (so --save can refresh the list).
const pages = all.map(p => (TEXTLESS.includes(p.slug) ? { ...p, text: undefined } : p)).filter(
  p => p.layout !== 'cursor' && p.text !== false && (!filter || p.slug.includes(filter))
);

const TYPES = { '.html': 'text/html', '.js': 'text/javascript', '.css': 'text/css', '.json': 'application/json', '.svg': 'image/svg+xml', '.woff2': 'font/woff2' };
const server = http.createServer((req, res) => {
  const url = decodeURIComponent(new URL(req.url, 'http://x').pathname);
  const file = path.join(ROOT, url.startsWith('/tests/') || url.startsWith('/assets/') ? url : '/tests/pages' + url);
  if (!file.startsWith(ROOT) || !fs.existsSync(file) || fs.statSync(file).isDirectory()) return res.writeHead(404).end();
  res.writeHead(200, { 'Content-Type': TYPES[path.extname(file)] || 'application/octet-stream' });
  fs.createReadStream(file).pipe(res);
});
await new Promise(r => server.listen(0, r));
const base = `http://127.0.0.1:${server.address().port}`;
const browser = await chromium.launch({ args: ['--use-angle=swiftshader', '--enable-unsafe-swiftshader', '--ignore-gpu-blocklist'] });

const TEXT = { size: '41px', color: 'rgb(10, 200, 30)' };
const PART = { size: '23px', color: 'rgb(200, 10, 30)' };

async function check(p) {
  const context = await browser.newContext({ viewport: { width: 1100, height: 720 } });
  const page = await context.newPage();
  try {
    await page.goto(`${base}/${p.slug}.html`, { waitUntil: 'load', timeout: 20000 });
    await page.waitForSelector('[data-rbb-state="mounted"], [data-rbb-state="error"]', { timeout: 15000 }).catch(() => {});
    await page.waitForTimeout(1500);
    const css =
      `.rbb .rbb-mount.rbb-mount * { font-family: "Courier New", monospace; font-size: ${TEXT.size}; color: ${TEXT.color}; }\n` +
      (p.parts || [])
        .map(({ key, type }) =>
          `.rbb .rbb-mount.rbb-mount [data-rbb-part=${key}] {` +
          (type === 'surface' ? 'background-color: rgb(1, 2, 3);' : `font-size: ${PART.size}; color: ${PART.color};`) +
          '}'
        )
        .join('\n');
    await page.addStyleTag({ content: css });
    await page.waitForTimeout(300);
    return { ...p, ...(await page.evaluate(({ TEXT, PART, parts }) => {
      const mount = document.querySelector('[data-rbb] > .rbb-mount');
      const out = { texts: 0, bad: [], parts: [] };
      if (!mount) return out;
      const walker = document.createTreeWalker(mount, NodeFilter.SHOW_TEXT);
      for (let n = walker.nextNode(); n; n = walker.nextNode()) {
        const el = n.parentElement;
        if (!n.data.trim() || !el || el.closest('style, script, .sr-only, [aria-hidden="true"] [aria-hidden="true"]')) continue;
        const svg = Boolean(el.closest('svg'));
        const r = el.getBoundingClientRect();
        if (!r.width || !r.height) continue;
        out.texts++;
        const cs = getComputedStyle(el);
        const part = el.closest('[data-rbb-part]');
        const want = part && part.closest('.rbb-mount') === mount && !/surface/.test(part.dataset.rbbType || '') ? PART : TEXT;
        const wrong = [];
        // Values the component sets inline itself come from its own settings
        // (Color, Font size…) or animate (effect layers): not a failure.
        const own = prop => Boolean(el.style.getPropertyValue(prop)) || (prop === 'font-size' && Boolean(el.style.font));
        if (cs.fontSize !== want.size && !(part && cs.fontSize === TEXT.size) && !own('font-size')) wrong.push(`size ${cs.fontSize}`);
        // SVG text is painted with fill; the color only reaches it through currentColor.
        // Gradient text paints through a transparent color (background-clip: text).
        const clipped = cs.backgroundClip === 'text' || cs.webkitBackgroundClip === 'text';
        if (!svg && !clipped && cs.color !== want.color && !(part && cs.color === TEXT.color) && !own('color')) wrong.push(`color ${cs.color}`);
        if (svg && cs.fill !== want.color && /currentcolor/i.test(el.getAttribute('fill') || '')) wrong.push(`fill ${cs.fill}`);
        if (!/Courier/.test(cs.fontFamily) && !el.style.font && !el.style.fontFamily) wrong.push(`font ${cs.fontFamily.slice(0, 20)}`);
        if (wrong.length && out.bad.length < 3) out.bad.push(`"${n.data.trim().slice(0, 18)}" <${el.tagName.toLowerCase()} class="${String(el.className.baseVal ?? el.className).slice(0, 40)}"${el.getAttribute('style') ? ' style' : ''}>: ${wrong.join(', ')}`);
        if (wrong.length) out.wrong = (out.wrong || 0) + 1;
      }
      for (const { key, type } of parts || []) {
        const el = mount.querySelector(`[data-rbb-part=${key}]`);
        // Parts rendered only in some states (another variant, a prop left empty).
        if (!el) { out.absent = [...(out.absent || []), key]; continue; }
        const cs = getComputedStyle(el);
        if (type === 'surface' ? cs.backgroundColor !== 'rgb(1, 2, 3)' : cs.fontSize !== PART.size || cs.color !== PART.color)
          out.parts.push(`${key}: ${type === 'surface' ? cs.backgroundColor : cs.fontSize + ' ' + cs.color}`);
      }
      return out;
    }, { TEXT, PART, parts: p.parts })) };
  } catch (e) {
    return { ...p, error: String(e.message).slice(0, 150) };
  } finally {
    await context.close();
  }
}

const results = [];
const queue = [...pages];
await Promise.all(Array.from({ length: 4 }, async () => {
  while (queue.length) results.push(await check(queue.shift()));
}));
await browser.close();
server.close();

results.sort((a, b) => a.slug.localeCompare(b.slug));
const noText = results.filter(r => !r.texts && !r.error).map(r => r.slug);
// Elements left out of the check: no Component text group (textStyle: false or measured textless).
const skipped = all.filter(p => p.text === false && !TEXTLESS.includes(p.slug)).map(p => p.slug);
const bad = results.filter(r => r.error || r.wrong || (r.parts && r.parts.length));
const absent = results.filter(r => r.absent).map(r => `${r.slug} (${r.absent.join(', ')})`);
for (const r of bad) {
  console.log(`✗ ${r.slug} (${r.wrong || 0}/${r.texts} texts)${r.error ? ' ' + r.error : ''}`);
  for (const b of r.bad || []) console.log('    ' + b);
  for (const b of r.parts || []) console.log('    part ' + b);
}
console.log(`\n${results.length - bad.length - noText.length} elements follow the Style tab, ${bad.length} do not, ${noText.length} render no DOM text:`);
console.log('  ' + noText.join(', '));
if (skipped.length) console.log(`Styled through their own settings only (textStyle: false): ${skipped.join(', ')}`);
if (absent.length) console.log(`Parts not rendered in the default state (not checked): ${absent.join(', ')}`);
if (process.argv.includes('--save') && !filter) {
  fs.writeFileSync(path.join(ROOT, 'manifest/textless.json'), JSON.stringify(noText, null, 1) + '\n');
  console.log('Wrote manifest/textless.json');
}
process.exitCode = bad.length ? 1 : 0;
