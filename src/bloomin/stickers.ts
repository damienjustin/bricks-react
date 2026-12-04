/**
 * Built-in stickers of Sticker Click (Bloomin originals), used while no image
 * is chosen. Flat SVG shapes, turned into data URIs.
 */
const svg = (body: string) => `data:image/svg+xml;charset=utf-8,${encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120">${body}</svg>`)}`;

function star(cx: number, cy: number, outer: number, inner: number, points: number) {
  const out: string[] = [];
  for (let i = 0; i < points * 2; i++) {
    const r = i % 2 ? inner : outer;
    const a = (Math.PI * i) / points - Math.PI / 2;
    out.push(`${(cx + r * Math.cos(a)).toFixed(1)},${(cy + r * Math.sin(a)).toFixed(1)}`);
  }
  return out.join(' ');
}

const petals = Array.from({ length: 6 }, (_, i) => {
  const a = (Math.PI * 2 * i) / 6;
  return `<circle cx="${(60 + 30 * Math.cos(a)).toFixed(1)}" cy="${(60 + 30 * Math.sin(a)).toFixed(1)}" r="24" fill="#A78BFA"/>`;
}).join('');

export const BUILT_IN = [
  // Star
  svg(`<polygon points="${star(60, 64, 56, 25, 5)}" fill="#FFC83D" stroke-linejoin="round"/><circle cx="50" cy="62" r="4" fill="#5A3A00"/><circle cx="70" cy="62" r="4" fill="#5A3A00"/><path d="M52 74q8 7 16 0" stroke="#5A3A00" stroke-width="4" fill="none" stroke-linecap="round"/>`),
  // Heart
  svg(`<path d="M60 106C22 80 8 58 13 38 18 18 44 12 60 33 76 12 102 18 107 38 112 58 98 80 60 106Z" fill="#FF5C8A"/><path d="M30 38q4-12 16-12" stroke="#fff" stroke-opacity=".55" stroke-width="6" fill="none" stroke-linecap="round"/>`),
  // Bolt
  svg(`<polygon points="70,6 20,68 54,68 44,114 100,46 66,46 80,6" fill="#FF8A00" stroke="#FF8A00" stroke-width="4" stroke-linejoin="round"/>`),
  // Smiley
  svg(`<circle cx="60" cy="60" r="52" fill="#2BD27F"/><ellipse cx="44" cy="50" rx="6" ry="9" fill="#0E3B24"/><ellipse cx="76" cy="50" rx="6" ry="9" fill="#0E3B24"/><path d="M36 70q24 26 48 0" stroke="#0E3B24" stroke-width="7" fill="none" stroke-linecap="round"/>`),
  // Flower
  svg(`${petals}<circle cx="60" cy="60" r="20" fill="#FFD166"/>`),
  // Speech bubble
  svg(`<path d="M18 20h84a10 10 0 0 1 10 10v46a10 10 0 0 1-10 10H52l-22 22 4-22H18A10 10 0 0 1 8 76V30a10 10 0 0 1 10-10Z" fill="#3B82F6"/><text x="60" y="64" text-anchor="middle" font-family="Arial Black, Arial, sans-serif" font-weight="900" font-size="30" fill="#fff">WOW</text>`),
  // Sparkle
  svg(`<path d="M60 4C66 44 76 54 116 60 76 66 66 76 60 116 54 76 44 66 4 60 44 54 54 44 60 4Z" fill="#22D3EE"/>`),
  // Ring
  svg(`<circle cx="60" cy="60" r="40" fill="none" stroke="#F43F5E" stroke-width="22"/><circle cx="60" cy="60" r="40" fill="none" stroke="#FDA4AF" stroke-width="6" stroke-dasharray="20 14"/>`)
];
