import{c as H}from"./crafterui-RNcvrfYw.js";import{r as R,j as l}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const it=.09,lt=.05,ct=.24,ut=1.4,ft=1.6,dt=.865,Et=120,mt=6,pt=60,ht=.25,Rt=.06,Tt=.085,Xe=.055,gt=1.4,ke=.18,vt=1.15,He=.07,xt=.22,_t=20,ne=(r,i,c)=>Math.min(c,Math.max(i,r)),bt=(r,i,c)=>r+(i-r)*c,pe=r=>1-Math.pow(1-ne(r,0,1),5),It=`#version 300 es
in vec2 aPos;
uniform vec4 uRect;   // centre.xy, size.xy - px, origin at the stage centre
uniform vec2 uRes;
out vec2 vUv;
out vec2 vLocal;      // px from the panel centre, for the corner cut
void main() {
  vUv = vec2(aPos.x, 1.0 - aPos.y);
  vLocal = (aPos - 0.5) * uRect.zw;
  gl_Position = vec4((uRect.xy + vLocal) / (uRes * 0.5), 0.0, 1.0);
}`,At=`#version 300 es
precision highp float;
in vec2 vUv;
in vec2 vLocal;
uniform sampler2D uTex;
uniform vec4 uRect;
uniform vec3 uBg;
uniform float uFade;    // still loading -> the panel is only its own shadow
uniform float uRadius;
out vec4 fragColor;

float sdRoundBox(vec2 p, vec2 b, float r) {
  vec2 q = abs(p) - b + r;
  return min(max(q.x, q.y), 0.0) + length(max(q, 0.0)) - r;
}

void main() {
  // Corners are clipped rather than alpha-blended. The strip is opaque and the
  // surface behind it is the identical colour, so there is nothing to blend.
  float d = sdRoundBox(vLocal, uRect.zw * 0.5, min(uRadius, min(uRect.z, uRect.w) * 0.5));
  if (d > 0.0) discard;
  fragColor = vec4(mix(uBg, texture(uTex, vUv).rgb, uFade), 1.0);
}`,St=`#version 300 es
in vec2 aPos;
out vec2 vUv;
void main() {
  vUv = aPos;
  gl_Position = vec4(aPos * 2.0 - 1.0, 0.0, 1.0);
}`,Mt=`#version 300 es
precision highp float;
#define SAMPLES 12

in vec2 vUv;
uniform sampler2D uTex;
uniform float uAspect;
uniform float uTime;
uniform float uStrength;
uniform vec3 uTint;
out vec4 fragColor;

const float SIZE_X = 0.565;     // half-width, in screen-height units
const float SIZE_Y = 1.0;       // half-height - past the frame, so it never closes
const float ROTATION = 1.13446; // 65 degrees
const float DISPERSION = 11.0;
const float GLOW = 4.2;
const float WHITE_GLOW = 0.24;
const float NOVA_SIZE = 12.0;
const float RING = 6.0;
const float RING_RADIUS = 0.49;
const float RING_WIDTH = 0.014;
const float SHIMMER_FREQ = 12.0;
const float SHIMMER_SPEED = 3.5;
const float SHIMMER_DEPTH = 0.12;
const float RIM_START = 0.578;
const float RIM_TANGENTIAL = 0.6;
const float RIM_FREQ_1 = 2.0;
const float RIM_FREQ_2 = 1.0;
const float RIM_LINE = 1.4;
const float RIM_LINE_POS = 0.488;
const float RIM_LINE_WIDTH = 0.003;

void main() {
  vec3 base = texture(uTex, vUv).rgb;

  // Converted to local coordinates, corrected for aspect, then rotated, so the
  // region and all of its internal structure turn as one.
  vec2 offset = vUv - 0.5;
  vec2 p = vec2(offset.x * uAspect, offset.y);
  float ca = cos(ROTATION), sa = sin(ROTATION);
  p = mat2(ca, -sa, sa, ca) * p;

  float nd = length(p / vec2(SIZE_X, SIZE_Y));
  if (nd > 1.0 || uStrength < 0.001) {
    fragColor = vec4(base, 1.0);
    return;
  }
  float shape = clamp(nd, 0.0, 1.0);

  vec2 radial = normalize(offset + 1e-6);
  vec2 tangent = vec2(-radial.y, radial.x);
  float angle = atan(p.y, p.x);

  // Perimeter undulation, applied tangentially so the strip travels along the
  // boundary rather than being displaced outward through it.
  float rim = smoothstep(RIM_START, 1.0, nd);
  float wave = sin(angle * RIM_FREQ_1) * 0.55 + sin(angle * RIM_FREQ_2) * 0.25;
  vec2 baseUV = 0.5 + offset
    + tangent * wave * rim * (SIZE_X + SIZE_Y) * 0.5 * RIM_TANGENTIAL * uStrength;

  // Channel separation: a single run of taps along the radial direction, each
  // weighted per channel and normalised afterwards, so the interior stays
  // neutral and only the perimeter resolves into colour.
  vec2 dispDir = offset * DISPERSION * 0.004 * smoothstep(0.55, 1.0, nd) * uStrength;
  vec3 col = vec3(0.0);
  vec3 weight = vec3(0.0);
  for (int i = 0; i < SAMPLES; i++) {
    float t = float(i) / float(SAMPLES - 1);
    vec3 w = vec3(
      exp(-pow((t - 0.0) / 0.38, 2.0)),
      exp(-pow((t - 0.5) / 0.38, 2.0)),
      exp(-pow((t - 1.0) / 0.38, 2.0))
    );
    col += texture(uTex, baseUV + dispDir * (t - 0.5)).rgb * w;
    weight += w;
  }
  col /= max(weight, vec3(0.001));

  // Slight darkening toward the interior - the only indication that the centre
  // looks through more material than the boundary does.
  col *= mix(0.91, 1.0, smoothstep(0.0, 0.38, shape));

  float r2 = shape * shape * 0.25;
  float gs = max(NOVA_SIZE * GLOW * 0.003, 0.004);
  float nova = (exp(-r2 / gs) + exp(-r2 / (gs * 7.0)) * 0.18)
             * WHITE_GLOW * (GLOW / 17.0) * 1.15;
  col += vec3(nova * uStrength);

  float dC = shape * 0.5;
  float ring = exp(-pow((dC - RING_RADIUS) / RING_WIDTH, 2.0)) * RING * (GLOW / 17.0) * 1.8;
  ring *= sin(angle * SHIMMER_FREQ + uTime * SHIMMER_SPEED) * SHIMMER_DEPTH + (1.0 - SHIMMER_DEPTH);
  float aura = exp(-pow((dC - RING_RADIUS) / (RING_WIDTH * 6.0), 2.0)) * 0.28 * RING * (GLOW / 17.0);
  col += uTint * (ring + aura) * uStrength;
  col += vec3(exp(-pow((dC - RIM_LINE_POS) / RIM_LINE_WIDTH, 2.0)) * RIM_LINE * uStrength);

  fragColor = vec4(mix(base, col, smoothstep(1.0, 0.93, nd)), 1.0);
}`;function Be(r,i,c){const u=r.createProgram();if(!u)return null;for(const[m,_]of[[r.VERTEX_SHADER,i],[r.FRAGMENT_SHADER,c]]){const E=r.createShader(m);if(!E)return null;if(r.shaderSource(E,_),r.compileShader(E),!r.getShaderParameter(E,r.COMPILE_STATUS))return console.error(r.getShaderInfoLog(E)),null;r.attachShader(u,E),r.deleteShader(E)}return r.bindAttribLocation(u,0,"aPos"),r.linkProgram(u),r.getProgramParameter(u,r.LINK_STATUS)?u:(console.error(r.getProgramInfoLog(u)),null)}function We(r,i){const c=new Map;return u=>{let m=c.get(u);return m===void 0&&(m=r.getUniformLocation(i,u),c.set(u,m)),m}}function wt(){const r=document.createElement("canvas");r.width=r.height=1;const i=r.getContext("2d",{willReadFrequently:!0});return c=>{if(!i)return[0,0,0];i.fillStyle="#000",i.fillStyle=c,i.fillRect(0,0,1,1);const[u,m,_]=i.getImageData(0,0,1,1).data;return[u/255,m/255,_/255]}}function Ut({items:r,brand:i,panelHeight:c=.62,gap:u=12,radius:m=6,tint:_="#009dff",focusable:E=!0,closeLabel:je="Close",className:he,label:Ve,counter:Ye=!0,counterSeparator:qe="/",...Re}){const re=Ve||i||"Gallery",Te=R.useRef(null),[N,Ze]=R.useState(0),[ge,B]=R.useState(null),[P,ze]=R.useState(!1),[Ke,Qe]=R.useState(!0),b=R.useRef({panelHeight:c,gap:u,radius:m,tint:_,focusable:E});b.current={panelHeight:c,gap:u,radius:m,tint:_,focusable:E};const F=R.useRef(null);F.current=ge;const oe=R.useRef(()=>{}),d=r.length,$e=r.map(t=>t.image).join(" ");R.useEffect(()=>{const t=window.matchMedia("(prefers-reduced-motion: reduce)"),e=()=>ze(t.matches);return e(),t.addEventListener("change",e),()=>t.removeEventListener("change",e)},[]),R.useEffect(()=>{const t=Te.current;if(!t||!d)return;const e=t.getContext("webgl2",{alpha:!1,antialias:!1});if(!e){Qe(!1);return}const ve=wt(),W=Be(e,It,At),j=Be(e,St,Mt);if(!W||!j)return;const I=We(e,W),D=We(e,j),V=e.createVertexArray();e.bindVertexArray(V);const xe=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,xe),e.bufferData(e.ARRAY_BUFFER,new Float32Array([0,0,1,0,0,1,0,1,1,0,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const se=e.createFramebuffer(),y=e.createTexture();e.bindTexture(e.TEXTURE_2D,y),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.bindFramebuffer(e.FRAMEBUFFER,se),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,y,0),e.bindFramebuffer(e.FRAMEBUFFER,null);const A=r.map(()=>({texture:null,aspect:1.5,fade:0})),Je=r.map((n,o)=>{const a=new Image;return a.crossOrigin="anonymous",a.decoding="async",a.onload=()=>{const s=e.createTexture();e.bindTexture(e.TEXTURE_2D,s),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,a),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR_MIPMAP_LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.generateMipmap(e.TEXTURE_2D),A[o].texture=s,A[o].aspect=a.naturalWidth/Math.max(a.naturalHeight,1)},a.src=n.image,a});let v=0,x=0,S=0,p=0,T=0,G=0,Y=0,M=!0,q=0,h=0,ie=0,_e=0,le=0,et=0,ce=0,C=[0,0,0],be=[0,.6,1];const O=new Float32Array(d),Z=new Float32Array(d),z=new Float32Array(d);let g=1,ue=1;const Ie=()=>{ue=x*b.current.panelHeight;let n=0;for(let o=0;o<d;o++)O[o]=ue*A[o].aspect,Z[o]=n+O[o]/2,n+=O[o]+b.current.gap;g=Math.max(n,1)},K=(n,o)=>Z[n]+Math.round((o-Z[n])/g)*g,fe=n=>{let o=0,a=1/0;for(let s=0;s<d;s++){const ee=Math.abs(K(s,n)-n);ee<a&&(a=ee,o=s)}return o},Ae=()=>{const n=t.clientWidth,o=t.clientHeight;if(!n||!o)return;const a=Math.min(window.devicePixelRatio||1,2);v=n,x=o,t.width=Math.round(n*a),t.height=Math.round(o*a),e.bindTexture(e.TEXTURE_2D,y),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,t.width,t.height,0,e.RGBA,e.UNSIGNED_BYTE,null),Ie()};Ae();const Se=new ResizeObserver(Ae);Se.observe(t);const Me=n=>{p+=n,Y=performance.now(),M=!1};oe.current=n=>{if(F.current!==null)return;const a=((fe(p)+n)%d+d)%d;p=K(a,p),Y=performance.now(),M=!0,T=0};const we=n=>{if(F.current!==null)return;const o=Math.abs(n.deltaX)>Math.abs(n.deltaY)?n.deltaX:n.deltaY;n.preventDefault(),Me(o*ut),T=0};t.addEventListener("wheel",we,{passive:!1});let w=null,de=0,Ee=0,Q=0,$=!1;const Le=n=>{F.current===null&&(w=n.clientX,de=0,Q=0,$=!0,Ee=performance.now(),T=0,t.setPointerCapture(n.pointerId))},Ne=n=>{if(w===null)return;const o=w-n.clientX;Q=o*(n.pointerType==="touch"?1:ft),de+=Math.abs(o),w=n.clientX,Ee=performance.now(),Me(Q)},J=n=>{if(w===null)return;const o=n.pointerType==="touch"?12:mt,a=de<o;if(w=null,$=!1,!a&&performance.now()-Ee<90&&(T=Q),a&&b.current.focusable){const s=tt(n.clientX);s>=0&&(p=K(s,p),B(s))}},tt=n=>{const o=n-t.getBoundingClientRect().left-v/2,a=1-.25*G;for(let s=0;s<d;s++)if(Math.abs(o-z[s])<=O[s]*a/2)return s;return-1};t.addEventListener("pointerdown",Le),t.addEventListener("pointermove",Ne),t.addEventListener("pointerup",J),t.addEventListener("pointercancel",J);const Pe=n=>{if(ce=requestAnimationFrame(Pe),!v||!x)return;const o=le?Math.min((n-le)/1e3,1/20):0;le=n,_e+=o,Ie(),et++%_t===0&&(C=ve(getComputedStyle(t).backgroundColor),be=ve(b.current.tint)),A.some(f=>f.texture)&&(q=P?1:Math.min(1,q+o/vt));const a=F.current;a!==null&&(ie=a);const s=a===null?0:1;h=P?s:h+(s-h)*Tt,Math.abs(h-s)<.002&&(h=s),Math.abs(T)>.4?(p+=T,T*=dt,Y=n,M=!1):T=0,!M&&!$&&n-Y>Et&&!T&&(p=K(fe(p),p),M=!0);const ee=S,nt=$?ct:M?lt:it;S+=(p-S)*(P?1:nt);const rt=Math.abs(S-ee),Fe=ne(rt/pt,0,1);G+=(Fe-G)*(Fe>G?ht:Rt);const me=fe(S);Ze(f=>f===me?f:me),e.bindFramebuffer(e.FRAMEBUFFER,se),e.viewport(0,0,t.width,t.height),e.clearColor(C[0],C[1],C[2],1),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(W),e.bindVertexArray(V),e.uniform2f(I("uRes"),v,x),e.uniform3fv(I("uBg"),C),e.uniform1i(I("uTex"),0),e.uniform1f(I("uRadius"),b.current.radius),e.activeTexture(e.TEXTURE0);const ot=1-.25*G,Ue=v/2,De=Math.ceil(v/g)+2;for(let f=0;f<d;f++){const L=A[f];L.fade=Math.min(1,L.fade+(L.texture?o*5:0)),z[f]=1/0;const at=((Z[f]-S)%g+g*1.5)%g-g/2,st=Math.abs(f-me),ye=pe(ne(q*(1+He*d)-st*He,0,1)),Ge=bt(xt,1,ye)*ot;let te=O[f]*Ge,Ce=ue*Ge,Oe=(1-ye)*x*.55;if(h>0)if(f===ie)te*=1+ke*h,Ce*=1+ke*h;else{const X=pe(ne(h*(1+Xe*d)-Math.abs(f-ie)*Xe,0,1));Oe-=X*x*gt}for(let X=0;X<De;X++){const k=at+(X-Math.floor(De/2))*g;k<-Ue-te||k>Ue+te||(Math.abs(k)<Math.abs(z[f])&&(z[f]=k),L.texture&&(e.bindTexture(e.TEXTURE_2D,L.texture),e.uniform4f(I("uRect"),k,Oe,te,Ce),e.uniform1f(I("uFade"),L.fade),e.drawArrays(e.TRIANGLES,0,6)))}}e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,t.width,t.height),e.useProgram(j),e.bindVertexArray(V),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,y),e.uniform1i(D("uTex"),0),e.uniform1f(D("uAspect"),v/x),e.uniform1f(D("uTime"),P?0:_e),e.uniform1f(D("uStrength"),pe(q)*(1-h)),e.uniform3fv(D("uTint"),be),e.drawArrays(e.TRIANGLES,0,6)};return ce=requestAnimationFrame(Pe),()=>{cancelAnimationFrame(ce),Se.disconnect(),t.removeEventListener("wheel",we),t.removeEventListener("pointerdown",Le),t.removeEventListener("pointermove",Ne),t.removeEventListener("pointerup",J),t.removeEventListener("pointercancel",J);for(const n of Je)n.onload=null;for(const n of A)n.texture&&e.deleteTexture(n.texture);e.deleteTexture(y),e.deleteFramebuffer(se),e.deleteBuffer(xe),e.deleteVertexArray(V),e.deleteProgram(W),e.deleteProgram(j)}},[$e,d,P]);const U=r[N],ae=ge!==null;return Ke?l.jsxs("section",{"aria-roledescription":"carousel","aria-label":re,className:H("bg-background text-foreground relative h-full min-h-[24rem] w-full overflow-hidden select-none",he),...Re,children:[l.jsx("canvas",{ref:Te,tabIndex:0,role:"listbox","aria-label":re,"aria-activedescendant":`glass-lens-${N}`,className:H("bg-background focus-visible:outline-foreground absolute inset-0 h-full w-full touch-pan-y outline-none focus-visible:outline-2 focus-visible:-outline-offset-4",ae?"cursor-default":"cursor-grab active:cursor-grabbing"),onKeyDown:t=>{if(t.key==="ArrowRight")oe.current(1);else if(t.key==="ArrowLeft")oe.current(-1);else if(t.key==="Escape")B(null);else if(E&&(t.key==="Enter"||t.key===" "))B(e=>e===null?N:null);else return;t.preventDefault()}}),l.jsx("ul",{className:"sr-only",children:r.map((t,e)=>l.jsxs("li",{id:`glass-lens-${e}`,role:"option","aria-selected":e===N,children:[t.title,t.caption?`. ${t.caption}`:""]},t.image))}),i?l.jsx("div",{"data-rbb-part":"brand",className:"pointer-events-none absolute top-[6%] left-[5%] text-sm font-medium tracking-tight",children:i}):null,l.jsxs("div",{className:H("pointer-events-none absolute bottom-[7%] left-[5%] max-w-[70%] transition-opacity duration-500",ae?"opacity-0":"opacity-100"),children:[l.jsx("div",{"data-rbb-part":"title",className:"text-2xl leading-none font-medium tracking-tight",children:l.jsx(Lt,{href:U?.href,newTab:U?.newTab,children:U?.title})}),U?.caption?l.jsx("div",{"data-rbb-part":"caption",className:"text-muted-foreground mt-1.5 text-sm",children:U.caption}):null]}),Ye?l.jsxs("div",{"data-rbb-part":"counter",className:"text-muted-foreground pointer-events-none absolute right-[5%] bottom-[7%] text-sm tabular-nums",children:[String(N+1).padStart(2,"0"),l.jsxs("span",{className:"opacity-50",children:[" ",qe," ",String(d).padStart(2,"0")]})]}):null,E?l.jsx("button",{type:"button",onClick:()=>B(null),"data-rbb-part":"closeButton",className:H("border-border bg-background/70 text-foreground focus-visible:outline-foreground absolute top-[6%] right-[5%] cursor-pointer rounded-full border px-3.5 py-1.5 text-xs backdrop-blur-sm transition outline-none focus-visible:outline-2 focus-visible:outline-offset-2",ae?"opacity-100":"pointer-events-none opacity-0"),children:je}):null]}):l.jsx("section",{"aria-roledescription":"carousel","aria-label":re,className:H("bg-background text-foreground relative h-full min-h-[24rem] w-full",he),...Re,children:l.jsx("ul",{className:"flex h-full snap-x snap-mandatory items-center gap-3 overflow-x-auto px-[5%]",children:r.map(t=>l.jsx("li",{className:"h-[58%] shrink-0 snap-center",children:l.jsx("img",{src:t.image,alt:t.title,className:"bg-muted h-full w-auto rounded-lg object-cover"})},t.image))})})}function Lt({href:r,newTab:i,children:c}){return r?l.jsx("a",{href:r,target:i?"_blank":void 0,rel:i?"noopener":void 0,style:{pointerEvents:"auto"},children:c}):l.jsx(l.Fragment,{children:c})}export{Ut as default};
