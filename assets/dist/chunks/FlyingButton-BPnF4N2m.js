import{r as se,j as te}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const W=1100,it=380,pt=10,O=W/(2*it),dt=5,q=4,st=.55,He=W*.75,Xe=.42,Pe={small:{h:36,px:16,fs:13,k:.82},medium:{h:44,px:22,fs:14,k:1},large:{h:52,px:26,fs:16,k:1.18},"extra-large":{h:60,px:30,fs:18,k:1.36}},g=(t,v,S)=>Math.min(S,Math.max(v,t)),ce=(t,v)=>Number.isFinite(Number(t))&&t!==null&&t!==""?Number(t):v,me=t=>{const v=g(t,0,1);return v*v*(3-2*v)},rt=t=>{const v=g(t,0,1);return v*v*v*(10+v*(6*v-15))},nt=t=>{const v=g(t,0,1);return 30*v*v*(1-v)*(1-v)},xt=t=>{const v=g(t,0,1);return 60*v*(1-v)*(1-2*v)},Fe=(t,v)=>Math.sin(t*1.31+v)*.5+Math.sin(t*2.73+v*1.7)*.3+Math.sin(t*5.19+v*2.3)*.2,vt=(t,v)=>Math.cos(t*1.31+v)*.655+Math.cos(t*2.73+v*1.7)*.819+Math.cos(t*5.19+v*2.3)*1.038,ct=t=>{const v=String(t||"").replace("#",""),S=v.length===3?v.replace(/(.)/g,"$1$1"):v.padEnd(6,"0").slice(0,6),J=parseInt(S,16);return Number.isFinite(J)?[(J>>16&255)/255,(J>>8&255)/255,(J&255)/255]:[1,1,1]},mt=`#version 300 es
out vec2 vUv;
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  vUv = p;
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,oe=`#version 300 es
precision highp float;
precision highp sampler2D;
in vec2 vUv;
out vec4 outColor;
`,Ge=`
uniform vec4 uJetA[${q}];
uniform vec4 uJetB[${q}];
uniform float uJetBend[${q}];
float jetWeight(vec2 p, vec4 a, vec4 b, out float along) {
  vec2 rel = p - a.xy;
  along = dot(rel, a.zw);
  vec2 off = rel - a.zw * clamp(along, 0.0, b.z);
  return exp(-dot(off, off) / (b.y * b.y)) * smoothstep(-b.y, 0.0, along);
}
`,Ke=`
float hash(vec2 p) {
  p = fract(p * vec2(123.34, 456.21));
  p += dot(p, p + 45.32);
  return fract(p.x * p.y);
}
float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  f = f * f * (3.0 - 2.0 * f);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), f.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), f.x), f.y);
}
`,yt=`${oe}
uniform sampler2D uVelocity;
uniform sampler2D uSource;
uniform vec2 uWorld;
uniform float uDt;
uniform float uKeep;
void main() {
  vec2 v = textureLod(uVelocity, vUv, 0.0).xy;
  if (!(abs(v.x) < 4000.0 && abs(v.y) < 4000.0)) v = vec2(0.0);
  vec4 c = textureLod(uSource, vUv - uDt * v / uWorld, 0.0) * uKeep;
  outColor = all(lessThan(abs(c), vec4(1e4))) ? c : vec4(0.0);
}`,bt=`${oe}
uniform sampler2D uVelocity;
uniform sampler2D uDye;
uniform vec2 uWorld;
uniform float uDt;
uniform float uBuoyancy;
uniform float uLift;
uniform float uDamping;
uniform float uSpread;
uniform float uSplash;
uniform float uFriction;
uniform float uWind;
uniform vec3 uKick;
uniform vec4 uCraft;
uniform vec4 uCraftMotion;
uniform vec2 uTurb;
uniform float uTime;
uniform float uObstacle;
${Ge}
${Ke}
vec2 curlNoise(vec2 p) {
  float e = 0.35;
  float a = noise(p + vec2(0.0, e));
  float b = noise(p - vec2(0.0, e));
  float c = noise(p + vec2(e, 0.0));
  float d = noise(p - vec2(e, 0.0));
  return vec2(a - b, d - c) / (2.0 * e);
}
void main() {
  vec2 p = vUv * uWorld;
  vec2 v = textureLod(uVelocity, vUv, 0.0).xy;
  vec2 d = textureLod(uDye, vUv, 1.0).xy;
  float smokeHere = smoothstep(0.02, 0.4, d.x + d.y);
  vec2 tq = p / uTurb.y;
  vec2 turb = curlNoise(tq + vec2(uTime * 0.21, -uTime * 0.37)) + 0.5 * curlNoise(tq * 2.3 + vec2(-uTime * 0.53, uTime * 0.29) + 7.0);
  v += turb * uTurb.x * smokeHere * uDt;
  v.y += (uBuoyancy * d.y + uLift * d.x) * uDt;
  v /= 1.0 + uDamping * uDt;
  v.x /= 1.0 + uFriction * exp(-p.y / 18.0) * uDt;
  v.x += (uWind - v.x) * (1.0 - exp(-0.35 * uDt)) * smoothstep(0.0, 60.0, p.y);
  for (int i = 0; i < ${q}; i++) {
    vec4 b = uJetB[i];
    if (b.w <= 0.0) continue;
    vec4 a = uJetA[i];
    vec2 rel = p - a.xy;
    float along = dot(rel, a.zw);
    float across = dot(rel, vec2(-a.w, a.z));
    float reach = a.w < -0.2 ? a.y / -a.w : max(b.z, 1.0);
    float bn = clamp(along / max(reach, 1.0), 0.0, 1.0);
    across -= uJetBend[i] * bn * bn;
    vec2 dir = normalize(a.zw + vec2(-a.w, a.z) * (2.0 * uJetBend[i] * bn / max(reach, 1.0)));
    float sN = clamp(along / max(b.z, 1.0), 0.0, 1.0);
    float R = b.y + uSpread * clamp(along, 0.0, b.z);
    float wr = exp(-across * across / (R * R));
    float wa = smoothstep(-b.y, 0.0, along) * (1.0 - smoothstep(0.55, 1.0, sN));
    float rate = mix(46.0, 7.0, sN);
    float w = (1.0 - exp(-uDt * rate)) * wr * wa * clamp(b.w * 3.0, 0.0, 1.0);
    float U = b.x * sqrt(b.y / R);
    v = mix(v, dir * U, w);
  }
  for (int i = 0; i < ${q}; i++) {
    vec4 b = uJetB[i];
    if (b.w <= 0.0) continue;
    vec4 a = uJetA[i];
    if (a.w > -0.2) continue;
    float reach = a.y / -a.w;
    float gx = a.x + a.z * reach - a.w * uJetBend[i];
    float near = exp(-reach / uKick.x);
    float sx = uKick.y + reach * 0.25;
    float kx = (p.x - gx) / (sx * 1.6);
    float ky = p.y / (uKick.z * 1.5);
    float k = exp(-kx * kx - ky * ky);
    float side = clamp((p.x - gx) / sx, -1.0, 1.0);
    v += uDt * uSplash * b.w * near * k * vec2(side * 0.7, 0.9);
  }
  vec2 q = p - uCraft.xy;
  float c = cos(uCraftMotion.z);
  float s = sin(uCraftMotion.z);
  vec2 lq = vec2(c * q.x + s * q.y, -s * q.x + c * q.y);
  vec2 e = abs(lq) - uCraft.zw + uCraft.w;
  float sd = length(max(e, 0.0)) + min(max(e.x, e.y), 0.0) - uCraft.w;
  float inside = smoothstep(2.0, -2.0, sd) * uObstacle;
  vec2 cv = uCraftMotion.xy + uCraftMotion.w * vec2(-q.y, q.x);
  v = mix(v, cv, inside);
  float speed = length(v);
  if (!(speed < 1e5)) v = vec2(0.0);
  else if (speed > 2600.0) v *= 2600.0 / speed;
  outColor = vec4(v, 0.0, 1.0);
}`,wt=`${oe}
uniform sampler2D uVelocity;
uniform vec2 uTexel;
void main() {
  float L = textureLod(uVelocity, vUv - vec2(uTexel.x, 0.0), 0.0).y;
  float R = textureLod(uVelocity, vUv + vec2(uTexel.x, 0.0), 0.0).y;
  float B = textureLod(uVelocity, vUv - vec2(0.0, uTexel.y), 0.0).x;
  float T = textureLod(uVelocity, vUv + vec2(0.0, uTexel.y), 0.0).x;
  outColor = vec4(0.5 * (R - L - T + B), 0.0, 0.0, 1.0);
}`,kt=`${oe}
uniform sampler2D uVelocity;
uniform sampler2D uCurl;
uniform vec2 uTexel;
uniform float uStrength;
uniform float uDt;
void main() {
  float L = textureLod(uCurl, vUv - vec2(uTexel.x, 0.0), 0.0).x;
  float R = textureLod(uCurl, vUv + vec2(uTexel.x, 0.0), 0.0).x;
  float B = textureLod(uCurl, vUv - vec2(0.0, uTexel.y), 0.0).x;
  float T = textureLod(uCurl, vUv + vec2(0.0, uTexel.y), 0.0).x;
  float C = textureLod(uCurl, vUv, 0.0).x;
  vec2 f = 0.5 * vec2(abs(T) - abs(B), abs(R) - abs(L));
  f /= length(f) + 1e-4;
  f *= uStrength * C;
  f.y *= -1.0;
  vec2 v = textureLod(uVelocity, vUv, 0.0).xy + f * uDt;
  if (!(abs(v.x) < 4000.0 && abs(v.y) < 4000.0)) v = vec2(0.0);
  outColor = vec4(v, 0.0, 1.0);
}`,Tt=`${oe}
uniform sampler2D uVelocity;
uniform vec2 uTexel;
void main() {
  vec2 C = textureLod(uVelocity, vUv, 0.0).xy;
  float L = textureLod(uVelocity, vUv - vec2(uTexel.x, 0.0), 0.0).x;
  float R = textureLod(uVelocity, vUv + vec2(uTexel.x, 0.0), 0.0).x;
  float B = textureLod(uVelocity, vUv - vec2(0.0, uTexel.y), 0.0).y;
  float T = textureLod(uVelocity, vUv + vec2(0.0, uTexel.y), 0.0).y;
  if (vUv.y - uTexel.y < 0.0) B = -C.y;
  outColor = vec4(0.5 * (R - L + T - B), 0.0, 0.0, 1.0);
}`,lt=`
float pressureAt(sampler2D tex, vec2 uv, vec2 texel, float c, int side) {
  if (side == 0 && uv.x - texel.x < 0.0) return 0.0;
  if (side == 1 && uv.x + texel.x > 1.0) return 0.0;
  if (side == 2 && uv.y - texel.y < 0.0) return c;
  if (side == 3 && uv.y + texel.y > 1.0) return 0.0;
  vec2 o = side == 0 ? vec2(-texel.x, 0.0) : side == 1 ? vec2(texel.x, 0.0) : side == 2 ? vec2(0.0, -texel.y) : vec2(0.0, texel.y);
  return textureLod(tex, uv + o, 0.0).x;
}
`,Mt=`${oe}
uniform sampler2D uPressure;
uniform sampler2D uDivergence;
uniform vec2 uTexel;
${lt}
void main() {
  float C = textureLod(uPressure, vUv, 0.0).x;
  float L = pressureAt(uPressure, vUv, uTexel, C, 0);
  float R = pressureAt(uPressure, vUv, uTexel, C, 1);
  float B = pressureAt(uPressure, vUv, uTexel, C, 2);
  float T = pressureAt(uPressure, vUv, uTexel, C, 3);
  float div = textureLod(uDivergence, vUv, 0.0).x;
  float pr = (L + R + B + T - div) * 0.25;
  outColor = vec4(abs(pr) < 1e6 ? pr : 0.0, 0.0, 0.0, 1.0);
}`,gt=`${oe}
uniform sampler2D uPressure;
uniform sampler2D uVelocity;
uniform vec2 uTexel;
${lt}
void main() {
  float C = textureLod(uPressure, vUv, 0.0).x;
  float L = pressureAt(uPressure, vUv, uTexel, C, 0);
  float R = pressureAt(uPressure, vUv, uTexel, C, 1);
  float B = pressureAt(uPressure, vUv, uTexel, C, 2);
  float T = pressureAt(uPressure, vUv, uTexel, C, 3);
  vec2 v = textureLod(uVelocity, vUv, 0.0).xy - 0.5 * vec2(R - L, T - B);
  if (vUv.y - uTexel.y < 0.0) v.y = max(v.y, 0.0);
  if (!(abs(v.x) < 4000.0 && abs(v.y) < 4000.0)) v = vec2(0.0);
  outColor = vec4(v, 0.0, 1.0);
}`,Ct=`${oe}
uniform sampler2D uSource;
uniform vec2 uStep;
void main() {
  vec2 c = textureLod(uSource, vUv, 0.0).xy * 0.2270270;
  c += textureLod(uSource, vUv + uStep * 1.3846154, 0.0).xy * 0.3162162;
  c += textureLod(uSource, vUv - uStep * 1.3846154, 0.0).xy * 0.3162162;
  c += textureLod(uSource, vUv + uStep * 3.2307692, 0.0).xy * 0.0702703;
  c += textureLod(uSource, vUv - uStep * 3.2307692, 0.0).xy * 0.0702703;
  outColor = vec4(c, 0.0, 1.0);
}`,Et=`${oe}
uniform sampler2D uSource;
uniform float uScale;
void main() {
  outColor = textureLod(uSource, vUv, 0.0) * uScale;
}`,Lt=`${oe}
uniform sampler2D uVelocity;
uniform sampler2D uSource;
uniform vec2 uWorld;
uniform float uDt;
uniform vec2 uKeep;
uniform vec4 uRate;
uniform vec4 uCol;
uniform vec3 uKick;
uniform float uDisperse;
uniform float uDispV;
uniform vec4 uCraft;
uniform vec4 uCraftMotion;
uniform vec2 uGap;
uniform float uJetX[${q}];
uniform float uJetN;
uniform float uFloor;
uniform float uTime;
${Ge}
${Ke}
void main() {
  vec2 v = textureLod(uVelocity, vUv, 0.0).xy;
  vec2 val = textureLod(uSource, vUv - uDt * v / uWorld, 0.0).xy * uKeep;
  val.x *= exp(-uDisperse * max(length(v) - uDispV, 0.0) * 0.01 * uDt);
  {
    vec2 q = vUv * uWorld - uCraft.xy;
    float c = cos(uCraftMotion.z);
    float sn = sin(uCraftMotion.z);
    vec2 lq = vec2(c * q.x + sn * q.y, -sn * q.x + c * q.y);
    float belly = uCraft.y - uCraft.w - 7.0;
    float depth = 0.68 * belly * smoothstep(40.0, 110.0, belly);
    float below = -lq.y - uCraft.w;
    float wy = smoothstep(-4.0, 6.0, below) * (1.0 - smoothstep(depth * 0.7, depth, below));
    float nearest = 1e4;
    float outer = 0.0;
    for (int k = 0; k < ${q}; k++) {
      if (float(k) >= uJetN) break;
      nearest = min(nearest, abs(lq.x - uJetX[k]));
      outer = max(outer, abs(uJetX[k]));
    }
    float wx = uGap.x > 1.0 ? smoothstep(uGap.x * 0.22, uGap.x * 0.4, nearest) * (1.0 - smoothstep(outer - uGap.x * 0.1, outer, abs(lq.x))) : 0.0;
    val.x *= exp(-uGap.y * wx * wy * uDt);
  }
  val.x = max(val.x - uFloor * uDt, 0.0);
  vec2 p = vUv * uWorld;
  for (int i = 0; i < ${q}; i++) {
    vec4 jb = uJetB[i];
    if (jb.w <= 0.0) continue;
    vec4 ja = uJetA[i];
    vec2 rel = p - ja.xy;
    float along = dot(rel, ja.zw);
    float across = dot(rel, vec2(-ja.w, ja.z));
    vec2 off = rel - ja.zw * clamp(along, 0.0, 6.0);
    float wn = exp(-dot(off, off) / (jb.y * jb.y)) * smoothstep(-jb.y, 0.0, along);
    float pulse = 0.6 + 0.8 * noise(vec2(uTime * 6.0 + float(i) * 13.1, along * 0.06 + float(i)));
    val.x += uRate.x * jb.w * wn * pulse * uDt;
    val.y += uRate.y * jb.w * wn * uDt;
    float reach = ja.w < -0.2 ? ja.y / -ja.w : 1e4;
    float sN = clamp(along / max(reach, 1.0), 0.0, 1.0);
    across -= uJetBend[i] * sN * sN;
    float R = uCol.y + uCol.x * clamp(along, 0.0, reach);
    float wc = exp(-across * across / (R * R)) * smoothstep(0.45, 0.8, sN) * (1.0 - step(reach + 2.0, along));
    float grain = 0.45 + 1.1 * noise(vec2(across * 0.12 + float(i) * 3.0, along * 0.05 - uTime * 9.0));
    val.x += uRate.w * jb.w * wc * grain * uDt;
    val.y += uRate.y * 0.25 * jb.w * wc * uDt;
    if (reach < 1e3) {
      float gx = ja.x + ja.z * reach - ja.w * uJetBend[i];
      float near = exp(-reach / uKick.x);
      float spread = uKick.y + reach * 0.25;
      float kx = (p.x - gx) / spread;
      float ky = p.y / uKick.z;
      float k = exp(-kx * kx - ky * ky);
      float g2 = 0.5 + noise(vec2(p.x * 0.08, uTime * 4.0 + float(i) * 9.0));
      val.x += uRate.z * jb.w * near * k * g2 * uDt;
      val.y += uRate.y * 0.4 * jb.w * near * k * uDt;
    }
  }
  if (!(val.x < 1e3 && val.y < 1e3 && val.x >= 0.0 && val.y >= 0.0)) val = vec2(0.0);
  outColor = vec4(val, 0.0, 1.0);
}`,Rt=`${oe}
uniform sampler2D uDye;
uniform vec2 uWorld;
uniform vec2 uDyeSize;
uniform float uTime;
uniform float uLightTheme;
uniform vec3 uSmoke;
uniform vec3 uShade;
uniform vec3 uThrust;
uniform vec4 uLook;
uniform vec4 uLook2;
uniform vec4 uLook3;
uniform vec4 uCol;
uniform float uGamma;
uniform float uTone;
uniform vec3 uLight2;
uniform float uThreshold;
uniform float uScale;
uniform vec4 uCraft;
uniform vec4 uCraftMotion;
${Ge}
${Ke}
float dens(vec2 p, float lod) {
  return textureLod(uDye, p / uWorld, lod).x;
}
float hash1(float n) {
  return fract(sin(n * 127.1) * 43758.5453);
}
float fbm2(vec2 p) {
  return noise(p) * 0.65 + noise(p * 2.13 + 17.0) * 0.35;
}
float flowNoise(float q, float xn, float t, float id, float rate) {
  float c = t / 0.7;
  float f1 = fract(c);
  float f2 = fract(c + 0.5);
  float k1 = floor(c);
  float k2 = floor(c + 0.5);
  float n1 = fbm2(vec2(q - f1 * 0.7 * rate + hash1(k1 + id * 7.0) * 41.0, xn * 1.15 + id * 3.7));
  float n2 = fbm2(vec2(q - f2 * 0.7 * rate + hash1(k2 + id * 7.0 + 0.5) * 41.0, xn * 1.15 + id * 3.7 + 11.0));
  float w1 = 1.0 - abs(2.0 * f1 - 1.0);
  float w2 = 1.0 - w1;
  return 0.5 + (n1 * w1 + n2 * w2 - 0.5) / sqrt(w1 * w1 + w2 * w2);
}
float column(vec2 p, vec4 a, float str, float id, float t, float bend, out float xn, out float s) {
  vec2 rel = p - a.xy;
  s = dot(rel, a.zw);
  float x = dot(rel, vec2(-a.w, a.z));
  float S = a.w < -0.2 ? a.y / -a.w : 1e4;
  float bn = clamp(s / max(S, 1.0), 0.0, 1.0);
  x -= bend * bn * bn;
  xn = 0.0;
  if (s < -4.0 || s > S + 6.0) return 0.0;
  float sc = clamp(s, 0.0, S);
  float R = uCol.y + uCol.x * sc;
  float flare = smoothstep(S - 32.0 * uScale, S + 2.0, sc);
  R *= 1.0 + 1.3 * flare * flare;
  xn = x / R;
  if (abs(xn) > 3.2) return 0.0;
  float q = log(1.0 + 0.22 * sc / (9.0 * uScale)) / 0.22;
  float lam = 9.0 * uScale + 0.22 * sc;
  float U = uCol.w * sqrt(str) * sqrt(uCol.y / R);
  float n = flowNoise(q, xn, t, id, U / lam);
  float amp = 0.12 + 0.5 * smoothstep(4.0, 70.0, sc);
  float u = abs(xn) * (1.0 - amp * (n - 0.5) * 1.8);
  float prof = exp(-u * u * 1.7);
  float dil = pow(uCol.y / R, 0.5);
  float onset = smoothstep(2.0 * uScale, 16.0 * uScale, s);
  float tail = 1.0 - smoothstep(S - 2.0, S + 6.0, s);
  return uCol.z * str * prof * dil * onset * tail * (0.7 + 0.6 * n);
}
float shape(vec2 p, float lod) {
  return log(1.0 + 3.0 * dens(p, lod));
}
void main() {
  vec2 p = vUv * uWorld;
  float texel = uWorld.x / uDyeSize.x;
  float D = textureLod(uDye, vUv, uLook.w).x;
  float heat = textureLod(uDye, vUv, 0.5).y;

  float e = uLook3.x;
  float lodN = max(log2(e / texel), 0.0) + uLook3.y;
  vec2 g = vec2(shape(p + vec2(e, 0.0), lodN) - shape(p - vec2(e, 0.0), lodN), shape(p + vec2(0.0, e), lodN) - shape(p - vec2(0.0, e), lodN)) / (2.0 * e);
  float e2 = e * 3.0;
  float lodB = lodN + 1.6;
  vec2 g2 = vec2(shape(p + vec2(e2, 0.0), lodB) - shape(p - vec2(e2, 0.0), lodB), shape(p + vec2(0.0, e2), lodB) - shape(p - vec2(0.0, e2), lodB)) / (2.0 * e2);
  vec3 nS = normalize(vec3(-(g * uLook3.z + g2 * uLook3.w) * uLook.y, 1.0));

  float colD = 0.0;
  vec2 colN = vec2(0.0);
  float colHot = 0.0;
  float colNear = 0.0;
  for (int i = 0; i < ${q}; i++) {
    vec4 jb = uJetB[i];
    if (jb.w <= 0.0) continue;
    vec4 ja = uJetA[i];
    float xn;
    float sa;
    float cd = column(p, ja, min(jb.w, 1.6), float(i), uTime, uJetBend[i], xn, sa);
    colD += cd;
    colN += vec2(-ja.w, ja.z) * clamp(xn, -1.6, 1.6) * cd;
    colHot += cd * exp(-max(sa, 0.0) / 45.0);
    colNear += cd * exp(-max(sa, 0.0) / 16.0);
  }
  float Dt = D + colD;
  float alpha = 1.0 - exp(-uLook.x * pow(max(D - uThreshold, 0.0) + colD, uGamma));
  vec2 cn = colD > 1e-5 ? colN / colD : vec2(0.0);
  vec3 nC = normalize(vec3(cn * 0.85, sqrt(max(1.0 - dot(cn, cn) * 0.72, 0.08))));
  float wC = colD / max(Dt, 1e-5);
  vec3 n = normalize(mix(nS, nC, wC));
  vec3 L = normalize(vec3(-0.38, 0.6, 0.72));
  float diff = clamp((dot(n, L) + uLook2.z) / (1.0 + uLook2.z), 0.0, 1.0);

  vec2 ld = normalize(L.xy);
  float tau = 0.0;
  float dist = 2.0;
  float stepLen = 3.0;
  for (int i = 0; i < 9; i++) {
    float lod = max(log2(stepLen / texel), 0.0);
    tau += dens(p + ld * dist, lod) * stepLen;
    dist += stepLen;
    stepLen *= 1.4;
  }
  float sun = mix(exp(-uLook.z * tau), 1.0, wC * 0.6);
  float ao = mix(exp(-uLook2.w * dens(p, 4.5)), 1.0, wC);

  vec3 amb = vec3(0.84, 0.88, 1.0) * uLook2.x;
  vec3 key = vec3(1.0, 0.985, 0.96) * uLook2.y;
  vec3 lit = amb * ao + key * sun * diff;

  vec3 jl = vec3(0.0);
  vec3 core = vec3(0.0);
  for (int i = 0; i < ${q}; i++) {
    vec4 jb = uJetB[i];
    if (jb.w <= 0.0) continue;
    vec4 ja = uJetA[i];
    vec2 rel = p - ja.xy;
    float along = dot(rel, ja.zw);
    float across = dot(rel, vec2(-ja.w, ja.z));
    float str = min(jb.w, 1.6);
    float flick = 0.9 + 0.2 * noise(vec2(uTime * 38.0, float(i) * 5.0));
    float len = (8.0 + 12.0 * str) * flick * uScale;
    float sN = along / len;
    float wid = 3.2 * uScale * (0.9 - 0.5 * clamp(sN, 0.0, 1.0)) + 0.3;
    float radial = exp(-across * across / (wid * wid));
    float axial = smoothstep(-0.12, 0.04, sN) * pow(clamp(1.0 - sN, 0.0, 1.0), 1.5);
    float c = radial * axial * str;
    core += mix(uThrust, vec3(1.0), smoothstep(0.25, 0.9, c)) * c * 1.3;
    float d = length(rel - ja.zw * clamp(along, 0.0, len));
    core += uThrust * str * (0.22 * exp(-d / (5.0 * uScale)) + 0.06 * exp(-d / (18.0 * uScale)));
    jl += uThrust * str * uLight2.x * (exp(-d / (30.0 * uScale)) + 0.45 * exp(-d / (100.0 * uScale)));
  }

  vec3 jlNear = jl * 0.35 + uThrust * colNear / max(Dt, 1e-4) * 0.9;
  jl += uThrust * colHot / max(Dt, 1e-4) * 0.9;
  if (uLightTheme > 0.5) {
    float shade = dot(lit + jl * 0.8, vec3(0.3333)) * uLight2.z;
    vec3 ink = mix(uShade, uSmoke, smoothstep(0.15, 1.2, shade));
    alpha = 1.0 - pow(1.0 - alpha, 1.25);
    ink = mix(ink, uThrust, clamp(dot(jlNear, vec3(0.3333)) * 0.5, 0.0, 0.3));
    float ca = clamp(max(core.r, max(core.g, core.b)) * 0.85, 0.0, 1.0);
    vec3 coreInk = mix(uThrust, vec3(1.0), 0.35 * smoothstep(0.7, 1.0, ca));
    vec3 lc = ink * alpha * (1.0 - ca) + coreInk * ca;
    float la = alpha + ca * (1.0 - alpha);
    outColor = vec4(lc, la);
    return;
  }
  vec3 smoke = uSmoke * (lit + jl) * uLight2.z;
  smoke = mix(smoke / (1.0 + 0.35 * max(smoke - 0.8, 0.0)), 1.0 - exp(-smoke * 1.35), uTone);
  vec3 emit = mix(uThrust, vec3(1.0), 0.5) * heat * heat * uLight2.y;
  vec3 col = (smoke + emit) * alpha + core;
  float a = clamp(max(alpha, max(col.r, max(col.g, col.b))), 0.0, 1.0);
  col = min(col, vec3(a));
  col += (hash(gl_FragCoord.xy + fract(uTime) * 61.0) - 0.5) / 255.0 * a;
  outColor = vec4(max(col, 0.0), a);
}`,Be={colSpread:.1,colR:3.6,colD:1.25,colU:420,splash:400,friction:5,disperse:.6,dispV:60,gap:10,wind:8,turb:350,turbScale:34,jetLight:.3,threshold:.035,blur:3,emit:0,exposure:1.3,tone:1,gamma:.6,kickNear:45,kickW:18,kickH:14,vort:6,spread:.1,floor:.02,keepD:.3,keepIdle:.45,rateN:0,rateH:6,rateK:20,rateC:3,buoy:330,lift:22,damp:.55,radius:6,speed:380,reach:.9,forceMax:240,alphaK:4,relief:9,shadow:.026,alphaLod:0,ambient:.58,key:.82,wrap:.35,ao:.35,normalE:3,normalLod:-.8,fine:.35,broad:.9,iters:28};function Dt({root:t,canvas:v,button:S,cursor:J,ramp:_,props:E}){const re=v.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"high-performance"}),ie=typeof window<"u"&&window.matchMedia?window.matchMedia("(prefers-reduced-motion: reduce)"):null,e={W:0,H:0,dpr:1,bw:0,bh:0,x:0,vx:0,y:-O,vy:0,th:0,w:0,fvx:0,fvy:0,thrust:[0,0,0,0],delay:[0,0,0,0],phase:"rest",pt:0,clock:0,seed:Math.random()*100,wind:1,alt:160,climbT:1.6,y0:0,vrPrev:0,hold:2.4,xRef:0,landX:0,boost:!1,contact:!0,placed:!1,track:null,back:null,flip:null,rampKey:"",rampGeo:null,strip:null,u:0,v:0,target:{x:0,y:0},pointer:{in:!1,x:0,y:0,type:"mouse"},off:{x:0,y:0},attached:!1,hover:!1,armed:!0,carry:!1,pressed:!1,press:null,drag:null,suppress:!1,lastC:null,lastTh:0,quiet:0,running:!1,last:0,raf:0,simTime:0,activity:0};let z=null;if(re&&(re.getExtension("EXT_color_buffer_float")||re.getExtension("EXT_color_buffer_half_float")))try{z=St(re)}catch{z=null}const f=()=>!!(ie&&ie.matches),H=()=>(Pe[E.current.size]||Pe.medium).k,V=()=>dt*H(),Te=()=>g(Math.round(ce(E.current.jets,2)),1,q),Y=()=>{const o=Te();if(o===1)return[0];const a=e.bw*(o===2?.3:.34);return Array.from({length:o},(s,n)=>a*(2*n/(o-1)-1))},Me=()=>{const o=Y();return o.length>1?[o[0],o[o.length-1]]:[-.3*e.bw,.3*e.bw]},$=()=>e.thrust[0]+e.thrust[1]+e.thrust[2]+e.thrust[3],De=()=>e.phase==="ignite"||e.phase==="climb"||e.phase==="hover"||e.phase==="descend"||e.phase==="drag",ge=()=>e.phase==="drive"||e.phase==="loop"||e.phase==="flip"||e.phase==="return",ne=()=>[e.bw/2+4,Math.max(e.bw/2+4,e.W-e.bw/2-4)],Q=()=>!!E.current.ramp,y=()=>{const o=V()+e.bh/2,a=`${e.W}|${e.H}|${e.bw}|${o}`;if(e.rampKey===a&&e.rampGeo)return e.rampGeo;const s=Math.max(e.H*.24,V()+e.bh+40),n=1/s,u=s*.4,l=s*Math.PI/2-u,d=(R,D)=>{const B=[[u,0,n],[l,n,n],[u,n,0],[R,0,0],[u,0,n],[l,n,n],[u,n,0],[D,0,0]],U={ss:[0],xs:[0],ys:[0],ps:[0],ks:[0]};let I=0,X=0,G=0,ue=0;return B.forEach(([fe,we,Ce])=>{const xe=Math.max(1,Math.round(fe/1.5)),he=fe/xe;for(let ve=0;ve<xe;ve+=1){const Ee=we+(Ce-we)*((ve+.5)/xe),Le=G+Ee*he/2;I+=Math.cos(Le)*he,X+=Math.sin(Le)*he,G+=Ee*he,ue+=he,U.ss.push(ue),U.xs.push(I),U.ys.push(X),U.ps.push(G),U.ks.push(we+(Ce-we)*((ve+1)/xe))}}),U},T=d(0,0),m=Math.max(0,e.H*.66-Math.max(...T.ys)),C=d(m,Math.max(48,e.W*.16)),k=g(s*.12,8,16),L=e.W-Math.max(18,e.W*.05)-k-Math.max(...C.xs),j=C.xs.map(R=>R+L),P=C.ss.length-1,x=C.ys.findIndex(R=>R>3),i=x<0?j[P]:j[x],M={...C,xs:j,r:s,T:k,x0:L,foot:i,S:C.ss[P],clear:Math.min(i,j[P])-12,ok:Math.max(...C.ys)+k<e.H-8};return e.rampKey=a,e.rampGeo=M,M},p=()=>{const[o,a]=ne();if(!Q())return g(e.W/2,o,a);const s=y();return g(Math.min(s.foot*.5,s.x0-90,s.clear-e.bw/2-40),o,a)},r=()=>({x:e.x,y:V()+e.bh/2+e.y+O}),h=()=>{const o=r(),a=Math.cos(e.th),s=Math.sin(e.th),n=E.current.thrusters?-(e.bh/2+V())+1:-(e.bh/2)+2;return Y().map(u=>({x:o.x+u*a-n*s,y:o.y+u*s+n*a,dx:s,dy:-a}))},b=()=>{const o=r();return{x:o.x,y:e.H-o.y}},F=(o,a,s,n,u,l,d)=>{const T=u[0]-l[0],m=d[0]-l[0],C=n[0]-u[0]+l[0]-d[0],k=u[1]-l[1],L=d[1]-l[1],j=n[1]-u[1]+l[1]-d[1],P=T*L-m*k||1e-6,x=(C*L-m*j)/P,i=(T*j-C*k)/P,M=u[0]-n[0]+x*u[0],R=d[0]-n[0]+i*d[0],D=u[1]-n[1]+x*u[1],B=d[1]-n[1]+i*d[1],U=n[0]-M*o/a,I=n[1]-D*o/a;return Math.abs(x)<1e-7&&Math.abs(i)<1e-7?`matrix(${[M/a,D/a,R/s,B/s,U,I].map(G=>G.toFixed(6)).join(",")})`:`matrix3d(${[M/a,D/a,0,x/a,R/s,B/s,0,i/s,0,0,1,0,U,I,0,1-x*o/a].map(G=>G.toFixed(6)).join(",")})`},A=()=>{e.strip&&(e.strip.wrap.remove(),e.strip.ink.remove(),e.strip=null,S.style.visibility="")},K=()=>{A();const o=e.track;if(!o)return;const a=o.geo,s=V()+e.bh/2,n=[0];for(let x=1;x<a.ss.length;x+=1){const i=(a.ks[x]+a.ks[x-1])/2;n.push(n[x-1]+(a.ss[x]-a.ss[x-1])*Math.max(1-i*s,.2))}const u=g(Math.round(e.bw/8),8,32),l=document.createElement("div");l.setAttribute("aria-hidden","true"),l.style.cssText="position:absolute;inset:0;z-index:1;pointer-events:none";const d=document.createElement("div");d.setAttribute("aria-hidden","true"),d.style.cssText="position:absolute;inset:0;z-index:2;pointer-events:none;will-change:transform";const T=Array.from(S.children),m=T[1],C=T.slice(2).map(x=>{const i=x.cloneNode(!0);return i.style.left="0px",i.style.top="0px",i.style.transformOrigin="0 0",l.appendChild(i),{el:i,x:x.offsetLeft,y:x.offsetTop+x.offsetHeight/2,k:1}}),k=[];for(let x=0;x<u;x+=1){const i=S.cloneNode(!0);i.removeAttribute("data-hover"),i.removeAttribute("data-pressed"),i.setAttribute("tabindex","-1"),i.setAttribute("inert",""),Array.from(i.children).slice(1).forEach(D=>{D.style.visibility="hidden"});const M=e.bw*x/u-(x?.75:2),R=e.bw*(x+1)/u+(x<u-1?.75:2);i.style.visibility="visible",i.style.transformOrigin="0 0",i.style.clipPath=`polygon(${M}px -2px, ${R}px -2px, ${R}px ${e.bh+2}px, ${M}px ${e.bh+2}px)`,l.appendChild(i),k.push(i)}const L=[],j=m&&m.textContent||"",P=document.createElement("canvas").getContext("2d");if(m&&P&&j.trim()&&!m.children.length){const x=getComputedStyle(m),i=`${x.fontStyle} ${x.fontWeight} ${x.fontSize} ${x.fontFamily}`;P.font=i;const M=Array.from(j),R=U=>P.measureText(M.slice(0,U).join("")).width,D=R(M.length)||1,B=m.offsetTop+m.offsetHeight/2;M.forEach((U,I)=>{const X=document.createElement("span");X.textContent=U,X.style.cssText=`position:absolute;left:0;top:0;white-space:pre;line-height:1;transform-origin:0 0;font:${i};color:${x.color}`,d.appendChild(X),L.push({el:X,x:m.offsetLeft+(R(I)+R(I+1))/2*(m.offsetWidth/D),y:B,k:.5})})}else if(m){const x=m.cloneNode(!0);x.style.position="absolute",x.style.left="0px",x.style.top="0px",x.style.transformOrigin="0 0",d.appendChild(x),L.push({el:x,x:m.offsetLeft+m.offsetWidth/2,y:m.offsetTop+m.offsetHeight/2,k:0})}t.appendChild(l),t.appendChild(d),S.style.visibility="hidden",e.strip={wrap:l,ink:d,parts:k,n:u,sn:n,pods:C,items:L}},pe=()=>{const o=e.strip,a=e.track;if(!o||!a)return;const s=a.geo,n=s.ss[s.ss.length-1],u=o.sn[o.sn.length-1],l=(i,M,R)=>{let D=0,B=i.length-1;for(;B-D>1;){const U=D+B>>1;i[U]<=R?D=U:B=U}return M[D]+(M[B]-M[D])*((R-i[D])/(i[B]-i[D]))},d=i=>i<=0?i:i>=n?u+i-n:l(s.ss,o.sn,i),T=i=>i<=0?i:i>=u?n+i-u:l(o.sn,s.ss,i),m=d(e.u),C=V(),k=(i,M)=>{const[R,D,B]=Ue(s,T(m+i-e.bw/2)),U=C+e.bh-M;return[R-Math.sin(B)*U,e.H-D-Math.cos(B)*U,B]},L=(i,M,R,D)=>{i.style.transform=`translate(${M.toFixed(2)}px, ${R.toFixed(2)}px) rotate(${(-D).toFixed(4)}rad) translate(-50%, -50%)`},j=e.bw/o.n,P=[],x=[];for(let i=0;i<=o.n;i+=1)P.push(k(i*j,0)),x.push(k(i*j,e.bh));o.parts.forEach((i,M)=>{i.style.transform=F(M*j,j,e.bh,P[M],P[M+1],x[M+1],x[M])}),o.pods.forEach(i=>{const[M,R,D]=k(i.x,i.y);L(i.el,M,R,D)}),o.items.forEach(i=>{const[M,R,D]=k(i.x,i.y),[B,U,I]=k(e.bw/2,i.y),X=i.x-e.bw/2,G=B+Math.cos(I)*X,ue=U-Math.sin(I)*X;L(i.el,G+(M-G)*i.k,ue+(R-ue)*i.k,I+(D-I)*i.k)})},le=()=>{e.strip&&pe();const o=r(),a=o.x-e.bw/2,s=e.H-o.y-e.bh/2;S.style.transform=`translate3d(${a.toFixed(2)}px, ${s.toFixed(2)}px, 0) rotate(${(-e.th).toFixed(5)}rad)`,t.style.setProperty("--fly-thrust",g($()*.9,0,1.2).toFixed(3))},Se=()=>{if(!_)return;const o=y(),a=_.querySelectorAll("path"),s=a[0],n=a[1],u=d=>d.toFixed(1),l=d=>{const T=[];for(let C=0;C<o.ss.length;C+=2){const k=o.ps[C];T.push(`${u(o.xs[C]+Math.sin(k)*d)} ${u(e.H-o.ys[C]+Math.cos(k)*d)}`)}const m=o.ps[o.ss.length-1];return T.push(`${u(o.xs[o.ss.length-1]+Math.sin(m)*d)} ${u(e.H-o.ys[o.ss.length-1]+Math.cos(m)*d)}`),`M ${T.join(" L ")}`};_.setAttribute("viewBox",`0 0 ${u(e.W)} ${u(e.H)}`),_.style.visibility=o.ok?"":"hidden",s&&(s.setAttribute("d",l(o.T/2)),s.setAttribute("stroke-width",u(o.T))),n&&n.setAttribute("d",l(.75))},ze=o=>{const a=new Float32Array(q*4),s=new Float32Array(q*4),n=[0,0,0,0],u=o.length,l=Be,d=H();return o.forEach((T,m)=>{const C=g(e.thrust[m]*u,0,2),k=T.dy<-.2?T.y/-T.dy:l.forceMax;a.set([T.x,T.y,T.dx,T.dy],m*4),s.set([l.speed*Math.sqrt(C),l.radius*d,Math.min(l.forceMax,k*l.reach),C>.004?C:0],m*4);const L=e.fvx*-T.dy+e.fvy*T.dx;n[m]=g(-L*.22,-.55*k,.55*k)}),{a,b:s,bend:n}},ye=o=>{if(!z)return;const a=E.current,s=h(),n=ze(s),u=r(),l=Y(),d=H(),T=[u.x,u.y,e.bw/2,e.bh/2],m=[e.vx,e.vy,e.th,e.w],C=(1-me((Math.abs(e.fvx)-40)/100))*(1-me((Math.abs(e.th)-.1)/.2))*(ge()?0:1);o>0&&(e.simTime+=o,z.step(o,{jets:n,craft:T,motion:m,calm:C,scale:d,activity:e.activity,jetX:[0,1,2,3].map(L=>L<l.length?l[L]:0),jetN:l.length,spacing:l.length>1?l[1]-l[0]:0,wind:e.wind*Be.wind,time:e.simTime,smoke:g(ce(a.smoke,1),0,3),turbulence:g(ce(a.turbulence,1),0,3)}));const k=ct(a.smokeColor);z.render(v.width,v.height,{jets:n,craft:T,motion:m,scale:d,activity:e.activity,time:e.simTime,light:a.theme==="light",smokeColor:k,shadeColor:k.map((L,j)=>L*.74+[0,.012,.045][j]),thrustColor:ct(a.thrustColor)})},be=()=>{const o=t.getBoundingClientRect(),a=e.W;if(e.W=Math.max(1,o.width),e.H=Math.max(1,o.height),e.bw=S.offsetWidth,e.bh=S.offsetHeight,e.placed?a>0&&a!==e.W&&(e.x*=e.W/a):(e.x=p(),e.placed=!0),!ge()){const[u,l]=ne();e.x=g(e.x,u,l)}e.dpr=Math.min(window.devicePixelRatio||1,2);const s=Math.round(e.W*e.dpr),n=Math.round(e.H*e.dpr);(v.width!==s||v.height!==n)&&(v.width=s,v.height=n),z&&z.resize(e.W,e.H),Se(),t.dataset.ready="",le(),e.running||ye(0)},je=(o,a,s=0)=>{const n=b(),u=e.th,l=o-n.x,d=a-n.y,T=l*Math.cos(u)-d*Math.sin(u),m=l*Math.sin(u)+d*Math.cos(u);return Math.abs(T)<=e.bw/2+2+s&&m>=-e.bh/2-2-s&&m<=e.bh/2+V()+s},ae=()=>{e.pt=0,e.armed=!1,e.seed=Math.random()*100,e.wind=Math.random()<.5?-1-Math.random():1+Math.random(),e.vrPrev=0,e.quiet=0,e.boost=!1},de=()=>{if(e.phase!=="rest"||f())return!1;const o=E.current;ae(),e.phase="ignite",e.delay=e.delay.map(()=>Math.random()*.07);const a=e.H-e.bh-V()-30-O;return e.alt=g(e.y+ce(o.altitude,170),e.y+24,Math.max(e.y+24,a)),e.climbT=1.15+(e.alt-e.y)/420,e.hold=Math.max(0,ce(o.hoverTime,2.4)),e.xRef=e.x,Ie(),!0},Ue=(o,a)=>{if(a<=0)return[o.x0+a,0,0,0];let s=0,n=o.ss.length-1;if(a>=o.ss[n]){const l=o.ps[n];return[o.xs[n]+Math.cos(l)*(a-o.ss[n]),o.ys[n]+Math.sin(l)*(a-o.ss[n]),l,0]}for(;n-s>1;){const l=s+n>>1;o.ss[l]<=a?s=l:n=l}const u=(a-o.ss[s])/(o.ss[n]-o.ss[s]);return[o.xs,o.ys,o.ps,o.ks].map(l=>l[s]+(l[n]-l[s])*u)},Z=(o,a)=>{const[s,n,u,l]=Ue(o.geo,a);return{x:s-Math.sin(u)*o.base,cy:n+Math.cos(u)*o.base,th:u,bend:l*o.base}},Ae=()=>{if(e.phase!=="rest"||f()||!Q())return!1;const o=y(),a=o.x0-e.x;if(a<60||!o.ok)return de();ae();const s=V()+e.bh/2,n=Math.max(...o.ys)-2*s,u=Math.sqrt(2*He*n+2.2*He*(o.r-s));return e.track={geo:o,base:s,v0:u,acc:u*u/(2*a)},e.phase="drive",e.u=-a,e.v=0,e.thrust=[0,0,0,0],K(),Ie(),!0},Oe=o=>{const[a,s]=ne();let n=e.x+o;Q()&&(n=Math.min(n,y().clear-e.bw/2)),e.landX=g(n,a,s)},ut=o=>{const a=E.current,s=g(ce(a.wobble,1),0,3);if(e.pt+=o,e.clock+=o,e.phase==="return"){const c=e.back,w=Math.min(e.pt/c.time,1);e.x=c.from+(c.to-c.from)*rt(w),e.vx=(c.to-c.from)*nt(w)/c.time,e.y=-O,e.vy=0,e.th=0,e.w=0,w>=1&&(e.phase="rest",e.pt=0,e.vx=0);return}if(e.phase==="drive"||e.phase==="loop"){const c=e.track,w=Z(c,e.u);e.phase==="drive"?e.v=Math.min(c.v0,e.v+c.acc*o):e.v=Math.sqrt(Math.max(c.v0*c.v0-2*He*(w.cy-c.base),.2*c.v0*c.v0)),e.u+=e.v*o/Math.max(1-w.bend,.25),e.phase==="drive"&&e.u>=0&&(e.phase="loop");const N=Z(c,e.u);e.vx=(N.x-w.x)/o,e.vy=(N.cy-w.cy)/o,e.w=(N.th-w.th)/o,e.x=N.x,e.y=N.cy-V()-e.bh/2-O,e.th=N.th,e.thrust=e.thrust.map(ee=>ee*Math.exp(-o/.1)),e.phase==="loop"&&e.u>=c.geo.S&&(A(),e.phase="flip",e.pt=0,e.flip={th:e.th,w:e.w});return}const n=(e.bw*e.bw+e.bh*e.bh)/12,u=Math.max(Math.cos(e.th),.5);let l=0,d=!1,T=e.xRef,m=3,C=3.6,k=null;if(e.phase==="flip"){const c=Math.min(e.pt/Xe,1),w=e.flip,N=Math.PI*2;k={th:(2*c*c*c-3*c*c+1)*w.th+(c*c*c-2*c*c+c)*Xe*w.w+(3*c*c-2*c*c*c)*N,w:(6*c*c-6*c)*(w.th-N)/Xe+(3*c*c-4*c+1)*w.w},l=2.4*me((Math.cos(k.th)-.8)/.15);const ee=e.y+O<e.bh*.6;(c>=1||ee)&&(k=null,e.th-=Math.PI*2*Math.round(e.th/(Math.PI*2)),e.phase="descend",e.pt=0,e.boost=!0,e.vrPrev=e.vy,Oe(e.vx*Math.abs(e.vx)/700))}if(e.phase==="ignite"&&(l=.9*me(e.pt/.5),e.pt>=.5&&(e.phase="climb",e.pt=0,e.y0=e.y)),e.phase==="climb"){const c=e.pt/e.climbT,w=e.alt-e.y0,N=e.y0+w*rt(c),ee=w*nt(c)/e.climbT,ke=w*xt(c)/(e.climbT*e.climbT);l=(W+ke+30*(N-e.y)+8*(ee-e.vy))/(W*u),d=!0,c>=1&&(e.phase="hover",e.pt=0)}else if(e.phase==="hover"){const c=e.clock*.8,w=e.alt+3.5*s*Fe(c,e.seed),N=3.5*s*.8*vt(c,e.seed);l=(W+30*(w-e.y)+8*(N-e.vy))/(W*u),d=!0,e.pt>=e.hold&&(e.phase="descend",e.pt=0,e.vrPrev=0,Oe(0))}else if(e.phase==="drag"){const c=e.target.y-V()-e.bh/2-O;l=(W+34*(c-e.y)-10*e.vy)/(W*u),d=!0}else if(e.phase==="descend"){T=e.landX,m=e.boost?5:4,C=e.boost?4.6:4.2;const c=170,w=32,N=e.boost?me((Math.abs(e.landX-e.x)-20)/40):me((Math.abs(e.landX-e.x)-3)/23),ee=Math.max(e.y+O,0),ke=(w+(c-w)*(1-Math.exp(-ee/52)))*(1-(e.boost?.45:.88)*N),Je=e.boost?c*3:c*me(e.pt/.9)+1,Re=-Math.min(ke,Je),$e=g((Re-e.vrPrev)/Math.max(o,1e-4),-600,600);e.vrPrev=Re,l=(W+$e+(e.boost?9:7)*(Re-e.vy))/(W*u),d=!0,e.contact&&e.pt>.3&&(e.phase="landed",e.pt=0,e.boost=!1)}else if(e.phase==="landed"&&(l=0,e.pt>.6&&$()<.03)){const c=Q()&&e.track?p():e.x;e.phase=Math.abs(c-e.x)>6?"return":"rest",e.pt=0,e.thrust=[0,0,0,0],e.vy=0,e.w=0,e.vx=0,e.track=null,e.back={from:e.x,to:c,time:g(Math.abs(c-e.x)/200,.7,1.8)}}l=Number.isFinite(l)?g(l,0,e.boost||e.phase==="flip"?2.6:1.9):1;const L=Y(),j=L.length,P=L.reduce((c,w)=>c+w*w,0),x=e.phase==="drag"?g(100*(e.target.x-e.x)-17*e.vx,-2400,2400):0;let i=0;if(d){const c=.8*s*Fe(e.clock*1.7,e.seed+3),w=e.phase==="drag"?x*.75:m*(T-e.x)-C*e.vx,N=e.boost?.45:.32,ee=g(-Math.atan2(w,W),-N,N);i=-81*(e.th-ee)-14*e.w-c}const M=(e.boost||e.phase==="flip"?2.6:2.4)/j,R=(c,w)=>c+(w-c)*(1-Math.exp(-o/(w>c?.08:.17))),D=P>1?i*n/(W*P):0,B=Math.abs(D)*Math.max(0,...L.map(Math.abs)),U=Math.min(l/j,Math.max(M-B,M*.5));let I=0;for(let c=0;c<q;c+=1){let w=0;c<j&&(w=g(U+D*L[c],0,M),e.phase==="ignite"&&e.pt<e.delay[c]&&(w=0)),e.thrust[c]=R(e.thrust[c],w),c<j&&(I+=e.thrust[c]*L[c])}const X=$()*W;let G=e.phase==="drag"?x:-X*Math.sin(e.th)-.8*e.vx,ue=X*Math.cos(e.th)-W-.3*e.vy,fe=e.phase==="flip"?0:I*W/n-1.2*e.w;d&&(e.phase!=="drag"&&(G+=12*s*Fe(e.clock*.7,e.seed+7)),fe+=.9*s*Fe(e.clock*2.3,e.seed+11),P<1&&(fe+=i),Math.abs(e.th)>.35&&(fe-=(e.th-Math.sign(e.th)*.35)*160));const we=r(),Ce=Math.cos(e.th),xe=Math.sin(e.th),he=-(e.bh/2+V());let ve=!1;e.phase!=="flip"&&Me().forEach(c=>{const w=c*Ce-he*xe,N=c*xe+he*Ce,ee=we.y+N,ke=O-ee;if(ke>0){ve=!0;const Je=e.vy+e.w*w,Re=e.vx-e.w*N,$e=Math.max(0,it*ke-pt*Je),at=-10*Re;ue+=$e,G+=at,fe+=(w*$e-N*at)/n}}),e.contact=ve,e.vx=g(e.vx+G*o,-1500,1500),e.vy=g(e.vy+ue*o,-1500,1500),e.w=g(e.w+fe*o,-14,14),e.x+=e.vx*o,e.y+=e.vy*o,e.th+=e.w*o,k&&(e.th=k.th,e.w=k.w),e.phase!=="flip"&&Math.abs(e.th)>st&&(e.th=Math.sign(e.th)*st,e.w*e.th>0&&(e.w=0));const[Ee,Le]=ne();(e.x<Ee||e.x>Le)&&(e.x=g(e.x,Ee,Le),e.vx=0),e.y+O<-40&&(e.y=-O,e.vy=0),Number.isFinite(e.y+e.x+e.th+e.vy+e.vx+e.w+$())||(Object.assign(e,{x:e.W/2,vx:0,y:-O,vy:0,th:0,w:0,thrust:[0,0,0,0],phase:"rest"}),e.drag=null)},Ve=o=>{const a=E.current,s=e.pointer,n=b();if(e.attached&&!e.drag&&e.lastC){const m=s.x+e.off.x,C=s.y+e.off.y,k=-(e.th-e.lastTh),L=m-e.lastC.x,j=C-e.lastC.y,P=n.x+L*Math.cos(k)-j*Math.sin(k),x=n.y+L*Math.sin(k)+j*Math.cos(k);e.off.x+=P-m,e.off.y+=x-C}e.lastC=n,e.lastTh=e.th;const u=s.x+e.off.x,l=s.y+e.off.y,d=s.in&&je(u,l,e.attached||e.drag?10:0);if(d!==e.hover&&(e.hover=d,d?S.dataset.hover="":delete S.dataset.hover),!d&&!e.drag&&(e.attached=!1,e.phase==="rest"&&(e.armed=!0)),d&&e.armed&&e.phase==="rest"&&s.type==="mouse"&&a.trigger!=="click"&&!Q()&&de()&&(e.attached=!!a.carryCursor),e.phase==="rest"&&Math.abs(e.off.x)+Math.abs(e.off.y)<12){const m=Math.exp(-o*6);e.off.x*=m,e.off.y*=m}Math.abs(e.off.x)+Math.abs(e.off.y)<.3&&(!e.attached||e.phase==="rest")&&(e.off.x=0,e.off.y=0,e.phase==="rest"&&(e.attached=!1));const T=!!a.carryCursor&&s.in&&s.type==="mouse"&&(e.attached||!!e.drag||e.off.x!==0||e.off.y!==0);T!==e.carry&&(e.carry=T,T?t.dataset.carry="":delete t.dataset.carry),T&&J&&(J.style.transform=`translate3d(${(u-1.8).toFixed(2)}px, ${(l-1.75).toFixed(2)}px, 0)`)},Ye=o=>{e.raf=0;const a=e.last?g((o-e.last)/1e3,0,1/30):1/60;if(e.last=o,a>0){if(e.phase!=="rest")for(let d=0;d<6;d+=1)ut(a/6);const s=1-Math.exp(-a/.12);e.fvx+=(e.vx-e.fvx)*s,e.fvy+=(e.vy-e.fvy)*s,Ve(a),le(),ye(a);const n=$();e.quiet=n>.01||e.phase!=="rest"?0:e.quiet+a;const u=n>.05?1:0;e.activity+=(u-e.activity)*(1-Math.exp(-a/(u?.25:1.6)))}e.phase!=="rest"||e.quiet<7||e.carry?e.raf=requestAnimationFrame(Ye):(e.running=!1,e.last=0,z&&z.clear(),ye(0))},Ie=()=>{e.raf||(e.running=!0,e.raf=requestAnimationFrame(Ye))},Qe=o=>{const a=t.getBoundingClientRect();return{x:o.clientX-a.left,y:o.clientY-a.top}},We=()=>{const o=e.pointer,a=o.type==="mouse";return{x:o.x+(a?e.off.x:0),y:o.y+(a?e.off.y:0)}},Ze=()=>{if(!e.drag)return;const o=We(),[a,s]=ne(),n=V()+e.bh/2;e.target.x=g(o.x-e.drag.gx,a,s),e.target.y=g(e.H-(o.y-e.drag.gy),n,Math.max(n,e.H-e.bh/2-6))},ft=o=>{const a=We(),s=b();e.drag={gx:a.x-s.x,gy:a.y-s.y},e.phase="drag",e.pt=0,e.attached=!1,e.pressed=!1,e.suppress=!0,e.boost=!1,delete S.dataset.pressed,t.dataset.dragging="";try{t.setPointerCapture(o.pointerId)}catch{}Ze()},ht=o=>{e.drag=null,e.press=null,delete t.dataset.dragging;try{t.releasePointerCapture(o.pointerId)}catch{}e.phase="hover",e.pt=0,e.alt=e.y;const[a,s]=ne();e.xRef=g(e.x+e.vx*.3,a,s),e.hold=Math.min(Math.max(0,ce(E.current.hoverTime,2.4)),.9)},Ne=o=>{const a=Qe(o),s=e.pointer;if(s.in&&!e.attached&&!e.drag&&(e.off.x||e.off.y)){const n=Math.exp(-Math.hypot(a.x-s.x,a.y-s.y)/110);e.off.x*=n,e.off.y*=n}s.x=a.x,s.y=a.y,s.in=!0,s.type=o.pointerType||"mouse",e.press&&!e.drag&&De()&&Math.hypot(a.x-e.press.x,a.y-e.press.y)>4&&ft(o),e.drag&&Ze(),Ve(0),(e.carry||e.phase!=="rest")&&Ie()},et=()=>{e.drag||(e.pointer.in=!1,e.attached=!1,e.off.x=0,e.off.y=0,Ve(0))},tt=o=>{const a=Qe(o),s=e.pointer;s.x=a.x,s.y=a.y,s.in=!0,s.type=o.pointerType||"mouse",e.suppress=!1;const n=We();je(n.x,n.y,e.attached?10:0)&&(s.type!=="mouse"&&e.phase==="rest"&&E.current.trigger!=="click"&&!Q()&&de(),e.press={x:a.x,y:a.y},e.carry&&s.type==="mouse"&&(e.pressed=!0,S.dataset.pressed=""))},_e=o=>{if(e.drag){ht(o);return}e.press=null,e.pressed&&(e.pressed=!1,delete S.dataset.pressed,e.carry&&e.hover&&(e.phase==="rest"&&Q()?Ae():E.current.trigger==="click"&&de()&&(e.attached=!!E.current.carryCursor),E.current.onClick&&E.current.onClick(o)))},ot=o=>{if(e.suppress){e.suppress=!1,o.stopPropagation(),o.preventDefault();return}if(e.phase==="rest"){if(Q()){Ae();return}de()&&e.pointer.type==="mouse"&&e.pointer.in&&e.hover&&(e.attached=!!E.current.carryCursor)}};t.addEventListener("pointermove",Ne),t.addEventListener("pointerenter",Ne),t.addEventListener("pointerleave",et),t.addEventListener("pointerdown",tt),t.addEventListener("pointerup",_e),t.addEventListener("pointercancel",_e),S.addEventListener("click",ot);const qe=new ResizeObserver(be);return qe.observe(t),qe.observe(S),be(),{refresh:be,rehome(){be(),e.phase==="rest"&&(e.x=p(),le(),e.running||ye(0))},destroy(){qe.disconnect(),A(),e.raf&&cancelAnimationFrame(e.raf),t.removeEventListener("pointermove",Ne),t.removeEventListener("pointerenter",Ne),t.removeEventListener("pointerleave",et),t.removeEventListener("pointerdown",tt),t.removeEventListener("pointerup",_e),t.removeEventListener("pointercancel",_e),S.removeEventListener("click",ot),z&&z.dispose()}}}function St(t){const v=(y,p)=>{const r=t.createShader(y);if(t.shaderSource(r,p),t.compileShader(r),!t.getShaderParameter(r,t.COMPILE_STATUS)){const h=t.getShaderInfoLog(r);throw t.deleteShader(r),new Error(h||"shader")}return r},S=v(t.VERTEX_SHADER,mt),J=[],_=y=>{const p=v(t.FRAGMENT_SHADER,y),r=t.createProgram();if(t.attachShader(r,S),t.attachShader(r,p),t.linkProgram(r),!t.getProgramParameter(r,t.LINK_STATUS))throw new Error(t.getProgramInfoLog(r)||"program");t.deleteShader(p);const h={},b=t.getProgramParameter(r,t.ACTIVE_UNIFORMS);for(let A=0;A<b;A+=1){const K=t.getActiveUniform(r,A);h[K.name.replace(/\[0\]$/,"")]=t.getUniformLocation(r,K.name)}const F={p:r,u:h};return J.push(F),F},E={advect:_(yt),force:_(bt),curl:_(wt),vorticity:_(kt),divergence:_(Tt),pressure:_(Mt),gradient:_(gt),scale:_(Et),blur:_(Ct),dye:_(Lt),render:_(Rt)},re=t.createVertexArray(),ie=[],e=(y,p,r,h)=>{const b=t.createTexture();t.bindTexture(t.TEXTURE_2D,b);const F=h?Math.floor(Math.log2(Math.max(y,p)))+1:1;t.texStorage2D(t.TEXTURE_2D,F,r,y,p),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,h?t.LINEAR_MIPMAP_LINEAR:t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MAG_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_S,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_T,t.CLAMP_TO_EDGE);const A=t.createFramebuffer();t.bindFramebuffer(t.FRAMEBUFFER,A),t.framebufferTexture2D(t.FRAMEBUFFER,t.COLOR_ATTACHMENT0,t.TEXTURE_2D,b,0),t.viewport(0,0,y,p),t.clearColor(0,0,0,0),t.clear(t.COLOR_BUFFER_BIT);const K={tex:b,fbo:A,w:y,h:p,mips:h};return ie.push(K),K},z=(y,p,r,h)=>{const b={read:e(y,p,r,h),write:e(y,p,r,h)};return b.swap=()=>{const F=b.read;b.read=b.write,b.write=F},b};let f=null,H=[1,1];const V=()=>{ie.forEach(y=>{t.deleteTexture(y.tex),t.deleteFramebuffer(y.fbo)}),ie.length=0},Te=(y,p)=>{const r=Math.max(2,y/520,p/300),h=Math.max(16,Math.round(y/r)),b=Math.max(16,Math.round(p/r)),F=Math.max(16,Math.round(y/(r/2))),A=Math.max(16,Math.round(p/(r/2)));H=[y,p],!(f&&f.vw===h&&f.vh===b&&f.dw===F&&f.dh===A)&&(V(),f={vw:h,vh:b,dw:F,dh:A,velocity:z(h,b,t.RG16F,!1),pressure:z(h,b,t.R16F,!1),divergence:e(h,b,t.R16F,!1),curl:e(h,b,t.R16F,!1),dye:z(F,A,t.RG16F,!1),soft:e(F,A,t.RG16F,!0),temp:e(F,A,t.RG16F,!1)})};let Y=0;const Me=(y,p)=>{t.useProgram(y.p),Y=0,Object.entries(p).forEach(([r,h])=>{const b=y.u[r];b!=null&&(typeof h=="number"?t.uniform1f(b,h):"f1"in h?t.uniform1fv(b,h.f1):"tex"in h?(t.activeTexture(t.TEXTURE0+Y),t.bindTexture(t.TEXTURE_2D,h.tex),t.uniform1i(b,Y),Y+=1):h.length===2?t.uniform2fv(b,h):h.length===3?t.uniform3fv(b,h):t.uniform4fv(b,h))})},$=(y,p,r)=>{Me(y,p),r&&(t.bindFramebuffer(t.FRAMEBUFFER,r.fbo),t.viewport(0,0,r.w,r.h)),t.bindVertexArray(re),t.drawArrays(t.TRIANGLES,0,3)};return{step:(y,p)=>{if(!f)return;const r=Be;t.disable(t.BLEND);const h=[1/f.vw,1/f.vh];$(E.advect,{uVelocity:f.velocity.read,uSource:f.velocity.read,uWorld:H,uDt:y,uKeep:1},f.velocity.write),f.velocity.swap(),$(E.force,{uVelocity:f.velocity.read,uDye:f.soft,uWorld:H,uDt:y,uBuoyancy:r.buoy,uLift:r.lift,uDamping:r.damp,uSpread:r.spread,uSplash:r.splash,uFriction:r.friction,uWind:p.wind,uTurb:[r.turb*(.35+.65*p.activity),r.turbScale],uTime:p.time,uObstacle:p.calm,uKick:[r.kickNear*p.scale,r.kickW*p.scale,r.kickH*p.scale],uCraft:p.craft,uCraftMotion:p.motion,uJetA:p.jets.a,uJetB:p.jets.b,uJetBend:{f1:p.jets.bend}},f.velocity.write),f.velocity.swap(),$(E.curl,{uVelocity:f.velocity.read,uTexel:h},f.curl),$(E.vorticity,{uVelocity:f.velocity.read,uCurl:f.curl,uTexel:h,uStrength:r.vort*p.turbulence*(.4+.6*p.activity),uDt:y},f.velocity.write),f.velocity.swap(),$(E.divergence,{uVelocity:f.velocity.read,uTexel:h},f.divergence),$(E.scale,{uSource:f.pressure.read,uScale:.8},f.pressure.write),f.pressure.swap();for(let F=0;F<r.iters;F+=1)$(E.pressure,{uPressure:f.pressure.read,uDivergence:f.divergence,uTexel:h},f.pressure.write),f.pressure.swap();$(E.gradient,{uPressure:f.pressure.read,uVelocity:f.velocity.read,uTexel:h},f.velocity.write),f.velocity.swap(),$(E.dye,{uVelocity:f.velocity.read,uSource:f.dye.read,uWorld:H,uDt:y,uKeep:[Math.exp(-(r.keepD+r.keepIdle*(1-p.activity))*y),Math.exp(-1.6*y)],uRate:[r.rateN*p.smoke,r.rateH,r.rateK*p.smoke,r.rateC*p.smoke],uSpread:r.spread,uCol:[r.colSpread,r.colR*p.scale,r.colD,r.colU],uKick:[r.kickNear*p.scale,r.kickW*p.scale,r.kickH*p.scale],uDisperse:r.disperse,uDispV:r.dispV,uCraft:p.craft,uCraftMotion:p.motion,uGap:[p.spacing,r.gap*p.calm],uJetX:{f1:p.jetX},uJetN:p.jetN,uFloor:r.floor,uTime:p.time,uJetA:p.jets.a,uJetB:p.jets.b,uJetBend:{f1:p.jets.bend}},f.dye.write),f.dye.swap();const b=r.blur/2;$(E.blur,{uSource:f.dye.read,uStep:[b/f.dw,0]},f.temp),$(E.blur,{uSource:f.temp,uStep:[0,b/f.dh]},f.soft),t.bindTexture(t.TEXTURE_2D,f.soft.tex),t.generateMipmap(t.TEXTURE_2D)},render:(y,p,r)=>{if(!f)return;const h=Be;t.bindFramebuffer(t.FRAMEBUFFER,null),t.viewport(0,0,y,p),t.disable(t.BLEND),$(E.render,{uDye:f.soft,uWorld:H,uDyeSize:[f.dw,f.dh],uTime:r.time,uLightTheme:r.light?1:0,uSmoke:r.smokeColor,uShade:r.shadeColor,uThrust:r.thrustColor,uLook:[h.alphaK*(.6+.4*r.activity),h.relief,h.shadow,h.alphaLod],uLook2:[h.ambient,h.key,h.wrap,h.ao],uLook3:[h.normalE,h.normalLod,h.fine,h.broad],uCol:[h.colSpread,h.colR*r.scale,h.colD,h.colU],uScale:r.scale,uGamma:h.gamma,uTone:h.tone,uLight2:[h.jetLight,h.emit,h.exposure],uThreshold:h.threshold*(.3+.7*r.activity),uCraft:r.craft,uCraftMotion:r.motion,uJetA:r.jets.a,uJetB:r.jets.b,uJetBend:{f1:r.jets.bend}})},resize:Te,clear:()=>{f&&([f.velocity.read,f.velocity.write,f.pressure.read,f.pressure.write,f.dye.read,f.dye.write,f.soft,f.temp].forEach(y=>{t.bindFramebuffer(t.FRAMEBUFFER,y.fbo),t.clearColor(0,0,0,0),t.clear(t.COLOR_BUFFER_BIT)}),t.bindTexture(t.TEXTURE_2D,f.soft.tex),t.generateMipmap(t.TEXTURE_2D))},dispose:()=>{V(),J.forEach(y=>t.deleteProgram(y.p)),t.deleteShader(S),t.deleteVertexArray(re)}}}function At({children:t="Take off",onClick:v,theme:S="dark",size:J="medium",radius:_,altitude:E=170,hoverTime:re=2.4,jets:ie=2,thrusters:e=!0,trigger:z="hover",carryCursor:f=!0,ramp:H=!1,rampColor:V,smoke:Te=1,turbulence:Y=1,wobble:Me=1,thrustColor:$,smokeColor:De,buttonColor:ge,textColor:ne,className:Q="",style:y}){const p=se.useRef(null),r=se.useRef(null),h=se.useRef(null),b=se.useRef(null),F=se.useRef(null),A=se.useRef(null),K=se.useRef({}),pe=S==="light",le=Pe[J]||Pe.medium,Se=$||(pe?"#4f8cff":"#8ec5ff"),ze=De||(pe?"#e9ebf0":"#eef1f6"),ye=ge||(pe?"#18181b":"#27272a"),be=ne||(pe?"#fafafa":"#f5f5f5"),je=V||(pe?"#ececf0":"#25222b"),ae=g(Math.round(ce(ie,2)),1,q),de=ae===1?0:ae===2?.3:.34,Ue=e?Array.from({length:ae},(Z,Ae)=>ae===1?50:50+de*100*(2*Ae/(ae-1)-1)):[];return K.current={size:J,altitude:E,hoverTime:re,jets:ae,thrusters:!!e,trigger:z,carryCursor:f,ramp:!!H,smoke:Te,turbulence:Y,wobble:Me,thrustColor:Se,smokeColor:ze,theme:S,onClick:v},se.useEffect(()=>{if(!p.current||!r.current||!h.current)return;const Z=Dt({root:p.current,canvas:r.current,button:h.current,cursor:b.current,ramp:F.current,props:K});return A.current=Z,()=>{A.current=null,Z.destroy()}},[]),se.useEffect(()=>{A.current&&A.current.refresh()},[J,ae,e,_]),se.useEffect(()=>{A.current&&A.current.rehome()},[H]),te.jsxs("div",{ref:p,className:`flying-button ${Q}`.trim(),"data-theme":S,"data-trigger":H?"click":z,style:{"--fly-bg":ye,"--fly-ink":be,"--fly-glow":Se,"--fly-ramp":je,"--fly-h":`${le.h}px`,"--fly-px":`${le.px}px`,"--fly-fs":`${le.fs}px`,"--fly-scale":le.k,..._!=null?{"--fly-radius":`${ce(_,0)}px`}:{},...y},children:[te.jsxs("svg",{ref:F,className:"flying-button__ramp",style:H?void 0:{display:"none"},"aria-hidden":"true",children:[te.jsx("path",{className:"flying-button__ramp-body"}),te.jsx("path",{className:"flying-button__ramp-edge"})]}),te.jsx("canvas",{ref:r,className:"flying-button__smoke","aria-hidden":"true"}),te.jsxs("button",{ref:h,type:"button",className:"flying-button__craft",onClick:Z=>K.current.onClick&&K.current.onClick(Z),children:[te.jsx("span",{className:"flying-button__face","aria-hidden":"true"}),te.jsx("span",{className:"flying-button__label",children:t}),Ue.map(Z=>te.jsx("span",{className:"flying-button__pod",style:{left:`${Z}%`},"aria-hidden":"true"},Z))]}),te.jsx("svg",{ref:b,className:"flying-button__cursor",viewBox:"0 0 24 34","aria-hidden":"true",children:te.jsx("path",{d:"M2.2 2.1v24.6l6.1-5.9 4.1 9.6 4.4-1.9-4.1-9.4h8.6z",fill:"#0a0a0c",stroke:"#fff",strokeWidth:"1.9",strokeLinejoin:"round"})})]})}export{At as default};
