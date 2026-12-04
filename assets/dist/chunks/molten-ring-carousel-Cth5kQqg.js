import{c as We}from"./crafterui-Co-1EAvP.js";import{r as T,j as x}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const H=24,V=24,at=.087,rt=.015,ot=.035,st=1.55,it=.085,lt=.65,je=.065,ct=.09,ut=1.7,ie=.14,le=.06,dt=.042,Oe=.035,He=.15,ft=2.4,ht=.01,mt=20,pt=7,gt=.2,vt=1.15,xt=.35,wt=.015,bt=.035,At=.08,Et=.15,yt=.05,St=.0125,Rt=8,Ct=.004,Tt=.05,Mt=.0075,_t=.0022,Lt=.007,kt=.08,Dt=260,Ut=.06,Nt=6,Pt=700,Ft=2600,It=20,q=(a,l,u)=>Math.min(u,Math.max(l,a)),qt=a=>a<.5?4*a*a*a:1-Math.pow(-2*a+2,3)/2,Xt=a=>1-Math.pow(1-q(a,0,1),3),Bt=`#version 300 es
in vec2 aPos;
out vec2 vUv;
void main() {
  vUv = aPos;
  gl_Position = vec4(aPos * 2.0 - 1.0, 0.0, 1.0);
}`,zt=`#version 300 es
precision highp float;

#define MAX_CARDS ${H}
#define MAX_STRANDS ${V}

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
}`;function Gt(a,l,u){const d=a.createProgram();if(!d)return null;for(const[v,w]of[[a.VERTEX_SHADER,l],[a.FRAGMENT_SHADER,u]]){const h=a.createShader(v);if(!h)return null;if(a.shaderSource(h,w),a.compileShader(h),!a.getShaderParameter(h,a.COMPILE_STATUS))return console.error(a.getShaderInfoLog(h)),null;a.attachShader(d,h),a.deleteShader(h)}return a.bindAttribLocation(d,0,"aPos"),a.linkProgram(d),a.getProgramParameter(d,a.LINK_STATUS)?d:(console.error(a.getProgramInfoLog(d)),null)}function Wt(a,l){const u=new Map;return d=>{let v=u.get(d);return v===void 0&&(v=a.getUniformLocation(l,d),u.set(d,v)),v}}function jt(){const a=document.createElement("canvas");a.width=a.height=1;const l=a.getContext("2d",{willReadFrequently:!0});return u=>{if(!l)return[0,0,0];l.fillStyle="#000",l.fillStyle=u,l.fillRect(0,0,1,1);const[d,v,w]=l.getImageData(0,0,1,1).data;return[d/255,v/255,w/255]}}function Ot(a,l,u,d){const v=Math.ceil(a.length/l),w=document.createElement("canvas");w.width=l*u,w.height=v*Math.round(u/d);const h=w.getContext("2d");if(!h)return w;const M=Math.round(u/d);return a.forEach((y,X)=>{if(!y.naturalWidth||!y.naturalHeight)return;const B=X%l*u,_=Math.floor(X/l)*M,Y=Math.max(u/y.naturalWidth,M/y.naturalHeight),C=y.naturalWidth*Y,$=y.naturalHeight*Y;h.save(),h.beginPath(),h.rect(B,_,u,M),h.clip(),h.drawImage(y,B+(u-C)/2,_+(M-$)/2,C,$),h.restore()}),w}function $t({items:a,brand:l,arc:u=1,cardSize:d=.265,cardRatio:v=1.5,fuse:w=at,threads:h=!0,glass:M=!0,className:y,...X}){const B=T.useRef(null),[_,Y]=T.useState(0),[C,$]=T.useState(!1),[Ve,Ye]=T.useState(!0),ce=T.useRef({arc:u,cardSize:d,cardRatio:v,fuse:w,threads:h,glass:M});ce.current={arc:u,cardSize:d,cardRatio:v,fuse:w,threads:h,glass:M};const ue=T.useRef(()=>{}),r=Math.min(a.length,H),$e=a.map(n=>n.image).join(" ");T.useEffect(()=>{const n=window.matchMedia("(prefers-reduced-motion: reduce)"),e=()=>$(n.matches);return e(),n.addEventListener("change",e),()=>n.removeEventListener("change",e)},[]),T.useEffect(()=>{const n=B.current;if(!n||!r)return;const e=n.getContext("webgl2",{alpha:!0,premultipliedAlpha:!1,antialias:!1});if(!e){Ye(!1);return}const Je=jt(),J=Gt(e,Bt,zt);if(!J)return;const s=Wt(e,J),fe=e.createVertexArray();e.bindVertexArray(fe);const Te=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Te),e.bufferData(e.ARRAY_BUFFER,new Float32Array([0,0,1,0,0,1,0,1,1,0,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const he=Math.min(4,r),Ke=512;let L=null,Qe=0;const Me=a.slice(0,r).map(o=>{const f=new Image;f.crossOrigin="anonymous",f.decoding="async";const p=()=>{++Qe<r||(L=e.createTexture(),e.bindTexture(e.TEXTURE_2D,L),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,Ot(Me,he,Ke,ce.current.cardRatio)),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE))};return f.onload=p,f.onerror=()=>{console.warn(`molten-ring-carousel: ${o.image} failed to load`),p()},f.src=o.image,f});let N=0,z=0,K=0,b=0,Q=0,k=!0,A=-1,P=-1,G=-1,Z=0,me=0,_e=0,pe=0,Ze=0,ge=0,S=null,Le=[0,0,0];const ve=new Float32Array(r),xe=new Float32Array(r),ee=new Float32Array(r),te=new Float32Array(r),we=new Float32Array(H*2),ke=new Float32Array(H),W=new Float32Array(H*4),be=new Float32Array(V*2),Ae=new Float32Array(V*2),j=new Float32Array(V*4),i=Array.from({length:r},()=>({x:0,y:0,angle:0,scale:1})),Ee=Math.floor(r/2),De=()=>{const o=n.clientWidth,f=n.clientHeight;if(!o||!f)return;const p=Math.min(window.devicePixelRatio||1,2);N=o,z=f,n.width=Math.round(o*p),n.height=Math.round(f*p)};De();const Ue=new ResizeObserver(De);Ue.observe(n);const Ne=o=>{o.preventDefault(),S=null,b+=o.deltaY*_t,Q=performance.now(),k=!1};n.addEventListener("wheel",Ne,{passive:!1}),ue.current=o=>{S={from:b,to:Math.round(b)+o,at:performance.now()},Q=performance.now(),k=!0};let F=null,ye=0;const Pe=o=>{F=o.clientY,ye=0,S=null,n.setPointerCapture(o.pointerId)},Fe=o=>{const f=n.getBoundingClientRect(),p=o.clientX-f.left,D=o.clientY-f.top;if(Z=Math.hypot(p-P,D-G),P=p,G=D,F!==null){const ae=F-o.clientY;ye+=Math.abs(ae),F=o.clientY,b+=ae*Lt,Q=performance.now(),k=!1}},ne=()=>{const o=F!==null&&ye<Nt;if(F=null,!o||A<0)return;const f=((A-Ee)%r+r)%r;S={from:b,to:f+Math.round((b-f)/r)*r,at:performance.now()},k=!0},Ie=()=>{P=-1,G=-1,A=-1};n.addEventListener("pointerdown",Pe),n.addEventListener("pointermove",Fe),n.addEventListener("pointerup",ne),n.addEventListener("pointercancel",ne),n.addEventListener("pointerleave",Ie);const qe=o=>{if(ge=requestAnimationFrame(qe),!N||!z)return;const f=pe?Math.min((o-pe)/1e3,1/20):0;pe=o,_e+=f;const p=ce.current;Ze++%It===0&&(Le=Je(getComputedStyle(n).color)),L&&(me=C?1:Math.min(1,me+f*1e3/Ft));const D=qt(me);if(S){const t=q((o-S.at)/Pt,0,1);b=S.from+(S.to-S.from)*Xt(t),t>=1&&(S=null)}else!k&&o-Q>Dt&&(b=Math.round(b),k=!0);K+=(b-K)*(C?1:k?Ut:kt);const ae=Math.abs(b-K),Xe=((Math.round(b)+Ee)%r+r)%r;Y(t=>t===Xe?t:Xe);const c=N*p.cardSize,I=c/p.cardRatio,re=N*p.arc,et=I*st/re,tt=-re;for(let t=0;t<r;t++){const R=(((t-K)%r+r)%r-Ee)*et*D;i[t].angle=R,i[t].x=tt+Math.cos(R)*re,i[t].y=Math.sin(R)*re}const Se=P>=0?P-N/2:0,Re=G>=0?z/2-G:0,Ce=P>=0?1:0;if(Ce&&Z<24){A=-1;let t=1/0;for(let g=0;g<r;g++){const R=Math.abs(Se-i[g].x),m=Math.abs(Re-i[g].y);if(R>c/2||m>I/2)continue;const U=R+m;U<t&&(t=U,A=g)}}Z*=.85;let E=0;for(let t=0;t<r;t++){const g=Se-i[t].x,R=Re-i[t].y,m=Ce?Math.max(0,1-Math.hypot(g,R)/(c*ut)):0,U=t===A?1:0,O=g*(m*m)*je*c*.02,nt=R*(m*m)*je*c*.02;ve[t]+=(O-ve[t])*(m>0?ie:le),xe[t]+=(nt-xe[t])*(m>0?ie:le);let Be=0,oe=0;if(A>=0&&t!==A){let se=Math.abs(t-A);se=Math.min(se,r-se);const Ge=Math.max(0,1-se/ft);Be=Math.sign(i[t].y-i[A].y||1)*Ge*dt*c,oe=Ge*He}te[t]+=(oe-te[t])*(oe>te[t]?ie:le);const ze=m*m*ct+U*Oe-oe*(Oe/He);ee[t]+=(ze-ee[t])*(ze>ee[t]?ie:le),i[t].x+=ve[t],i[t].y+=xe[t]+Be,i[t].scale=(.18+.82*D)*(1+ee[t]),we[t*2]=i[t].x,we[t*2+1]=i[t].y,ke[t]=i[t].angle,W[t*4]=i[t].scale,W[t*4+1]=i[t].scale,W[t*4+2]=1-te[t],W[t*4+3]=t}if(p.threads)for(let t=0;t<r&&E<V;t++){const g=(t+1)%r,m=(Math.hypot(i[g].x-i[t].x,i[g].y-i[t].y)-I)/(I*vt);if(m>1||m<-1)continue;const U=Math.max(1-D,A===t||A===g?1:0);if(U<.02)continue;const O=I*.5*gt*U*(1-q(m,0,1));O<=.5||(be[E*2]=i[t].x,be[E*2+1]=i[t].y,Ae[E*2]=i[g].x,Ae[E*2+1]=i[g].y,j[E*4]=O,j[E*4+1]=O*xt,j[E*4+2]=wt*c*q(m,0,1),j[E*4+3]=bt*c,E++)}e.viewport(0,0,n.width,n.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(J),e.bindVertexArray(fe),e.uniform2f(s("uResolution"),N,z),e.uniform2f(s("uSize"),c,I),e.uniform1f(s("uCorner"),rt*c),e.uniform1f(s("uCount"),r),e.uniform2fv(s("uCentre"),we),e.uniform1fv(s("uAngle"),ke),e.uniform4fv(s("uCardState"),W),e.uniform1f(s("uStrandCount"),E),e.uniform2fv(s("uStrandA"),be),e.uniform2fv(s("uStrandB"),Ae),e.uniform4fv(s("uStrandPar"),j),e.uniform1f(s("uFuse"),p.fuse*c),e.uniform1f(s("uJitter"),C?0:Mt*c*q(ae*2+(1-D),0,1)),e.uniform1f(s("uTime"),C?0:_e),e.uniform3fv(s("uColor"),Le),e.uniform1f(s("uCrossfade"),ot*c),e.uniform1f(s("uHasArt"),L?1:0),e.uniform2f(s("uGrid"),he,Math.ceil(r/he)),e.uniform4f(s("uCursor"),Se,Re,Ce,it*c),e.uniform4f(s("uWake"),lt*c,C?0:ht*c*q(Z/40,0,1),mt/c,pt),e.uniform1f(s("uLipDepth"),p.glass?At*z:0),e.uniform4f(s("uLip"),Et*c,yt,St*c,Rt/c),e.uniform1f(s("uFringe"),Ct),e.uniform1f(s("uSheen"),Tt),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,L),e.uniform1i(s("uAtlas"),0),e.drawArrays(e.TRIANGLES,0,6)};return ge=requestAnimationFrame(qe),()=>{cancelAnimationFrame(ge),Ue.disconnect(),n.removeEventListener("wheel",Ne),n.removeEventListener("pointerdown",Pe),n.removeEventListener("pointermove",Fe),n.removeEventListener("pointerup",ne),n.removeEventListener("pointercancel",ne),n.removeEventListener("pointerleave",Ie);for(const o of Me)o.onload=null;L&&e.deleteTexture(L),e.deleteBuffer(Te),e.deleteVertexArray(fe),e.deleteProgram(J)}},[$e,r,C]);const de=a[_];return Ve?x.jsxs("section",{"aria-roledescription":"carousel","aria-label":l??"Gallery",className:We("bg-background text-foreground relative h-full min-h-[24rem] w-full overflow-hidden select-none",y),...X,children:[x.jsx("canvas",{ref:B,tabIndex:0,role:"listbox","aria-label":l??"Gallery","aria-activedescendant":`molten-ring-${_}`,className:"text-foreground focus-visible:outline-foreground absolute inset-0 h-full w-full cursor-grab touch-pan-x outline-none focus-visible:outline-2 focus-visible:-outline-offset-4 active:cursor-grabbing",onKeyDown:n=>{if(n.key==="ArrowDown")ue.current(1);else if(n.key==="ArrowUp")ue.current(-1);else return;n.preventDefault()}}),x.jsx("ul",{className:"sr-only",children:a.map((n,e)=>x.jsxs("li",{id:`molten-ring-${e}`,role:"option","aria-selected":e===_,children:[n.title,n.meta?`. ${n.meta}`:""]},n.image))}),l?x.jsx("div",{"data-rbb-part":"brand",className:"pointer-events-none absolute top-[6%] left-[5%] text-sm font-medium tracking-tight",children:l}):null,x.jsxs("div",{className:"pointer-events-none absolute top-1/2 left-[5%] -translate-y-1/2",children:[x.jsx("div",{"data-rbb-part":"index",className:"text-muted-foreground text-xs tabular-nums",children:String(_+1).padStart(2,"0")}),x.jsx("div",{"data-rbb-part":"title",className:"mt-1 text-xl leading-none font-medium tracking-tight",children:de?.title})]}),de?.meta?x.jsx("div",{"data-rbb-part":"meta",className:"text-muted-foreground pointer-events-none absolute top-1/2 right-[5%] -translate-y-1/2 text-right text-xs",children:de.meta}):null]}):x.jsx("section",{"aria-roledescription":"carousel","aria-label":l??"Gallery",className:We("bg-background text-foreground relative h-full min-h-[24rem] w-full",y),...X,children:x.jsx("ul",{className:"flex h-full snap-y snap-mandatory flex-col items-center gap-3 overflow-y-auto py-[6%]",children:a.map(n=>x.jsx("li",{className:"w-[62%] shrink-0 snap-center",children:x.jsx("img",{src:n.image,alt:n.title,className:"bg-muted w-full rounded-lg object-cover",style:{aspectRatio:v}})},n.image))})})}export{$t as default};
