import{c as je}from"./crafterui-RNcvrfYw.js";import{r as b,j as p}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const B=1.6,ye=3.8,Se=.055,Ze=10,Tt=48,Je=.1,bt=60,xt=.0022,At=.007,_t=.075,yt=300,St=.055,wt=6,Ft=2.7,Dt=.12,qe=.07,We=.095,ze=.07,Mt=8,Ut=.7,Nt=1050,Pt=60,It=9.4,$e=2400,Lt=1300,Bt=20,q=(t,u,E)=>Math.min(E,Math.max(u,t)),Ke=t=>t<.5?4*t*t*t:1-Math.pow(-2*t+2,3)/2,et=`
float bayer2(vec2 a) { a = floor(a); return fract(a.x / 2.0 + a.y * a.y * 0.75); }
#define bayer4(a) (bayer2(0.5 * (a)) * 0.25 + bayer2(a))
#define bayer8(a) (bayer4(0.5 * (a)) * 0.25 + bayer2(a))
`,Ot=`#version 300 es
in vec2 aPos;                  // 0..1 across the card

uniform float uIndex;
uniform float uProgress;
uniform float uCount;
uniform float uAngleStep;
uniform float uPitch;
uniform float uVelocity;
uniform vec2  uCard;           // width, height in world units
uniform float uFocal;          // 1 / tan(fov / 2)
uniform float uAspect;

out vec2 vUv;
out float vDepth;

const float RADIUS = ${ye.toFixed(3)};
const float RADIUS_STEP = ${Se.toFixed(4)};
const float CAMERA_Z = ${Ze.toFixed(1)};
const float NEAR = ${Je.toFixed(2)};
const float FAR = ${bt.toFixed(1)};
const float BEND = ${Ft.toFixed(2)};

void main() {
  vUv = vec2(aPos.x, 1.0 - aPos.y);
  vec2 local = (aPos - 0.5) * uCard;

  // Position within the cycle. The seam is never noticed because it falls in
  // the fully dissolved region beyond the top and bottom borders.
  // Referenced to the facing slot rather than to half the total. Half of an odd
  // total lands between two positions, leaving nothing squared up to the camera.
  float slot = mod(uIndex - uProgress, uCount) - floor(uCount * 0.5);
  float baseAngle = slot * uAngleStep;
  float baseY = slot * uPitch;

  // Trailing deformation, with the falloff taken over the card's HEIGHT: upper
  // and lower edges swing laterally about the axis while the waist holds, which
  // curves the surface on its side. Because the angular offset varies down the
  // height, each horizontal row is displaced as a unit and its width is
  // untouched - a falloff taken over the width instead would elongate the card.
  float ty = (aPos.y - 0.5) * 2.0;
  baseAngle += uVelocity * BEND * ty * ty * uAngleStep * 0.5;

  float r = RADIUS + slot * RADIUS_STEP;
  float theta = baseAngle + local.x / r;   // distance across the card as rotation
  vec3 p = vec3(sin(theta) * r, local.y + baseY, cos(theta) * r);

  float vz = p.z - CAMERA_Z;
  vDepth = -vz;
  gl_Position = vec4(
    p.x * uFocal / uAspect,
    p.y * uFocal,
    ((FAR + NEAR) * vz + 2.0 * FAR * NEAR) / (NEAR - FAR),
    -vz
  );
}`,Ct=`#version 300 es
precision highp float;

in vec2 vUv;
in float vDepth;

uniform sampler2D uMap;
uniform vec2 uImageRatio;      // cover-fit, so nothing is stretched
uniform vec3 uBackground;
uniform float uHover;
uniform float uDim;
uniform float uEntry;          // 1 = absent, 0 = arrived
uniform float uEntryScale;
uniform float uEntryAspect;

layout(location = 0) out vec4 outScene;   // rgb, a = nearness
layout(location = 1) out vec4 outMeta;    // g = dim, b = hover, a = arrived

const float FOG_NEAR = 8.0;
const float FOG_FAR = 20.6;
const float DIM_FADE = 0.67;
const float ENTRY_SOFTNESS = 0.45;

${et}

/* Materialisation: a circle expanding from the card's midpoint, its perimeter
   fragmented cell by cell against the threshold matrix. This gates presence
   rather than opacity - a given cell carries the image at full intensity or
   carries nothing at all, which is what stops it looking like a simple fade.

   Cell size is derived from gl_FragCoord in device pixels instead of from uv,
   keeping the pattern physically identical on every card regardless of how far
   back it sits. */
bool notArrived(vec2 uv) {
  if (uEntry <= 0.0) return false;
  vec2 offset = (uv - 0.5) * vec2(uEntryAspect, 1.0);
  float d = length(offset) / length(vec2(uEntryAspect, 1.0) * 0.5);
  // Extended beyond unity by the feather width so the boundary has somewhere to
  // finish; once progress completes, the most distant cell still sits a whole
  // feather within the card.
  float front = (1.0 - uEntry) * (1.0 + ENTRY_SOFTNESS);
  return (front - d) / ENTRY_SOFTNESS <= bayer8(gl_FragCoord.xy / uEntryScale);
}

void main() {
  // Rejected outright instead of mixed toward the page colour. A card that has
  // not appeared is absent, not dim; mixing would deposit its luminance into the
  // colour target for the blur stages to drag across the whole frame.
  if (notArrived(vUv)) discard;

  vec2 uv = (vUv - 0.5) * uImageRatio + 0.5;
  vec3 color = texture(uMap, uv).rgb;

  // Depth cueing. Contrast is reduced with distance so the far side of the
  // spiral recedes into haze, rather than presenting as equally vivid cards that
  // are simply drawn smaller. Selection exempts a card from it entirely.
  float fog = smoothstep(FOG_NEAR, FOG_FAR, vDepth) * (1.0 - uHover);
  color = mix(color, uBackground, fog);

  // Attenuation for unselected cards, gamma-corrected so the parameter behaves
  // perceptually - a linear half-mix registers as roughly a quarter as dark.
  color = mix(color, uBackground, 1.0 - pow(1.0 - uDim * DIM_FADE, 2.2));

  // The alpha channel transports proximity rather than transparency; the
  // resolve stage reads it to choose a blur level per pixel. It is stored
  // inverted so that cleared background, having no depth, registers as close and
  // is left sharp.
  outScene = vec4(color, 1.0 - fog);
  outMeta = vec4(0.0, uDim, uHover, 1.0 - uEntry);
}`,Qe=`#version 300 es
in vec2 aPos;
out vec2 vUv;
void main() {
  vUv = aPos;
  gl_Position = vec4(aPos * 2.0 - 1.0, 0.0, 1.0);
}`,Ht=`#version 300 es
precision highp float;
in vec2 vUv;
uniform sampler2D uMap;
uniform vec2 uTexel;
uniform float uSpread;
out vec4 fragColor;
void main() {
  vec2 stride = vec2(0.0, uTexel.y) * uSpread;
  vec4 sum = vec4(0.0);
  float total = 0.0;
  for (int i = -8; i <= 8; i++) {
    float fi = float(i);
    float w = exp(-fi * fi / 18.0);
    sum += texture(uMap, vUv + stride * fi) * w;
    total += w;
  }
  fragColor = sum / total;
}`,kt=`#version 300 es
precision highp float;

in vec2 vUv;

uniform sampler2D uScene;
uniform sampler2D uMeta;
uniform sampler2D uBlur1;
uniform sampler2D uBlur2;
uniform sampler2D uBlur3;
uniform sampler2D uBlur4;

uniform vec2  uResolution;
uniform vec3  uBackground;
uniform vec3  uAccent;
uniform float uFocusSize;
uniform float uDitherScale;
uniform float uEntryScale;

out vec4 fragColor;

const float EDGE_POWER = 1.65;
const float BLUR_STRENGTH = 0.47;
const float FADE_STRENGTH = 0.4;
const float DITHER_AMOUNT = 0.77;
const float DITHER_START = 0.64;
const float DITHER_POWER = 1.25;
const float LEVELS = 8.0;
const float GAMMA = 1.8;
const float MONO = 0.22;

/* Sequencing between the two treatments. The smear governs the early portion of
   the progression and yields ground as the grain assumes the later portion. The
   two deliberately overlap around the smear's maximum, which is what makes the
   transition continuous rather than one effect ending as another begins. */
const float STAGING = 0.55;
const float SMEAR_END = 0.55;
const float GRAIN_BEGIN = 0.45;
const float YIELD = 0.75;

const float HOVER_BLUR = 0.13;
const float HOVER_DITHER = 0.3;
const float HOVER_CURVE = 1.9;
const float HOVER_LEVELS = 8.0;
const float HOVER_CUTOFF = 0.22;
const float HOVER_GAMMA = 1.8;
const float ENTRY_DITHER = 0.45;
const float ENTRY_LEVELS = 4.0;
const float ENTRY_GAMMA = 1.5;

${et}

float luma(vec3 c) { return dot(c, vec3(0.2126, 0.7152, 0.0722)); }

/* Collapses the blur stages into a single colour at a fractional level.
   Factored out so each grain pass can re-sample it on its own cell lattice
   without recomputing the inter-stage weights. */
vec3 blurStack(vec2 uv, float lvl) {
  vec3 c = texture(uScene, uv).rgb;
  c = mix(c, texture(uBlur1, uv).rgb, clamp(lvl - 0.0, 0.0, 1.0));
  c = mix(c, texture(uBlur2, uv).rgb, clamp(lvl - 1.0, 0.0, 1.0));
  c = mix(c, texture(uBlur3, uv).rgb, clamp(lvl - 2.0, 0.0, 1.0));
  c = mix(c, texture(uBlur4, uv).rgb, clamp(lvl - 3.0, 0.0, 1.0));
  return c;
}

/* Mixing toward the page before quantisation lets the pattern dissipate into
   the background instead of terminating against it in visible steps. */
vec3 towardPage(vec3 c, float fade) { return mix(c, uBackground, fade); }

/* Quantises the sample position to the pattern lattice. Reading from the
   centre of each cell holds both colour and threshold constant across it, so the
   cell fills uniformly. Omit this and every cell retains full-resolution detail
   underneath a dot pattern, which registers as noise deposited on the image
   rather than the image being reproduced through a screen. */
vec2 latticeUv(float cell) {
  return (floor(gl_FragCoord.xy / cell) + 0.5) * cell / uResolution;
}

/* A three-point tone scale. The accent occupies a discrete position at the
   centre of the range instead of being mixed across it, which is what makes a
   single hue register as a deliberate choice rather than a wash over the whole
   frame. Both outer stops hold the page colour, so the extremes of the range
   coincide and only the middle band departs from it. */
vec3 toneScale(float t) {
  return t < 0.5
    ? mix(uBackground, uAccent, t * 2.0)
    : mix(uAccent, uBackground, (t - 0.5) * 2.0);
}

/* Reduces luminance to a small number of levels, breaks up the transitions
   against the threshold, and looks the result up on the tone scale. The blend
   factor retains a proportion of the source's own colour by quantising each
   channel independently on the same levels. */
vec3 quantise(vec3 c, float threshold, float levels, float gamma) {
  float steps = max(levels - 1.0, 1.0);
  vec3 toned = toneScale(floor(pow(clamp(luma(c), 0.0, 1.0), gamma) * steps + threshold) / steps);
  vec3 quantized = floor(c * steps + threshold) / steps;
  return mix(quantized, toned, MONO);
}

void main() {
  // Zero across the middle band, rising to one at the upper and lower borders.
  float d = abs(vUv.y - 0.5) * 2.0;
  float edge = pow(smoothstep(uFocusSize, 1.0, d), EDGE_POWER);

  vec4 scene = texture(uScene, vUv);
  vec4 meta = texture(uMeta, vUv);
  float dim = meta.g;
  float entry = 1.0 - meta.a;

  // Exempts the selected card from the border treatment. That treatment keys
  // solely off where a pixel sits, and absent the exemption a card the viewer
  // had just cleared would still smear for no reason but its position.
  float keep = 1.0 - meta.b;

  // A pixel can recede for either of two reasons - depth into the spiral, or
  // proximity to the upper and lower borders. The greater of the two becomes the
  // controlling progression that every later stage is sequenced against.
  float distance = 1.0 - scene.a;
  float dissolve = max(edge, distance);

  float grainFree = pow(smoothstep(DITHER_START, 1.0, max(d, distance)), DITHER_POWER);
  float grainStaged = pow(smoothstep(GRAIN_BEGIN, 1.0, dissolve), DITHER_POWER);
  float smearStaged = smoothstep(0.0, SMEAR_END, dissolve) * (1.0 - grainStaged * YIELD);

  float blurDrive = mix(dissolve, smearStaged, STAGING);
  float ditherDrive = mix(grainFree, grainStaged, STAGING);

  float softness = max(blurDrive, dim * HOVER_BLUR) * keep;
  float lvl = softness * BLUR_STRENGTH * 4.0;
  float fade = edge * FADE_STRENGTH * keep;

  vec3 c = towardPage(blurStack(vUv, lvl), fade);

  // Border grain, driven by depth in addition to where a pixel sits. That is
  // what lets an attenuated card take grain too, since retreating and going
  // unselected amount to the same input at this stage.
  float threshold = bayer8(gl_FragCoord.xy / uDitherScale);
  vec3 source = uDitherScale > 1.0
    ? towardPage(blurStack(latticeUv(uDitherScale), lvl), fade)
    : c;
  vec3 result = mix(c, quantise(source, threshold, LEVELS, GAMMA), DITHER_AMOUNT * ditherDrive * keep);

  // Selection grain is mixed in at fixed settings rather than ramped, so the
  // pattern holds a constant coarseness throughout and merely becomes visible,
  // instead of getting rougher as it appears.
  //
  // Its tail is clipped to zero. Attenuation decays exponentially, so cells fall
  // below their individual thresholds at a halving rate and a handful of
  // stragglers would otherwise persist as long again as the bulk took to go.
  float hoverRamp = smoothstep(HOVER_CUTOFF, 1.0, pow(dim, HOVER_CURVE)) * HOVER_DITHER;
  float hoverThreshold = bayer8(gl_FragCoord.xy / (uDitherScale * 1.35));
  vec3 hoverSource = towardPage(blurStack(latticeUv(uDitherScale * 1.35), lvl), fade);
  // Derived from the unprocessed colour rather than the border-grained result.
  // Quantising an already-quantised pixel re-evaluates the accent's luminance
  // against the scale, which folds that entire band back into the page colour.
  result = mix(result, quantise(hoverSource, hoverThreshold, HOVER_LEVELS, HOVER_GAMMA), hoverRamp);

  // Materialisation grain is applied last, over everything else. While a card
  // is still arriving it is the only thing worth reading; letting the standing
  // grain show through would present as two treatments in competition rather
  // than a single one completing.
  float entryThreshold = bayer8(gl_FragCoord.xy / uEntryScale);
  vec3 entrySource = towardPage(blurStack(latticeUv(uEntryScale), lvl), fade);
  result = mix(
    result,
    quantise(entrySource, entryThreshold, ENTRY_LEVELS, ENTRY_GAMMA),
    entry * ENTRY_DITHER
  );

  fragColor = vec4(clamp(result, 0.0, 1.0), 1.0);
}`;function Ae(t,u,E){const d=t.createProgram();if(!d)return null;for(const[g,S]of[[t.VERTEX_SHADER,u],[t.FRAGMENT_SHADER,E]]){const R=t.createShader(g);if(!R)return null;if(t.shaderSource(R,S),t.compileShader(R),!t.getShaderParameter(R,t.COMPILE_STATUS))return console.error(t.getShaderInfoLog(R)),null;t.attachShader(d,R),t.deleteShader(R)}return t.bindAttribLocation(d,0,"aPos"),t.linkProgram(d),t.getProgramParameter(d,t.LINK_STATUS)?d:(console.error(t.getProgramInfoLog(d)),null)}function _e(t,u){const E=new Map;return d=>{let g=E.get(d);return g===void 0&&(g=t.getUniformLocation(u,d),E.set(d,g)),g}}function Gt(){const t=document.createElement("canvas");t.width=t.height=1;const u=t.getContext("2d",{willReadFrequently:!0});return E=>{if(!u)return[0,0,0];u.fillStyle="#000",u.fillStyle=E,u.fillRect(0,0,1,1);const[d,g,S]=u.getImageData(0,0,1,1).data;return[d/255,g/255,S/255]}}function O(t,u,E){const d=t.createTexture();return t.bindTexture(t.TEXTURE_2D,d),t.texImage2D(t.TEXTURE_2D,0,t.RGBA,u,E,0,t.RGBA,t.UNSIGNED_BYTE,null),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MAG_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_S,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_T,t.CLAMP_TO_EDGE),d}function qt({items:t,brand:u,accent:E,cell:d=7.5,focusBand:g=.25,twist:S=.8,rise:R=.79,cardRatio:ae=2,entry:W=!0,className:we,label:tt,counter:rt=!0,counterSeparator:ot="/",...Fe}){const ne=tt||u||"Gallery",De=b.useRef(null),[w,at]=b.useState(0),[C,nt]=b.useState(!1),[st,it]=b.useState(!0),F=b.useRef({accent:E,cell:d,focusBand:g,twist:S,rise:R,cardRatio:ae});F.current={accent:E,cell:d,focusBand:g,twist:S,rise:R,cardRatio:ae};const se=b.useRef(()=>{}),l=t.length,lt=t.map(r=>r.image).join(" ");return b.useEffect(()=>{const r=window.matchMedia("(prefers-reduced-motion: reduce)"),e=()=>nt(r.matches);return e(),r.addEventListener("change",e),()=>r.removeEventListener("change",e)},[]),b.useEffect(()=>{const r=De.current;if(!r||!l)return;const e=r.getContext("webgl2",{alpha:!1,antialias:!1});if(!e){it(!1);return}const Me=Gt(),z=Ae(e,Ot,Ct),$=Ae(e,Qe,Ht),K=Ae(e,Qe,kt);if(!z||!$||!K)return;const m=_e(e,z),ie=_e(e,$),x=_e(e,K),le=40,ce=8,ue=[];for(let o=0;o<ce;o++)for(let s=0;s<le;s++){const n=s/le,c=(s+1)/le,f=o/ce,i=(o+1)/ce;ue.push(n,f,c,f,n,i,n,i,c,f,c,i)}const fe=e.createVertexArray();e.bindVertexArray(fe);const Ue=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Ue),e.bufferData(e.ARRAY_BUFFER,new Float32Array(ue),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const ct=ue.length/2,de=e.createVertexArray();e.bindVertexArray(de);const Ne=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Ne),e.bufferData(e.ARRAY_BUFFER,new Float32Array([0,0,1,0,0,1,0,1,1,0,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const he=e.createFramebuffer();let D=O(e,1,1),H=O(e,1,1);const me=e.createRenderbuffer(),Ee=[0,1,2,3].map(()=>e.createFramebuffer());let k=[0,1,2,3].map(()=>O(e,1,1));const ut=(o,s)=>{e.bindFramebuffer(e.FRAMEBUFFER,he),e.deleteTexture(D),e.deleteTexture(H),D=O(e,o,s),H=O(e,o,s),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,D,0),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT1,e.TEXTURE_2D,H,0),e.bindRenderbuffer(e.RENDERBUFFER,me),e.renderbufferStorage(e.RENDERBUFFER,e.DEPTH_COMPONENT16,o,s),e.framebufferRenderbuffer(e.FRAMEBUFFER,e.DEPTH_ATTACHMENT,e.RENDERBUFFER,me),e.drawBuffers([e.COLOR_ATTACHMENT0,e.COLOR_ATTACHMENT1]),k.forEach(n=>e.deleteTexture(n)),k=Ee.map((n,c)=>{const f=O(e,Math.max(1,o>>c+1),Math.max(1,s>>c+1));return e.bindFramebuffer(e.FRAMEBUFFER,n),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,f,0),f}),e.bindFramebuffer(e.FRAMEBUFFER,null)},G=t.map(()=>({texture:null,aspect:1.5})),ft=t.map((o,s)=>{const n=new Image;return n.crossOrigin="anonymous",n.decoding="async",n.onload=()=>{const c=e.createTexture();e.bindTexture(e.TEXTURE_2D,c),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,n),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR_MIPMAP_LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.generateMipmap(e.TEXTURE_2D),G[s].texture=c,G[s].aspect=n.naturalWidth/Math.max(n.naturalHeight,1)},n.src=o.image,n});let M=0,U=0,A=0,v=0,pe=0,Q=0,_=!0,V=-1,N=-1,X=-1,ve=0,dt=0,ge=0,Z=0,P=[0,0,0],Pe=[1,1,1],T=null;const J=new Float32Array(l),ee=new Float32Array(l),Re=new Float32Array(l).fill(W&&!C?1:0),ht=t.map((o,s)=>s).sort(()=>Math.random()-.5),Y=1/Math.tan(Tt*Math.PI/360),Te=Math.floor(l/2),Ie=()=>{const o=r.clientWidth,s=r.clientHeight;if(!o||!s)return;const n=Math.min(window.devicePixelRatio||1,2);M=o,U=s,r.width=Math.round(o*n),r.height=Math.round(s*n),ut(r.width,r.height)};Ie();const Le=new ResizeObserver(Ie);Le.observe(r);const mt=o=>{const s=((o-A)%l+l)%l-Te,n=s*F.current.twist,c=s*F.current.rise*B,f=Math.cos(n)*(ye+s*Se),i=Ze-f;if(i<=Je)return null;const re=M/Math.max(U,1),L=Math.sin(n)*(ye+s*Se)*Y/re/i*.5+.5,j=.5-c*Y/i*.5;return{x:L*M,y:j*U,halfW:B*F.current.cardRatio*Y/re/i*.5*M*.5,halfH:B*Y/i*.5*U*.5,away:i}},Be=(o,s)=>{let n=-1,c=1/0;for(let f=0;f<l;f++){const i=mt(f);i&&(Math.abs(o-i.x)>i.halfW||Math.abs(s-i.y)>i.halfH||i.away<c&&(c=i.away,n=f))}return n},Oe=o=>{o.preventDefault(),T=null,v+=o.deltaY*xt,Q=performance.now(),_=!1};r.addEventListener("wheel",Oe,{passive:!1}),se.current=o=>{T={from:v,to:Math.round(v)+o,at:performance.now()},Q=performance.now(),_=!0};let I=null,be=0;const Ce=o=>{I=o.clientY,be=0,T=null,r.setPointerCapture(o.pointerId)},He=o=>{const s=r.getBoundingClientRect(),n=o.clientX-s.left,c=o.clientY-s.top;if(ve=Math.hypot(n-N,c-X),N=n,X=c,I!==null){const f=I-o.clientY;be+=Math.abs(f),I=o.clientY,v+=f*At,Q=performance.now(),_=!1}},te=o=>{const s=I!==null&&be<wt;if(I=null,!s)return;const n=Be(N,X);if(n>=0){const c=((n-Te)%l+l)%l,f=c+Math.round((v-c)/l)*l;T={from:v,to:f,at:performance.now()},_=!0}},ke=()=>{N=-1,X=-1,V=-1};r.addEventListener("pointerdown",Ce),r.addEventListener("pointermove",He),r.addEventListener("pointerup",te),r.addEventListener("pointercancel",te),r.addEventListener("pointerleave",ke);const Ge=()=>{e.bindVertexArray(de),e.drawArrays(e.TRIANGLES,0,6)},Ve=o=>{if(ge=requestAnimationFrame(Ve),!M||!U)return;const{cell:s,focusBand:n,twist:c,rise:f,cardRatio:i}=F.current,re=B*i;dt++%Bt===0&&(P=Me(getComputedStyle(r).backgroundColor),Pe=Me(F.current.accent??getComputedStyle(r).color));const L=G.every(a=>a.texture);L&&!Z&&(Z=o);const j=Z?o-Z:0;if(L&&W&&!C){for(let h=0;h<l;h++){const y=(j-h*Pt)/Nt;Re[ht[h]]=1-q(y,0,1)}const a=q(j/$e,0,1);A=v-It*(1-Ke(a))}else L&&Re.fill(0);const Et=W&&!C&&L&&j<$e;if(T){const a=q((o-T.at)/Lt,0,1);v=T.from+(T.to-T.from)*Ke(a),a>=1&&(T=null)}else!_&&o-Q>yt&&(v=Math.round(v),_=!0);const pt=A;Et||(A+=(v-A)*(C?1:_?St:_t));const vt=A-pt;pe+=(q(vt,-qe,qe)-pe)*Dt;const Xe=((Math.round(v)+Te)%l+l)%l;at(a=>a===Xe?a:Xe),N>=0&&ve<Mt&&(V=Be(N,X)),ve*=.8;for(let a=0;a<l;a++){const y=a===V?1:0;ee[a]+=(y-ee[a])*(y>ee[a]?We:ze);let xe=0;if(V>=0){let oe=Math.abs(a-V);oe=Math.min(oe,l-oe),xe=q(oe/Ut,0,1)}J[a]+=(xe-J[a])*(xe>J[a]?We:ze)}e.bindFramebuffer(e.FRAMEBUFFER,he),e.viewport(0,0,r.width,r.height),e.enable(e.DEPTH_TEST),e.clearBufferfv(e.COLOR,0,[P[0],P[1],P[2],1]),e.clearBufferfv(e.COLOR,1,[0,0,0,1]),e.clear(e.DEPTH_BUFFER_BIT),e.useProgram(z),e.bindVertexArray(fe),e.uniform1f(m("uCount"),l),e.uniform1f(m("uProgress"),A),e.uniform1f(m("uAngleStep"),c),e.uniform1f(m("uPitch"),f*B),e.uniform1f(m("uVelocity"),pe),e.uniform2f(m("uCard"),re,B),e.uniform1f(m("uFocal"),Y),e.uniform1f(m("uAspect"),M/U),e.uniform3fv(m("uBackground"),P),e.uniform1i(m("uMap"),0),e.uniform1f(m("uEntryScale"),9.5),e.uniform1f(m("uEntryAspect"),i),e.activeTexture(e.TEXTURE0);for(let a=0;a<l;a++){const h=G[a];h.texture&&(e.bindTexture(e.TEXTURE_2D,h.texture),e.uniform1f(m("uIndex"),a),e.uniform1f(m("uHover"),ee[a]),e.uniform1f(m("uDim"),J[a]),e.uniform1f(m("uEntry"),Re[a]),e.uniform2f(m("uImageRatio"),h.aspect<i?1:i/h.aspect,h.aspect<i?h.aspect/i:1),e.drawArrays(e.TRIANGLES,0,ct))}e.disable(e.DEPTH_TEST),e.useProgram($),e.uniform1i(ie("uMap"),0),e.uniform1f(ie("uSpread"),4.5);let Ye=D;for(let a=0;a<4;a++){const h=Math.max(1,r.width>>a+1),y=Math.max(1,r.height>>a+1);e.bindFramebuffer(e.FRAMEBUFFER,Ee[a]),e.viewport(0,0,h,y),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,Ye),e.uniform2f(ie("uTexel"),1/h,1/y),Ge(),Ye=k[a]}e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,r.width,r.height),e.useProgram(K);const gt=[D,H,...k],Rt=["uScene","uMeta","uBlur1","uBlur2","uBlur3","uBlur4"];gt.forEach((a,h)=>{e.activeTexture(e.TEXTURE0+h),e.bindTexture(e.TEXTURE_2D,a),e.uniform1i(x(Rt[h]),h)}),e.uniform2f(x("uResolution"),r.width,r.height),e.uniform3fv(x("uBackground"),P),e.uniform3fv(x("uAccent"),Pe),e.uniform1f(x("uFocusSize"),n),e.uniform1f(x("uDitherScale"),s),e.uniform1f(x("uEntryScale"),9.5),Ge(),e.activeTexture(e.TEXTURE0)};return ge=requestAnimationFrame(Ve),()=>{cancelAnimationFrame(ge),Le.disconnect(),r.removeEventListener("wheel",Oe),r.removeEventListener("pointerdown",Ce),r.removeEventListener("pointermove",He),r.removeEventListener("pointerup",te),r.removeEventListener("pointercancel",te),r.removeEventListener("pointerleave",ke);for(const o of ft)o.onload=null;for(const o of G)o.texture&&e.deleteTexture(o.texture);e.deleteTexture(D),e.deleteTexture(H),k.forEach(o=>e.deleteTexture(o)),Ee.forEach(o=>e.deleteFramebuffer(o)),e.deleteFramebuffer(he),e.deleteRenderbuffer(me),e.deleteBuffer(Ue),e.deleteBuffer(Ne),e.deleteVertexArray(fe),e.deleteVertexArray(de),e.deleteProgram(z),e.deleteProgram($),e.deleteProgram(K)}},[lt,l,C,W]),st?p.jsxs("section",{"aria-roledescription":"carousel","aria-label":ne,className:je("bg-background text-foreground relative h-full min-h-[24rem] w-full overflow-hidden select-none",we),...Fe,children:[p.jsx("canvas",{ref:De,tabIndex:0,role:"listbox","aria-label":ne,"aria-activedescendant":`dither-helix-${w}`,className:"bg-background text-foreground focus-visible:outline-foreground absolute inset-0 h-full w-full cursor-grab touch-pan-x outline-none focus-visible:outline-2 focus-visible:-outline-offset-4 active:cursor-grabbing",onKeyDown:r=>{if(r.key==="ArrowDown")se.current(1);else if(r.key==="ArrowUp")se.current(-1);else return;r.preventDefault()}}),p.jsx("ul",{className:"sr-only",children:t.map((r,e)=>p.jsx("li",{id:`dither-helix-${e}`,role:"option","aria-selected":e===w,children:r.title},r.image))}),u?p.jsx("div",{"data-rbb-part":"brand",className:"pointer-events-none absolute top-[6%] left-[5%] text-sm font-medium tracking-tight",children:u}):null,p.jsx("div",{"data-rbb-part":"title",className:"pointer-events-none absolute bottom-[7%] left-[5%] text-2xl leading-none font-medium tracking-tight",children:p.jsx(Vt,{href:t[w]?.href,newTab:t[w]?.newTab,children:t[w]?.title})}),rt?p.jsxs("div",{"data-rbb-part":"counter",className:"text-muted-foreground pointer-events-none absolute right-[5%] bottom-[7%] text-sm tabular-nums",children:[String(w+1).padStart(2,"0"),p.jsxs("span",{className:"opacity-50",children:[" ",ot," ",String(l).padStart(2,"0")]})]}):null]}):p.jsx("section",{"aria-roledescription":"carousel","aria-label":ne,className:je("bg-background text-foreground relative h-full min-h-[24rem] w-full",we),...Fe,children:p.jsx("ul",{className:"flex h-full snap-y snap-mandatory flex-col items-center gap-3 overflow-y-auto py-[6%]",children:t.map(r=>p.jsx("li",{className:"w-[62%] shrink-0 snap-center",children:p.jsx("img",{src:r.image,alt:r.title,className:"bg-muted w-full rounded-lg object-cover",style:{aspectRatio:ae}})},r.image))})})}function Vt({href:t,newTab:u,children:E}){return t?p.jsx("a",{href:t,target:u?"_blank":void 0,rel:u?"noopener":void 0,style:{pointerEvents:"auto"},children:E}):p.jsx(p.Fragment,{children:E})}export{qt as default};
