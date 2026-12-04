/* empty css                 */import{r as D,j as fe}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Ge="(prefers-reduced-motion: reduce)";function qe(){return typeof window>"u"?!1:window.matchMedia?.(Ge)?.matches??!1}function $e(e){if(typeof window>"u"||!window.matchMedia)return()=>{};const r=window.matchMedia(Ge);return r.addEventListener("change",e),()=>r.removeEventListener("change",e)}function Ve(){return!1}function Ye(){return D.useSyncExternalStore($e,qe,Ve)}const Qe=[[.88,-.08],[.86,.07],[.79,.2],[.63,.32],[.47,.43],[.37,.52],[.47,.585],[.67,.625],[.82,.69],[.83,.77],[.73,.86],[.6,.97],[.48,1.08]],Se=1.405,w=44,De=.5,Ke=160,Je=1.5,Ze=.045,et=.11,tt=.2,ot=.22,rt=3.1,nt=2.6,it=6.1,Le=.4,at=2,Ue=.4,st=`#version 300 es
in vec2 aPos;
void main() { gl_Position = vec4(aPos, 0.0, 1.0); }`,ut=`#version 300 es
precision highp float;
uniform sampler2D uField;
uniform vec2 uRes;
uniform vec2 uToUv;
uniform float uAdvect;
uniform float uDecay;
uniform vec2 uPointer;
uniform vec2 uStir;
uniform float uRadius;
uniform float uAspect;
out vec4 outColor;

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec2 v = texture(uField, uv).xy;
  vec2 carried = texture(uField, uv - v * uToUv * uAdvect).xy * uDecay;
  vec2 d = (uv - uPointer) * vec2(uAspect, 1.0);
  float r2 = uRadius * uRadius;
  float s = exp(-dot(d, d) / r2);
  // a little sideways swirl off the stroke, so it reads as liquid rather than a straight drag
  // each side of the stroke curls the opposite way
  float across = dot(d, normalize(vec2(-uStir.y, uStir.x) + 1e-6)) / max(uRadius, 1e-3);
  vec2 swirl = vec2(-uStir.y, uStir.x) * across * 0.2;
  vec2 next = carried + (uStir + swirl) * s;
  float m = length(next);
  if (m > ${Ue.toFixed(2)}) next *= ${Ue.toFixed(2)} / m;
  outColor = vec4(next, 0.0, 1.0);
}`,ct=`#version 300 es
precision highp float;
#define N ${w}
uniform vec2 uRes;
uniform float uAspect;
uniform float uScale;
uniform vec2 uPts[N];
// x: light along the spine, y: light pooled in its bends
uniform vec2 uE[N];
uniform vec4 uWidths;
uniform vec3 uBg;
uniform vec3 uCoreE;
uniform vec3 uGlowE;
uniform vec3 uHaloE;
uniform sampler2D uField;
uniform float uSmear;
out vec4 outColor;

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec2 drag = uSmear > 0.0 ? texture(uField, uv).xy : vec2(0.0);
  // show the light from where the stir dragged it from
  vec2 p = vec2((uv.x - 0.5) * uAspect, uv.y - 0.5) / uScale - drag;

  float CW = uWidths.x;
  float GW = uWidths.y;
  float HW = uWidths.z;
  float PW = uWidths.w;
  float minD = 1e3;
  float minE = 0.0;
  float glow = 0.0;
  float halo = 0.0;
  float pool = 0.0;

  for (int i = 0; i < N - 1; i++) {
    vec2 a = uPts[i];
    vec2 ab = uPts[i + 1] - a;
    float h = clamp(dot(p - a, ab) / max(dot(ab, ab), 1e-6), 0.0, 1.0);
    float d = length(p - a - ab * h);
    if (d < minD) {
      minD = d;
      minE = mix(uE[i].x, uE[i + 1].x, h);
    }
    // a blurred line is a sum of soft dots along it, so bends pile up light on their inside
    float len = length(ab);
    vec2 q = p - (a + ab * 0.5);
    float d2 = dot(q, q);
    float e = 0.5 * (uE[i].x + uE[i + 1].x) * len;
    glow += e * exp(-d2 / (GW * GW));
    halo += e * exp(-d2 / (HW * HW));
    vec2 f = p - a;
    pool += uE[i].y * len * exp(-dot(f, f) / (PW * PW));
  }
  // normalise the sums so a straight stretch peaks at 1
  glow /= GW * 1.7725;
  halo /= HW * 1.7725;
  pool /= PW * 1.7725;
  float core = minE * exp(-(minD * minD) / (CW * CW));

  // stirred light glows a touch brighter, like it's been woken up
  float wake = 1.0 + uSmear * min(length(drag) * 2.5, 0.5);
  vec3 light = (core * uCoreE + (glow + pool) * uGlowE + halo * uHaloE) * wake;
  vec3 col = 1.0 - (1.0 - uBg) * exp(-light);
  outColor = vec4(col, 1.0);
}`,ft=`#version 300 es
precision highp float;
uniform sampler2D uGlow;
uniform vec2 uRes;
uniform float uGrain;
uniform float uSeed;
out vec4 outColor;

float hash(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec3 col = texture(uGlow, uv).rgb;
  float n = hash(gl_FragCoord.xy + uSeed * 91.7) + hash(gl_FragCoord.xy * 1.37 - uSeed * 47.3) - 1.0;
  // film grain sits mostly in the mids, like the print it was traced from
  float lum = dot(col, vec3(0.299, 0.587, 0.114));
  col += n * uGrain * (0.35 + lum * (1.0 - lum) * 2.6);
  outColor = vec4(col, 1.0);
}`;function Ce(e){let r=e.replace("#","").trim();r.length===3&&(r=r.split("").map(s=>s+s).join(""));const a=parseInt(r.slice(0,6),16);return Number.isNaN(a)?[0,0,0]:[(a>>16&255)/255,(a>>8&255)/255,(a&255)/255]}function de(e,r){return Ce(e).map((s,d)=>Math.max(Math.log((1-r[d])/Math.max(1-Math.min(s,.985),.015)),0))}function Ie(e,r,a){const s=e.createShader(r);if(e.shaderSource(s,a),e.compileShader(s),!e.getShaderParameter(s,e.COMPILE_STATUS)){const d=e.getShaderInfoLog(s);throw e.deleteShader(s),new Error(`AuroraRibbon shader: ${d}`)}return s}function le(e,r){const a=e.createProgram(),s=Ie(e,e.VERTEX_SHADER,st),d=Ie(e,e.FRAGMENT_SHADER,r);if(e.attachShader(a,s),e.attachShader(a,d),e.bindAttribLocation(a,0,"aPos"),e.linkProgram(a),e.deleteShader(s),e.deleteShader(d),!e.getProgramParameter(a,e.LINK_STATUS))throw new Error(`AuroraRibbon program: ${e.getProgramInfoLog(a)}`);return a}function me(e){const r=e.createTexture();return e.bindTexture(e.TEXTURE_2D,r),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),{tex:r,fbo:e.createFramebuffer()}}function J(e,r,a,s,d){e.bindTexture(e.TEXTURE_2D,r.tex),d?e.texImage2D(e.TEXTURE_2D,0,e.RGBA16F,a,s,0,e.RGBA,e.HALF_FLOAT,null):e.texImage2D(e.TEXTURE_2D,0,e.RGBA8,a,s,0,e.RGBA,e.UNSIGNED_BYTE,null),e.bindFramebuffer(e.FRAMEBUFFER,r.fbo),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,r.tex,0),e.clearColor(0,0,0,1),e.clear(e.COLOR_BUFFER_BIT),e.bindFramebuffer(e.FRAMEBUFFER,null)}function We(e,r,a,s,d){const L=d*d,N=L*d;return .5*(2*r+(-e+a)*d+(2*e-5*r+4*a-s)*L+(-e+3*r-3*a+s)*N)}const Z=(e,r)=>Math.sin(e+r)-Math.sin(r),he=(e,r,a)=>{const s=Math.min(Math.max((a-e)/(r-e),0),1);return s*s*(3-2*s)};function ht({backgroundColor:e="#0c1218",haloColor:r="#13605d",glowColor:a="#73bea1",coreColor:s="#b8bc5b",intensity:d=1,softness:L=1,speed:N=1,flow:ee=1,grain:te=.06,interactive:oe=!0,smearStrength:re=1,smearRadius:ne=.08,children:ve,className:Oe=""}){const Ee=D.useRef(null),Re=D.useRef(null),ie=Ye(),b=D.useRef({backgroundColor:e,haloColor:r,glowColor:a,coreColor:s,intensity:d,softness:L,speed:N,flow:ee,grain:te,interactive:oe,smearStrength:re,smearRadius:ne,reducedMotion:ie}),ae=D.useRef(()=>{});return D.useEffect(()=>{b.current={backgroundColor:e,haloColor:r,glowColor:a,coreColor:s,intensity:d,softness:L,speed:N,flow:ee,grain:te,interactive:oe,smearStrength:re,smearRadius:ne,reducedMotion:ie},ae.current()},[e,r,a,s,d,L,N,ee,te,oe,re,ne,ie]),D.useEffect(()=>{const B=Ee.current,$=Re.current;if(!B||!$)return;const t=$.getContext("webgl2",{alpha:!1,antialias:!1,depth:!1,stencil:!1});if(!t)return;const xe=!!t.getExtension("EXT_color_buffer_float");let v,l,A;try{v=le(t,ut),l=le(t,ct),A=le(t,ft)}catch(o){console.error(o);return}const pe=t.createBuffer();t.bindBuffer(t.ARRAY_BUFFER,pe),t.bufferData(t.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),t.STATIC_DRAW),t.enableVertexAttribArray(0),t.vertexAttribPointer(0,2,t.FLOAT,!1,0,0);const V=me(t);let _=me(t),X=me(t);const u=(o,n)=>t.getUniformLocation(o,n),x={field:u(v,"uField"),res:u(v,"uRes"),toUv:u(v,"uToUv"),advect:u(v,"uAdvect"),decay:u(v,"uDecay"),pointer:u(v,"uPointer"),stir:u(v,"uStir"),radius:u(v,"uRadius"),aspect:u(v,"uAspect")},E={res:u(l,"uRes"),aspect:u(l,"uAspect"),scale:u(l,"uScale"),pts:u(l,"uPts"),e:u(l,"uE"),widths:u(l,"uWidths"),bg:u(l,"uBg"),coreE:u(l,"uCoreE"),glowE:u(l,"uGlowE"),haloE:u(l,"uHaloE"),field:u(l,"uField"),smear:u(l,"uSmear")},Y={glow:u(A,"uGlow"),res:u(A,"uRes"),grain:u(A,"uGrain"),seed:u(A,"uSeed")},h=new Float32Array(w*2),se=new Float32Array(w*2),ue=Qe.map(([o,n])=>[(o-.5)*Se,.5-n]),T=ue.map(o=>[o[0],o[1]]);let U=1,I=1,Q=1,H=1,W=1,M=1,F=1,g=1,y=!1,ce=0;const Te=()=>{const o=B.getBoundingClientRect(),n=Math.min(window.devicePixelRatio||1,Je);U=Math.max(1,Math.round(o.width*n)),I=Math.max(1,Math.round(o.height*n)),$.width=U,$.height=I,F=U/I,g=Math.max(F/Se,1),Q=Math.max(1,Math.round(U*De)),H=Math.max(1,Math.round(I*De)),M=Math.min(Ke,H),W=Math.max(1,Math.round(M*F)),J(t,V,Q,H,!1),xe&&(J(t,_,W,M,!0),J(t,X,W,M,!0)),y=!1},c={u:.5,v:.5,x:0,y:0,dx:0,dy:0,inside:!1,fresh:!0};let G=0,C=0;const Ne=o=>{const n=b.current,f=n.flow;for(let i=0;i<ue.length;i++){const[R,p]=ue[i];T[i][0]=R+f*(.05*Z(o*.42,i*.55)+.025*Z(o*.67,i*.9+1.3)),T[i][1]=p+f*(.022*Z(o*.35,i*.7+.6)+.012*Z(o*.6,i*1.1))}const m=T.length-1;for(let i=0;i<w;i++){const R=i/(w-1)*m,p=Math.min(Math.floor(R),m-1),K=R-p,j=T[Math.max(p-1,0)],P=T[p],S=T[p+1],q=T[Math.min(p+2,T.length-1)];h[i*2]=We(j[0],P[0],S[0],q[0],K),h[i*2+1]=We(j[1],P[1],S[1],q[1],K)}for(let i=0;i<w;i++){const R=i/(w-1),p=he(-.2,.5,R)*(1-he(.65,.98,R)),K=.9+.1*Math.sin(R*9-o*.9),j=p*K*n.intensity,P=Math.max(i-1,0),S=Math.min(i+1,w-1),q=h[S*2]-h[P*2],ye=h[S*2+1]-h[P*2+1],Pe=Math.hypot(q,ye)||1e-4,ke=h[P*2]+h[S*2]-2*h[i*2],ze=h[P*2+1]+h[S*2+1]-2*h[i*2+1],je=Math.abs((ke*-ye+ze*q)/Pe)/(Pe*.5)**2;se[i*2]=j,se[i*2+1]=j*rt*he(nt,it,je)}},Be=o=>{const n=b.current,f=xe&&n.interactive&&!n.reducedMotion,m=f&&c.inside&&(c.dx!==0||c.dy!==0);if(m?(y=!0,ce=0):y&&(ce+=o,(ce>Le*8||!f)&&(y=!1,J(t,_,W,M,!0))),!y)return;t.bindFramebuffer(t.FRAMEBUFFER,X.fbo),t.viewport(0,0,W,M),t.useProgram(v),t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,_.tex),t.uniform1i(x.field,0),t.uniform2f(x.res,W,M),t.uniform2f(x.toUv,g/F,g),t.uniform1f(x.advect,at*o),t.uniform1f(x.decay,Math.pow(.5,o/Le)),t.uniform2f(x.pointer,c.u,c.v);const i=m?n.smearStrength*.9:0;t.uniform2f(x.stir,c.dx*i,c.dy*i),t.uniform1f(x.radius,n.smearRadius*g),t.uniform1f(x.aspect,F),t.drawArrays(t.TRIANGLE_STRIP,0,4),[_,X]=[X,_]},k=o=>{const n=b.current,f=Ce(n.backgroundColor),m=Math.max(n.softness,.2);Ne(o),t.bindFramebuffer(t.FRAMEBUFFER,V.fbo),t.viewport(0,0,Q,H),t.useProgram(l),t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,_.tex),t.uniform1i(E.field,0),t.uniform1f(E.smear,y?1:0),t.uniform2f(E.res,Q,H),t.uniform1f(E.aspect,F),t.uniform1f(E.scale,g),t.uniform2fv(E.pts,h),t.uniform2fv(E.e,se),t.uniform4f(E.widths,Ze*m,et*m,tt*m,ot*m),t.uniform3fv(E.bg,f),t.uniform3fv(E.coreE,de(n.coreColor,f)),t.uniform3fv(E.glowE,de(n.glowColor,f)),t.uniform3fv(E.haloE,de(n.haloColor,f)),t.drawArrays(t.TRIANGLE_STRIP,0,4),t.bindFramebuffer(t.FRAMEBUFFER,null),t.viewport(0,0,U,I),t.useProgram(A),t.bindTexture(t.TEXTURE_2D,V.tex),t.uniform1i(Y.glow,0),t.uniform2f(Y.res,U,I),t.uniform1f(Y.grain,n.grain),t.uniform1f(Y.seed,n.reducedMotion?0:Math.floor(o*24)%97),t.drawArrays(t.TRIANGLE_STRIP,0,4)};let O=0,we=!0,be=!0;const Xe=o=>{O=0;const n=b.current,f=C?Math.min((o-C)/1e3,.05):1/60;C=o,G+=f*n.speed,Be(f),c.dx=0,c.dy=0,k(G),z()},z=()=>{O||!we||!be||b.current.reducedMotion||(O=requestAnimationFrame(Xe))},He=()=>{if(b.current.reducedMotion){y=!1,k(G);return}O||k(G),C=0,z()};ae.current=He;const Ae=o=>{const n=B.getBoundingClientRect(),f=(o.clientX-n.left)/n.width,m=1-(o.clientY-n.top)/n.height;if(c.inside=f>=0&&f<=1&&m>=0&&m<=1,!c.inside){c.fresh=!0;return}const i=(f-.5)*F/g,R=(m-.5)/g;c.fresh||(c.dx+=i-c.x,c.dy+=R-c.y),c.fresh=!1,c.u=f,c.v=m,c.x=i,c.y=R},_e=()=>{c.inside=!1,c.fresh=!0},Me=()=>{we=!document.hidden,C=0,z()},Fe=new IntersectionObserver(o=>{be=o.some(n=>n.isIntersecting),C=0,z()},{rootMargin:"128px"});Fe.observe(B);const ge=new ResizeObserver(()=>{Te(),k(G)});return ge.observe(B),window.addEventListener("pointermove",Ae,{passive:!0}),document.documentElement.addEventListener("pointerleave",_e),document.addEventListener("visibilitychange",Me),Te(),k(G),z(),()=>{ae.current=()=>{},O&&cancelAnimationFrame(O),Fe.disconnect(),ge.disconnect(),window.removeEventListener("pointermove",Ae),document.documentElement.removeEventListener("pointerleave",_e),document.removeEventListener("visibilitychange",Me),t.deleteProgram(v),t.deleteProgram(l),t.deleteProgram(A),t.deleteBuffer(pe);for(const o of[V,_,X])t.deleteTexture(o.tex),t.deleteFramebuffer(o.fbo)}},[]),fe.jsxs("div",{ref:Ee,className:`relative h-full w-full overflow-hidden ${Oe}`.trim(),style:{backgroundColor:e},children:[fe.jsx("canvas",{ref:Re,"aria-hidden":"true",className:"absolute inset-0 block h-full w-full"}),ve?fe.jsx("div",{className:"relative z-10 h-full w-full",children:ve}):null]})}export{ht as default};
