import{r as f,j as z}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const ye=["window","card"],we=1.24,ge=`#version 300 es
in vec2 position;
out vec2 vUv;
void main() {
  vUv = vec2(position.x * 0.5 + 0.5, 0.5 - position.y * 0.5);
  gl_Position = vec4(position, 0.0, 1.0);
}`,Ee=`#version 300 es
precision highp float;
uniform sampler2D uImage;
uniform vec2 uSize;
uniform vec2 uImageSize;
uniform float uUnit;
uniform float uScale;
uniform float uIdle;
uniform float uFrequency;
uniform int uOctaves;
uniform float uSeed;
uniform float uRadius;
uniform float uTime;
uniform float uFlow;
uniform float uChroma;
uniform float uGray;
uniform float uReady;
in vec2 vUv;
out vec4 fragColor;

vec4 permute(vec4 x) {
  return mod(((x * 34.0) + 1.0) * x, 289.0);
}

vec4 taylorInvSqrt(vec4 r) {
  return 1.79284291400159 - 0.85373472095314 * r;
}

float snoise(vec3 v) {
  const vec2 C = vec2(1.0 / 6.0, 1.0 / 3.0);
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
  i = mod(i, 289.0);
  vec4 p = permute(permute(permute(i.z + vec4(0.0, i1.z, i2.z, 1.0)) + i.y + vec4(0.0, i1.y, i2.y, 1.0)) + i.x + vec4(0.0, i1.x, i2.x, 1.0));
  float n = 1.0 / 7.0;
  vec3 ns = n * D.wyz - D.xzx;
  vec4 j = p - 49.0 * floor(p * ns.z * ns.z);
  vec4 x_ = floor(j * ns.z);
  vec4 y_ = floor(j - 7.0 * x_);
  vec4 x = x_ * ns.x + ns.yyyy;
  vec4 y = y_ * ns.x + ns.yyyy;
  vec4 h = 1.0 - abs(x) - abs(y);
  vec4 b0 = vec4(x.xy, y.xy);
  vec4 b1 = vec4(x.zw, y.zw);
  vec4 s0 = floor(b0) * 2.0 + 1.0;
  vec4 s1 = floor(b1) * 2.0 + 1.0;
  vec4 sh = -step(h, vec4(0.0));
  vec4 a0 = b0.xzyw + s0.xzyw * sh.xxyy;
  vec4 a1 = b1.xzyw + s1.xzyw * sh.zzww;
  vec3 p0 = vec3(a0.xy, h.x);
  vec3 p1 = vec3(a0.zw, h.y);
  vec3 p2 = vec3(a1.xy, h.z);
  vec3 p3 = vec3(a1.zw, h.w);
  vec4 norm = taylorInvSqrt(vec4(dot(p0, p0), dot(p1, p1), dot(p2, p2), dot(p3, p3)));
  p0 *= norm.x;
  p1 *= norm.y;
  p2 *= norm.z;
  p3 *= norm.w;
  vec4 m = max(0.6 - vec4(dot(x0, x0), dot(x1, x1), dot(x2, x2), dot(x3, x3)), 0.0);
  m = m * m;
  return 42.0 * dot(m * m, vec4(dot(p0, x0), dot(p1, x1), dot(p2, x2), dot(p3, x3)));
}

float turbulence(vec2 p, float z) {
  float sum = 0.0;
  float amp = 1.0;
  for (int i = 0; i < 8; i++) {
    if (i >= uOctaves) break;
    sum += abs(snoise(vec3(p, z))) * amp;
    p = p * 2.0 + 19.19;
    amp *= 0.5;
  }
  return clamp(sum * 0.45 + 0.231, 0.0, 1.0);
}

float roundedBox(vec2 p, vec2 extent, float r) {
  vec2 q = abs(p) - extent + r;
  return length(max(q, 0.0)) + min(max(q.x, q.y), 0.0) - r;
}

vec3 sampleImage(vec2 view) {
  vec2 uv = view / vec2(600.0, 750.0);
  float card = 600.0 / 750.0;
  float image = uImageSize.x / max(1.0, uImageSize.y);
  vec2 scale = card > image ? vec2(1.0, image / card) : vec2(card / image, 1.0);
  return texture(uImage, (uv - 0.5) * scale + 0.5).rgb;
}

void main() {
  vec2 view = vec2(300.0, 375.0) + (vUv * uSize - uSize * 0.5) / uUnit;
  float inside = min(min(view.x, 600.0 - view.x), min(view.y, 750.0 - view.y));
  float rim = 1.0 - smoothstep(0.0, 160.0, inside);
  float drift = snoise(vec3(view * 0.004 + uSeed * 0.37, uTime * 0.12)) * 0.5 + 0.5;
  float idle = uIdle * mix(smoothstep(0.55, 0.95, drift) * 0.5, 0.25 + 0.75 * smoothstep(0.3, 0.8, drift), rim);
  float scale = uScale * mix(0.2, 1.0, rim) + idle * 120.0;
  vec2 offset = vec2(0.0);
  if (scale > 0.01) {
    vec2 p = view * uFrequency + vec2(uSeed * 17.31, uSeed * 9.17);
    float z = uTime * (uFlow * 0.35 + uIdle * 0.5) + uSeed * 3.1;
    float red = turbulence(p, z);
    float blue = turbulence(p + vec2(31.7, 47.3), z + 5.3);
    offset = scale * (vec2(red, blue) - 0.5);
  }
  vec2 source = view + offset;
  float edge = roundedBox(source - vec2(300.0, 375.0), vec2(300.0, 375.0), uRadius);
  float alpha = (1.0 - smoothstep(-0.75 / uUnit, 0.75 / uUnit, edge)) * uReady;
  vec3 color = sampleImage(source);
  if (uChroma > 0.0) {
    vec2 split = offset * uChroma * 0.08 + vec2(uChroma * min(scale, 200.0) * 0.012, 0.0);
    color.r = sampleImage(source + split).r;
    color.b = sampleImage(source - split).b;
  }
  color = mix(color, vec3(dot(color, vec3(0.2126, 0.7152, 0.0722))), uGray);
  fragColor = vec4(color * alpha, alpha);
}`,s=(o,u,x)=>Math.min(x,Math.max(u,o)),re=(o,u)=>o>u?u+(o-u)*.2:o<-u?-u+(o+u)*.2:o,ae=(o,u,x)=>{const m=o.createShader(u);return m?(o.shaderSource(m,x),o.compileShader(m),o.getShaderParameter(m,o.COMPILE_STATUS)?m:(o.deleteShader(m),null)):null},Se=({image:o="https://images.unsplash.com/photo-1762846818262-33c197852fa8?w=900&q=80&auto=format&fit=crop",width:u=300,height:x=400,intensity:m=.5,sensitivity:oe=.5,hoverDecay:ie=.05,recovery:ne=.6,grain:ce=.25,detail:se=5,pattern:ue=4,idle:le=.35,flow:fe=0,chroma:me=0,travel:ve=50,tilt:de=10,scope:L="window",radius:C=0,grayscale:B=!1,children:Y,className:G="",style:xe})=>{const N=f.useRef(null),q=f.useRef(null),A=f.useRef(null),M=f.useRef(null),[he,h]=f.useState(!1),O={intensity:s(m,0,2),sensitivity:s(oe,0,1),hoverDecay:s(ie,0,1),recovery:Math.max(.05,ne),frequency:.003+s(ce,0,1)*.047,octaves:s(Math.round(se),1,8),seed:Math.round(ue),idle:s(le,0,1),flow:s(fe,0,2),chroma:s(me,0,2),travel:Math.max(0,ve),tilt:s(de,0,45),scope:ye.includes(L)?L:"window",radius:Math.max(0,C),grayscale:B},I=f.useRef(O);return I.current=O,f.useEffect(()=>{const v=N.current,l=q.current;if(!v||!l)return;const d=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,e=l.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1});let c=null,p=null,U=null;const i={};if(e){const a=ae(e,e.VERTEX_SHADER,ge),r=ae(e,e.FRAGMENT_SHADER,Ee);if(a&&r&&(c=e.createProgram(),e.attachShader(c,a),e.attachShader(c,r),e.bindAttribLocation(c,0,"position"),e.linkProgram(c),e.deleteShader(a),e.deleteShader(r),e.getProgramParameter(c,e.LINK_STATUS)||(e.deleteProgram(c),c=null)),c){U=e.createBuffer(),e.bindBuffer(e.ARRAY_BUFFER,U),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0),p=e.createTexture(),e.bindTexture(e.TEXTURE_2D,p),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR_MIPMAP_LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,1,1,0,e.RGBA,e.UNSIGNED_BYTE,new Uint8Array([0,0,0,0]));for(const n of["uImage","uSize","uImageSize","uUnit","uScale","uIdle","uFrequency","uOctaves","uSeed","uRadius","uTime","uFlow","uChroma","uGray","uReady"])i[n]=e.getUniformLocation(c,n)}}c||h(!0);const t={x:0,y:0,rotate:0,level:0,time:0,cursorX:window.innerWidth/2,cursorY:window.innerHeight/2,lastX:window.innerWidth/2,lastY:window.innerHeight/2,seen:!1,hovered:!1,visible:!0,ready:!1,imageWidth:1,imageHeight:1};let y=0,X=performance.now(),w=!0,T=0,D=0;const _=()=>{if(!e||!c)return;const a=I.current,r=l.width,n=l.height;if(!r||!n)return;const E=Math.max(r/720,n/900)/we;e.viewport(0,0,r,n),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(c),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,p),e.uniform1i(i.uImage,0),e.uniform2f(i.uSize,r,n),e.uniform2f(i.uImageSize,t.imageWidth,t.imageHeight),e.uniform1f(i.uUnit,E),e.uniform1f(i.uScale,t.level*a.intensity*440),e.uniform1f(i.uIdle,a.idle),e.uniform1f(i.uFrequency,a.frequency),e.uniform1i(i.uOctaves,a.octaves),e.uniform1f(i.uSeed,a.seed),e.uniform1f(i.uRadius,Math.min(300,a.radius*(r/Math.max(1,l.clientWidth))/E)),e.uniform1f(i.uTime,t.time),e.uniform1f(i.uFlow,d?0:a.flow),e.uniform1f(i.uChroma,a.chroma),e.uniform1f(i.uGray,a.grayscale?1:0),e.uniform1f(i.uReady,t.ready?1:0),e.drawArrays(e.TRIANGLES,0,3)},W=a=>{if(y=0,!w)return;const r=I.current,n=Math.min(.05,Math.max(.001,(a-X)/1e3));X=a,t.time+=n;const E=Math.hypot(t.cursorX-t.lastX,t.cursorY-t.lastY)/n;t.lastX=t.cursorX,t.lastY=t.cursorY;let S=0,P=0;if(r.scope==="card"){if(t.hovered){const b=v.getBoundingClientRect();S=s((t.cursorX-b.left)/Math.max(1,b.width)*2-1,-1,1),P=s((t.cursorY-b.top)/Math.max(1,b.height)*2-1,-1,1)}}else t.seen&&(S=s(t.cursorX/Math.max(1,window.innerWidth)*2-1,-1,1),P=s(t.cursorY/Math.max(1,window.innerHeight)*2-1,-1,1));const F=1-Math.exp(-n/.16),J=d?0:re(S*120,r.travel),Q=d?0:re(P*120,r.travel),Z=d?0:S*r.tilt;t.x+=(J-t.x)*F,t.y+=(Q-t.y)*F,t.rotate+=(Z-t.rotate)*F;let R=r.scope==="window"||t.hovered?s(E/(2400-2100*r.sensitivity),0,1)**2:0;t.hovered&&(R=Math.max(R,r.hoverDecay));const pe=R>t.level?.08:r.recovery;t.level+=(R-t.level)*(1-Math.exp(-n/pe)),v.style.transform=`translate3d(${t.x.toFixed(2)}px, ${t.y.toFixed(2)}px, 0) rotate(${t.rotate.toFixed(3)}deg)`;const ee=Math.abs(J-t.x)+Math.abs(Q-t.y)+Math.abs(Z-t.rotate)>.05||Math.abs(R-t.level)>.002||t.level>.002&&r.flow>0&&!d||E>1,te=r.idle>0&&!d;D=(D+1)%2,(ee||!te||D===0)&&_(),T=ee?0:T+n,t.visible&&(T<.25||te)&&(y=requestAnimationFrame(W))},g=()=>{y||!w||!t.visible||(T=0,X=performance.now(),y=requestAnimationFrame(W))};M.current=g;const H=()=>{const a=Math.min(window.devicePixelRatio||1,2),r=Math.max(1,Math.round(l.clientWidth*a)),n=Math.max(1,Math.round(l.clientHeight*a));(l.width!==r||l.height!==n)&&(l.width=r,l.height=n),_()};A.current=a=>{if(t.ready=!1,_(),!a)return;const r=new Image;r.crossOrigin="anonymous",r.decoding="async",r.onload=()=>{if(w){if(!e||!c){h(!0);return}try{e.bindTexture(e.TEXTURE_2D,p),e.pixelStorei(e.UNPACK_FLIP_Y_WEBGL,!1),e.pixelStorei(e.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!1),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,r),e.generateMipmap(e.TEXTURE_2D),t.imageWidth=r.naturalWidth||1,t.imageHeight=r.naturalHeight||1,t.ready=!0,h(!1),_()}catch{h(!0)}}},r.onerror=()=>{w&&h(!0)},r.src=a};const j=a=>{t.cursorX=a.clientX,t.cursorY=a.clientY,t.seen||(t.seen=!0,t.lastX=a.clientX,t.lastY=a.clientY),g()},k=()=>{t.hovered=!0,g()},$=()=>{t.hovered=!1,g()},K=new ResizeObserver(H);K.observe(l);const V=new IntersectionObserver(a=>{t.visible=a.some(r=>r.isIntersecting),t.visible&&g()});return V.observe(v),window.addEventListener("pointermove",j,{passive:!0}),v.addEventListener("pointerenter",k),v.addEventListener("pointerleave",$),H(),()=>{w=!1,cancelAnimationFrame(y),M.current=null,A.current=null,K.disconnect(),V.disconnect(),window.removeEventListener("pointermove",j),v.removeEventListener("pointerenter",k),v.removeEventListener("pointerleave",$),e&&(e.deleteTexture(p),e.deleteBuffer(U),e.deleteProgram(c))}},[]),f.useEffect(()=>{A.current?.(o)},[o]),f.useEffect(()=>{M.current?.()}),z.jsxs("div",{ref:N,className:`decay-card${G?` ${G}`:""}`,style:{width:u,height:x,...xe},children:[z.jsx("canvas",{ref:q,className:"decay-card__canvas","aria-hidden":"true"}),he&&o&&z.jsx("img",{className:"decay-card__fallback",src:o,alt:"",style:{borderRadius:C,filter:B?"grayscale(1)":void 0}}),Y&&z.jsx("div",{className:"decay-card__content",children:Y})]})};export{Se as default};
