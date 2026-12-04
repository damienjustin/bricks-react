/**
 * Sets the plugin version everywhere (plugin header, RBB_VERSION, readme.txt,
 * package.json, package-lock.json) and rebuilds assets/dist (committed, so a
 * plain download of the repository works too), ready to commit and push.
 * Usage: npm run release -- patch | minor | major | 1.4.0
 *
 * Pushing the commit to main makes the GitHub workflow publish the release,
 * and every site picks the update up.
 */
import fs from 'node:fs';
import { execSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const MAIN = path.join(ROOT, 'bricks-react-bits.php');
const PKG = path.join(ROOT, 'package.json');

const php = fs.readFileSync(MAIN, 'utf8');
const current = php.match(/^\s*\*\s*Version:\s*([\d.]+)/m)[1];
const arg = process.argv[2] || 'patch';
let next;
if (/^\d+\.\d+\.\d+$/.test(arg)) next = arg;
else {
  const [a, b, c] = current.split('.').map(Number);
  next = { major: `${a + 1}.0.0`, minor: `${a}.${b + 1}.0`, patch: `${a}.${b}.${c + 1}` }[arg];
}
if (!next) {
  console.error('Usage: npm run release -- patch | minor | major | x.y.z');
  process.exit(1);
}

fs.writeFileSync(
  MAIN,
  php
    .replace(/^(\s*\*\s*Version:\s*)[\d.]+/m, `$1${next}`)
    .replace(/define\( 'RBB_VERSION', '[\d.]+' \);/, `define( 'RBB_VERSION', '${next}' );`)
);
const pkg = JSON.parse(fs.readFileSync(PKG, 'utf8'));
pkg.version = next;
fs.writeFileSync(PKG, JSON.stringify(pkg, null, 2) + '\n');
const LOCK = path.join(ROOT, 'package-lock.json');
if (fs.existsSync(LOCK)) {
  const lock = JSON.parse(fs.readFileSync(LOCK, 'utf8'));
  lock.version = next;
  if (lock.packages && lock.packages['']) lock.packages[''].version = next;
  fs.writeFileSync(LOCK, JSON.stringify(lock, null, 2) + '\n');
}

const readme = path.join(ROOT, 'readme.txt');
if (fs.existsSync(readme)) {
  fs.writeFileSync(readme, fs.readFileSync(readme, 'utf8').replace(/^(Stable tag:\s*)[\d.]+/m, `$1${next}`));
}
if (!process.argv.includes('--no-build')) execSync('npm run build', { cwd: ROOT, stdio: 'inherit' });
console.log(`\n${current} → ${next}\nNow: git add -A && git commit -m "Release ${next}" && git push`);
