/* empty css                 */import{r as f,j as p,R as Z}from"./react-CUuyZoC8.js";import{C as Se,k as Re,g as be,V as Fe,b as N,a as ue}from"./r3f-DIY3qSmT.js";import{d as k}from"./gsap-dUFMZmcB.js";import{b as Me}from"./postprocessing-CDGqX-ie.js";import{ae as j,a7 as J,E,a1 as Ce,ac as Ae,f as ee,br as de,e as L,aO as ze,O as Te,S as Ee,aP as Pe,aF as te,g as oe,Z as $,a0 as se,M as ae,a5 as ke,b5 as W,i as ne,aS as fe}from"./three-BzcCX9L2.js";import{S as me}from"./sparkles-CwQP0hhI.js";import"./helpers-CUz_VXi_.js";import"./createLucideIcon-CH-Wu1m4.js";const De=`
uniform float uBlurStrength;
uniform float uBlurStart;
uniform vec2 uResolution;

void mainImage(const in vec4 inputColor, const in vec2 uv, out vec4 outputColor) {
 vec2 center = uv - 0.5;
 float dist = length(center);

 float blurAmount = smoothstep(uBlurStart, 0.75, dist) * uBlurStrength;

 if (blurAmount < 0.001) {
 outputColor = inputColor;
 return;
 }

 float aspect = uResolution.x / uResolution.y;
 vec2 texelSize = vec2(1.0 / uResolution.x, 1.0 / uResolution.y);

 const int TAPS = 12;
 vec2 offsets[12];
 offsets[0] = vec2(-0.326, -0.406);
 offsets[1] = vec2(-0.840, -0.074);
 offsets[2] = vec2(-0.696, 0.457);
 offsets[3] = vec2(-0.203, 0.621);
 offsets[4] = vec2( 0.962, -0.195);
 offsets[5] = vec2( 0.473, -0.480);
 offsets[6] = vec2( 0.519, 0.767);
 offsets[7] = vec2( 0.185, -0.893);
 offsets[8] = vec2( 0.507, 0.064);
 offsets[9] = vec2( 0.896, 0.412);
 offsets[10] = vec2(-0.322, -0.933);
 offsets[11] = vec2(-0.792, -0.598);

 float radius = blurAmount * 12.0;

 vec4 blurred = inputColor;
 float totalWeight = 1.0;

 for (int i = 0; i < TAPS; i++) {
 vec2 offset = offsets[i] * radius * texelSize;
 vec4 s = texture2D(inputBuffer, uv + offset);
 blurred += s;
 totalWeight += 1.0;
 }

 blurred /= totalWeight;

 outputColor = blurred;
}
`,pe=`
uniform float uBlurStrength;
uniform float uBlurStart;
uniform vec2 uResolution;

void mainImage(const in vec4 inputColor, const in vec2 uv, out vec4 outputColor) {
 vec2 center = uv - 0.5;
 float dist = length(center);

 float blurAmount = smoothstep(uBlurStart, 0.75, dist) * uBlurStrength;

 if (blurAmount < 0.001) {
 outputColor = inputColor;
 return;
 }

 float aspect = uResolution.x / uResolution.y;
 vec2 texelSize = vec2(1.0 / uResolution.x, 1.0 / uResolution.y);

 const int TAPS = 12;
 vec2 offsets[12];
 offsets[0] = vec2(-0.326, -0.406);
 offsets[1] = vec2(-0.840, -0.074);
 offsets[2] = vec2(-0.696, 0.457);
 offsets[3] = vec2(-0.203, 0.621);
 offsets[4] = vec2( 0.962, -0.195);
 offsets[5] = vec2( 0.473, -0.480);
 offsets[6] = vec2( 0.519, 0.767);
 offsets[7] = vec2( 0.185, -0.893);
 offsets[8] = vec2( 0.507, 0.064);
 offsets[9] = vec2( 0.896, 0.412);
 offsets[10] = vec2(-0.322, -0.933);
 offsets[11] = vec2(-0.792, -0.598);

 float radius = blurAmount * 12.0;

 vec4 blurred = inputColor;
 float totalWeight = 1.0;

 for (int i = 0; i < TAPS; i++) {
 vec2 offset = offsets[i] * radius * texelSize;
 vec4 s = texture2D(inputBuffer, uv + offset);
 blurred += s;
 totalWeight += 1.0;
 }

 blurred /= totalWeight;

 // White, semi-transparent veil for frosted-edge effect.
 vec3 white = vec3(1.0, 1.0, 1.0);
 float veilAlpha = 0.4 * blurAmount; // Max 0.4 opacity at the strongest blur

 // Correct GLSL: mix(vec3, vec3, float)
 vec3 outRgb = mix(blurred.rgb, white, veilAlpha);
 float outAlpha = blurred.a;

 outputColor = vec4(outRgb, outAlpha);
}
`;class Le extends Me{constructor({blurStrength:e=1,blurStart:o=.25,resolution:n=[1280,720],frag:i=pe}={}){const t=new Map([["uBlurStrength",new W(e)],["uBlurStart",new W(o)],["uResolution",new W(new ne(n[0],n[1]))]]);super("EdgeBlurEffect",i,{uniforms:t})}setResolution(e,o){const n=this.uniforms.get("uResolution");n&&n.value.set(e,o)}update(e){if(e&&e.getSize){const o=e.getSize(new ne);this.setResolution(o.x,o.y)}}}function ie({blurType:r="classic",blurStrength:e=1,blurStart:o=.25}){const n=r==="classic"?De:pe,i=f.useMemo(()=>{let t=1280,a=720;return typeof window<"u"&&(t=window.innerWidth,a=window.innerHeight),new Le({blurStrength:e,blurStart:o,resolution:[t,a],frag:n})},[e,o,n]);return f.useEffect(()=>{if(typeof window>"u")return;const t=()=>i.setResolution(window.innerWidth,window.innerHeight);return window.addEventListener("resize",t),t(),()=>window.removeEventListener("resize",t)},[i]),p.jsx("primitive",{object:i,dispose:null})}const _e=({text:r="",spinDuration:e=20,onHover:o="speedUp",className:n="",radius:i=80})=>{const t=f.useRef(null),a=f.useRef(null),c=Array.from(r);f.useEffect(()=>{if(t.current&&(a.current?.kill(),!window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches))return a.current=k.to(t.current,{rotation:360,duration:e,ease:"none",repeat:-1,transformOrigin:"50% 50%"}),()=>{a.current?.kill()}},[e,r]);const l=()=>{if(!window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches&&a.current)switch(o){case"slowDown":k.to(a.current,{timeScale:.5,duration:.3});break;case"speedUp":k.to(a.current,{timeScale:2,duration:.3});break;case"pause":a.current.pause();break;case"goBonkers":k.to(a.current,{timeScale:6,duration:.3}),k.to(t.current,{scale:.85,duration:.3,ease:"power2.out"});break}},d=()=>{window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches||a.current&&(a.current.resume(),k.to(a.current,{timeScale:1,duration:.3}),k.to(t.current,{scale:1,duration:.3,ease:"power2.out"}))};return p.jsxs("div",{children:[p.jsx("span",{style:{position:"absolute",left:"50%",top:"50%",width:56,height:56,transform:"translate(-50%, -50%)",zIndex:2,userSelect:"none",pointerEvents:"none",display:"flex",alignItems:"center",justifyContent:"center"},children:p.jsx(me,{size:32,strokeWidth:1})}),p.jsx("div",{ref:t,className:n,onMouseEnter:l,onMouseLeave:d,style:{width:180,height:180,position:"relative"},children:c.map((u,m)=>{const x=360/c.length*m;return p.jsx("span",{style:{position:"absolute",left:"50%",top:"50%",transform:`
 rotate(${x}deg)
 translate(${i}px)
 rotate(90deg)
 `,transformOrigin:"0 0",fontSize:20,fontWeight:600,whiteSpace:"pre",pointerEvents:"none",zIndex:3},children:u},m)})})]})},je="256px";function le(r){return r?typeof r=="function"?r()??null:typeof r=="object"&&"current"in r?r.current??null:r:null}function Be({root:r=null,rootMargin:e=je,threshold:o=0,observeTab:n=!0,observeOffscreen:i=!0,onChange:t}={}){let a=typeof document>"u"?!0:!document.hidden,c=!0,l=!1,d=null;const u=()=>!(l||n&&!a||i&&le(r)&&!c);let m=u();const x=()=>{if(l)return;const s=u();s!==m&&(m=s,t?.(s))},v=()=>{a=!document.hidden,x()};n&&typeof document<"u"&&document.addEventListener("visibilitychange",v);const w=()=>{if(!i||typeof IntersectionObserver>"u")return;const s=le(r);s&&(d=new IntersectionObserver(g=>{for(const h of g)c=h.isIntersecting;x()},{rootMargin:e,threshold:o}),d.observe(s))};return w(),{get isActive(){return u()},observe(s){l||(s!=null&&(r=s),d&&(d.disconnect(),d=null),c=!0,w(),x())},destroy(){l||(l=!0,n&&typeof document<"u"&&document.removeEventListener("visibilitychange",v),d&&(d.disconnect(),d=null))}}}const{degToRad:A}=j,V=2,H="#ffbb00",q="#ffffff",K="#4400ff",X="#000114",ve=!0,Y=1.6,Q=.9;function U(r,e,o,n){const i=Number(r);return Number.isFinite(i)?j.clamp(i,e,o):n}function Oe({particleSize:r=V,coreColor:e=H,accentColor:o=q,outerColor:n=K,backgroundColor:i=X,mouseInfluence:t=ve,rotation:a=typeof t=="number"?t:Y,rotationSpeed:c=Q}){return{particleSize:U(r,.2,3,V),coreColor:typeof e=="string"&&e?e:H,accentColor:typeof o=="string"&&o?o:q,outerColor:typeof n=="string"&&n?n:K,backgroundColor:typeof i=="string"&&i?i:X,mouseInfluence:typeof t=="boolean"?t:t!==0,rotation:U(a,0,2,Y),rotationSpeed:U(c,0,2,Q)}}const b={texSize:400,maxRadius:3.5,holeRadius:1.2,holeEdgeBand:1.5,arms:1,spiralTightness:10.75,armWidth:.38,diskHeight:.5,coreRadius:.22,coreHeight:.28,seed:91,colorParticleRatio:.01,baseSize:8,sparkleSize:12,twinkleSpeed:4.5,colorLevels:{core:1.15,mid:1,outer:.9,sparkle:1.1},colors:{core:[.96,.96,1],mid:[1,.9,.68],outer:[.88,.36,.07],sparkleA:[.4,.78,1],sparkleB:[.25,.95,.88],sparkleC:[1,.85,.25],sparkleD:[1,.22,.06],sparkleE:[.65,.3,1]}},S={texSize:50,maxRadius:3.5,holeRadius:1.2,holeEdgeBand:1.5,arms:2,spiralTightness:10.75,armWidth:.9,diskHeight:.18,orbSpeedBase:.2,noiseScale:0,noiseStrength:.01,noiseSpeed:0,tangentFlow:.3,armRestore:1.7,radialRestore:.8,particleSize:92,opacity:.05,colorLevels:{core:1.25,cyan:1.05,magenta:1.1,violet:.95,outer:.75},seed:7777},$e=`
precision highp float;
uniform sampler2D uPosition;
uniform sampler2D uData;
uniform float uDelta;
uniform float uTime;
varying vec2 vUv;
void main(){
 vec4 pos = texture2D(uPosition, vUv);
 vec4 data = texture2D(uData, vUv);
 vec3 p = pos.xyz;
 float phase = pos.w;
 float radiusFrac = data.x;
 float seed = data.y;
 float orbSpeed = data.z;
 float r = length(p.xy) + 0.0001;
 float vTan = orbSpeed * (r / (r + 0.28));
 float omega = vTan / r;
 float dAngle = omega * uDelta * .2;
 float cosA = cos(dAngle);
 float sinA = sin(dAngle);
 float nx = p.x * cosA - p.y * sinA;
 float ny = p.x * sinA + p.y * cosA;
 p.x = nx;
 p.y = ny;
 p.z += sin(uTime * 0.2 + seed * 6.28318) * 0.0001;
 phase = mod(phase + uDelta * (0.018 + seed * 0.008), 1.0);
 gl_FragColor = vec4(p, phase);
}
`,Ne=`
precision highp float;
uniform sampler2D uPosition;
uniform float uPixelRatio;
uniform float uParticleSize;
attribute vec2 aRef;
attribute float aRadiusFrac;
attribute float aSeed;
attribute float aColor;
varying float vRadiusFrac;
varying float vPhase;
varying float vSeed;
varying float vColor;
void main(){
 vec4 posData = texture2D(uPosition, aRef);
 vec3 pos = posData.xyz;
 vPhase = posData.w;
 vRadiusFrac = aRadiusFrac;
 vSeed = aSeed;
 vColor = aColor;
 vec4 mvPos = modelViewMatrix * vec4(pos, 1.0);
 float depth = -mvPos.z;
 float isSpecial = step(${(1-b.colorParticleRatio).toFixed(3)}, aColor);
 float sizeFactor = pow(1.0 - aRadiusFrac, 1.3);
 float normalSz = mix(0.5, ${b.baseSize.toFixed(1)}, sizeFactor) * (0.7 + aSeed * 0.5);
 float specialSz = mix(
 ${b.sparkleSize.toFixed(1)} * 0.6,
 ${b.sparkleSize.toFixed(1)},
 aSeed
 );
 float sz = mix(normalSz, specialSz, isSpecial);
 // Grows linearly up to 0.5, then with sqrt: each star's pixel cost rises
 // with size^2 across ~160k additive sprites, so big sizes must stay cheap.
 float starScale = uParticleSize <= 0.5 ? uParticleSize : 0.5 * sqrt(uParticleSize / 0.5);
 sz *= starScale;
 sz *= (420.0 / max(depth, 0.1)) * uPixelRatio;
 float maxSize = mix(
 (${b.baseSize.toFixed(1)} * (2.0 + aSeed * 1.0)),
 (${b.sparkleSize.toFixed(1)} * (2.0 + aSeed * 1.0)),
 isSpecial
 ) * starScale;
 // Hard pixel cap so large particle sizes don't flood the GPU with
 // overlapping additive sprites (the source of the lag).
 gl_PointSize = clamp(sz, 0.4, min(maxSize, 10.0 * uPixelRatio));
 gl_Position = projectionMatrix * mvPos;
}
`,Ie=`
precision highp float;
varying float vRadiusFrac;
varying float vPhase;
varying float vSeed;
varying float vColor;
uniform vec3 uCoreColor;
uniform vec3 uAccentColor;
uniform vec3 uOuterColor;
void main(){
 vec2 uv = gl_PointCoord - 0.5;
 float r = length(uv) * 2.0;
 if(r > 1.0) discard;
 float cp = exp(-r * r * 14.0);
 float halo = exp(-r * r * 3.0) * 0.30;
 float disc = clamp(cp + halo, 0.0, 1.0);
 float dispersion = pow(1.0 - vRadiusFrac, 1.05);
 float coreBulge = smoothstep(0.22, 0.0, vRadiusFrac) * 0.55;
 float intensity = clamp(dispersion + coreBulge, 0.0, 1.0);
 float tRate = 2.5 + vSeed * ${b.twinkleSpeed.toFixed(1)};
 float twinkle = 0.78 + 0.22 * sin(vPhase * 6.28318 * tRate + vSeed * 17.3);
 intensity *= twinkle;
 float isSpecial = step(${(1-b.colorParticleRatio).toFixed(3)}, vColor);
 vec3 nCore = uCoreColor * ${b.colorLevels.core.toFixed(2)};
 vec3 nMid = mix(uCoreColor, uAccentColor, 0.7) * ${b.colorLevels.mid.toFixed(2)};
 vec3 nOuter = uOuterColor * ${b.colorLevels.outer.toFixed(2)};
 vec3 normalCol = mix(nCore, nMid, smoothstep(0.00, 0.42, vRadiusFrac));
 normalCol = mix(normalCol, nOuter, smoothstep(0.42, 1.00, vRadiusFrac));
 float ss = fract((vColor - ${(1-b.colorParticleRatio).toFixed(3)}) / ${b.colorParticleRatio.toFixed(3)} * 5.0) * 5.0;
 vec3 s0 = uAccentColor * ${b.colorLevels.sparkle.toFixed(2)};
 vec3 s1 = mix(uAccentColor, uCoreColor, 0.35) * ${b.colorLevels.sparkle.toFixed(2)};
 vec3 s2 = mix(uOuterColor, uCoreColor, 0.2) * ${b.colorLevels.sparkle.toFixed(2)};
 vec3 s3 = uOuterColor * ${b.colorLevels.sparkle.toFixed(2)};
 vec3 s4 = mix(uAccentColor, uOuterColor, 0.5) * ${b.colorLevels.sparkle.toFixed(2)};
 vec3 specialCol;
 if(ss < 1.0) specialCol = mix(s0, s1, ss);
 else if(ss < 2.0) specialCol = mix(s1, s2, ss - 1.0);
 else if(ss < 3.0) specialCol = mix(s2, s3, ss - 2.0);
 else if(ss < 4.0) specialCol = mix(s3, s4, ss - 3.0);
 else specialCol = mix(s4, s0, ss - 4.0);
 intensity = mix(intensity, clamp(intensity * 2.5, 0.0, 1.0), isSpecial);
 vec3 col = mix(normalCol, specialCol, isSpecial);
 float alpha = disc * intensity * 0.90;
 gl_FragColor = vec4(col * alpha, alpha);
}
`,We=`
precision highp float;
uniform sampler2D uPosition;
uniform sampler2D uData;
uniform float uDelta;
uniform float uTime;
varying vec2 vUv;
// Simplex-style 3D noise (Ashima Arts)
vec3 mod289(vec3 x){ return x - floor(x * (1.0/289.0)) * 289.0; }
vec4 mod289(vec4 x){ return x - floor(x * (1.0/289.0)) * 289.0; }
vec4 permute(vec4 x){ return mod289(((x*34.0)+1.0)*x); }
vec4 taylorInvSqrt(vec4 r){ return 1.79284291400159 - 0.85373472095314 * r; }
float snoise(vec3 v){
 const vec2 C = vec2(1.0/6.0, 1.0/3.0);
 const vec4 D = vec4(0.0, 0.5, 1.0, 2.0);
 vec3 i = floor(v + dot(v, C.yyy));
 vec3 x0 = v - i + dot(i, C.xxx);
 vec3 g = step(x0.yzx, x0.xyz);
 vec3 l = 1.0 - g;
 vec3 i1 = min(g.xyz, l.zxy);
 vec3 i2 = max(g.xyz, l.zxy);
 vec3 x1 = x0 - i1 + C.xxx;
 vec3 x2 = x0 - i2 + C.yyy;
 vec3 x3 = x0 - D.yyy;
 i = mod289(i);
 vec4 p = permute(permute(permute(
 i.z + vec4(0.0, i1.z, i2.z, 1.0))
 + i.y + vec4(0.0, i1.y, i2.y, 1.0))
 + i.x + vec4(0.0, i1.x, i2.x, 1.0));
 float n_ = 0.142857142857;
 vec3 ns = n_ * D.wyz - D.xzx;
 vec4 j = p - 49.0 * floor(p * ns.z * ns.z);
 vec4 x_ = floor(j * ns.z);
 vec4 y_ = floor(j - 7.0 * x_);
 vec4 x = x_ * ns.x + ns.yyyy;
 vec4 y = y_ * ns.x + ns.yyyy;
 vec4 h = 1.0 - abs(x) - abs(y);
 vec4 b0 = vec4(x.xy, y.xy);
 vec4 b1 = vec4(x.zw, y.zw);
 vec4 s0 = floor(b0)*2.0 + 1.0;
 vec4 s1 = floor(b1)*2.0 + 1.0;
 vec4 sh = -step(h, vec4(0.0));
 vec4 a0 = b0.xzyw + s0.xzyw*sh.xxyy;
 vec4 a1 = b1.xzyw + s1.xzyw*sh.zzww;
 vec3 p0 = vec3(a0.xy, h.x);
 vec3 p1 = vec3(a0.zw, h.y);
 vec3 p2 = vec3(a1.xy, h.z);
 vec3 p3 = vec3(a1.zw, h.w);
 vec4 norm = taylorInvSqrt(vec4(dot(p0,p0),dot(p1,p1),dot(p2,p2),dot(p3,p3)));
 p0 *= norm.x; p1 *= norm.y; p2 *= norm.z; p3 *= norm.w;
 vec4 m = max(0.6 - vec4(dot(x0,x0),dot(x1,x1),dot(x2,x2),dot(x3,x3)), 0.0);
 m = m * m;
 return 42.0 * dot(m*m, vec4(dot(p0,x0),dot(p1,x1),dot(p2,x2),dot(p3,x3)));
}
vec3 curlNoise(vec3 p){
 float e = 0.05;
 float n1,n2;
 vec3 curl;
 n1 = snoise(p + vec3(0.0, e, 0.0));
 n2 = snoise(p - vec3(0.0, e, 0.0));
 float a = (n1 - n2) / (2.0 * e);
 n1 = snoise(p + vec3(0.0, 0.0, e));
 n2 = snoise(p - vec3(0.0, 0.0, e));
 float b = (n1 - n2) / (2.0 * e);
 curl.x = a - b;
 n1 = snoise(p + vec3(0.0, 0.0, e));
 n2 = snoise(p - vec3(0.0, 0.0, e));
 a = (n1 - n2) / (2.0 * e);
 n1 = snoise(p + vec3(e, 0.0, 0.0));
 n2 = snoise(p - vec3(e, 0.0, 0.0));
 b = (n1 - n2) / (2.0 * e);
 curl.y = a - b;
 n1 = snoise(p + vec3(e, 0.0, 0.0));
 n2 = snoise(p - vec3(e, 0.0, 0.0));
 a = (n1 - n2) / (2.0 * e);
 n1 = snoise(p + vec3(0.0, e, 0.0));
 n2 = snoise(p - vec3(0.0, e, 0.0));
 b = (n1 - n2) / (2.0 * e);
 curl.z = a - b;
 return curl;
}
void main(){
 vec4 pos = texture2D(uPosition, vUv);
 vec4 data = texture2D(uData, vUv);
 vec3 p = pos.xyz;
 float phase = pos.w;
 float radiusFrac = data.x;
 float seed = data.y;
 float orbSpeed = data.z;
 float armIdxNorm = data.w;
 float r = length(p.xy) + 0.0001;
 float vTan = orbSpeed * (r / (r + 0.35));
 float omega = vTan / r;
 float dAngle = omega * uDelta;
 float cosA = cos(dAngle);
 float sinA = sin(dAngle);
 float nx = p.x * cosA - p.y * sinA;
 float ny = p.x * sinA + p.y * cosA;
 p.x = nx;
 p.y = ny;
 float armBase = armIdxNorm * 6.28318;
 float targetTheta = armBase + r * ${S.spiralTightness.toFixed(2)};
 vec2 tangent = normalize(vec2(
 cos(targetTheta) - ${S.spiralTightness.toFixed(2)} * r * sin(targetTheta),
 sin(targetTheta) + ${S.spiralTightness.toFixed(2)} * r * cos(targetTheta)
 ));
 p.xy += tangent * ${S.tangentFlow.toFixed(2)} * (0.85 + radiusFrac * 0.45) * uDelta;
 float currentTheta = atan(p.y, p.x);
 float angleDelta = atan(sin(targetTheta - currentTheta), cos(targetTheta - currentTheta));
 vec2 radialDir = normalize(p.xy);
 vec2 armNormal = vec2(-tangent.y, tangent.x);
 p.xy += armNormal * angleDelta * r * ${S.armRestore.toFixed(2)} * uDelta;
 p.xy += radialDir * ((radiusFrac * ${S.maxRadius.toFixed(2)}) - r) * ${S.radialRestore.toFixed(2)} * uDelta;
 vec3 noiseCoord = p * ${S.noiseScale.toFixed(2)} + vec3(uTime * ${S.noiseSpeed.toFixed(2)});
 vec3 curl = curlNoise(noiseCoord);
 p.xy += curl.xy * ${S.noiseStrength.toFixed(3)} * uDelta;
 p.z += curl.z * ${S.noiseStrength.toFixed(3)} * 0.08 * uDelta;
 p.z *= 0.975;
 p.z += sin(uTime * 0.12 + seed * 6.28318) * 0.00012;
 phase = mod(phase + uDelta * (0.012 + seed * 0.006), 1.0);
 gl_FragColor = vec4(p, phase);
}
`,Ue=`
precision highp float;
uniform sampler2D uPosition;
uniform float uPixelRatio;
uniform float uTime;
uniform float uParticleSize;
attribute vec2 aRef;
attribute float aRadiusFrac;
attribute float aSeed;
varying float vRadiusFrac;
varying float vPhase;
varying float vSeed;
void main(){
 vec4 posData = texture2D(uPosition, aRef);
 vec3 pos = posData.xyz;
 vPhase = posData.w;
 vRadiusFrac = aRadiusFrac;
 vSeed = aSeed;
 vec4 mvPos = modelViewMatrix * vec4(pos, 1.0);
 float depth = -mvPos.z;
 float sizeFactor = mix(0.6, 1.0, 1.0 - aRadiusFrac);
 float sizeScale = sqrt(max(uParticleSize, 0.0));
 float sz = ${S.particleSize.toFixed(1)} * sizeScale * sizeFactor * (0.7 + aSeed * 0.6);
 sz *= (420.0 / max(depth, 0.1)) * uPixelRatio;
 gl_PointSize = clamp(sz, 2.0, min(${S.particleSize.toFixed(1)} * sizeScale * 3.0, 60.0 * uPixelRatio));
 gl_Position = projectionMatrix * mvPos;
}
`,Ge=`
precision highp float;
varying float vRadiusFrac;
varying float vPhase;
varying float vSeed;
uniform vec3 uCoreColor;
uniform vec3 uAccentColor;
uniform vec3 uOuterColor;
void main(){
 vec2 uv = gl_PointCoord - 0.5;
 uv.x *= 2.1;
 uv.y *= 0.72;
 float r = length(uv) * 2.0;
 if(r > 1.0) discard;
 float core = exp(-dot(uv, uv) * 3.4);
 float halo = exp(-dot(uv, uv) * 0.75) * 0.9;
 float shape = clamp(core + halo, 0.0, 1.0);
 float streak = 0.72 + 0.28 * smoothstep(0.42, 0.0, abs(uv.y));
 float radialFade = pow(1.0 - vRadiusFrac, 0.72);
 float coreBright = smoothstep(0.32, 0.0, vRadiusFrac) * 0.22;
 float intensity = clamp(radialFade + coreBright, 0.0, 1.0);
 float flow = 0.88 + 0.12 * sin(vPhase * 6.28318 * 1.0 + vSeed * 8.0);
 intensity *= flow * streak;
 vec3 cCore = uCoreColor * ${S.colorLevels.core.toFixed(2)};
 vec3 cCyan = uAccentColor * ${S.colorLevels.cyan.toFixed(2)};
 vec3 cMagenta = mix(uAccentColor, uOuterColor, 0.35) * ${S.colorLevels.magenta.toFixed(2)};
 vec3 cViolet = mix(uCoreColor, uAccentColor, 0.45) * ${S.colorLevels.violet.toFixed(2)};
 vec3 cOuter = uOuterColor * ${S.colorLevels.outer.toFixed(2)};
 float colorNoise = fract(vSeed * 13.371 + vRadiusFrac * 2.71);
 vec3 col = mix(cCore, cCyan, smoothstep(0.00, 0.28, vRadiusFrac));
 col = mix(col, cMagenta, smoothstep(0.18, 0.52, vRadiusFrac + (colorNoise - 0.5) * 0.18));
 col = mix(col, cViolet, smoothstep(0.42, 0.78, vRadiusFrac + (colorNoise - 0.5) * 0.22));
 col = mix(col, cOuter, smoothstep(0.72, 1.00, vRadiusFrac));
 float cyanMix = smoothstep(0.15, 0.85, sin(vSeed * 19.0 + vRadiusFrac * 11.0) * 0.5 + 0.5);
 float magentaMix = smoothstep(0.2, 0.9, cos(vSeed * 23.0 - vRadiusFrac * 8.0) * 0.5 + 0.5);
 col = mix(col, cCyan, cyanMix * 0.18);
 col = mix(col, cMagenta, magentaMix * 0.22);
 float alpha = shape * intensity * ${S.opacity.toFixed(3)};
 gl_FragColor = vec4(col * alpha, alpha);
}
`;class C{constructor(e,o,n){this.w=e,this.h=o,this.gl=n,this.vars={},C.sharedGeo||(C.sharedGeo=new ze(2,2)),C.sharedCam||(C.sharedCam=new Te(-1,1,1,-1,0,1)),C.sharedScene||(C.sharedScene=new Ee),this._geo=C.sharedGeo,this._cam=C.sharedCam,this._scene=C.sharedScene}_rt(){return new Pe(this.w,this.h,{wrapS:se,wrapT:se,minFilter:$,magFilter:$,format:oe,type:te,depthBuffer:!1,stencilBuffer:!1})}addVar(e,o,n){const i=new ee({uniforms:{uPosition:{value:n},uData:{value:null},uDelta:{value:0},uTime:{value:0}},vertexShader:"varying vec2 vUv; void main(){ vUv=uv; gl_Position=vec4(position,1.0); }",fragmentShader:o}),t=this._rt(),a=this._rt(),c=new ae(this._geo,new ke({map:n}));return this._scene.add(c),this.gl.setRenderTarget(t),this.gl.render(this._scene,this._cam),this._scene.remove(c),c.material.dispose(),this.gl.setRenderTarget(null),this.vars[e]={simMat:i,mesh:new ae(this._geo,i),rtA:t,rtB:a},this.vars[e]}compute(e,o,n,i){const t=this.vars[e];t.simMat.uniforms.uTime.value=o,t.simMat.uniforms.uDelta.value=n,t.simMat.uniforms.uData.value=i;const a=t.rtA;return t.rtA=t.rtB,t.rtB=a,t.simMat.uniforms.uPosition.value=t.rtB.texture,this._scene.add(t.mesh),this.gl.setRenderTarget(t.rtA),this.gl.render(this._scene,this._cam),this._scene.remove(t.mesh),this.gl.setRenderTarget(null),t.rtA.texture}dispose(){Object.values(this.vars).forEach(e=>{e.rtA.dispose(),e.rtB.dispose(),e.simMat.dispose(),e.mesh.geometry.dispose()})}}function B(r){let e=r>>>0;return()=>{e+=1831565813;let o=Math.imul(e^e>>>15,1|e);return o^=o+Math.imul(o^o>>>7,61|o),((o^o>>>14)>>>0)/4294967296}}function Ve(r){const{texSize:e,maxRadius:o,holeRadius:n,holeEdgeBand:i,arms:t,spiralTightness:a,armWidth:c,diskHeight:l,coreRadius:d,coreHeight:u,seed:m}=r,x=e*e,v=new Float32Array(x*4),w=new Float32Array(x*4),s=B(m);for(let h=0;h<x;h++){const R=s();let y,F,P=!1;R<.18?(y=Math.abs(s()+s()+s()-1.5)*d*1.1,P=!0):(y=-Math.log(1-s()*.9999)*(o*.35),y=Math.min(y,o));let D=!1;y<n&&(y=n+s()*i,P=!1,D=!0),F=Math.min(y/o,1);const _=Math.floor(s()*t),z=_/t*Math.PI*2;let M=s()+s()+s();M=(M/3-.5)*2;const O=c*y*(P?3:1),re=D?s()*Math.PI*2+M*(c*n*3):z+y*a+M*O;let I=s()+s()+s();I=(I/3-.5)*2;const he=P?u:l*(.5+F*.5),xe=I*he,ge=y*Math.cos(re),we=y*Math.sin(re);v[h*4]=ge,v[h*4+1]=we,v[h*4+2]=xe,v[h*4+3]=s();const ye=P?.55+s()*.15:.3+F*.22+s()*.08;w[h*4]=F,w[h*4+1]=s(),w[h*4+2]=ye,w[h*4+3]=_/t}const g=h=>{const R=new fe(h,e,e,oe,te);return R.needsUpdate=!0,R.minFilter=R.magFilter=$,R};return{posTex:g(v),dataTex:g(w)}}function He(r){const{texSize:e,maxRadius:o,holeRadius:n,coreRadius:i,seed:t}=r,a=e*e,c=new Float32Array(a*2),l=new Float32Array(a),d=new Float32Array(a),u=new Float32Array(a),m=B(t+99);for(let v=0;v<a;v++){c[v*2]=(v%e+.5)/e,c[v*2+1]=(Math.floor(v/e)+.5)/e;const w=m();let s;w<.18?s=Math.abs(m()+m()+m()-1.5)*i*1.1:(s=-Math.log(1-m()*.9999)*(o*.35),s=Math.min(s,o)),s<n&&(s=n+m()*.06),l[v]=Math.min(s/o,1),d[v]=m(),u[v]=m()}const x=new J;return x.setAttribute("position",new E(new Float32Array(a*3),3)),x.setAttribute("aRef",new E(c,2)),x.setAttribute("aRadiusFrac",new E(l,1)),x.setAttribute("aSeed",new E(d,1)),x.setAttribute("aColor",new E(u,1)),x}function qe(r){const e=r.texSize,o=e*e,n=new Float32Array(o*4),i=new Float32Array(o*4),t=B(r.seed);for(let c=0;c<o;c++){let l=-Math.log(1-t()*.9999)*(r.maxRadius*.34);l=Math.min(l,r.maxRadius);let d=!1;l<r.holeRadius&&(l=r.holeRadius+t()*r.holeEdgeBand,d=!0);const u=Math.min(l/r.maxRadius,1),m=Math.floor(t()*r.arms),x=m/r.arms*Math.PI*2;let v=t()+t()+t();v=(v/3-.5)*2;const w=r.armWidth*l,s=d?t()*Math.PI*2+v*(r.armWidth*r.holeRadius*2):x+l*r.spiralTightness+v*w;let g=t()+t()+t();g=(g/3-.5)*2;const h=g*r.diskHeight*(.6+u*.4);n[c*4]=l*Math.cos(s),n[c*4+1]=l*Math.sin(s),n[c*4+2]=h,n[c*4+3]=t();const R=r.orbSpeedBase+u*.08+t()*.04;i[c*4]=u,i[c*4+1]=t(),i[c*4+2]=R,i[c*4+3]=m/r.arms}const a=c=>{const l=new fe(c,e,e,oe,te);return l.needsUpdate=!0,l.minFilter=l.magFilter=$,l};return{posTex:a(n),dataTex:a(i)}}function Ke(r){const e=r.texSize,o=e*e,n=new Float32Array(o*2),i=new Float32Array(o),t=new Float32Array(o),a=B(r.seed+200);for(let l=0;l<o;l++){n[l*2]=(l%e+.5)/e,n[l*2+1]=(Math.floor(l/e)+.5)/e;let d=-Math.log(1-a()*.9999)*(r.maxRadius*.34);d=Math.min(d,r.maxRadius),d<r.holeRadius&&(d=r.holeRadius+a()*r.holeEdgeBand),i[l]=Math.min(d/r.maxRadius,1),t[l]=a()}const c=new J;return c.setAttribute("position",new E(new Float32Array(o*3),3)),c.setAttribute("aRef",new E(n,2)),c.setAttribute("aRadiusFrac",new E(i,1)),c.setAttribute("aSeed",new E(t,1)),c}Z.memo(function({particleSize:e,coreColor:o,accentColor:n,outerColor:i,rotationSpeed:t}){const{gl:a}=ue(),c=f.useRef(null),l=f.useRef(null),d=f.useRef(null),u=f.useRef(typeof window<"u"&&window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches),{geo:m,posTex:x,dataTex:v}=f.useMemo(()=>{const{posTex:s,dataTex:g}=qe(S);return{geo:Ke(S),posTex:s,dataTex:g}},[]),w=f.useMemo(()=>new ee({uniforms:{uPosition:{value:x},uPixelRatio:{value:Math.min(typeof window<"u"?window.devicePixelRatio:1,2)},uTime:{value:0},uParticleSize:{value:e},uCoreColor:{value:new L(o)},uAccentColor:{value:new L(n)},uOuterColor:{value:new L(i)}},vertexShader:Ue,fragmentShader:Ge,transparent:!0,depthWrite:!1,blending:de}),[x]);return f.useEffect(()=>{w.uniforms.uParticleSize.value=e,w.uniforms.uCoreColor.value.set(o),w.uniforms.uAccentColor.value.set(n),w.uniforms.uOuterColor.value.set(i)},[n,o,w,i,e]),f.useEffect(()=>{const s=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!s)return;const g=h=>{u.current=h.matches};return u.current=s.matches,s.addEventListener?.("change",g),()=>s.removeEventListener?.("change",g)},[]),f.useEffect(()=>{const s=new C(S.texSize,S.texSize,a);return s.addVar("smokePos",We,x),c.current=s,l.current=w,d.current=v,()=>{s.dispose(),x.dispose(),v.dispose(),m.dispose(),w.dispose(),l.current=null}},[a]),N((s,g)=>{if(u.current)return;const h=c.current,R=l.current;if(!h||!R)return;const y=Math.min(g,.05)*Math.max(t,0),F=h.compute("smokePos",s.clock.elapsedTime,y,d.current);R.uniforms.uPosition.value=F,R.uniforms.uTime.value=s.clock.elapsedTime}),p.jsx("group",{scale:1.65,position:[0,0,0],rotation:[A(40),A(0),A(-5)],children:p.jsx("points",{geometry:m,material:w})})});const T=[A(110),A(-10),A(0)],Xe=[-3.45,2.7,0],G={x:.1,y:.12,z:.03};function Ye({children:r,mouseInfluence:e,rotation:o,rotationSpeed:n}){const i=f.useRef(null),t=f.useRef({x:0,y:0}),a=f.useRef({x:0,y:0}),c=f.useRef(T[2]),l=f.useRef(typeof window<"u"&&window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches);return f.useEffect(()=>{const d=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!d)return;const u=m=>{l.current=m.matches,m.matches&&i.current&&(i.current.rotation.set(T[0],T[1],T[2]),a.current.x=0,a.current.y=0)};return l.current=d.matches,d.addEventListener?.("change",u),()=>d.removeEventListener?.("change",u)},[]),f.useEffect(()=>{const d=u=>{if(l.current)return;const m=window.innerWidth||1,x=window.innerHeight||1;t.current.x=u.clientX/m*2-1,t.current.y=u.clientY/x*2-1};return window.addEventListener("mousemove",d),()=>window.removeEventListener("mousemove",d)},[]),N((d,u)=>{const m=i.current;if(!m)return;if(l.current){m.rotation.set(T[0],T[1],c.current);return}const x=t.current,v=a.current,w=1-Math.exp(-1*u);v.x=j.lerp(v.x,x.x,w),v.y=j.lerp(v.y,x.y,w);const s=e?o:0;m.rotation.x=T[0]-v.y*G.x*s,m.rotation.y=T[1]-v.x*G.y*s,m.rotation.z=T[2]+v.x*v.y*G.z*s}),p.jsx("group",{position:Xe,children:p.jsx("group",{ref:i,rotation:T,children:r})})}const Qe=Z.memo(function({particleSize:e,coreColor:o,accentColor:n,outerColor:i,rotationSpeed:t,texSize:a=b.texSize}){const{gl:c}=ue(),l=f.useRef(null),d=f.useRef(null),u=f.useRef(null),m=f.useRef(null),x=f.useRef(typeof window<"u"&&window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches),{geo:v,posTex:w,dataTex:s}=f.useMemo(()=>{const h={...b,texSize:a},{posTex:R,dataTex:y}=Ve(h);return{geo:He(h),posTex:R,dataTex:y}},[a]),g=f.useMemo(()=>new ee({uniforms:{uPosition:{value:w},uPixelRatio:{value:Math.min(typeof window<"u"?window.devicePixelRatio:1,2)},uParticleSize:{value:e},uCoreColor:{value:new L(o)},uAccentColor:{value:new L(n)},uOuterColor:{value:new L(i)}},vertexShader:Ne,fragmentShader:Ie,transparent:!0,depthWrite:!1,blending:de}),[w]);return f.useEffect(()=>{g.uniforms.uParticleSize.value=e,g.uniforms.uCoreColor.value.set(o),g.uniforms.uAccentColor.value.set(n),g.uniforms.uOuterColor.value.set(i)},[n,o,g,i,e]),f.useEffect(()=>{const h=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!h)return;const R=y=>{x.current=y.matches};return x.current=h.matches,h.addEventListener?.("change",R),()=>h.removeEventListener?.("change",R)},[]),f.useEffect(()=>{const h=new C(a,a,c);return h.addVar("pos",$e,w),d.current=h,m.current=s,u.current=g,()=>{h.dispose(),w.dispose(),s.dispose(),v.dispose(),g.dispose(),u.current=null}},[c,a,w,s,v,g]),N((h,R)=>{if(x.current)return;const y=d.current,F=u.current;if(!y||!F)return;const P=Math.min(R,.05)*Math.max(t,0),D=y.compute("pos",h.clock.elapsedTime,P,m.current);F.uniforms.uPosition.value=D}),p.jsx("group",{ref:l,scale:1.65,position:[0,0,0],rotation:[A(40),A(0),A(-5)],children:p.jsx("points",{geometry:v,material:g})})}),Ze=Z.memo(function({color:e}){const o=f.useMemo(()=>{const i=new Float32Array(12e3),t=B(12345);for(let l=0;l<4e3;l++){const d=t()*Math.PI*2,u=Math.acos(2*t()-1),m=40+t()*20;i[l*3]=m*Math.sin(u)*Math.cos(d),i[l*3+1]=m*Math.sin(u)*Math.sin(d),i[l*3+2]=m*Math.cos(u)}const a=new J;a.setAttribute("position",new E(i,3));const c=new Ce({color:e,size:.055,sizeAttenuation:!0,transparent:!0,opacity:.7,depthWrite:!1});return new Ae(a,c)},[]);return f.useEffect(()=>{o.material.color.set(e)},[e,o]),p.jsx("primitive",{object:o})});function Je({color:r}){return p.jsx("color",{attach:"background",args:[r]})}const ce="(max-width: 1024px)";function et({onReady:r}){const e=f.useRef(0),o=f.useRef(!1);return N(()=>{o.current||(e.current+=1,!(e.current<24)&&(o.current=!0,r()))}),null}function ut({particleSize:r=V,coreColor:e=H,accentColor:o=q,outerColor:n=K,backgroundColor:i=X,mouseInfluence:t=ve,rotation:a=typeof t=="number"?t:Y,rotationSpeed:c=Q,numberOfParticles:l=8e4}={}){const d=Math.round(Math.sqrt(j.clamp(Number(l)||b.texSize**2,1e4,25e4))),u=f.useMemo(()=>Oe({particleSize:r,coreColor:e,accentColor:o,outerColor:n,backgroundColor:i,mouseInfluence:t,rotation:a,rotationSpeed:c}),[o,i,e,t,n,r,a,c]),m=f.useRef(null),[x,v]=f.useState("always"),[w,s]=f.useState(!1),[g,h]=f.useState(null),[R,y]=f.useState(!1);f.useEffect(()=>{const z=Be({root:m,onChange:M=>v(M?"always":"never")});return v(z.isActive?"always":"never"),()=>z.destroy()},[]),f.useLayoutEffect(()=>{const z=()=>{queueMicrotask(()=>{s(!0)})};document.readyState==="complete"?z():window.addEventListener("load",z,{once:!0});const M=()=>{queueMicrotask(()=>{h({dpr:Math.max(1,Math.min(2,window.devicePixelRatio||1)),isMobile:window.matchMedia(ce).matches})})};M(),window.addEventListener("resize",M);const O=window.matchMedia(ce);return O.addEventListener("change",M),()=>{window.removeEventListener("load",z),window.removeEventListener("resize",M),O.removeEventListener("change",M)}},[]),f.useEffect(()=>{g?.isMobile&&queueMicrotask(()=>{y(!1)})},[g?.isMobile]);const F=w&&g!==null&&!g.isMobile,P=w&&g!==null&&g.isMobile,D=F&&R,_=P;return p.jsxs("section",{ref:m,style:{width:"100%",height:"100vh",background:u.backgroundColor},children:[F?p.jsxs(Se,{"aria-hidden":"true",dpr:g.dpr,gl:{antialias:!1,powerPreference:"high-performance"},camera:{position:[-1,-1.8,4],fov:45,near:.01,far:200},style:{opacity:R?1:0},frameloop:x,onCreated:({gl:z})=>{z.setClearColor(u.backgroundColor,1)},children:[p.jsx(et,{onReady:()=>y(!0)}),p.jsx(Je,{color:u.backgroundColor}),p.jsx(Ze,{color:u.coreColor}),p.jsx(Re,{rotation:[A(-10),A(0),A(0)],position:[-1.2,.5,0],children:p.jsx(Ye,{mouseInfluence:u.mouseInfluence,rotation:u.rotation,rotationSpeed:u.rotationSpeed,children:p.jsx(Qe,{particleSize:u.particleSize,coreColor:u.coreColor,accentColor:u.accentColor,outerColor:u.outerColor,rotationSpeed:u.rotationSpeed,texSize:d})})}),p.jsxs(be,{children:[p.jsx(ie,{blurStrength:1.2,blurStart:.2}),p.jsx(ie,{blurType:"classic",blurStrength:.3,blurStart:.1}),p.jsx(Fe,{opacity:.5,offset:.8,darkness:.7})]})]}):_?p.jsx(p.Fragment,{children:p.jsx("div",{className:"absolute inset-0 flex items-center justify-center px-6 text-center text-white",children:p.jsxs("div",{className:"flex flex-col items-center gap-6",children:[p.jsx("p",{className:"rounded-full bg-white/10 px-5 py-3 w-full max-w-[60vw] max-lg:max-w-[70vw] max-md:max-w-full text-2xl max-md:text-base backdrop-blur-sm",children:"Open in desktop to experience this effect."}),p.jsx("a",{href:"/effects",className:"rounded-full  bg-primary  px-6 py-3 max-md:text-sm font-medium text-base text-white",children:"Explore effects"})]})})}):null,(D||_)&&p.jsx("div",{className:"pointer-events-none h-screen w-full absolute left-0 top-0 max-lg:top-5 z-20 flex items-center justify-center max-lg:hidden",children:p.jsxs("div",{className:"h-full w-full relative",children:[p.jsx("div",{className:"absolute bottom-7 left-[3vw] pt-[10vw] px-[2vw] flex items-center max-lg:flex-col max-lg:gap-5 justify-between h-fit",children:p.jsx("p",{className:"leading-[1.2] ",children:"Move your cursor around and watch the scene respond."})}),p.jsxs("div",{className:"absolute bottom-[4vw] max-lg:bottom-[12vw] left-[4vw] max-w-[70vw]",children:[p.jsxs("p",{className:"flex items-center bg-white/20  max-lg:text-sm backdrop-blur-sm rounded-full text-xs px-[1vw] py-[.5vw] w-fit gap-2",children:[p.jsx(me,{size:12}),"Data Driven And Creative"]}),p.jsx("h1",{className:"text-[7vw] mt-[1vw] max-lg:mt-[3vw] font leading-[1.1] text-white drop-shadow-[0_0_32px_rgba(100,96,255,0.17)]",children:"Particles Galaxy"}),p.jsx("h1",{className:"text-[7vw]  -mt-[1vw] drop-shadow-[0_0_32px_rgba(100,96,255,0.17)]",children:"Milky Way"})]}),!g?.isMobile&&p.jsx("div",{className:"pointer-events-auto h-fit cursor-pointer w-fit absolute bottom-[2vw] right-[4vw] p-[1.5vw]",children:p.jsx(_e,{text:"EXPLORE THE GALAXY ",spinDuration:20,onHover:"speedUp"})})]})})]})}export{ut as default};
