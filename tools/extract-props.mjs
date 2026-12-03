/**
 * Extracts the documented props of every React Bits component.
 *
 * Usage:  node tools/extract-props.mjs <path-to-react-bits-checkout>
 *
 * Reads the `propData` table of each demo page (name, type, default, description)
 * and writes manifest/components.json. That file is committed: the generator
 * (tools/generate.mjs) turns it into Bricks controls without needing the checkout.
 */
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import ts from 'typescript';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const RB = path.resolve(process.argv[2] || '');
if (!process.argv[2] || !fs.existsSync(path.join(RB, 'src/demo'))) {
  console.error('Usage: node tools/extract-props.mjs <path-to-react-bits-checkout>');
  process.exit(1);
}

const CATEGORIES = ['TextAnimations', 'Animations', 'Components', 'Backgrounds', 'Micro'];

/** Evaluates a literal-only expression (strings, numbers, arrays, objects, concatenation). */
function evaluate(node, scope) {
  if (!node) return undefined;
  if (ts.isParenthesizedExpression(node) || ts.isAsExpression(node)) return evaluate(node.expression, scope);
  if (ts.isStringLiteral(node) || ts.isNoSubstitutionTemplateLiteral(node)) return node.text;
  if (ts.isNumericLiteral(node)) return Number(node.text);
  if (node.kind === ts.SyntaxKind.TrueKeyword) return true;
  if (node.kind === ts.SyntaxKind.FalseKeyword) return false;
  if (node.kind === ts.SyntaxKind.NullKeyword) return null;
  if (ts.isPrefixUnaryExpression(node) && node.operator === ts.SyntaxKind.MinusToken) return -evaluate(node.operand, scope);
  if (ts.isTemplateExpression(node)) {
    let out = node.head.text;
    for (const span of node.templateSpans) out += String(evaluate(span.expression, scope) ?? '') + span.literal.text;
    return out;
  }
  if (ts.isBinaryExpression(node) && node.operatorToken.kind === ts.SyntaxKind.PlusToken) {
    return evaluate(node.left, scope) + evaluate(node.right, scope);
  }
  if (ts.isArrayLiteralExpression(node)) {
    const out = [];
    for (const el of node.elements) {
      if (ts.isSpreadElement(el)) out.push(...(evaluate(el.expression, scope) || []));
      else out.push(evaluate(el, scope));
    }
    return out;
  }
  if (ts.isObjectLiteralExpression(node)) {
    const out = {};
    for (const p of node.properties) {
      if (ts.isPropertyAssignment(p)) out[p.name.getText().replace(/^['"]|['"]$/g, '')] = evaluate(p.initializer, scope);
      else if (ts.isShorthandPropertyAssignment(p)) out[p.name.text] = evaluate(scope.get(p.name.text), scope);
      else if (ts.isSpreadAssignment(p)) Object.assign(out, evaluate(p.expression, scope) || {});
    }
    return out;
  }
  if (ts.isIdentifier(node) && scope.has(node.text)) return evaluate(scope.get(node.text), scope);
  return undefined;
}

function readDemo(file) {
  const src = fs.readFileSync(file, 'utf8');
  const ast = ts.createSourceFile(file, src, ts.ScriptTarget.Latest, true, ts.ScriptKind.JSX);
  const scope = new Map();
  // Collect declarations at any depth (some demos build propData inside the component).
  const visit = node => {
    if (ts.isVariableDeclaration(node) && ts.isIdentifier(node.name) && !scope.has(node.name.text)) {
      scope.set(node.name.text, node.initializer);
    }
    ts.forEachChild(node, visit);
  };
  visit(ast);
  let table = scope.get('propData');
  // useMemo(() => [...], deps)
  if (table && ts.isCallExpression(table) && /useMemo$/.test(table.expression.getText())) {
    const fn = table.arguments[0];
    table = fn && ts.isArrowFunction(fn) ? fn.body : undefined;
    if (table && ts.isParenthesizedExpression(table)) table = table.expression;
    if (table && ts.isBlock(table)) {
      const ret = table.statements.find(ts.isReturnStatement);
      table = ret?.expression;
    }
  }
  const propData = evaluate(table, scope);
  const defaults = evaluate(scope.get('DEFAULT_PROPS'), scope) || {};
  return { propData: Array.isArray(propData) ? propData : [], demoDefaults: defaults };
}

/** Parses a documented default ("\"p\"", "0.5", "true", "['#fff']") into a JS value when possible. */
function parseDefault(raw) {
  if (raw === undefined || raw === null) return undefined;
  if (typeof raw !== 'string') return raw;
  const s = raw.trim();
  if (s === '' || s === '-' || s === '—' || s === 'undefined') return undefined;
  if (/^-?\d*\.?\d+(e-?\d+)?$/i.test(s)) return Number(s);
  if (s === 'true' || s === 'false') return s === 'true';
  if (s === 'null') return null;
  const quoted = s.match(/^(['"`])([\s\S]*)\1$/);
  if (quoted) return quoted[2];
  if (/^[[{]/.test(s)) {
    try {
      const ast = ts.createSourceFile('x.ts', `(${s})`, ts.ScriptTarget.Latest, true);
      const v = evaluate(ast.statements[0].expression, new Map());
      if (v !== undefined && !JSON.stringify(v).includes('null')) return v;
    } catch {}
  }
  return { raw: s };
}

/**
 * Reads the component's own Props interface and resolves local type aliases,
 * so a prop typed `RaysOrigin` becomes its list of string literals.
 */
function readSource(file, name) {
  const src = fs.readFileSync(file, 'utf8');
  const ast = ts.createSourceFile(file, src, ts.ScriptTarget.Latest, true, ts.ScriptKind.TSX);
  const aliases = new Map();
  const interfaces = new Map();
  ts.forEachChild(ast, node => {
    if (ts.isTypeAliasDeclaration(node)) aliases.set(node.name.text, node.type);
    if (ts.isInterfaceDeclaration(node)) interfaces.set(node.name.text, node);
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
    if (typeNode.kind === ts.SyntaxKind.UndefinedKeyword) return { options: [], open: false };
    return { options: [], open: true, other: typeNode.getText() };
  };
  const props = new Map();
  const iface = interfaces.get(`${name}Props`) || aliases.get(`${name}Props`);
  const members = iface ? (ts.isInterfaceDeclaration(iface) ? iface.members : ts.isTypeLiteralNode(iface) ? iface.members : []) : [];
  for (const m of members) {
    if (!ts.isPropertySignature(m) || !m.name) continue;
    const key = m.name.getText().replace(/^['"]|['"]$/g, '');
    const lit = literals(m.type);
    props.set(key, { srcType: m.type ? m.type.getText().replace(/\s+/g, ' ') : '', options: lit.options, closed: !lit.open, ...(m.questionToken ? {} : { required: true }) });
  }
  return props;
}

const out = [];
for (const category of CATEGORIES) {
  const dir = path.join(ROOT, 'vendor/react-bits/src', category);
  for (const name of fs.readdirSync(dir).sort()) {
    const demo = path.join(RB, 'src/demo', category, `${name}Demo.jsx`);
    const { propData, demoDefaults } = fs.existsSync(demo) ? readDemo(demo) : { propData: [], demoDefaults: {} };
    const source = readSource(path.join(dir, name, `${name}.tsx`), name);
    out.push({
      name,
      category,
      props: propData
        .filter(p => p && p.name)
        .map(p => ({
          name: String(p.name).trim(),
          type: String(p.type ?? '').trim(),
          default: parseDefault(p.default),
          demo: demoDefaults[p.name],
          description: String(p.description ?? '').trim(),
          ...(source.get(String(p.name).trim()) || {})
        }))
    });
  }
}

fs.mkdirSync(path.join(ROOT, 'manifest'), { recursive: true });
fs.writeFileSync(path.join(ROOT, 'manifest/components.json'), JSON.stringify(out, null, 1) + '\n');
console.log(`Extracted ${out.length} components, ${out.reduce((n, c) => n + c.props.length, 0)} props.`);
const empty = out.filter(c => !c.props.length).map(c => c.name);
if (empty.length) console.log('No documented props:', empty.join(', '));
