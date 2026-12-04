import{c as Ge}from"./crafterui-RNcvrfYw.js";import{r as C,j as m}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Y=24,$=24,st=.087,it=.015,lt=.035,ct=1.55,ut=.085,dt=.65,Oe=.065,ft=.09,ht=1.7,ce=.14,ue=.06,mt=.042,He=.035,Ve=.15,pt=2.4,gt=.01,vt=20,xt=7,bt=.2,wt=1.15,At=.35,Et=.015,yt=.035,St=.08,Rt=.15,Ct=.05,Tt=.0125,Mt=8,Lt=.004,_t=.05,kt=.0075,Dt=.0022,Ut=.007,Ft=.08,Nt=260,Pt=.06,It=6,qt=700,Xt=2600,Bt=20,X=(n,l,c)=>Math.min(c,Math.max(l,n)),jt=n=>n<.5?4*n*n*n:1-Math.pow(-2*n+2,3)/2,zt=n=>1-Math.pow(1-X(n,0,1),3),Wt=`#version 300 es
in vec2 aPos;
out vec2 vUv;
void main() {
  vUv = aPos;
  gl_Position = vec4(aPos * 2.0 - 1.0, 0.0, 1.0);
}`,Gt=`#version 300 es
precision highp float;

#define MAX_CARDS ${Y}
#define MAX_STRANDS ${$}

in vec2 vUv;
out vec4 fragColor;

uniform vec2  uResolution;   // px
uniform vec2  uSize;         // resting card size in px - long edge, short edge
uniform float uCorner;

uniform float uCount;
uniform vec2  uCentre[MAX_CARDS];   // centre in px, origin at the stage centre
uniform float uAngle[MAX_CARDS];   // radians
// xy = per-axis scale, z = brightness, w = atlas cell index. Packed together
// because a uniform-array slot is a full vec4 register regardless of the
// declared type, so zw are free once xy are spent.
uniform vec4  uCardState[MAX_CARDS];

uniform float uStrandCount;
uniform vec2  uStrandA[MAX_STRANDS];
uniform vec2  uStrandB[MAX_STRANDS];
uniform vec4  uStrandPar[MAX_STRANDS];  // end thickness, waist, hang, weld width

uniform float uFuse;            // blend strength, px
uniform float uJitter;
uniform float uTime;
uniform vec3  uColor;        // untextured fallback, and the loading silhouette

uniform sampler2D uAtlas;    // one sheet; sampler arrays need a constant index
uniform vec2  uGrid;         // cells across, down
uniform float uCrossfade;        // px over which neighbouring art crossfades
uniform float uHasArt;

uniform vec4  uCursor;        // xy in px, z = engaged 0..1, w = added fusion
uniform vec4  uWake;         // radius px, amplitude px, spatial freq, rate

uniform float uLipDepth;         // glass lip depth, px - 0 turns it off
uniform vec4  uLip;        // refract px, squeeze, ripple px, ripple frequency
uniform float uFringe;
uniform float uSheen;

vec2 atlasUV(vec2 uv, float idx) {
  return (vec2(mod(idx, uGrid.x), floor(idx / uGrid.x)) + uv) / uGrid;
}

/* Bilinear value noise. The perturbation is small and rides on a surface
   already in motion, so a simplex implementation would cost twenty more lines
   for a difference nobody could pick out. */
float hash(vec2 p) { return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
float noise(vec2 p) {
  vec2 i = floor(p), f = fract(p);
  f = f * f * (3.0 - 2.0 * f);
  return mix(
    mix(hash(i), hash(i + vec2(1.0, 0.0)), f.x),
    mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), f.x),
    f.y
  ) * 2.0 - 1.0;
}

float sdRoundBox(vec2 p, vec2 b, float r) {
  vec2 q = abs(p) - b + r;
  return min(max(q.x, q.y), 0.0) + length(max(q, 0.0)) - r;
}

/* One strand spanning two cards: a slab laid centre to centre, as thick at
   each end as the edge it grows from, waisted at the midpoint and hanging under
   its own weight.

   Swept as a box, not a capsule. A capsule's circular cross-section would
   balloon past the cards' own flat faces once they fused; a box tucks inside
   them, so a merged pair keeps the outline of a single card. */
float sdStrand(vec2 p, vec2 a, vec2 b, float rEnd, float rMid, float sag) {
  vec2 ba = b - a;
  float len = length(ba);
  if (len < 0.001) return 1e6;

  vec2 dir = ba / len;
  vec2 nrm = vec2(-dir.y, dir.x);
  vec2 q = p - (a + b) * 0.5;
  float along = dot(q, dir);
  float across = dot(q, nrm);

  float h = clamp(along / len + 0.5, 0.0, 1.0);
  float bell = sin(3.14159265 * h);        // peaks mid-span, vanishes at both ends
  across += sag * bell * nrm.y;            // hang, projected onto the perpendicular
  float r = mix(rMid, rEnd, pow(1.0 - bell, 1.7));

  // Square ends, which finish inside the cards and are never on screen.
  return max(abs(along) - len * 0.5, abs(across) - r);
}

/* Smooth minimum - the one operator the whole look rests on. Against the 1e6
   sentinel it degrades cleanly to an ordinary min(). */
float smin(float a, float b, float k) {
  if (k <= 0.0001) return min(a, b);
  float h = clamp(0.5 + 0.5 * (b - a) / k, 0.0, 1.0);
  return mix(b, a, h) - k * h * (1.0 - h);
}

/* The upper and lower margins behave like the ground edge of a thick pane.
   Since the whole scene is evaluated from p, displacing p at this point bends
   cards and strands together in one pass - no extra target, no second warp. */
float lipWarp(inout vec2 p) {
  if (uLipDepth <= 0.5) return 0.0;
  float dy = abs(p.y) - (uResolution.y * 0.5 - uLipDepth);
  if (dy <= 0.0) return 0.0;

  float t = clamp(dy / uLipDepth, 0.0, 1.0);
  // A circular falloff: almost flat where the band begins and dropping away
  // steeply at the boundary, which is what sells depth over a plain gradient.
  float bend = 1.0 - sqrt(max(0.0, 1.0 - t * t));

  // Sampling from deeper inside displaces detail toward the margin, so the
  // image elongates into the band and grows as it nears the boundary.
  p.y -= sign(p.y) * bend * (uLip.x + sin(p.x * uLip.w) * uLip.z);
  p.x *= 1.0 - bend * uLip.y;
  return bend;
}

void main() {
  vec2 p = (vUv - 0.5) * uResolution;
  float bend = lipWarp(p);

  // Measured after the displacement so the cursor lives in the same warped
  // space the cards do - carried into the band, its influence bends along with
  // them instead of lying flat across the top.
  float toCursor = length(p - uCursor.xy);

  // Fusion radius rises within a pool centred on the pointer, slackening the
  // field just where contact occurs while it stays taut elsewhere. Computed once
  // per pixel rather than per card, costing a single length() for the loop.
  float k = uFuse;
  if (uCursor.z > 0.001) {
    float t = 1.0 - smoothstep(0.0, max(uWake.x, 1.0), toCursor);
    k += uCursor.w * uCursor.z * t * t;
  }

  float d = 1e6;

  // The nearest two cards, carried alongside the distance so colour resolves in
  // the same loop rather than a second one. Where the field bridges a pair both
  // register as close, which is precisely where the crossfade should sit.
  float d0 = 1e6, d1 = 1e6;
  vec2 uv0 = vec2(0.5), uv1 = vec2(0.5);
  float im0 = 0.0, im1 = 0.0;
  float dm0 = 1.0, dm1 = 1.0;

  float halfSpan = length(uSize) * 0.5;

  for (int i = 0; i < MAX_CARDS; i++) {
    if (float(i) >= uCount) break;

    vec4 st = uCardState[i];
    float grown = max(st.x, st.y);
    if (grown <= 0.0001) continue;

    vec2 q = p - uCentre[i];
    // Beyond this radius a card cannot reach the surface, so it is rejected
    // before any transcendentals run - which is what makes two dozen of them
    // affordable. Sized off the card itself, since one swollen beneath the
    // cursor covers more ground than its resting footprint, as does the wider
    // fusion radius around it.
    float cull = halfSpan * grown + k + uJitter + 8.0;
    if (dot(q, q) > cull * cull) continue;

    float ca = cos(uAngle[i]), sa = sin(uAngle[i]);
    q = vec2(q.x * ca + q.y * sa, -q.x * sa + q.y * ca);

    vec2 halfSize = max(uSize * 0.5 * st.xy, vec2(0.0001));
    // Opens as a lozenge and settles into the rounded rectangle as it grows, so
    // arrival reads as a droplet finding its form, not a box being scaled.
    float rMax = min(halfSize.x, halfSize.y);
    float r = min(rMax, mix(rMax, uCorner, smoothstep(0.30, 1.0, min(st.x, st.y))));

    float di = sdRoundBox(q, halfSize, r);
    d = smin(d, di, k);

    // Clamped so that fused area beyond a card's own bounds takes that card's
    // edge pixels instead of tiling or spilling into the adjacent atlas cell.
    vec2 luv = clamp(q / (2.0 * halfSize) + 0.5, 0.004, 0.996);
    luv.y = 1.0 - luv.y;

    if (di < d0) {
      d1 = d0; uv1 = uv0; im1 = im0; dm1 = dm0;
      d0 = di; uv0 = luv; im0 = st.w; dm0 = st.z;
    } else if (di < d1) {
      d1 = di; uv1 = luv; im1 = st.w; dm1 = st.z;
    }
  }

  for (int i = 0; i < MAX_STRANDS; i++) {
    if (float(i) >= uStrandCount) break;
    vec4 par = uStrandPar[i];
    // Negative radii are allowed, and wanted: they raise the strand's field
    // above the surface so it withdraws smoothly instead of stalling at zero
    // and leaving a half-resolved hairline behind.
    if (par.x <= -3.0) continue;
    vec2 a = uStrandA[i], b = uStrandB[i];
    vec2 mid = (a + b) * 0.5;
    float span = length(b - a) * 0.5 + par.x + par.w + 8.0;
    if (dot(p - mid, p - mid) > span * span) continue;
    d = smin(d, sdStrand(p, a, b, par.x, par.y, par.z), par.w);
  }

  // Surface tension, scaled to nothing at rest so a settled ring is perfectly
  // smooth.
  if (uJitter > 0.001) {
    d += noise(p * 0.012 + vec2(uTime * 0.22, uTime * -0.17)) * uJitter;
  }

  // A wake trailing the cursor, expanding outward and decaying over the same
  // radius the slackening uses, so a quick pass leaves a disturbance that
  // persists a moment after the gesture ends.
  if (uWake.y > 0.001) {
    d += sin(toCursor * uWake.z - uTime * uWake.w)
       * uWake.y * exp(-toCursor / max(uWake.x, 1.0));
  }

  // Bounded at both ends rather than only below. The rejection test above puts
  // a discontinuity in the field, and fwidth measured across it would return a
  // huge derivative, tracing a translucent seam along every rejection boundary.
  float aa = clamp(fwidth(d), 0.5, 2.0);
  float alpha = 1.0 - smoothstep(-aa, aa, d);
  if (alpha <= 0.001) discard;

  // Equal weight where the two nearest cards tie, settling on whichever leads
  // once the margin exceeds the crossfade width. Artwork and brightness both
  // ride this weight, so neither can leave a visible join through fused area.
  float nearest = smoothstep(-uCrossfade, uCrossfade, d1 - d0);

  vec3 col = uColor;
  if (uHasArt > 0.5) {
    // Branch on a uniform, keeping derivatives well defined across the quad.
    // The offset scales with band depth, so outside it all three taps collapse
    // onto one texel.
    vec2 fr = vec2(uFringe * bend, 0.0);
    vec3 c0 = vec3(
      texture(uAtlas, atlasUV(uv0 + fr, im0)).r,
      texture(uAtlas, atlasUV(uv0, im0)).g,
      texture(uAtlas, atlasUV(uv0 - fr, im0)).b
    );
    vec3 c1 = vec3(
      texture(uAtlas, atlasUV(uv1 + fr, im1)).r,
      texture(uAtlas, atlasUV(uv1, im1)).g,
      texture(uAtlas, atlasUV(uv1 - fr, im1)).b
    );
    col = mix(c1, c0, nearest);
  }

  // Every card except the selected one is attenuated, leaving that card the
  // only fully lit surface in the frame.
  col *= mix(dm1, dm0, nearest);

  // A little brightening where the band is steepest, so it reads as a surface
  // taking light and not purely as a distortion.
  col += bend * uSheen;

  fragColor = vec4(col, alpha);
}`;function Ot(n,l,c){const d=n.createProgram();if(!d)return null;for(const[x,b]of[[n.VERTEX_SHADER,l],[n.FRAGMENT_SHADER,c]]){const h=n.createShader(x);if(!h)return null;if(n.shaderSource(h,b),n.compileShader(h),!n.getShaderParameter(h,n.COMPILE_STATUS))return console.error(n.getShaderInfoLog(h)),null;n.attachShader(d,h),n.deleteShader(h)}return n.bindAttribLocation(d,0,"aPos"),n.linkProgram(d),n.getProgramParameter(d,n.LINK_STATUS)?d:(console.error(n.getProgramInfoLog(d)),null)}function Ht(n,l){const c=new Map;return d=>{let x=c.get(d);return x===void 0&&(x=n.getUniformLocation(l,d),c.set(d,x)),x}}function Vt(){const n=document.createElement("canvas");n.width=n.height=1;const l=n.getContext("2d",{willReadFrequently:!0});return c=>{if(!l)return[0,0,0];l.fillStyle="#000",l.fillStyle=c,l.fillRect(0,0,1,1);const[d,x,b]=l.getImageData(0,0,1,1).data;return[d/255,x/255,b/255]}}function Yt(n,l,c,d){const x=Math.ceil(n.length/l),b=document.createElement("canvas");b.width=l*c,b.height=x*Math.round(c/d);const h=b.getContext("2d");if(!h)return b;const T=Math.round(c/d);return n.forEach((y,J)=>{if(!y.naturalWidth||!y.naturalHeight)return;const K=J%l*c,B=Math.floor(J/l)*T,U=Math.max(c/y.naturalWidth,T/y.naturalHeight),j=y.naturalWidth*U,M=y.naturalHeight*U;h.save(),h.beginPath(),h.rect(K,B,c,T),h.clip(),h.drawImage(y,K+(c-j)/2,B+(T-M)/2,j,M),h.restore()}),b}function Zt({items:n,brand:l,arc:c=1,cardSize:d=.265,cardRatio:x=1.5,fuse:b=st,threads:h=!0,glass:T=!0,className:y,label:J,counter:K=!0,...B}){const U=J||l||"Gallery",j=C.useRef(null),[M,Ye]=C.useState(0),[F,$e]=C.useState(!1),[Je,Ke]=C.useState(!0),de=C.useRef({arc:c,cardSize:d,cardRatio:x,fuse:b,threads:h,glass:T});de.current={arc:c,cardSize:d,cardRatio:x,fuse:b,threads:h,glass:T};const fe=C.useRef(()=>{}),r=Math.min(n.length,Y),Qe=n.map(a=>a.image).join(" ");C.useEffect(()=>{const a=window.matchMedia("(prefers-reduced-motion: reduce)"),e=()=>$e(a.matches);return e(),a.addEventListener("change",e),()=>a.removeEventListener("change",e)},[]),C.useEffect(()=>{const a=j.current;if(!a||!r)return;const e=a.getContext("webgl2",{alpha:!0,premultipliedAlpha:!1,antialias:!1});if(!e){Ke(!1);return}const Ze=Vt(),Q=Ot(e,Wt,Gt);if(!Q)return;const s=Ht(e,Q),he=e.createVertexArray();e.bindVertexArray(he);const Me=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Me),e.bufferData(e.ARRAY_BUFFER,new Float32Array([0,0,1,0,0,1,0,1,1,0,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const me=Math.min(4,r),et=512;let L=null,tt=0;const Le=n.slice(0,r).map(o=>{const f=new Image;f.crossOrigin="anonymous",f.decoding="async";const g=()=>{++tt<r||(L=e.createTexture(),e.bindTexture(e.TEXTURE_2D,L),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,Yt(Le,me,et,de.current.cardRatio)),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE))};return f.onload=g,f.onerror=()=>{console.warn(`molten-ring-carousel: ${o.image} failed to load`),g()},f.src=o.image,f});let N=0,W=0,Z=0,w=0,ee=0,_=!0,A=-1,P=-1,G=-1,te=0,pe=0,_e=0,ge=0,nt=0,ve=0,S=null,ke=[0,0,0];const xe=new Float32Array(r),be=new Float32Array(r),ne=new Float32Array(r),ae=new Float32Array(r),we=new Float32Array(Y*2),De=new Float32Array(Y),O=new Float32Array(Y*4),Ae=new Float32Array($*2),Ee=new Float32Array($*2),H=new Float32Array($*4),i=Array.from({length:r},()=>({x:0,y:0,angle:0,scale:1})),ye=Math.floor(r/2),Ue=()=>{const o=a.clientWidth,f=a.clientHeight;if(!o||!f)return;const g=Math.min(window.devicePixelRatio||1,2);N=o,W=f,a.width=Math.round(o*g),a.height=Math.round(f*g)};Ue();const Fe=new ResizeObserver(Ue);Fe.observe(a);const Ne=o=>{o.preventDefault(),S=null,w+=o.deltaY*Dt,ee=performance.now(),_=!1};a.addEventListener("wheel",Ne,{passive:!1}),fe.current=o=>{S={from:w,to:Math.round(w)+o,at:performance.now()},ee=performance.now(),_=!0};let I=null,Se=0;const Pe=o=>{I=o.clientY,Se=0,S=null,a.setPointerCapture(o.pointerId)},Ie=o=>{const f=a.getBoundingClientRect(),g=o.clientX-f.left,k=o.clientY-f.top;if(te=Math.hypot(g-P,k-G),P=g,G=k,I!==null){const oe=I-o.clientY;Se+=Math.abs(oe),I=o.clientY,w+=oe*Ut,ee=performance.now(),_=!1}},re=()=>{const o=I!==null&&Se<It;if(I=null,!o||A<0)return;const f=((A-ye)%r+r)%r;S={from:w,to:f+Math.round((w-f)/r)*r,at:performance.now()},_=!0},qe=()=>{P=-1,G=-1,A=-1};a.addEventListener("pointerdown",Pe),a.addEventListener("pointermove",Ie),a.addEventListener("pointerup",re),a.addEventListener("pointercancel",re),a.addEventListener("pointerleave",qe);const Xe=o=>{if(ve=requestAnimationFrame(Xe),!N||!W)return;const f=ge?Math.min((o-ge)/1e3,1/20):0;ge=o,_e+=f;const g=de.current;nt++%Bt===0&&(ke=Ze(getComputedStyle(a).color)),L&&(pe=F?1:Math.min(1,pe+f*1e3/Xt));const k=jt(pe);if(S){const t=X((o-S.at)/qt,0,1);w=S.from+(S.to-S.from)*zt(t),t>=1&&(S=null)}else!_&&o-ee>Nt&&(w=Math.round(w),_=!0);Z+=(w-Z)*(F?1:_?Pt:Ft);const oe=Math.abs(w-Z),Be=((Math.round(w)+ye)%r+r)%r;Ye(t=>t===Be?t:Be);const u=N*g.cardSize,q=u/g.cardRatio,se=N*g.arc,at=q*ct/se,rt=-se;for(let t=0;t<r;t++){const R=(((t-Z)%r+r)%r-ye)*at*k;i[t].angle=R,i[t].x=rt+Math.cos(R)*se,i[t].y=Math.sin(R)*se}const Re=P>=0?P-N/2:0,Ce=G>=0?W/2-G:0,Te=P>=0?1:0;if(Te&&te<24){A=-1;let t=1/0;for(let v=0;v<r;v++){const R=Math.abs(Re-i[v].x),p=Math.abs(Ce-i[v].y);if(R>u/2||p>q/2)continue;const D=R+p;D<t&&(t=D,A=v)}}te*=.85;let E=0;for(let t=0;t<r;t++){const v=Re-i[t].x,R=Ce-i[t].y,p=Te?Math.max(0,1-Math.hypot(v,R)/(u*ht)):0,D=t===A?1:0,V=v*(p*p)*Oe*u*.02,ot=R*(p*p)*Oe*u*.02;xe[t]+=(V-xe[t])*(p>0?ce:ue),be[t]+=(ot-be[t])*(p>0?ce:ue);let je=0,ie=0;if(A>=0&&t!==A){let le=Math.abs(t-A);le=Math.min(le,r-le);const We=Math.max(0,1-le/pt);je=Math.sign(i[t].y-i[A].y||1)*We*mt*u,ie=We*Ve}ae[t]+=(ie-ae[t])*(ie>ae[t]?ce:ue);const ze=p*p*ft+D*He-ie*(He/Ve);ne[t]+=(ze-ne[t])*(ze>ne[t]?ce:ue),i[t].x+=xe[t],i[t].y+=be[t]+je,i[t].scale=(.18+.82*k)*(1+ne[t]),we[t*2]=i[t].x,we[t*2+1]=i[t].y,De[t]=i[t].angle,O[t*4]=i[t].scale,O[t*4+1]=i[t].scale,O[t*4+2]=1-ae[t],O[t*4+3]=t}if(g.threads)for(let t=0;t<r&&E<$;t++){const v=(t+1)%r,p=(Math.hypot(i[v].x-i[t].x,i[v].y-i[t].y)-q)/(q*wt);if(p>1||p<-1)continue;const D=Math.max(1-k,A===t||A===v?1:0);if(D<.02)continue;const V=q*.5*bt*D*(1-X(p,0,1));V<=.5||(Ae[E*2]=i[t].x,Ae[E*2+1]=i[t].y,Ee[E*2]=i[v].x,Ee[E*2+1]=i[v].y,H[E*4]=V,H[E*4+1]=V*At,H[E*4+2]=Et*u*X(p,0,1),H[E*4+3]=yt*u,E++)}e.viewport(0,0,a.width,a.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(Q),e.bindVertexArray(he),e.uniform2f(s("uResolution"),N,W),e.uniform2f(s("uSize"),u,q),e.uniform1f(s("uCorner"),it*u),e.uniform1f(s("uCount"),r),e.uniform2fv(s("uCentre"),we),e.uniform1fv(s("uAngle"),De),e.uniform4fv(s("uCardState"),O),e.uniform1f(s("uStrandCount"),E),e.uniform2fv(s("uStrandA"),Ae),e.uniform2fv(s("uStrandB"),Ee),e.uniform4fv(s("uStrandPar"),H),e.uniform1f(s("uFuse"),g.fuse*u),e.uniform1f(s("uJitter"),F?0:kt*u*X(oe*2+(1-k),0,1)),e.uniform1f(s("uTime"),F?0:_e),e.uniform3fv(s("uColor"),ke),e.uniform1f(s("uCrossfade"),lt*u),e.uniform1f(s("uHasArt"),L?1:0),e.uniform2f(s("uGrid"),me,Math.ceil(r/me)),e.uniform4f(s("uCursor"),Re,Ce,Te,ut*u),e.uniform4f(s("uWake"),dt*u,F?0:gt*u*X(te/40,0,1),vt/u,xt),e.uniform1f(s("uLipDepth"),g.glass?St*W:0),e.uniform4f(s("uLip"),Rt*u,Ct,Tt*u,Mt/u),e.uniform1f(s("uFringe"),Lt),e.uniform1f(s("uSheen"),_t),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,L),e.uniform1i(s("uAtlas"),0),e.drawArrays(e.TRIANGLES,0,6)};return ve=requestAnimationFrame(Xe),()=>{cancelAnimationFrame(ve),Fe.disconnect(),a.removeEventListener("wheel",Ne),a.removeEventListener("pointerdown",Pe),a.removeEventListener("pointermove",Ie),a.removeEventListener("pointerup",re),a.removeEventListener("pointercancel",re),a.removeEventListener("pointerleave",qe);for(const o of Le)o.onload=null;L&&e.deleteTexture(L),e.deleteBuffer(Me),e.deleteVertexArray(he),e.deleteProgram(Q)}},[Qe,r,F]);const z=n[M];return Je?m.jsxs("section",{"aria-roledescription":"carousel","aria-label":U,className:Ge("bg-background text-foreground relative h-full min-h-[24rem] w-full overflow-hidden select-none",y),...B,children:[m.jsx("canvas",{ref:j,tabIndex:0,role:"listbox","aria-label":U,"aria-activedescendant":`molten-ring-${M}`,className:"text-foreground focus-visible:outline-foreground absolute inset-0 h-full w-full cursor-grab touch-pan-x outline-none focus-visible:outline-2 focus-visible:-outline-offset-4 active:cursor-grabbing",onKeyDown:a=>{if(a.key==="ArrowDown")fe.current(1);else if(a.key==="ArrowUp")fe.current(-1);else return;a.preventDefault()}}),m.jsx("ul",{className:"sr-only",children:n.map((a,e)=>m.jsxs("li",{id:`molten-ring-${e}`,role:"option","aria-selected":e===M,children:[a.title,a.meta?`. ${a.meta}`:""]},a.image))}),l?m.jsx("div",{"data-rbb-part":"brand",className:"pointer-events-none absolute top-[6%] left-[5%] text-sm font-medium tracking-tight",children:l}):null,m.jsxs("div",{className:"pointer-events-none absolute top-1/2 left-[5%] -translate-y-1/2",children:[K?m.jsx("div",{"data-rbb-part":"index",className:"text-muted-foreground text-xs tabular-nums",children:String(M+1).padStart(2,"0")}):null,m.jsx("div",{"data-rbb-part":"title",className:"mt-1 text-xl leading-none font-medium tracking-tight",children:m.jsx($t,{href:z?.href,newTab:z?.newTab,children:z?.title})})]}),z?.meta?m.jsx("div",{"data-rbb-part":"meta",className:"text-muted-foreground pointer-events-none absolute top-1/2 right-[5%] -translate-y-1/2 text-right text-xs",children:z.meta}):null]}):m.jsx("section",{"aria-roledescription":"carousel","aria-label":U,className:Ge("bg-background text-foreground relative h-full min-h-[24rem] w-full",y),...B,children:m.jsx("ul",{className:"flex h-full snap-y snap-mandatory flex-col items-center gap-3 overflow-y-auto py-[6%]",children:n.map(a=>m.jsx("li",{className:"w-[62%] shrink-0 snap-center",children:m.jsx("img",{src:a.image,alt:a.title,className:"bg-muted w-full rounded-lg object-cover",style:{aspectRatio:x}})},a.image))})})}function $t({href:n,newTab:l,children:c}){return n?m.jsx("a",{href:n,target:l?"_blank":void 0,rel:l?"noopener":void 0,style:{pointerEvents:"auto"},children:c}):m.jsx(m.Fragment,{children:c})}export{Zt as default};
