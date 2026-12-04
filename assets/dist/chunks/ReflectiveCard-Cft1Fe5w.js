import{r as g,j as d}from"./react-CUuyZoC8.js";import{H as et,u as ut,m as lt}from"./icons-DBmKoQ35.js";import"./helpers-CUz_VXi_.js";const dt={dark:{"--rc-base":"#1d1c22","--rc-shadow":"0 22px 44px -20px rgba(0, 0, 0, 0.8), 0 6px 16px -8px rgba(0, 0, 0, 0.5)","--rc-ink":"#f4f4f5","--rc-muted":"rgba(244, 244, 245, 0.6)","--rc-tile":"linear-gradient(180deg, #3a3644 0%, #27242f 100%)","--rc-tile-edge":"rgba(255, 255, 255, 0.07)","--rc-tile-highlight":"rgba(255, 255, 255, 0.12)","--rc-tile-shadow":"0 4px 10px -4px rgba(0, 0, 0, 0.7)","--rc-rim":"rgba(255, 255, 255, 0.07)","--rc-rim-highlight":"rgba(255, 255, 255, 0.1)"},light:{"--rc-base":"#e7e7ea","--rc-shadow":"0 22px 44px -22px rgba(24, 24, 27, 0.3), 0 6px 16px -10px rgba(24, 24, 27, 0.16)","--rc-ink":"#18181b","--rc-muted":"rgba(24, 24, 27, 0.6)","--rc-tile":"linear-gradient(180deg, #ffffff 0%, #f6f6f8 100%)","--rc-tile-edge":"rgba(24, 24, 27, 0.08)","--rc-tile-highlight":"rgba(255, 255, 255, 1)","--rc-tile-shadow":"0 4px 10px -5px rgba(24, 24, 27, 0.25)","--rc-rim":"rgba(24, 24, 27, 0.08)","--rc-rim-highlight":"rgba(255, 255, 255, 0.8)"}},mt=900,Te=1.2,vt=1400,ht=.35,pt=`#version 300 es
in vec2 aPosition;
out vec2 vUv;
void main() {
  vUv = aPosition * 0.5 + 0.5;
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,xt=`#version 300 es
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
}`,gt=`#version 300 es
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
}`,Et=`#version 300 es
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

const float VIEW = ${mt.toFixed(1)};
const float OVERSCAN = ${Te.toFixed(2)};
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
}`,p=(r,e,s)=>Math.min(s,Math.max(e,r)),tt=r=>typeof r=="number"?`${r}px`:r,bt=r=>{const e=String(r||"").trim(),s=/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(e);if(s){const f=s[1].length===3?s[1].replace(/./g,m=>m+m):s[1];return[0,2,4].map(m=>parseInt(f.slice(m,m+2),16)/255)}const n=/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i.exec(e);return n?[n[1],n[2],n[3]].map(f=>p(parseFloat(f)/255,0,1)):[1,1,1]},rt=(r,e,s)=>{const n=r.createShader(e);return n?(r.shaderSource(n,s),r.compileShader(n),r.getShaderParameter(n,r.COMPILE_STATUS)?n:(console.error(r.getShaderInfoLog(n)),r.deleteShader(n),null)):null},ye=(r,e)=>{const s=rt(r,r.VERTEX_SHADER,pt),n=rt(r,r.FRAGMENT_SHADER,e),f=s&&n?r.createProgram():null;if(!s||!n||!f)return s&&r.deleteShader(s),n&&r.deleteShader(n),null;if(r.attachShader(f,s),r.attachShader(f,n),r.bindAttribLocation(f,0,"aPosition"),r.linkProgram(f),r.deleteShader(s),r.deleteShader(n),!r.getProgramParameter(f,r.LINK_STATUS))return console.error(r.getProgramInfoLog(f)),r.deleteProgram(f),null;const m={},R=r.getProgramParameter(f,r.ACTIVE_UNIFORMS);for(let w=0;w<R;w++){const B=r.getActiveUniform(f,w);B&&(m[B.name]=r.getUniformLocation(f,B.name))}return{program:f,uniforms:m}},at=(r,e,s,n)=>{const f=r/Math.max(1,e),m=f>s?s/f:1,R=f>s?1:f/s,w=n?-m:m;return[w,-R,.5-w*.5,.5+R*.5]},ot=(r,e,s,n)=>{const f=r/Math.max(1,e),m=r*(f>n?n/f:1);return Math.max(0,Math.log2(Math.max(1,m/Math.max(1,s)))-.5)},yt=r=>{const e=r.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"});if(!e)return null;const s=ye(e,xt),n=ye(e,gt),f=ye(e,Et);if(!s||!n||!f){for(const o of[s,n,f])o&&e.deleteProgram(o.program);return null}const m=(o,l)=>{const E=e.createTexture();return e.bindTexture(e.TEXTURE_2D,E),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,o?e.LINEAR_MIPMAP_LINEAR:e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,l),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,l),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,1,1,0,e.RGBA,e.UNSIGNED_BYTE,new Uint8Array([0,0,0,255])),E},R=()=>{const o=m(!1,e.MIRRORED_REPEAT),l=e.createFramebuffer();return e.bindFramebuffer(e.FRAMEBUFFER,l),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,o,0),e.bindFramebuffer(e.FRAMEBUFFER,null),{texture:o,framebuffer:l,width:1,height:1}},w=(o,l,E)=>{o.width===l&&o.height===E||(o.width=l,o.height=E,e.bindTexture(e.TEXTURE_2D,o.texture),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,l,E,0,e.RGBA,e.UNSIGNED_BYTE,null))},B=e.createVertexArray();e.bindVertexArray(B);const ne=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,ne),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0),e.disable(e.BLEND),e.disable(e.DEPTH_TEST);const V={video:m(!0,e.CLAMP_TO_EDGE),cam:m(!0,e.CLAMP_TO_EDGE)},j=R(),X=R(),C=R(),ce=new Float32Array(9),J=(o,l)=>(e.bindFramebuffer(e.FRAMEBUFFER,o?o.framebuffer:null),e.viewport(0,0,o?o.width:r.width,o?o.height:r.height),e.useProgram(l.program),l.uniforms),q=(o,l)=>{e.activeTexture(e.TEXTURE0+o),e.bindTexture(e.TEXTURE_2D,l)};return{upload:(o,l)=>{try{return e.bindTexture(e.TEXTURE_2D,V[o]),e.pixelStorei(e.UNPACK_FLIP_Y_WEBGL,!1),e.pixelStorei(e.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!1),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,l),e.generateMipmap(e.TEXTURE_2D),!0}catch{return!1}},renderEnv:({width:o,height:l,scale:E,blur:k,roughness:Q,video:S,cam:b})=>{const G=p(2.5/Math.max(k,.01),.12,E),v=Math.max(8,Math.ceil(o*Te*G)),U=Math.max(8,Math.ceil(l*Te*G));w(j,v,U),w(X,v,U),w(C,v,U);const I=o/Math.max(1,l),M=1-(1-S.mix)*(1-b.mix),D=M>0?b.mix/M:0;let i=J(j,s);q(0,V.video),q(1,V.cam),e.uniform1i(i.uVideo,0),e.uniform1i(i.uCam,1),e.uniform4fv(i.uVideoMap,S.ready?at(S.width,S.height,I,!1):[1,1,0,0]),e.uniform4fv(i.uCamMap,b.ready?at(b.width,b.height,I,!0):[1,1,0,0]),e.uniform2f(i.uWeights,S.ready&&M>0?1-D:0,b.ready?D:0),e.uniform2f(i.uLod,S.ready?ot(S.width,S.height,v,I):0,b.ready?ot(b.width,b.height,v,I):0),e.drawArrays(e.TRIANGLES,0,3),i=J(X,n),q(0,j.texture),e.uniform1i(i.uTexture,0),e.uniform2f(i.uStep,1/v,0),e.uniform1f(i.uSigma,k*G),e.drawArrays(e.TRIANGLES,0,3),i=J(C,n),q(0,X.texture),e.uniform1i(i.uTexture,0),e.uniform2f(i.uStep,0,1/U),e.uniform1f(i.uSigma,(k*(1+1.5*Q)+10*Q)*G),e.drawArrays(e.TRIANGLES,0,3)},renderPlate:({width:o,height:l,rotateX:E,rotateY:k,capture:Q,glare:S,pointerX:b,pointerY:G,settings:v})=>{const U=Math.cos(E),I=Math.sin(E),M=Math.cos(k),D=Math.sin(k);ce.set([M,I*D,-U*D,0,U,I,D,-I*M,U*M]);const i=J(null,f);q(0,C.texture),e.uniform1i(i.uEnv,0),e.uniform2f(i.uEnvSize,C.width,C.height),e.uniform2f(i.uSize,o,l),e.uniform1f(i.uRadius,v.radius),e.uniform1f(i.uScale,r.width/Math.max(1,o)),e.uniformMatrix3fv(i.uRotate,!1,ce),e.uniform1f(i.uCapture,Q),e.uniform1f(i.uBlur,v.blurStrength),e.uniform1f(i.uRough,v.roughness),e.uniform1f(i.uMetal,v.metalness),e.uniform3fv(i.uTint,v.tint),e.uniform1f(i.uGray,v.grayscale),e.uniform1f(i.uWarp,v.warp),e.uniform1f(i.uWarpScale,v.warpScale),e.uniform1f(i.uShine,v.shine),e.uniform1f(i.uBevel,v.bevel),e.uniform1f(i.uGlare,S),e.uniform2f(i.uPointer,b,G),e.uniform1f(i.uTheme,v.theme),e.drawArrays(e.TRIANGLES,0,3)},dispose:()=>{if(!e.isContextLost()){for(const o of[j,X,C])e.deleteFramebuffer(o.framebuffer),e.deleteTexture(o.texture);e.deleteTexture(V.video),e.deleteTexture(V.cam),e.deleteBuffer(ne),e.deleteVertexArray(B);for(const o of[s,n,f])e.deleteProgram(o.program)}}}},Tt=({name:r="Alexander Doe",role:e="Senior Developer",badge:s="Verified",status:n="Active",statusColor:f="#22c55e",idLabel:m="ID number",idValue:R="8901 2345 6789",badgeIcon:w,tileIcon:B,children:ne,theme:V="dark",videoSrc:j,webcam:X=!1,onWebcamError:C,tint:ce="#ffffff",metalness:J=1,roughness:q=.3,blurStrength:Re=6,grayscale:we=1,warp:Se=.6,warpScale:_e=1,shine:o=1,bevel:l=3,glare:E=.5,enableTilt:k=!0,tiltStrength:Q=12,intro:S=!0,width:b=320,height:G=500,radius:v=24,className:U="",style:I})=>{const M=g.useRef(null),D=g.useRef(null),i=g.useRef(null),ue=g.useRef(null),le=g.useRef(null),$=g.useRef(null),de=g.useRef(C),[Me,it]=g.useState(0),Ae=V==="light"?"light":"dark",Pe={tint:bt(ce).map(c=>Math.pow(c,2.2)),metalness:p(J,0,1),roughness:p(q,0,1),blurStrength:p(Re,0,40),grayscale:p(we,0,1),warp:p(Se,0,2),warpScale:p(_e,.2,4),shine:p(o,0,3),bevel:p(l,0,16),glare:p(E,0,1),enableTilt:k,tiltStrength:p(Q,0,30),radius:Math.max(0,v),theme:Ae==="light"?1:0,intro:S},ae=g.useRef(Pe);ae.current=Pe,de.current=C,g.useEffect(()=>{$.current?.()}),g.useLayoutEffect(()=>{const c=M.current;!c||!ae.current.intro||window.matchMedia("(prefers-reduced-motion: reduce)").matches||(c.style.setProperty("--rc-presence","0"),c.style.setProperty("--rc-lift","14px"))},[]),g.useEffect(()=>{const c=M.current,F=D.current,y=i.current,W=ue.current,T=le.current;if(!c||!F||!y||!W||!T)return;const Z=window.matchMedia("(prefers-reduced-motion: reduce)").matches,ee=yt(y),A={p:0,v:0,target:0},P={p:0,v:0,target:0},_={p:0,target:0},te={x:0,y:0},h={width:F.offsetWidth,height:F.offsetHeight,scale:1},Le=t=>({element:t,src:"",time:-1,ready:!1,failed:!1,width:0,height:0,mix:0}),L={video:Le(W),cam:Le(T)};let oe=1,Ne=0,ve=0,se=null,H=0,he=0,ie=!0,pe=document.visibilityState!=="hidden",xe=!1,Ue="",Y=!1;const Ie=()=>{const{enableTilt:t,tiltStrength:a}=ae.current,u=t&&!Z?a:0,x=c.style;x.setProperty("--rc-rotate-x",`${(P.p*u).toFixed(3)}deg`),x.setProperty("--rc-rotate-y",`${(-A.p*u).toFixed(3)}deg`);const K=1-Math.pow(1-oe,3);x.setProperty("--rc-presence",K.toFixed(4)),x.setProperty("--rc-lift",`${((1-K)*14).toFixed(2)}px`)},Fe=(t,a)=>{const u=a.element,x=u.srcObject?"stream":u.currentSrc;if(x!==a.src&&(a.src=x,a.failed=!1,a.time=-1),!x)return a.ready=!1,!1;if(u.error)return a.failed=!0,!1;if(u.readyState<2||!u.videoWidth)return!1;const K=u.currentTime;return a.ready&&K===a.time?!1:!ee||!ee.upload(t,u)?(a.failed=!0,!1):(a.time=K,a.width=u.videoWidth,a.height=u.videoHeight,a.ready=!0,!0)},ct=(t,a)=>{const u=t.ready&&!t.failed&&t.src?1:0,x=t.mix;return t.mix+=(u-t.mix)*(1-Math.exp(-a/ht)),Math.abs(u-t.mix)<.002&&(t.mix=u),t.mix!==x};let ge=!1;const st=()=>{h.width=F.offsetWidth,h.height=F.offsetHeight,h.scale=Math.min(window.devicePixelRatio||1,2);const t=Math.max(1,Math.round(h.width*h.scale)),a=Math.max(1,Math.round(h.height*h.scale));(y.width!==t||y.height!==a)&&(y.width=t,y.height=a),Y=!0},Ce=()=>{ge=!0,O()},De=t=>{if(H=0,ge&&(ge=!1,st()),xe)return;const a=Math.min(.05,(t-he)/1e3||0);he=t;const u=t<ve,x=u?24:120,K=u?9:16,Ke=Math.max(1,Math.ceil(a/(1/120))),Je=a/Ke;for(let N=0;N<Ke;N++)for(const z of[A,P])z.v+=(x*(z.target-z.p)-K*z.v)*Je,z.p+=z.v*Je;const ft=_.target>_.p?.18:u?.9:.45;_.p+=(_.target-_.p)*(1-Math.exp(-a/ft)),oe<1&&(oe=p((t-Ne)/650,0,1));const Qe=Math.abs(A.target-A.p)>5e-4||Math.abs(P.target-P.p)>5e-4||Math.abs(A.v)>5e-4||Math.abs(P.v)>5e-4||Math.abs(_.target-_.p)>.002||oe<1;Qe||(A.p=A.target,P.p=P.target,A.v=0,P.v=0,_.p=_.target),Ie();let be=!1;if(ee){L.cam.mix<1&&Fe("video",L.video)&&(Y=!0),Fe("cam",L.cam)&&(Y=!0);for(const re of[L.video,L.cam])re.src&&!re.failed&&!re.element.paused&&(be=!0),ct(re,a)&&(Y=!0),re.mix>0&&re.mix<1&&(be=!0);const N=ae.current,z=`${N.blurStrength}|${N.roughness}|${h.width}|${h.height}|${h.scale}`;z!==Ue&&(Ue=z,Y=!0),Y&&(L.video.mix>0||L.cam.mix>0)&&ee.renderEnv({width:h.width,height:h.height,scale:h.scale,blur:N.blurStrength,roughness:N.roughness,video:L.video,cam:L.cam}),Y=!1;const Ze=(N.enableTilt&&!Z?N.tiltStrength:0)*(Math.PI/180);ee.renderPlate({width:h.width,height:h.height,rotateX:P.p*Ze,rotateY:-A.p*Ze,capture:1-(1-L.video.mix)*(1-L.cam.mix),glare:N.glare*_.p,pointerX:te.x,pointerY:te.y,settings:N})}(Qe||be)&&ie&&pe&&(H=requestAnimationFrame(De))},O=()=>{H||xe||!ie||!pe||(he=performance.now(),H=requestAnimationFrame(De))};$.current=O;const We=(t,a,u=!0)=>{A.target=p(t,-1,1),P.target=p(a,-1,1),_.target=u?1:0,ve=0,O()},Ee=t=>{const a=c.getBoundingClientRect();if(!a.width||!a.height)return;const u=(t.clientX-a.left)/a.width*2-1,x=(t.clientY-a.top)/a.height*2-1;te.x=u*h.width*.5,te.y=x*h.height*.5,We(u,x)},ze=()=>We(0,0,!1),Be=t=>{t.pointerType==="mouse"&&Ee(t)},je=t=>{(t.pointerType==="mouse"||t.pointerId===se)&&Ee(t)},ke=t=>{t.pointerType==="mouse"&&ze()},Ge=t=>{t.pointerType!=="mouse"&&(se=t.pointerId,Ee(t))},fe=t=>{t.pointerId===se&&(se=null,ze())};c.addEventListener("pointerenter",Be),c.addEventListener("pointermove",je),c.addEventListener("pointerleave",ke),c.addEventListener("pointerdown",Ge),c.addEventListener("pointerup",fe),c.addEventListener("pointercancel",fe);const Oe=t=>{t.preventDefault(),xe=!0,cancelAnimationFrame(H),H=0},Ve=()=>it(t=>t+1);y.addEventListener("webglcontextlost",Oe),y.addEventListener("webglcontextrestored",Ve);const Xe=new ResizeObserver(()=>{Ce(),O()});Xe.observe(F),Ce();const qe=new IntersectionObserver(t=>{if(ie=t.some(a=>a.isIntersecting),!Z)for(const a of[W,T])ie&&(a.currentSrc||a.srcObject)?a.play().catch(()=>{}):!ie&&a.currentSrc&&!a.srcObject&&a.pause();O()});qe.observe(c);const $e=()=>{pe=document.visibilityState!=="hidden",O()};document.addEventListener("visibilitychange",$e);const He=()=>O(),Ye=["loadeddata","playing","seeked","emptied","error"];for(const t of[W,T])for(const a of Ye)t.addEventListener(a,He);return ae.current.intro&&!Z&&Me===0&&(A.p=.62,P.p=-.55,_.p=1,te.x=.62*h.width*.5,te.y=-.55*h.height*.5,oe=0,Ne=performance.now(),ve=performance.now()+vt),Ie(),O(),()=>{cancelAnimationFrame(H),$.current=null,Xe.disconnect(),qe.disconnect(),document.removeEventListener("visibilitychange",$e),c.removeEventListener("pointerenter",Be),c.removeEventListener("pointermove",je),c.removeEventListener("pointerleave",ke),c.removeEventListener("pointerdown",Ge),c.removeEventListener("pointerup",fe),c.removeEventListener("pointercancel",fe),y.removeEventListener("webglcontextlost",Oe),y.removeEventListener("webglcontextrestored",Ve);for(const t of[W,T])for(const a of Ye)t.removeEventListener(a,He);ee?.dispose()}},[Me]),g.useEffect(()=>{const c=ue.current;if(c){if(!j){c.removeAttribute("src"),c.load(),$.current?.();return}return c.src=j,window.matchMedia("(prefers-reduced-motion: reduce)").matches||c.play().catch(()=>{}),$.current?.(),()=>c.pause()}},[j]),g.useEffect(()=>{const c=le.current;if(!X||!c)return;const F=navigator.mediaDevices;if(!F||!F.getUserMedia){de.current?.(new Error("Camera access is not available in this browser."));return}let y=null,W=!1;return F.getUserMedia({video:{facingMode:"user",width:{ideal:640},height:{ideal:480}},audio:!1}).then(T=>{if(W){T.getTracks().forEach(Z=>Z.stop());return}y=T,c.srcObject=T,c.play().catch(()=>{}),$.current?.()}).catch(T=>{W||de.current?.(T)}),()=>{W=!0,y?.getTracks().forEach(T=>T.stop()),c.srcObject=null,$.current?.()}},[X]);const me=Math.max(0,v),nt={...dt[Ae],"--rc-width":tt(b),"--rc-height":tt(G),"--rc-radius":`${me}px`,"--rc-pad":`${Math.round(p(me*.8,16,22))}px`,"--rc-tile-radius":`${Math.round(p(me*.5,8,14))}px`,"--rc-status":f};return d.jsxs("div",{ref:M,className:`reflective-card ${U}`.trim(),style:{...nt,...I},children:[d.jsxs("div",{ref:D,className:"reflective-card__body",children:[d.jsx("canvas",{ref:i,className:"reflective-card__canvas","aria-hidden":"true"}),d.jsx("div",{className:"reflective-card__content",children:ne??d.jsxs(d.Fragment,{children:[(s||n)&&d.jsxs("div",{className:"reflective-card__header",children:[s&&d.jsxs("span",{className:"reflective-card__badge",children:[w??d.jsx(et,{icon:ut,size:16,strokeWidth:1.8}),s]}),n&&d.jsxs("span",{className:"reflective-card__status",children:[d.jsx("span",{className:"reflective-card__dot"}),n]})]}),d.jsxs("div",{className:"reflective-card__identity",children:[r&&d.jsx("h3",{className:"reflective-card__name",children:r}),e&&d.jsx("p",{className:"reflective-card__role",children:e})]}),(m||R)&&d.jsxs("div",{className:"reflective-card__footer",children:[d.jsxs("div",{className:"reflective-card__id",children:[m&&d.jsx("span",{className:"reflective-card__label",children:m}),R&&d.jsx("span",{className:"reflective-card__value",children:R})]}),d.jsx("span",{className:"reflective-card__tile",children:B??d.jsx(et,{icon:lt,size:22,strokeWidth:1.6})})]})]})}),d.jsx("span",{className:"reflective-card__rim"})]}),d.jsx("video",{ref:ue,className:"reflective-card__media",muted:!0,loop:!0,playsInline:!0,crossOrigin:"anonymous","aria-hidden":"true"}),d.jsx("video",{ref:le,className:"reflective-card__media",muted:!0,playsInline:!0,"aria-hidden":"true"})]})},_t=g.memo(Tt);export{_t as default};
