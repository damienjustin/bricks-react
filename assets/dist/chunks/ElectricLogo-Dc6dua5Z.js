import{r as te,j as Ke}from"./react-DrkDv-GI.js";import{R as Qe,M as Ve,P as Ze,a as et,T as He}from"./ogl-tz4nA_Zi.js";import"./helpers-CUz_VXi_.js";const Ie=`data:image/svg+xml;charset=utf-8,${encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64"><path d="M39 3 12 37h17l-4 24 27-34H35z" fill="#fff"/></svg>')}`,tt=560,B=4,ce=1e20,K=5,ue=3,ot=4e6,Pe=r=>{let n=String(r||"").replace("#","");n.length===3&&(n=n.replace(/./g,a=>a+a));const e=parseInt(n.slice(0,6),16);return Number.isNaN(e)?[1,1,1]:[(e>>16&255)/255,(e>>8&255)/255,(e&255)/255]},Ue=(r,n,e,a,u)=>{let t=0;e[0]=0,a[0]=-ce,a[1]=ce;for(let o=1;o<u;o++){let w=(r[o]+o*o-(r[e[t]]+e[t]*e[t]))/(2*o-2*e[t]);for(;w<=a[t];)t--,w=(r[o]+o*o-(r[e[t]]+e[t]*e[t]))/(2*o-2*e[t]);t++,e[t]=o,a[t]=w,a[t+1]=ce}t=0;for(let o=0;o<u;o++){for(;a[t+1]<o;)t++;n[o]=(o-e[t])*(o-e[t])+r[e[t]]}},qe=(r,n,e)=>{const a=Math.max(n,e),u=new Float64Array(a),t=new Float64Array(a),o=new Int32Array(a),w=new Float64Array(a+1);for(let s=0;s<n;s++){for(let c=0;c<e;c++)u[c]=r[c*n+s];Ue(u,t,o,w,e);for(let c=0;c<e;c++)r[c*n+s]=t[c]}for(let s=0;s<e;s++){for(let c=0;c<n;c++)u[c]=r[s*n+c];Ue(u,t,o,w,n);for(let c=0;c<n;c++)r[s*n+c]=t[c]}},Be=(r,n,e,a,u,t)=>{const o=1/(2*t+1);let w=0;for(let s=0;s<=t&&s<u;s++)w+=r[e+s*a];for(let s=0;s<u;s++)n[e+s*a]=w*o,s+t+1<u&&(w+=r[e+(s+t+1)*a]),s-t>=0&&(w-=r[e+(s-t)*a])},We=(r,n,e,a)=>{const u=new Float32Array(n*e);for(let t=0;t<3;t++){for(let o=0;o<e;o++)Be(r,u,o*n,1,n,a);for(let o=0;o<n;o++)Be(u,r,o,n,e,a)}},at=(r,n,e)=>{const a=new Float32Array(n*e);let u=0;for(let l=0;l<n*e;l++)r[l*4+3]<250&&u++;if(u>n*e*.01){for(let l=0;l<n*e;l++)a[l]=r[l*4+3]/255;return a}let t=0,o=0,w=0,s=0;const c=l=>{t+=r[l*4],o+=r[l*4+1],w+=r[l*4+2],s++};for(let l=0;l<n;l++)c(l),c((e-1)*n+l);for(let l=0;l<e;l++)c(l*n),c(l*n+n-1);t/=s,o/=s,w/=s;for(let l=0;l<n*e;l++){const T=Math.max(Math.abs(r[l*4]-t),Math.abs(r[l*4+1]-o),Math.abs(r[l*4+2]-w));a[l]=Math.min(1,Math.max(0,(T-24)/48))}return a},Ne=(r,n,e)=>{const{field:a,width:u,height:t}=r,o=Math.min(Math.max(n,.5),u-.5),w=Math.min(Math.max(e,.5),t-.5),s=Math.min(Math.floor(o-.5),u-2),c=Math.min(Math.floor(w-.5),t-2),l=o-.5-s,T=w-.5-c,S=c*u+s,F=a[S]+(a[S+1]-a[S])*l,I=a[S+u]+(a[S+u+1]-a[S+u])*l;return F+(I-F)*T+Math.hypot(n-o,e-w)},nt=r=>{const n=r.naturalWidth||r.width,e=r.naturalHeight||r.height;if(!n||!e)return null;const a=tt/Math.max(n,e),u=Math.max(2,Math.round(n*a)),t=Math.max(2,Math.round(e*a)),o=document.createElement("canvas");o.width=u,o.height=t;const w=o.getContext("2d",{willReadFrequently:!0});if(!w)return null;w.drawImage(r,0,0,u,t);const s=at(w.getImageData(0,0,u,t).data,u,t);let c=u,l=t,T=-1,S=-1;for(let i=0;i<t;i++)for(let y=0;y<u;y++)s[i*u+y]<=.01||(y<c&&(c=y),y>T&&(T=y),i<l&&(l=i),i>S&&(S=i));if(T<0)return null;const F=T-c+1,I=S-l+1,G=Math.ceil(Math.max(F,I)*.25)+2,M=F+G*2,H=I+G*2,P=new Float32Array(M*H),$=new Float32Array(M*H);for(let i=0;i<H;i++)for(let y=0;y<M;y++){const d=y-G+c,p=i-G+l,z=d>=0&&p>=0&&d<u&&p<t?s[p*u+d]:0,E=i*M+y;if(z>=1)P[E]=0,$[E]=ce;else if(z<=0)P[E]=ce,$[E]=0;else{const k=.5-z;P[E]=k>0?k*k:0,$[E]=k<0?k*k:0}}qe(P,M,H),qe($,M,H);const C=new Float32Array(M*H);for(let i=0;i<M*H;i++)C[i]=Math.sqrt(P[i])-Math.sqrt($[i]);const N=[];for(let i=1;i<H-1;i++)for(let y=1;y<M-1;y++){const d=i*M+y,p=C[d];if(p>0||C[d-1]<=0&&C[d+1]<=0&&C[d-M]<=0&&C[d+M]<=0)continue;const z=C[d+1]-C[d-1],E=C[d+M]-C[d-M],k=Math.hypot(z,E)||1;N.push(y+.5-p*z/k,i+.5-p*E/k)}const Y=Math.max(1,Math.ceil(N.length/2/3e3))*2,oe=[];for(let i=0;i<N.length;i+=Y)oe.push(N[i],N[i+1]);const b=Math.max(F,I),R=Math.ceil(b*.7/B),g=Math.ceil(F/B)+R*2,D=Math.ceil(I/B)+R*2,q=new Float32Array(g*D);for(let i=0;i<H;i++){const y=Math.floor((i-G)/B)+R;for(let d=0;d<M;d++){const p=Math.floor((d-G)/B)+R;q[y*g+p]+=Math.exp(-Math.abs(C[i*M+d])/1.5)/(B*B)}}const ae=q.slice(),j=Math.max(1,Math.round(b*.035/B)),_=Math.max(2,Math.round(b*.13/B));We(q,g,D,j),We(ae,g,D,_);const Q=Math.sqrt(2*Math.PI*(j*j+j))*B/3,X=Math.sqrt(2*Math.PI*(_*_+_))*B/3,v=new Float32Array(g*D*2);for(let i=0;i<g*D;i++)v[i*2]=q[i]*Q,v[i*2+1]=ae[i]*X;return{field:C,edges:oe,width:M,height:H,pad:G,logoWidth:F,logoHeight:I,glow:v,glowWidth:g,glowHeight:D,glowOffset:G-R*B}},Fe=(r,n,e)=>{const{edges:a,logoWidth:u,logoHeight:t}=r,o=a.length/2;if(o<2)return null;const w=Math.max(u,t);let s=Math.floor(Math.random()*o);if(e){let T=!1;for(let S=0;S<40&&!T;S++){const F=Math.floor(Math.random()*o);Math.hypot(a[F*2]-e.x,a[F*2+1]-e.y)<e.radius&&(s=F,T=!0)}if(!T)return null}const c=a[s*2],l=a[s*2+1];for(let T=0;T<24;T++){const S=Math.floor(Math.random()*o),F=a[S*2],I=a[S*2+1],G=Math.hypot(F-c,I-l);if(G<w*.08||G>w*.3)continue;const M=-(I-l)/G,H=(F-c)/G,P=G*(.2+Math.random()*.3),$=(c+F)/2,C=(l+I)/2,N=Ne(r,$+M*P,C+H*P),Y=Ne(r,$-M*P,C-H*P);if(!(Math.max(N,Y)<=0))return{ax:c,ay:l,bx:F,by:I,bow:N>=Y?P:-P,seed:1+Math.random()*60,born:n,life:.35+Math.random()*.45}}return null},lt=`#version 300 es
in vec2 position;
in vec2 uv;
out vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position, 0.0, 1.0);
}
`,rt=`#version 300 es
precision highp float;
precision highp int;

uniform sampler2D tFieldFrom;
uniform sampler2D tGlowFrom;
uniform sampler2D tFieldTo;
uniform sampler2D tGlowTo;
uniform vec4 uMapFrom;
uniform vec4 uSizeFrom;
uniform vec4 uMapTo;
uniform vec4 uSizeTo;
uniform float uMorph;
uniform vec2 uResolution;
uniform float uUnit;
uniform float uTime;
uniform float uPresence;
uniform vec3 uHover;
uniform float uHoverRadius;
uniform vec4 uPulses[${ue}];
uniform float uPulseBoost;
uniform float uFlash;
uniform vec3 uColor;
uniform vec3 uGlowColor;
uniform float uIntensity;
uniform float uGlow;
uniform float uThickness;
uniform float uStrands;
uniform float uBend;
uniform float uCrackle;
uniform float uFlicker;
uniform float uFill;
uniform float uInk;
uniform vec4 uArcEnds[${K}];
uniform vec4 uArcShape[${K}];

in vec2 vUv;
out vec4 fragColor;

uint scramble(uint x) {
  x ^= x >> 16u;
  x *= 0x7feb352du;
  x ^= x >> 15u;
  x *= 0x846ca68bu;
  x ^= x >> 16u;
  return x;
}

float fieldAt(sampler2D tex, vec4 map, vec4 size, vec2 p) {
  vec2 f = (p - map.xy) / map.z;
  vec2 c = clamp(f, vec2(0.5), size.xy - 0.5);
  return (textureLod(tex, c / size.xy, 0.0).r + length(f - c)) * map.z;
}

vec2 glowAt(sampler2D tex, vec4 map, vec4 size, vec2 p) {
  vec2 f = (p - map.xy) / map.z - map.w;
  return textureLod(tex, f / (size.zw * ${B}.0), 0.0).rg;
}

float shape(vec2 p, float k) {
  float to = fieldAt(tFieldTo, uMapTo, uSizeTo, p);
  if (k >= 1.0) return to;
  return mix(fieldAt(tFieldFrom, uMapFrom, uSizeFrom, p), to, k);
}

vec2 aura(vec2 p, float k) {
  vec2 to = glowAt(tGlowTo, uMapTo, uSizeTo, p);
  if (k >= 1.0) return to;
  return mix(glowAt(tGlowFrom, uMapFrom, uSizeFrom, p), to, k);
}

vec4 corner(ivec2 c, uint seed) {
  uint h = scramble(uint(c.x) * 0x8da6b343u + uint(c.y) * 0xd8163841u + seed * 0xcb1ab31fu);
  return vec4(uvec4(h, h >> 8u, h >> 16u, h >> 24u) & 255u) / 127.5 - 1.0;
}

vec2 drift(vec2 p, uint seed, out mat2 jac) {
  vec2 i = floor(p);
  vec2 f = p - i;
  vec2 u = f * f * f * (f * (f * 6.0 - 15.0) + 10.0);
  vec2 du = 30.0 * f * f * (f * (f - 2.0) + 1.0);
  ivec2 c = ivec2(i);
  vec4 ga = corner(c, seed);
  vec4 gb = corner(c + ivec2(1, 0), seed);
  vec4 gc = corner(c + ivec2(0, 1), seed);
  vec4 gd = corner(c + ivec2(1, 1), seed);
  vec2 fb = f - vec2(1.0, 0.0);
  vec2 fc = f - vec2(0.0, 1.0);
  vec2 fd = f - vec2(1.0);
  vec2 va = vec2(dot(ga.xy, f), dot(ga.zw, f));
  vec2 vb = vec2(dot(gb.xy, fb), dot(gb.zw, fb));
  vec2 vc = vec2(dot(gc.xy, fc), dot(gc.zw, fc));
  vec2 vd = vec2(dot(gd.xy, fd), dot(gd.zw, fd));
  vec2 k = va - vb - vc + vd;
  vec4 g = ga + u.x * (gb - ga) + u.y * (gc - ga) + u.x * u.y * (ga - gb - gc + gd);
  jac = mat2(
    g.xy + du * (u.yx * k.x + vec2(vb.x - va.x, vc.x - va.x)),
    g.zw + du * (u.yx * k.y + vec2(vb.y - va.y, vc.y - va.y))
  );
  return va + u.x * (vb - va) + u.y * (vc - va) + u.x * u.y * k;
}

float wobble(vec2 p, uint seed) {
  mat2 jac;
  return drift(p, seed, jac).x;
}

vec2 ripple(vec2 p, out float surge) {
  vec2 push = vec2(0.0);
  surge = 0.0;
  float width = uUnit * 10.0;
  for (int i = 0; i < ${ue}; i++) {
    vec4 pulse = uPulses[i];
    if (pulse.w <= 0.0) continue;
    vec2 d = p - pulse.xy;
    float dist = length(d);
    float front = (dist - pulse.z * uUnit * 150.0) / width;
    float env = exp(-front * front) * pulse.w * exp(-pulse.z * 1.7) * smoothstep(0.0, uUnit * 8.0, dist);
    push += d / max(dist, 1.0) * env * cos(front * 2.2) * uUnit * 7.5;
    surge += env;
  }
  return push;
}

vec2 wander(vec2 p, float t, uint seed, float reachScale, out mat2 jac, out vec2 sway) {
  vec2 q = p / uUnit;
  mat2 ja;
  mat2 jb;
  mat2 jc;
  mat2 jd;
  vec2 a = drift(q * 0.028 + vec2(t * 0.29, t * 0.21), seed, ja);
  vec2 b = drift(q * 0.085 + a * 0.4 + vec2(t * 0.83, -t * 0.61) + 17.0, seed + 1u, jb);
  vec2 c = drift(p / 9.0 + b * 0.6 + vec2(t * 1.9, t * 1.3) + 5.0, seed + 2u, jc);
  vec2 d = drift(p / 4.1 + vec2(-t * 2.7, t * 2.2) + 11.0, seed + 3u, jd);
  float bendAmp = uBend * 8.0 * reachScale;
  float rippleAmp = uBend * 3.2 * reachScale;
  float crinkleAmp = uCrackle * 1.5 * reachScale;
  jac = ja * (0.028 * bendAmp) + jb * (0.085 * rippleAmp) + jc * (crinkleAmp / 9.0) + jd * (crinkleAmp * 0.35 / 4.1);
  sway = (a * bendAmp + b * rippleAmp) * uUnit;
  return sway + (c + d * 0.35) * crinkleAmp;
}

vec2 glowShape(float line, float spread, float w) {
  float x = abs(line);
  float y = abs(spread);
  return vec2(exp(-x * x / (w * w * 0.5)) + exp(-y / (w * 2.2)) * 0.6, exp(-y / (w * 4.5)) * 0.5);
}

void addArc(vec2 p, vec4 ends, vec4 info, float t, inout vec3 light, inout float energy, inout float hot) {
  if (info.y < 0.002) return;
  vec2 ab = ends.zw - ends.xy;
  float len = max(length(ab), 1.0);
  vec2 dir = ab / len;
  vec2 rel = p - ends.xy;
  float s = dot(rel, dir);
  float h = dot(rel, vec2(-dir.y, dir.x));
  float margin = abs(info.x) + uCrackle * (2.0 + len * 0.08) + uThickness * 12.0 + 10.0;
  if (s < -margin || s > len + margin || abs(h) > margin) return;
  float u = clamp(s / len, 0.0, 1.0);
  float taper = sin(3.14159265 * u);
  float bendSlope = s > 0.0 && s < len ? 3.14159265 / len * cos(3.14159265 * u) : 0.0;
  float beyond = max(-s, 0.0) + max(s - len, 0.0);
  for (int c = 0; c < 2; c++) {
    uint seed = uint(info.z * 131.0) + uint(c) * 29u + 7u;
    float jag = 0.0;
    float jagSlope = 0.0;
    float wave = max(len * 0.3, 14.0);
    float weight = uCrackle * (1.5 + len * 0.05) * (c == 0 ? 1.0 : 1.5);
    for (int o = 0; o < 3; o++) {
      mat2 jac;
      float n = drift(vec2(s / wave + info.z * 3.0, t * (1.4 + float(o) * 1.1)), seed + uint(o), jac).x;
      jag += n * weight;
      jagSlope += jac[0].x * weight / wave;
      wave *= 0.42;
      weight *= 0.4;
    }
    float offset = (info.x + jag) * taper;
    float offsetSlope = (info.x + jag) * bendSlope + jagSlope * taper;
    float across = (h - offset) / sqrt(1.0 + offsetSlope * offsetSlope);
    float gap = length(vec2(beyond, across));
    float w = uThickness * (c == 0 ? 0.9 : 0.6);
    vec2 g = glowShape(gap, gap, w);
    float k = info.y * (c == 0 ? 1.0 : 0.45);
    light += (uColor * g.x + uGlowColor * g.y * uGlow) * k;
    energy += (g.x + g.y * uGlow) * k;
    hot += exp(-gap * gap / (w * w * 0.16)) * k * (c == 0 ? 1.0 : 0.0);
  }
}

void main() {
  vec2 p = vec2(vUv.x, 1.0 - vUv.y) * uResolution;
  float t = uTime;
  vec3 light = vec3(0.0);
  float energy = 0.0;
  float hot = 0.0;

  float surge;
  vec2 pr = p - ripple(p, surge);
  float k = uMorph >= 1.0 ? 1.0 : smoothstep(0.0, 1.0, clamp(uMorph * 1.7 - 0.35 + 0.35 * wobble(p / uUnit * 0.018, 41u), 0.0, 1.0));
  float transit = uMorph >= 1.0 ? 0.0 : sin(3.14159265 * uMorph);
  float base = shape(pr, k);

  vec2 toHover = p - uHover.xy;
  float heat = min(uHover.z * exp(-dot(toHover, toHover) / (uHoverRadius * uHoverRadius)) + surge * 1.4 + transit * 0.5, 2.0);
  float heatCap = min(uHover.z + uPulseBoost * 1.4 + transit * 0.5, 2.0);
  float breath = 1.0 + uFlicker * 0.6 * wobble(vec2(t * 2.1, 7.0), 3u);
  float grow = uPresence;

  float edge = abs(base);
  vec2 halo = aura(pr, k);
  float ink = uInk;
  float bloom = (halo.x * 0.16 + halo.y * 0.08) * (1.0 - ink * 0.65) * uGlow * (1.0 + heat * 1.2);
  float body = smoothstep(0.75, -0.75, base) * uFill * (0.06 + 1.2 * min(halo.x, 1.0)) * (1.0 + heat * 0.5);
  light += uGlowColor * bloom * grow * grow;
  energy += bloom * grow * grow;

  float reachScale = mix(0.15, 1.0, grow) * (1.0 + heat * 0.9);
  float reach = (uUnit * uBend * 16.0 + uCrackle * 3.0) * (1.0 + heatCap * 0.9) + uThickness * 20.0 + 8.0;
  if (edge < reach && grow > 0.0) {
    float fade = smoothstep(reach, reach * 0.55, edge);
    vec2 q = pr / uUnit;
    float count = min(uStrands + heat * 2.5, 6.0);
    float limit = min(uStrands + heatCap * 2.5, 6.0);
    for (int i = 0; i < 6; i++) {
      float fi = float(i);
      if (fi >= limit) break;
      float present = clamp(count - fi, 0.0, 1.0);
      if (present <= 0.0) continue;
      uint seed = uint(i) * 7u + 3u;
      mat2 jac;
      vec2 sway;
      float lead = i == 0 ? 1.0 : 0.0;
      vec2 warped = pr + wander(pr, t * (1.0 + fi * 0.19), seed, reachScale * mix(0.6 + fi * 0.2, 0.7, lead), jac, sway);
      float dw = shape(warped, k);
      vec2 slope = vec2(shape(warped + vec2(1.0, 0.0), k), shape(warped + vec2(0.0, 1.0), k)) - dw;
      float d = dw / max(length(slope + jac * slope), 0.3);
      float spread = shape(pr + sway, k);
      float swell = 0.5 + 0.5 * wobble(q * 0.06 + vec2(t * 0.9, fi * 5.1 - t * 0.6), seed + 8u);
      float w = uThickness * mix(0.5, 1.0, lead) * (0.5 + swell);
      float vis = mix(0.3 + 0.45 * smoothstep(-0.25, 0.2, wobble(q * 0.035 + vec2(t * 0.21, fi * 3.7), seed + 5u)), 1.0, lead);
      float spark = 1.0 - uFlicker * 0.3 * (0.5 + 0.5 * wobble(vec2(t * 6.0, fi * 2.3), seed + 6u));
      float weight = max(vis, heat * 0.85) * spark * fade * present * (0.7 + 0.6 * swell);
      vec2 g = glowShape(d, spread, w) * weight;
      float soft = mix(1.0, mix(0.5, 1.0, lead), ink);
      vec3 stroke = mix(uColor, uGlowColor, ink * (1.0 - lead) * 0.65);
      float haze = uGlow * (1.0 + heat) * (1.0 - ink * 0.7);
      light += stroke * g.x * soft + uGlowColor * g.y * haze;
      energy += g.x * soft + g.y * haze;
      hot += exp(-d * d / (w * w * 0.16)) * lead * weight;
    }
    light *= grow;
    energy *= grow;
  }

  for (int i = 0; i < ${K}; i++) addArc(pr, uArcEnds[i], uArcShape[i], t, light, energy, hot);

  float gain = uIntensity * breath * (1.0 + heat * 0.45) * (1.0 + uFlash * 0.3) * 1.4;
  float alpha = 1.0 - exp(-energy * gain);
  vec3 color = mix(1.0 - exp(-light * gain), alpha * light / max(energy, 1e-4), ink);
  color = mix(color, vec3(alpha), clamp(hot * grow, 0.0, 1.0) * ink * 0.85);
  float tint = (1.0 - exp(-body * gain * 1.2)) * grow * grow * (1.0 - ink * 0.82);
  color += uGlowColor * tint * (1.0 - alpha);
  alpha += tint * (1.0 - alpha);
  float grain = (fract(52.9829189 * fract(dot(gl_FragCoord.xy, vec2(0.06711056, 0.00583715)))) - 0.5) / 255.0;
  alpha = clamp(alpha + grain, 0.0, 1.0);
  fragColor = vec4(clamp(color + grain, 0.0, alpha), alpha);
}
`,ut=({src:r=Ie,color:n="#ecc7ff",glowColor:e="#ad6dff",scale:a=.7,intensity:u=1,glow:t=1,thickness:o=1.5,strands:w=4,bend:s=.6,crackle:c=1.5,arcs:l=1,flicker:T=.6,fill:S=0,speed:F=2.5,interactive:I=!0,cursorIntensity:G=.75,cursorRadius:M=100,theme:H="dark",onRender:P,className:$="",style:C})=>{const N=te.useRef(null),Y=te.useRef(null),oe=te.useRef(null);return te.useEffect(()=>{Y.current={color:n,glowColor:e,scale:a,intensity:u,glow:t,thickness:o,strands:w,bend:s,crackle:c,arcs:l,flicker:T,fill:S,speed:F,interactive:I,cursorIntensity:G,cursorRadius:M,theme:H,onRender:P}}),te.useEffect(()=>{let b=!0;const R=new Image;return R.crossOrigin="anonymous",R.decoding="async",R.onload=()=>{if(!b)return;let g=null;try{g=nt(R)}catch{g=null}g&&(oe.current=g)},R.src=r||Ie,()=>{b=!1,R.onload=null}},[r]),te.useEffect(()=>{const b=N.current;if(!b)return;const R=new Qe({dpr:Math.min(window.devicePixelRatio||1,2),alpha:!0,premultipliedAlpha:!0,antialias:!1}),g=R.gl,D=g;if(!R.isWebgl2){g.getExtension("WEBGL_lose_context")?.loseContext();return}g.clearColor(0,0,0,0);const q=g.canvas;q.style.display="block",q.style.width="100%",q.style.height="100%",b.appendChild(q);const ae=()=>({shape:null,field:new He(g,{image:new Float32Array([1e3]),width:1,height:1,internalFormat:D.R16F,format:D.RED,type:g.FLOAT,minFilter:g.LINEAR,magFilter:g.LINEAR,generateMipmaps:!1,flipY:!1,unpackAlignment:1}),glow:new He(g,{image:new Float32Array([0,0]),width:1,height:1,internalFormat:D.RG16F,format:D.RG,type:g.FLOAT,minFilter:g.LINEAR,magFilter:g.LINEAR,generateMipmaps:!1,flipY:!1,unpackAlignment:1})}),j=[ae(),ae()],_=Array.from({length:K*4},()=>0),Q=Array.from({length:K*4},()=>0),X=Array.from({length:ue*4},()=>0),v={tFieldFrom:{value:j[1].field},tGlowFrom:{value:j[1].glow},tFieldTo:{value:j[0].field},tGlowTo:{value:j[0].glow},uMapFrom:{value:[0,0,1,0]},uSizeFrom:{value:[1,1,1,1]},uMapTo:{value:[0,0,1,0]},uSizeTo:{value:[1,1,1,1]},uMorph:{value:1},uResolution:{value:[1,1]},uUnit:{value:1},uTime:{value:0},uPresence:{value:0},uHover:{value:[0,0,0]},uHoverRadius:{value:120},uPulses:{value:X},uPulseBoost:{value:0},uFlash:{value:0},uColor:{value:[1,1,1]},uGlowColor:{value:[.43,.48,1]},uIntensity:{value:1},uGlow:{value:1},uThickness:{value:1.8},uStrands:{value:3},uBend:{value:1},uCrackle:{value:1},uFlicker:{value:.4},uFill:{value:.5},uInk:{value:0},uArcEnds:{value:_},uArcShape:{value:Q}},i=new Ve(g,{geometry:new et(g),program:new Ze(g,{vertex:lt,fragment:rt,uniforms:v,depthTest:!1,depthWrite:!1})}),y=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,d={x:0,y:0,over:!1},p={x:0,y:0,vx:0,vy:0,power:0},z=[],E=[];let k=0,ne=null,W=1,fe=null,le=0,pe=0;const he=[[1,1,1],[1,1,1]];let Ae=!1,V=0,Z=1,ee=1,re=0,me=performance.now(),ve=!0;const De=(m,f)=>{m.shape=f,m.field.image=f.field,m.field.width=f.width,m.field.height=f.height,m.field.needsUpdate=!0,m.glow.image=f.glow,m.glow.width=f.glowWidth,m.glow.height=f.glowHeight,m.glow.needsUpdate=!0},Se=(m,f)=>{const L=Math.max(1e-4,Math.min(Z*f.scale/m.logoWidth,ee*f.scale/m.logoHeight));return{fit:L,ox:Z/2-(m.pad+m.logoWidth/2)*L,oy:ee/2-(m.pad+m.logoHeight/2)*L,unit:Math.max(m.logoWidth,m.logoHeight)*L/100}};let ge=!1;const Oe=()=>{Z=Math.max(1,b.clientWidth),ee=Math.max(1,b.clientHeight),R.dpr=Math.min(window.devicePixelRatio||1,2,Math.sqrt(ot/(Z*ee))),R.setSize(Z,ee),v.uResolution.value=[Z,ee]},Re=()=>{ge=!0,xe()},ze=m=>{re=0,ge&&(ge=!1,Oe());const f=Y.current,L=Math.min(.05,Math.max(0,(m-me)/1e3));me=m;const ye=oe.current;ye&&ye!==j[k].shape&&(ne=ye),ne&&W>=1&&(j[k].shape&&(k=1-k,W=0,z.length=0),De(j[k],ne),ne=null),W<1&&(W=Math.min(1,W+L/(ne?.3:1.6)));const O=j[k].shape,J=W<1?j[1-k].shape:null;O&&(le=Math.min(1,le+L/1.4));const Me=le*le*(3-2*le);if(O&&f){const A=Se(O,f),ie=J?Se(J,f):A,$e=W*W*(3-2*W),_e=ie.unit+(A.unit-ie.unit)*$e,be=f.interactive&&d.over;be&&p.power<.01&&(p.x=d.x,p.y=d.y,p.vx=0,p.vy=0),p.vx+=((d.x-p.x)*120-p.vx*19)*L,p.vy+=((d.y-p.y)*120-p.vy*19)*L,p.x+=p.vx*L,p.y+=p.vy*L,p.power+=((be?1:0)-p.power)*(1-Math.exp(-L/(be?.3:.55)));const Ye=y?.2:1;V+=L*f.speed*Ye;for(let h=z.length-1;h>=0;h--)V-z[h].born>z[h].life&&z.splice(h,1);const Ee=h=>({x:(h.x-A.ox)/A.fit,y:(h.y-A.oy)/A.fit,radius:Math.max(1,f.cursorRadius)/A.fit});if(fe&&W>=1&&f.arcs>0)for(let h=0;h<3&&z.length<K;h++){const x=Fe(O,V,Ee(fe));x&&z.push(x)}if(fe=null,!y&&Me>.8&&W>=1&&z.length<K){const h=L*f.speed*f.arcs;if(Math.random()<h*6*p.power*f.cursorIntensity){const x=Fe(O,V,Ee(p));x&&z.push(x)}else if(Math.random()<h*2.2){const x=Fe(O,V,null);x&&z.push(x)}}for(let h=0;h<K;h++){const x=h*4,U=z[h];if(!U){Q[x+1]=0;continue}const se=(V-U.born)/U.life;_[x]=A.ox+U.ax*A.fit,_[x+1]=A.oy+U.ay*A.fit,_[x+2]=A.ox+U.bx*A.fit,_[x+3]=A.oy+U.by*A.fit,Q[x]=U.bow*A.fit,Q[x+1]=Math.sin(Math.PI*Math.min(1,Math.max(0,se)))*Me,Q[x+2]=U.seed}let ke=0,Ge=0;for(let h=E.length-1;h>=0;h--)(m-E[h].born)/1e3>2&&E.splice(h,1);for(let h=0;h<ue;h++){const x=h*4,U=E[h];if(!U){X[x+3]=0;continue}const se=(m-U.born)/1e3;X[x]=U.x,X[x+1]=U.y,X[x+2]=se,X[x+3]=1,ke=Math.max(ke,Math.exp(-se*1.7)),Ge+=Math.exp(-se*7)}const Le=j[1-k];v.tFieldTo.value=j[k].field,v.tGlowTo.value=j[k].glow,v.tFieldFrom.value=Le.field,v.tGlowFrom.value=Le.glow,v.uMapTo.value=[A.ox,A.oy,A.fit,O.glowOffset],v.uSizeTo.value=[O.width,O.height,O.glowWidth,O.glowHeight],J&&(v.uMapFrom.value=[ie.ox,ie.oy,ie.fit,J.glowOffset],v.uSizeFrom.value=[J.width,J.height,J.glowWidth,J.glowHeight]),v.uMorph.value=W,v.uUnit.value=_e,v.uTime.value=V,v.uPresence.value=Me,v.uHover.value=[p.x,p.y,p.power*Math.max(0,f.cursorIntensity)],v.uHoverRadius.value=Math.max(1,f.cursorRadius),v.uPulseBoost.value=ke,v.uFlash.value=Ge;const Xe=[Pe(f.color),Pe(f.glowColor)],Je=Ae?1-Math.exp(-L/.35):1;Ae=!0;for(let h=0;h<2;h++)for(let x=0;x<3;x++)he[h][x]+=(Xe[h][x]-he[h][x])*Je;v.uColor.value=he[0].slice(),v.uGlowColor.value=he[1].slice(),v.uIntensity.value=f.intensity,v.uGlow.value=f.glow,v.uThickness.value=f.thickness,v.uStrands.value=Math.max(1,Math.min(6,Math.round(f.strands))),v.uBend.value=f.bend,v.uCrackle.value=f.crackle,v.uFlicker.value=y?0:f.flicker,pe+=((f.theme==="light"?1:0)-pe)*(1-Math.exp(-L/.25)),v.uFill.value=f.fill,v.uInk.value=pe,R.render({scene:i}),f.onRender?.(q)}ve&&(re=requestAnimationFrame(ze))},xe=()=>{re||!ve||(me=performance.now(),re=requestAnimationFrame(ze))},we=m=>{const f=b.getBoundingClientRect();d.x=m.clientX-f.left,d.y=m.clientY-f.top,d.over=!0},Te=m=>{we(m),!(!Y.current?.interactive||y)&&(E.push({x:d.x,y:d.y,born:performance.now()}),E.length>ue&&E.shift(),fe={x:d.x,y:d.y})},de=()=>{d.over=!1};b.addEventListener("pointermove",we),b.addEventListener("pointerdown",Te),b.addEventListener("pointerleave",de),b.addEventListener("pointercancel",de);const Ce=new ResizeObserver(Re);Ce.observe(b);const je=new IntersectionObserver(([m])=>{ve=m.isIntersecting,xe()});return je.observe(b),Re(),xe(),()=>{ve=!1,cancelAnimationFrame(re),Ce.disconnect(),je.disconnect(),b.removeEventListener("pointermove",we),b.removeEventListener("pointerdown",Te),b.removeEventListener("pointerleave",de),b.removeEventListener("pointercancel",de),g.getExtension("WEBGL_lose_context")?.loseContext(),q.parentNode&&q.parentNode.removeChild(q)}},[]),Ke.jsx("div",{ref:N,className:`electric-logo ${$}`.trim(),style:C})};export{ut as default};
