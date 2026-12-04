/**
 * Turns manifest/components.json (+ manifest/overrides.mjs) into:
 *   includes/generated/index.php      Element index (label, category, layout…)
 *   includes/generated/elements/*.php Bricks controls and prop mapping, one file per element
 *   src/generated/registry.ts         lazy import map and runtime metadata for the front end
 *
 * Usage: node tools/generate.mjs
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import overrides from '../manifest/overrides.mjs';
import * as bloomin from '../manifest/bloomin.mjs';
import * as woo from '../manifest/woo.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const THEMES_FILE = path.join(ROOT, 'manifest/themes.json');
const MEASURED_THEMES = fs.existsSync(THEMES_FILE) ? JSON.parse(fs.readFileSync(THEMES_FILE, 'utf8')) : {};
// Elements that render no HTML text (canvas, WebGL, images), measured by
// tests/check-styles.mjs --save: no "Text style" group for them.
const TEXTLESS_FILE = path.join(ROOT, 'manifest/textless.json');
const TEXTLESS = new Set(fs.existsSync(TEXTLESS_FILE) ? JSON.parse(fs.readFileSync(TEXTLESS_FILE, 'utf8')) : []);
const components = [
  ...JSON.parse(fs.readFileSync(path.join(ROOT, 'manifest/components.json'), 'utf8')),
  // CrafterUI (vendor/crafterui), extracted by tools/extract-crafterui.mjs.
  ...JSON.parse(fs.readFileSync(path.join(ROOT, 'manifest/crafterui.json'), 'utf8')),
  // Hyperiux Vault free effects (vendor/hyperiux), extracted by tools/extract-hyperiux.mjs.
  ...JSON.parse(fs.readFileSync(path.join(ROOT, 'manifest/hyperiux.json'), 'utf8')),
  // Bloomin's own elements (src/bloomin), declared in manifest/bloomin.mjs.
  ...bloomin.components,
  // Bloomin · WooCommerce (src/bloomin/woo), declared in manifest/woo.mjs.
  ...woo.components
];
Object.assign(overrides, bloomin.overrides, woo.overrides);

/*
 * manifest/extra/*.mjs: more settings per component, merged over the ones
 * above (props and groups key by key, parts appended, anything else replaced).
 */
const EXTRA_DIR = path.join(ROOT, 'manifest/extra');
for (const file of fs.existsSync(EXTRA_DIR) ? fs.readdirSync(EXTRA_DIR).filter(f => f.endsWith('.mjs')).sort() : []) {
  const extra = (await import(path.join(EXTRA_DIR, file))).default;
  for (const [name, o] of Object.entries(extra)) {
    const base = overrides[name] || {};
    overrides[name] = {
      ...base,
      ...o,
      ...(o.props || base.props ? { props: { ...(base.props || {}), ...(o.props || {}) } } : {}),
      ...(o.parts || base.parts ? { parts: [...(base.parts || []), ...(o.parts || [])] } : {})
    };
  }
}

const CATEGORY = {
  TextAnimations: { key: 'rbb-text', label: 'React Bits · Text', icon: 'ti-text', layout: 'text' },
  Animations: { key: 'rbb-animations', label: 'React Bits · Animations', icon: 'ti-bolt', layout: 'fill' },
  Components: { key: 'rbb-components', label: 'React Bits · Components', icon: 'ti-layout-grid2', layout: 'block' },
  Backgrounds: { key: 'rbb-backgrounds', label: 'React Bits · Backgrounds', icon: 'ti-paint-roller', layout: 'background' },
  Micro: { key: 'rbb-micro', label: 'React Bits · Micro', icon: 'ti-hand-point-up', layout: 'inline' },
  CrafterUI: { key: 'rbb-crafterui', label: 'CrafterUI', icon: 'ti-star', layout: 'block' },
  Hyperiux: { key: 'rbb-hyperiux', label: 'Hyperiux', icon: 'ti-shine', layout: 'block' },
  Bloomin: { key: 'rbb-bloomin', label: 'Bloomin', icon: 'ti-heart', layout: 'block' },
  Woo: { key: 'rbb-woo', label: 'Bloomin · WooCommerce', icon: 'ti-shopping-cart', layout: 'block' }
};

/* Hyperiux sorts its effects in categories of its own: how each one sits in a Bricks page. */
const HX_LAYOUT = {
  backgrounds: 'background',
  buttons: 'inline',
  text: 'text',
  transitions: 'cursor'
};
/** Height that replaces the screen height an effect was designed for (see --rbb-vh in tools/tailwind-css.mjs). */
const HX_HEIGHT = { background: '100%', text: '60vh' };
const SCREEN_HEIGHT = /\b(?:min-|max-)?h-(?:screen|dvh|svh|lvh)\b|\[[^\]\s]*\b100[dsl]?vh\b/;

const GROUPS = {
  rbbContent: 'Content',
  rbbAppearance: 'Appearance',
  rbbAnimation: 'Animation',
  rbbInteraction: 'Interaction',
  rbbSettings: 'Settings'
};

/* ───────────── helpers ───────────── */

const kebab = s =>
  s
    .replace(/([a-z0-9])([A-Z])/g, '$1-$2')
    .replace(/([A-Z]+)([A-Z][a-z])/g, '$1-$2')
    .toLowerCase();
const words = s =>
  s
    .replace(/\[\]\./g, ' ')
    .replace(/([a-z0-9])([A-Z])/g, '$1 $2')
    .replace(/([A-Z]+)([A-Z][a-z])/g, '$1 $2')
    .replace(/[_-]+/g, ' ')
    .trim();
const title = s => {
  const w = words(s);
  return w.charAt(0).toUpperCase() + w.slice(1).toLowerCase().replace(/\b(ui|url|id|rgb|ascii|crt|svg|css|dpr|fps|cta|3d)\b/g, m => m.toUpperCase());
};
const labelOf = name => words(name).replace(/\b(Ascii|Crt)\b/g, m => m.toUpperCase());

const isColor = v =>
  typeof v === 'string' &&
  /^(#[0-9a-f]{3,8}|rgba?\(|hsla?\(|oklch\(|transparent$|var\(--|white$|black$|red$|blue$|green$|currentColor$)/i.test(v.trim());

const COLOR_NAME = /[cC]olou?r|^tint$|Tint$|^ink$|Ink$|^paper$|Paper$|^background$|Bg$|^bg|Fill$|^fill$|Stroke$|Glow$/;

function colorDefault(v) {
  if (typeof v !== 'string' || !v) return undefined;
  const s = v.trim();
  if (/^#[0-9a-f]{3,8}$/i.test(s)) return { hex: s.toLowerCase() };
  if (/^rgba?\(/i.test(s)) return { rgb: s };
  if (/^hsla?\(/i.test(s)) return { hsl: s };
  return { raw: s };
}

function decimals(n) {
  const s = String(n);
  if (s.includes('e-')) return Number(s.split('e-')[1]);
  return s.includes('.') ? s.split('.')[1].length : 0;
}

const COUNT_NAME = /count|Count|columns|rows|layers|stars|strands|iterations|Iterations|copies|Copies|repeat|echoes|levels|points|Points|sides|gridSize|decimals|visible|Index|index|samples|octaves|Cards|cards|padTo|segments|lines|Lines|arcs|ripples|blades|Ms$|fps|maxAge|Rows|Columns|ticks/;

function numberStep(name, def) {
  if (typeof def !== 'number' || !Number.isFinite(def)) return COUNT_NAME.test(name) ? 1 : 0.1;
  const d = decimals(def);
  if (d > 0) return Math.max(Number((10 ** -Math.min(d, 3)).toFixed(3)), 0.001);
  if (COUNT_NAME.test(name) || Math.abs(def) >= 10) return 1;
  return 0.1;
}

function groupOf(name, kind) {
  if (['textarea', 'children', 'html', 'image', 'images', 'items', 'strings', 'link', 'media', 'icon'].includes(kind)) return 'rbbContent';
  if (/^(text|label|title|sentence|words|texts|src|image|tag|as|prefix|suffix|placeholder|name|handle|status|caption|logo|content|description|url|href|alt|done|error|action|stub|shortcut|separator|marquee|cta|value|default)/i.test(name)) return 'rbbContent';
  if (/hover|Hover|mouse|Mouse|pointer|Pointer|cursor|Cursor|click|Click|drag|Drag|interactive|Interactive|follow|Follow|touch|Touch|magnet|Magnet|tilt|Tilt|gyro|repel|Repel|parallax|Parallax|press|Press|grab/.test(name)) return 'rbbInteraction';
  if (/speed|Speed|duration|Duration|delay|Delay|ease|Ease|easing|Easing|stagger|Stagger|loop|Loop|trigger|Trigger|intro|Intro|direction|Direction|animat|Animat|interval|Interval|autoplay|Autoplay|effect|Effect|fps|bounce|Bounce|damping|Damping|stiffness|Stiffness|spring|Spring|smoothing|Smoothing|paused|idle|Idle|scroll|Scroll|time|Time|spin|Spin|rotation|Rotation|velocity|Velocity|wobble|reveal|Reveal|once|Once|threshold|rootMargin|start|Start|end|End/.test(name)) return 'rbbAnimation';
  if (kind === 'color' || kind === 'colors' || /size|Size|width|Width|height|Height|radius|Radius|gap|Gap|font|Font|weight|Weight|opacity|Opacity|thickness|Thickness|scale|Scale|blur|Blur|glow|Glow|shadow|Shadow|theme|variant|Variant|shape|Shape|layout|Layout|columns|spacing|Spacing|border|Border|align|Align|frame|Frame|style|Style|mode|Mode|finish|preset|Preset|intensity|Intensity|contrast|brightness|saturation|grayscale|dim|fade|Fade/.test(name)) return 'rbbAppearance';
  return 'rbbSettings';
}

const SKIP_NAME = /^(className|style|ref|key|\.\.\.rest)$|ClassName$/;
const SKIP_TYPE = /=>|\bFunction\b|\bfunction\b|RefObject|\bRef</;

/** Picks the initial value shown in the builder: the demo value when it fits, else the documented default. */
function pickDefault(p, check) {
  // Demo sliders use 0 for "automatic": keep the documented default then.
  if (p.demo === 0 && p.default !== undefined && p.default !== 0 && check(p.default)) return p.default;
  if (p.demo !== undefined && p.demo !== null && check(p.demo)) return p.demo;
  if (p.default !== undefined && p.default !== null && check(p.default)) return p.default;
  return undefined;
}

/** Literal options from a type string such as `'a' | "b" | 3`. */
function literalOptions(t) {
  if (!t) return [];
  const parts = t.split('|').map(x => x.trim()).filter(Boolean);
  const out = [];
  for (const part of parts) {
    const m = part.match(/^(['"])(.*)\1$/);
    if (m) out.push(m[2]);
    else if (/^-?\d+(\.\d+)?$/.test(part)) out.push(Number(part));
  }
  return out;
}

const CSS_OPTIONS = {
  textAlign: ['left', 'center', 'right', 'justify'],
  objectFit: ['cover', 'contain', 'fill', 'none', 'scale-down'],
  mixBlendMode: ['normal', 'multiply', 'screen', 'overlay', 'darken', 'lighten', 'color-dodge', 'color-burn', 'hard-light', 'soft-light', 'difference', 'exclusion', 'hue', 'saturation', 'color', 'luminosity']
};

/** Guesses the control kind of a documented prop. Returns null to hide it. */
function guess(p) {
  const doc = (p.type || '').trim();
  let t = (p.srcType || '').trim();
  // An unresolved alias (e.g. `MagnetSpring`) says less than the documented type.
  if (!t || /^[A-Z]\w*$/.test(t)) t = doc || t;
  // `string | ((t: number) => number)`: keep the string form.
  t = t.replace(/\s*\|\s*\(\([^)]*\)\s*=>[^)]*\)/g, '').trim();
  const n = p.name;
  if (SKIP_NAME.test(n) || / /.test(n) || n.includes('[]')) return null;

  const css = (t + ' ' + doc).match(/CSSProperties\['(\w+)'\]/);
  if (css) {
    if (CSS_OPTIONS[css[1]]) return { kind: 'select', options: CSS_OPTIONS[css[1]], default: pickDefault(p, v => typeof v === 'string') };
    return { kind: 'smart', default: pickDefault(p, v => ['string', 'number'].includes(typeof v)) };
  }
  if (/^(tag|as)$/.test(n) && /ElementType/.test(t + doc)) {
    return { kind: 'select', options: ['div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span'], default: pickDefault(p, v => typeof v === 'string') };
  }

  let options = (p.options || []).filter(o => o !== '');
  if (options.length < 2) options = literalOptions(t).length >= 2 ? literalOptions(t) : literalOptions(doc);
  if (options.length >= 2) {
    return { kind: 'select', options, default: pickDefault(p, v => options.includes(v)) };
  }

  if (SKIP_TYPE.test(t)) return null;
  if (/CSSProperties|HTMLAttributes|ElementType|HTMLElement|\bElement\b|Intl\.|Handler\b/.test(t + ' ' + doc)) return null;
  if (t === 'boolean' || doc === 'boolean') return { kind: 'bool', default: pickDefault(p, v => typeof v === 'boolean') };
  if (t === 'number' || doc === 'number') {
    const def = pickDefault(p, v => typeof v === 'number' || (typeof v === 'string' && /^-?\d*\.?\d+$/.test(v.trim())));
    return { kind: 'number', default: def === undefined ? undefined : Number(def) };
  }
  if (/^on[A-Z]/.test(n) && !/^string$/.test(t)) return null;
  if (/ReactNode|ReactElement/.test(t + doc)) {
    if (/icon/i.test(n)) return { kind: 'icon' };
    return { kind: 'html', default: pickDefault(p, v => typeof v === 'string') };
  }

  const tupleColors = /^\[string(, ?string)+\]$/.test(t) || /^\[string(, ?string)+\]$/.test(doc);
  if (/^(string\[\]|Array<string( \| number)?>|string\[\] \| null|\(string \| number\)\[\])$/.test(t) || /^string\[\]/.test(doc) || tupleColors) {
    const def = pickDefault(p, v => Array.isArray(v) && v.every(x => typeof x === 'string'));
    if (COLOR_NAME.test(n) || /^colors|Colors$|gradient|palette|Stops$/i.test(n) || (def && def.length && def.every(isColor))) {
      return { kind: 'colors', default: def };
    }
    if (/image|images|img/i.test(n)) return { kind: 'images' };
    return { kind: 'strings', default: def };
  }
  if (/^\[number(, ?number)+\]$/.test(t) || /^\[number(, ?number)+\]$/.test(doc)) {
    if (!/^\[number/.test(t)) t = doc;
    const count = t.split(',').length;
    const keys = count === 2 ? ['x', 'y'] : count === 3 ? ['x', 'y', 'z'] : Array.from({ length: count }, (_, i) => String(i));
    const def = pickDefault(p, v => Array.isArray(v) && v.length === count);
    return {
      kind: 'struct',
      array: true,
      fields: Object.fromEntries(keys.map((k, i) => [k, { type: 'number', label: `${title(n)} ${k.toUpperCase()}`, default: def?.[i] }]))
    };
  }
  const struct = t.match(/^\{\s*((?:\w+\??\s*:\s*number\s*[;,]?\s*)+)\}$/) || doc.match(/^\{\s*((?:\w+\??\s*:\s*number\s*[;,]?\s*)+)\}$/);
  if (struct) {
    const keys = [...struct[1].matchAll(/(\w+)\??\s*:/g)].map(m => m[1]);
    const def = pickDefault(p, v => v && typeof v === 'object' && !Array.isArray(v));
    return {
      kind: 'struct',
      fields: Object.fromEntries(keys.map(k => [k, { type: 'number', label: `${title(n)} ${title(k)}`, default: def?.[k] }]))
    };
  }
  if (/^(string \| number|number \| string|boolean \| number|number \| boolean|string \| false|number \| number\[\]|number \| null)$/.test(t)) {
    return { kind: 'smart', default: pickDefault(p, v => ['string', 'number', 'boolean'].includes(typeof v)) };
  }
  if (/^string\b/.test(t) || /^string\b/.test(doc) || /^'?[a-z-]+'?$/.test(t) === false && /string/.test(t)) {
    const def = pickDefault(p, v => typeof v === 'string');
    if (/fontUrl|fontFamily|Font$|charset|Charset|characters|Chars$|rootMargin|ease$|easing|Ease$|path$|^d$|selector|Selector|Settings$/.test(n)) return { kind: 'text', default: def };
    if (COLOR_NAME.test(n) || isColor(def)) return { kind: 'color', default: def };
    if (/^(src|image|imageSrc|img|imageUrl|avatarUrl|iconUrl|miniAvatarUrl|frontImage|backImage|strapImage|poster|logoUrl|backgroundImage|texture|textureUrl|mask|maskImage)$/.test(n)) return { kind: 'image', default: def };
    if (/^(href|link|url|logoHref)$/.test(n)) return { kind: 'link' };
    if (/^(text|description|sentence|content|label)$/.test(n) && (def || '').length > 40) return { kind: 'textarea', default: def };
    return { kind: 'text', default: def };
  }
  return null;
}

/**
 * Control of a Hyperiux prop, from its "remixer" control (the playground of
 * vault.hyperiux.com): range bounds, select options. Props it has no control
 * for are guessed like the React Bits ones.
 */
function hxSpec(p) {
  const h = p.hx || {};
  const def = p.default;
  switch (h.control) {
    case 'range': {
      const n = typeof def === 'number' ? def : typeof def === 'string' && /^-?\d*\.?\d+$/.test(def) ? Number(def) : undefined;
      return { kind: 'number', min: h.min, max: h.max, step: h.step, default: n };
    }
    case 'checkbox':
      return { kind: 'bool', default: def === true };
    case 'color':
      return { kind: 'color', default: typeof def === 'string' ? def : undefined };
    case 'select': {
      const options = h.options.map(o => o.value);
      return {
        kind: 'select',
        options,
        labels: Object.fromEntries(h.options.map(o => [String(o.value), String(o.label)])),
        default: options.includes(def) ? def : undefined
      };
    }
    case 'text':
      if (/number/.test(p.type)) return { kind: 'smart', default: def };
      return { kind: typeof def === 'string' && def.length > 60 ? 'textarea' : 'text', default: typeof def === 'string' ? def : undefined };
    case 'json/list':
      return { kind: 'strings', default: Array.isArray(def) ? def : undefined };
  }
  if (p.type === 'color') return { kind: 'color', default: typeof def === 'string' ? def : undefined };
  if (p.type === 'string[]') return { kind: 'strings', default: Array.isArray(def) ? def : undefined };
  return guess({ ...p, srcType: p.type });
}

/* ───────────── controls ───────────── */

function fieldControl(key, f) {
  const c = { label: f.label || title(key), ...(f.description ? { description: f.description } : {}) };
  switch (f.type) {
    case 'image':
      return { ...c, type: 'image' };
    case 'link':
      return { ...c, type: 'link' };
    case 'color':
      return { ...c, type: 'color', ...(f.default ? { default: colorDefault(f.default) } : {}) };
    case 'number':
      return { ...c, type: 'number', step: f.step ?? 0.1, ...(f.default !== undefined ? { default: f.default } : {}) };
    case 'checkbox':
      return { ...c, type: 'checkbox' };
    case 'icon':
      return { ...c, type: 'icon' };
    case 'select':
      return { ...c, type: 'select', options: Object.fromEntries(f.options.map(o => [o, o === '' ? '—' : title(o)])) };
    case 'textarea':
    case 'linklist':
    case 'lines':
      return { ...c, type: 'textarea' };
    case 'editor':
      return { ...c, type: 'editor' };
    default:
      return { ...c, type: 'text', ...(f.default !== undefined ? { default: f.default } : {}) };
  }
}

function buildControl(name, spec, p, group) {
  const label = spec.label || title(name);
  const description = spec.description || (p?.description ? p.description.replace(/\s+/g, ' ').slice(0, 300) : undefined);
  const base = { tab: 'content', group, label, ...(description ? { description } : {}), ...(spec.placeholder ? { placeholder: spec.placeholder } : {}) };
  const out = {};
  const def = spec.default;
  switch (spec.kind) {
    case 'text':
    case 'children':
      out[name] = { ...base, type: name === 'children' || (typeof def === 'string' && def.length > 40) ? 'textarea' : 'text', ...(def !== undefined && def !== '' ? { default: String(def) } : {}) };
      break;
    case 'textarea':
    case 'html':
      out[name] = { ...base, type: 'textarea', ...(def ? { default: String(def) } : {}) };
      break;
    case 'number':
      out[name] = {
        ...base,
        type: 'number',
        step: spec.step ?? numberStep(name, def),
        ...(spec.min !== undefined ? { min: spec.min } : {}),
        ...(spec.max !== undefined ? { max: spec.max } : {}),
        inline: true,
        ...(typeof def === 'number' ? { default: def } : {})
      };
      break;
    case 'bool':
      out[name] = { ...base, type: 'checkbox', inline: true, ...(def === true ? { default: true } : {}) };
      break;
    case 'select': {
      const opts = Object.fromEntries(spec.options.map(o => [String(o), spec.labels?.[String(o)] ?? (typeof o === 'number' ? String(o) : title(String(o)))]));
      out[name] = {
        ...base,
        type: 'select',
        options: opts,
        inline: !spec.multiple,
        ...(spec.multiple ? { multiple: true } : {}),
        ...(def !== undefined && def !== '' ? { default: Array.isArray(def) ? def.map(String) : String(def) } : {})
      };
      break;
    }
    case 'color':
      out[name] = { ...base, type: 'color', inline: true, ...(colorDefault(def) ? { default: colorDefault(def) } : {}) };
      break;
    case 'colors':
      out[name] = {
        ...base,
        type: 'repeater',
        titleProperty: 'label',
        fields: { color: { label: 'Color', type: 'color' }, label: { label: 'Name (optional)', type: 'text' } },
        ...(Array.isArray(def) && def.length ? { default: def.map((c, i) => ({ id: `rbb${i}`, color: colorDefault(c), label: c })) } : {})
      };
      break;
    case 'strings':
      out[name] = {
        ...base,
        type: 'repeater',
        titleProperty: 'text',
        fields: { text: { label: 'Text', type: 'text' } },
        ...(Array.isArray(def) && def.length ? { default: def.map((text, i) => ({ id: `rbb${i}`, text: String(text) })) } : {})
      };
      break;
    case 'image':
      out[name] = { ...base, type: 'image', ...(def && /^https?:/.test(def) ? { default: { url: def, external: true } } : {}) };
      break;
    case 'media':
      out[name] = { ...base, type: 'image', label: `${label} (image)` };
      out[`${name}__url`] = { ...base, type: 'text', label: `${label} (video or external URL)`, description: 'Takes precedence over the image when filled. Supports dynamic data.' };
      break;
    case 'images':
      out[name] = { ...base, type: 'image-gallery', ...(spec.demo ? { description: `${description ? description + ' ' : ''}Leave empty to show the demo images.` } : {}) };
      break;
    case 'link':
      out[name] = { ...base, type: 'link' };
      break;
    case 'icon':
      out[name] = { ...base, type: 'icon' };
      break;
    case 'menu':
      // Options (the site's menus) are filled in by Element::set_controls.
      out[name] = { ...base, type: 'select', options: [], rbbMenus: true, placeholder: '—' };
      break;
    case 'smart':
      out[name] = {
        ...base,
        type: 'text',
        inline: true,
        ...(def !== undefined && def !== '' ? { default: String(def) } : {}),
        description: `${description ? description + ' ' : ''}Accepts a number, true/false or text.`
      };
      break;
    case 'struct':
      for (const [k, f] of Object.entries(spec.fields)) {
        const fc = fieldControl(k, f);
        out[`${name}__${k}`] = { ...base, ...fc, label: f.label || `${label} ${title(k)}`, inline: true, ...(f.type === 'number' ? { step: numberStep(k, f.default) } : {}) };
        delete out[`${name}__${k}`].description;
      }
      break;
    case 'items': {
      const fields = Object.fromEntries(Object.entries(spec.fields).map(([k, f]) => [k, fieldControl(k, f)]));
      out[name] = {
        ...base,
        type: 'repeater',
        ...(spec.title ? { titleProperty: spec.title } : {}),
        fields,
        ...(Array.isArray(def) && def.length ? { default: def.map((row, i) => ({ id: `rbb${i}`, ...row })) } : {}),
        ...(description ? { description } : {})
      };
      break;
    }
    default:
      throw new Error(`Unknown kind ${spec.kind} for ${name}`);
  }
  return out;
}

/* ───────────── main ───────────── */

const php = {};
const registry = [];
const skipped = [];
const adaptersDir = path.join(ROOT, 'src/adapters');
const crafterui = [];
const hyperiux = [];
const partsByFile = {};

/* CrafterUI palette tokens a component paints with, in the order of the controls. */
const PALETTE = ['background', 'foreground', 'muted-foreground', 'muted', 'border', 'primary', 'primary-foreground'];

/**
 * Style controls of a CrafterUI element: the palette colours its source uses
 * (bg-muted, text-foreground/80, var(--color-border)…) and its parts, each
 * matched once in the source and tagged at build time (vite.config.ts).
 */
/** Source files of a React Bits or Hyperiux component (and its adapter). */
function sourcesOf(c, adapterFile) {
  const walk = dir => fs.readdirSync(dir, { withFileTypes: true }).flatMap(e => (e.isDirectory() ? walk(path.join(dir, e.name)) : /\.(t|j)sx?$/.test(e.name) ? [path.join(dir, e.name)] : []));
  const dir = c.library === 'hyperiux'
    ? path.join(ROOT, 'vendor/hyperiux/effects', c.module)
    : path.join(ROOT, 'vendor/react-bits/src', c.category, c.name);
  const files = [...(adapterFile ? [path.join(adaptersDir, `${adapterFile}.tsx`)] : []), ...(fs.existsSync(dir) ? walk(dir) : [])];
  return files.map(f => [path.relative(ROOT, f).split(path.sep).join('/'), fs.readFileSync(f, 'utf8')]);
}

/**
 * Parts of a React Bits or Hyperiux component styled from Bricks: `match`, a
 * piece of the opening tag found exactly once in its sources (tagged
 * data-rbb-part at build time), or `selector`, CSS inside the element.
 */
function partsOf(c, o, adapterFile) {
  if (!o.parts) return {};
  let sources;
  const parts = o.parts.map(({ key, label, match, type, selector }) => {
    if (selector || !match) return { key, label, type: type || 'text', ...(selector ? { selector } : {}) };
    sources ||= sourcesOf(c, adapterFile);
    const found = sources.filter(([, src]) => src.split(match).length === 2);
    if (found.length !== 1) throw new Error(`${c.name}: part "${key}" must match exactly once in one file (${match})`);
    (partsByFile[found[0][0]] ||= []).push({ key, match });
    return { key, label, type: type || 'text' };
  });
  return { parts };
}

function crafteruiStyle(c, o, adapterFile) {
  const files = [
    ...(adapterFile ? [`src/adapters/${adapterFile}.tsx`] : []),
    `vendor/crafterui/registry/crafterui/ui/${c.module}.tsx`
  ];
  const sources = files.map(f => [f, fs.readFileSync(path.join(ROOT, f), 'utf8')]);
  const all = sources.map(([, src]) => src).join('\n');
  const palette = PALETTE.filter(t =>
    new RegExp(`(?:[\\w-]-|var\\(--)${t}(?![\\w-])`).test(all)
  );
  const parts = (o.parts || []).map(({ key, label, match, type, selector }) => {
    if (selector) return { key, label, type: type || 'text', selector };
    const found = sources.filter(([, src]) => src.split(match).length === 2);
    if (found.length !== 1) throw new Error(`${c.name}: part "${key}" must match exactly once (${match})`);
    (partsByFile[found[0][0]] ||= []).push({ key, match });
    return { key, label, type };
  });
  return { palette, ...(parts.length ? { parts } : {}) };
}

for (const c of components) {
  const o = overrides[c.name] || {};
  const cat = CATEGORY[c.category];
  const slug = kebab(c.name);
  if (php[slug]) throw new Error(`Two elements share the slug "${slug}" (${c.name}): rename one.`);
  const hx = c.library === 'hyperiux';
  const layout = o.layout || (hx && HX_LAYOUT[c.group]) || cat.layout;
  const hxGroups = {};
  const controls = {};
  const props = {};
  const colorPaths = [];
  const nodePaths = [];
  const used = new Set();

  const documented = new Map(c.props.map(p => [p.name, p]));
  const names = [...new Set([...c.props.map(p => p.name), ...Object.keys(o.props || {})])];

  for (const name of names) {
    const p = documented.get(name);
    const ov = o.props?.[name];
    if (ov === false) continue;
    let spec = p?.spec ? { ...p.spec } : hx && p ? hxSpec(p) : guess(p || { name, type: '' });
    if (spec && hx && p?.label && !spec.label) spec.label = p.label;
    if (ov) spec = { ...(spec || {}), ...ov, default: ov.default !== undefined ? ov.default : ov.kind && spec?.kind !== ov.kind ? undefined : spec?.default };
    if (!spec || !spec.kind) {
      if (p) skipped.push(`${c.name}.${name}: ${p.srcType || p.type}`);
      continue;
    }
    if (name === 'children' && o.slots) continue;
    // Hyperiux props keep the groups of their playground (Colour, Cursor…).
    const hxGroup = hx && p?.hx?.group;
    // A manifest spec may choose its group: content, appearance, animation, interaction or settings.
    const chosen = spec.group && (GROUPS[spec.group] ? spec.group : `rbb${spec.group[0].toUpperCase()}${spec.group.slice(1)}`);
    if (chosen && !GROUPS[chosen]) throw new Error(`${c.name}.${name}: unknown group "${spec.group}"`);
    const group = chosen || (hxGroup ? `hx_${hxGroup.replace(/\W+/g, '_')}` : p?.group || groupOf(name, spec.kind));
    if (hxGroup && !chosen) hxGroups[group] = p.hx.groupTitle;
    used.add(group);
    Object.assign(controls, buildControl(name, spec, p, group));

    const map = { kind: spec.kind };
    if (spec.kind === 'struct') {
      map.fields = Object.fromEntries(Object.entries(spec.fields).map(([k, f]) => [k, f.type]));
      if (spec.array) map.array = true;
    }
    if (spec.kind === 'items') {
      map.fields = Object.fromEntries(Object.entries(spec.fields).map(([k, f]) => [k, { type: f.type, ...(f.path ? { path: f.path } : {}), ...(f.as ? { as: f.as } : {}) }]));
      if (spec.autoId) map.autoId = spec.autoId;
      for (const [k, f] of Object.entries(spec.fields)) {
        const target = f.path || k;
        if (f.type === 'color') colorPaths.push(`${name}.*.${target}`);
        if (f.type === 'icon' || f.type === 'editor') nodePaths.push(`${name}.*.${target}`);
      }
    }
    if (spec.fallback) map.fallback = spec.fallback;
    // Demo content used while the setting was never saved (elements need something to show).
    if (spec.kind === 'items' && Array.isArray(spec.default) && spec.default.length) map.demo = spec.default.map((row, i) => ({ id: `rbb${i}`, ...row }));
    if (spec.kind === 'images' && Array.isArray(spec.demo)) map.demo = { images: spec.demo.map(url => ({ url })) };
    if (spec.kind === 'select' && spec.options.every(o => typeof o === 'number')) map.numeric = true;
    if (spec.kind === 'select' && spec.multiple) map.multiple = true;
    if (spec.kind === 'color') colorPaths.push(name);
    if (spec.kind === 'colors') colorPaths.push(`${name}.*`);
    if (spec.kind === 'icon' || spec.kind === 'html') nodePaths.push(name);
    if (spec.kind === 'children') map.kind = 'text';
    props[name] = map;
  }

  const adapterFile = c.library === 'crafterui' ? `crafterui/${c.name}` : c.name;
  const adapter = o.adapter && fs.existsSync(path.join(adaptersDir, `${adapterFile}.tsx`));
  if (o.adapter && !adapter) throw new Error(`Missing adapter src/adapters/${adapterFile}.tsx`);
  if (c.library === 'crafterui') crafterui.push({ c, adapter: adapter ? adapterFile : null });

  const groups = { ...hxGroups, ...Object.fromEntries(Object.entries(GROUPS).filter(([k]) => used.has(k))) };
  let height;
  if (hx) {
    hyperiux.push(c);
    const dir = path.join(ROOT, 'vendor/hyperiux/effects', c.module);
    const src = fs.readdirSync(dir).filter(f => f.endsWith('.tsx')).map(f => fs.readFileSync(path.join(dir, f), 'utf8')).join('\n');
    if (SCREEN_HEIGHT.test(src)) height = o.height || HX_HEIGHT[layout] || '100vh';
  }
  // Bloomin elements tag their parts themselves (data-rbb-part): no source matching.
  const style = c.library === 'crafterui'
    ? crafteruiStyle(c, o, adapter ? adapterFile : null)
    : c.library === 'bloomin'
    ? o.parts
      ? { parts: o.parts.map(({ key, label, type, selector }) => ({ key, label, type: type || 'text', ...(selector ? { selector } : {}) })) }
      : {}
    : partsOf(c, o, adapter ? adapterFile : null);
  php[slug] = {
    component: c.name,
    label: c.label || labelOf(c.name),
    category: cat.key,
    icon: cat.icon,
    layout,
    nestable: Boolean(o.slots) || layout === 'background',
    ...(o.slots ? { slots: o.slots.mode } : {}),
    ...(o.children ? { children: o.children } : {}),
    ...(o.action ? { action: o.action } : {}),
    // Backdrop of the dashboard preview: what the component is designed for.
    // manifest/themes.json holds what `npm run previews` measured (light text on light, etc.).
    theme:
      o.theme ||
      MEASURED_THEMES[slug] ||
      (c.library === 'crafterui' ? 'light' : null) ||
      (['background', 'cursor', 'fill'].includes(layout) ||
      JSON.stringify(Object.fromEntries(Object.entries(controls).filter(([, c]) => 'default' in c).map(([k, c]) => [k, c.default]))).includes('"dark"')
        ? 'dark'
        : 'light'),
    ...(c.library ? { library: c.library } : {}),
    ...(height ? { height } : {}),
    ...(o.eager ? { eager: true } : {}),
    // WooCommerce elements: registered only with WooCommerce active; `server`
    // renders their HTML in PHP (forms), `data` adds props computed in PHP.
    ...(o.requires ? { requires: o.requires } : {}),
    ...(o.server ? { server: true } : {}),
    ...(o.data ? { data: true } : {}),
    ...(o.textStyle === false || (TEXTLESS.has(slug) && o.textStyle !== true) ? { text: false } : {}),
    keywords: [...new Set(hx
      ? ['hyperiux', 'react', ...c.label.toLowerCase().split(' '), c.group]
      : c.library
      ? [c.library, 'react', ...labelOf(c.name).toLowerCase().split(' '), ...(c.keywords || [])]
      : ['react bits', 'react', ...labelOf(c.name).toLowerCase().split(' '), cat.label.split('· ')[1].toLowerCase()])],
    groups,
    controls,
    props,
    ...style
  };

  registry.push({
    slug,
    name: c.name,
    importPath: hx ? `./hyperiux/${c.module.split('/')[1]}` : c.library === 'bloomin' ? `../bloomin/${o.module || c.name}` : c.library === 'crafterui' ? `./crafterui/${c.module}` : adapter ? `../adapters/${c.name}` : `@rb/${c.category}/${c.name}/${c.name}`,
    meta: {
      layout,
      ...(colorPaths.length ? { colors: colorPaths } : {}),
      ...(nodePaths.length ? { nodes: nodePaths } : {}),
      ...(o.slots ? { slots: o.slots } : {}),
      ...(o.action ? { action: o.action } : {}),
      ...(o.fixed ? { fixed: o.fixed } : {}),
      ...(['cursor', 'overlay'].includes(layout) || o.eager ? { eager: true } : {})
    }
  });
}

/* ───────────── write PHP ───────────── */

function toPhp(v, indent = '') {
  const next = indent + '\t';
  if (v === null || v === undefined) return 'null';
  if (typeof v === 'boolean') return v ? 'true' : 'false';
  if (typeof v === 'number') return Number.isFinite(v) ? String(v) : '0';
  if (typeof v === 'string') return `'${v.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`;
  if (Array.isArray(v)) {
    if (!v.length) return '[]';
    return `[\n${v.map(x => `${next}${toPhp(x, next)}`).join(',\n')},\n${indent}]`;
  }
  const entries = Object.entries(v).filter(([, x]) => x !== undefined);
  if (!entries.length) return '[]';
  return `[\n${entries.map(([k, x]) => `${next}${toPhp(k)} => ${toPhp(x, next)}`).join(',\n')},\n${indent}]`;
}

const header = `<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run \`npm run generate\`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

`;
// Light index, loaded on every request (registration, dashboard), and one
// file per element with its controls and prop mapping, loaded only when that
// element is used or edited.
const DETAIL = ['groups', 'controls', 'props', 'children', 'palette', 'parts'];
const genDir = path.join(ROOT, 'includes/generated');
fs.rmSync(path.join(genDir, 'elements'), { recursive: true, force: true });
fs.rmSync(path.join(genDir, 'manifest.php'), { force: true });
fs.mkdirSync(path.join(genDir, 'elements'), { recursive: true });
const index = {};
for (const [slug, entry] of Object.entries(php)) {
  index[slug] = Object.fromEntries(Object.entries(entry).filter(([k]) => !DETAIL.includes(k)));
  const detail = Object.fromEntries(Object.entries(entry).filter(([k]) => DETAIL.includes(k)));
  fs.writeFileSync(path.join(genDir, 'elements', `${slug}.php`), `${header}return ${toPhp(detail)};\n`);
}
fs.writeFileSync(path.join(genDir, 'index.php'), `${header}return ${toPhp(index)};\n`);
fs.writeFileSync(
  path.join(ROOT, 'includes/generated/categories.php'),
  `${header}return ${toPhp(Object.fromEntries(Object.values(CATEGORY).map(c => [c.key, c.label])))};\n`
);

const pascal = slug => slug.split('-').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join('_');
fs.writeFileSync(
  path.join(ROOT, 'includes/generated/elements.php'),
  header.replace("defined( 'ABSPATH' ) || exit;\n", "namespace BricksReactBits\\Elements;\n\ndefined( 'ABSPATH' ) || exit;\n") +
    Object.keys(php)
      .map(slug => `final class ${pascal(slug)} extends \\BricksReactBits\\Element {\n\tpublic $name = 'rbb-${slug}';\n}\n`)
      .join('\n')
);

/* ───────────── write registry ───────────── */

const ts = `/* GENERATED FILE — do not edit by hand (run \`npm run generate\`). */
import type { Registry } from '../types';

export const registry: Registry = {
${registry
  .map(r => `  '${r.slug}': { load: () => import('${r.importPath}'), meta: ${JSON.stringify(r.meta)} }`)
  .join(',\n')}
};
`;
fs.mkdirSync(path.join(ROOT, 'src/generated'), { recursive: true });
fs.writeFileSync(path.join(ROOT, 'src/generated/registry.ts'), ts);

// One entry module per CrafterUI component: the component plus the scoped
// Tailwind stylesheet they share (loaded once, only on pages that use one).
const cuiDir = path.join(ROOT, 'src/generated/crafterui');
fs.rmSync(cuiDir, { recursive: true, force: true });
fs.mkdirSync(cuiDir, { recursive: true });
for (const { c, adapter } of crafterui) {
  fs.writeFileSync(
    path.join(cuiDir, `${c.module}.ts`),
    `/* GENERATED FILE — do not edit by hand (run \`npm run generate\`). */
import '../crafterui.css';
${adapter ? `export { default } from '../../adapters/${adapter}';` : `export { ${c.export} as default } from '@cui/ui/${c.module}';`}
`
  );
}

// Hyperiux: one entry module per effect, with the shared scoped preflight and
// the effect's own utilities (src/generated/hyperiux-css, tools/tailwind-css.mjs).
const hxDir = path.join(ROOT, 'src/generated/hyperiux');
fs.rmSync(hxDir, { recursive: true, force: true });
fs.mkdirSync(hxDir, { recursive: true });
for (const c of hyperiux) {
  const name = c.module.split('/')[1];
  const setup = (overrides[c.name]?.setup || []).map(m => `import '../../hyperiux/${m}';\n`).join('');
  fs.writeFileSync(
    path.join(hxDir, `${name}.ts`),
    `/* GENERATED FILE — do not edit by hand (run \`npm run generate\`). */
import '../hyperiux-css/base.css';
import '../hyperiux-css/${name}.css';
${setup}export { default } from '@hx/${c.module}/index';
`
  );
}

// Which element of the CrafterUI sources each part tags (read by vite.config.ts).
fs.writeFileSync(path.join(ROOT, 'src/generated/parts.json'), JSON.stringify(partsByFile, null, 1) + '\n');

const controlCount = Object.values(php).reduce((n, e) => n + Object.keys(e.controls).length, 0);
console.log(`Generated ${registry.length} elements, ${controlCount} controls.`);
if (process.argv.includes('--verbose') && skipped.length) console.log('Hidden props:\n  ' + skipped.join('\n  '));
else if (skipped.length) console.log(`${skipped.length} props hidden (run with --verbose to list them).`);
