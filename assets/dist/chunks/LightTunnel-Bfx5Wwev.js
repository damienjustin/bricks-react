import{r as k,j as ie}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const _e=1.8,Ne=`#version 300 es
in vec2 aPosition;
void main() {
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,Ue=`#version 300 es
precision highp float;
uniform vec2 uResolution;
uniform vec2 uCenter;
uniform float uScale;
uniform float uRatio;
uniform float uTime;
uniform float uDrift;
uniform vec2 uSteer;
uniform float uBend;
uniform float uCount;
uniform float uSwing;
uniform float uWave;
uniform float uWidth;
uniform float uPulseWidth;
uniform float uHead;
uniform float uTail;
uniform float uChance;
uniform float uSpacing;
uniform float uPulseSpeed;
uniform float uFlow;
uniform float uHalo;
uniform float uGlow;
uniform float uBrightness;
uniform float uVariance;
uniform float uBody;
uniform float uFadeNear;
uniform float uFadeFar;
uniform vec3 uCable;
uniform vec3 uPulse;
uniform vec3 uTunnel;
uniform vec3 uSurge;
uniform float uReveal;
uniform float uGrain;
uniform float uSeed;
uniform float uLight;
uniform float uOpacity;
out vec4 outColor;

const float TAU = 6.2831853;

vec3 inkOf(vec3 color, float depthOfInk) {
  float luma = dot(color, vec3(0.2126, 0.7152, 0.0722));
  float peak = max(color.r, max(color.g, color.b));
  float chroma = (peak - min(color.r, min(color.g, color.b))) / max(peak, 0.001);
  return color * min(1.0, mix(depthOfInk, depthOfInk * 1.7, chroma) / max(luma, 0.001));
}

float hash(float n) {
  return fract(sin(n * 127.1 + uSeed * 311.7) * 43758.5453);
}

vec2 bendAt(float depth) {
  float reach = 1.0 - exp(-max(depth, 0.0) * 0.55);
  vec2 wobble = vec2(sin(uDrift * 0.37 + depth * 0.31), cos(uDrift * 0.29 + depth * 0.23)) * uBend;
  return (wobble + uSteer) * reach;
}

void main() {
  vec2 p = (gl_FragCoord.xy - 0.5 * uResolution - uCenter) / uScale;
  float depth = -log(max(length(p), 1e-5));
  vec2 q = p;
  for (int i = 0; i < 4; i++) {
    q = p - bendAt(depth);
    depth = -log(max(length(q), 1e-5));
  }
  float r = length(q);
  float px = r * uScale;
  float turn = atan(q.y, q.x) / TAU;
  float s = turn - uSwing - uWave * sin(depth * 1.2 + uDrift * 0.5);
  float cell = floor(s * uCount);
  float spacing = TAU * px / uCount;
  float near = smoothstep(0.55, 1.25, r);
  float width = uWidth * (1.0 + near * 1.2);
  float soft = uRatio * (0.55 + near * 0.9);
  float tight = uRatio * uHalo * (1.0 + near);
  float wide = tight * 4.5;

  float lines = 0.0;
  float body = 0.0;
  vec3 glow = vec3(0.0);
  float strokes = 0.0;
  for (int k = -3; k <= 3; k++) {
    float i = cell + float(k);
    float id = mod(i, uCount);
    float h1 = hash(id);
    float h2 = hash(id + 17.0);
    float h3 = hash(id + 41.0);
    float h4 = hash(id + 73.0);
    float center = (i + 0.5 + (h1 - 0.5) * 0.55) / uCount;
    center += 0.12 * sin(depth * (0.8 + h2 * 0.9) + uDrift * (0.4 + h3 * 0.5) + h4 * TAU) / uCount;
    float d = abs(s - center) * TAU * px;
    float shade = 1.0 + uVariance * (h3 - 0.5) * 0.9;
    float reach = smoothstep(spacing * 2.4, spacing * 1.4, d);

    lines += smoothstep(width + soft, width - soft, d) * shade;
    body += exp(-d / max(spacing * 0.22, 0.001)) * shade * reach;

    float x = depth * uSpacing + uTime * uPulseSpeed * (0.55 + h2 * 0.6) * uFlow + h4 * 7.0;
    float lead = (fract(x) - 0.5) / uSpacing * uFlow;
    float lit = step(hash(id * 3.7 + floor(x) * 13.1), uChance);
    float limit = 0.5 / uSpacing;
    float head = exp(-pow(max(-lead, 0.0) / uHead, 2.0)) * smoothstep(-limit, -limit * 0.8, lead);
    float tail = exp(-max(lead, 0.0) / uTail) * smoothstep(limit, limit * 0.55, lead);
    float pulse = (lead < 0.0 ? head : tail) * lit;
    float ring = uSurge.y * exp(-pow((depth - uSurge.x) / uSurge.z, 2.0));
    pulse = max(pulse, ring);
    float hot = pulse * (lead < 0.0 ? 1.0 : exp(-max(lead, 0.0) / (uTail * 0.35)));

    float core = uPulseWidth * width + 0.35 * uRatio;
    float stroke = smoothstep(core + soft, core - soft, d);
    float bloom = (exp(-d / tight) * 0.7 + exp(-d / wide) * 0.18) * uGlow * reach;
    vec3 tint = mix(uPulse, vec3(1.0), hot * 0.55 * (1.0 - uLight));
    glow += tint * pulse * (stroke * 1.5 + bloom) * shade;
    strokes += pulse * stroke * shade;
  }

  float lod = smoothstep(4.0, 1.2, spacing);
  float average = min(2.0 * uWidth / max(spacing, 0.001), 1.0);
  lines = mix(lines, average, lod);
  glow = mix(glow, uPulse * average * 0.6 * uChance, lod);
  strokes = mix(strokes, average * 0.6 * uChance, lod);
  body = mix(body, 1.0, lod) * uBody;

  float rr = r * 0.25;
  float fade = smoothstep(0.0, uFadeNear, rr) * smoothstep(uFadeFar, uFadeFar * 0.55, rr);
  fade *= smoothstep(uReveal - 0.6, uReveal, depth);

  float grain = 1.0;
  if (uGrain > 0.0) {
    grain += (fract(sin(dot(gl_FragCoord.xy, vec2(12.9898, 78.233)) + uTime * 7.0) * 43758.5453) - 0.5) * uGrain * 4.0;
  }

  if (uLight > 0.5) {
    float hairline = clamp(lines * 0.26 + body * 0.2, 0.0, 1.0);
    float stroke = clamp(strokes * 1.6, 0.0, 1.0);
    float haze = clamp(length(glow) * 0.12, 0.0, 0.25);
    float ink = clamp(hairline + stroke + haze, 0.0, 1.0) * fade * uOpacity * grain;
    vec3 tone = mix(inkOf(uCable, 0.3), inkOf(uPulse, 0.16), clamp(stroke + haze * 2.0, 0.0, 1.0));
    tone = mix(tone, inkOf(uTunnel, 0.3), clamp(body * uBody, 0.0, 1.0) * 0.5);
    outColor = vec4(tone * ink, ink);
    return;
  }

  vec3 light = (uCable * lines * 0.12 + uTunnel * body * 0.35 + glow) * uBrightness * fade * grain;
  vec3 mapped = (1.0 - exp(-light * 1.4)) * uOpacity;
  outColor = vec4(mapped, max(mapped.r, max(mapped.g, mapped.b)));
}`,l=(n,f,c)=>Math.min(c,Math.max(f,n)),ue=(n,f,c)=>{const r=n.createShader(f);return r?(n.shaderSource(r,c),n.compileShader(r),n.getShaderParameter(r,n.COMPILE_STATUS)?r:(n.deleteShader(r),null)):null},Ve=n=>{const f=ue(n,n.VERTEX_SHADER,Ne),c=ue(n,n.FRAGMENT_SHADER,Ue),r=n.createProgram();if(!f||!c||!r)return null;if(n.attachShader(r,f),n.attachShader(r,c),n.bindAttribLocation(r,0,"aPosition"),n.linkProgram(r),n.deleteShader(f),n.deleteShader(c),!n.getProgramParameter(r,n.LINK_STATUS))return n.deleteProgram(r),null;const T={},B=n.getProgramParameter(r,n.ACTIVE_UNIFORMS);for(let E=0;E<B;E++){const P=n.getActiveUniform(r,E);P&&(T[P.name]=n.getUniformLocation(r,P.name))}return{program:r,uniforms:T}},ze=({cableColor:n="#ffffff",pulseColor:f="#ffffff",tunnelColor:c="#ffffff",tunnelOpacity:r=0,speed:T=.1,flowDirection:B="inward",pulseSpeed:E=2,pulseLength:P=.28,pulseBlend:se=.6,pulseWidth:le=1,pulseDensity:fe=.5,cableCount:ce=56,thickness:de=.35,rimWidth:me=.15,waviness:he=.3,sway:pe=.5,bend:ge=.4,size:ve=1,centerX:xe=0,centerY:we=0,glow:be=1,fadeNear:ye=.5,fadeFar:Se=2,brightness:Me=1,colorVariance:Re=!0,grain:Ce=!1,grainIntensity:Ae=.05,opacity:ke=1,mouseInteraction:Ee=!0,mouseStrength:Pe=.1,clickSurge:Te=!0,intro:Fe=!0,variation:Le=0,lightMode:Oe=!1,dpr:Be,className:G="",style:We,...De})=>{const q=k.useRef(null),z=k.useRef(null),W=k.useRef(null),H={cableColor:n,pulseColor:f,tunnelColor:c,tunnelOpacity:l(r,0,1),speed:Math.max(0,T),flow:B==="outward"?1:-1,pulseSpeed:Math.max(0,E),pulseLength:l(P,.02,1),pulseBlend:l(se,0,1),pulseWidth:l(le,.1,3),pulseDensity:l(fe,0,1),cableCount:l(Math.round(ce),4,200),thickness:l(de,.05,2),rimWidth:l(me,0,1),waviness:Math.max(0,he),sway:Math.max(0,pe),bend:Math.max(0,ge),size:Math.max(.05,ve),centerX:xe,centerY:we,glow:Math.max(0,be),fadeNear:Math.max(.001,ye),fadeFar:Math.max(.01,Se),brightness:Math.max(0,Me),colorVariance:Re,grain:Ce,grainIntensity:Math.max(0,Ae),opacity:l(ke,0,1),mouseInteraction:Ee,mouseStrength:Math.max(0,Pe),clickSurge:Te,intro:Fe,variation:Le,lightMode:Oe,dpr:Be},m=k.useRef(H);return m.current=H,k.useEffect(()=>{const v=q.current,x=z.current,e=x?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!v||!x||!e)return;const F=Ve(e);if(!F)return;const o=F.uniforms,j=e.createBuffer(),D=e.createVertexArray();e.bindVertexArray(D),e.bindBuffer(e.ARRAY_BUFFER,j),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const S=document.createElement("canvas").getContext("2d",{willReadFrequently:!0}),X=new Map,I=(t,a)=>{if(!t)return a;const i=String(t),u=X.get(i);if(u)return u;let s=a;if(S){S.clearRect(0,0,1,1),S.fillStyle="#000000",S.fillStyle=i,S.fillRect(0,0,1,1);const[b,g,y]=S.getImageData(0,0,1,1).data;s=[b/255,g/255,y/255]}return X.set(i,s),s},M=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,d={x:0,y:0,inside:!1},h={x:0,y:0},w={age:10};let Y=0,_=0,p=m.current.intro&&!M?0:1,R=0,C=0,L=!0;const N=()=>{const t=m.current,a=x.width,i=x.height,u=a/Math.max(1,v.clientWidth),s=Math.min(a,i),b=t.flow,g=3.4,y=w.age*2.6,V=b>0?g-y:-.6+y,ae=w.age<2.4?Math.min(1,w.age/.12)*Math.exp(-w.age*1.1):0,Ie=p*p*(3-2*p);e.viewport(0,0,a,i),e.useProgram(F.program),e.bindVertexArray(D),e.uniform2f(o.uResolution,a,i),e.uniform2f(o.uCenter,t.centerX*s,t.centerY*s),e.uniform1f(o.uScale,s*.5*t.size),e.uniform1f(o.uRatio,u),e.uniform1f(o.uTime,Y),e.uniform1f(o.uDrift,_),e.uniform2f(o.uSteer,h.x,h.y),e.uniform1f(o.uBend,t.bend*.45),e.uniform1f(o.uCount,t.cableCount),e.uniform1f(o.uSwing,Math.sin(_*.9)*t.sway*.5/(Math.PI*2)),e.uniform1f(o.uWave,t.waviness*.15),e.uniform1f(o.uWidth,(.25+t.thickness*1.5)*u),e.uniform1f(o.uPulseWidth,.6+t.pulseWidth*.9);const re=t.pulseLength*1.2;e.uniform1f(o.uHead,re*(.08+t.pulseBlend*.22)),e.uniform1f(o.uTail,re*(.5+t.pulseBlend*.7)),e.uniform1f(o.uChance,t.pulseDensity),e.uniform1f(o.uSpacing,.4),e.uniform1f(o.uPulseSpeed,t.pulseSpeed*4),e.uniform1f(o.uFlow,b),e.uniform1f(o.uHalo,1.2+t.rimWidth*8),e.uniform1f(o.uGlow,t.glow),e.uniform1f(o.uBrightness,t.brightness),e.uniform1f(o.uVariance,t.colorVariance?1:0),e.uniform1f(o.uBody,t.tunnelOpacity),e.uniform1f(o.uFadeNear,t.fadeNear),e.uniform1f(o.uFadeFar,t.fadeFar),e.uniform3fv(o.uCable,I(t.cableColor,[1,1,1])),e.uniform3fv(o.uPulse,I(t.pulseColor,[1,1,1])),e.uniform3fv(o.uTunnel,I(t.tunnelColor,[1,1,1])),e.uniform3f(o.uSurge,V,ae,.22),e.uniform1f(o.uReveal,1.7-Ie*3.6),e.uniform1f(o.uGrain,t.grain?t.grainIntensity:0),e.uniform1f(o.uSeed,t.variation),e.uniform1f(o.uLight,t.lightMode?1:0),e.uniform1f(o.uOpacity,t.opacity),e.drawArrays(e.TRIANGLES,0,3)},$=t=>{if(R=0,!L||document.hidden)return;const a=m.current,i=C?l((t-C)/1e3,5e-4,.05):1/60;C=t;const u=M?0:1;Y+=i*a.speed*u,_+=i*(a.speed+.2)*u,w.age+=i,a.intro&&!M&&p<1?p=Math.min(1,p+i/_e):(!a.intro||M)&&(p=1);const s=a.mouseInteraction&&d.inside&&!M,b=a.mouseStrength*2.5,g=s?[d.x*b,d.y*b]:[0,0],y=1-Math.exp(-i/.6);h.x+=(g[0]-h.x)*y,h.y+=(g[1]-h.y)*y,N();const V=Math.abs(g[0]-h.x)<5e-4&&Math.abs(g[1]-h.y)<5e-4;u>0||!V||p<1||w.age<2.4?R=requestAnimationFrame($):C=0},A=()=>{!R&&L&&!document.hidden&&(R=requestAnimationFrame($))},U=()=>{const t=m.current,a=Math.max(1,v.clientWidth),i=Math.max(1,v.clientHeight),u=Math.min(t.dpr||window.devicePixelRatio||1,2);x.width=Math.max(1,Math.round(a*u)),x.height=Math.max(1,Math.round(i*u)),N(),A()},K=t=>{const a=v.getBoundingClientRect(),i=t.clientX-a.left,u=t.clientY-a.top;d.inside=i>=0&&u>=0&&i<=a.width&&u<=a.height;const s=Math.min(a.width,a.height)*.5;d.x=(i-a.width/2)/Math.max(1,s),d.y=(a.height/2-u)/Math.max(1,s)},J=t=>{K(t),A()},Q=t=>{K(t),!(!d.inside||!m.current.clickSurge||M)&&(w.age=0,A())},O=t=>{t.pointerType!=="mouse"&&(d.inside=!1)},Z=()=>{d.inside=!1},ee=()=>{C=0,A()},te=new ResizeObserver(U);te.observe(v);const oe=new IntersectionObserver(t=>{L=t.some(a=>a.isIntersecting),L&&(C=0,A())});oe.observe(v),window.addEventListener("pointermove",J,{passive:!0}),window.addEventListener("pointerdown",Q,{passive:!0}),window.addEventListener("pointerup",O,{passive:!0}),window.addEventListener("pointercancel",O,{passive:!0}),document.documentElement.addEventListener("pointerleave",Z),document.addEventListener("visibilitychange",ee),U();let ne=m.current.dpr;return W.current=()=>{const t=m.current;if(t.dpr!==ne){ne=t.dpr,U();return}R||N(),A()},()=>{cancelAnimationFrame(R),W.current=null,te.disconnect(),oe.disconnect(),window.removeEventListener("pointermove",J),window.removeEventListener("pointerdown",Q),window.removeEventListener("pointerup",O),window.removeEventListener("pointercancel",O),document.documentElement.removeEventListener("pointerleave",Z),document.removeEventListener("visibilitychange",ee),e.deleteProgram(F.program),e.deleteBuffer(j),e.deleteVertexArray(D),x.isConnected||e.getExtension("WEBGL_lose_context")?.loseContext()}},[]),k.useEffect(()=>{W.current?.()}),ie.jsx("div",{ref:q,className:`light-tunnel-container${G?` ${G}`:""}`,style:We,...De,children:ie.jsx("canvas",{ref:z,className:"light-tunnel-canvas","aria-hidden":"true"})})};export{ze as default};
