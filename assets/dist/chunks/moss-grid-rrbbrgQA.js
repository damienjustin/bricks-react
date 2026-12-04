/* empty css                 */import{r as i,j as c}from"./react-CUuyZoC8.js";import{C as re,g as ie,D as se,B as le,N as ce,V as ue,a as V,b as de}from"./r3f-DIY3qSmT.js";import{e as ve}from"./postprocessing-CDGqX-ie.js";import{h as m,f as X,br as fe,aO as he,w as me,a7 as xe,E as Z,i as w,R as pe,by as ge,e as q,c as we}from"./three-BzcCX9L2.js";import"./helpers-CUz_VXi_.js";const Q="(prefers-reduced-motion: reduce)";function ye(){return typeof window>"u"?!1:window.matchMedia?.(Q)?.matches??!1}function ze(u){if(typeof window>"u"||!window.matchMedia)return()=>{};const x=window.matchMedia(Q);return x.addEventListener("change",u),()=>x.removeEventListener("change",u)}function Me(){return!1}function Re(){return i.useSyncExternalStore(ze,ye,Me)}const Y=new m(0,1,6.4),be=new m(0,.62,0),I=22,W=19.5,H=-2,N=18,K=.09,k=.075,$="#0d0d0d",f=24,J=`
uniform float uTime;
uniform float uUndulate;
uniform vec3 uPointer;
uniform float uPointerRadius;

vec3 permute(vec3 x) { return mod(((x * 34.0) + 1.0) * x, 289.0); }
float snoise(vec2 v) {
  const vec4 C = vec4(0.211324865405187, 0.366025403784439, -0.577350269189626, 0.024390243902439);
  vec2 i = floor(v + dot(v, C.yy));
  vec2 x0 = v - i + dot(i, C.xx);
  vec2 i1 = (x0.x > x0.y) ? vec2(1.0, 0.0) : vec2(0.0, 1.0);
  vec4 x12 = x0.xyxy + C.xxzz;
  x12.xy -= i1;
  i = mod(i, 289.0);
  vec3 p = permute(permute(i.y + vec3(0.0, i1.y, 1.0)) + i.x + vec3(0.0, i1.x, 1.0));
  vec3 m = max(0.5 - vec3(dot(x0, x0), dot(x12.xy, x12.xy), dot(x12.zw, x12.zw)), 0.0);
  m = m * m;
  m = m * m;
  vec3 x = 2.0 * fract(p * C.www) - 1.0;
  vec3 h = abs(x) - 0.5;
  vec3 ox = floor(x + 0.5);
  vec3 a0 = x - ox;
  m *= 1.79284291400159 - 0.85373472095314 * (a0 * a0 + h * h);
  vec3 g;
  g.x = a0.x * x0.x + h.x * x0.y;
  g.yz = a0.yz * x12.xz + h.yz * x12.yw;
  return 130.0 * dot(m, g);
}

// how much the pointer swells the ground here
float swell(vec2 xz) {
  vec2 d = xz - uPointer.xy;
  return uPointer.z * exp(-dot(d, d) / (uPointerRadius * uPointerRadius));
}

// gentle mossy mounds: a few broad swells with soft hummocks on top, drifting very slowly
float hills(vec2 xz) {
  float t = uTime * 0.02 * uUndulate;
  float h = snoise(xz * 0.24 + vec2(t, 0.0)) * 0.32;
  h += snoise(xz * 0.5 + vec2(4.1, -t * 0.6)) * 0.12;
  h += snoise(xz * 1.1 + 9.3) * 0.03;
  return h + swell(xz) * 0.3;
}

vec3 hillPoint(vec2 xz, out vec3 n) {
  float e = 0.03;
  float h = hills(xz);
  float hx = hills(xz + vec2(e, 0.0)) - h;
  float hz = hills(xz + vec2(0.0, e)) - h;
  n = normalize(vec3(-hx, e, -hz));
  return vec3(xz.x, h, xz.y);
}
`,ee=`
float hazeAmount(vec3 world) {
  float d = length(world - cameraPosition);
  return clamp(1.0 - exp(-pow(max(d - 4.5, 0.0) * 0.32, 1.3)), 0.0, 1.0);
}
vec3 haze(vec3 col, vec3 world, vec3 bg) {
  return mix(col, bg, hazeAmount(world));
}
`,te=`
vec3 linear(vec3 c) { return pow(max(c, 0.0), vec3(2.2)); }
`,Se=`
attribute float aLayer;
varying vec2 vXZ;
varying vec3 vWorld;
varying vec3 vNormal;
varying float vLayer;
${J}
void main() {
  vec2 xz = position.xz;
  float layer = aLayer / ${(N-1).toFixed(1)};
  vec3 n;
  vec3 world = hillPoint(xz, n) + n * layer * ${K.toFixed(3)};
  vXZ = xz;
  vWorld = world;
  vNormal = n;
  vLayer = layer;
  gl_Position = projectionMatrix * viewMatrix * vec4(world, 1.0);
}`,De=`
uniform vec3 uBg;
uniform vec3 uMossDark;
uniform vec3 uMossLight;
uniform float uDotLight;
uniform float uTime;
uniform float uUndulate;
uniform vec3 uPointer;
uniform float uPointerRadius;
varying vec2 vXZ;
varying vec3 vWorld;
varying vec3 vNormal;
varying float vLayer;
${ee}
${te}
float hash(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}
float vnoise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * (3.0 - 2.0 * f);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), u.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), u.x), u.y);
}
void main() {
  // clumps: patches where the strands stand taller and lighter
  float clump = vnoise(vXZ * 7.0) * 0.6 + vnoise(vXZ * 19.0) * 0.4;
  vec2 q = vXZ * 210.0;
  vec2 cell = floor(q);
  vec2 f = fract(q) - 0.5;
  float rnd = hash(cell);
  float tall = 0.55 + 0.45 * clump * (0.6 + 0.4 * rnd);
  // each strand narrows toward its tip; the base layer is solid ground
  float radius = 0.55 * (1.0 - vLayer / tall);
  if (vLayer > 0.0 && length(f + (vec2(hash(cell + 3.1), hash(cell + 7.7)) - 0.5) * 0.3) > radius) discard;

  vec3 n = normalize(vNormal);
  // soft light from above and behind the hills, plus a little from the front
  float key = max(dot(n, normalize(vec3(-0.3, 0.85, -0.45))), 0.0);
  float fill = max(dot(n, normalize(vec3(0.4, 0.5, 0.8))), 0.0) * 0.35;
  float ao = mix(0.35, 1.0, pow(vLayer, 0.8));
  vec3 col = mix(uMossDark, uMossLight, vLayer * (0.55 + 0.45 * clump));
  col *= (0.55 + key * 0.8 + fill) * ao;
  // the lights above spill a faint cool glow onto the moss
  col += vec3(0.25, 0.35, 0.33) * uDotLight * 0.06 * vLayer;
  gl_FragColor = vec4(haze(linear(col), vWorld, linear(uBg)), 1.0);
}`,Pe=`
attribute float aSeed;
uniform float uDotSize;
uniform float uPixelRatio;
uniform float uRipple;
uniform vec3 uTrail[${f+1}];
uniform float uAmbient;
uniform float uRevealRadius;
varying float vGlow;
varying vec3 vWorld;
${J}
void main() {
  vec2 xz = position.xz;
  // the grid shows only where the pointer is, or has just been: a soft, flat-topped pool of light
  // around it, drawn out along the path behind it as one continuous ribbon that thins and fades
  float shown = 0.0;
  for (int i = 0; i < ${f}; i++) {
    vec3 a = uTrail[i];
    vec3 b = uTrail[i + 1];
    if (a.z <= 0.0 && b.z <= 0.0) continue;
    vec2 ab = b.xy - a.xy;
    float h = clamp(dot(xz - a.xy, ab) / max(dot(ab, ab), 1e-6), 0.0, 1.0);
    float gap = length(xz - a.xy - ab * h);
    if (gap > uRevealRadius * 2.0) continue;
    float s = mix(a.z, b.z, h);
    s = s * s * (3.0 - 2.0 * s);
    float r = uRevealRadius * (0.75 + 0.25 * s);
    shown = max(shown, s * exp(-pow(gap / r, 2.6)));
  }
  shown = max(shown, uAmbient);
  if (shown <= 0.001) {
    vGlow = 0.0;
    vWorld = vec3(0.0);
    gl_PointSize = 0.0;
    gl_Position = vec4(2.0, 2.0, 2.0, 1.0);
    return;
  }
  // laid over the moss: just above the tips of the strands, following every rise and dip
  vec3 n;
  vec3 world = hillPoint(xz, n) + n * ${(K*1.15).toFixed(3)};
  vec4 view = viewMatrix * vec4(world, 1.0);
  vWorld = world;
  float shimmer = 0.75 + 0.25 * sin(uTime * (1.5 + aSeed * 2.0) + aSeed * 40.0);
  float dist = length(xz - uPointer.xy);
  float ring = uRipple * uPointer.z * (0.5 + 0.5 * sin(dist * 9.0 - uTime * 5.0)) * exp(-dist * 0.9);
  vGlow = (shimmer + ring * 1.6 + swell(xz) * 0.8) * shown;
  // near the lens the lights stay small points instead of swelling into stripes
  gl_PointSize = min(uDotSize * (9.0 / -view.z), uDotSize * 2.2) * uPixelRatio * (1.0 + ring * 0.6);
  gl_Position = projectionMatrix * view;
}`,Le=`
uniform vec3 uDotColor;
uniform float uDotLight;
uniform vec3 uBg;
varying float vGlow;
varying vec3 vWorld;
${ee}
${te}
void main() {
  vec2 c = gl_PointCoord - 0.5;
  float r = length(c);
  if (r > 0.5) discard;
  float core = smoothstep(0.5, 0.1, r);
  if (vGlow <= 0.001) discard;
  vec3 col = linear(uDotColor) * (0.55 + vGlow * 0.95) * uDotLight * core;
  // the lights are added on top of the scene, so they fade out with distance rather than toward
  // the background colour, which would add a grey veil
  // far off the grid gets denser than the dots are wide and would merge into a sheen, so the
  // lights are gone before they get that far
  float far = 1.0 - smoothstep(7.0, 10.5, length(vWorld - cameraPosition));
  float keep = 1.0 - hazeAmount(vWorld);
  gl_FragColor = vec4(col * keep * keep * far, 1.0);
}`,_=new q,Ae=new q;function F(u,x){return Ae.set(u).getRGB(_,we),x.set(_.r,_.g,_.b)}function Ee({settings:u,mossColor:x,mossLight:j,dotColor:G}){const{camera:P,gl:y,invalidate:O}=V(),L=i.useRef(u);i.useEffect(()=>{L.current=u,O()});const p=i.useMemo(()=>({uTime:{value:0},uUndulate:{value:1},uPointer:{value:new m(0,0,0)},uPointerRadius:{value:1.2},uBg:{value:new m},uMossDark:{value:new m},uMossLight:{value:new m},uDotColor:{value:new m},uDotLight:{value:1},uDotSize:{value:2.4},uPixelRatio:{value:1},uRipple:{value:1},uTrail:{value:new Float32Array((f+1)*3)},uAmbient:{value:0},uRevealRadius:{value:.6}}),[]),B=i.useRef(p),z=i.useMemo(()=>new X({vertexShader:Se,fragmentShader:De,uniforms:p}),[p]),M=i.useMemo(()=>new X({vertexShader:Pe,fragmentShader:Le,uniforms:p,transparent:!0,depthWrite:!1,depthTest:!1,blending:fe}),[p]),R=i.useMemo(()=>{const s=new he(I,W,180,160);s.rotateX(-Math.PI/2),s.translate(0,0,H);const d=new Float32Array(N);for(let t=0;t<N;t++)d[t]=t;return s.setAttribute("aLayer",new me(d,1)),s},[]),b=i.useMemo(()=>{const s=Math.round(I/k),d=Math.round(W/k),t=new Float32Array(s*d*3),o=new Float32Array(s*d);let e=0;for(let n=0;n<d;n++)for(let r=0;r<s;r++)t[e*3]=-I/2+r*k,t[e*3+2]=H-W/2+n*k,o[e]=(r*92821+n*68917)%1e3/1e3,e++;const a=new xe;return a.setAttribute("position",new Z(t,3)),a.setAttribute("aSeed",new Z(o,1)),a},[]);i.useEffect(()=>()=>{R.dispose(),b.dispose(),z.dispose(),M.dispose()},[R,b,z,M]);const S=i.useRef({clock:0,target:new w,follow:new w,at:new w,pull:0,presence:0,inside:!1,trail:new Float32Array(f*3),path:new Float32Array((f+1)*3),trailNext:0,sinceDrop:0,lastDrop:new w(1e9,1e9),idle:1e3,auto:1,autoClock:0,goal:new w,wander:new w}),D=i.useMemo(()=>new pe,[]),A=i.useMemo(()=>new ge(new m(0,1,0),-.1),[]);return i.useEffect(()=>{const s=document.documentElement,d=o=>{const e=y.domElement.getBoundingClientRect(),a=(o.clientX-e.left)/e.width*2-1,n=-((o.clientY-e.top)/e.height)*2+1,r=S.current;if(r.inside=a>=-1&&a<=1&&n>=-1&&n<=1,!r.inside)return;D.setFromCamera(new w(a,n),P);const l=D.ray.intersectPlane(A,new m);l?(r.target.set(l.x,l.z),r.idle=0):r.inside=!1},t=()=>{S.current.inside=!1};return window.addEventListener("pointermove",d,{passive:!0}),s.addEventListener("pointerleave",t),()=>{window.removeEventListener("pointermove",d),s.removeEventListener("pointerleave",t)}},[P,y,D,A]),de((s,d)=>{const t=B.current,o=L.current,e=S.current,a=Math.min(d,.1);if(o.reducedMotion)e.pull=0,e.presence=0;else{e.clock+=a*o.speed,e.idle+=a;const l=o.interactive&&e.inside,h=l&&e.idle<o.idleDelay,v=o.autoplay&&!h?1:0,E=a/(v?1.5:.6);e.auto=v?Math.min(e.auto+E,1):Math.max(e.auto-E,0);const g=e.auto*e.auto*(3-2*e.auto);e.autoClock+=a*o.speed;const T=e.autoClock;e.wander.set(Math.sin(T*.21)*3+Math.sin(T*.53+1.3)*1.1,1.6+Math.sin(T*.31+.7)*1.2+Math.sin(T*.67)*.4),e.goal.copy(e.target).lerp(e.wander,g),e.follow.lerp(e.goal,1-Math.exp(-a*12)),e.at.lerp(e.follow,1-Math.exp(-a*10));const oe=(l?o.cursorStrength:0)*(1-g)+o.cursorStrength*.6*g;e.pull+=(oe-e.pull)*(1-Math.exp(-a*3));const ae=Math.min((l?1-g:0)+g,1);e.presence+=(ae-e.presence)*(1-Math.exp(-a*6));const U=Math.max(o.trail,.05),ne=a/U;for(let C=0;C<f;C++)e.trail[C*3+2]=Math.max(e.trail[C*3+2]-ne,0);e.sinceDrop+=a,e.presence>.02&&e.sinceDrop>=Math.max(U/(f-1),.02)&&e.at.distanceTo(e.lastDrop)>.02&&(e.trail.set([e.at.x,e.at.y,e.presence],e.trailNext*3),e.trailNext=(e.trailNext+1)%f,e.sinceDrop=0,e.lastDrop.copy(e.at))}t.uTime.value=e.clock,t.uUndulate.value=o.undulate,t.uPointer.value.set(e.at.x,e.at.y,e.pull),t.uPointerRadius.value=o.cursorRadius,F($,t.uBg.value),F(x,t.uMossDark.value),F(j,t.uMossLight.value),F(G,t.uDotColor.value),t.uDotLight.value=o.dotLight,t.uDotSize.value=o.dotSize,t.uRevealRadius.value=o.revealRadius;const n=e.path;n[0]=e.at.x,n[1]=e.at.y,n[2]=e.presence;let r=e.presence>0;for(let l=1;l<=f;l++){const h=(e.trailNext-l+f)%f*3,v=l*3;r=r&&e.trail[h+2]>0,n[v]=r?e.trail[h]:n[v-3],n[v+1]=r?e.trail[h+1]:n[v-2],n[v+2]=r?e.trail[h+2]:0}t.uTrail.value=n,t.uAmbient.value=o.reducedMotion?1:o.ambient,t.uPixelRatio.value=y.getPixelRatio()}),c.jsxs(c.Fragment,{children:[c.jsx("instancedMesh",{args:[R,z,N],frustumCulled:!1}),c.jsx("points",{geometry:b,material:M,frustumCulled:!1})]})}function Te(){const{camera:u}=V();return i.useEffect(()=>{u.position.copy(Y),u.lookAt(be)},[u]),null}function Ge({mossColor:u="#22331a",mossHighlight:x="#628c58",dotColor:j="#c3e4e0",speed:G=1,undulate:P=1,autoplay:y=!0,idleDelay:O=1.5,ambient:L=0,revealRadius:p=.6,trail:B=1.2,dotSize:z=1.5,dotGlow:M=1,interactive:R=!0,cursorStrength:b=1,cursorRadius:S=1.2,depthOfField:D=1,grain:A=.09,children:s,className:d=""}){const t=i.useRef(null),o=Re(),[e,a]=i.useState(!0);i.useEffect(()=>{const r=t.current;if(!r)return;let l=!0;const h=()=>a(l&&!document.hidden),v=new IntersectionObserver(E=>{l=E.some(g=>g.isIntersecting),h()},{rootMargin:"128px"});return v.observe(r),document.addEventListener("visibilitychange",h),()=>{v.disconnect(),document.removeEventListener("visibilitychange",h)}},[]);const n={autoplay:y,idleDelay:O,ambient:L,revealRadius:p,trail:B,speed:G,undulate:P,dotSize:z,dotLight:M,interactive:R,cursorStrength:b,cursorRadius:S,reducedMotion:o};return c.jsxs("div",{ref:t,className:`relative h-full w-full overflow-hidden ${d}`.trim(),style:{backgroundColor:$},children:[c.jsxs(re,{"aria-hidden":"true",style:{position:"absolute",inset:0},dpr:[1,1.25],frameloop:o?"demand":e?"always":"never",gl:{antialias:!1,powerPreference:"high-performance"},camera:{fov:38,near:.1,far:40,position:Y.toArray()},children:[c.jsx("color",{attach:"background",args:[$]}),c.jsx(Te,{}),c.jsx(Ee,{settings:n,mossColor:u,mossLight:x,dotColor:j}),c.jsxs(ie,{multisampling:0,children:[c.jsx(se,{worldFocusDistance:6,worldFocusRange:5,bokehScale:2.2*D}),c.jsx(le,{intensity:.6,luminanceThreshold:.7,luminanceSmoothing:.25,mipmapBlur:!0,radius:.5}),c.jsx(ce,{opacity:A,blendFunction:ve.SOFT_LIGHT}),c.jsx(ue,{offset:.35,darkness:.35})]})]}),s?c.jsx("div",{className:"relative z-10 h-full w-full",children:s}):null]})}export{Ge as default};
