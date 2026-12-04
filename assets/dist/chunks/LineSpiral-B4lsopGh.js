import{r as C,j as We}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const ge=8,ae=3,He=4,ze=2400,gt=4,V=2.4,Xe=2.2,Ge=["#f2f5ff","#7fb2ff","#2f6bff"],xt=`#version 300 es
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,vt=`#version 300 es
precision highp float;
uniform vec2 uRes;
uniform vec2 uLook;
uniform float uFocal;
uniform float uTravel;
uniform float uSpin;
uniform float uTwist;
uniform float uLines;
uniform float uLayers;
uniform float uWidth;
uniform float uWarp;
uniform float uWave;
uniform float uReach;
uniform float uBlur;
uniform float uSpread;
uniform float uHue;
uniform float uStreaks;
uniform float uStreakPhase;
uniform float uSeed;
uniform vec3 uColors[${ge}];
uniform float uColorCount;
uniform vec4 uPulses[${ae}];
uniform vec4 uCursor;
uniform vec2 uDrag;
uniform float uIntro;
uniform float uIntroHead;
out vec4 outColor;

const float TAU = 6.28318530718;

vec3 tint(float t) {
  float x = fract(t) * uColorCount;
  float i = floor(x);
  float f = x - i;
  f = f * f * (3.0 - 2.0 * f);
  int a = int(i);
  int b = int(mod(i + 1.0, uColorCount));
  return mix(uColors[a], uColors[b], f);
}

float hash(float n) {
  return fract(sin(n * 12.9898 + uSeed * 78.233) * 43758.5453);
}

vec3 strand(float k, float d, float layer, float depth, float halfWidth, float edge, float lz) {
  float id = mod(k, uLines) + layer * 13.0;
  float h1 = hash(id);
  float h2 = hash(id + 41.0);
  halfWidth *= 0.7 + 0.6 * hash(id + 7.0);
  float w = max(halfWidth, edge * 0.5);
  float t = clamp((w + edge - d) / (2.0 * edge), 0.0, 1.0);
  float body = t * t * (3.0 - 2.0 * t) * min(1.0, halfWidth / w);
  if (body <= 0.0) return vec3(0.0);
  body *= 1.0 - 0.35 * smoothstep(0.0, w + edge, d);
  float world = depth + uTravel;
  float band = pow(0.5 + 0.5 * sin(world * 1.1 + h1 * TAU + uStreakPhase), 6.0);
  float streak = mix(1.0, 0.3 + 2.6 * band, uStreaks);
  float strength = 0.35 + 0.65 * h2;
  float front = uIntro - h1 * 0.4;
  float reveal = smoothstep(front - 0.3, front, lz);
  float head = exp(-pow((lz - front) / 0.12, 2.0)) * uIntroHead;
  vec3 tone = tint(world * 0.06 * uSpread + uHue + h1 * 0.12);
  return tone * body * (strength * streak * reveal + head * 2.5);
}

float pulses(float lz) {
  float lift = 0.0;
  for (int k = 0; k < ${ae}; k++) {
    vec4 pulse = uPulses[k];
    if (pulse.w <= 0.0) continue;
    float band = lz - pulse.x;
    lift += pulse.y * exp(-band * band / 0.05);
  }
  return lift;
}

void main() {
  float px = 1.0 / uRes.y;
  vec2 screen = (gl_FragCoord.xy - 0.5 * uRes) * px;
  vec2 toCursor = screen - uCursor.xy;
  float spot = dot(toCursor, toCursor);
  float near = exp(-spot / 0.04);
  vec2 uv = screen - toCursor * uCursor.w * near - uDrag * exp(-spot / 0.08) - uLook;
  float r = max(length(uv), 1e-3);
  float angle = atan(uv.y, uv.x);
  float lr = log(r);
  float wave = uWarp * (0.55 * sin(lr * 1.9 + uWave) + 0.3 * sin(lr * 3.7 - uWave * 1.37 + 2.1));
  float slope = uWarp * (1.045 * cos(lr * 1.9 + uWave) + 1.11 * cos(lr * 3.7 - uWave * 1.37 + 2.1));
  float cursor = 1.0 + uCursor.z * near;
  vec3 light = vec3(0.0);
  for (int i = 0; i < ${He}; i++) {
    float layer = float(i);
    if (layer >= uLayers) break;
    float share = layer / max(uLayers - 1.0, 1.0);
    float radius = pow(1.8, layer);
    float depth = radius * uFocal / r;
    float far = 1.0 - smoothstep(uReach * 0.12, uReach, depth);
    if (far <= 0.0) continue;
    float lz = log(depth);
    float twist = uTwist * mix(1.0, 1.3, share);
    float bend = slope - twist;
    float gap = r * TAU / (uLines * sqrt(1.0 + bend * bend)) / px;
    float dense = smoothstep(2.5, 7.0, gap);
    float spin = uSpin * mix(1.0, 0.5, share) + hash(layer + 91.0) * TAU;
    float phase = (angle - twist * lz - spin - wave) * uLines / TAU;
    float nearest = floor(phase + 0.5);
    float offset = phase - nearest;
    float halfWidth = uWidth * r / radius / px;
    float soft = uBlur * 0.016 * max(log(1.6 / depth), 0.0) / px;
    float edge = sqrt(soft * soft + 0.36);
    float lift = pulses(lz);
    float weight = far * dense * mix(1.0, 0.55, share) * cursor;
    vec3 lit = strand(nearest, abs(offset) * gap, layer, depth, halfWidth, edge, lz);
    lit += strand(nearest + sign(offset), (1.0 - abs(offset)) * gap, layer, depth, halfWidth, edge, lz);
    light += (lit * (1.0 + lift) + vec3(dot(lit, vec3(0.3333))) * lift * 0.8) * weight;
  }
  outColor = vec4(light, 1.0);
}`,St=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform vec2 uTexel;
uniform float uExposure;
out vec4 outColor;
vec3 pick(vec2 at) {
  vec3 c = texture(uSource, at).rgb * uExposure;
  float peak = max(max(c.r, c.g), c.b);
  return c * smoothstep(0.3, 1.4, peak);
}
void main() {
  vec2 uv = gl_FragCoord.xy * 2.0 * uTexel;
  vec3 c = pick(uv + vec2(-0.5, -0.5) * uTexel);
  c += pick(uv + vec2(0.5, -0.5) * uTexel);
  c += pick(uv + vec2(-0.5, 0.5) * uTexel);
  c += pick(uv + vec2(0.5, 0.5) * uTexel);
  outColor = vec4(c * 0.25, 1.0);
}`,yt=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform vec2 uTexel;
out vec4 outColor;
void main() {
  vec2 uv = gl_FragCoord.xy * 2.0 * uTexel;
  vec3 c = texture(uSource, uv + vec2(-0.5, -0.5) * uTexel).rgb;
  c += texture(uSource, uv + vec2(0.5, -0.5) * uTexel).rgb;
  c += texture(uSource, uv + vec2(-0.5, 0.5) * uTexel).rgb;
  c += texture(uSource, uv + vec2(0.5, 0.5) * uTexel).rgb;
  outColor = vec4(c * 0.25, 1.0);
}`,Et=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform vec2 uStep;
uniform vec2 uSize;
out vec4 outColor;
void main() {
  vec2 uv = gl_FragCoord.xy / uSize;
  vec3 c = texture(uSource, uv).rgb * 0.2270270;
  c += texture(uSource, uv + uStep * 1.3846154).rgb * 0.3162162;
  c += texture(uSource, uv - uStep * 1.3846154).rgb * 0.3162162;
  c += texture(uSource, uv + uStep * 3.2307692).rgb * 0.0702703;
  c += texture(uSource, uv - uStep * 3.2307692).rgb * 0.0702703;
  outColor = vec4(c, 1.0);
}`,bt=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform sampler2D uBase;
uniform vec2 uSize;
out vec4 outColor;
void main() {
  vec2 uv = gl_FragCoord.xy / uSize;
  outColor = vec4(texture(uBase, uv).rgb + texture(uSource, uv).rgb, 1.0);
}`,wt=`#version 300 es
precision highp float;
uniform sampler2D uScene;
uniform sampler2D uBloom;
uniform vec2 uRes;
uniform float uExposure;
uniform float uGlow;
uniform float uGrain;
uniform float uFade;
uniform float uFrame;
uniform float uLightMode;
uniform float uOpacity;
out vec4 outColor;

float h31(vec3 p) {
  p = fract(p * vec3(0.1031, 0.1030, 0.0973));
  p += dot(p, p.yxz + 33.33);
  return fract((p.x + p.y) * p.z);
}

float feather(float x, float w) {
  if (w <= 0.0) return 1.0;
  float t = clamp(min(x, 1.0 - x) / w, 0.0, 1.0);
  return t * t * t * (t * (t * 6.0 - 15.0) + 10.0);
}

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec3 c = texture(uScene, uv).rgb * uExposure + texture(uBloom, uv).rgb * uGlow;
  vec3 col = 1.0 - exp(-c);
  col *= feather(uv.x, uFade * 0.34) * feather(uv.y, uFade * 0.44);
  float top = max(max(col.r, col.g), col.b);
  float noise = h31(vec3(floor(gl_FragCoord.xy), uFrame)) - 0.5;
  if (uLightMode > 0.5) {
    vec3 hue = col / max(top, 1e-3);
    float lum = dot(hue, vec3(0.2126, 0.7152, 0.0722));
    vec3 ink = clamp(hue * (0.42 / max(lum, 0.22)), 0.0, 1.0);
    ink = mix(ink, vec3(0.11, 0.12, 0.16), clamp(1.0 - (top - min(min(col.r, col.g), col.b)) * 3.0, 0.0, 1.0) * 0.85);
    float alpha = clamp(top * 1.4 - 0.05, 0.0, 1.0) * 0.95;
    alpha = clamp(alpha + noise * uGrain * alpha, 0.0, 1.0);
    outColor = vec4(ink * alpha, alpha) * uOpacity;
    return;
  }
  col = clamp(col + noise * uGrain * (0.25 + col), 0.0, 1.0);
  outColor = vec4(col, max(max(col.r, col.g), col.b)) * uOpacity;
}`,xe={scene:{source:vt,uniforms:["uRes","uLook","uFocal","uTravel","uSpin","uTwist","uLines","uLayers","uWidth","uWarp","uWave","uReach","uBlur","uSpread","uHue","uStreaks","uStreakPhase","uSeed","uColors","uColorCount","uPulses","uCursor","uDrag","uIntro","uIntroHead"]},down:{source:St,uniforms:["uSource","uTexel","uExposure"]},shrink:{source:yt,uniforms:["uSource","uTexel"]},blur:{source:Et,uniforms:["uSource","uStep","uSize"]},up:{source:bt,uniforms:["uSource","uBase","uSize"]},composite:{source:wt,uniforms:["uScene","uBloom","uRes","uExposure","uGlow","uGrain","uFade","uFrame","uLightMode","uOpacity"]}},$=Object.keys(xe),v=(s,E,g)=>Math.min(g,Math.max(E,s)),p=(s,E)=>{const g=Number(s);return Number.isFinite(g)?g:E},Ne=(s,E,g)=>{const d=s.createShader(E);return d?(s.shaderSource(d,g),s.compileShader(d),d):null},Tt=(s,E)=>{const g=Ne(s,s.VERTEX_SHADER,xt),d=Ne(s,s.FRAGMENT_SHADER,E),b=g&&d?s.createProgram():null;return!g||!d||!b?(g&&s.deleteShader(g),d&&s.deleteShader(d),null):(s.attachShader(b,g),s.attachShader(b,d),s.linkProgram(b),{program:b,vertex:g,fragment:d})},Rt=(s,E,g)=>{const{program:d,vertex:b,fragment:q}=E,K=s.getProgramParameter(d,s.LINK_STATUS);if(!K&&!s.isContextLost()){const L=[b,q].filter(X=>!s.getShaderParameter(X,s.COMPILE_STATUS));L.length?L.forEach(X=>console.error(s.getShaderInfoLog(X))):console.error(s.getProgramInfoLog(d))}if(s.deleteShader(b),s.deleteShader(q),!K)return s.deleteProgram(d),null;const Y={};for(const L of g)Y[L]=s.getUniformLocation(d,L);return{program:d,uniforms:Y}},kt=({colors:s=Ge,colorSpread:E=1,colorSpeed:g=.15,lines:d=5,layers:b=3,twist:q=1,direction:K="clockwise",speed:Y=1,spin:L=.2,thickness:X=1,warp:je=.5,streaks:Ve=.6,depth:$e=1,blur:qe=.35,glow:Ke=.6,brightness:Ye=1,grain:Je=0,fade:Qe=0,variation:Ze=0,opacity:et=1,intro:tt=!0,mouseInteraction:ot=!0,mouseStrength:rt=1,clickBurst:nt=!0,lightMode:at=!1,paused:ut=!1,dpr:st,className:ve="",...it})=>{const Se=C.useRef(null),ye=C.useRef(null),ue=C.useRef(null),J=C.useRef(0),[ct,lt]=C.useState(0),Ee={colors:(Array.isArray(s)&&s.length?s:Ge).slice(0,ge).map(String),colorSpread:v(p(E,1),0,6),colorSpeed:p(g,.15),lines:Math.round(v(p(d,5),1,24)),layers:Math.round(v(p(b,3),1,He)),twist:v(p(q,1),-3,3),turn:K==="counterclockwise"?1:-1,speed:p(Y,1),spin:p(L,.2),thickness:v(p(X,1),.1,6),warp:v(p(je,.5),0,2),streaks:v(p(Ve,.6),0,1),depth:v(p($e,1),.2,3),blur:v(p(qe,.35),0,2),glow:v(p(Ke,.6),0,3),brightness:Math.max(0,p(Ye,1)),grain:v(p(Je,0),0,1),fade:v(p(Qe,0),0,1),variation:p(Ze,0),opacity:v(p(et,1),0,1),intro:tt,mouseInteraction:ot,mouseStrength:v(p(rt,1),0,3),clickBurst:nt,lightMode:at,paused:ut,dpr:st},k=C.useRef(Ee);return k.current=Ee,C.useEffect(()=>{ue.current?.()}),C.useEffect(()=>{const U=Se.current,x=ye.current;if(!U||!x)return;cancelAnimationFrame(J.current),J.current=0;const e=x.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"});if(!e)return;const Q=e.getExtension("KHR_parallel_shader_compile"),be=!!e.getExtension("EXT_color_buffer_float"),F={},se={};let O=!1;for(const o of $){const r=Tt(e,xe[o].source);r?F[o]=r:O=!0}const we=()=>{for(const o of $){const r=F[o];if(!r)continue;delete F[o];const n=Rt(e,r,xe[o].uniforms);n?se[o]=n:O=!0}return!O};Q||we();const Te=e.createVertexArray(),ie=document.createElement("canvas");ie.width=1,ie.height=1;const B=ie.getContext("2d",{willReadFrequently:!0}),Z=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,ce=new Float32Array(ge*3),G=new Float32Array(ae*4),t={travel:2,spin:0,hue:0,wave:0,streak:0,clock:0,frame:0,intro:k.current.intro&&!Z&&!k.current.paused?0:V+2,width:1,height:1,paletteKey:"",colorCount:1,targets:null,pointer:{x:0,y:0,inside:!1,placed:!1},look:{x:0,y:0,vx:0,vy:0},cursor:{x:0,y:0,glow:0,energy:0},trail:{x:0,y:0},drag:{x:0,y:0},surge:0,pulses:[]};let w=0,W=0,ee=!0,le=!0,te=!1;const ft=o=>{if(!B||!o)return[1,1,1];const r=/^[0-9a-f]{3,8}$/i.test(o)?`#${o}`:o;B.clearRect(0,0,1,1),B.fillStyle="#000000",B.fillStyle=r,B.fillRect(0,0,1,1);const[n,u,f]=B.getImageData(0,0,1,1).data;return[n/255,u/255,f/255]},mt=o=>{const r=o.colors.join("|");r!==t.paletteKey&&(t.paletteKey=r,ce.fill(0),o.colors.forEach((n,u)=>ce.set(ft(n),u*3)),t.colorCount=o.colors.length)},fe=(o,r)=>{const n=e.createTexture();e.bindTexture(e.TEXTURE_2D,n),e.texImage2D(e.TEXTURE_2D,0,be?e.RGBA16F:e.RGBA8,o,r,0,e.RGBA,be?e.HALF_FLOAT:e.UNSIGNED_BYTE,null),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE);const u=e.createFramebuffer();return e.bindFramebuffer(e.FRAMEBUFFER,u),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,n,0),e.clearColor(0,0,0,1),e.clear(e.COLOR_BUFFER_BIT),e.bindFramebuffer(e.FRAMEBUFFER,null),{texture:n,framebuffer:u,width:o,height:r}},me=o=>{e.deleteTexture(o.texture),e.deleteFramebuffer(o.framebuffer)},Re=()=>{t.targets&&(me(t.targets.scene),t.targets.levels.forEach(o=>{me(o.a),me(o.b)}),t.targets=null)},ht=()=>{const o=x.width,r=x.height,n=`${o}x${r}`;if(t.targets&&t.targets.key===n)return;Re();const u=[];let f=o,i=r;for(let a=0;a<gt;a++)f=Math.max(1,Math.round(f/2)),i=Math.max(1,Math.round(i/2)),u.push({a:fe(f,i),b:fe(f,i)});t.targets={key:n,scene:fe(o,r),levels:u}},z=(o,r,n,u)=>{e.bindFramebuffer(e.FRAMEBUFFER,r?r.framebuffer:null),e.viewport(0,0,n,u),e.useProgram(o.program),e.drawArrays(e.TRIANGLES,0,3)},_=(o,r)=>{e.activeTexture(e.TEXTURE0+o),e.bindTexture(e.TEXTURE_2D,r)},he=()=>{const{scene:o,down:r,shrink:n,blur:u,up:f,composite:i}=se;if(!o||!r||!n||!u||!f||!i||O||te)return;const a=k.current;if(mt(a),ht(),!t.targets)return;const m=t.targets,P=x.width,D=x.height;e.disable(e.BLEND),e.bindVertexArray(Te);const I=12*a.depth,R=Math.abs(Math.round(a.variation)),c=o.uniforms;e.useProgram(o.program),e.uniform2f(c.uRes,P,D),e.uniform2f(c.uLook,t.look.x,t.look.y),e.uniform1f(c.uFocal,.9),e.uniform1f(c.uTravel,t.travel+R%37*1.7),e.uniform1f(c.uSpin,(t.spin+R%17*.37)*a.turn),e.uniform1f(c.uTwist,a.twist*2.6*a.turn),e.uniform1f(c.uLines,a.lines),e.uniform1f(c.uLayers,a.layers),e.uniform1f(c.uWidth,.0075*a.thickness),e.uniform1f(c.uWarp,a.warp*.4),e.uniform1f(c.uWave,t.wave+R%23*.61),e.uniform1f(c.uReach,I),e.uniform1f(c.uBlur,a.blur*(a.lightMode?.3:1)),e.uniform1f(c.uSpread,a.colorSpread),e.uniform1f(c.uHue,t.hue+R%11*.09),e.uniform1f(c.uStreaks,a.streaks),e.uniform1f(c.uStreakPhase,t.streak+R%13*.83),e.uniform1f(c.uSeed,R%29*.173),e.uniform3fv(c.uColors,ce),e.uniform1f(c.uColorCount,t.colorCount),G.fill(0),t.pulses.forEach((l,h)=>{const y=t.clock-l.start,j=1-y/Xe;G[h*4]=Math.log(I)-y*1.9,G[h*4+1]=6*j*j,G[h*4+3]=1}),e.uniform4fv(c.uPulses,G);const oe=t.cursor.glow*Math.min(.3,.12*a.mouseStrength),re=t.cursor.glow*a.mouseStrength*(.25+.45*t.cursor.energy);e.uniform4f(c.uCursor,t.cursor.x,t.cursor.y,re,oe),e.uniform2f(c.uDrag,t.drag.x,t.drag.y);const N=v(t.intro/V,0,1),H=1-Math.pow(1-N,3),ne=N>=1;e.uniform1f(c.uIntro,ne?-20:Math.log(I)+.4-H*(Math.log(I)+1.6)),e.uniform1f(c.uIntroHead,ne?0:1-H),z(o,m.scene,P,D);const M=2.6*a.brightness;let T=m.scene;m.levels.forEach((l,h)=>{const y=h===0?r:n;e.useProgram(y.program),_(0,T.texture),e.uniform1i(y.uniforms.uSource,0),e.uniform2f(y.uniforms.uTexel,1/T.width,1/T.height),h===0&&e.uniform1f(y.uniforms.uExposure,M),z(y,l.a,l.a.width,l.a.height),e.useProgram(u.program),e.uniform1i(u.uniforms.uSource,0),e.uniform2f(u.uniforms.uSize,l.a.width,l.a.height),_(0,l.a.texture),e.uniform2f(u.uniforms.uStep,1/l.a.width,0),z(u,l.b,l.a.width,l.a.height),_(0,l.b.texture),e.uniform2f(u.uniforms.uStep,0,1/l.a.height),z(u,l.a,l.a.width,l.a.height),T=l.a});for(let l=m.levels.length-2;l>=0;l--){const h=m.levels[l];e.useProgram(f.program),_(0,m.levels[l+1].a.texture),_(1,h.a.texture),e.uniform1i(f.uniforms.uSource,0),e.uniform1i(f.uniforms.uBase,1),e.uniform2f(f.uniforms.uSize,h.b.width,h.b.height),z(f,h.b,h.b.width,h.b.height);const y=h.a;h.a=h.b,h.b=y}const S=i.uniforms;e.useProgram(i.program),_(0,m.scene.texture),_(1,m.levels[0].a.texture),e.uniform1i(S.uScene,0),e.uniform1i(S.uBloom,1),e.uniform2f(S.uRes,P,D),e.uniform1f(S.uExposure,M),e.uniform1f(S.uGlow,a.glow*(a.lightMode?.06:.6)),e.uniform1f(S.uGrain,a.grain),e.uniform1f(S.uFade,a.fade),e.uniform1f(S.uFrame,t.frame%977),e.uniform1f(S.uLightMode,a.lightMode?1:0),e.uniform1f(S.uOpacity,a.opacity),z(i,null,P,D),e.bindVertexArray(null)},Me=()=>{const o=k.current,r=Math.max(1,U.clientWidth),n=Math.max(1,U.clientHeight),u=Math.min(o.dpr||window.devicePixelRatio||1,2),f=Math.max(r,n)*u,i=f>ze?u*ze/f:u,a=Math.max(1,Math.round(r*i)),m=Math.max(1,Math.round(n*i));(x.width!==a||x.height!==m)&&(x.width=a,x.height=m),t.width=r,t.height=n,he()},de=()=>$.filter(o=>F[o]),Ce=()=>$.some(o=>{const r=F[o];return!!(r&&Q&&!e.getProgramParameter(r.program,Q.COMPLETION_STATUS_KHR))}),dt=()=>O?!1:de().length?!Q||Ce()?!1:we():!0,pe=o=>{if(w=0,!le||!ee||document.hidden||te)return;if(!dt()){!O&&de().length&&(w=requestAnimationFrame(pe));return}const r=k.current,n=W?Math.min(.05,(o-W)/1e3):0;W=o;const u=!r.paused&&!Z,{pointer:f,look:i,cursor:a,trail:m,drag:P}=t;if(u){t.clock+=n,t.frame+=1,t.intro+=n,t.surge*=Math.exp(-n/.5);const M=v(t.intro/V,0,1),T=r.speed*(.4+.6*M*M)*(1+t.surge*3);t.travel+=n*T*1.6,t.spin+=n*r.spin*(1+t.surge*2),t.hue+=n*r.colorSpeed*.1,t.wave+=n*(.45+Math.abs(r.speed)*.2),t.streak+=n*(.8+t.surge*2),t.pulses=t.pulses.filter(S=>t.clock-S.start<Xe)}else t.intro<V&&(t.intro=V+2);const D=r.mouseInteraction&&f.inside&&!Z,I=t.width/t.height,R=(f.x/t.width-.5)*I,c=.5-f.y/t.height,oe=u?.025:0,re=Math.sin(t.clock*.21)*oe*I,N=Math.sin(t.clock*.17+1.3)*oe,H=D?1:0;if(n>0){if(i.vx+=(24*(re-i.x)-9*i.vx)*n,i.vy+=(24*(N-i.y)-9*i.vy)*n,i.x+=i.vx*n,i.y+=i.vy*n,D){const j=1-Math.exp(-n/.06),Oe=(R-a.x)*j,Be=(c-a.y)*j;a.x+=Oe,a.y+=Be;const pt=Math.hypot(Oe,Be)/n;a.energy+=(Math.min(1,pt*.8)-a.energy)*(1-Math.exp(-n/.25))}else a.energy*=Math.exp(-n/.4);const M=1-Math.exp(-n/.22);m.x+=(a.x-m.x)*M,m.y+=(a.y-m.y)*M;const T=.032*Math.min(r.mouseStrength,2)*a.glow,S=(a.x-m.x)*.7,l=(a.y-m.y)*.7,h=Math.hypot(S,l),y=h>T?T/h:1;P.x=S*y,P.y=l*y,a.glow+=(H-a.glow)*(1-Math.exp(-n/.3))}he();const ne=Math.hypot(i.vx,i.vy)>5e-4||Math.hypot(re-i.x,N-i.y)>5e-4||Math.hypot(a.x-m.x,a.y-m.y)>5e-4||a.energy>.002||Math.abs(H-a.glow)>.002;u||ne?w=requestAnimationFrame(pe):W=0},A=()=>{!w&&le&&ee&&!document.hidden&&!te&&(w=requestAnimationFrame(pe))},Le=o=>{const r=U.getBoundingClientRect(),n=o.clientX-r.left,u=o.clientY-r.top;return{x:n,y:u,inside:n>=0&&u>=0&&n<=r.width&&u<=r.height}},ke=o=>{const r=Le(o),{pointer:n}=t;r.inside&&!n.placed&&(t.cursor.x=(r.x/Math.max(t.width,1)-.5)*(t.width/Math.max(t.height,1)),t.cursor.y=.5-r.y/Math.max(t.height,1),t.cursor.glow<.05&&(t.trail.x=t.cursor.x,t.trail.y=t.cursor.y)),n.x=r.x,n.y=r.y,n.inside=r.inside,n.placed=r.inside,A()},Fe=o=>{const r=k.current;if(!(!r.mouseInteraction||!r.clickBurst||o.button!==0||Z||r.paused||o.target instanceof Element&&o.target.closest('a, button, input, textarea, select, label, [role="button"]')||!Le(o).inside)){for(t.surge=Math.min(1.5,t.surge+1),t.pulses.push({start:t.clock});t.pulses.length>ae;)t.pulses.shift();A()}},_e=()=>{t.pointer.inside=!1,t.pointer.placed=!1,A()},Ae=()=>{W=0,A()},Pe=o=>{o.preventDefault(),te=!0,cancelAnimationFrame(w),w=0},De=()=>lt(o=>o+1),Ie=new ResizeObserver(Me);Ie.observe(U);const Ue=new IntersectionObserver(o=>{ee=o.some(r=>r.isIntersecting),ee&&(W=0,A())});return Ue.observe(U),window.addEventListener("pointermove",ke,{passive:!0}),window.addEventListener("pointerdown",Fe),document.documentElement.addEventListener("pointerleave",_e),document.addEventListener("visibilitychange",Ae),x.addEventListener("webglcontextlost",Pe),x.addEventListener("webglcontextrestored",De),Me(),A(),ue.current=()=>{w||he(),A()},()=>{if(le=!1,cancelAnimationFrame(w),ue.current=null,Ie.disconnect(),Ue.disconnect(),window.removeEventListener("pointermove",ke),window.removeEventListener("pointerdown",Fe),document.documentElement.removeEventListener("pointerleave",_e),document.removeEventListener("visibilitychange",Ae),x.removeEventListener("webglcontextlost",Pe),x.removeEventListener("webglcontextrestored",De),!e.isContextLost()){e.deleteVertexArray(Te),Re(),$.forEach(n=>{const u=se[n];u&&e.deleteProgram(u.program)});const r=()=>{const n=de();if(!(!n.length||e.isContextLost())){if(Ce()){requestAnimationFrame(r);return}n.forEach(u=>{const f=F[u];f&&(e.deleteShader(f.vertex),e.deleteShader(f.fragment),e.deleteProgram(f.program),delete F[u])})}};r()}const o=()=>{J.current=0,!x.isConnected&&!e.isContextLost()&&e.getExtension("WEBGL_lose_context")?.loseContext()};x.isConnected?J.current=requestAnimationFrame(o):o()}},[ct]),We.jsx("div",{ref:Se,className:`line-spiral-container${ve?` ${ve}`:""}`,...it,children:We.jsx("canvas",{ref:ye,className:"line-spiral-canvas","aria-hidden":"true"})})};export{kt as default};
