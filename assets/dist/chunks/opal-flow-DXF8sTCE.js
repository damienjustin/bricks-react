/* empty css                 */import{r as A,j as ne}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Fe="(prefers-reduced-motion: reduce)";function De(){return typeof window>"u"?!1:window.matchMedia?.(Fe)?.matches??!1}function Le(t){if(typeof window>"u"||!window.matchMedia)return()=>{};const i=window.matchMedia(Fe);return i.addEventListener("change",t),()=>i.removeEventListener("change",t)}function Ie(){return!1}function Be(){return A.useSyncExternalStore(Le,De,Ie)}const be=.5,Ce=160,Xe=1.5,Ne=1.6,Te=.4,ke=2,we=.4,Ge=`#version 300 es
in vec2 aPos;
void main() { gl_Position = vec4(aPos, 0.0, 1.0); }`,Oe=`#version 300 es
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
  if (m > ${we.toFixed(2)}) next *= ${we.toFixed(2)} / m;
  outColor = vec4(next, 0.0, 1.0);
}`,He=`#version 300 es
precision highp float;
uniform vec2 uRes;
uniform float uAspect;
uniform float uScale;
uniform float uTime;
uniform float uFlow;
uniform float uDetail;
uniform vec3 uBase;
uniform vec3 uBase2;
uniform vec3 uLilac;
uniform vec3 uCyan;
uniform vec3 uPink;
uniform vec3 uPeach;
uniform vec3 uMagenta;
uniform sampler2D uField;
uniform float uSmear;
out vec4 outColor;

vec2 hash2(vec2 p) {
  p = vec2(dot(p, vec2(127.1, 311.7)), dot(p, vec2(269.5, 183.3)));
  return -1.0 + 2.0 * fract(sin(p) * 43758.5453123);
}

// gradient noise, -1..1
float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * f * (f * (f * 6.0 - 15.0) + 10.0);
  return mix(
    mix(dot(hash2(i), f), dot(hash2(i + vec2(1.0, 0.0)), f - vec2(1.0, 0.0)), u.x),
    mix(dot(hash2(i + vec2(0.0, 1.0)), f - vec2(0.0, 1.0)), dot(hash2(i + vec2(1.0, 1.0)), f - vec2(1.0, 1.0)), u.x),
    u.y);
}

float fbm(vec2 p, int octaves) {
  float v = 0.0;
  float a = 0.5;
  for (int i = 0; i < 6; i++) {
    if (i >= octaves) break;
    v += a * noise(p);
    p = mat2(1.62, 1.18, -1.18, 1.62) * p;
    a *= 0.5;
  }
  return v;
}

float band(float x, float centre, float width) {
  float d = (x - centre) / width;
  return exp(-d * d);
}

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec2 drag = uSmear > 0.0 ? texture(uField, uv).xy : vec2(0.0);
  // show the paint from where the stir dragged it from
  vec2 p = vec2((uv.x - 0.5) * uAspect, uv.y - 0.5) / uScale - drag;
  float t = uTime;

  // two rounds of warping fold straight bands into the S-curves and curls of poured paint
  // few octaves on purpose: the reference is big smooth pours, not marbled grit
  vec2 q = vec2(
    fbm(p * 0.9 + vec2(0.0, t * 0.05), 3),
    fbm(p * 0.9 + vec2(5.2, 1.3) - vec2(t * 0.04, 0.0), 3));
  vec2 r = vec2(
    fbm(p * 1.0 + q * 1.7 * uFlow + vec2(1.7, 9.2) + t * 0.035, 3),
    fbm(p * 1.0 + q * 1.7 * uFlow + vec2(8.3, 2.8) - t * 0.03, 3));
  vec2 w = p + r * 0.95 * uFlow;

  // the flowing coordinate runs corner to corner, top-left to bottom-right, like the reference,
  // with a slow S-bend along its length
  vec2 across = normalize(vec2(0.5, 1.0));
  float along = dot(w, vec2(across.y, -across.x));
  float s = dot(w, across) * 1.2 + 0.16 * sin(along * 3.4 + 0.6 + t * 0.07);

  // fine streaks combed along the flow, strongest in the cyan wisps
  float comb = fbm(vec2(s * 14.0, along * 1.6) + r * 2.0, 3) * uDetail;

  // a slow swell along each band so no ribbon is the same brightness end to end
  float swell = 0.7 + 0.6 * fbm(w * 0.7 + vec2(3.1, -t * 0.02), 2);

  vec3 col = mix(uBase, uBase2, smoothstep(-0.4, 0.5, fbm(w * 0.8 + 11.0, 3) * 2.0));

  // bands are flattened at the top (pow < 1) so each ribbon reads as a solid stream of colour
  // with a soft edge, not a haze
  float lilac = band(s, 0.14, 0.3) * 0.3;
  float cyanA = pow(band(s + comb * 0.05, 0.36, 0.1), 0.6);
  float cyanB = pow(band(s + comb * 0.06, -0.46, 0.1), 0.6);
  float cyan = max(cyanA, cyanB * 0.95) * clamp(swell * 1.2 + comb * 0.6, 0.0, 1.0);
  float pink = pow(band(s, -0.05, 0.15), 0.55) * clamp(swell * 1.35, 0.0, 1.0);
  // the hot centre of the ribbon runs peach, its outer edge deepens to magenta
  float peach = pow(band(s, -0.03, 0.06), 0.8) * smoothstep(0.45, 0.85, swell);
  float magenta = band(s, -0.2, 0.08) * 0.4 * swell;
  // the ribbon thins out where it reaches the edges of the frame
  float edge = smoothstep(1.0, 0.3, abs(along) / max(uAspect, 1.0) * 1.3);

  col = mix(col, uLilac, lilac);
  col = mix(col, uCyan, clamp(cyan, 0.0, 1.0));
  col = mix(col, uMagenta, clamp(magenta, 0.0, 1.0) * mix(0.55, 1.0, edge));
  col = mix(col, uPink, clamp(pink, 0.0, 1.0) * mix(0.75, 1.0, edge));
  col = mix(col, uPeach, clamp(peach, 0.0, 1.0) * 0.85);

  outColor = vec4(col, 1.0);
}`,ze=`#version 300 es
precision highp float;
uniform sampler2D uPaint;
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
  vec3 col = grade(texture(uPaint, uv).rgb);
  float n = hash(gl_FragCoord.xy + uSeed * 91.7) + hash(gl_FragCoord.xy * 1.37 - uSeed * 47.3) - 1.0;
  col += n * uGrain;
  outColor = vec4(col, 1.0);
}`;function z(t){let i=t.replace("#","").trim();i.length===3&&(i=i.split("").map(u=>u+u).join(""));const c=parseInt(i.slice(0,6),16);return Number.isNaN(c)?[0,0,0]:[(c>>16&255)/255,(c>>8&255)/255,(c&255)/255]}function Ae(t,i,c){const u=t.createShader(i);if(t.shaderSource(u,c),t.compileShader(u),!t.getShaderParameter(u,t.COMPILE_STATUS)){const m=t.getShaderInfoLog(u);throw t.deleteShader(u),new Error(`OpalFlow shader: ${m}`)}return u}function ae(t,i){const c=t.createProgram(),u=Ae(t,t.VERTEX_SHADER,Ge),m=Ae(t,t.FRAGMENT_SHADER,i);if(t.attachShader(c,u),t.attachShader(c,m),t.bindAttribLocation(c,0,"aPos"),t.linkProgram(c),t.deleteShader(u),t.deleteShader(m),!t.getProgramParameter(c,t.LINK_STATUS))throw new Error(`OpalFlow program: ${t.getProgramInfoLog(c)}`);return c}function ie(t){const i=t.createTexture();return t.bindTexture(t.TEXTURE_2D,i),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MAG_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_S,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_T,t.CLAMP_TO_EDGE),{tex:i,fbo:t.createFramebuffer()}}function q(t,i,c,u,m){t.bindTexture(t.TEXTURE_2D,i.tex),m?t.texImage2D(t.TEXTURE_2D,0,t.RGBA16F,c,u,0,t.RGBA,t.HALF_FLOAT,null):t.texImage2D(t.TEXTURE_2D,0,t.RGBA8,c,u,0,t.RGBA,t.UNSIGNED_BYTE,null),t.bindFramebuffer(t.FRAMEBUFFER,i.fbo),t.framebufferTexture2D(t.FRAMEBUFFER,t.COLOR_ATTACHMENT0,t.TEXTURE_2D,i.tex,0),t.clearColor(0,0,0,1),t.clear(t.COLOR_BUFFER_BIT),t.bindFramebuffer(t.FRAMEBUFFER,null)}function Ye({baseColor:t="#6a6cf6",wispColor:i="#8de0f1",ribbonColor:c="#fb9ce8",highlightColor:u="#fccbbf",hue:m=0,saturation:j=1,speed:W=1,flow:Y=1,detail:V=1,grain:$=.025,interactive:Q=!0,smearStrength:K=1,smearRadius:J=.1,children:ce,className:ye=""}){const ue=A.useRef(null),se=A.useRef(null),Z=Be(),F=A.useRef({baseColor:t,wispColor:i,ribbonColor:c,highlightColor:u,hue:m,saturation:j,speed:W,flow:Y,detail:V,grain:$,interactive:Q,smearStrength:K,smearRadius:J,reducedMotion:Z}),ee=A.useRef(()=>{});return A.useEffect(()=>{F.current={baseColor:t,wispColor:i,ribbonColor:c,highlightColor:u,hue:m,saturation:j,speed:W,flow:Y,detail:V,grain:$,interactive:Q,smearStrength:K,smearRadius:J,reducedMotion:Z},ee.current()},[t,i,c,u,m,j,W,Y,V,$,Q,K,J,Z]),A.useEffect(()=>{const L=ue.current,N=se.current;if(!L||!N)return;const e=N.getContext("webgl2",{alpha:!1,antialias:!1,depth:!1,stencil:!1});if(!e)return;const fe=!!e.getExtension("EXT_color_buffer_float");let l,s,v;try{l=ae(e,Oe),s=ae(e,He),v=ae(e,ze)}catch(a){console.error(a);return}const de=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,de),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const k=ie(e);let x=ie(e),I=ie(e);const o=(a,r)=>e.getUniformLocation(a,r),h={field:o(l,"uField"),res:o(l,"uRes"),toUv:o(l,"uToUv"),advect:o(l,"uAdvect"),decay:o(l,"uDecay"),pointer:o(l,"uPointer"),stir:o(l,"uStir"),radius:o(l,"uRadius"),aspect:o(l,"uAspect")},f={res:o(s,"uRes"),aspect:o(s,"uAspect"),scale:o(s,"uScale"),time:o(s,"uTime"),flow:o(s,"uFlow"),detail:o(s,"uDetail"),base:o(s,"uBase"),base2:o(s,"uBase2"),lilac:o(s,"uLilac"),cyan:o(s,"uCyan"),pink:o(s,"uPink"),peach:o(s,"uPeach"),magenta:o(s,"uMagenta"),field:o(s,"uField"),smear:o(s,"uSmear")},y={paint:o(v,"uPaint"),res:o(v,"uRes"),grain:o(v,"uGrain"),seed:o(v,"uSeed"),hue:o(v,"uHue"),saturation:o(v,"uSaturation")};let _=1,S=1,G=1,B=1,g=1,R=1,b=1,T=1,w=!1,te=0;const le=()=>{const a=L.getBoundingClientRect(),r=Math.min(window.devicePixelRatio||1,Xe);_=Math.max(1,Math.round(a.width*r)),S=Math.max(1,Math.round(a.height*r)),N.width=_,N.height=S,b=_/S,T=Math.max(b/Ne,1),G=Math.max(1,Math.round(_*be)),B=Math.max(1,Math.round(S*be)),R=Math.min(Ce,B),g=Math.max(1,Math.round(R*b)),q(e,k,G,B,!1),fe&&(q(e,x,g,R,!0),q(e,I,g,R,!0)),w=!1},n={u:.5,v:.5,x:0,y:0,dx:0,dy:0,inside:!1,fresh:!0};let M=0,P=0;const _e=a=>{const r=F.current,d=fe&&r.interactive&&!r.reducedMotion,p=d&&n.inside&&(n.dx!==0||n.dy!==0);if(p?(w=!0,te=0):w&&(te+=a,(te>Te*8||!d)&&(w=!1,q(e,x,g,R,!0))),!w)return;e.bindFramebuffer(e.FRAMEBUFFER,I.fbo),e.viewport(0,0,g,R),e.useProgram(l),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,x.tex),e.uniform1i(h.field,0),e.uniform2f(h.res,g,R),e.uniform2f(h.toUv,T/b,T),e.uniform1f(h.advect,ke*a),e.uniform1f(h.decay,Math.pow(.5,a/Te)),e.uniform2f(h.pointer,n.u,n.v);const E=p?r.smearStrength*.9:0;e.uniform2f(h.stir,n.dx*E,n.dy*E),e.uniform1f(h.radius,r.smearRadius*T),e.uniform1f(h.aspect,b),e.drawArrays(e.TRIANGLE_STRIP,0,4),[x,I]=[I,x]},C=a=>{const r=F.current,d=z(r.baseColor),p=z(r.wispColor),E=z(r.ribbonColor),O=z(r.highlightColor),H=(D,oe,re)=>[D[0]+(oe[0]-D[0])*re,D[1]+(oe[1]-D[1])*re,D[2]+(oe[2]-D[2])*re],Me=H(d,[1,1,1],.12),Pe=H(H(d,E,.45),[1,1,1],.3),Ue=H(E,d,.28);e.bindFramebuffer(e.FRAMEBUFFER,k.fbo),e.viewport(0,0,G,B),e.useProgram(s),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,x.tex),e.uniform1i(f.field,0),e.uniform1f(f.smear,w?1:0),e.uniform2f(f.res,G,B),e.uniform1f(f.aspect,b),e.uniform1f(f.scale,T),e.uniform1f(f.time,a),e.uniform1f(f.flow,r.flow),e.uniform1f(f.detail,r.detail),e.uniform3fv(f.base,d),e.uniform3fv(f.base2,Me),e.uniform3fv(f.lilac,Pe),e.uniform3fv(f.cyan,p),e.uniform3fv(f.pink,E),e.uniform3fv(f.peach,O),e.uniform3fv(f.magenta,Ue),e.drawArrays(e.TRIANGLE_STRIP,0,4),e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,_,S),e.useProgram(v),e.bindTexture(e.TEXTURE_2D,k.tex),e.uniform1i(y.paint,0),e.uniform2f(y.res,_,S),e.uniform1f(y.grain,r.grain),e.uniform1f(y.hue,r.hue*Math.PI/180),e.uniform1f(y.saturation,r.saturation),e.uniform1f(y.seed,r.reducedMotion?0:Math.floor(a*24)%97),e.drawArrays(e.TRIANGLE_STRIP,0,4)};let U=0,me=!0,ve=!0;const Se=a=>{U=0;const r=F.current,d=P?Math.min((a-P)/1e3,.05):1/60;P=a,M+=d*r.speed,_e(d),n.dx=0,n.dy=0,C(M),X()},X=()=>{U||!me||!ve||F.current.reducedMotion||(U=requestAnimationFrame(Se))},ge=()=>{if(F.current.reducedMotion){w=!1,C(M);return}U||C(M),P=0,X()};ee.current=ge;const he=a=>{const r=L.getBoundingClientRect(),d=(a.clientX-r.left)/r.width,p=1-(a.clientY-r.top)/r.height;if(n.inside=d>=0&&d<=1&&p>=0&&p<=1,!n.inside){n.fresh=!0;return}const E=(d-.5)*b/T,O=(p-.5)/T;n.fresh||(n.dx+=E-n.x,n.dy+=O-n.y),n.fresh=!1,n.u=d,n.v=p,n.x=E,n.y=O},pe=()=>{n.inside=!1,n.fresh=!0},Ee=()=>{me=!document.hidden,P=0,X()},xe=new IntersectionObserver(a=>{ve=a.some(r=>r.isIntersecting),P=0,X()},{rootMargin:"128px"});xe.observe(L);const Re=new ResizeObserver(()=>{le(),C(M)});return Re.observe(L),window.addEventListener("pointermove",he,{passive:!0}),document.documentElement.addEventListener("pointerleave",pe),document.addEventListener("visibilitychange",Ee),le(),C(M),X(),()=>{ee.current=()=>{},U&&cancelAnimationFrame(U),xe.disconnect(),Re.disconnect(),window.removeEventListener("pointermove",he),document.documentElement.removeEventListener("pointerleave",pe),document.removeEventListener("visibilitychange",Ee),e.deleteProgram(l),e.deleteProgram(s),e.deleteProgram(v),e.deleteBuffer(de);for(const a of[k,x,I])e.deleteTexture(a.tex),e.deleteFramebuffer(a.fbo)}},[]),ne.jsxs("div",{ref:ue,className:`relative h-full w-full overflow-hidden ${ye}`.trim(),style:{backgroundColor:t},children:[ne.jsx("canvas",{ref:se,"aria-hidden":"true",className:"absolute inset-0 block h-full w-full"}),ce?ne.jsx("div",{className:"relative z-10 h-full w-full",children:ce}):null]})}export{Ye as default};
