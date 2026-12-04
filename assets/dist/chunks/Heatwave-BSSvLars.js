import{r as C,j as ge}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const V=8,G=3,ve=2400,z=3.4,xe=2.8,we=["#4a3a9c","#8eb2ea","#6e8c3c","#d6f2ef","#f2d48c"],$e=`#version 300 es
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,Ke=`#version 300 es
precision highp float;

uniform vec2 uRes;
uniform float uTime;
uniform vec3 uColors[${V}];
uniform float uColorCount;
uniform vec4 uBackground;
uniform vec2 uOrigin;
uniform float uScale;
uniform float uAngle;
uniform float uSpacing;
uniform float uSpread;
uniform float uStretch;
uniform float uSharpness;
uniform float uHeat;
uniform float uFill;
uniform float uHaze;
uniform float uGrain;
uniform float uSeed;
uniform float uShimmer;
uniform float uFlow;
uniform vec4 uCursor;
uniform vec2 uDrag;
uniform vec2 uWaves[${G}];
uniform vec2 uIntro;
uniform float uFade;
uniform float uOpacity;
out vec4 outColor;

uint hashu(uint x) {
  x ^= x >> 16u; x *= 0x7feb352du;
  x ^= x >> 15u; x *= 0x846ca68bu;
  x ^= x >> 16u; return x;
}
float hash12(vec2 p) {
  ivec2 c = ivec2(floor(p));
  uint h = hashu(uint(c.x) * 0x9e3779b9u ^ hashu(uint(c.y) + 0x7f4a7c15u));
  return float(h) / 4294967295.0;
}
float speckle(vec2 p) {
  ivec2 c = ivec2(floor(p));
  uint h = hashu(uint(c.x) * 0x9e3779b9u ^ hashu(uint(c.y) + 0x7f4a7c15u + uint(uSeed) * 0x632be5abu));
  return float(h) / 4294967295.0;
}

float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  f = f * f * (3.0 - 2.0 * f);
  float a = hash12(i);
  float b = hash12(i + vec2(1.0, 0.0));
  float c = hash12(i + vec2(0.0, 1.0));
  float d = hash12(i + vec2(1.0, 1.0));
  return mix(mix(a, b, f.x), mix(c, d, f.x), f.y);
}

vec4 ramp(float v) {
  float x = clamp(v, 0.0, 1.0) * uColorCount;
  vec3 c = vec3(0.0);
  float keep = 1.0;
  for (int i = 0; i < ${V}; i++) {
    if (float(i) >= uColorCount) break;
    float w = smoothstep(float(i), float(i) + 1.0, x);
    c = mix(c, uColors[i], w);
    keep *= 1.0 - w;
  }
  return vec4(c, 1.0 - keep);
}

float feather(float x, float w) {
  if (w <= 0.0) return 1.0;
  float t = clamp(min(x, 1.0 - x) / w, 0.0, 1.0);
  return t * t * t * (t * (t * 6.0 - 15.0) + 10.0);
}

void main() {
  vec2 R  = max(uRes, vec2(1.0));
  vec2 uv = gl_FragCoord.xy / R;
  float t = uTime;

  vec2 P = (uv - uOrigin) * vec2(R.x / R.y, 1.0) * uScale;
  vec2 toCursor = P - uCursor.xy;
  float spot = dot(toCursor, toCursor);
  float near = exp(-spot / 0.035);
  P -= toCursor * uCursor.w * near + uDrag * exp(-spot / 0.07);
  if (uShimmer > 0.0) {
    vec2 drift = vec2(0.0, -uFlow);
    float n1 = noise(P * vec2(6.0, 4.0) + drift) + 0.5 * noise(P * vec2(13.0, 9.0) + drift * 1.7 + 17.0);
    float n2 = noise(P * vec2(5.0, 7.0) + drift * 1.3 + 31.0);
    P += uShimmer * vec2(0.02 * (n1 - 0.75), 0.01 * (n2 - 0.5));
  }
  float ca = cos(uAngle);
  float sa = sin(uAngle);
  P = vec2(ca * P.x - sa * P.y, sa * P.x + ca * P.y);
  vec2 Q = P * vec2(uStretch, 1.0);
  float r  = length(Q);
  float th = atan(Q.x, Q.y);

  float rise = pow(max(r, 1e-4), 0.65) * 6.5;
  float u = rise / uSpacing - t * 0.15;
  float f = fract(u);

  float sp = f < 0.6 ? 0.5 * f / 0.6 : 0.5 + 0.5 * (f - 0.6) / 0.4;

  float ang  = exp(-pow(abs(th) / (0.68 * uSpread), 2.4));
  float wave = pow(sin(3.14159265 * sp), (1.6 + 2.6 * (1.0 - ang)) * uSharpness);

  float amp = 0.55 + 0.10 * smoothstep(0.14, 0.28, r)
                   + 0.10 * smoothstep(0.28, 0.43, r)
                   + 0.13 * smoothstep(0.43, 0.63, r)
                   + 0.12 * smoothstep(0.63, 0.85, r);
  float core = smoothstep(0.02, 0.12, r);
  amp *= core;

  float floorv = uFill * smoothstep(0.45, 0.85, r);
  float v = amp * ang * mix(wave, 1.0, floorv);
  v += uHaze * exp(-pow(th / uSpread, 2.0)) * smoothstep(0.03, 0.3, r);
  v *= uHeat;

  for (int k = 0; k < ${G}; k++) {
    vec2 pulse = uWaves[k];
    if (pulse.y <= 0.0) continue;
    float band = rise - pulse.x;
    v += pulse.y * exp(-band * band / 0.2) * ang * core * mix(0.35, 1.0, wave);
  }
  v *= 1.0 + uCursor.z * near;
  v += uCursor.z * near * 0.05 * ang;
  v *= 1.0 - smoothstep(uIntro.x - 1.1, uIntro.x, rise);
  v += uIntro.y * exp(-pow((rise - uIntro.x + 0.45) / 0.4, 2.0)) * ang * core * mix(0.3, 1.0, wave) * 0.5;

  vec4 ink = ramp(v);
  ink *= feather(uv.x, uFade * 0.34) * feather(uv.y, uFade * 0.44);
  float speck = (speckle(gl_FragCoord.xy) - 0.5) * uGrain + (hash12(gl_FragCoord.xy) - 0.5) / 255.0;
  if (uBackground.a > 0.5) {
    vec3 col = ink.rgb + uBackground.rgb * (1.0 - ink.a) + speck;
    outColor = vec4(clamp(col, 0.0, 1.0), 1.0) * uOpacity;
    return;
  }
  vec3 col = ink.rgb + speck * ink.a;
  outColor = vec4(clamp(col, 0.0, ink.a), ink.a) * uOpacity;
}`,Ue=["uRes","uTime","uColors","uColorCount","uBackground","uOrigin","uScale","uAngle","uSpacing","uSpread","uStretch","uSharpness","uHeat","uFill","uHaze","uGrain","uSeed","uShimmer","uFlow","uCursor","uDrag","uWaves","uIntro","uFade","uOpacity"],je=["bottom","top","left","right","center"],h=(n,l,m)=>Math.min(m,Math.max(l,n)),d=(n,l)=>{const m=Number(n);return Number.isFinite(m)?m:l},ye=(n,l,m)=>{const u=n.createShader(l);return u?(n.shaderSource(u,m),n.compileShader(u),!n.getShaderParameter(u,n.COMPILE_STATUS)&&!n.isContextLost()&&console.error(n.getShaderInfoLog(u)),u):null},Qe=n=>{const l=ye(n,n.VERTEX_SHADER,$e),m=ye(n,n.FRAGMENT_SHADER,Ke),u=l&&m?n.createProgram():null;if(!l||!m||!u)return l&&n.deleteShader(l),m&&n.deleteShader(m),null;if(n.attachShader(u,l),n.attachShader(u,m),n.linkProgram(u),n.deleteShader(l),n.deleteShader(m),!n.getProgramParameter(u,n.LINK_STATUS))return n.isContextLost()||console.error(n.getProgramInfoLog(u)),n.deleteProgram(u),null;const A={};for(const F of Ue)A[F]=n.getUniformLocation(u,F);return{program:u,uniforms:A}},qe=(n,l)=>n==="top"?{x:.5,y:.92,angle:Math.PI,scale:1}:n==="left"?{x:.08,y:.5,angle:Math.PI/2,scale:1/l}:n==="right"?{x:.92,y:.5,angle:-Math.PI/2,scale:1/l}:n==="center"?{x:.5,y:.5,angle:0,scale:1.84}:{x:.5,y:.08,angle:0,scale:1},et=({colors:n=we,backgroundColor:l="transparent",source:m="bottom",tilt:u=0,spacing:A=1,spread:F=1,stretch:Se=1,sharpness:be=1,heat:Ce=1,fill:Me=.3,haze:ke=.25,shimmer:Ee=0,speed:Re=1,grain:Pe=.25,fade:Ae=0,opacity:Fe=1,intro:Le=!0,mouseInteraction:Ie=!0,mouseStrength:Oe=1,clickWave:De=!0,paused:_e=!1,dpr:Te,className:U="",...He})=>{const j=C.useRef(null),Q=C.useRef(null),W=C.useRef(null),[Ne,ze]=C.useState(0),q={colors:(Array.isArray(n)&&n.length?n:we).slice(0,V).map(String),backgroundColor:String(l||"transparent"),source:je.includes(m)?m:"bottom",tilt:h(d(u,0),-180,180),spacing:h(d(A,1),.2,4),spread:h(d(F,1),.1,6),stretch:h(d(Se,1),.25,4),sharpness:h(d(be,1),.1,6),heat:h(d(Ce,1),0,4),fill:h(d(Me,.3),0,1),haze:h(d(ke,.25),0,1),shimmer:h(d(Ee,0),0,2),speed:h(d(Re,1),-10,10),grain:h(d(Pe,.25),0,1),fade:h(d(Ae,0),0,1),opacity:h(d(Fe,1),0,1),intro:Le,mouseInteraction:Ie,mouseStrength:h(d(Oe,1),0,3),clickWave:De,paused:_e,dpr:Te},x=C.useRef(q);return x.current=q,C.useEffect(()=>{W.current?.()}),C.useEffect(()=>{const M=j.current,p=Q.current;if(!M||!p)return;const r=p.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"});if(!r)return;const L=Qe(r);if(!L)return;const Y=r.createVertexArray(),B=document.createElement("canvas");B.width=1,B.height=1;const k=B.getContext("2d",{willReadFrequently:!0}),I=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,X=new Float32Array(V*3),O=new Float32Array(G*2),g=[0,0,0,0],t={time:0,flow:0,clock:0,frame:0,surge:0,intro:x.current.intro&&!I&&!x.current.paused?0:z+1,width:1,height:1,paletteKey:"",backgroundKey:"",colorCount:1,pointer:{x:0,y:0,inside:!1,placed:!1},cursor:{x:.5,y:.5,glow:0,energy:0},trail:{x:.5,y:.5},drag:{x:0,y:0},waves:[]};let v=0,E=0,D=!0,$=!0,_=!1;const J=o=>{if(!k||!o)return[0,0,0,0];const a=/^[0-9a-f]{3,8}$/i.test(o)?`#${o}`:o;k.clearRect(0,0,1,1),k.fillStyle="rgba(0, 0, 0, 0)",k.fillStyle=a,k.fillRect(0,0,1,1);const[i,s,c,e]=k.getImageData(0,0,1,1).data;return[i/255,s/255,c/255,e/255]},Ve=o=>{const a=o.colors.join("|");if(a!==t.paletteKey&&(t.paletteKey=a,X.fill(0),o.colors.forEach((i,s)=>X.set(J(i).slice(0,3),s*3)),t.colorCount=o.colors.length),o.backgroundColor!==t.backgroundKey){t.backgroundKey=o.backgroundColor;const[i,s,c,e]=J(o.backgroundColor);g[0]=i,g[1]=s,g[2]=c,g[3]=e>.5?1:0}},K=()=>{if(_)return;const o=x.current;Ve(o);const a=p.width,i=p.height,s=t.width/t.height,c=qe(o.source,s),e=L.uniforms;r.bindFramebuffer(r.FRAMEBUFFER,null),r.viewport(0,0,a,i),r.disable(r.BLEND),r.useProgram(L.program),r.bindVertexArray(Y),r.uniform2f(e.uRes,a,i),r.uniform1f(e.uTime,t.time),r.uniform3fv(e.uColors,X),r.uniform1f(e.uColorCount,t.colorCount),r.uniform4f(e.uBackground,g[0],g[1],g[2],g[3]),r.uniform2f(e.uOrigin,c.x,c.y),r.uniform1f(e.uScale,c.scale),r.uniform1f(e.uAngle,c.angle+o.tilt*Math.PI/180),r.uniform1f(e.uSpacing,o.spacing),r.uniform1f(e.uSpread,o.spread),r.uniform1f(e.uStretch,.68/o.stretch),r.uniform1f(e.uSharpness,o.sharpness),r.uniform1f(e.uHeat,o.heat),r.uniform1f(e.uFill,o.fill),r.uniform1f(e.uHaze,o.haze*.1),r.uniform1f(e.uGrain,o.grain),r.uniform1f(e.uSeed,t.frame),r.uniform1f(e.uShimmer,o.shimmer),r.uniform1f(e.uFlow,t.flow);const{cursor:f}=t,y=f.glow*Math.min(.3,.1*o.mouseStrength),R=f.glow*o.mouseStrength*(.28+.5*f.energy);r.uniform4f(e.uCursor,(f.x-c.x)*s*c.scale,(f.y-c.y)*c.scale,R,y),r.uniform2f(e.uDrag,t.drag.x*s*c.scale,t.drag.y*c.scale),O.fill(0),t.waves.forEach((b,P)=>{const H=t.clock-b.start,N=h(1-H/xe,0,1);O[P*2]=-.4+H*3.8,O[P*2+1]=.7*Math.pow(N,1.6)*b.strength}),r.uniform2fv(e.uWaves,O);const S=h(t.intro/z,0,1),T=1-(1-S)*(1-S);r.uniform2f(e.uIntro,S>=1?1e3:-.6+T*10.6,S>=1?0:1-T),r.uniform1f(e.uFade,o.fade),r.uniform1f(e.uOpacity,o.opacity),r.drawArrays(r.TRIANGLES,0,3),r.bindVertexArray(null)},Z=()=>{const o=x.current,a=Math.max(1,M.clientWidth),i=Math.max(1,M.clientHeight),s=Math.min(o.dpr||window.devicePixelRatio||1,2),c=Math.max(a,i)*s,e=c>ve?s*ve/c:s,f=Math.max(1,Math.round(a*e)),y=Math.max(1,Math.round(i*e));(p.width!==f||p.height!==y)&&(p.width=f,p.height=y),t.width=a,t.height=i,K()},ee=o=>{if(v=0,!$||!D||document.hidden||_)return;const a=x.current,i=E?Math.min(.05,(o-E)/1e3):0;E=o;const s=!a.paused&&!I,{pointer:c,cursor:e,trail:f,drag:y}=t;s?(t.clock+=i,t.frame=(t.frame+1)%4096,t.intro+=i,t.surge*=Math.exp(-i/.6),t.time+=i*a.speed*(1+t.surge*2.5),t.flow+=i*(.7+Math.abs(a.speed)*.3),t.waves=t.waves.filter(b=>t.clock-b.start<xe)):t.intro<z&&(t.intro=z+1);const R=a.mouseInteraction&&c.inside&&!I,S=R?1:0;if(i>0){if(R){const Ge=c.x/t.width,We=1-c.y/t.height,he=1-Math.exp(-i/.06),de=(Ge-e.x)*he,pe=(We-e.y)*he;e.x+=de,e.y+=pe;const Be=t.width/t.height,Xe=Math.hypot(de*Be,pe)/i;e.energy+=(Math.min(1,Xe*.8)-e.energy)*(1-Math.exp(-i/.25))}else e.energy*=Math.exp(-i/.4);const b=1-Math.exp(-i/.22);f.x+=(e.x-f.x)*b,f.y+=(e.y-f.y)*b;const P=.035*Math.min(a.mouseStrength,2)*e.glow,H=t.width/t.height,N=(e.x-f.x)*.7,le=(e.y-f.y)*.7,fe=Math.hypot(N*H,le),me=fe>P?P/fe:1;y.x=N*me,y.y=le*me,e.glow+=(S-e.glow)*(1-Math.exp(-i/(R?.3:.55)))}K();const T=Math.hypot(e.x-f.x,e.y-f.y)>5e-4||e.energy>.002||Math.abs(S-e.glow)>.002;s||T?v=requestAnimationFrame(ee):E=0},w=()=>{!v&&$&&D&&!document.hidden&&!_&&(v=requestAnimationFrame(ee))},te=o=>{const a=M.getBoundingClientRect(),i=o.clientX-a.left,s=o.clientY-a.top;return{x:i,y:s,inside:i>=0&&s>=0&&i<=a.width&&s<=a.height}},oe=o=>{const a=te(o),{pointer:i,cursor:s,trail:c}=t;a.inside&&!i.placed&&s.glow<.05&&(s.x=a.x/Math.max(t.width,1),s.y=1-a.y/Math.max(t.height,1),c.x=s.x,c.y=s.y),i.x=a.x,i.y=a.y,i.inside=a.inside,i.placed=a.inside,w()},re=o=>{const a=x.current;if(!(!a.mouseInteraction||!a.clickWave||o.button!==0||I||a.paused||o.target instanceof Element&&o.target.closest('a, button, input, textarea, select, label, [role="button"]')||!te(o).inside)){for(t.surge=Math.min(1.5,t.surge+1),t.waves.push({start:t.clock,strength:Math.min(1.5,.5+.5*a.mouseStrength)});t.waves.length>G;)t.waves.shift();w()}},ne=()=>{t.pointer.inside=!1,t.pointer.placed=!1,w()},ae=()=>{E=0,w()},ie=o=>{o.preventDefault(),_=!0,cancelAnimationFrame(v),v=0},se=()=>ze(o=>o+1),ce=new ResizeObserver(Z);ce.observe(M);const ue=new IntersectionObserver(o=>{D=o.some(a=>a.isIntersecting),D&&(E=0,w())});return ue.observe(M),window.addEventListener("pointermove",oe,{passive:!0}),window.addEventListener("pointerdown",re),document.documentElement.addEventListener("pointerleave",ne),document.addEventListener("visibilitychange",ae),p.addEventListener("webglcontextlost",ie),p.addEventListener("webglcontextrestored",se),Z(),w(),W.current=()=>{v||K(),w()},()=>{$=!1,cancelAnimationFrame(v),W.current=null,ce.disconnect(),ue.disconnect(),window.removeEventListener("pointermove",oe),window.removeEventListener("pointerdown",re),document.documentElement.removeEventListener("pointerleave",ne),document.removeEventListener("visibilitychange",ae),p.removeEventListener("webglcontextlost",ie),p.removeEventListener("webglcontextrestored",se),r.isContextLost()||(r.deleteVertexArray(Y),r.deleteProgram(L.program))}},[Ne]),ge.jsx("div",{ref:j,className:`heatwave-container${U?` ${U}`:""}`,...He,children:ge.jsx("canvas",{ref:Q,className:"heatwave-canvas","aria-hidden":"true"})})};export{et as default};
