import{c as H}from"./crafterui-BVQ2qVxh.js";import{r as R,j as f}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const ot=.09,rt=.05,at=.24,st=1.4,it=1.6,lt=.865,ct=120,ut=6,ft=60,dt=.25,Et=.06,mt=.085,Oe=.055,ht=1.4,Xe=.18,pt=1.15,He=.07,Rt=.22,Tt=20,te=(o,i,d)=>Math.min(d,Math.max(i,o)),gt=(o,i,d)=>o+(i-o)*d,me=o=>1-Math.pow(1-te(o,0,1),5),vt=`#version 300 es
in vec2 aPos;
uniform vec4 uRect;   // centre.xy, size.xy - px, origin at the stage centre
uniform vec2 uRes;
out vec2 vUv;
out vec2 vLocal;      // px from the panel centre, for the corner cut
void main() {
  vUv = vec2(aPos.x, 1.0 - aPos.y);
  vLocal = (aPos - 0.5) * uRect.zw;
  gl_Position = vec4((uRect.xy + vLocal) / (uRes * 0.5), 0.0, 1.0);
}`,xt=`#version 300 es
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
}`,_t=`#version 300 es
in vec2 aPos;
out vec2 vUv;
void main() {
  vUv = aPos;
  gl_Position = vec4(aPos * 2.0 - 1.0, 0.0, 1.0);
}`,bt=`#version 300 es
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
}`;function ke(o,i,d){const l=o.createProgram();if(!l)return null;for(const[m,_]of[[o.VERTEX_SHADER,i],[o.FRAGMENT_SHADER,d]]){const E=o.createShader(m);if(!E)return null;if(o.shaderSource(E,_),o.compileShader(E),!o.getShaderParameter(E,o.COMPILE_STATUS))return console.error(o.getShaderInfoLog(E)),null;o.attachShader(l,E),o.deleteShader(E)}return o.bindAttribLocation(l,0,"aPos"),o.linkProgram(l),o.getProgramParameter(l,o.LINK_STATUS)?l:(console.error(o.getProgramInfoLog(l)),null)}function Be(o,i){const d=new Map;return l=>{let m=d.get(l);return m===void 0&&(m=o.getUniformLocation(i,l),d.set(l,m)),m}}function It(){const o=document.createElement("canvas");o.width=o.height=1;const i=o.getContext("2d",{willReadFrequently:!0});return d=>{if(!i)return[0,0,0];i.fillStyle="#000",i.fillStyle=d,i.fillRect(0,0,1,1);const[l,m,_]=i.getImageData(0,0,1,1).data;return[l/255,m/255,_/255]}}function wt({items:o,brand:i,panelHeight:d=.62,gap:l=12,radius:m=6,tint:_="#009dff",focusable:E=!0,closeLabel:We="Close",className:he,...pe}){const Re=R.useRef(null),[N,je]=R.useState(0),[Te,k]=R.useState(null),[P,Ve]=R.useState(!1),[Ye,qe]=R.useState(!0),b=R.useRef({panelHeight:d,gap:l,radius:m,tint:_,focusable:E});b.current={panelHeight:d,gap:l,radius:m,tint:_,focusable:E};const U=R.useRef(null);U.current=Te;const ne=R.useRef(()=>{}),u=o.length,Ze=o.map(t=>t.image).join(" ");R.useEffect(()=>{const t=window.matchMedia("(prefers-reduced-motion: reduce)"),e=()=>Ve(t.matches);return e(),t.addEventListener("change",e),()=>t.removeEventListener("change",e)},[]),R.useEffect(()=>{const t=Re.current;if(!t||!u)return;const e=t.getContext("webgl2",{alpha:!1,antialias:!1});if(!e){qe(!1);return}const ge=It(),B=ke(e,vt,xt),W=ke(e,_t,bt);if(!B||!W)return;const I=Be(e,B),D=Be(e,W),j=e.createVertexArray();e.bindVertexArray(j);const ve=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,ve),e.bufferData(e.ARRAY_BUFFER,new Float32Array([0,0,1,0,0,1,0,1,1,0,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const ae=e.createFramebuffer(),F=e.createTexture();e.bindTexture(e.TEXTURE_2D,F),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.bindFramebuffer(e.FRAMEBUFFER,ae),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,F,0),e.bindFramebuffer(e.FRAMEBUFFER,null);const A=o.map(()=>({texture:null,aspect:1.5,fade:0})),ze=o.map((n,r)=>{const a=new Image;return a.crossOrigin="anonymous",a.decoding="async",a.onload=()=>{const s=e.createTexture();e.bindTexture(e.TEXTURE_2D,s),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,a),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR_MIPMAP_LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.generateMipmap(e.TEXTURE_2D),A[r].texture=s,A[r].aspect=a.naturalWidth/Math.max(a.naturalHeight,1)},a.src=n.image,a});let v=0,x=0,S=0,h=0,T=0,y=0,V=0,M=!0,Y=0,p=0,se=0,xe=0,ie=0,Ke=0,le=0,G=[0,0,0],_e=[0,.6,1];const C=new Float32Array(u),q=new Float32Array(u),Z=new Float32Array(u);let g=1,ce=1;const be=()=>{ce=x*b.current.panelHeight;let n=0;for(let r=0;r<u;r++)C[r]=ce*A[r].aspect,q[r]=n+C[r]/2,n+=C[r]+b.current.gap;g=Math.max(n,1)},z=(n,r)=>q[n]+Math.round((r-q[n])/g)*g,ue=n=>{let r=0,a=1/0;for(let s=0;s<u;s++){const J=Math.abs(z(s,n)-n);J<a&&(a=J,r=s)}return r},Ie=()=>{const n=t.clientWidth,r=t.clientHeight;if(!n||!r)return;const a=Math.min(window.devicePixelRatio||1,2);v=n,x=r,t.width=Math.round(n*a),t.height=Math.round(r*a),e.bindTexture(e.TEXTURE_2D,F),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,t.width,t.height,0,e.RGBA,e.UNSIGNED_BYTE,null),be()};Ie();const Ae=new ResizeObserver(Ie);Ae.observe(t);const Se=n=>{h+=n,V=performance.now(),M=!1};ne.current=n=>{if(U.current!==null)return;const a=((ue(h)+n)%u+u)%u;h=z(a,h),V=performance.now(),M=!0,T=0};const Me=n=>{if(U.current!==null)return;const r=Math.abs(n.deltaX)>Math.abs(n.deltaY)?n.deltaX:n.deltaY;n.preventDefault(),Se(r*st),T=0};t.addEventListener("wheel",Me,{passive:!1});let w=null,fe=0,de=0,K=0,Q=!1;const we=n=>{U.current===null&&(w=n.clientX,fe=0,K=0,Q=!0,de=performance.now(),T=0,t.setPointerCapture(n.pointerId))},Le=n=>{if(w===null)return;const r=w-n.clientX;K=r*(n.pointerType==="touch"?1:it),fe+=Math.abs(r),w=n.clientX,de=performance.now(),Se(K)},$=n=>{if(w===null)return;const r=n.pointerType==="touch"?12:ut,a=fe<r;if(w=null,Q=!1,!a&&performance.now()-de<90&&(T=K),a&&b.current.focusable){const s=Qe(n.clientX);s>=0&&(h=z(s,h),k(s))}},Qe=n=>{const r=n-t.getBoundingClientRect().left-v/2,a=1-.25*y;for(let s=0;s<u;s++)if(Math.abs(r-Z[s])<=C[s]*a/2)return s;return-1};t.addEventListener("pointerdown",we),t.addEventListener("pointermove",Le),t.addEventListener("pointerup",$),t.addEventListener("pointercancel",$);const Ne=n=>{if(le=requestAnimationFrame(Ne),!v||!x)return;const r=ie?Math.min((n-ie)/1e3,1/20):0;ie=n,xe+=r,be(),Ke++%Tt===0&&(G=ge(getComputedStyle(t).backgroundColor),_e=ge(b.current.tint)),A.some(c=>c.texture)&&(Y=P?1:Math.min(1,Y+r/pt));const a=U.current;a!==null&&(se=a);const s=a===null?0:1;p=P?s:p+(s-p)*mt,Math.abs(p-s)<.002&&(p=s),Math.abs(T)>.4?(h+=T,T*=lt,V=n,M=!1):T=0,!M&&!Q&&n-V>ct&&!T&&(h=z(ue(h),h),M=!0);const J=S,$e=Q?at:M?rt:ot;S+=(h-S)*(P?1:$e);const Je=Math.abs(S-J),Pe=te(Je/ft,0,1);y+=(Pe-y)*(Pe>y?dt:Et);const Ee=ue(S);je(c=>c===Ee?c:Ee),e.bindFramebuffer(e.FRAMEBUFFER,ae),e.viewport(0,0,t.width,t.height),e.clearColor(G[0],G[1],G[2],1),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(B),e.bindVertexArray(j),e.uniform2f(I("uRes"),v,x),e.uniform3fv(I("uBg"),G),e.uniform1i(I("uTex"),0),e.uniform1f(I("uRadius"),b.current.radius),e.activeTexture(e.TEXTURE0);const et=1-.25*y,Ue=v/2,De=Math.ceil(v/g)+2;for(let c=0;c<u;c++){const L=A[c];L.fade=Math.min(1,L.fade+(L.texture?r*5:0)),Z[c]=1/0;const tt=((q[c]-S)%g+g*1.5)%g-g/2,nt=Math.abs(c-Ee),Fe=me(te(Y*(1+He*u)-nt*He,0,1)),ye=gt(Rt,1,Fe)*et;let ee=C[c]*ye,Ge=ce*ye,Ce=(1-Fe)*x*.55;if(p>0)if(c===se)ee*=1+Xe*p,Ge*=1+Xe*p;else{const O=me(te(p*(1+Oe*u)-Math.abs(c-se)*Oe,0,1));Ce-=O*x*ht}for(let O=0;O<De;O++){const X=tt+(O-Math.floor(De/2))*g;X<-Ue-ee||X>Ue+ee||(Math.abs(X)<Math.abs(Z[c])&&(Z[c]=X),L.texture&&(e.bindTexture(e.TEXTURE_2D,L.texture),e.uniform4f(I("uRect"),X,Ce,ee,Ge),e.uniform1f(I("uFade"),L.fade),e.drawArrays(e.TRIANGLES,0,6)))}}e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,t.width,t.height),e.useProgram(W),e.bindVertexArray(j),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,F),e.uniform1i(D("uTex"),0),e.uniform1f(D("uAspect"),v/x),e.uniform1f(D("uTime"),P?0:xe),e.uniform1f(D("uStrength"),me(Y)*(1-p)),e.uniform3fv(D("uTint"),_e),e.drawArrays(e.TRIANGLES,0,6)};return le=requestAnimationFrame(Ne),()=>{cancelAnimationFrame(le),Ae.disconnect(),t.removeEventListener("wheel",Me),t.removeEventListener("pointerdown",we),t.removeEventListener("pointermove",Le),t.removeEventListener("pointerup",$),t.removeEventListener("pointercancel",$);for(const n of ze)n.onload=null;for(const n of A)n.texture&&e.deleteTexture(n.texture);e.deleteTexture(F),e.deleteFramebuffer(ae),e.deleteBuffer(ve),e.deleteVertexArray(j),e.deleteProgram(B),e.deleteProgram(W)}},[Ze,u,P]);const oe=o[N],re=Te!==null;return Ye?f.jsxs("section",{"aria-roledescription":"carousel","aria-label":i??"Gallery",className:H("bg-background text-foreground relative h-full min-h-[24rem] w-full overflow-hidden select-none",he),...pe,children:[f.jsx("canvas",{ref:Re,tabIndex:0,role:"listbox","aria-label":i??"Gallery","aria-activedescendant":`glass-lens-${N}`,className:H("bg-background focus-visible:outline-foreground absolute inset-0 h-full w-full touch-pan-y outline-none focus-visible:outline-2 focus-visible:-outline-offset-4",re?"cursor-default":"cursor-grab active:cursor-grabbing"),onKeyDown:t=>{if(t.key==="ArrowRight")ne.current(1);else if(t.key==="ArrowLeft")ne.current(-1);else if(t.key==="Escape")k(null);else if(E&&(t.key==="Enter"||t.key===" "))k(e=>e===null?N:null);else return;t.preventDefault()}}),f.jsx("ul",{className:"sr-only",children:o.map((t,e)=>f.jsxs("li",{id:`glass-lens-${e}`,role:"option","aria-selected":e===N,children:[t.title,t.caption?`. ${t.caption}`:""]},t.image))}),i?f.jsx("div",{className:"pointer-events-none absolute top-[6%] left-[5%] text-sm font-medium tracking-tight",children:i}):null,f.jsxs("div",{className:H("pointer-events-none absolute bottom-[7%] left-[5%] max-w-[70%] transition-opacity duration-500",re?"opacity-0":"opacity-100"),children:[f.jsx("div",{className:"text-2xl leading-none font-medium tracking-tight",children:oe?.title}),oe?.caption?f.jsx("div",{className:"text-muted-foreground mt-1.5 text-sm",children:oe.caption}):null]}),f.jsxs("div",{className:"text-muted-foreground pointer-events-none absolute right-[5%] bottom-[7%] text-sm tabular-nums",children:[String(N+1).padStart(2,"0"),f.jsxs("span",{className:"opacity-50",children:[" / ",String(u).padStart(2,"0")]})]}),E?f.jsx("button",{type:"button",onClick:()=>k(null),className:H("border-border bg-background/70 text-foreground focus-visible:outline-foreground absolute top-[6%] right-[5%] cursor-pointer rounded-full border px-3.5 py-1.5 text-xs backdrop-blur-sm transition outline-none focus-visible:outline-2 focus-visible:outline-offset-2",re?"opacity-100":"pointer-events-none opacity-0"),children:We}):null]}):f.jsx("section",{"aria-roledescription":"carousel","aria-label":i??"Gallery",className:H("bg-background text-foreground relative h-full min-h-[24rem] w-full",he),...pe,children:f.jsx("ul",{className:"flex h-full snap-x snap-mandatory items-center gap-3 overflow-x-auto px-[5%]",children:o.map(t=>f.jsx("li",{className:"h-[58%] shrink-0 snap-center",children:f.jsx("img",{src:t.image,alt:t.title,className:"bg-muted h-full w-auto rounded-lg object-cover"})},t.image))})})}export{wt as default};
