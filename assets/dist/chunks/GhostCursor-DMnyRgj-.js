import{r as D,j as Ne}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const st=`#version 300 es
in vec2 aPosition;
out vec2 vUv;
void main() {
  vUv = aPosition * 0.5 + 0.5;
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,lt=`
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
`,mt=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;
uniform sampler2D uState;
uniform vec2 uSize;
uniform float uDt;
uniform float uTime;
uniform float uDecay;
uniform float uDrag;
uniform vec2 uDrift;
uniform float uTurbulence;
uniform float uSwirl;
uniform vec2 uFrom;
uniform vec2 uTo;
uniform float uRadius;
uniform float uTrail;
uniform float uIdle;
uniform vec2 uVelocity;
uniform vec4 uPuff;
${lt}
float erf(float x) {
  float x2 = x * x;
  return sign(x) * sqrt(1.0 - exp(-x2 * (1.2732395 + 0.147 * x2) / (1.0 + 0.147 * x2)));
}
vec2 curl(vec2 p) {
  vec3 a = gradientNoise(p * uSwirl + vec2(uTime * 0.11, -uTime * 0.07));
  vec3 b = gradientNoise(p * uSwirl * 2.03 + vec2(-uTime * 0.13, uTime * 0.09) + 17.3);
  vec2 g = a.yz + b.yz * 0.5;
  return vec2(g.y, -g.x);
}
vec4 fetch(vec2 p) {
  if (p.x < 0.0 || p.y < 0.0 || p.x > uSize.x || p.y > uSize.y) return vec4(0.0);
  return texture(uState, p / uSize);
}
void main() {
  vec2 p = gl_FragCoord.xy;
  vec4 here = texture(uState, vUv);
  vec2 flow = here.gb + curl(p) * uTurbulence + uDrift;
  vec4 state = fetch(p - flow * uDt);
  float density = state.r * uDecay;
  vec2 velocity = state.gb * uDrag;

  float sigma = max(uRadius, 0.5);
  vec2 ab = uTo - uFrom;
  float len = length(ab);
  float trail = 0.0;
  if (len > 0.25) {
    vec2 dir = ab / len;
    vec2 ap = p - uFrom;
    float along = dot(ap, dir);
    float across = dot(ap, vec2(-dir.y, dir.x));
    float k = 1.4142136 * sigma;
    trail = exp(-across * across / (2.0 * sigma * sigma)) * 0.5 * (erf(along / k) - erf((along - len) / k));
  }
  vec2 dh = p - uTo;
  float head = exp(-dot(dh, dh) / (2.0 * sigma * sigma));
  density += uTrail * trail + uIdle * uDt * head;
  velocity += (uVelocity - velocity) * clamp(trail * 0.65, 0.0, 1.0);

  if (uPuff.w > 0.0) {
    vec2 d = p - uPuff.xy;
    float r2 = dot(d, d);
    float g = exp(-r2 / (2.0 * uPuff.z * uPuff.z));
    density += uPuff.w * g;
    velocity += (r2 > 0.0001 ? d / sqrt(r2) : vec2(0.0)) * g * uPuff.w * uPuff.z * 2.2;
  }

  fragColor = vec4(clamp(density, 0.0, 6.0), velocity, 1.0);
}`,vt=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;
uniform sampler2D uState;
uniform vec2 uSimSize;
uniform vec2 uView;
uniform vec2 uHead;
uniform float uHeadSize;
uniform float uHeadAmount;
uniform float uTime;
uniform vec3 uColor;
uniform float uDetail;
uniform float uNoiseScale;
uniform vec2 uFlow;
uniform float uBrightness;
uniform float uTheme;

float hash(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}
float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  f = f * f * (3.0 - 2.0 * f);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), f.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), f.x), f.y);
}
float fbm(vec2 p) {
  float v = 0.0;
  float a = 0.5;
  mat2 m = mat2(0.8776, 0.4794, -0.4794, 0.8776);
  for (int i = 0; i < 4; i++) {
    v += a * noise(p);
    p = m * p * 2.0;
    a *= 0.5;
  }
  return v;
}
float fbm5(vec2 p) {
  float v = 0.0;
  float a = 0.5;
  mat2 m = mat2(0.8776, 0.4794, -0.4794, 0.8776);
  for (int i = 0; i < 5; i++) {
    v += a * noise(p);
    p = m * p * 2.0;
    a *= 0.52;
  }
  return v;
}
vec4 cubic(sampler2D tex, vec2 uv, vec2 size) {
  vec2 st = uv * size - 0.5;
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
  vec2 c0 = (i + 0.5 + w1 / g0 - 1.0) / size;
  vec2 c1 = (i + 0.5 + w3 / g1 + 1.0) / size;
  vec4 a = texture(tex, c0) * g0.x + texture(tex, vec2(c1.x, c0.y)) * g1.x;
  vec4 b = texture(tex, vec2(c0.x, c1.y)) * g0.x + texture(tex, c1) * g1.x;
  return a * g0.y + b * g1.y;
}
float field(vec2 uv, vec2 p) {
  vec2 d = p - uHead;
  return cubic(uState, uv, uSimSize).r + uHeadAmount * exp(-dot(d, d) / (2.0 * uHeadSize * uHeadSize));
}
void main() {
  vec2 p = vUv * uView;
  float density = field(vUv, p);
  if (density < 0.002) {
    fragColor = vec4(0.0);
    return;
  }
  vec2 step = vec2(1.5) / uSimSize;
  float dx = field(vUv + vec2(step.x, 0.0), p + vec2(step.x * uView.x, 0.0)) - field(vUv - vec2(step.x, 0.0), p - vec2(step.x * uView.x, 0.0));
  float dy = field(vUv + vec2(0.0, step.y), p + vec2(0.0, step.y * uView.y)) - field(vUv - vec2(0.0, step.y), p - vec2(0.0, step.y * uView.y));

  vec2 n = (p + uFlow) * uNoiseScale;
  float t = uTime;
  vec2 q = vec2(fbm(n + t * 0.1), fbm(n + vec2(5.2, 1.3) + t * 0.1));
  vec2 r = vec2(fbm(n + q * 1.8 + vec2(1.7, 9.2) + t * 0.15), fbm(n + q * 1.8 + vec2(8.3, 2.8) + t * 0.15));
  float smoke = fbm5(n + r * 1.1);
  float wisp = pow(smoothstep(0.18, 0.82, smoke), 2.0) * 2.8;
  float body = density * mix(1.0, wisp, uDetail);
  float cloud = body * smoothstep(0.0, 0.32, body) * 1.15;
  if (cloud <= 0.0) {
    fragColor = vec4(0.0);
    return;
  }

  vec3 normal = normalize(vec3(-dx * 2.2, -dy * 2.2, 1.0) + vec3((q - 0.5) * 0.35 * uDetail, 0.0));
  float light = 0.7 + 0.5 * max(dot(normal, normalize(vec3(-0.35, 0.55, 0.75))), 0.0);
  float core = smoothstep(0.7, 2.2, cloud);

  vec3 tint = mix(uColor * light, mix(uColor, vec3(1.0), 0.55) * light, core);
  vec3 ink = mix(uColor, uColor * 0.78, core * 0.6) * (1.12 - 0.12 * light);
  vec3 color = mix(tint * uBrightness, ink, uTheme) * cloud;
  fragColor = vec4(color, cloud);
}`,dt=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;
uniform sampler2D uSource;
uniform vec2 uTexel;
uniform float uThreshold;
void main() {
  vec4 a = texture(uSource, vUv + uTexel * vec2(-0.5, -0.5));
  vec4 b = texture(uSource, vUv + uTexel * vec2(0.5, -0.5));
  vec4 c = texture(uSource, vUv + uTexel * vec2(-0.5, 0.5));
  vec4 d = texture(uSource, vUv + uTexel * vec2(0.5, 0.5));
  vec4 color = (a + b + c + d) * 0.25;
  float peak = max(color.r, max(color.g, color.b));
  float keep = peak > 0.0 ? max(peak - uThreshold, 0.0) / peak : 0.0;
  fragColor = color * keep;
}`,ht=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;
uniform sampler2D uSource;
uniform vec2 uDirection;
void main() {
  vec4 color = texture(uSource, vUv) * 0.181862;
  color += (texture(uSource, vUv + uDirection * 1.423135) + texture(uSource, vUv - uDirection * 1.423135)) * 0.284316;
  color += (texture(uSource, vUv + uDirection * 3.326702) + texture(uSource, vUv - uDirection * 3.326702)) * 0.106598;
  color += (texture(uSource, vUv + uDirection * 5.242989) + texture(uSource, vUv - uDirection * 5.242989)) * 0.018156;
  fragColor = color;
}`,xt=`#version 300 es
precision highp float;
in vec2 vUv;
out vec4 fragColor;
uniform sampler2D uShade;
uniform sampler2D uBloom0;
uniform sampler2D uBloom1;
uniform sampler2D uBloom2;
uniform vec2 uShadeSize;
uniform vec3 uWeights;
uniform float uBloom;
uniform float uPresence;
uniform float uGrain;
uniform float uEdge;
uniform float uTime;
uniform float uTheme;
uniform vec3 uColor;

float hash(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}
vec4 cubic(sampler2D tex, vec2 uv, vec2 size) {
  vec2 st = uv * size - 0.5;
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
  vec2 c0 = (i + 0.5 + w1 / g0 - 1.0) / size;
  vec2 c1 = (i + 0.5 + w3 / g1 + 1.0) / size;
  vec4 a = texture(tex, c0) * g0.x + texture(tex, vec2(c1.x, c0.y)) * g1.x;
  vec4 b = texture(tex, vec2(c0.x, c1.y)) * g0.x + texture(tex, c1) * g1.x;
  return a * g0.y + b * g1.y;
}
void main() {
  vec4 shade = cubic(uShade, vUv, uShadeSize);
  vec4 bloom = texture(uBloom0, vUv) * uWeights.x + texture(uBloom1, vUv) * uWeights.y + texture(uBloom2, vUv) * uWeights.z;
  vec2 edge = min(vUv, 1.0 - vUv);
  float vignette = mix(1.0 - uEdge, 1.0, clamp(min(edge.x, edge.y) * 2.0, 0.0, 1.0));
  float fade = uPresence * vignette;
  float grain = hash(gl_FragCoord.xy + fract(uTime * 7.13) * 91.7) - 0.5;
  if (uTheme > 0.5) {
    float coverage = 1.0 - exp(-(shade.a + bloom.a * uBloom * 0.6) * 0.95);
    coverage = clamp(coverage * fade * (1.0 + grain * uGrain * 2.0), 0.0, 1.0);
    vec3 pigment = shade.a > 0.0001 ? clamp(shade.rgb / shade.a, 0.0, 1.0) : uColor;
    fragColor = vec4(pow(pigment, vec3(1.0 / 2.2)) * coverage, coverage);
    return;
  }
  vec3 color = (shade.rgb + bloom.rgb * uBloom) * fade;
  color = pow(1.0 - exp(-color * 0.95), vec3(1.0 / 2.2));
  color += color * grain * uGrain * 2.0;
  color = clamp(color + (hash(gl_FragCoord.xy * 1.37) - 0.5) / 255.0, 0.0, 1.0);
  fragColor = vec4(color, max(color.r, max(color.g, color.b)));
}`,pt=1900,E=(n,y,l)=>Math.min(l,Math.max(y,n)),gt=n=>{const y=String(n||"").trim(),l=/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(y);if(l){const d=l[1].length===3?l[1].replace(/./g,p=>p+p):l[1];return[0,2,4].map(p=>parseInt(d.slice(p,p+2),16)/255)}const f=/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i.exec(y);return f?[f[1],f[2],f[3]].map(d=>E(parseFloat(d)/255,0,1)):[.706,.592,.812]},Oe=(n,y,l)=>{const f=n.createShader(y);return f?(n.shaderSource(f,l),n.compileShader(f),f):null},q=(n,y,l)=>{const f=Oe(n,n.FRAGMENT_SHADER,l),d=y&&f?n.createProgram():null;return!y||!f||!d?(f&&n.deleteShader(f),null):(n.attachShader(d,y),n.attachShader(d,f),n.bindAttribLocation(d,0,"aPosition"),n.linkProgram(d),{program:d,fragment:f,uniforms:{}})},yt=(n,y,l)=>{const f=!!n.getProgramParameter(l.program,n.LINK_STATUS);if(f){const d=n.getProgramParameter(l.program,n.ACTIVE_UNIFORMS);for(let p=0;p<d;p++){const O=n.getActiveUniform(l.program,p);O&&(l.uniforms[O.name]=n.getUniformLocation(l.program,O.name))}}else{const d=[y,l.fragment].filter(p=>!n.getShaderParameter(p,n.COMPILE_STATUS));d.length?d.forEach(p=>console.error(n.getShaderInfoLog(p))):console.error(n.getProgramInfoLog(l.program))}return f},Tt=({color:n="#B497CF",brightness:y=1,size:l=80,trailLength:f=50,inertia:d=.5,turbulence:p=.5,drift:O=.3,detail:Ge=1,grainIntensity:He=.05,bloomStrength:Ve=.6,bloomRadius:Xe=1,bloomThreshold:qe=.025,edgeIntensity:We=0,clickPuff:je=!0,intro:Ke=!0,theme:Ye="dark",mixBlendMode:$e,fadeDelayMs:Je,fadeDurationMs:Qe,maxDevicePixelRatio:Ze=2,targetPixels:et,zIndex:tt=10,className:ot="",style:rt})=>{const le=D.useRef(null),me=D.useRef(null),Z=D.useRef(null),ve=D.useRef(0),[de,it]=D.useState(0),[ee]=D.useState(()=>typeof window<"u"&&("ontouchstart"in window||navigator.maxTouchPoints>0)),he=Ye==="light",xe={color:gt(n).map(U=>Math.pow(U,2.2)),brightness:Math.max(0,y),size:Math.max(8,l),trail:E(f,1,200),inertia:E(d,0,.99),turbulence:E(p,0,2),drift:O,detail:E(Ge,0,1),grain:E(He,0,1),bloom:Math.max(0,Ve),bloomRadius:E(Xe,0,3),threshold:Math.max(0,qe),edge:E(We,0,1),clickPuff:je,intro:Ke,theme:he?1:0,fadeDelay:Math.max(0,Je??(ee?500:1e3)),fadeDuration:Math.max(1,Qe??(ee?1e3:1500)),maxRatio:E(Ze,.25,3),budget:Math.max(5e4,et??(ee?3e5:6e5))},A=D.useRef(xe);A.current=xe,D.useEffect(()=>{Z.current?.()}),D.useEffect(()=>{window.clearTimeout(ve.current);const U=le.current,g=me.current,F=U?.parentElement;if(!U||!g||!F)return;const W=F.style.position,G=getComputedStyle(F).position==="static";G&&(F.style.position="relative");const at=window.matchMedia("(prefers-reduced-motion: reduce)").matches,e=g.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"});if(!e||!e.getExtension("EXT_color_buffer_float")){G&&(F.style.position=W);return}const te=e.getExtension("KHR_parallel_shader_compile"),P=Oe(e,e.VERTEX_SHADER,st),oe=[q(e,P,mt),q(e,P,vt),q(e,P,dt),q(e,P,ht),q(e,P,xt)],[pe,ge,ye,be,we]=oe;let re=!1,ie=!1;const Te=()=>!te||oe.every(o=>!o||e.getProgramParameter(o.program,te.COMPLETION_STATUS_KHR)),j=()=>{if(!e.isContextLost()){if(!re&&!Te()){requestAnimationFrame(j);return}for(const o of oe)o&&(e.deleteShader(o.fragment),e.deleteProgram(o.program));e.deleteShader(P)}};if(!P||!pe||!ge||!ye||!be||!we){j(),G&&(F.style.position=W);return}const L={sim:pe,shade:ge,down:ye,blur:be,composite:we},Ee=()=>{if(!Te())return!1;for(const o of Object.values(L))yt(e,P,o)||(ie=!0);return re=!0,!0};if(te||Ee(),ie){j(),G&&(F.style.position=W);return}const Se=e.createVertexArray();e.bindVertexArray(Se);const Re=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Re),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0),e.disable(e.BLEND),e.disable(e.DEPTH_TEST);const S=()=>{const o=e.createTexture();e.bindTexture(e.TEXTURE_2D,o),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE);const t=e.createFramebuffer();return{texture:o,framebuffer:t,width:0,height:0}},H=(o,t,i)=>o.width===t&&o.height===i?!1:(o.width=t,o.height=i,e.bindTexture(e.TEXTURE_2D,o.texture),e.texImage2D(e.TEXTURE_2D,0,e.RGBA16F,t,i,0,e.RGBA,e.HALF_FLOAT,null),e.bindFramebuffer(e.FRAMEBUFFER,o.framebuffer),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,o.texture,0),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),!0),R=[S(),S()],z=S(),T=[S(),S(),S()],V=[S(),S(),S()],k=(o,t)=>(e.bindFramebuffer(e.FRAMEBUFFER,o?o.framebuffer:null),e.viewport(0,0,o?o.width:g.width,o?o.height:g.height),e.useProgram(t.program),t.uniforms),M=(o,t)=>{e.activeTexture(e.TEXTURE0+o),e.bindTexture(e.TEXTURE_2D,t)},v={width:1,height:1,ratio:1,sim:.25,shade:1},r={x:0,y:0,vx:0,vy:0,px:0,py:0,ready:!1},c={x:0,y:0,inside:!1,moved:-1e9},Me={y:0},ne=[];let b=0,B=0,_=0,N=0,K=0,Y=!0,$=document.visibilityState!=="hidden",ae=!1,J=!0,De=!1,X=A.current.intro&&!at&&de===0,ue=-1;const Ae=()=>{const o=A.current,t=U.getBoundingClientRect(),i=Math.max(1,Math.round(t.width)),m=Math.max(1,Math.round(t.height)),u=Math.min(window.devicePixelRatio||1,o.maxRatio);v.width=i,v.height=m,v.ratio=u;const h=Math.max(1,Math.round(i*u)),s=Math.max(1,Math.round(m*u));(g.width!==h||g.height!==s)&&(g.width=h,g.height=s),v.shade=Math.min(1,Math.sqrt(o.budget/(i*m)));const w=Math.max(8,Math.round(i*v.shade)),a=Math.max(8,Math.round(m*v.shade));H(z,w,a);let x=Math.max(4,Math.round(w/2)),I=Math.max(4,Math.round(a/2));for(let Q=0;Q<3;Q++)H(T[Q],x,I),H(V[Q],x,I),x=Math.max(2,Math.round(x/2)),I=Math.max(2,Math.round(I/2));v.sim=Math.min(.35,220/Math.max(i,m));const Ie=Math.max(16,Math.round(i*v.sim)),ke=Math.max(16,Math.round(m*v.sim));H(R[0],Ie,ke),H(R[1],Ie,ke),J=!0},ut=(o,t)=>{const i=A.current,m=R[B],u=R[1-B],h=v.sim,s=i.size*h*.3,w=Math.exp(-o/(.12+i.trail*.022)),a=k(u,L.sim);M(0,m.texture),e.uniform1i(a.uState,0),e.uniform2f(a.uSize,u.width,u.height),e.uniform1f(a.uDt,o),e.uniform1f(a.uTime,K),e.uniform1f(a.uDecay,w),e.uniform1f(a.uDrag,Math.exp(-o*2.4)),e.uniform2f(a.uDrift,0,i.drift*110*h),e.uniform1f(a.uTurbulence,i.turbulence*70*h),e.uniform1f(a.uSwirl,1/Math.max(1,i.size*h*2.2)),e.uniform2f(a.uFrom,r.px*h,(v.height-r.py)*h),e.uniform2f(a.uTo,r.x*h,(v.height-r.y)*h),e.uniform1f(a.uRadius,s),e.uniform1f(a.uTrail,t?.42*b:0),e.uniform1f(a.uIdle,t?.22*b:0),e.uniform2f(a.uVelocity,r.vx*h*.5,-r.vy*h*.5);const x=ne.shift();x?e.uniform4f(a.uPuff,x.x*h,(v.height-x.y)*h,s*1.4,.9):e.uniform4f(a.uPuff,0,0,1,0),e.drawArrays(e.TRIANGLES,0,3),B=1-B},ct=()=>{const o=A.current;let t=k(z,L.shade);M(0,R[B].texture),e.uniform1i(t.uState,0),e.uniform2f(t.uSimSize,R[B].width,R[B].height),e.uniform2f(t.uView,v.width,v.height),e.uniform2f(t.uHead,r.x,v.height-r.y),e.uniform1f(t.uHeadSize,o.size*.38),e.uniform1f(t.uHeadAmount,r.ready?.8*b:0),e.uniform1f(t.uTime,K),e.uniform3fv(t.uColor,o.color),e.uniform1f(t.uDetail,o.detail),e.uniform1f(t.uNoiseScale,2.4/Math.max(20,o.size*2.6)),e.uniform2f(t.uFlow,0,Me.y),e.uniform1f(t.uBrightness,o.brightness),e.uniform1f(t.uTheme,o.theme),e.drawArrays(e.TRIANGLES,0,3);let i=z;for(let u=0;u<3;u++)t=k(T[u],L.down),M(0,i.texture),e.uniform1i(t.uSource,0),e.uniform2f(t.uTexel,1/i.width,1/i.height),e.uniform1f(t.uThreshold,u===0?o.threshold:0),e.drawArrays(e.TRIANGLES,0,3),t=k(V[u],L.blur),M(0,T[u].texture),e.uniform1i(t.uSource,0),e.uniform2f(t.uDirection,1/T[u].width,0),e.drawArrays(e.TRIANGLES,0,3),t=k(T[u],L.blur),M(0,V[u].texture),e.uniform1i(t.uSource,0),e.uniform2f(t.uDirection,0,1/V[u].height),e.drawArrays(e.TRIANGLES,0,3),i=T[u];t=k(null,L.composite),M(0,z.texture),M(1,T[0].texture),M(2,T[1].texture),M(3,T[2].texture),e.uniform1i(t.uShade,0),e.uniform1i(t.uBloom0,1),e.uniform1i(t.uBloom1,2),e.uniform1i(t.uBloom2,3),e.uniform2f(t.uShadeSize,z.width,z.height);const m=o.bloomRadius;e.uniform3f(t.uWeights,1,.6+.4*m,.25+.75*Math.min(1,m*m*.5)),e.uniform1f(t.uBloom,o.bloom),e.uniform1f(t.uPresence,b),e.uniform1f(t.uGrain,o.grain),e.uniform1f(t.uEdge,o.edge),e.uniform1f(t.uTime,K),e.uniform1f(t.uTheme,o.theme),e.uniform3fv(t.uColor,o.color),e.drawArrays(e.TRIANGLES,0,3)},ft=()=>{N=performance.now(),c.moved>-1e9&&(c.moved=N),r.ready&&c.inside&&(r.x=r.px=c.x,r.y=r.py=c.y,r.vx=r.vy=0)},ce=o=>{if(_=0,ae)return;if(!re){if(e.isContextLost())return;if(!Ee()){ft(),Y&&$&&(_=requestAnimationFrame(ce));return}if(ie){Be();return}}const t=E((o-N)/1e3||0,0,.05);N=Math.max(N,o),K+=t;const i=A.current;if(J&&Ae(),J=!1,X){ue<0&&(ue=o+280);const s=(o-ue)/pt;if(s>=0){const w=s<1?s*s*(3-2*s):1,a=v.width*(.16+.44*w+.05*Math.sin(w*Math.PI)),x=v.height*(.7-.24*w-.1*Math.sin(w*Math.PI*2));r.ready||(r.x=r.px=a,r.y=r.py=x,r.vx=r.vy=0,r.ready=!0),c.x=a,c.y=x,c.inside=!0,c.moved=o,s>=1&&(X=!1)}}const m=o-c.moved,u=r.ready?m<i.fadeDelay?1:Math.max(0,1-(m-i.fadeDelay)/i.fadeDuration):0;if(b+=(u-b)*(1-Math.exp(-t/(u>b?.12:.08))),Math.abs(u-b)<.002&&(b=u),r.px=r.x,r.py=r.y,r.ready)if(c.inside){const s=520*Math.pow(1-i.inertia,2)+26,w=2*Math.sqrt(s)*.92,a=Math.max(1,Math.ceil(t/(1/240))),x=t/a;for(let I=0;I<a;I++)r.vx+=(s*(c.x-r.x)-w*r.vx)*x,r.vy+=(s*(c.y-r.y)-w*r.vy)*x,r.x+=r.vx*x,r.y+=r.vy*x}else{const s=Math.pow(i.inertia,t*60);r.vx*=s,r.vy*=s,r.x+=r.vx*t,r.y+=r.vy*t}if(Me.y-=i.drift*110*t,ut(t,b>.01),ct(),!(X||u>0||b>.001||ne.length>0)){for(const s of R)e.bindFramebuffer(e.FRAMEBUFFER,s.framebuffer),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT);e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,g.width,g.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT);return}Y&&$&&(_=requestAnimationFrame(ce))},C=()=>{_||ae||!Y||!$||(N=performance.now(),_=requestAnimationFrame(ce))};Z.current=C;const Ue=o=>{const t=U.getBoundingClientRect(),i=o.clientX-t.left,m=o.clientY-t.top;return{x:i,y:m,inside:i>=0&&m>=0&&i<=t.width&&m<=t.height}},fe=o=>{const t=Ue(o);if(t.inside&&(X=!1),!t.inside){c.inside&&se();return}!c.inside&&!r.ready?(r.x=r.px=t.x,r.y=r.py=t.y,r.vx=r.vy=0,r.ready=!0):!c.inside&&b<.05&&(r.x=r.px=t.x,r.y=r.py=t.y,r.vx=r.vy=0),c.x=t.x,c.y=t.y,c.inside=!0,c.moved=performance.now(),C()},Fe=o=>{const t=Ue(o);t.inside&&(fe(o),A.current.clickPuff&&(ne.push({x:t.x,y:t.y}),C()))},se=()=>{const o=performance.now();c.inside&&o-c.moved<A.current.fadeDelay&&(c.moved=o),c.inside=!1,C()};window.addEventListener("pointermove",fe,{passive:!0}),window.addEventListener("pointerdown",Fe,{passive:!0}),document.documentElement.addEventListener("pointerleave",se);const Pe=o=>{o.preventDefault(),ae=!0,cancelAnimationFrame(_),_=0},_e=()=>it(o=>o+1);g.addEventListener("webglcontextlost",Pe),g.addEventListener("webglcontextrestored",_e);const Ce=new ResizeObserver(()=>{J=!0,C()});Ce.observe(U);const Le=new IntersectionObserver(o=>{Y=o.some(t=>t.isIntersecting),C()});Le.observe(U);const ze=()=>{$=document.visibilityState!=="hidden",C()};document.addEventListener("visibilitychange",ze);const Be=()=>{if(!De){if(De=!0,cancelAnimationFrame(_),Z.current=null,Ce.disconnect(),Le.disconnect(),window.removeEventListener("pointermove",fe),window.removeEventListener("pointerdown",Fe),document.documentElement.removeEventListener("pointerleave",se),document.removeEventListener("visibilitychange",ze),g.removeEventListener("webglcontextlost",Pe),g.removeEventListener("webglcontextrestored",_e),!e.isContextLost()){for(const o of[...R,z,...T,...V])e.deleteFramebuffer(o.framebuffer),e.deleteTexture(o.texture);e.deleteBuffer(Re),e.deleteVertexArray(Se),j()}G&&(F.style.position=W)}};return Ae(),X&&C(),()=>{Be(),ve.current=window.setTimeout(()=>{!g.isConnected&&!e.isContextLost()&&e.getExtension("WEBGL_lose_context")?.loseContext()},0)}},[de]);const nt=$e??(he?"normal":"screen");return Ne.jsx("div",{ref:le,className:`ghost-cursor ${ot}`.trim(),style:{zIndex:tt,...rt},children:Ne.jsx("canvas",{ref:me,className:"ghost-cursor__canvas",style:{mixBlendMode:nt},"aria-hidden":"true"})})};export{Tt as default};
