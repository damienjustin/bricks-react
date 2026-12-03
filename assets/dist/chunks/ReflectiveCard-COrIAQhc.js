import{r as g,j as d}from"./react-F6ly4Gw8.js";import{H as Qe,u as st,m as ft}from"./icons-Dla4SKQZ.js";import"./helpers-CUz_VXi_.js";const ut={dark:{"--rc-base":"#1d1c22","--rc-shadow":"0 22px 44px -20px rgba(0, 0, 0, 0.8), 0 6px 16px -8px rgba(0, 0, 0, 0.5)","--rc-ink":"#f4f4f5","--rc-muted":"rgba(244, 244, 245, 0.6)","--rc-tile":"linear-gradient(180deg, #3a3644 0%, #27242f 100%)","--rc-tile-edge":"rgba(255, 255, 255, 0.07)","--rc-tile-highlight":"rgba(255, 255, 255, 0.12)","--rc-tile-shadow":"0 4px 10px -4px rgba(0, 0, 0, 0.7)","--rc-rim":"rgba(255, 255, 255, 0.07)","--rc-rim-highlight":"rgba(255, 255, 255, 0.1)"},light:{"--rc-base":"#e7e7ea","--rc-shadow":"0 22px 44px -22px rgba(24, 24, 27, 0.3), 0 6px 16px -10px rgba(24, 24, 27, 0.16)","--rc-ink":"#18181b","--rc-muted":"rgba(24, 24, 27, 0.6)","--rc-tile":"linear-gradient(180deg, #ffffff 0%, #f6f6f8 100%)","--rc-tile-edge":"rgba(24, 24, 27, 0.08)","--rc-tile-highlight":"rgba(255, 255, 255, 1)","--rc-tile-shadow":"0 4px 10px -5px rgba(24, 24, 27, 0.25)","--rc-rim":"rgba(24, 24, 27, 0.08)","--rc-rim-highlight":"rgba(255, 255, 255, 0.8)"}},lt=900,be=1.2,dt=1400,mt=.35,vt=`#version 300 es
in vec2 aPosition;
out vec2 vUv;
void main() {
  vUv = aPosition * 0.5 + 0.5;
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,ht=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;
uniform sampler2D uVideo;
uniform sampler2D uCam;
uniform vec4 uVideoMap;
uniform vec4 uCamMap;
uniform vec2 uWeights;
uniform vec2 uLod;
float level(sampler2D source) {
  vec3 mean = pow(textureLod(source, vec2(0.5), 14.0).rgb, vec3(2.2));
  return pow(dot(mean, vec3(0.2126, 0.7152, 0.0722)), 1.0 / 2.2);
}
void main() {
  vec3 color = vec3(0.0);
  float mean = 0.0;
  if (uWeights.x > 0.0) {
    color += textureLod(uVideo, vUv * uVideoMap.xy + uVideoMap.zw, uLod.x).rgb * uWeights.x;
    mean += level(uVideo) * uWeights.x;
  }
  if (uWeights.y > 0.0) {
    color += textureLod(uCam, vUv * uCamMap.xy + uCamMap.zw, uLod.y).rgb * uWeights.y;
    mean += level(uCam) * uWeights.y;
  }
  fragColor = vec4(color, mean);
}`,pt=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;
uniform sampler2D uTexture;
uniform vec2 uStep;
uniform float uSigma;
void main() {
  vec4 sum = texture(uTexture, vUv);
  if (uSigma < 0.35) {
    fragColor = sum;
    return;
  }
  float falloff = -0.5 / (uSigma * uSigma);
  int radius = int(min(ceil(uSigma * 2.8), 40.0));
  float total = 1.0;
  for (int i = 1; i <= 40; i++) {
    if (i > radius) break;
    float offset = float(i);
    float weight = exp(offset * offset * falloff);
    sum += (texture(uTexture, vUv + uStep * offset) + texture(uTexture, vUv - uStep * offset)) * weight;
    total += 2.0 * weight;
  }
  fragColor = sum / total;
}`,xt=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;

uniform sampler2D uEnv;
uniform vec2 uEnvSize;
uniform vec2 uSize;
uniform float uRadius;
uniform float uScale;
uniform mat3 uRotate;
uniform float uCapture;
uniform float uBlur;
uniform float uRough;
uniform float uMetal;
uniform vec3 uTint;
uniform float uGray;
uniform float uWarp;
uniform float uWarpScale;
uniform float uShine;
uniform float uBevel;
uniform float uGlare;
uniform vec2 uPointer;
uniform float uTheme;

const float VIEW = ${lt.toFixed(1)};
const float OVERSCAN = ${be.toFixed(2)};
const float CONTENT = 46.0;

float hash(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}

vec2 hash2(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * vec3(0.1031, 0.103, 0.0973));
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.xx + p3.yz) * p3.zy) * 2.0 - 1.0;
}

vec3 gradientNoise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * f * (f * (f * 6.0 - 15.0) + 10.0);
  vec2 du = 30.0 * f * f * (f * (f - 2.0) + 1.0);
  vec2 ga = hash2(i);
  vec2 gb = hash2(i + vec2(1.0, 0.0));
  vec2 gc = hash2(i + vec2(0.0, 1.0));
  vec2 gd = hash2(i + vec2(1.0, 1.0));
  float va = dot(ga, f);
  float vb = dot(gb, f - vec2(1.0, 0.0));
  float vc = dot(gc, f - vec2(0.0, 1.0));
  float vd = dot(gd, f - vec2(1.0, 1.0));
  float k = va - vb - vc + vd;
  float value = va + u.x * (vb - va) + u.y * (vc - va) + u.x * u.y * k;
  vec2 slope = ga + u.x * (gb - ga) + u.y * (gc - ga) + u.x * u.y * (ga - gb - gc + gd) + du * (u.yx * k + vec2(vb, vc) - va);
  return vec3(value, slope);
}

float valueNoise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * (3.0 - 2.0 * f);
  float a = hash(i);
  float b = hash(i + vec2(1.0, 0.0));
  float c = hash(i + vec2(0.0, 1.0));
  float d = hash(i + vec2(1.0, 1.0));
  return mix(mix(a, b, u.x), mix(c, d, u.x), u.y);
}

float erf(float x) {
  float x2 = x * x;
  return sign(x) * sqrt(1.0 - exp(-x2 * (1.2732395 + 0.147 * x2) / (1.0 + 0.147 * x2)));
}

float band(float x, float halfWidth, float sigma) {
  float s = 1.4142136 * max(sigma, 0.0001);
  return 0.5 * (erf((x + halfWidth) / s) - erf((x - halfWidth) / s));
}

float strip(vec2 q, vec2 center, vec2 dir, float halfWidth, vec2 sigma) {
  vec2 normal = vec2(-dir.y, dir.x);
  return band(dot(q - center, normal), halfWidth, length(sigma * normal));
}

const vec2 SWEEP = vec2(0.5, 0.86);
const vec3 LUMA = vec3(0.2126, 0.7152, 0.0722);

float softbox(vec2 q, vec2 sigma) {
  float key = strip(q, vec2(-0.1, -0.16), normalize(SWEEP), 0.022, sigma + 0.018);
  float top = band(q.y + 0.6, 0.12, sigma.y + 0.05);
  float side = band(q.x - 0.46, 0.05, sigma.x + 0.05);
  return key + top * 0.8 + side * 0.35;
}

float room(vec2 q, vec2 sigma) {
  float fall = smoothstep(-0.55, 0.5, q.y);
  float flag = strip(q, vec2(0.24, -0.02), normalize(SWEEP), 0.09, sigma + 0.08);
  return mix(0.85, 0.12, fall) * (1.0 - 0.6 * flag);
}

vec4 sampleEnv(vec2 uv) {
  vec2 st = uv * uEnvSize - 0.5;
  vec2 i = floor(st);
  vec2 f = st - i;
  vec2 f2 = f * f;
  vec2 f3 = f2 * f;
  vec2 w0 = (1.0 - 3.0 * f + 3.0 * f2 - f3) / 6.0;
  vec2 w1 = (4.0 - 6.0 * f2 + 3.0 * f3) / 6.0;
  vec2 w2 = (1.0 + 3.0 * f + 3.0 * f2 - 3.0 * f3) / 6.0;
  vec2 w3 = f3 / 6.0;
  vec2 g0 = w0 + w1;
  vec2 g1 = w2 + w3;
  vec2 c0 = (i + 0.5 + w1 / g0 - 1.0) / uEnvSize;
  vec2 c1 = (i + 0.5 + w3 / g1 + 1.0) / uEnvSize;
  vec4 a = texture(uEnv, c0) * g0.x + texture(uEnv, vec2(c1.x, c0.y)) * g1.x;
  vec4 b = texture(uEnv, vec2(c0.x, c1.y)) * g0.x + texture(uEnv, c1) * g1.x;
  return a * g0.y + b * g1.y;
}

vec3 toLinear(vec3 c) {
  return pow(max(c, 0.0), vec3(2.2));
}

void main() {
  vec2 p = vec2(vUv.x - 0.5, 0.5 - vUv.y) * uSize;
  vec2 halfSize = uSize * 0.5;
  float r = min(uRadius, min(halfSize.x, halfSize.y));
  vec2 corner = abs(p) - halfSize + r;
  vec2 side = vec2(p.x >= 0.0 ? 1.0 : -1.0, p.y >= 0.0 ? 1.0 : -1.0);
  float d;
  vec2 outward;
  if (corner.x > 0.0 && corner.y > 0.0) {
    d = length(corner) - r;
    outward = normalize(corner) * side;
  } else if (corner.x > corner.y) {
    d = corner.x - r;
    outward = vec2(side.x, 0.0);
  } else {
    d = corner.y - r;
    outward = vec2(0.0, side.y);
  }
  float coverage = clamp(0.5 - d * uScale, 0.0, 1.0);

  float chamferWidth = min(uBevel, max(r, 1.0));
  float chamfer = chamferWidth > 0.01 ? 1.0 - smoothstep(0.0, chamferWidth, -d) : 0.0;
  vec2 slope = outward * chamfer;

  vec2 wp = p / (220.0 * uWarpScale);
  vec3 w1 = gradientNoise(wp);
  vec3 w2 = gradientNoise(wp * 2.07 + 13.7);
  vec2 ripple = (w1.yz + w2.yz * 0.5) * uWarp;
  slope += ripple * 0.008;

  float grain = valueNoise(vec2(p.x * 0.008, p.y * 0.55)) * 0.45 + valueNoise(vec2(p.x * 0.019 + 3.7, p.y * 0.23)) * 0.35 + valueNoise(vec2(p.x * 0.004 + 9.2, p.y * 0.09)) * 0.2;
  float brush = uRough * uRough;
  slope.y += (grain - 0.5) * brush * 0.004;

  vec3 normal = uRotate * normalize(vec3(slope, 1.0));
  vec3 position = uRotate * vec3(p, 0.0);
  vec3 view = normalize(position - vec3(0.0, 0.0, VIEW));
  vec3 bounce = reflect(view, normal);
  vec2 q = bounce.xy / max(bounce.z, 0.2);

  vec2 footprint = fwidth(q);
  vec2 sigma = sqrt(vec2(uBlur / VIEW) * vec2(uBlur / VIEW) + footprint * footprint * 0.5);
  sigma += vec2(0.004, 0.05) * uRough;

  vec2 shift = clamp((q - p / VIEW) * CONTENT + ripple * 10.0, -uSize, uSize);
  vec2 cp = (p + shift) / (uSize * OVERSCAN);
  vec4 reflected = uCapture > 0.0 ? sampleEnv(vec2(0.5 + cp.x, 0.5 - cp.y)) : vec4(0.0, 0.0, 0.0, 1.0);
  vec3 captured = toLinear(reflected.rgb) * (0.5 / max(pow(reflected.a, 2.2), 0.02));
  captured = mix(vec3(dot(captured, LUMA)), captured, 1.0 - uGray);
  captured = pow(max(captured * 1.2, 0.0), vec3(mix(2.0, 1.5, uTheme)));

  vec3 scene = mix(vec3(room(q, sigma)), captured, uCapture * (1.0 - chamfer) * mix(1.0, 0.6, uTheme));
  scene *= 1.0 + (grain - 0.5) * brush * 0.3;

  vec2 toPointer = (uPointer - p) / (120.0 + uBlur * 4.0);
  vec2 spread = toPointer * vec2(1.0, 1.0 / (1.0 + 2.5 * uRough));
  float reach = dot(spread, spread);
  float glint = max(1.0 + 3.0 * dot(slope, toPointer), 0.0);
  float glare = (exp(-reach * 1.6) + exp(-reach * 0.35) * 0.15) * glint * uGlare * (1.0 + 0.8 * (grain - 0.5) * brush);
  float highlight = (softbox(q, sigma) * uShine + glare) * mix(0.4, 1.0, uMetal);

  vec3 dark = vec3(0.005, 0.005, 0.006) + uTint * (scene * 0.05 * uMetal + highlight * 0.36);
  vec3 light = uTint * (vec3(0.83, 0.83, 0.85) * (1.0 - 0.45 * uMetal * (1.0 - clamp(scene, 0.0, 1.0))) + highlight * 0.35);
  vec3 color = mix(dark, light, uTheme);
  color = min(color, 0.7) + 0.3 * (1.0 - exp(-max(color - 0.7, 0.0) / 0.3));
  color = pow(clamp(color, 0.0, 1.0), vec3(1.0 / 2.2));

  color += (hash(gl_FragCoord.xy) - 0.5) / 255.0;
  color = clamp(color, 0.0, 1.0);
  fragColor = vec4(color * coverage, coverage);
}`,p=(r,e,s)=>Math.min(s,Math.max(e,r)),Ze=r=>typeof r=="number"?`${r}px`:r,gt=r=>{const e=String(r||"").trim(),s=/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(e);if(s){const f=s[1].length===3?s[1].replace(/./g,m=>m+m):s[1];return[0,2,4].map(m=>parseInt(f.slice(m,m+2),16)/255)}const n=/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i.exec(e);return n?[n[1],n[2],n[3]].map(f=>p(parseFloat(f)/255,0,1)):[1,1,1]},et=(r,e,s)=>{const n=r.createShader(e);return n?(r.shaderSource(n,s),r.compileShader(n),r.getShaderParameter(n,r.COMPILE_STATUS)?n:(console.error(r.getShaderInfoLog(n)),r.deleteShader(n),null)):null},Ee=(r,e)=>{const s=et(r,r.VERTEX_SHADER,vt),n=et(r,r.FRAGMENT_SHADER,e),f=s&&n?r.createProgram():null;if(!s||!n||!f)return s&&r.deleteShader(s),n&&r.deleteShader(n),null;if(r.attachShader(f,s),r.attachShader(f,n),r.bindAttribLocation(f,0,"aPosition"),r.linkProgram(f),r.deleteShader(s),r.deleteShader(n),!r.getProgramParameter(f,r.LINK_STATUS))return console.error(r.getProgramInfoLog(f)),r.deleteProgram(f),null;const m={},R=r.getProgramParameter(f,r.ACTIVE_UNIFORMS);for(let w=0;w<R;w++){const z=r.getActiveUniform(f,w);z&&(m[z.name]=r.getUniformLocation(f,z.name))}return{program:f,uniforms:m}},tt=(r,e,s,n)=>{const f=r/Math.max(1,e),m=f>s?s/f:1,R=f>s?1:f/s,w=n?-m:m;return[w,-R,.5-w*.5,.5+R*.5]},rt=(r,e,s,n)=>{const f=r/Math.max(1,e),m=r*(f>n?n/f:1);return Math.max(0,Math.log2(Math.max(1,m/Math.max(1,s)))-.5)},Et=r=>{const e=r.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"});if(!e)return null;const s=Ee(e,ht),n=Ee(e,pt),f=Ee(e,xt);if(!s||!n||!f){for(const i of[s,n,f])i&&e.deleteProgram(i.program);return null}const m=(i,l)=>{const b=e.createTexture();return e.bindTexture(e.TEXTURE_2D,b),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,i?e.LINEAR_MIPMAP_LINEAR:e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,l),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,l),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,1,1,0,e.RGBA,e.UNSIGNED_BYTE,new Uint8Array([0,0,0,255])),b},R=()=>{const i=m(!1,e.MIRRORED_REPEAT),l=e.createFramebuffer();return e.bindFramebuffer(e.FRAMEBUFFER,l),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,i,0),e.bindFramebuffer(e.FRAMEBUFFER,null),{texture:i,framebuffer:l,width:1,height:1}},w=(i,l,b)=>{i.width===l&&i.height===b||(i.width=l,i.height=b,e.bindTexture(e.TEXTURE_2D,i.texture),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,l,b,0,e.RGBA,e.UNSIGNED_BYTE,null))},z=e.createVertexArray();e.bindVertexArray(z);const K=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,K),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0),e.disable(e.BLEND),e.disable(e.DEPTH_TEST);const B={video:m(!0,e.CLAMP_TO_EDGE),cam:m(!0,e.CLAMP_TO_EDGE)},V=R(),J=R(),j=R(),ce=new Float32Array(9),Q=(i,l)=>(e.bindFramebuffer(e.FRAMEBUFFER,i?i.framebuffer:null),e.viewport(0,0,i?i.width:r.width,i?i.height:r.height),e.useProgram(l.program),l.uniforms),X=(i,l)=>{e.activeTexture(e.TEXTURE0+i),e.bindTexture(e.TEXTURE_2D,l)};return{upload:(i,l)=>{try{return e.bindTexture(e.TEXTURE_2D,B[i]),e.pixelStorei(e.UNPACK_FLIP_Y_WEBGL,!1),e.pixelStorei(e.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!1),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,l),e.generateMipmap(e.TEXTURE_2D),!0}catch{return!1}},renderEnv:({width:i,height:l,scale:b,blur:k,roughness:Z,video:S,cam:E})=>{const G=p(2.5/Math.max(k,.01),.12,b),v=Math.max(8,Math.ceil(i*be*G)),_=Math.max(8,Math.ceil(l*be*G));w(V,v,_),w(J,v,_),w(j,v,_);const A=i/Math.max(1,l),I=1-(1-S.mix)*(1-E.mix),F=I>0?E.mix/I:0;let o=Q(V,s);X(0,B.video),X(1,B.cam),e.uniform1i(o.uVideo,0),e.uniform1i(o.uCam,1),e.uniform4fv(o.uVideoMap,S.ready?tt(S.width,S.height,A,!1):[1,1,0,0]),e.uniform4fv(o.uCamMap,E.ready?tt(E.width,E.height,A,!0):[1,1,0,0]),e.uniform2f(o.uWeights,S.ready&&I>0?1-F:0,E.ready?F:0),e.uniform2f(o.uLod,S.ready?rt(S.width,S.height,v,A):0,E.ready?rt(E.width,E.height,v,A):0),e.drawArrays(e.TRIANGLES,0,3),o=Q(J,n),X(0,V.texture),e.uniform1i(o.uTexture,0),e.uniform2f(o.uStep,1/v,0),e.uniform1f(o.uSigma,k*G),e.drawArrays(e.TRIANGLES,0,3),o=Q(j,n),X(0,J.texture),e.uniform1i(o.uTexture,0),e.uniform2f(o.uStep,0,1/_),e.uniform1f(o.uSigma,(k*(1+1.5*Z)+10*Z)*G),e.drawArrays(e.TRIANGLES,0,3)},renderPlate:({width:i,height:l,rotateX:b,rotateY:k,capture:Z,glare:S,pointerX:E,pointerY:G,settings:v})=>{const _=Math.cos(b),A=Math.sin(b),I=Math.cos(k),F=Math.sin(k);ce.set([I,A*F,-_*F,0,_,A,F,-A*I,_*I]);const o=Q(null,f);X(0,j.texture),e.uniform1i(o.uEnv,0),e.uniform2f(o.uEnvSize,j.width,j.height),e.uniform2f(o.uSize,i,l),e.uniform1f(o.uRadius,v.radius),e.uniform1f(o.uScale,r.width/Math.max(1,i)),e.uniformMatrix3fv(o.uRotate,!1,ce),e.uniform1f(o.uCapture,Z),e.uniform1f(o.uBlur,v.blurStrength),e.uniform1f(o.uRough,v.roughness),e.uniform1f(o.uMetal,v.metalness),e.uniform3fv(o.uTint,v.tint),e.uniform1f(o.uGray,v.grayscale),e.uniform1f(o.uWarp,v.warp),e.uniform1f(o.uWarpScale,v.warpScale),e.uniform1f(o.uShine,v.shine),e.uniform1f(o.uBevel,v.bevel),e.uniform1f(o.uGlare,S),e.uniform2f(o.uPointer,E,G),e.uniform1f(o.uTheme,v.theme),e.drawArrays(e.TRIANGLES,0,3)},dispose:()=>{if(!e.isContextLost()){for(const i of[V,J,j])e.deleteFramebuffer(i.framebuffer),e.deleteTexture(i.texture);e.deleteTexture(B.video),e.deleteTexture(B.cam),e.deleteBuffer(K),e.deleteVertexArray(z);for(const i of[s,n,f])e.deleteProgram(i.program)}}}},bt=({name:r="Alexander Doe",role:e="Senior Developer",badge:s="Verified",status:n="Active",statusColor:f="#22c55e",idLabel:m="ID number",idValue:R="8901 2345 6789",children:w,theme:z="dark",videoSrc:K,webcam:B=!1,onWebcamError:V,tint:J="#ffffff",metalness:j=1,roughness:ce=.3,blurStrength:Q=6,grayscale:X=1,warp:ye=.6,warpScale:Te=1,shine:Re=1,bevel:we=3,glare:i=.5,enableTilt:l=!0,tiltStrength:b=12,intro:k=!0,width:Z=320,height:S=500,radius:E=24,className:G="",style:v})=>{const _=g.useRef(null),A=g.useRef(null),I=g.useRef(null),F=g.useRef(null),o=g.useRef(null),q=g.useRef(null),ue=g.useRef(V),[Se,at]=g.useState(0),_e=z==="light"?"light":"dark",Me={tint:gt(J).map(c=>Math.pow(c,2.2)),metalness:p(j,0,1),roughness:p(ce,0,1),blurStrength:p(Q,0,40),grayscale:p(X,0,1),warp:p(ye,0,2),warpScale:p(Te,.2,4),shine:p(Re,0,3),bevel:p(we,0,16),glare:p(i,0,1),enableTilt:l,tiltStrength:p(b,0,30),radius:Math.max(0,E),theme:_e==="light"?1:0,intro:k},oe=g.useRef(Me);oe.current=Me,ue.current=V,g.useEffect(()=>{q.current?.()}),g.useLayoutEffect(()=>{const c=_.current;!c||!oe.current.intro||window.matchMedia("(prefers-reduced-motion: reduce)").matches||(c.style.setProperty("--rc-presence","0"),c.style.setProperty("--rc-lift","14px"))},[]),g.useEffect(()=>{const c=_.current,C=A.current,y=I.current,D=F.current,T=o.current;if(!c||!C||!y||!D||!T)return;const ee=window.matchMedia("(prefers-reduced-motion: reduce)").matches,te=Et(y),P={p:0,v:0,target:0},L={p:0,v:0,target:0},M={p:0,target:0},re={x:0,y:0},h={width:C.offsetWidth,height:C.offsetHeight,scale:1},Ae=t=>({element:t,src:"",time:-1,ready:!1,failed:!1,width:0,height:0,mix:0}),N={video:Ae(D),cam:Ae(T)};let ie=1,Pe=0,de=0,se=null,$=0,me=0,ne=!0,ve=document.visibilityState!=="hidden",he=!1,Le="",H=!1;const Ne=()=>{const{enableTilt:t,tiltStrength:a}=oe.current,u=t&&!ee?a:0,x=c.style;x.setProperty("--rc-rotate-x",`${(L.p*u).toFixed(3)}deg`),x.setProperty("--rc-rotate-y",`${(-P.p*u).toFixed(3)}deg`);const Y=1-Math.pow(1-ie,3);x.setProperty("--rc-presence",Y.toFixed(4)),x.setProperty("--rc-lift",`${((1-Y)*14).toFixed(2)}px`)},Ue=(t,a)=>{const u=a.element,x=u.srcObject?"stream":u.currentSrc;if(x!==a.src&&(a.src=x,a.failed=!1,a.time=-1),!x)return a.ready=!1,!1;if(u.error)return a.failed=!0,!1;if(u.readyState<2||!u.videoWidth)return!1;const Y=u.currentTime;return a.ready&&Y===a.time?!1:!te||!te.upload(t,u)?(a.failed=!0,!1):(a.time=Y,a.width=u.videoWidth,a.height=u.videoHeight,a.ready=!0,!0)},it=(t,a)=>{const u=t.ready&&!t.failed&&t.src?1:0,x=t.mix;return t.mix+=(u-t.mix)*(1-Math.exp(-a/mt)),Math.abs(u-t.mix)<.002&&(t.mix=u),t.mix!==x};let pe=!1;const nt=()=>{h.width=C.offsetWidth,h.height=C.offsetHeight,h.scale=Math.min(window.devicePixelRatio||1,2);const t=Math.max(1,Math.round(h.width*h.scale)),a=Math.max(1,Math.round(h.height*h.scale));(y.width!==t||y.height!==a)&&(y.width=t,y.height=a),H=!0},Ie=()=>{pe=!0,O()},Fe=t=>{if($=0,pe&&(pe=!1,nt()),he)return;const a=Math.min(.05,(t-me)/1e3||0);me=t;const u=t<de,x=u?24:120,Y=u?9:16,He=Math.max(1,Math.ceil(a/(1/120))),Ye=a/He;for(let U=0;U<He;U++)for(const W of[P,L])W.v+=(x*(W.target-W.p)-Y*W.v)*Ye,W.p+=W.v*Ye;const ct=M.target>M.p?.18:u?.9:.45;M.p+=(M.target-M.p)*(1-Math.exp(-a/ct)),ie<1&&(ie=p((t-Pe)/650,0,1));const Ke=Math.abs(P.target-P.p)>5e-4||Math.abs(L.target-L.p)>5e-4||Math.abs(P.v)>5e-4||Math.abs(L.v)>5e-4||Math.abs(M.target-M.p)>.002||ie<1;Ke||(P.p=P.target,L.p=L.target,P.v=0,L.v=0,M.p=M.target),Ne();let ge=!1;if(te){N.cam.mix<1&&Ue("video",N.video)&&(H=!0),Ue("cam",N.cam)&&(H=!0);for(const ae of[N.video,N.cam])ae.src&&!ae.failed&&!ae.element.paused&&(ge=!0),it(ae,a)&&(H=!0),ae.mix>0&&ae.mix<1&&(ge=!0);const U=oe.current,W=`${U.blurStrength}|${U.roughness}|${h.width}|${h.height}|${h.scale}`;W!==Le&&(Le=W,H=!0),H&&(N.video.mix>0||N.cam.mix>0)&&te.renderEnv({width:h.width,height:h.height,scale:h.scale,blur:U.blurStrength,roughness:U.roughness,video:N.video,cam:N.cam}),H=!1;const Je=(U.enableTilt&&!ee?U.tiltStrength:0)*(Math.PI/180);te.renderPlate({width:h.width,height:h.height,rotateX:L.p*Je,rotateY:-P.p*Je,capture:1-(1-N.video.mix)*(1-N.cam.mix),glare:U.glare*M.p,pointerX:re.x,pointerY:re.y,settings:U})}(Ke||ge)&&ne&&ve&&($=requestAnimationFrame(Fe))},O=()=>{$||he||!ne||!ve||(me=performance.now(),$=requestAnimationFrame(Fe))};q.current=O;const Ce=(t,a,u=!0)=>{P.target=p(t,-1,1),L.target=p(a,-1,1),M.target=u?1:0,de=0,O()},xe=t=>{const a=c.getBoundingClientRect();if(!a.width||!a.height)return;const u=(t.clientX-a.left)/a.width*2-1,x=(t.clientY-a.top)/a.height*2-1;re.x=u*h.width*.5,re.y=x*h.height*.5,Ce(u,x)},De=()=>Ce(0,0,!1),We=t=>{t.pointerType==="mouse"&&xe(t)},ze=t=>{(t.pointerType==="mouse"||t.pointerId===se)&&xe(t)},Be=t=>{t.pointerType==="mouse"&&De()},je=t=>{t.pointerType!=="mouse"&&(se=t.pointerId,xe(t))},fe=t=>{t.pointerId===se&&(se=null,De())};c.addEventListener("pointerenter",We),c.addEventListener("pointermove",ze),c.addEventListener("pointerleave",Be),c.addEventListener("pointerdown",je),c.addEventListener("pointerup",fe),c.addEventListener("pointercancel",fe);const ke=t=>{t.preventDefault(),he=!0,cancelAnimationFrame($),$=0},Ge=()=>at(t=>t+1);y.addEventListener("webglcontextlost",ke),y.addEventListener("webglcontextrestored",Ge);const Oe=new ResizeObserver(()=>{Ie(),O()});Oe.observe(C),Ie();const Ve=new IntersectionObserver(t=>{if(ne=t.some(a=>a.isIntersecting),!ee)for(const a of[D,T])ne&&(a.currentSrc||a.srcObject)?a.play().catch(()=>{}):!ne&&a.currentSrc&&!a.srcObject&&a.pause();O()});Ve.observe(c);const Xe=()=>{ve=document.visibilityState!=="hidden",O()};document.addEventListener("visibilitychange",Xe);const qe=()=>O(),$e=["loadeddata","playing","seeked","emptied","error"];for(const t of[D,T])for(const a of $e)t.addEventListener(a,qe);return oe.current.intro&&!ee&&Se===0&&(P.p=.62,L.p=-.55,M.p=1,re.x=.62*h.width*.5,re.y=-.55*h.height*.5,ie=0,Pe=performance.now(),de=performance.now()+dt),Ne(),O(),()=>{cancelAnimationFrame($),q.current=null,Oe.disconnect(),Ve.disconnect(),document.removeEventListener("visibilitychange",Xe),c.removeEventListener("pointerenter",We),c.removeEventListener("pointermove",ze),c.removeEventListener("pointerleave",Be),c.removeEventListener("pointerdown",je),c.removeEventListener("pointerup",fe),c.removeEventListener("pointercancel",fe),y.removeEventListener("webglcontextlost",ke),y.removeEventListener("webglcontextrestored",Ge);for(const t of[D,T])for(const a of $e)t.removeEventListener(a,qe);te?.dispose()}},[Se]),g.useEffect(()=>{const c=F.current;if(c){if(!K){c.removeAttribute("src"),c.load(),q.current?.();return}return c.src=K,window.matchMedia("(prefers-reduced-motion: reduce)").matches||c.play().catch(()=>{}),q.current?.(),()=>c.pause()}},[K]),g.useEffect(()=>{const c=o.current;if(!B||!c)return;const C=navigator.mediaDevices;if(!C||!C.getUserMedia){ue.current?.(new Error("Camera access is not available in this browser."));return}let y=null,D=!1;return C.getUserMedia({video:{facingMode:"user",width:{ideal:640},height:{ideal:480}},audio:!1}).then(T=>{if(D){T.getTracks().forEach(ee=>ee.stop());return}y=T,c.srcObject=T,c.play().catch(()=>{}),q.current?.()}).catch(T=>{D||ue.current?.(T)}),()=>{D=!0,y?.getTracks().forEach(T=>T.stop()),c.srcObject=null,q.current?.()}},[B]);const le=Math.max(0,E),ot={...ut[_e],"--rc-width":Ze(Z),"--rc-height":Ze(S),"--rc-radius":`${le}px`,"--rc-pad":`${Math.round(p(le*.8,16,22))}px`,"--rc-tile-radius":`${Math.round(p(le*.5,8,14))}px`,"--rc-status":f};return d.jsxs("div",{ref:_,className:`reflective-card ${G}`.trim(),style:{...ot,...v},children:[d.jsxs("div",{ref:A,className:"reflective-card__body",children:[d.jsx("canvas",{ref:I,className:"reflective-card__canvas","aria-hidden":"true"}),d.jsx("div",{className:"reflective-card__content",children:w??d.jsxs(d.Fragment,{children:[(s||n)&&d.jsxs("div",{className:"reflective-card__header",children:[s&&d.jsxs("span",{className:"reflective-card__badge",children:[d.jsx(Qe,{icon:st,size:16,strokeWidth:1.8}),s]}),n&&d.jsxs("span",{className:"reflective-card__status",children:[d.jsx("span",{className:"reflective-card__dot"}),n]})]}),d.jsxs("div",{className:"reflective-card__identity",children:[r&&d.jsx("h3",{className:"reflective-card__name",children:r}),e&&d.jsx("p",{className:"reflective-card__role",children:e})]}),(m||R)&&d.jsxs("div",{className:"reflective-card__footer",children:[d.jsxs("div",{className:"reflective-card__id",children:[m&&d.jsx("span",{className:"reflective-card__label",children:m}),R&&d.jsx("span",{className:"reflective-card__value",children:R})]}),d.jsx("span",{className:"reflective-card__tile",children:d.jsx(Qe,{icon:ft,size:22,strokeWidth:1.6})})]})]})}),d.jsx("span",{className:"reflective-card__rim"})]}),d.jsx("video",{ref:F,className:"reflective-card__media",muted:!0,loop:!0,playsInline:!0,crossOrigin:"anonymous","aria-hidden":"true"}),d.jsx("video",{ref:o,className:"reflective-card__media",muted:!0,playsInline:!0,"aria-hidden":"true"})]})},wt=g.memo(bt);export{wt as default};
