import{r as w,j as yt}from"./react-CUuyZoC8.js";import{c as qt,l as Dt,r as Ft,e as Bt,I as Ct,g as Wt,h as $t,F as wt,j as Ht,i as Nt,s as Vt,u as Re,a as Gt,b as bt,t as We,f as jt}from"./index-CLZLipJE.js";import"./helpers-CUz_VXi_.js";function ke(i,n,b={}){if("geometry"in b)throw qt("effect","effect() never accepts vertex buffers; use draw(gpu, { shader, geometry: geometry(gpu, descriptor) }).");const u=Dt(i,"effect"),c=Ft(u);return new Ut(u.device,Bt(n),b,c.binds,void 0,c.pipelines,c.shaderModules,c.pipelineLayouts,d=>u.reportError(d),d=>{u.trackDelivery(d)})}const St=new WeakMap;class Ut{get gpu(){return X(this).gpu}constructor(n,b,u={},c,d,oe,ie,ce,J,le){const Z=Xt(b),fe=new Ct(n,Z,{shader:Z,set:u.set,label:u.label??"effect",blend:u.blend,writeMask:u.writeMask},c,d,oe,ie,ce,J,le);St.set(this,fe)}set(n){return X(this).set(n),this}draw(n={}){X(this).draw(Wt(n)?{target:n}:n)}compile(n){return X(this).compile(n).then(()=>this)}compileSync(n){return X(this).compileSync(n),this}encode(n,b,u={},c){$t(X(this),n,b,u,c)}get[wt](){return X(this)[wt]}}function X(i){const n=St.get(i);if(!n)throw new TypeError("Invalid Effect instance");return n}function Xt(i){return Yt(i)?i:`
struct VgpuFullscreenVertexOut {
  @builtin(position) position: vec4f,
  @location(0) uv: vec2f,
};
@vertex fn vgpu_fullscreen_vs(@builtin(vertex_index) vi: u32) -> VgpuFullscreenVertexOut {
  var pos = array<vec2f, 3>(vec2f(-1.0, -1.0), vec2f(3.0, -1.0), vec2f(-1.0, 3.0));
  var uv = array<vec2f, 3>(vec2f(0.0, 1.0), vec2f(2.0, 1.0), vec2f(0.0, -1.0));
  var out: VgpuFullscreenVertexOut;
  out.position = vec4f(pos[vi], 0.0, 1.0);
  out.uv = uv[vi];
  return out;
}
${i}`}function Yt(i){return Ht(i,"effect.wgsl").entryPoints.some(n=>n.stage==="vertex")}const Jt={mixed:0,squares:1,circles:2,triangles:3},Zt=2,Kt=1024,Qt=32,er=.1,$e=1/60,tr=.42,rr=.94,nr=.972,sr=.01,Mt=.2,Ne=.3,Pt=.16,ae=1+Ne+Pt+Mt,ar=`
fn mod289v3(x: vec3f) -> vec3f { return x - floor(x * (1.0 / 289.0)) * 289.0; }
fn mod289v4(x: vec4f) -> vec4f { return x - floor(x * (1.0 / 289.0)) * 289.0; }
fn permute(x: vec4f) -> vec4f { return mod289v4(((x * 34.0) + 10.0) * x); }
fn taylorInvSqrt(r: vec4f) -> vec4f { return 1.79284291400159 - 0.85373472095314 * r; }
fn fadeCurve(t: vec3f) -> vec3f { return t * t * t * (t * (t * 6.0 - 15.0) + 10.0); }

fn cnoise(P: vec3f) -> f32 {
  var Pi0 = floor(P);
  var Pi1 = Pi0 + vec3f(1.0);
  Pi0 = mod289v3(Pi0);
  Pi1 = mod289v3(Pi1);
  let Pf0 = fract(P);
  let Pf1 = Pf0 - vec3f(1.0);
  let ix = vec4f(Pi0.x, Pi1.x, Pi0.x, Pi1.x);
  let iy = vec4f(Pi0.yy, Pi1.yy);
  let iz0 = Pi0.zzzz;
  let iz1 = Pi1.zzzz;

  let ixy = permute(permute(ix) + iy);
  let ixy0 = permute(ixy + iz0);
  let ixy1 = permute(ixy + iz1);

  var gx0 = ixy0 * (1.0 / 7.0);
  var gy0 = fract(floor(gx0) * (1.0 / 7.0)) - 0.5;
  gx0 = fract(gx0);
  let gz0 = vec4f(0.5) - abs(gx0) - abs(gy0);
  let sz0 = step(gz0, vec4f(0.0));
  gx0 -= sz0 * (step(vec4f(0.0), gx0) - 0.5);
  gy0 -= sz0 * (step(vec4f(0.0), gy0) - 0.5);

  var gx1 = ixy1 * (1.0 / 7.0);
  var gy1 = fract(floor(gx1) * (1.0 / 7.0)) - 0.5;
  gx1 = fract(gx1);
  let gz1 = vec4f(0.5) - abs(gx1) - abs(gy1);
  let sz1 = step(gz1, vec4f(0.0));
  gx1 -= sz1 * (step(vec4f(0.0), gx1) - 0.5);
  gy1 -= sz1 * (step(vec4f(0.0), gy1) - 0.5);

  var g000 = vec3f(gx0.x, gy0.x, gz0.x);
  var g100 = vec3f(gx0.y, gy0.y, gz0.y);
  var g010 = vec3f(gx0.z, gy0.z, gz0.z);
  var g110 = vec3f(gx0.w, gy0.w, gz0.w);
  var g001 = vec3f(gx1.x, gy1.x, gz1.x);
  var g101 = vec3f(gx1.y, gy1.y, gz1.y);
  var g011 = vec3f(gx1.z, gy1.z, gz1.z);
  var g111 = vec3f(gx1.w, gy1.w, gz1.w);

  let norm0 = taylorInvSqrt(vec4f(dot(g000, g000), dot(g010, g010), dot(g100, g100), dot(g110, g110)));
  g000 *= norm0.x;
  g010 *= norm0.y;
  g100 *= norm0.z;
  g110 *= norm0.w;
  let norm1 = taylorInvSqrt(vec4f(dot(g001, g001), dot(g011, g011), dot(g101, g101), dot(g111, g111)));
  g001 *= norm1.x;
  g011 *= norm1.y;
  g101 *= norm1.z;
  g111 *= norm1.w;

  let n000 = dot(g000, Pf0);
  let n100 = dot(g100, vec3f(Pf1.x, Pf0.yz));
  let n010 = dot(g010, vec3f(Pf0.x, Pf1.y, Pf0.z));
  let n110 = dot(g110, vec3f(Pf1.xy, Pf0.z));
  let n001 = dot(g001, vec3f(Pf0.xy, Pf1.z));
  let n101 = dot(g101, vec3f(Pf1.x, Pf0.y, Pf1.z));
  let n011 = dot(g011, vec3f(Pf0.x, Pf1.yz));
  let n111 = dot(g111, Pf1);

  let f = fadeCurve(Pf0);
  let nz = mix(vec4f(n000, n100, n010, n110), vec4f(n001, n101, n011, n111), f.z);
  let ny = mix(nz.xy, nz.zw, f.y);
  return 2.2 * mix(ny.x, ny.y, f.x);
}

fn fbm(p: vec3f) -> f32 {
  var total = 0.0;
  var amplitude = 1.0;
  var weight = 0.0;
  var frequency = 1.0;
  for (var i = 0; i < 2; i++) {
    total += amplitude * cnoise(p * frequency);
    weight += amplitude;
    amplitude *= 0.5;
    frequency *= 2.0;
  }
  return total / weight;
}
`,or=`
struct Params {
  resolution: vec4f,
  placement: vec4f,
  grid: vec4f,
  field: vec4f,
  motion: vec4f,
  color: vec4f,
  hover: vec4f,
  background: vec4f,
}
@group(0) @binding(0) var<uniform> params: Params;
@group(0) @binding(1) var maskTexture: texture_2d<f32>;
@group(0) @binding(2) var maskSampler: sampler;
@group(0) @binding(3) var<storage, read> charges: array<f32>;

const SEED = vec2f(12.9898, 78.233);
const GLOW_THRESHOLD = 0.6;
${ar}

fn sdIsoscelesTriangle(point: vec2f, q: vec2f) -> f32 {
  let p = vec2f(abs(point.x), point.y);
  let a = p - q * clamp(dot(p, q) / dot(q, q), 0.0, 1.0);
  let b = p - q * vec2f(clamp(p.x / q.x, 0.0, 1.0), 1.0);
  let s = -sign(q.y);
  let d = min(vec2f(dot(a, a), s * (p.x * q.y - p.y * q.x)), vec2f(dot(b, b), s * (p.y - q.y)));
  return -sqrt(d.x) * sign(d.y);
}

fn shapeDistance(p: vec2f, shape: i32, c: f32) -> f32 {
  if (shape == 0) { return max(abs(p.x), abs(p.y)) - c; }
  if (shape == 1) { return length(p) - c; }
  return sdIsoscelesTriangle(vec2f(p.x, p.y + c), vec2f(c, 2.0 * c));
}

fn hash21(p: vec2f) -> f32 {
  return fract(sin(dot(p, vec2f(127.1, 311.7))) * 43758.5453);
}

@fragment fn fs_main(@location(0) uv: vec2f) -> @location(0) vec4f {
  let resolution = params.resolution.xy;
  let cellPx = params.grid.x;
  let dotSize = params.grid.y;
  let mode = i32(params.grid.z + 0.5);
  let cols = i32(params.grid.w + 0.5);
  let background = params.background.rgb;
  let toSurface = params.hover.w < 0.5;

  let pixel = uv * resolution;
  let origin = params.placement.xy;
  let rows = i32(params.placement.z + 0.5);
  let cell = floor((pixel - origin) / cellPx);
  if (cell.y < 0.0 || i32(cell.y) >= rows || cell.x < 0.0 || i32(cell.x) >= cols) {
    return vec4f(background, select(0.0, 1.0, toSurface));
  }
  let center = origin + (cell + 0.5) * cellPx;
  let local = (pixel - center) / (cellPx * 0.5);
  let cellUv = center / resolution;

  if (params.motion.z > 0.5 && textureSampleLevel(maskTexture, maskSampler, cellUv, 0.0).r > 0.5) {
    return vec4f(background, select(0.0, 1.0, toSurface));
  }

  var level = 1.0;
  let fade = params.motion.w;
  if (fade > 0.0) {
    let q = abs(uv * 2.0 - 1.0);
    let radius = pow(pow(q.x, 2.5) + pow(q.y, 2.5), 1.0 / 2.5) / pow(2.0, 1.0 / 2.5);
    level = 1.0 - smoothstep(max(0.0, 1.0 - fade * 2.2), 1.0, radius);
  }
  let noise = fbm(vec3f((center + params.motion.xy) / params.field.x + SEED, params.field.w));
  let tone = clamp((noise * 0.5 + 0.5 - params.field.y) * params.field.z + 0.5, 0.0, 1.0);
  let band = i32(min(tone, 0.999999) * 3.0);

  var charge = 0.0;
  let index = i32(cell.y) * cols + i32(cell.x);
  if (index >= 0 && index < i32(arrayLength(&charges))) { charge = charges[index]; }
  let stepped = (band + i32(clamp(charge, 0.0, 0.999) * 3.0)) % 3;

  var shape = 2 - stepped;
  var size = dotSize;
  if (mode != 0) {
    shape = mode - 1;
    size = dotSize * mix(0.45, 1.0, f32(stepped) / 2.0);
  }
  let introProgress = params.placement.w;
  var front = 0.0;
  if (introProgress < ${ae.toFixed(2)}) {
    let radial = length((center - resolution * 0.5) / (resolution * 0.5)) * 0.70710678;
    let warp = cnoise(vec3f(cellUv * vec2f(3.2, 2.4) + SEED, 4.7)) * ${Ne.toFixed(2)};
    let jitter = hash21(cell) * ${Pt.toFixed(2)};
    let spread = radial + warp + jitter + ${Ne.toFixed(2)};
    let band = ${Mt.toFixed(2)} * (0.6 + 0.8 * hash21(cell + vec2f(17.0, 9.0)));
    let t = clamp((introProgress - spread) / band, 0.0, 1.0);
    if (t <= 0.0) {
      return vec4f(background, select(0.0, 1.0, toSurface));
    }
    let back = t - 1.0;
    size = max(size * (1.0 + 2.70158 * back * back * back + 1.70158 * back * back), 0.02);
    front = 1.0 - smoothstep(0.0, 1.0, abs(introProgress - spread) / band);
  }
  let aa = 2.0 / cellPx;
  let coverage = smoothstep(aa, -aa, shapeDistance(local, shape, size));

  let tint = mix(params.color.rgb, params.hover.rgb, max(smoothstep(0.15, 0.85, charge), front * 0.35));

  let rgb = mix(background, tint, coverage * level);
  if (toSurface) { return vec4f(rgb, 1.0); }
  let luminance = dot(tint * level, vec3f(0.2126, 0.7152, 0.0722));
  let glow = max(0.0, (luminance - GLOW_THRESHOLD) / (1.0 - GLOW_THRESHOLD)) * coverage;
  return vec4f(rgb, glow);
}
`,zt=`
struct Blur { direction: vec4f }
@group(0) @binding(0) var<uniform> blur: Blur;
@group(0) @binding(1) var sourceTexture: texture_2d<f32>;
@group(0) @binding(2) var sourceSampler: sampler;

@fragment fn fs_main(@location(0) uv: vec2f) -> @location(0) vec4f {
  let sigma = blur.direction.z;
  let radius = i32(ceil(3.0 * sigma));
  var sum = vec3f(0.0);
  var weight = 0.0;
  for (var i = -radius; i <= radius; i++) {
    let offset = f32(i);
    let w = exp(-(offset * offset) / (2.0 * sigma * sigma));
    let sample = textureSampleLevel(sourceTexture, sourceSampler, uv + offset * blur.direction.xy, 0.0);
    sum += select(sample.rgb, sample.rgb * sample.a, blur.direction.w > 0.5) * w;
    weight += w;
  }
  return vec4f(sum / weight, 1.0);
}
`,ir=`
struct Composite { strength: vec4f }
@group(0) @binding(0) var<uniform> composite: Composite;
@group(0) @binding(1) var sceneTexture: texture_2d<f32>;
@group(0) @binding(2) var glowTexture: texture_2d<f32>;
@group(0) @binding(3) var linearSampler: sampler;

@fragment fn fs_main(@location(0) uv: vec2f) -> @location(0) vec4f {
  let scene = textureSampleLevel(sceneTexture, linearSampler, uv, 0.0).rgb;
  let glow = textureSampleLevel(glowTexture, linearSampler, uv, 0.0).rgb;
  return vec4f(scene + glow * composite.strength.x, 1.0);
}
`,He=(i,n)=>{const b=typeof i=="string"?i.trim():"";let c=(/^#?([\da-f]{3}|[\da-f]{6})$/i.exec(b)||/^#?([\da-f]{6})$/i.exec(n))[1];return c.length===3&&(c=c.replace(/./g,d=>d+d)),[0,2,4].map(d=>parseInt(c.slice(d,d+2),16)/255)};function ur({text:i="",fontFamily:n='Geist, "Geist Sans", system-ui, sans-serif',fontWeight:b=500,textSize:u=.6,shapes:c="mixed",cellSize:d=10,dotSize:oe=.75,color:ie="#929292",hoverColor:ce="#ffffff",backgroundColor:J="#000000",speed:le=1,scale:Z=1,contrast:fe=1,brightness:Ve=.4,flow:Ge=0,direction:je=0,fade:Ue=.25,interactive:Xe=!0,splashRadius:Ye=40,splashStrength:Je=.4,glow:Ze=.35,intro:Ke=!0,introDuration:Qe=1.6,introKey:_e=0,paused:et=!1,onError:tt,className:Et=""}){const rt=w.useRef(null),nt=w.useRef(null),[Tt,st]=w.useState(!1),h=w.useRef(null),ue=w.useRef(()=>{}),ge=w.useRef(()=>{}),at=w.useRef(tt);h.current={text:String(i??""),fontFamily:n,fontWeight:b,textSize:u,shapes:c,cellSize:Math.max(2,d),dotSize:oe,color:ie,hoverColor:ce,backgroundColor:J,speed:le,scale:Math.max(.05,Z),contrast:fe,brightness:Ve,flow:Ge,direction:je,fade:Ue,interactive:Xe,splashRadius:Ye,splashStrength:Je,glow:Ze,intro:Ke,introDuration:Math.max(.1,Qe),introKey:_e,paused:et},at.current=tt;const Rt=[c,d,oe,ie,ce,J,le,Z,fe,Ve,Ge,je,Ue,Xe,Ye,Je,Ze,Ke,Qe,et].join("|"),kt=[i,n,b,u].join("|"),Ae=w.useRef(()=>{});return w.useEffect(()=>{ue.current()},[Rt]),w.useEffect(()=>{ge.current()},[kt]),w.useEffect(()=>{_e&&Ae.current()},[_e]),w.useEffect(()=>{const me=rt.current,de=nt.current;if(!me||!de)return;let z=!1,k=!1,pe,ve,Y,_=0,xe=0,ot=0,K=[0,0],q=1,he=!0,it=!1,p=1,S=1,A=10,W=[0,0],T=new Float32Array(1),y=new Float32Array(1),$=new Float32Array(1),ye=0,ct=0,Q=ae,we=!1,H=!1,N=null,Ie,be,ze,D=()=>{};const I={x:0,y:0,at:0,inside:!1},ee=window.matchMedia("(prefers-reduced-motion: reduce)"),Se=document.createElement("canvas"),R=Se.getContext("2d"),Me=()=>D(),Le=()=>{N=null},_t=(t,g,M)=>{const l=h.current,v=Math.max(.5,l.splashRadius*q/A*.5),P=Math.ceil(v*2.5),V=(t*q-W[0])/A-.5,F=(g*q-W[1])/A-.5,te=Math.max(0,Math.floor(F-P)),B=Math.min(S-1,Math.ceil(F+P)),G=Math.max(0,Math.floor(V-P)),re=Math.min(p-1,Math.ceil(V+P));for(let L=te;L<=B;L++){const j=L-F;for(let U=G;U<=re;U++){const ne=U-V,Pe=M*Math.exp(-(ne*ne+j*j)/(2*v*v)),se=L*p+U;y[se]=Math.min(1.2,y[se]+Pe)}}H=!0},lt=t=>{if(!h.current.interactive)return;N||(N=me.getBoundingClientRect());const g=performance.now(),M=t.clientX-N.left,l=t.clientY-N.top,v=M>=0&&l>=0&&M<=N.width&&l<=N.height;if(v){const P=I.inside?Math.max(8,g-I.at):16,F=(I.inside?Math.hypot(M-I.x,l-I.y):0)/P*1e3;_t(M,l,Math.min(1,.22+F*6e-4)*h.current.splashStrength),D()}I.x=M,I.y=l,I.at=g,I.inside=v},Oe=t=>{if(z||k)return;k=!0,_&&cancelAnimationFrame(_),_=0,be?.disconnect(),ze?.disconnect(),Ie?.(),ue.current=()=>{},ge.current=()=>{};const g=pe;pe=void 0,g?.dispose(),st(!1),at.current?.(t instanceof Error?t:new Error(String(t)))},ft=()=>(q=Math.min(window.devicePixelRatio||1,Zt),[Math.max(1,Math.round(de.clientWidth*q)),Math.max(1,Math.round(de.clientHeight*q))]);return(async()=>{try{const t=await Nt({powerPreference:"low-power"});if(pe=t,z)return t.dispose();Ie=t.onError(Oe);const g=ft(),M=navigator.gpu.getPreferredCanvasFormat(),l=Vt(t,de,{dpr:q,size:g,autoResize:!1,format:M}),v=Re(t,{resolution:[g[0],g[1],1/g[0],1/g[1]],placement:[0,0,1,0],grid:[10,.75,0,1],field:[320,.5,2.8,0],motion:[0,0,0,.25],color:[.573,.573,.573,1],hover:[1,1,1,0],background:[0,0,0,1]}),P=Gt(t,{minFilter:"linear",magFilter:"linear",addressModeU:"clamp-to-edge",addressModeV:"clamp-to-edge"}),V=(e,r)=>t.device.createTexture({size:[e,r],format:"rgba8unorm",usage:["texture_binding","copy_dst","render_attachment"],label:"shape-waves-mask"}),F=V(1,1);ve=F;const te=bt(t,4,"read");te.write(T),Y=te;const B=ke(t,or,{label:"shape-waves-scene",set:{params:v,maskTexture:F,maskSampler:P,charges:te}}),G=We(t,{size:g,format:"rgba8unorm",label:"shape-waves-scene"}),re=e=>[Math.max(1,Math.ceil(e[0]/2)),Math.max(1,Math.ceil(e[1]/2))],L=We(t,{size:re(g),format:"rgba8unorm",label:"shape-waves-glow-a"}),j=We(t,{size:re(g),format:"rgba8unorm",label:"shape-waves-glow-b"}),U=Re(t,{direction:[0,0,4,1]}),ne=Re(t,{direction:[0,0,4,0]}),Pe=ke(t,zt,{label:"shape-waves-glow-x",set:{blur:U,sourceTexture:G,sourceSampler:P}}),se=ke(t,zt,{label:"shape-waves-glow-y",set:{blur:ne,sourceTexture:L,sourceSampler:P}}),ut=Re(t,{strength:[2,0,0,0]}),gt=ke(t,ir,{label:"shape-waves-composite",set:{composite:ut,sceneTexture:G,glowTexture:j,linearSampler:P}});if(await Promise.all([B.compile({colors:[M]}),B.compile(G),Pe.compile(L),se.compile(j),gt.compile({colors:[M]})]),z)return;const mt=()=>h.current.glow>0;let dt=!1;const At=()=>{const e=h.current,[r,o]=l.size,f=Math.max(1,Math.round(r/(e.cellSize*q)));A=r/f;const s=Math.max(1,Math.floor(o/A));if(W=[0,(o-s*A)/2],f===p&&s===S&&T.length===p*S)return;p=f,S=s,T=new Float32Array(p*S),y=new Float32Array(p*S),$=new Float32Array(p*S),H=!1;const E=bt(t,T.byteLength,"read");E.write(T),B.set({charges:E}),Y?.destroy(),Y=E},It=()=>{const e=p-1,r=S-1;let o=0;for(let s=0;s<S;s++){const E=(s===0?s:s-1)*p,a=(s===r?s:s+1)*p,x=s*p;for(let m=0;m<p;m++){const O=x+m,Ee=x+(m===0?m:m-1),Te=x+(m===e?m:m+1),C=y[O],Fe=y[Ee]+y[Te]+y[E+m]+y[a+m]-4*C,Be=(C-$[O])*rr,ht=(C+Be+tr*Fe)*nr;$[O]=ht;const Ce=Math.min(1,Math.max(0,ht));T[O]=Ce,Ce>o&&(o=Ce)}}const f=y;return y=$,$=f,o},Lt=e=>{if(!H)return!1;ye=Math.min(ye+e,$e*4);let r=1;for(;ye>=$e;)ye-=$e,r=It();return r<sr&&(y.fill(0),$.fill(0),T.fill(0),H=!1),Y?.write(T),H},Ot=()=>{const e=h.current;return he&&!document.hidden&&!e.paused&&e.speed>0&&!ee.matches},pt=e=>{if(_=0,z||k)return;const r=h.current,o=xe?Math.min(.1,(e-xe)/1e3):0;xe=e;const f=Ot();if(f){ot+=o*er*r.speed;const a=r.direction*Math.PI/180,x=r.flow*A*o;K=[K[0]+Math.cos(a)*x,K[1]+Math.sin(a)*x]}const s=he&&!document.hidden&&Lt(o);we&&(we=!1,ct=e,Q=0);const E=Q<ae;E&&(Q=Math.min(ae,(e-ct)/1e3/r.introDuration*ae)),v.set({placement:[W[0],W[1],S,Q]}),v.set({field:[Qt*A*r.scale,.5-(r.brightness-.5)*.4,2.8*r.contrast,ot]}),v.set({motion:[K[0],K[1],r.text.trim()?1:0,r.fade]});try{jt(t,a=>{if(!mt()){a.pass(l,B);return}a.pass(G,B),a.pass(L,Pe),a.pass(j,se),a.pass(l,gt)})}catch(a){Oe(a);return}it||(it=!0,st(!0)),f||s||E?_=requestAnimationFrame(pt):xe=0};D=()=>{z||k||_||(_=requestAnimationFrame(pt))};const qe=()=>{const e=h.current,r=e.text.trim(),[o,f]=l.size,s=r.length>0,E=s?Math.min(1,Kt/Math.max(o,f)):0,a=s?Math.max(1,Math.round(o*E)):1,x=s?Math.max(1,Math.round(f*E)):1;if(Se.width=a,Se.height=x,R.fillStyle="#000",R.fillRect(0,0,a,x),s){let O=Math.max(1,e.textSize*x);R.font=`${e.fontWeight} ${O}px ${e.fontFamily}`;const Ee=R.measureText(r).width,Te=a*.9;Ee>Te&&(O=Math.max(1,O*Te/Ee),R.font=`${e.fontWeight} ${O}px ${e.fontFamily}`),R.textAlign="center",R.textBaseline="alphabetic";const C=R.measureText(r),Fe=(a+C.actualBoundingBoxLeft-C.actualBoundingBoxRight)/2,Be=(x+C.actualBoundingBoxAscent-C.actualBoundingBoxDescent)/2;R.fillStyle="#fff",R.fillText(r,Fe,Be)}const m=V(a,x);t.gpu.queue.copyExternalImageToTexture({source:Se},{texture:m.gpu},[a,x]),B.set({maskTexture:m}),ve?.destroy(),ve=m},De=()=>{if(z||k)return;const e=h.current;At(),v.set({placement:[W[0],W[1],S,Q],grid:[A,Math.min(1,Math.max(.1,e.dotSize)),Jt[e.shapes]??0,p],color:[...He(e.color,"#929292"),1],hover:[...He(e.hoverColor,"#ffffff"),mt()?1:0],background:[...He(e.backgroundColor,"#000000"),1]}),ut.set({strength:[2*e.glow,0,0,0]}),e.intro!==dt&&(dt=e.intro,e.intro&&!ee.matches&&(we=!0)),!e.interactive&&H&&(y.fill(0),$.fill(0),T.fill(0),H=!1,Y?.write(T)),D()},vt=()=>{if(z||k)return;qe(),De();const e=h.current;!e.text.trim()||!document.fonts?.load||document.fonts.load(`${e.fontWeight} 32px ${e.fontFamily}`).then(()=>{z||k||(qe(),D())}).catch(()=>{})},xt=()=>{if(z||k)return;Le();const e=ft();(e[0]!==l.size[0]||e[1]!==l.size[1])&&l.resize(e);const[r,o]=l.size;G.resize([r,o]);const f=re([r,o]);L.resize(f),j.resize(f),U.set({direction:[1/f[0],0,4,1]}),ne.set({direction:[0,1/f[1],4,0]}),v.set({resolution:[r,o,1/r,1/o]}),qe(),De()};ue.current=De,ge.current=vt,Ae.current=()=>{z||k||!h.current.intro||ee.matches||(we=!0,D())},be=new ResizeObserver(xt),be.observe(me),ze=new IntersectionObserver(e=>{he=e.some(r=>r.isIntersecting),he&&D()},{threshold:0}),ze.observe(me),document.addEventListener("visibilitychange",Me),ee.addEventListener("change",Me),window.addEventListener("pointermove",lt,{passive:!0}),window.addEventListener("scroll",Le,{capture:!0,passive:!0}),xt(),vt()}catch(t){Oe(t)}})(),()=>{z=!0,D=()=>{},ue.current=()=>{},ge.current=()=>{},Ae.current=()=>{},document.removeEventListener("visibilitychange",Me),ee.removeEventListener("change",Me),window.removeEventListener("pointermove",lt),window.removeEventListener("scroll",Le,{capture:!0}),be?.disconnect(),ze?.disconnect(),Ie?.(),_&&cancelAnimationFrame(_),ve?.destroy(),Y?.destroy(),pe?.dispose()}},[]),yt.jsx("div",{ref:rt,className:`shape-waves ${Et}`,"data-ready":Tt,style:{backgroundColor:J},"aria-hidden":"true",children:yt.jsx("canvas",{ref:nt,className:"shape-waves__canvas"})})}export{ur as default};
