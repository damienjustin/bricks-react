/**
 * Extracts the props of the CrafterUI components (vendor/crafterui) and writes
 * manifest/crafterui.json, in the format of manifest/components.json.
 *
 * Usage: node tools/extract-crafterui.mjs
 *
 * CrafterUI documents its props in JSDoc (`/** Text. @default 33 *\/`) on the
 * `<Name>Props` interface; scalar values of the example files become demo
 * values. Item lists (images, titles) are authored in manifest/overrides.mjs.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import ts from 'typescript';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const SRC = path.join(ROOT, 'vendor/crafterui/registry/crafterui');

/** Building blocks used by other components, not components themselves. */
const SKIP = new Set(['mercury-surface', 'super-hover']);
/** Components whose element is built by an adapter (src/adapters/crafterui). */
const ADAPTED = { 'arrow-tooltip': 'ArrowTooltip' };

function literal(node) {
  if (!node) return undefined;
  if (ts.isParenthesizedExpression(node) || ts.isAsExpression(node)) return literal(node.expression);
  if (ts.isStringLiteral(node) || ts.isNoSubstitutionTemplateLiteral(node)) return node.text;
  if (ts.isNumericLiteral(node)) return Number(node.text);
  if (ts.isPrefixUnaryExpression(node) && node.operator === ts.SyntaxKind.MinusToken) {
    const v = literal(node.operand);
    return typeof v === 'number' ? -v : undefined;
  }
  if (node.kind === ts.SyntaxKind.TrueKeyword) return true;
  if (node.kind === ts.SyntaxKind.FalseKeyword) return false;
  if (ts.isArrayLiteralExpression(node)) {
    const out = node.elements.map(literal);
    return out.every(v => v !== undefined && typeof v !== 'object') ? out : undefined;
  }
  return undefined;
}

function parseDefault(raw) {
  if (raw === undefined) return undefined;
  const s = raw.trim();
  if (!s || s === 'undefined' || s === 'null') return undefined;
  if (/^-?\d*\.?\d+(e-?\d+)?$/i.test(s)) return Number(s);
  if (s === 'true' || s === 'false') return s === 'true';
  const q = s.match(/^(['"`])([\s\S]*)\1$/);
  if (q) return q[2];
  return undefined;
}

function jsdoc(member) {
  const docs = ts.getJSDocCommentsAndTags(member).filter(ts.isJSDoc);
  const doc = docs[docs.length - 1];
  if (!doc) return { description: '', def: undefined };
  const text = (typeof doc.comment === 'string' ? doc.comment : (doc.comment || []).map(c => c.text).join('')) || '';
  const tag = (doc.tags || []).find(t => t.tagName.text === 'default');
  const tagText = tag ? (typeof tag.comment === 'string' ? tag.comment : (tag.comment || []).map(c => c.text).join('')) : undefined;
  // Some comments inline "@default x" in the text.
  const inline = text.match(/@default\s+(.+)$/);
  return {
    description: text.replace(/@default\s+.+$/, '').replace(/\s+/g, ' ').trim(),
    def: parseDefault(tagText !== undefined ? tagText : inline ? inline[1] : undefined)
  };
}

function readComponent(file, exportName) {
  const src = fs.readFileSync(file, 'utf8');
  const ast = ts.createSourceFile(file, src, ts.ScriptTarget.Latest, true, ts.ScriptKind.TSX);
  const aliases = new Map();
  const interfaces = new Map();
  let fn;
  ts.forEachChild(ast, node => {
    if (ts.isTypeAliasDeclaration(node)) aliases.set(node.name.text, node.type);
    if (ts.isInterfaceDeclaration(node)) interfaces.set(node.name.text, node);
    if (ts.isFunctionDeclaration(node) && node.name && node.name.text === exportName) fn = node;
  });

  const literals = (typeNode, seen = new Set()) => {
    if (!typeNode) return { options: [], open: true };
    if (ts.isParenthesizedTypeNode(typeNode)) return literals(typeNode.type, seen);
    if (ts.isLiteralTypeNode(typeNode)) {
      if (ts.isStringLiteral(typeNode.literal)) return { options: [typeNode.literal.text], open: false };
      if (ts.isNumericLiteral(typeNode.literal)) return { options: [Number(typeNode.literal.text)], open: false };
      return { options: [], open: false };
    }
    if (ts.isUnionTypeNode(typeNode)) {
      const res = { options: [], open: false };
      for (const t of typeNode.types) {
        const r = literals(t, seen);
        res.options.push(...r.options);
        res.open = res.open || r.open;
      }
      return res;
    }
    if (ts.isTypeReferenceNode(typeNode) && ts.isIdentifier(typeNode.typeName)) {
      const n = typeNode.typeName.text;
      if (aliases.has(n) && !seen.has(n)) return literals(aliases.get(n), new Set([...seen, n]));
    }
    if (typeNode.kind === ts.SyntaxKind.UndefinedKeyword || typeNode.kind === ts.SyntaxKind.NullKeyword) return { options: [], open: false };
    return { options: [], open: true };
  };

  // Defaults written in the parameter destructuring win over @default.
  const destructured = new Map();
  const param = fn && fn.parameters[0];
  if (param && ts.isObjectBindingPattern(param.name)) {
    for (const el of param.name.elements) {
      const key = (el.propertyName || el.name).getText();
      if (el.initializer) destructured.set(key, literal(el.initializer));
    }
  }

  const iface = interfaces.get(`${exportName}Props`);
  const props = [];
  for (const m of iface ? iface.members : []) {
    if (!ts.isPropertySignature(m) || !m.name) continue;
    const name = m.name.getText().replace(/^['"]|['"]$/g, '');
    const srcType = m.type ? m.type.getText().replace(/\s+/g, ' ') : '';
    if (/=>/.test(srcType) || name === 'className' || /ClassName$/.test(name)) continue; // callbacks, Tailwind classes
    const { description, def } = jsdoc(m);
    const lit = literals(m.type);
    const d = destructured.has(name) ? destructured.get(name) : def;
    props.push({
      name,
      type: srcType,
      default: d,
      description,
      srcType,
      options: lit.options,
      closed: !lit.open,
      ...(m.questionToken ? {} : { required: true })
    });
  }
  return props;
}

/** Literal attribute values of `<Name …/>` in the example file. */
function readDemo(file, exportName) {
  if (!fs.existsSync(file)) return {};
  const src = fs.readFileSync(file, 'utf8');
  const ast = ts.createSourceFile(file, src, ts.ScriptTarget.Latest, true, ts.ScriptKind.TSX);
  const out = {};
  const visit = node => {
    if ((ts.isJsxSelfClosingElement(node) || ts.isJsxOpeningElement(node)) && node.tagName.getText() === exportName) {
      for (const a of node.attributes.properties) {
        if (!ts.isJsxAttribute(a)) continue;
        const key = a.name.getText();
        if (!a.initializer) out[key] = true;
        else if (ts.isStringLiteral(a.initializer)) out[key] = a.initializer.text;
        else if (ts.isJsxExpression(a.initializer)) {
          const v = literal(a.initializer.expression);
          if (v !== undefined) out[key] = v;
        }
      }
    }
    ts.forEachChild(node, visit);
  };
  visit(ast);
  return out;
}

const pascal = s => s.split('-').map(w => w[0].toUpperCase() + w.slice(1)).join('');
const out = [];
for (const file of fs.readdirSync(path.join(SRC, 'ui')).sort()) {
  const module = file.replace(/\.tsx$/, '');
  if (SKIP.has(module)) continue;
  const src = fs.readFileSync(path.join(SRC, 'ui', file), 'utf8');
  const exported = ADAPTED[module] || (src.match(/^export function ([A-Z]\w+)/m) || [])[1] || pascal(module);
  const props = ADAPTED[module] ? [] : readComponent(path.join(SRC, 'ui', file), exported);
  const demo = readDemo(path.join(SRC, 'examples', `${module}-demo.tsx`), exported);
  for (const p of props) if (p.name in demo) p.demo = demo[p.name];
  out.push({ name: pascal(module), category: 'CrafterUI', library: 'crafterui', module, export: exported, props });
}

fs.writeFileSync(path.join(ROOT, 'manifest/crafterui.json'), JSON.stringify(out, null, 1) + '\n');
console.log(`Extracted ${out.length} CrafterUI components, ${out.reduce((n, c) => n + c.props.length, 0)} props.`);
