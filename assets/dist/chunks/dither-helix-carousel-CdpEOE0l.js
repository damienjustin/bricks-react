import{c as Ye}from"./crafterui-Co-1EAvP.js";import{r as b,j as v}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const B=1.6,_e=3.8,ye=.055,Qe=10,pt=48,Ze=.1,vt=60,gt=.0022,Rt=.007,Tt=.075,bt=300,At=.055,xt=6,_t=2.7,yt=.12,qe=.07,We=.095,je=.07,St=8,wt=.7,Ft=1050,Dt=60,Mt=9.4,ze=2400,Ut=1300,Nt=20,q=(t,f,E)=>Math.min(E,Math.max(f,t)),$e=t=>t<.5?4*t*t*t:1-Math.pow(-2*t+2,3)/2,Je=`
float bayer2(vec2 a) { a = floor(a); return fract(a.x / 2.0 + a.y * a.y * 0.75); }
#define bayer4(a) (bayer2(0.5 * (a)) * 0.25 + bayer2(a))
#define bayer8(a) (bayer4(0.5 * (a)) * 0.25 + bayer2(a))
`,Pt=`#version 300 es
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

const float RADIUS = ${_e.toFixed(3)};
const float RADIUS_STEP = ${ye.toFixed(4)};
const float CAMERA_Z = ${Qe.toFixed(1)};
const float NEAR = ${Ze.toFixed(2)};
const float FAR = ${vt.toFixed(1)};
const float BEND = ${_t.toFixed(2)};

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
}`,It=`#version 300 es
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

${Je}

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
}`,Ke=`#version 300 es
in vec2 aPos;
out vec2 vUv;
void main() {
  vUv = aPos;
  gl_Position = vec4(aPos * 2.0 - 1.0, 0.0, 1.0);
}`,Bt=`#version 300 es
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
}`,Lt=`#version 300 es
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

${Je}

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
}`;function Ae(t,f,E){const d=t.createProgram();if(!d)return null;for(const[g,S]of[[t.VERTEX_SHADER,f],[t.FRAGMENT_SHADER,E]]){const R=t.createShader(g);if(!R)return null;if(t.shaderSource(R,S),t.compileShader(R),!t.getShaderParameter(R,t.COMPILE_STATUS))return console.error(t.getShaderInfoLog(R)),null;t.attachShader(d,R),t.deleteShader(R)}return t.bindAttribLocation(d,0,"aPos"),t.linkProgram(d),t.getProgramParameter(d,t.LINK_STATUS)?d:(console.error(t.getProgramInfoLog(d)),null)}function xe(t,f){const E=new Map;return d=>{let g=E.get(d);return g===void 0&&(g=t.getUniformLocation(f,d),E.set(d,g)),g}}function Ot(){const t=document.createElement("canvas");t.width=t.height=1;const f=t.getContext("2d",{willReadFrequently:!0});return E=>{if(!f)return[0,0,0];f.fillStyle="#000",f.fillStyle=E,f.fillRect(0,0,1,1);const[d,g,S]=f.getImageData(0,0,1,1).data;return[d/255,g/255,S/255]}}function L(t,f,E){const d=t.createTexture();return t.bindTexture(t.TEXTURE_2D,d),t.texImage2D(t.TEXTURE_2D,0,t.RGBA,f,E,0,t.RGBA,t.UNSIGNED_BYTE,null),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MAG_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_S,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_T,t.CLAMP_TO_EDGE),d}function Gt({items:t,brand:f,accent:E,cell:d=7.5,focusBand:g=.25,twist:S=.8,rise:R=.79,cardRatio:ae=2,entry:W=!0,className:Se,...we}){const Fe=b.useRef(null),[j,et]=b.useState(0),[O,tt]=b.useState(!1),[rt,ot]=b.useState(!0),w=b.useRef({accent:E,cell:d,focusBand:g,twist:S,rise:R,cardRatio:ae});w.current={accent:E,cell:d,focusBand:g,twist:S,rise:R,cardRatio:ae};const ne=b.useRef(()=>{}),l=t.length,at=t.map(r=>r.image).join(" ");return b.useEffect(()=>{const r=window.matchMedia("(prefers-reduced-motion: reduce)"),e=()=>tt(r.matches);return e(),r.addEventListener("change",e),()=>r.removeEventListener("change",e)},[]),b.useEffect(()=>{const r=Fe.current;if(!r||!l)return;const e=r.getContext("webgl2",{alpha:!1,antialias:!1});if(!e){ot(!1);return}const De=Ot(),z=Ae(e,Pt,It),$=Ae(e,Ke,Bt),K=Ae(e,Ke,Lt);if(!z||!$||!K)return;const m=xe(e,z),se=xe(e,$),A=xe(e,K),ie=40,le=8,ce=[];for(let o=0;o<le;o++)for(let s=0;s<ie;s++){const n=s/ie,c=(s+1)/ie,u=o/le,i=(o+1)/le;ce.push(n,u,c,u,n,i,n,i,c,u,c,i)}const ue=e.createVertexArray();e.bindVertexArray(ue);const Me=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Me),e.bufferData(e.ARRAY_BUFFER,new Float32Array(ce),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const nt=ce.length/2,fe=e.createVertexArray();e.bindVertexArray(fe);const Ue=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Ue),e.bufferData(e.ARRAY_BUFFER,new Float32Array([0,0,1,0,0,1,0,1,1,0,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const de=e.createFramebuffer();let F=L(e,1,1),C=L(e,1,1);const he=e.createRenderbuffer(),me=[0,1,2,3].map(()=>e.createFramebuffer());let H=[0,1,2,3].map(()=>L(e,1,1));const st=(o,s)=>{e.bindFramebuffer(e.FRAMEBUFFER,de),e.deleteTexture(F),e.deleteTexture(C),F=L(e,o,s),C=L(e,o,s),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,F,0),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT1,e.TEXTURE_2D,C,0),e.bindRenderbuffer(e.RENDERBUFFER,he),e.renderbufferStorage(e.RENDERBUFFER,e.DEPTH_COMPONENT16,o,s),e.framebufferRenderbuffer(e.FRAMEBUFFER,e.DEPTH_ATTACHMENT,e.RENDERBUFFER,he),e.drawBuffers([e.COLOR_ATTACHMENT0,e.COLOR_ATTACHMENT1]),H.forEach(n=>e.deleteTexture(n)),H=me.map((n,c)=>{const u=L(e,Math.max(1,o>>c+1),Math.max(1,s>>c+1));return e.bindFramebuffer(e.FRAMEBUFFER,n),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,u,0),u}),e.bindFramebuffer(e.FRAMEBUFFER,null)},k=t.map(()=>({texture:null,aspect:1.5})),it=t.map((o,s)=>{const n=new Image;return n.crossOrigin="anonymous",n.decoding="async",n.onload=()=>{const c=e.createTexture();e.bindTexture(e.TEXTURE_2D,c),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,n),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR_MIPMAP_LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.generateMipmap(e.TEXTURE_2D),k[s].texture=c,k[s].aspect=n.naturalWidth/Math.max(n.naturalHeight,1)},n.src=o.image,n});let D=0,M=0,x=0,p=0,Ee=0,Q=0,_=!0,G=-1,U=-1,V=-1,pe=0,lt=0,ve=0,Z=0,N=[0,0,0],Ne=[1,1,1],T=null;const J=new Float32Array(l),ee=new Float32Array(l),ge=new Float32Array(l).fill(W&&!O?1:0),ct=t.map((o,s)=>s).sort(()=>Math.random()-.5),X=1/Math.tan(pt*Math.PI/360),Re=Math.floor(l/2),Pe=()=>{const o=r.clientWidth,s=r.clientHeight;if(!o||!s)return;const n=Math.min(window.devicePixelRatio||1,2);D=o,M=s,r.width=Math.round(o*n),r.height=Math.round(s*n),st(r.width,r.height)};Pe();const Ie=new ResizeObserver(Pe);Ie.observe(r);const ut=o=>{const s=((o-x)%l+l)%l-Re,n=s*w.current.twist,c=s*w.current.rise*B,u=Math.cos(n)*(_e+s*ye),i=Qe-u;if(i<=Ze)return null;const re=D/Math.max(M,1),I=Math.sin(n)*(_e+s*ye)*X/re/i*.5+.5,Y=.5-c*X/i*.5;return{x:I*D,y:Y*M,halfW:B*w.current.cardRatio*X/re/i*.5*D*.5,halfH:B*X/i*.5*M*.5,away:i}},Be=(o,s)=>{let n=-1,c=1/0;for(let u=0;u<l;u++){const i=ut(u);i&&(Math.abs(o-i.x)>i.halfW||Math.abs(s-i.y)>i.halfH||i.away<c&&(c=i.away,n=u))}return n},Le=o=>{o.preventDefault(),T=null,p+=o.deltaY*gt,Q=performance.now(),_=!1};r.addEventListener("wheel",Le,{passive:!1}),ne.current=o=>{T={from:p,to:Math.round(p)+o,at:performance.now()},Q=performance.now(),_=!0};let P=null,Te=0;const Oe=o=>{P=o.clientY,Te=0,T=null,r.setPointerCapture(o.pointerId)},Ce=o=>{const s=r.getBoundingClientRect(),n=o.clientX-s.left,c=o.clientY-s.top;if(pe=Math.hypot(n-U,c-V),U=n,V=c,P!==null){const u=P-o.clientY;Te+=Math.abs(u),P=o.clientY,p+=u*Rt,Q=performance.now(),_=!1}},te=o=>{const s=P!==null&&Te<xt;if(P=null,!s)return;const n=Be(U,V);if(n>=0){const c=((n-Re)%l+l)%l,u=c+Math.round((p-c)/l)*l;T={from:p,to:u,at:performance.now()},_=!0}},He=()=>{U=-1,V=-1,G=-1};r.addEventListener("pointerdown",Oe),r.addEventListener("pointermove",Ce),r.addEventListener("pointerup",te),r.addEventListener("pointercancel",te),r.addEventListener("pointerleave",He);const ke=()=>{e.bindVertexArray(fe),e.drawArrays(e.TRIANGLES,0,6)},Ge=o=>{if(ve=requestAnimationFrame(Ge),!D||!M)return;const{cell:s,focusBand:n,twist:c,rise:u,cardRatio:i}=w.current,re=B*i;lt++%Nt===0&&(N=De(getComputedStyle(r).backgroundColor),Ne=De(w.current.accent??getComputedStyle(r).color));const I=k.every(a=>a.texture);I&&!Z&&(Z=o);const Y=Z?o-Z:0;if(I&&W&&!O){for(let h=0;h<l;h++){const y=(Y-h*Dt)/Ft;ge[ct[h]]=1-q(y,0,1)}const a=q(Y/ze,0,1);x=p-Mt*(1-$e(a))}else I&&ge.fill(0);const ft=W&&!O&&I&&Y<ze;if(T){const a=q((o-T.at)/Ut,0,1);p=T.from+(T.to-T.from)*$e(a),a>=1&&(T=null)}else!_&&o-Q>bt&&(p=Math.round(p),_=!0);const dt=x;ft||(x+=(p-x)*(O?1:_?At:Tt));const ht=x-dt;Ee+=(q(ht,-qe,qe)-Ee)*yt;const Ve=((Math.round(p)+Re)%l+l)%l;et(a=>a===Ve?a:Ve),U>=0&&pe<St&&(G=Be(U,V)),pe*=.8;for(let a=0;a<l;a++){const y=a===G?1:0;ee[a]+=(y-ee[a])*(y>ee[a]?We:je);let be=0;if(G>=0){let oe=Math.abs(a-G);oe=Math.min(oe,l-oe),be=q(oe/wt,0,1)}J[a]+=(be-J[a])*(be>J[a]?We:je)}e.bindFramebuffer(e.FRAMEBUFFER,de),e.viewport(0,0,r.width,r.height),e.enable(e.DEPTH_TEST),e.clearBufferfv(e.COLOR,0,[N[0],N[1],N[2],1]),e.clearBufferfv(e.COLOR,1,[0,0,0,1]),e.clear(e.DEPTH_BUFFER_BIT),e.useProgram(z),e.bindVertexArray(ue),e.uniform1f(m("uCount"),l),e.uniform1f(m("uProgress"),x),e.uniform1f(m("uAngleStep"),c),e.uniform1f(m("uPitch"),u*B),e.uniform1f(m("uVelocity"),Ee),e.uniform2f(m("uCard"),re,B),e.uniform1f(m("uFocal"),X),e.uniform1f(m("uAspect"),D/M),e.uniform3fv(m("uBackground"),N),e.uniform1i(m("uMap"),0),e.uniform1f(m("uEntryScale"),9.5),e.uniform1f(m("uEntryAspect"),i),e.activeTexture(e.TEXTURE0);for(let a=0;a<l;a++){const h=k[a];h.texture&&(e.bindTexture(e.TEXTURE_2D,h.texture),e.uniform1f(m("uIndex"),a),e.uniform1f(m("uHover"),ee[a]),e.uniform1f(m("uDim"),J[a]),e.uniform1f(m("uEntry"),ge[a]),e.uniform2f(m("uImageRatio"),h.aspect<i?1:i/h.aspect,h.aspect<i?h.aspect/i:1),e.drawArrays(e.TRIANGLES,0,nt))}e.disable(e.DEPTH_TEST),e.useProgram($),e.uniform1i(se("uMap"),0),e.uniform1f(se("uSpread"),4.5);let Xe=F;for(let a=0;a<4;a++){const h=Math.max(1,r.width>>a+1),y=Math.max(1,r.height>>a+1);e.bindFramebuffer(e.FRAMEBUFFER,me[a]),e.viewport(0,0,h,y),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,Xe),e.uniform2f(se("uTexel"),1/h,1/y),ke(),Xe=H[a]}e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,r.width,r.height),e.useProgram(K);const mt=[F,C,...H],Et=["uScene","uMeta","uBlur1","uBlur2","uBlur3","uBlur4"];mt.forEach((a,h)=>{e.activeTexture(e.TEXTURE0+h),e.bindTexture(e.TEXTURE_2D,a),e.uniform1i(A(Et[h]),h)}),e.uniform2f(A("uResolution"),r.width,r.height),e.uniform3fv(A("uBackground"),N),e.uniform3fv(A("uAccent"),Ne),e.uniform1f(A("uFocusSize"),n),e.uniform1f(A("uDitherScale"),s),e.uniform1f(A("uEntryScale"),9.5),ke(),e.activeTexture(e.TEXTURE0)};return ve=requestAnimationFrame(Ge),()=>{cancelAnimationFrame(ve),Ie.disconnect(),r.removeEventListener("wheel",Le),r.removeEventListener("pointerdown",Oe),r.removeEventListener("pointermove",Ce),r.removeEventListener("pointerup",te),r.removeEventListener("pointercancel",te),r.removeEventListener("pointerleave",He);for(const o of it)o.onload=null;for(const o of k)o.texture&&e.deleteTexture(o.texture);e.deleteTexture(F),e.deleteTexture(C),H.forEach(o=>e.deleteTexture(o)),me.forEach(o=>e.deleteFramebuffer(o)),e.deleteFramebuffer(de),e.deleteRenderbuffer(he),e.deleteBuffer(Me),e.deleteBuffer(Ue),e.deleteVertexArray(ue),e.deleteVertexArray(fe),e.deleteProgram(z),e.deleteProgram($),e.deleteProgram(K)}},[at,l,O,W]),rt?v.jsxs("section",{"aria-roledescription":"carousel","aria-label":f??"Gallery",className:Ye("bg-background text-foreground relative h-full min-h-[24rem] w-full overflow-hidden select-none",Se),...we,children:[v.jsx("canvas",{ref:Fe,tabIndex:0,role:"listbox","aria-label":f??"Gallery","aria-activedescendant":`dither-helix-${j}`,className:"bg-background text-foreground focus-visible:outline-foreground absolute inset-0 h-full w-full cursor-grab touch-pan-x outline-none focus-visible:outline-2 focus-visible:-outline-offset-4 active:cursor-grabbing",onKeyDown:r=>{if(r.key==="ArrowDown")ne.current(1);else if(r.key==="ArrowUp")ne.current(-1);else return;r.preventDefault()}}),v.jsx("ul",{className:"sr-only",children:t.map((r,e)=>v.jsx("li",{id:`dither-helix-${e}`,role:"option","aria-selected":e===j,children:r.title},r.image))}),f?v.jsx("div",{"data-rbb-part":"brand",className:"pointer-events-none absolute top-[6%] left-[5%] text-sm font-medium tracking-tight",children:f}):null,v.jsx("div",{"data-rbb-part":"title",className:"pointer-events-none absolute bottom-[7%] left-[5%] text-2xl leading-none font-medium tracking-tight",children:t[j]?.title}),v.jsxs("div",{"data-rbb-part":"counter",className:"text-muted-foreground pointer-events-none absolute right-[5%] bottom-[7%] text-sm tabular-nums",children:[String(j+1).padStart(2,"0"),v.jsxs("span",{className:"opacity-50",children:[" / ",String(l).padStart(2,"0")]})]})]}):v.jsx("section",{"aria-roledescription":"carousel","aria-label":f??"Gallery",className:Ye("bg-background text-foreground relative h-full min-h-[24rem] w-full",Se),...we,children:v.jsx("ul",{className:"flex h-full snap-y snap-mandatory flex-col items-center gap-3 overflow-y-auto py-[6%]",children:t.map(r=>v.jsx("li",{className:"w-[62%] shrink-0 snap-center",children:v.jsx("img",{src:r.image,alt:r.title,className:"bg-muted w-full rounded-lg object-cover",style:{aspectRatio:ae}})},r.image))})})}export{Gt as default};
