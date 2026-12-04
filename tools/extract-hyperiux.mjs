/**
 * Reads the props of the free Hyperiux Vault effects (vendor/hyperiux/effects,
 * one registry.json per effect) and writes manifest/hyperiux.json, in the
 * format of manifest/components.json plus the control each prop has in the
 * Hyperiux "remixer" (range bounds, select options, group).
 *
 * Usage: node tools/extract-hyperiux.mjs
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import ts from 'typescript';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const SRC = path.join(ROOT, 'vendor/hyperiux/effects');

/**
 * Props the default export declares in its TypeScript props type but the
 * registry leaves out (children of the backgrounds, the wrapped content of
 * Border Beam…), with their JSDoc.
 */
function declaredProps(file, exportName) {
  const src = fs.readFileSync(file, 'utf8');
  const ast = ts.createSourceFile(file, src, ts.ScriptTarget.Latest, true, ts.ScriptKind.TSX);
  const types = new Map();
  let fn;
  const visit = node => {
    if (ts.isInterfaceDeclaration(node)) types.set(node.name.text, node.members);
    if (ts.isTypeAliasDeclaration(node) && ts.isTypeLiteralNode(node.type)) types.set(node.name.text, node.type.members);
    if (ts.isFunctionDeclaration(node) && node.name?.text === exportName) fn = node;
    if (ts.isVariableStatement(node)) {
      for (const d of node.declarationList.declarations) {
        if (d.name.getText() === exportName && d.initializer && (ts.isArrowFunction(d.initializer) || ts.isFunctionExpression(d.initializer))) fn = d.initializer;
      }
    }
    ts.forEachChild(node, visit);
  };
  visit(ast);
  const param = fn?.parameters?.[0];
  if (!param?.type) return [];
  // Defaults written in the parameter destructuring.
  const defaults = new Map();
  if (ts.isObjectBindingPattern(param.name)) {
    for (const el of param.name.elements) {
      const v = literal(el.initializer);
      if (v !== undefined) defaults.set((el.propertyName || el.name).getText(), v);
    }
  }
  const members = ts.isTypeLiteralNode(param.type) ? param.type.members : ts.isTypeReferenceNode(param.type) ? types.get(param.type.typeName.getText()) : null;
  return (members || [])
    .filter(m => ts.isPropertySignature(m) && m.name)
    .map(m => {
      const doc = ts.getJSDocCommentsAndTags(m).filter(ts.isJSDoc).pop();
      const text = doc ? (typeof doc.comment === 'string' ? doc.comment : (doc.comment || []).map(c => c.text).join('')) : '';
      return { name: m.name.getText(), default: defaults.get(m.name.getText()), type: m.type ? m.type.getText().replace(/\s+/g, ' ') : '', description: (text || '').replace(/\s+/g, ' ').trim() };
    });
}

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
  return undefined;
}

const pascal = s => s.split('-').map(w => w[0].toUpperCase() + w.slice(1)).join('');

const out = [];
for (const cat of fs.readdirSync(SRC).sort()) {
  for (const name of fs.readdirSync(path.join(SRC, cat)).sort()) {
    const file = path.join(SRC, cat, name, 'registry.json');
    if (!fs.existsSync(file)) continue;
    const r = JSON.parse(fs.readFileSync(file, 'utf8'));
    if (r.tier !== 'free') continue;
    const props = (r.props || []).map(p => {
      const rm = p.remixer || {};
      const control = rm.enabled === false ? undefined : rm.control;
      return {
        name: p.name,
        type: p.type,
        default: p.default,
        description: (p.description || '').replace(/\s+/g, ' ').trim(),
        ...(p.label ? { label: p.label } : {}),
        hx: {
          ...(control ? { control } : {}),
          ...(rm.group ? { group: rm.group, groupTitle: rm.groupTitle || rm.group } : {}),
          ...(rm.min !== undefined ? { min: rm.min, max: rm.max, step: rm.step } : {}),
          ...(rm.options ? { options: rm.options.map(o => (typeof o === 'object' ? o : { value: o, label: String(o) })) } : {})
        }
      };
    });
    const known = new Set(props.map(p => p.name));
    for (const p of declaredProps(path.join(SRC, cat, name, r.main || 'index.tsx'), r.exportName)) {
      if (!known.has(p.name)) props.push({ ...p, undocumented: true, hx: {} });
    }
    out.push({
      name: `Hx${pascal(name)}`,
      label: r.title,
      description: r.description,
      category: 'Hyperiux',
      group: cat,
      library: 'hyperiux',
      module: `${cat}/${name}`,
      export: r.exportName,
      props
    });
  }
}

fs.writeFileSync(path.join(ROOT, 'manifest/hyperiux.json'), JSON.stringify(out, null, 1) + '\n');
console.log(`Extracted ${out.length} Hyperiux effects, ${out.reduce((n, c) => n + c.props.length, 0)} props.`);
