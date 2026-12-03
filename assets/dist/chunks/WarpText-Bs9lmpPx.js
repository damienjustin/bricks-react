import{r as T,j as xe}from"./react-F6ly4Gw8.js";import{R as Le,T as Ee,a as Me,P as Pe,M as Te}from"./ogl-tz4nA_Zi.js";import"./helpers-CUz_VXi_.js";const ye={bulge:0,pinch:1,swirl:2},Ae=1600,De=1.6,Ce=4,We=`#version 300 es
in vec2 position;
in vec2 uv;
out vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position, 0.0, 1.0);
}
`,Fe=`#version 300 es
precision highp float;

uniform sampler2D uTextTexture;
uniform vec2 uResolution;
uniform vec2 uPointer;
uniform float uPointerActive;
uniform float uTime;
uniform float uWarpStrength;
uniform float uWarpScale;
uniform float uSpeed;
uniform float uPointerInfluence;
uniform float uPointerStrength;
uniform float uRefraction;
uniform float uChromatic;
uniform float uRipple;
uniform float uMotion;
uniform float uLens;
uniform float uIntro;
uniform float uReveal;
uniform float uBackdrop;
uniform vec4 uClicks[4];

in vec2 vUv;
out vec4 fragColor;

float hash(vec2 p) {
  p = fract(p * vec2(123.34, 456.21));
  p += dot(p, p + 45.32);
  return fract(p.x * p.y);
}

float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * (3.0 - 2.0 * f);

  float a = hash(i);
  float b = hash(i + vec2(1.0, 0.0));
  float c = hash(i + vec2(0.0, 1.0));
  float d = hash(i + vec2(1.0, 1.0));

  return mix(mix(a, b, u.x), mix(c, d, u.x), u.y);
}

float fbm(vec2 p) {
  float value = 0.0;
  float amplitude = 0.5;
  for (int i = 0; i < 4; i++) {
    value += amplitude * noise(p);
    p *= 2.02;
    amplitude *= 0.5;
  }
  return value;
}

vec4 sampleText(vec2 uv) {
  if (uv.x < 0.0 || uv.x > 1.0 || uv.y < 0.0 || uv.y > 1.0) {
    return vec4(0.0);
  }
  return texture(uTextTexture, uv);
}

void main() {
  vec2 uv = vUv;
  float aspect = uResolution.x / max(uResolution.y, 1.0);
  float time = uTime * uSpeed;
  float scale = max(uWarpScale, 0.001);

  vec2 drift = vec2(time * 0.055, -time * 0.045);
  float n1 = fbm(uv * scale * 3.1 + drift);
  float n2 = fbm((uv + 19.17) * scale * 3.4 - drift.yx);
  vec2 ambient = (vec2(n1, n2) - 0.5) * (uWarpStrength * 0.045 * uMotion + uIntro * 0.18);

  vec2 pointerDelta = uv - uPointer;
  vec2 aspectDelta = vec2(pointerDelta.x * aspect, pointerDelta.y);
  float dist = length(aspectDelta);
  float radius = max(uPointerInfluence, 0.001);
  float t = clamp(dist / radius, 0.0, 1.0);
  float lens = smoothstep(radius, 0.0, dist) * uPointerActive;
  float bulge = t * (1.0 - t) * (1.0 - t) * 6.75 * uPointerActive;
  vec2 dir = dist > 0.0001 ? vec2(aspectDelta.x / aspect, aspectDelta.y) / dist : vec2(0.0);

  float rippleWave = sin(dist * 28.0 - time * 4.2) * 0.5 + 0.5;
  float rippleRing = (rippleWave - 0.5) * uRipple;
  vec2 pointerWarp = dir * rippleRing * bulge * uPointerStrength * 0.016;

  if (uLens > 1.5) {
    float twist = (1.0 - t) * (1.0 - t) * uPointerActive * uPointerStrength * 2.4;
    float s = sin(twist);
    float c = cos(twist);
    vec2 turned = vec2(aspectDelta.x * c - aspectDelta.y * s, aspectDelta.x * s + aspectDelta.y * c);
    pointerWarp += vec2(turned.x / aspect, turned.y) - pointerDelta;
  } else {
    float side = uLens > 0.5 ? -1.0 : 1.0;
    pointerWarp -= dir * side * bulge * uPointerStrength * 0.045;
  }

  vec2 shock = vec2(0.0);
  float shockLight = 0.0;
  for (int i = 0; i < 4; i++) {
    vec4 click = uClicks[i];
    if (click.w <= 0.0) continue;
    vec2 clickDelta = uv - click.xy;
    vec2 clickAspect = vec2(clickDelta.x * aspect, clickDelta.y);
    float clickDist = length(clickAspect);
    float age = click.z;
    float offset = (clickDist - age * 0.9) / (0.06 + age * 0.06);
    float fade = 1.0 - smoothstep(0.0, 1.6, age);
    float energy = exp(-offset * offset) * fade * smoothstep(0.0, 0.08, age) * click.w;
    vec2 clickDir = clickDist > 0.0001 ? vec2(clickAspect.x / aspect, clickAspect.y) / clickDist : vec2(0.0);
    shock -= clickDir * offset * energy * 0.09;
    shockLight += energy;
  }

  vec2 bend = pointerWarp + shock;
  vec2 rest = uv + ambient;
  vec2 splitDir = ambient + bend;
  float splitLen = length(splitDir);
  splitDir = splitLen > 0.00001 ? splitDir / splitLen : vec2(0.7071, 0.7071);
  vec2 split = splitDir * uRefraction * 0.16 * (0.35 + lens * 1.65 + uIntro * 3.0);
  float dispersion = uChromatic * 0.5;

  vec3 ink = vec3(0.0);
  vec3 cover = vec3(0.0);
  vec3 weight = vec3(0.0);
  for (int i = 0; i < 7; i++) {
    float k = 1.0 - float(i) / 3.0;
    vec4 tap = sampleText(rest + bend * (1.0 + dispersion * k) + split * k);
    vec3 band = vec3(max(k, 0.0), 1.0 - abs(k), max(-k, 0.0));
    ink += tap.rgb * band;
    cover += tap.a * band;
    weight += band;
  }
  ink /= weight;
  cover /= weight;
  float a = max(max(cover.r, cover.g), cover.b);
  vec3 color = ink + (a - cover) * uBackdrop;
  color = min(color + (lens + shockLight * 0.5) * cover.g * 0.055, vec3(a));
  fragColor = vec4(color, a) * uReveal;
}
`,X=n=>typeof n=="number"?`${n}px`:n,Ie=n=>n*n*(3-2*n),Be=n=>{const e=document.createElement("canvas");e.width=1,e.height=1;const t=e.getContext("2d",{willReadFrequently:!0});if(!t)return 1;t.fillStyle=n,t.fillRect(0,0,1,1);const[v,r,f]=t.getImageData(0,0,1,1).data;return(.2126*v+.7152*r+.0722*f)/255},be=(n,e,t)=>{const v=Array.from(e);return v.reduce((f,a)=>f+n.measureText(a).width,0)+Math.max(0,v.length-1)*t},_e=(n,e,t,v,r)=>{const f=Array.from(e);let a=t-be(n,e,r)/2;f.forEach((p,h)=>{n.fillText(p,a,v),a+=n.measureText(p).width+(h===f.length-1?0:r)})},Oe=({container:n,width:e,height:t,dpr:v,props:r})=>{const f=document.createElement("canvas");f.width=Math.max(1,Math.floor(e*v)),f.height=Math.max(1,Math.floor(t*v));const a=f.getContext("2d");if(!a)return{canvas:f,ink:r.color};const p=document.createElement("span");p.textContent=r.text,Object.assign(p.style,{position:"absolute",visibility:"hidden",pointerEvents:"none",whiteSpace:"pre",inset:"0 auto auto 0",color:r.color,fontFamily:r.fontFamily,fontSize:X(r.fontSize),fontWeight:String(r.fontWeight),letterSpacing:X(r.letterSpacing),lineHeight:typeof r.lineHeight=="number"?String(r.lineHeight):r.lineHeight}),n.appendChild(p);const h=window.getComputedStyle(p);let S=parseFloat(h.fontSize)||96;const A=h.color||r.color,I=h.fontFamily||"sans-serif",B=h.fontWeight||String(r.fontWeight);let L=h.letterSpacing==="normal"?0:parseFloat(h.letterSpacing)||0,g=parseFloat(h.lineHeight);Number.isFinite(g)||(g=S*(typeof r.lineHeight=="number"?r.lineHeight:.92)),p.remove(),a.setTransform(v,0,0,v,0,0),a.clearRect(0,0,e,t),a.textAlign="left",a.textBaseline="middle",a.fillStyle=A,a.imageSmoothingEnabled=!0,a.imageSmoothingQuality="high";const y=String(r.text||"").split(`
`),k=()=>{a.font=`${B} ${S}px ${I}`};k();const E=e*.86,M=t*.78,Y=Math.max(...y.map(b=>be(a,b,L)),1),Q=Math.max(g*y.length,1),P=Math.min(1,E/Y,M/Q);P<1&&(S*=P,L*=P,g*=P,k());const l=t/2-g*(y.length-1)/2;return y.forEach((b,K)=>_e(a,b,e/2,l+K*g,L)),{canvas:f,ink:A}},we=(n,e)=>{const t=n.uniforms;t.uWarpStrength.value=e.warpStrength,t.uWarpScale.value=e.warpScale,t.uSpeed.value=e.speed,t.uPointerInfluence.value=e.pointerInfluence,t.uPointerStrength.value=e.pointerStrength,t.uRefraction.value=e.refraction,t.uChromatic.value=e.chromatic,t.uRipple.value=e.ripple?1:0,t.uLens.value=ye[e.lens]??0},Ue=({text:n="Bend the moment",color:e="currentColor",warpStrength:t=.08,warpScale:v=1.7,speed:r=.55,pointerInfluence:f=.42,pointerStrength:a=.38,refraction:p=.018,chromatic:h=0,ripple:S=!0,clickRipple:A=!0,idleDrift:I=.2,lens:B="bulge",intro:L=!0,fontSize:g="clamp(3rem, 10vw, 9rem)",fontWeight:y=800,fontFamily:k="inherit",letterSpacing:E="-0.06em",lineHeight:M=.9,className:Y="",style:Q})=>{const P=T.useRef(null),l=T.useRef({text:n,color:e,fontSize:g,fontWeight:y,fontFamily:k,letterSpacing:E,lineHeight:M,warpStrength:t,warpScale:v,speed:r,pointerInfluence:f,pointerStrength:a,refraction:p,chromatic:h,ripple:S,clickRipple:A,idleDrift:I,lens:B,intro:L}),b=T.useRef(null),[K,re]=T.useState(!1);return T.useEffect(()=>{l.current={text:n,color:e,fontSize:g,fontWeight:y,fontFamily:k,letterSpacing:E,lineHeight:M,warpStrength:t,warpScale:v,speed:r,pointerInfluence:f,pointerStrength:a,refraction:p,chromatic:h,ripple:S,clickRipple:A,idleDrift:I,lens:B,intro:L},b.current&&we(b.current.program,l.current)},[n,e,g,y,k,E,M,t,v,r,f,a,p,h,S,A,I,B,L]),T.useEffect(()=>{b.current?.rasterize()},[n,e,g,y,k,E,M]),T.useEffect(()=>{const x=P.current;if(!x||typeof window>"u")return;let _,m,d,J,oe,D,Z=null,ee=null,s=0,O=!1,C=!1,z=!0,N=!document.hidden,R=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,ae=0,H=!1,W=l.current.intro&&!R?0:1,te=0,ce=0,le="";const u={x:.5,y:.5,tx:.5,ty:.5,active:0,activeTarget:0},U=Array.from({length:Ce},()=>[.5,.5,0,0]);let ne=0;const ke=performance.now();try{_=new Le({webgl:2,alpha:!0,premultipliedAlpha:!0,antialias:!0,dpr:Math.min(window.devicePixelRatio||1,2)}),m=_.gl}catch(i){console.warn("WarpText: WebGL could not be initialized.",i),re(!0);return}m.clearColor(0,0,0,0);const c=m.canvas;c.style.position="absolute",c.style.inset="0",c.style.width="100%",c.style.height="100%",c.style.display="block",c.setAttribute("aria-hidden","true"),x.appendChild(c),D=new Ee(m,{generateMipmaps:!1,premultiplyAlpha:!0,minFilter:m.LINEAR,magFilter:m.LINEAR,wrapS:m.CLAMP_TO_EDGE,wrapT:m.CLAMP_TO_EDGE}),J=new Me(m),d=new Pe(m,{vertex:We,fragment:Fe,transparent:!0,depthTest:!1,depthWrite:!1,uniforms:{uTextTexture:{value:D},uResolution:{value:new Float32Array([1,1])},uPointer:{value:new Float32Array([.5,.5])},uPointerActive:{value:0},uTime:{value:0},uWarpStrength:{value:l.current.warpStrength},uWarpScale:{value:l.current.warpScale},uSpeed:{value:l.current.speed},uPointerInfluence:{value:l.current.pointerInfluence},uPointerStrength:{value:l.current.pointerStrength},uRefraction:{value:l.current.refraction},uChromatic:{value:l.current.chromatic},uRipple:{value:l.current.ripple?1:0},uMotion:{value:R?0:1},uLens:{value:ye[l.current.lens]??0},uIntro:{value:0},uReveal:{value:0},uBackdrop:{value:0},uClicks:{value:U}}}),oe=new Te(m,{geometry:J,program:d});const j=()=>{O||C||_.render({scene:oe})},ie=async()=>{const i=++ae;if(document.fonts?.ready)try{await document.fonts.ready}catch{}if(O||C||i!==ae)return;const o=x.getBoundingClientRect();if(o.width<=0||o.height<=0)return;const w=Math.min(window.devicePixelRatio||1,2);le=window.getComputedStyle(x).color;const F=Oe({container:x,width:o.width,height:o.height,dpr:w,props:l.current});D.image=F.canvas,D.needsUpdate=!0,d.uniforms.uBackdrop.value=Be(F.ink)<.5?1:0,H=!0,j()},se=()=>{if(O||C)return;const i=x.getBoundingClientRect();i.width<=0||i.height<=0||(_.dpr=Math.min(window.devicePixelRatio||1,2),_.setSize(i.width,i.height),d.uniforms.uResolution.value[0]=m.drawingBufferWidth,d.uniforms.uResolution.value[1]=m.drawingBufferHeight,j(),ie())},ue=i=>{if(i.pointerType==="touch")return;const o=c.getBoundingClientRect();o.width<=0||o.height<=0||(u.tx=(i.clientX-o.left)/o.width,u.ty=1-(i.clientY-o.top)/o.height,u.activeTarget=1)},fe=()=>{u.activeTarget=0},ve=i=>{if(!l.current.clickRipple)return;const o=c.getBoundingClientRect();if(o.width<=0||o.height<=0)return;const w=U[ne];ne=(ne+1)%U.length,w[0]=(i.clientX-o.left)/o.width,w[1]=1-(i.clientY-o.top)/o.height,w[2]=0,w[3]=R?.35:1},me=i=>{i.preventDefault(),C=!0,s&&cancelAnimationFrame(s),s=0,re(!0)},de=()=>{N=!document.hidden,N&&z&&!s&&(s=requestAnimationFrame(q)),!N&&s&&(cancelAnimationFrame(s),s=0)},he=window.matchMedia?.("(prefers-reduced-motion: reduce)"),pe=i=>{R=i.matches,R&&(W=1),d.uniforms.uMotion.value=R?0:1,j()},q=i=>{if(O||C)return;const o=(i-ke)*.001,w=te?Math.min(i-te,50):16;te=i,ce+=1,H&&W<1&&(W=Math.min(1,W+w/Ae));const F=1-W;H&&ce%15===0&&window.getComputedStyle(x).color!==le&&ie();const $=Math.min(Math.max(l.current.idleDrift,0),1),G=u.activeTarget>0,Re=.5+Math.sin(o*.33)*(.08+$*.2),Se=.5+Math.cos(o*.27)*(.06+$*.2),ge=1-Math.exp(-w/(G?130:470));u.x+=((G?u.tx:Re)-u.x)*ge,u.y+=((G?u.ty:Se)-u.y)*ge,u.active+=((G?1:$)-u.active)*(1-Math.exp(-w/270)),U.forEach(V=>{V[3]<=0||(V[2]+=w/1e3,V[2]>De&&(V[3]=0))}),d.uniforms.uPointer.value[0]=u.x,d.uniforms.uPointer.value[1]=u.y,d.uniforms.uPointerActive.value=R?u.active*.35:u.active,d.uniforms.uTime.value=R?0:o,d.uniforms.uIntro.value=F*F*F,d.uniforms.uReveal.value=H?Ie(Math.min(1,W/.45)):0,j(),s=requestAnimationFrame(q)};return Z=new ResizeObserver(se),Z.observe(x),ee=new IntersectionObserver(([i])=>{z=i.isIntersecting,z&&N&&!s&&(s=requestAnimationFrame(q)),!z&&s&&(cancelAnimationFrame(s),s=0)},{threshold:0}),ee.observe(x),c.addEventListener("pointermove",ue),c.addEventListener("pointerleave",fe),c.addEventListener("pointerdown",ve),c.addEventListener("webglcontextlost",me,!1),document.addEventListener("visibilitychange",de),he?.addEventListener("change",pe),we(d,l.current),b.current={program:d,rasterize:ie},se(),s=requestAnimationFrame(q),()=>{if(O=!0,b.current=null,s&&cancelAnimationFrame(s),Z?.disconnect(),ee?.disconnect(),c.removeEventListener("pointermove",ue),c.removeEventListener("pointerleave",fe),c.removeEventListener("pointerdown",ve),c.removeEventListener("webglcontextlost",me),document.removeEventListener("visibilitychange",de),he?.removeEventListener("change",pe),!C)try{D?.texture&&m.deleteTexture(D.texture),J?.remove?.(),d?.remove?.(),m.getExtension("WEBGL_lose_context")?.loseContext()}catch{}c.parentNode===x&&x.removeChild(c)}},[]),xe.jsx("div",{ref:P,className:`warp-text ${Y}`.trim(),style:Q,role:"img","aria-label":n,children:K&&xe.jsx("span",{className:"warp-text__fallback","aria-hidden":"true",style:{color:e,fontFamily:k,fontWeight:y,fontSize:X(g),letterSpacing:X(E),lineHeight:M},children:n})})};export{Ue as default};
