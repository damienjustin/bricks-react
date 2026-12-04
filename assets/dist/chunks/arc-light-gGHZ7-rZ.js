/* empty css                 */import{r as b,j as se}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Xe="(prefers-reduced-motion: reduce)";function rt(){return typeof window>"u"?!1:window.matchMedia?.(Xe)?.matches??!1}function ot(e){if(typeof window>"u"||!window.matchMedia)return()=>{};const o=window.matchMedia(Xe);return o.addEventListener("change",e),()=>o.removeEventListener("change",e)}function nt(){return!1}function it(){return b.useSyncExternalStore(ot,rt,nt)}const S=[{spine:[[-.08,.38],[0,.5],[.1,.64],[.2,.73],[.3,.79],[.4,.84],[.5,.875],[.6,.9],[.7,.895],[.8,.85],[.9,.75],[1,.66],[1.1,.57]],widths:[.0285,.0935,.1073],core:[1.346,.99,13.6],glow:[1.144,.82,.013],halo:[0,0,3.634],fade:[-.19,.8,.72,.92],sway:.8},{spine:[[.32,.36],[.45,.47],[.58,.57],[.7,.64],[.82,.66],[.95,.62],[1.08,.55]],widths:[.0576,.1044,1.1821],core:[.4,.22,1.87],glow:[.45,.46,2.92],halo:[0,.12,.99],fade:[0,.47,.75,.94],sway:1},{spine:[[.85,-.15],[.98,.15],[1.03,.4],[1,.56],[.9,.7]],widths:[.0153,.2563,.3132],core:[0,0,2.303],glow:[0,1.08,11.88],halo:[4.299,2.07,10.28],fade:[.4,.48,.3,1.6],sway:.6}],De=1.405,P=28,B=S.length,Ce=.5,at=160,st=1.5,Ie=.4,ut=2,Ge=.4,ct=`#version 300 es
in vec2 aPos;
void main() { gl_Position = vec4(aPos, 0.0, 1.0); }`,ft=`#version 300 es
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
  float s = exp(-dot(d, d) / (uRadius * uRadius));
  // each side of the stroke curls the opposite way
  float across = dot(d, normalize(vec2(-uStir.y, uStir.x) + 1e-6)) / max(uRadius, 1e-3);
  vec2 swirl = vec2(-uStir.y, uStir.x) * across * 0.2;
  vec2 next = carried + (uStir + swirl) * s;
  float m = length(next);
  if (m > ${Ge.toFixed(2)}) next *= ${Ge.toFixed(2)} / m;
  outColor = vec4(next, 0.0, 1.0);
}`,dt=`#version 300 es
precision highp float;
#define N ${P}
#define R ${B}
uniform vec2 uRes;
uniform float uAspect;
uniform float uScale;
uniform vec2 uPts[R * N];
uniform float uE[R * N];
uniform vec3 uWidths[R];
uniform vec3 uCoreE[R];
uniform vec3 uGlowE[R];
uniform vec3 uHaloE[R];
uniform vec3 uBg;
uniform sampler2D uField;
uniform float uSmear;
out vec4 outColor;

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec2 drag = uSmear > 0.0 ? texture(uField, uv).xy : vec2(0.0);
  // show the light from where the stir dragged it from
  vec2 p = vec2((uv.x - 0.5) * uAspect, uv.y - 0.5) / uScale - drag;

  vec3 light = vec3(0.0);
  for (int r = 0; r < R; r++) {
    float CW = uWidths[r].x;
    float GW = uWidths[r].y;
    float HW = uWidths[r].z;
    float minD = 1e3;
    float minE = 0.0;
    float glow = 0.0;
    float halo = 0.0;
    for (int j = 0; j < N - 1; j++) {
      int i = r * N + j;
      vec2 a = uPts[i];
      vec2 ab = uPts[i + 1] - a;
      float h = clamp(dot(p - a, ab) / max(dot(ab, ab), 1e-6), 0.0, 1.0);
      float d = length(p - a - ab * h);
      if (d < minD) {
        minD = d;
        minE = mix(uE[i], uE[i + 1], h);
      }
      // a blurred line is a sum of soft dots along it
      float len = length(ab);
      vec2 q = p - (a + ab * 0.5);
      float d2 = dot(q, q);
      float e = 0.5 * (uE[i] + uE[i + 1]) * len;
      glow += e * exp(-d2 / (GW * GW));
      halo += e * exp(-d2 / (HW * HW));
    }
    // normalise the sums so a straight stretch peaks at 1
    glow /= GW * 1.7725;
    halo /= HW * 1.7725;
    float core = minE * exp(-(minD * minD) / (CW * CW));
    light += core * uCoreE[r] + glow * uGlowE[r] + halo * uHaloE[r];
  }

  // stirred light glows a touch brighter, like it's been woken up
  light *= 1.0 + uSmear * min(length(drag) * 2.5, 0.5);
  vec3 col = 1.0 - (1.0 - uBg) * exp(-light);
  outColor = vec4(col, 1.0);
}`,lt=`#version 300 es
precision highp float;
uniform sampler2D uGlow;
uniform vec2 uRes;
uniform float uGrain;
uniform float uSeed;
uniform float uHue;
uniform float uSaturation;
out vec4 outColor;

float hash(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}

// hue turn and saturation in YIQ, which keeps brightness where it was
vec3 grade(vec3 c) {
  vec3 yiq = mat3(0.299, 0.596, 0.211, 0.587, -0.274, -0.523, 0.114, -0.322, 0.312) * c;
  float cs = cos(uHue);
  float sn = sin(uHue);
  yiq.yz = mat2(cs, sn, -sn, cs) * yiq.yz * uSaturation;
  return mat3(1.0, 1.0, 1.0, 0.956, -0.272, -1.106, 0.621, -0.647, 1.703) * yiq;
}

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec3 col = grade(texture(uGlow, uv).rgb);
  float n = hash(gl_FragCoord.xy + uSeed * 91.7) + hash(gl_FragCoord.xy * 1.37 - uSeed * 47.3) - 1.0;
  // film grain sits mostly in the mids, like the print it was traced from
  float lum = dot(col, vec3(0.299, 0.587, 0.114));
  col += n * uGrain * (0.35 + lum * (1.0 - lum) * 2.6);
  outColor = vec4(col, 1.0);
}`;function He(e){let o=e.replace("#","").trim();o.length===3&&(o=o.split("").map(a=>a+a).join(""));const i=parseInt(o.slice(0,6),16);return Number.isNaN(i)?[0,0,0]:[(i>>16&255)/255,(i>>8&255)/255,(i&255)/255]}const mt=2.311,ht=.2;function vt(e){const[o,i,a]=He(e),f=.596*o-.274*i-.322*a,p=.211*o-.523*i+.312*a;return{turn:Math.atan2(p,f)-mt,chroma:Math.min(Math.hypot(f,p)/ht,1)}}function Ne(e,o,i){const a=e.createShader(o);if(e.shaderSource(a,i),e.compileShader(a),!e.getShaderParameter(a,e.COMPILE_STATUS)){const f=e.getShaderInfoLog(a);throw e.deleteShader(a),new Error(`ArcLight shader: ${f}`)}return a}function ue(e,o){const i=e.createProgram(),a=Ne(e,e.VERTEX_SHADER,ct),f=Ne(e,e.FRAGMENT_SHADER,o);if(e.attachShader(i,a),e.attachShader(i,f),e.bindAttribLocation(i,0,"aPos"),e.linkProgram(i),e.deleteShader(a),e.deleteShader(f),!e.getProgramParameter(i,e.LINK_STATUS))throw new Error(`ArcLight program: ${e.getProgramInfoLog(i)}`);return i}function ce(e){const o=e.createTexture();return e.bindTexture(e.TEXTURE_2D,o),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),{tex:o,fbo:e.createFramebuffer()}}function V(e,o,i,a,f){e.bindTexture(e.TEXTURE_2D,o.tex),f?e.texImage2D(e.TEXTURE_2D,0,e.RGBA16F,i,a,0,e.RGBA,e.HALF_FLOAT,null):e.texImage2D(e.TEXTURE_2D,0,e.RGBA8,i,a,0,e.RGBA,e.UNSIGNED_BYTE,null),e.bindFramebuffer(e.FRAMEBUFFER,o.fbo),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,o.tex,0),e.clearColor(0,0,0,1),e.clear(e.COLOR_BUFFER_BIT),e.bindFramebuffer(e.FRAMEBUFFER,null)}function Be(e,o,i,a,f){const p=f*f,W=p*f;return .5*(2*o+(-e+i)*f+(2*e-5*o+4*i-a)*p+(-e+3*o-3*i+a)*W)}const Q=(e,o)=>Math.sin(e+o)-Math.sin(o),We=(e,o,i)=>{const a=Math.min(Math.max((i-e)/(o-e),0),1);return a*a*(3-2*a)};function pt({backgroundColor:e="#07060f",color:o="#ff5f00",saturation:i=1,intensity:a=1,softness:f=1,speed:p=1,flow:W=1,grain:K=.06,interactive:J=!0,smearStrength:Z=1,smearRadius:ee=.1,children:fe,className:Oe=""}){const de=b.useRef(null),le=b.useRef(null),te=it(),A=b.useRef({backgroundColor:e,color:o,saturation:i,intensity:a,softness:f,speed:p,flow:W,grain:K,interactive:J,smearStrength:Z,smearRadius:ee,reducedMotion:te}),re=b.useRef(()=>{});return b.useEffect(()=>{A.current={backgroundColor:e,color:o,saturation:i,intensity:a,softness:f,speed:p,flow:W,grain:K,interactive:J,smearStrength:Z,smearRadius:ee,reducedMotion:te},re.current()},[e,o,i,a,f,p,W,K,J,Z,ee,te]),b.useEffect(()=>{const X=de.current,z=le.current;if(!X||!z)return;const t=z.getContext("webgl2",{alpha:!1,antialias:!1,depth:!1,stencil:!1});if(!t)return;const me=!!t.getExtension("EXT_color_buffer_float");let h,l,x;try{h=ue(t,ft),l=ue(t,dt),x=ue(t,lt)}catch(r){console.error(r);return}const he=t.createBuffer();t.bindBuffer(t.ARRAY_BUFFER,he),t.bufferData(t.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),t.STATIC_DRAW),t.enableVertexAttribArray(0),t.vertexAttribPointer(0,2,t.FLOAT,!1,0,0);const $=ce(t);let F=ce(t),H=ce(t);const s=(r,n)=>t.getUniformLocation(r,n),T={field:s(h,"uField"),res:s(h,"uRes"),toUv:s(h,"uToUv"),advect:s(h,"uAdvect"),decay:s(h,"uDecay"),pointer:s(h,"uPointer"),stir:s(h,"uStir"),radius:s(h,"uRadius"),aspect:s(h,"uAspect")},v={res:s(l,"uRes"),aspect:s(l,"uAspect"),scale:s(l,"uScale"),pts:s(l,"uPts"),e:s(l,"uE"),widths:s(l,"uWidths"),coreE:s(l,"uCoreE"),glowE:s(l,"uGlowE"),haloE:s(l,"uHaloE"),bg:s(l,"uBg"),field:s(l,"uField"),smear:s(l,"uSmear")},U={glow:s(x,"uGlow"),res:s(x,"uRes"),grain:s(x,"uGrain"),seed:s(x,"uSeed"),hue:s(x,"uHue"),saturation:s(x,"uSaturation")},je=new Float32Array(S.flatMap(r=>r.core)),ke=new Float32Array(S.flatMap(r=>r.glow)),qe=new Float32Array(S.flatMap(r=>r.halo)),ve=new Float32Array(B*3),oe=new Float32Array(B*P*2),Ee=new Float32Array(B*P),Re=S.map(r=>r.spine.map(([n,u])=>[(n-.5)*De,.5-u])),ze=Re.map(r=>r.map(n=>[n[0],n[1]]));let L=1,D=1,Y=1,O=1,C=1,g=1,M=1,_=1,y=!1,ne=0;const we=()=>{const r=X.getBoundingClientRect(),n=Math.min(window.devicePixelRatio||1,st);L=Math.max(1,Math.round(r.width*n)),D=Math.max(1,Math.round(r.height*n)),z.width=L,z.height=D,M=L/D,_=Math.max(M/De,1),Y=Math.max(1,Math.round(L*Ce)),O=Math.max(1,Math.round(D*Ce)),g=Math.min(at,O),C=Math.max(1,Math.round(g*M)),V(t,$,Y,O,!1),me&&(V(t,F,C,g,!0),V(t,H,C,g,!0)),y=!1},c={u:.5,v:.5,x:0,y:0,dx:0,dy:0,inside:!1,fresh:!0};let I=0,G=0;const $e=r=>{const n=A.current;for(let u=0;u<B;u++){const E=S[u],w=n.flow*E.sway,R=Re[u],m=ze[u];for(let d=0;d<R.length;d++)m[d][0]=R[d][0]+w*(.04*Q(r*.38,d*.5+u*2.1)+.02*Q(r*.61,d*.85+u*1.3)),m[d][1]=R[d][1]+w*(.035*Q(r*.33,d*.6+u*1.7+.6)+.015*Q(r*.57,d*1.05+u));const _e=m.length-1,ie=u*P;for(let d=0;d<P;d++){const ye=d/(P-1)*_e,q=Math.min(Math.floor(ye),_e-1),be=ye-q,Se=m[Math.max(q-1,0)],Pe=m[q],Ue=m[q+1],Le=m[Math.min(q+2,m.length-1)];oe[(ie+d)*2]=Be(Se[0],Pe[0],Ue[0],Le[0],be),oe[(ie+d)*2+1]=Be(Se[1],Pe[1],Ue[1],Le[1],be);const ae=d/(P-1),[Ke,Je,Ze,et]=E.fade,tt=.9+.1*Math.sin(ae*7-r*.8+u*2);Ee[ie+d]=We(Ke,Je,ae)*(1-We(Ze,et,ae))*tt*n.intensity}}},Ye=r=>{const n=A.current,u=me&&n.interactive&&!n.reducedMotion,E=u&&c.inside&&(c.dx!==0||c.dy!==0);if(E?(y=!0,ne=0):y&&(ne+=r,(ne>Ie*8||!u)&&(y=!1,V(t,F,C,g,!0))),!y)return;t.bindFramebuffer(t.FRAMEBUFFER,H.fbo),t.viewport(0,0,C,g),t.useProgram(h),t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,F.tex),t.uniform1i(T.field,0),t.uniform2f(T.res,C,g),t.uniform2f(T.toUv,_/M,_),t.uniform1f(T.advect,ut*r),t.uniform1f(T.decay,Math.pow(.5,r/Ie)),t.uniform2f(T.pointer,c.u,c.v);const w=E?n.smearStrength*.9:0;t.uniform2f(T.stir,c.dx*w,c.dy*w),t.uniform1f(T.radius,n.smearRadius*_),t.uniform1f(T.aspect,M),t.drawArrays(t.TRIANGLE_STRIP,0,4),[F,H]=[H,F]},j=r=>{const n=A.current,u=Math.max(n.softness,.2);$e(r);for(let R=0;R<B;R++)for(let m=0;m<3;m++)ve[R*3+m]=S[R].widths[m]*u;t.bindFramebuffer(t.FRAMEBUFFER,$.fbo),t.viewport(0,0,Y,O),t.useProgram(l),t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,F.tex),t.uniform1i(v.field,0),t.uniform1f(v.smear,y?1:0),t.uniform2f(v.res,Y,O),t.uniform1f(v.aspect,M),t.uniform1f(v.scale,_),t.uniform2fv(v.pts,oe),t.uniform1fv(v.e,Ee),t.uniform3fv(v.widths,ve),t.uniform3fv(v.coreE,je),t.uniform3fv(v.glowE,ke),t.uniform3fv(v.haloE,qe),t.uniform3fv(v.bg,He(n.backgroundColor)),t.drawArrays(t.TRIANGLE_STRIP,0,4),t.bindFramebuffer(t.FRAMEBUFFER,null),t.viewport(0,0,L,D),t.useProgram(x),t.bindTexture(t.TEXTURE_2D,$.tex),t.uniform1i(U.glow,0),t.uniform2f(U.res,L,D),t.uniform1f(U.grain,n.grain);const{turn:E,chroma:w}=vt(n.color);t.uniform1f(U.hue,E),t.uniform1f(U.saturation,n.saturation*w),t.uniform1f(U.seed,n.reducedMotion?0:Math.floor(r*24)%97),t.drawArrays(t.TRIANGLE_STRIP,0,4)};let N=0,pe=!0,xe=!0;const Ve=r=>{N=0;const n=A.current,u=G?Math.min((r-G)/1e3,.05):1/60;G=r,I+=u*n.speed,Ye(u),c.dx=0,c.dy=0,j(I),k()},k=()=>{N||!pe||!xe||A.current.reducedMotion||(N=requestAnimationFrame(Ve))},Qe=()=>{if(A.current.reducedMotion){y=!1,j(I);return}N||j(I),G=0,k()};re.current=Qe;const Te=r=>{const n=X.getBoundingClientRect(),u=(r.clientX-n.left)/n.width,E=1-(r.clientY-n.top)/n.height;if(c.inside=u>=0&&u<=1&&E>=0&&E<=1,!c.inside){c.fresh=!0;return}const w=(u-.5)*M/_,R=(E-.5)/_;c.fresh||(c.dx+=w-c.x,c.dy+=R-c.y),c.fresh=!1,c.u=u,c.v=E,c.x=w,c.y=R},Ae=()=>{c.inside=!1,c.fresh=!0},Fe=()=>{pe=!document.hidden,G=0,k()},ge=new IntersectionObserver(r=>{xe=r.some(n=>n.isIntersecting),G=0,k()},{rootMargin:"128px"});ge.observe(X);const Me=new ResizeObserver(()=>{we(),j(I)});return Me.observe(X),window.addEventListener("pointermove",Te,{passive:!0}),document.documentElement.addEventListener("pointerleave",Ae),document.addEventListener("visibilitychange",Fe),we(),j(I),k(),()=>{re.current=()=>{},N&&cancelAnimationFrame(N),ge.disconnect(),Me.disconnect(),window.removeEventListener("pointermove",Te),document.documentElement.removeEventListener("pointerleave",Ae),document.removeEventListener("visibilitychange",Fe),t.deleteProgram(h),t.deleteProgram(l),t.deleteProgram(x),t.deleteBuffer(he);for(const r of[$,F,H])t.deleteTexture(r.tex),t.deleteFramebuffer(r.fbo)}},[]),se.jsxs("div",{ref:de,className:`relative h-full w-full overflow-hidden ${Oe}`.trim(),style:{backgroundColor:e},children:[se.jsx("canvas",{ref:le,"aria-hidden":"true",className:"absolute inset-0 block h-full w-full"}),fe?se.jsx("div",{className:"relative z-10 h-full w-full",children:fe}):null]})}export{pt as default};
