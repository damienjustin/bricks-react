/* empty css                 */import{r as b,j as ee}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Fe="(prefers-reduced-motion: reduce)";function Ne(){return typeof window>"u"?!1:window.matchMedia?.(Fe)?.matches??!1}function $e(t){if(typeof window>"u"||!window.matchMedia)return()=>{};const i=window.matchMedia(Fe);return i.addEventListener("change",t),()=>i.removeEventListener("change",t)}function Oe(){return!1}function He(){return b.useSyncExternalStore($e,Ne,Oe)}const X={width:[.0637,.4791],reach:.4585,light:[1.088,1.619,0]},k={width:[.0971,.4331],edge:3.44,falloff:.6685,light:[.635,.181,1.799]},te={width:[.1432,.1803],light:[.235,.148,.491]},ze=1.389,je=1.69,we=.5,We=160,Ye=1.5,ye=.4,qe=2,ge=.4,x=t=>t.toFixed(4),re=t=>`vec3(${t.map(x).join(", ")})`,Ve=`#version 300 es
in vec2 aPos;
void main() { gl_Position = vec4(aPos, 0.0, 1.0); }`,Qe=`#version 300 es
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
  if (m > ${ge.toFixed(2)}) next *= ${ge.toFixed(2)} / m;
  outColor = vec4(next, 0.0, 1.0);
}`,Ke=`#version 300 es
precision highp float;
uniform vec2 uRes;
uniform float uAspect;
uniform float uScale;
uniform float uTime;
uniform float uFlow;
uniform float uSoft;
uniform float uIntensity;
uniform vec3 uBg;
uniform sampler2D uField;
uniform float uSmear;
out vec4 outColor;

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec2 drag = uSmear > 0.0 ? texture(uField, uv).xy : vec2(0.0);
  // show the light from where the stir dragged it from
  vec2 p = vec2((uv.x - 0.5) * uAspect, uv.y - 0.5) / uScale - drag;
  float x = p.x;
  float x2 = x * x;

  // the band drifts up and down in slow waves running along it, and breathes in and out.
  // Every term starts at zero, so the first frame is the traced artwork.
  float t = uTime;
  float lift = uFlow * (0.03 * (sin(x * 1.7 + t * 0.45) - sin(x * 1.7)) + 0.015 * (sin(x * 3.3 - t * 0.7) - sin(x * 3.3)));
  float breathe = 1.0 + uFlow * (0.08 * sin(t * 0.5) + 0.05 * (sin(x * 2.3 - t * 0.6) - sin(x * 2.3)));
  // the reference band sits a touch below centre
  float y = p.y - lift + 0.01;

  float cw = (${x(X.width[0])} + ${x(X.width[1])} * x2) * breathe * uSoft;
  float gw = (${x(k.width[0])} + ${x(k.width[1])} * x2) * breathe * uSoft;
  float hw = (${x(te.width[0])} + ${x(te.width[1])} * x2) * uSoft;
  float core = exp(-(y * y) / (cw * cw)) * exp(-x2 / ${x(X.reach*X.reach)});
  float glow = exp(-pow(abs(y / gw), ${x(k.edge)})) * max(1.0 - ${x(k.falloff)} * x2, 0.0);
  float halo = exp(-(y * y) / (hw * hw));

  vec3 light = (core * ${re(X.light)} + glow * ${re(k.light)} + halo * ${re(te.light)}) * uIntensity;
  // stirred light glows a touch brighter, like it's been woken up
  light *= 1.0 + uSmear * min(length(drag) * 2.5, 0.5);
  outColor = vec4(1.0 - (1.0 - uBg) * exp(-light), 1.0);
}`,Je=`#version 300 es
precision highp float;
uniform sampler2D uGlow;
uniform sampler2D uAtlas;
uniform vec2 uRes;
uniform vec2 uCell;
uniform float uGlyphCount;
uniform float uGlyphs;
uniform float uGap;
uniform float uFlicker;
uniform float uTime;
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
  vec3 col = texture(uGlow, uv).rgb;

  if (uGlyphs > 0.0) {
    // the grid starts at the top-left corner, like text
    vec2 fc = vec2(gl_FragCoord.x, uRes.y - gl_FragCoord.y);
    vec2 cell = floor(fc / uCell);
    vec2 local = fract(fc / uCell);
    vec2 centre = (cell + 0.5) * uCell / uRes;
    vec3 under = texture(uGlow, vec2(centre.x, 1.0 - centre.y)).rgb;
    float lum = dot(under, vec3(0.299, 0.587, 0.114));

    float tick = floor(uTime * uFlicker + hash(cell) * 7.0);
    float jitter = hash(cell + tick * 17.31) - 0.5;
    float blank = step(hash(cell * 1.7 + tick * 3.13), uGap);
    float level = clamp(lum * 1.12 + jitter * 0.32, 0.0, 0.999);
    float index = floor(level * uGlyphCount);
    float mask = texture(uAtlas, vec2((index + local.x) / uGlyphCount, local.y)).a;
    mask *= (1.0 - blank) * smoothstep(0.03, 0.3, lum) * uGlyphs;
    // glyphs are a lighter tint of the light they sit in, turning white over the bright core
    vec3 ink = mix(under * 1.6 + 0.06, vec3(1.0), smoothstep(0.45, 0.9, lum));
    col = mix(col, ink, mask);
  }

  col = grade(col);
  float n = hash(gl_FragCoord.xy + uSeed * 91.7) + hash(gl_FragCoord.xy * 1.37 - uSeed * 47.3) - 1.0;
  float lum = dot(col, vec3(0.299, 0.587, 0.114));
  col += n * uGrain * (0.35 + lum * (1.0 - lum) * 2.6);
  outColor = vec4(col, 1.0);
}`;function Ze(t){let i=t.replace("#","").trim();i.length===3&&(i=i.split("").map(u=>u+u).join(""));const a=parseInt(i.slice(0,6),16);return Number.isNaN(a)?[0,0,0]:[(a>>16&255)/255,(a>>8&255)/255,(a&255)/255]}function Ae(t,i,a){const u=t.createShader(i);if(t.shaderSource(u,a),t.compileShader(u),!t.getShaderParameter(u,t.COMPILE_STATUS)){const l=t.getShaderInfoLog(u);throw t.deleteShader(u),new Error(`AsciiBand shader: ${l}`)}return u}function oe(t,i){const a=t.createProgram(),u=Ae(t,t.VERTEX_SHADER,Ve),l=Ae(t,t.FRAGMENT_SHADER,i);if(t.attachShader(a,u),t.attachShader(a,l),t.bindAttribLocation(a,0,"aPos"),t.linkProgram(a),t.deleteShader(u),t.deleteShader(l),!t.getProgramParameter(a,t.LINK_STATUS))throw new Error(`AsciiBand program: ${t.getProgramInfoLog(a)}`);return a}function z(t){const i=t.createTexture();return t.bindTexture(t.TEXTURE_2D,i),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MAG_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_S,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_T,t.CLAMP_TO_EDGE),{tex:i,fbo:t.createFramebuffer()}}function j(t,i,a,u,l){t.bindTexture(t.TEXTURE_2D,i.tex),l?t.texImage2D(t.TEXTURE_2D,0,t.RGBA16F,a,u,0,t.RGBA,t.HALF_FLOAT,null):t.texImage2D(t.TEXTURE_2D,0,t.RGBA8,a,u,0,t.RGBA,t.UNSIGNED_BYTE,null),t.bindFramebuffer(t.FRAMEBUFFER,i.fbo),t.framebufferTexture2D(t.FRAMEBUFFER,t.COLOR_ATTACHMENT0,t.TEXTURE_2D,i.tex,0),t.clearColor(0,0,0,1),t.clear(t.COLOR_BUFFER_BIT),t.bindFramebuffer(t.FRAMEBUFFER,null)}function et(t,i,a){const u=Array.from(t),l=document.createElement("canvas");l.width=Math.max(1,Math.round(i*u.length)),l.height=Math.max(1,Math.round(a));const T=l.getContext("2d");return T.fillStyle="#ffffff",T.textAlign="center",T.textBaseline="middle",T.font=`${Math.round(a*.9)}px "Courier New", Courier, monospace`,u.forEach((W,Y)=>T.fillText(W,(Y+.5)*i,a*.54)),{canvas:l,count:u.length}}function nt({backgroundColor:t="#000000",hue:i=0,saturation:a=1,intensity:u=1,softness:l=1,characters:T=" =+xX80S#@",cellSize:W=16,glyphOpacity:Y=1,gaps:_e=.22,flicker:be=1.5,speed:Se=1,flow:Me=1,grain:Ue=.03,interactive:Ce=!0,smearStrength:Pe=1,smearRadius:Le=.1,children:ne,className:De=""}){const ie=b.useRef(null),ae=b.useRef(null),Ge=He(),q={backgroundColor:t,hue:i,saturation:a,intensity:u,softness:l,characters:T,cellSize:W,glyphOpacity:Y,gaps:_e,flicker:be,speed:Se,flow:Me,grain:Ue,interactive:Ce,smearStrength:Pe,smearRadius:Le,reducedMotion:Ge},E=b.useRef(q),V=b.useRef(()=>{});return b.useEffect(()=>{E.current=q,V.current()},Object.values(q)),b.useEffect(()=>{const L=ie.current,N=ae.current;if(!L||!N)return;const e=N.getContext("webgl2",{alpha:!1,antialias:!1,depth:!1,stencil:!1});if(!e)return;const ue=!!e.getExtension("EXT_color_buffer_float");let h,d,c;try{h=oe(e,Qe),d=oe(e,Ke),c=oe(e,Je)}catch(r){console.error(r);return}const se=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,se),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const $=z(e);let w=z(e),D=z(e);const Q=z(e);let K="",ce=1;const o=(r,s)=>e.getUniformLocation(r,s),p={field:o(h,"uField"),res:o(h,"uRes"),toUv:o(h,"uToUv"),advect:o(h,"uAdvect"),decay:o(h,"uDecay"),pointer:o(h,"uPointer"),stir:o(h,"uStir"),radius:o(h,"uRadius"),aspect:o(h,"uAspect")},v={res:o(d,"uRes"),aspect:o(d,"uAspect"),scale:o(d,"uScale"),time:o(d,"uTime"),flow:o(d,"uFlow"),soft:o(d,"uSoft"),intensity:o(d,"uIntensity"),bg:o(d,"uBg"),field:o(d,"uField"),smear:o(d,"uSmear")},m={glow:o(c,"uGlow"),atlas:o(c,"uAtlas"),res:o(c,"uRes"),cell:o(c,"uCell"),glyphCount:o(c,"uGlyphCount"),glyphs:o(c,"uGlyphs"),gap:o(c,"uGap"),flicker:o(c,"uFlicker"),time:o(c,"uTime"),grain:o(c,"uGrain"),seed:o(c,"uSeed"),hue:o(c,"uHue"),saturation:o(c,"uSaturation")};let S=1,M=1,O=1,H=1,G=1,U=1,y=1,g=1,A=1,F=!1,J=0;const fe=()=>{const r=L.getBoundingClientRect();O=Math.min(window.devicePixelRatio||1,Ye),S=Math.max(1,Math.round(r.width*O)),M=Math.max(1,Math.round(r.height*O)),N.width=S,N.height=M,g=S/M,A=Math.max(g/ze,1),H=Math.max(1,Math.round(S*we)),G=Math.max(1,Math.round(M*we)),y=Math.min(We,G),U=Math.max(1,Math.round(y*g)),j(e,$,H,G,!1),ue&&(j(e,w,U,y,!0),j(e,D,U,y,!0)),F=!1,K=""},le=()=>{const r=Math.max(E.current.cellSize,4)*O;return[r,r*je]},Ie=()=>{const[r,s]=le(),f=`${E.current.characters}|${r}|${s}`;if(f===K)return;K=f;const{canvas:R,count:_}=et(E.current.characters||" ",r,s);ce=_,e.bindTexture(e.TEXTURE_2D,Q.tex),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,R)},n={u:.5,v:.5,x:0,y:0,dx:0,dy:0,inside:!1,fresh:!0};let de=0,Z=0,C=0;const Be=r=>{const s=E.current,f=ue&&s.interactive&&!s.reducedMotion,R=f&&n.inside&&(n.dx!==0||n.dy!==0);if(R?(F=!0,J=0):F&&(J+=r,(J>ye*8||!f)&&(F=!1,j(e,w,U,y,!0))),!F)return;e.bindFramebuffer(e.FRAMEBUFFER,D.fbo),e.viewport(0,0,U,y),e.useProgram(h),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,w.tex),e.uniform1i(p.field,0),e.uniform2f(p.res,U,y),e.uniform2f(p.toUv,A/g,A),e.uniform1f(p.advect,qe*r),e.uniform1f(p.decay,Math.pow(.5,r/ye)),e.uniform2f(p.pointer,n.u,n.v);const _=R?s.smearStrength*.9:0;e.uniform2f(p.stir,n.dx*_,n.dy*_),e.uniform1f(p.radius,s.smearRadius*A),e.uniform1f(p.aspect,g),e.drawArrays(e.TRIANGLE_STRIP,0,4),[w,D]=[D,w]},I=()=>{const r=E.current;Ie(),e.bindFramebuffer(e.FRAMEBUFFER,$.fbo),e.viewport(0,0,H,G),e.useProgram(d),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,w.tex),e.uniform1i(v.field,0),e.uniform1f(v.smear,F?1:0),e.uniform2f(v.res,H,G),e.uniform1f(v.aspect,g),e.uniform1f(v.scale,A),e.uniform1f(v.time,de),e.uniform1f(v.flow,r.flow),e.uniform1f(v.soft,Math.max(r.softness,.2)),e.uniform1f(v.intensity,r.intensity),e.uniform3fv(v.bg,Ze(r.backgroundColor)),e.drawArrays(e.TRIANGLE_STRIP,0,4),e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,S,M),e.useProgram(c),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,$.tex),e.uniform1i(m.glow,0),e.activeTexture(e.TEXTURE1),e.bindTexture(e.TEXTURE_2D,Q.tex),e.uniform1i(m.atlas,1),e.activeTexture(e.TEXTURE0);const[s,f]=le();e.uniform2f(m.res,S,M),e.uniform2f(m.cell,s,f),e.uniform1f(m.glyphCount,ce),e.uniform1f(m.glyphs,r.glyphOpacity),e.uniform1f(m.gap,r.gaps),e.uniform1f(m.flicker,r.reducedMotion?0:r.flicker),e.uniform1f(m.time,Z),e.uniform1f(m.grain,r.grain),e.uniform1f(m.hue,r.hue*Math.PI/180),e.uniform1f(m.saturation,r.saturation),e.uniform1f(m.seed,r.reducedMotion?0:Math.floor(Z*24)%97),e.drawArrays(e.TRIANGLE_STRIP,0,4)};let P=0,me=!0,he=!0;const Xe=r=>{P=0;const s=E.current,f=C?Math.min((r-C)/1e3,.05):1/60;C=r,de+=f*s.speed,Z+=f,Be(f),n.dx=0,n.dy=0,I(),B()},B=()=>{P||!me||!he||E.current.reducedMotion||(P=requestAnimationFrame(Xe))},ke=()=>{if(E.current.reducedMotion){F=!1,I();return}P||I(),C=0,B()};V.current=ke;const ve=r=>{const s=L.getBoundingClientRect(),f=(r.clientX-s.left)/s.width,R=1-(r.clientY-s.top)/s.height;if(n.inside=f>=0&&f<=1&&R>=0&&R<=1,!n.inside){n.fresh=!0;return}const _=(f-.5)*g/A,Te=(R-.5)/A;n.fresh||(n.dx+=_-n.x,n.dy+=Te-n.y),n.fresh=!1,n.u=f,n.v=R,n.x=_,n.y=Te},xe=()=>{n.inside=!1,n.fresh=!0},Ee=()=>{me=!document.hidden,C=0,B()},pe=new IntersectionObserver(r=>{he=r.some(s=>s.isIntersecting),C=0,B()},{rootMargin:"128px"});pe.observe(L);const Re=new ResizeObserver(()=>{fe(),I()});return Re.observe(L),window.addEventListener("pointermove",ve,{passive:!0}),document.documentElement.addEventListener("pointerleave",xe),document.addEventListener("visibilitychange",Ee),fe(),I(),B(),()=>{V.current=()=>{},P&&cancelAnimationFrame(P),pe.disconnect(),Re.disconnect(),window.removeEventListener("pointermove",ve),document.documentElement.removeEventListener("pointerleave",xe),document.removeEventListener("visibilitychange",Ee),e.deleteProgram(h),e.deleteProgram(d),e.deleteProgram(c),e.deleteBuffer(se);for(const r of[$,w,D,Q])e.deleteTexture(r.tex),e.deleteFramebuffer(r.fbo)}},[]),ee.jsxs("div",{ref:ie,className:`relative h-full w-full overflow-hidden ${De}`.trim(),style:{backgroundColor:t},children:[ee.jsx("canvas",{ref:ae,"aria-hidden":"true",className:"absolute inset-0 block h-full w-full"}),ne?ee.jsx("div",{className:"relative z-10 h-full w-full",children:ne}):null]})}export{nt as default};
