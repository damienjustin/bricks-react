/**
 * Translations: extracts the PHP strings to languages/bricks-react-bits.pot,
 * then compiles every languages/*.po into the .mo WordPress loads.
 * Usage: npm run i18n
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const LANG = path.join(ROOT, 'languages');
const DOMAIN = 'bricks-react-bits';

/* Extract */
const files = ['bricks-react-bits.php', ...fs.readdirSync(path.join(ROOT, 'includes')).filter(f => f.endsWith('.php')).map(f => `includes/${f}`)];
const re = /\b(?:__|_e|esc_html__|esc_html_e|esc_attr__|esc_attr_e)\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'bricks-react-bits'/g;
const ids = new Map();
for (const f of files) {
  const src = fs.readFileSync(path.join(ROOT, f), 'utf8');
  for (const m of src.matchAll(re)) {
    const id = m[1].replace(/\\'/g, "'").replace(/\\\\/g, '\\');
    if (!ids.has(id)) ids.set(id, `${f}:${src.slice(0, m.index).split('\n').length}`);
  }
}
const q = s => `"${s.replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\n/g, '\\n')}"`;
fs.mkdirSync(LANG, { recursive: true });
fs.writeFileSync(
  path.join(LANG, `${DOMAIN}.pot`),
  `msgid ""\nmsgstr ""\n"Content-Type: text/plain; charset=UTF-8\\n"\n"X-Domain: ${DOMAIN}\\n"\n\n` +
    [...ids].map(([id, ref]) => `#: ${ref}\nmsgid ${q(id)}\nmsgstr ""\n`).join('\n')
);

/* Compile */
function parsePo(text) {
  const out = new Map();
  let cur = null;
  let field = null;
  const unq = s => JSON.parse(s.replace(/\\(?!["\\nt])/g, '\\\\'));
  for (const line of text.split('\n')) {
    const t = line.trim();
    if (t.startsWith('msgid ')) {
      if (cur) out.set(cur.id, cur.str);
      cur = { id: unq(t.slice(6)), str: '' };
      field = 'id';
    } else if (t.startsWith('msgstr ')) {
      cur.str = unq(t.slice(7));
      field = 'str';
    } else if (t.startsWith('"') && cur) {
      cur[field] += unq(t);
    }
  }
  if (cur) out.set(cur.id, cur.str);
  return out;
}

function mo(entries) {
  const list = [...entries].filter(([id, str]) => str !== '' || id === '').sort(([a], [b]) => (Buffer.from(a) < Buffer.from(b) ? -1 : 1));
  const n = list.length;
  const ids = list.map(([id]) => Buffer.from(id, 'utf8'));
  const strs = list.map(([, s]) => Buffer.from(s, 'utf8'));
  const headerSize = 28;
  const idTable = headerSize;
  const strTable = idTable + n * 8;
  let offset = strTable + n * 8;
  const idOffsets = ids.map(b => {
    const o = [b.length, offset];
    offset += b.length + 1;
    return o;
  });
  const strOffsets = strs.map(b => {
    const o = [b.length, offset];
    offset += b.length + 1;
    return o;
  });
  const buf = Buffer.alloc(offset);
  buf.writeUInt32LE(0x950412de, 0);
  buf.writeUInt32LE(0, 4);
  buf.writeUInt32LE(n, 8);
  buf.writeUInt32LE(idTable, 12);
  buf.writeUInt32LE(strTable, 16);
  buf.writeUInt32LE(0, 20);
  buf.writeUInt32LE(offset, 24);
  idOffsets.forEach(([len, off], i) => {
    buf.writeUInt32LE(len, idTable + i * 8);
    buf.writeUInt32LE(off, idTable + i * 8 + 4);
    ids[i].copy(buf, off);
  });
  strOffsets.forEach(([len, off], i) => {
    buf.writeUInt32LE(len, strTable + i * 8);
    buf.writeUInt32LE(off, strTable + i * 8 + 4);
    strs[i].copy(buf, off);
  });
  return buf;
}

for (const f of fs.readdirSync(LANG).filter(f => f.endsWith('.po'))) {
  const entries = parsePo(fs.readFileSync(path.join(LANG, f), 'utf8'));
  const missing = [...ids.keys()].filter(id => !entries.get(id));
  fs.writeFileSync(path.join(LANG, f.replace(/\.po$/, '.mo')), mo(entries));
  console.log(`${f}: ${entries.size - 1} strings${missing.length ? `, ${missing.length} untranslated:\n  ${missing.join('\n  ')}` : ''}`);
}
console.log(`${DOMAIN}.pot: ${ids.size} strings`);
