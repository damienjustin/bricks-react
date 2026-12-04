/**
 * Builds build/bricks-react-bits.zip: the installable plugin (no sources, no node_modules).
 * Usage: npm run zip   (after npm run build)
 */
import fs from 'node:fs';
import path from 'node:path';
import { execFileSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const SLUG = 'bricks-react-bits';
const BUILD = path.join(ROOT, 'build');
const STAGE = path.join(BUILD, SLUG);

if (!fs.existsSync(path.join(ROOT, 'assets/dist/runtime.js'))) {
  console.error('assets/dist is missing: run `npm run build` first.');
  process.exit(1);
}

const FILES = [
  'bricks-react-bits.php',
  'readme.txt',
  'LICENSE',
  'includes',
  'assets/css',
  'assets/dist',
  'assets/models',
  'assets/img',
  'assets/licenses',
  'assets/admin',
  'assets/previews',
  'languages',
  ['vendor/react-bits/LICENSE.md', 'licenses/react-bits-LICENSE.md'],
  ['vendor/crafterui/LICENSE', 'licenses/crafterui-LICENSE.md'],
  ['vendor/hyperiux/LICENSE_EFFECTS', 'licenses/hyperiux-LICENSE_EFFECTS.txt'],
  ['vendor/hyperiux/NOTICE.txt', 'licenses/hyperiux-NOTICE.txt']
];

fs.rmSync(BUILD, { recursive: true, force: true });
fs.mkdirSync(STAGE, { recursive: true });
for (const entry of FILES) {
  const [from, to] = Array.isArray(entry) ? entry : [entry, entry];
  const src = path.join(ROOT, from);
  if (!fs.existsSync(src)) continue;
  const dest = path.join(STAGE, to);
  fs.mkdirSync(path.dirname(dest), { recursive: true });
  fs.cpSync(src, dest, { recursive: true });
}

// Hyperiux effects are MPL 2.0: their Source Code Form travels with the plugin.
execFileSync('zip', ['-r', '-q', '-X', path.join(STAGE, 'licenses/hyperiux-source.zip'), 'effects', 'LICENSE_EFFECTS', 'NOTICE.txt', 'REVISION', 'SOURCE'], { cwd: path.join(ROOT, 'vendor/hyperiux'), stdio: 'inherit' });

execFileSync('zip', ['-r', '-q', '-X', `${SLUG}.zip`, SLUG], { cwd: BUILD, stdio: 'inherit' });
const size = fs.statSync(path.join(BUILD, `${SLUG}.zip`)).size;
console.log(`build/${SLUG}.zip (${(size / 1024 / 1024).toFixed(2)} MB)`);
