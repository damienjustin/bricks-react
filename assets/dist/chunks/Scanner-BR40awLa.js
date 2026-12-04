import{r as S,j as ie}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const M=6,Pe=2,Te={vertical:0,horizontal:1,diagonal:2},_e=`#version 300 es
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,De=`#version 300 es
precision highp float;

uniform vec2 uResolution;
uniform float uWave;
uniform float uSweep;
uniform float uSweepWidth;
uniform float uTrail;
uniform float uScale;
uniform float uFrequency;
uniform float uRipple;
uniform float uDensity;
uniform float uLineWidth;
uniform float uGlow;
uniform float uDirection;
uniform float uSpread;
uniform float uBrightness;
uniform float uVignette;
uniform float uOpacity;
uniform float uScanline;
uniform float uRatio;
uniform float uGrain;
uniform float uTime;
uniform vec2 uMouse;
uniform float uPresence;
uniform float uMouseRadius;
uniform float uMouseStrength;
uniform float uAttract;
uniform vec3 uPings[${M}];
uniform float uIntro;
uniform float uLightMode;
uniform vec3 uColor1;
uniform vec3 uColor2;
uniform vec3 uColor3;

out vec4 fragColor;

float hash(vec2 p) {
  return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453);
}

float signal(vec2 p, float t) {
  float w = sin(p.x * 1.3 + t * 0.7);
  w += sin(p.y * 1.7 - t * 0.52) * 0.8;
  w += sin((p.x + p.y) * 0.9 + t * 0.91) * 0.6;
  w += sin((p.x - p.y) * 1.53 - t * 0.63) * 0.42;
  return w * 0.35;
}

float smoother(float x) {
  x = clamp(x, 0.0, 1.0);
  return x * x * x * (x * (x * 6.0 - 15.0) + 10.0);
}

vec2 axes(vec2 p) {
  if (uDirection < 0.5) return vec2(p.y, p.x);
  if (uDirection < 1.5) return vec2(p.x, -p.y);
  return vec2((p.x + p.y) * 0.70710678, (p.x - p.y) * 0.70710678);
}

float coverage(float lc, float width) {
  float fw = max(fwidth(lc), 1e-5);
  float dist = abs(fract(lc + 0.5) - 0.5) / fw;
  float crowd = smoothstep(0.2, 0.55, fw);
  float cover = clamp(width * 0.5 + 0.5 - dist, 0.0, 1.0) * min(width, 1.0);
  return mix(cover, min(width * fw, 1.0), crowd);
}

void main() {
  vec2 uv = (gl_FragCoord.xy * 2.0 - uResolution) / uResolution.y;
  vec2 p = uv / max(uScale, 0.001);
  vec2 ax = axes(p);

  float sig = signal(p * uFrequency, uWave);
  float coord = ax.x + sig * uRipple;

  vec2 mp = uMouse / max(uScale, 0.001);
  vec2 md = p - mp;
  float radius = max(uMouseRadius / max(uScale, 0.001), 0.01);
  float lens = exp(-dot(md, md) / (radius * radius)) * uPresence;
  float mouseAxis = axes(mp).x + signal(mp * uFrequency, uWave) * uRipple;
  coord -= (coord - mouseAxis) * lens * uMouseStrength * mix(0.55, -0.9, uAttract);

  float pingLight = 0.0;
  for (int i = 0; i < ${M}; i++) {
    vec3 ping = uPings[i];
    if (ping.z < 0.0) continue;
    float d = length(uv - ping.xy);
    float age = ping.z;
    float r = age * 1.1;
    float w = 0.12 + age * 0.1;
    float band = exp(-((d - r) * (d - r)) / (w * w));
    float fade = exp(-age * 0.9) * smoothstep(0.0, 0.12, age);
    coord += band * fade * 0.018 / max(uScale, 0.001);
    pingLight += band * fade;
  }

  float u = fract(uSweep - coord / max(uSweepWidth, 0.05));
  float tail = mix(11.0, 1.8, clamp(uTrail, 0.0, 1.0));
  float lead = smoothstep(0.84, 1.0, u);
  lead *= lead;
  float sweep = max(exp(-u * tail), lead);
  float head = max(exp(-u * 26.0), lead * lead * lead);

  float introFront = mix(-1.6, 1.6, smoother(uIntro)) / max(uScale, 0.001);
  float reveal = 1.0 - smoothstep(introFront - 0.05, introFront + 0.3, coord);
  float introHead = exp(-abs(coord - introFront) * 14.0) * (1.0 - uIntro) * step(0.0001, 1.0 - uIntro);
  reveal = mix(reveal, 1.0, step(0.9999, uIntro));

  float lit = clamp(sweep * 0.86 + lens * uMouseStrength * 0.7 + pingLight * 0.9 + introHead, 0.0, 1.6);
  float hot = clamp(head + introHead + pingLight * 0.35, 0.0, 1.0);

  float lc = coord * uDensity;
  float width = uLineWidth * (1.0 + lit * 1.4 + hot * 0.9);
  float thread = 0.62 + 0.38 * hash(vec2(floor(lc + 0.5), 3.7));
  float split = uSpread * (0.5 + lit * 1.3) * max(fwidth(lc), 1e-5);
  float cg = coverage(lc, width);
  float cr = coverage(lc + split, width);
  float cb = coverage(lc - split, width);

  float fw = max(fwidth(lc), 1e-5);
  float dist = abs(fract(lc + 0.5) - 0.5) / fw;
  float crowd = smoothstep(0.2, 0.55, fw);
  float halo = exp(-dist / (3.0 + uGlow * 9.0)) * (1.0 - crowd) * uGlow * lit * 1.15;

  float base = 0.11 * reveal;
  float level = (base + lit * (1.0 - base)) * thread * uBrightness;

  vec3 tone = mix(uColor1, uColor2, smoothstep(0.05, 0.75, lit));
  tone = mix(tone, uColor3, hot);
  vec3 haloTone = mix(uColor1, uColor2, 0.65);

  float vx = smoother((1.0 - abs(uv.x / (uResolution.x / uResolution.y))) / 0.6);
  float vy = smoother((1.0 - abs(uv.y)) / 0.6);
  float vignette = mix(1.0, vx * vy, uVignette);

  vec3 cover3 = vec3(cr, cg, cb);
  float alphaLine = max(max(cr, cg), cb) * level;
  vec3 colLine = tone * cover3 * level;

  float grain = (hash(gl_FragCoord.xy + fract(uTime) * 91.7) - 0.5) * uGrain;
  float scan = 1.0 - uScanline * 0.55 * (0.5 + 0.5 * cos(gl_FragCoord.y * 6.2831853 / (3.0 * uRatio)));

  if (uLightMode > 0.5) {
    float ink = clamp(alphaLine * vignette * scan, 0.0, 1.0);
    float wash = clamp(halo * 0.28 * vignette, 0.0, 1.0);
    float alpha = clamp(ink + wash * (1.0 - ink) + grain * 0.5 * ink, 0.0, 1.0) * uOpacity;
    vec3 col = (tone * ink + haloTone * wash * (1.0 - ink)) / max(ink + wash * (1.0 - ink), 1e-4);
    fragColor = vec4(col * alpha, alpha);
    return;
  }

  vec3 col = (colLine + haloTone * halo) * vignette * scan;
  float alpha = clamp(max(alphaLine, halo) * vignette * scan + grain * max(alphaLine, 0.04), 0.0, 1.0);
  col = clamp(col + grain * 0.6 * alpha, 0.0, 1.0);
  col = min(col, vec3(alpha));
  fragColor = vec4(col * uOpacity, alpha * uOpacity);
}`,R=(n,l,u)=>Math.min(u,Math.max(l,n)),ae=(n,l,u)=>{const i=n.createShader(l);return i?(n.shaderSource(i,u),n.compileShader(i),n.getShaderParameter(i,n.COMPILE_STATUS)?i:(n.deleteShader(i),null)):null},Ne=n=>{const l=ae(n,n.VERTEX_SHADER,_e),u=ae(n,n.FRAGMENT_SHADER,De),i=n.createProgram();if(!l||!u||!i)return null;if(n.attachShader(i,l),n.attachShader(i,u),n.linkProgram(i),n.deleteShader(l),n.deleteShader(u),!n.getProgramParameter(i,n.LINK_STATUS))return n.deleteProgram(i),null;const b={},k=n.getProgramParameter(i,n.ACTIVE_UNIFORMS);for(let E=0;E<k;E++){const F=n.getActiveUniform(i,E);F&&(b[F.name.replace(/\[0\]$/,"")]=n.getUniformLocation(i,F.name))}return{program:i,uniforms:b}},V=n=>{let l=String(n||"#ffffff").replace("#","").trim();(l.length===3||l.length===4)&&(l=l.slice(0,3).split("").map(i=>i+i).join(""));const u=parseInt(l.slice(0,6),16);return Number.isNaN(u)?[1,1,1]:[(u>>16&255)/255,(u>>8&255)/255,(u&255)/255]},We=({color1:n="#5227FF",color2:l="#FF9FFC",color3:u="#FFFFFF",speed:i=.5,sweepSpeed:b=.25,sweepWidth:k=1.6,trail:E=.5,reverse:F=!1,scale:re=1.5,frequency:le=2,ripple:ue=.22,bandDensity:ce=11,lineWidth:se=1.2,glow:fe=.6,scanDirection:me="vertical",colorSpread:de=.7,brightness:he=1,vignette:pe=.3,scanline:ve=!0,scanlineIntensity:xe=.5,grain:ge=!0,grainIntensity:we=.04,opacity:ye=1,mouseInteraction:Se=!0,mouseRadius:Re=.5,mouseStrength:Me=.7,mouseMode:be="repel",clickEffect:Ee="ping",intro:Fe=!0,lightMode:Le=!1,dpr:Ce,className:Ae="",style:Ie})=>{const q=S.useRef(null),B=S.useRef(null),O=S.useRef(null),U={color1:n,color2:l,color3:u,speed:i,sweepSpeed:F?-b:b,sweepWidth:Math.max(.05,k),trail:R(E,0,1),scale:Math.max(.05,re),frequency:le,ripple:ue,bandDensity:Math.max(.5,ce),lineWidth:Math.max(.2,se),glow:Math.max(0,fe),direction:Te[me]??0,colorSpread:R(de,0,1),brightness:Math.max(0,he),vignette:R(pe,0,1),scanline:ve?R(xe,0,1):0,grain:ge?Math.max(0,we):0,opacity:R(ye,0,1),mouseInteraction:Se,mouseRadius:Math.max(.05,Re),mouseStrength:Math.max(0,Me),attract:be==="attract",clickEffect:Ee,intro:Fe,lightMode:Le,dpr:Ce},v=S.useRef(U);return v.current=U,S.useEffect(()=>{const w=q.current,d=B.current,e=d?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!w||!d||!e)return;const I=Ne(e);if(!I)return;const o=I.uniforms,z=e.createVertexArray(),P=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,c={width:1,height:1,ratio:1},p={x:0,y:0,inside:!1},f={x:0,y:0,ready:!1},h=new Float32Array(M*3);for(let t=0;t<M;t++)h[t*3+2]=-1;let L=0,T=0,H=0,j=-.39,X=0,C=v.current.intro&&!P?0:1,A=0,_=0,D=!0,N=0;const W=(t,a)=>[(t*2-c.width)/c.height,(c.height-a*2)/c.height],$=()=>{const t=v.current;e.viewport(0,0,d.width,d.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(I.program),e.uniform2f(o.uResolution,d.width,d.height),e.uniform1f(o.uWave,H),e.uniform1f(o.uSweep,j),e.uniform1f(o.uSweepWidth,t.sweepWidth),e.uniform1f(o.uTrail,t.trail),e.uniform1f(o.uScale,t.scale),e.uniform1f(o.uFrequency,t.frequency),e.uniform1f(o.uRipple,t.ripple),e.uniform1f(o.uDensity,t.bandDensity),e.uniform1f(o.uLineWidth,t.lineWidth*c.ratio),e.uniform1f(o.uGlow,t.glow),e.uniform1f(o.uDirection,t.direction),e.uniform1f(o.uSpread,t.colorSpread),e.uniform1f(o.uBrightness,t.brightness),e.uniform1f(o.uVignette,t.vignette),e.uniform1f(o.uOpacity,t.opacity),e.uniform1f(o.uScanline,t.scanline),e.uniform1f(o.uRatio,c.ratio),e.uniform1f(o.uGrain,t.grain),e.uniform1f(o.uTime,X),e.uniform2f(o.uMouse,f.x,f.y),e.uniform1f(o.uPresence,t.mouseInteraction?T:0),e.uniform1f(o.uMouseRadius,t.mouseRadius),e.uniform1f(o.uMouseStrength,t.mouseStrength),e.uniform1f(o.uAttract,t.attract?1:0),e.uniform3fv(o.uPings,h),e.uniform1f(o.uIntro,C),e.uniform1f(o.uLightMode,t.lightMode?1:0),e.uniform3fv(o.uColor1,V(t.color1)),e.uniform3fv(o.uColor2,V(t.color2)),e.uniform3fv(o.uColor3,V(t.color3)),e.enable(e.BLEND),e.blendFunc(e.ONE,e.ONE_MINUS_SRC_ALPHA),e.bindVertexArray(z),e.drawArrays(e.TRIANGLES,0,3)};let K=v.current.dpr;const G=()=>{const t=v.current;K=t.dpr,c.width=Math.max(1,w.clientWidth),c.height=Math.max(1,w.clientHeight),c.ratio=Math.min(t.dpr||window.devicePixelRatio||1,2),d.width=Math.max(1,Math.round(c.width*c.ratio)),d.height=Math.max(1,Math.round(c.height*c.ratio)),$(),x()},Y=t=>{if(A=0,!D||document.hidden)return;const a=v.current;a.dpr!==K&&G();const r=_?R((t-_)/1e3,0,1/20):1/60;_=t,X+=r,P||(H+=r*a.speed,j+=r*a.sweepSpeed),C<1&&(C=Math.min(1,C+r/Pe));const s=W(p.x,p.y),g=1-Math.exp(-r/.09);f.x+=(s[0]-f.x)*g,f.y+=(s[1]-f.y)*g,T+=((p.inside&&a.mouseInteraction?1:0)-T)*(1-Math.exp(-r/.3));let y=!P&&(a.speed!==0||a.sweepSpeed!==0)||C<1||T>.001;for(let m=0;m<M;m++)h[m*3+2]<0||(h[m*3+2]+=r,h[m*3+2]>4?h[m*3+2]=-1:y=!0);$(),N=y?0:N+r,N<.5&&(A=requestAnimationFrame(Y))};function x(){N=0,!A&&D&&!document.hidden&&(_=0,A=requestAnimationFrame(Y))}const J=t=>{const a=w.getBoundingClientRect(),r=t.clientX-a.left,s=t.clientY-a.top;return{x:r,y:s,inside:r>=0&&s>=0&&r<=a.width&&s<=a.height}},Q=t=>{const{x:a,y:r,inside:s}=J(t),g=p.inside;if(p.inside=s,s&&(p.x=a,p.y=r,!g||!f.ready)){const[y,m]=W(a,r);f.x=y,f.y=m,f.ready=!0}(s||g)&&x()},Z=t=>{if(v.current.clickEffect!=="ping"||P)return;const{x:r,y:s,inside:g}=J(t);if(!g)return;const[y,m]=W(r,s);h[L*3]=y,h[L*3+1]=m,h[L*3+2]=0,L=(L+1)%M,x()},ee=()=>{p.inside=!1,x()},te=()=>x(),oe=new ResizeObserver(G);oe.observe(w);const ne=new IntersectionObserver(t=>{D=t.some(a=>a.isIntersecting),D&&x()});return ne.observe(w),window.addEventListener("pointermove",Q,{passive:!0}),window.addEventListener("pointerdown",Z,{passive:!0}),document.documentElement.addEventListener("pointerleave",ee),document.addEventListener("visibilitychange",te),G(),O.current=x,()=>{cancelAnimationFrame(A),O.current=null,oe.disconnect(),ne.disconnect(),window.removeEventListener("pointermove",Q),window.removeEventListener("pointerdown",Z),document.documentElement.removeEventListener("pointerleave",ee),document.removeEventListener("visibilitychange",te),e.deleteVertexArray(z),e.deleteProgram(I.program),d.isConnected||e.getExtension("WEBGL_lose_context")?.loseContext()}},[]),S.useEffect(()=>{O.current?.()}),ie.jsx("div",{ref:q,className:`scanner-container ${Ae}`.trim(),style:Ie,children:ie.jsx("canvas",{ref:B,className:"scanner-canvas","aria-hidden":"true"})})};export{We as default};
