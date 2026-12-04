import{r as M,j as ce}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Ae=24e5,q=4,Te=`#version 300 es
const vec2 corners[3] = vec2[3](vec2(-1.0, -1.0), vec2(3.0, -1.0), vec2(-1.0, 3.0));
void main() {
  gl_Position = vec4(corners[gl_VertexID], 0.0, 1.0);
}`,Ie=`#version 300 es
precision highp float;
uniform vec2 uResolution;
uniform float uPixel;
uniform float uTime;
uniform float uLines;
uniform float uWidth;
uniform float uGlow;
uniform float uBrightness;
uniform float uHighlight;
uniform float uHighlightWidth;
uniform float uWarp;
uniform float uScale;
uniform float uRotation;
uniform vec3 uColor1;
uniform vec3 uColor2;
uniform vec3 uColor3;
uniform float uCycle;
uniform float uEdge;
uniform vec4 uMouse;
uniform vec4 uRipples[${q}];
uniform float uReveal;
uniform float uLight;
uniform float uOpacity;
out vec4 fragColor;

vec2 rotate(vec2 p, float a) {
  float c = cos(a);
  float s = sin(a);
  return vec2(c * p.x - s * p.y, s * p.x + c * p.y);
}

float hash(vec2 p) {
  p = fract(p * vec2(123.34, 456.21));
  p += dot(p, p + 45.32);
  return fract(p.x * p.y);
}

float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = p - i;
  vec2 w = f * f * f * (f * (f * 6.0 - 15.0) + 10.0);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), w.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), w.x), w.y);
}

float smootherstep(float edge0, float edge1, float x) {
  float t = clamp((x - edge0) / (edge1 - edge0), 0.0, 1.0);
  return t * t * t * (t * (t * 6.0 - 15.0) + 10.0);
}

float bend(vec2 p, float t) {
  vec2 q = p * 2.0 / uScale;
  float w = 0.6 * sin(q.x * 0.55 + t * 0.4 + 0.6 * sin(q.y * 0.9 - t * 0.28));
  w += 0.21 * sin(q.x * 1.3 - t * 0.33 + q.y * 0.8 + 1.3);
  w += 0.12 * sin(q.y * 2.3 + q.x * 0.9 - t * 0.37 + 0.4);
  return w * uWarp * uScale * 0.46;
}

float river(vec2 p, float y, float t) {
  float drift = 0.7 * (0.18 * sin(p.x * 1.6 - t * 0.33 + 0.7) + 0.1 * sin(p.x * 3.1 + t * 0.21));
  float center = 0.5 * (0.2 * sin(t * 0.17) + 0.08 * sin(t * 0.29 + 1.3));
  float width = 0.13 * uHighlightWidth;
  float near = (y - center - drift) / width;
  float far = (y + 0.22 * sin(t * 0.13 + 2.0) - drift * 0.6 + 0.3) / (width * 0.55);
  return max(exp(-near * near), exp(-far * far) * 0.7);
}

vec3 palette(float x) {
  x = fract(x) * 3.0;
  if (x < 1.0) return mix(uColor1, uColor2, smoothstep(0.0, 1.0, x));
  if (x < 2.0) return mix(uColor2, uColor3, smoothstep(1.0, 2.0, x));
  return mix(uColor3, uColor1, smoothstep(2.0, 3.0, x));
}

void main() {
  float aspect = uResolution.x / uResolution.y;
  vec2 uv = gl_FragCoord.xy / uResolution;
  vec2 p = rotate((gl_FragCoord.xy - 0.5 * uResolution) / uResolution.y, uRotation);
  float t = uTime;

  vec2 mouse = rotate(uMouse.xy, uRotation);
  vec2 toMouse = p - mouse;
  float lens = exp(-dot(toMouse, toMouse) / (uMouse.w * uMouse.w));
  p.y -= (p.y - mouse.y) * lens * uMouse.z;

  float ring = 0.0;
  for (int i = 0; i < ${q}; i++) {
    vec4 ripple = uRipples[i];
    if (ripple.w <= 0.0) continue;
    float x = (length(p - rotate(ripple.xy, uRotation)) - ripple.z * 0.6) / 0.08;
    float fade = exp(-ripple.z * 1.3) * smoothstep(0.0, 0.12, ripple.z);
    float bump = exp(-x * x);
    p.y -= x * bump * 0.07 * fade;
    ring += bump * fade;
  }

  float w = bend(p, t);
  float y = p.y + w;
  float phi = y * uLines;
  float fw = max(fwidth(phi), 1e-5);
  float crowd = smoothstep(0.18, 0.5, fw);

  float fold = smoothstep(1.3, 2.2, fw * uResolution.y / uLines);
  float shimmer = mix(1.0, smoothstep(0.15, 0.85, noise(vec2(y * 1.6 + t * 0.07, p.x * 0.55 - t * 0.22))), 0.5);
  float lit = max(river(p, y, t), fold * 0.9) * shimmer;
  float light = mix(1.0, 0.07 + 0.93 * lit, uHighlight);
  light += (1.0 - light) * min(lens * step(0.0001, uMouse.z) * 0.9 + ring * 0.6, 1.0);

  float dist = abs(fract(phi + 0.5) - 0.5) / fw;
  float width = uWidth * uPixel * (1.0 + mix(1.5, 0.6, uLight) * lit * uHighlight);
  float cover = clamp(min(dist + width * 0.5, 0.5) - max(dist - width * 0.5, -0.5), 0.0, 1.0);
  cover = mix(cover, min(width * fw, 1.0), crowd);
  float halo = exp(-dist / (2.2 * uPixel)) * (1.0 - crowd) * uGlow;
  float thread = mix(1.0, 0.55 + 0.45 * hash(vec2(floor(phi + 0.5), 7.3)), 0.45 * (1.0 - crowd));

  float span = 0.5 * sqrt(aspect * aspect + 1.0);
  float sweep = -span + (2.0 * span + 0.6) * uReveal;
  float reveal = 1.0 - smoothstep(sweep - 0.6, sweep, p.x);

  float edge = 1.0;
  if (uEdge > 0.0) {
    float ex = min(uv.x, 1.0 - uv.x) * aspect;
    float ey = min(uv.y, 1.0 - uv.y);
    edge = smootherstep(0.0, uEdge * 0.5, ex) * smootherstep(0.0, uEdge * 0.5, ey);
  }

  vec3 tint = palette(y * 0.3 + p.x * 0.2 + uCycle);
  float grain = (fract(52.9829189 * fract(dot(gl_FragCoord.xy, vec2(0.06711056, 0.00583715)))) - 0.5) / 255.0;

  if (uLight > 0.5) {
    float low = min(tint.r, min(tint.g, tint.b));
    float chroma = max(tint.r, max(tint.g, tint.b)) - low;
    vec3 hue = (tint - low) / max(chroma, 1e-3);
    vec3 ink = mix(vec3(0.08), hue * 0.56 + 0.06, smoothstep(0.04, 0.2, chroma));
    float alpha = (cover + halo * 0.35) * thread * light * uBrightness * reveal * edge * 0.78 * uOpacity;
    alpha = clamp(alpha + grain, 0.0, 1.0);
    fragColor = vec4(ink * alpha, alpha);
    return;
  }

  float strength = (cover + halo) * thread * light * uBrightness * reveal * edge;
  vec3 color = clamp(tint * strength * uOpacity, 0.0, 1.0);
  float alpha = max(color.r, max(color.g, color.b));
  color = clamp(color + grain, 0.0, 1.0);
  fragColor = vec4(min(color, vec3(alpha)), alpha);
}`,h=(t,l,a)=>Math.min(a,Math.max(l,t)),D=t=>{const l=String(t||"").trim(),a=/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(l);if(a){const v=a[1].length===3?a[1].replace(/./g,p=>p+p):a[1];return[0,2,4].map(p=>parseInt(v.slice(p,p+2),16)/255)}const r=/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i.exec(l);return r?[r[1],r[2],r[3]].map(v=>h(parseFloat(v)/255,0,1)):[1,1,1]},fe=(t,l,a)=>{const r=t.createShader(l);return r?(t.shaderSource(r,a),t.compileShader(r),t.getShaderParameter(r,t.COMPILE_STATUS)?r:(console.error(t.getShaderInfoLog(r)),t.deleteShader(r),null)):null},_e=t=>{const l=fe(t,t.VERTEX_SHADER,Te),a=fe(t,t.FRAGMENT_SHADER,Ie),r=l&&a?t.createProgram():null;if(!l||!a||!r)return l&&t.deleteShader(l),a&&t.deleteShader(a),null;if(t.attachShader(r,l),t.attachShader(r,a),t.linkProgram(r),t.deleteShader(l),t.deleteShader(a),!t.getProgramParameter(r,t.LINK_STATUS))return console.error(t.getProgramInfoLog(r)),t.deleteProgram(r),null;const v={},p=t.getProgramParameter(r,t.ACTIVE_UNIFORMS);for(let S=0;S<p;S++){const C=t.getActiveUniform(r,S);C&&(v[C.name.replace(/\[0\]$/,"")]=t.getUniformLocation(r,C.name))}return{program:r,uniforms:v}},ze=({color1:t="#ffffff",color2:l="#ffffff",color3:a="#ffffff",colorCycleSpeed:r=1,speed:v=.3,lineCount:p=72,lineWidth:S=1.3,glow:C=.6,brightness:ue=1,highlight:he=1,highlightWidth:me=1,warpIntensity:pe=1,warpScale:de=1,rotation:ge=-33,edgeFade:ve=0,enableMouseInteraction:xe=!0,mouseInfluence:we=2,clickRipple:ye=!0,intro:Re=!0,lightMode:Ee=!1,opacity:Me=1,maxDevicePixelRatio:Le=2,className:U="",style:be})=>{const X=M.useRef(null),N=M.useRef(null),z=M.useRef(null),[$,Se]=M.useState(0),j={color1:D(t),color2:D(l),color3:D(a),cycleSpeed:r,speed:Math.max(0,v),lines:h(p,2,400),width:h(S,.25,12),glow:Math.max(0,C),brightness:Math.max(0,ue),highlight:h(he,0,1),highlightWidth:h(me,.2,5),warp:h(pe,0,3),scale:h(de,.2,4),rotation:ge*Math.PI/180,edge:h(ve,0,1),mouse:xe,influence:h(we,0,3),clickRipple:ye,intro:Re,light:Ee,opacity:h(Me,0,1),maxRatio:h(Le,.5,3)},P=M.useRef(j);return P.current=j,M.useEffect(()=>{z.current?.()}),M.useEffect(()=>{const A=X.current,f=N.current;if(!A||!f)return;const o=f.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"high-performance"}),_=o?_e(o):null;if(!o||!_)return;const T=window.matchMedia("(prefers-reduced-motion: reduce)").matches,Y=o.createVertexArray(),x={width:1,height:1,ratio:1},w={x:0,y:0,inside:!1},s={x:0,y:0,presence:0,ready:!1},d=[],L=new Float32Array(q*4);let K=Math.random()*60,J=0,I=P.current.intro&&!T&&$===0?0:1,y=0,F=0,H=!0,O=document.visibilityState!=="hidden",V=!1,k=!1;const Ce=()=>{const i=P.current,e=A.getBoundingClientRect(),c=Math.max(1,e.width),m=Math.max(1,e.height),R=Math.min(window.devicePixelRatio||1,i.maxRatio,Math.sqrt(Ae/(c*m))),b=Math.max(1,Math.round(c*R)),n=Math.max(1,Math.round(m*R));(f.width!==b||f.height!==n)&&(f.width=b,f.height=n),x.width=c,x.height=m,x.ratio=b/c},G=()=>{k=!0,g()},Q=(i,e)=>[(i-x.width/2)/x.height,(x.height/2-e)/x.height],Z=i=>{if(y=0,k&&(k=!1,Ce()),V)return;const e=P.current,c=h((i-F)/1e3||0,0,.05);F=Math.max(F,i),K+=c*e.speed*2.5*(T?.25:1),J+=c*e.speed*e.cycleSpeed*.05,I<1&&(I=Math.min(1,I+c/1.8));const m=e.mouse&&w.inside&&!T;if(m){const[u,E]=Q(w.x,w.y);s.ready||(s.x=u,s.y=E,s.ready=!0);const le=1-Math.exp(-c*10);s.x+=(u-s.x)*le,s.y+=(E-s.y)*le}const R=m?1:0;s.presence+=(R-s.presence)*(1-Math.exp(-c*5)),s.presence<.002&&!m&&(s.ready=!1);for(let u=d.length-1;u>=0;u--)d[u].age+=c,d[u].age>2.6&&d.splice(u,1);L.fill(0),d.forEach((u,E)=>{L[E*4]=u.x,L[E*4+1]=u.y,L[E*4+2]=u.age,L[E*4+3]=1});const b=1-Math.pow(1-I,3);o.viewport(0,0,f.width,f.height),o.useProgram(_.program),o.bindVertexArray(Y);const n=_.uniforms;o.uniform2f(n.uResolution,f.width,f.height),o.uniform1f(n.uPixel,x.ratio),o.uniform1f(n.uTime,K),o.uniform1f(n.uLines,e.lines),o.uniform1f(n.uWidth,e.width),o.uniform1f(n.uGlow,e.glow),o.uniform1f(n.uBrightness,e.brightness),o.uniform1f(n.uHighlight,e.highlight),o.uniform1f(n.uHighlightWidth,e.highlightWidth),o.uniform1f(n.uWarp,e.warp*(.25+.75*b)),o.uniform1f(n.uScale,e.scale),o.uniform1f(n.uRotation,e.rotation),o.uniform3f(n.uColor1,e.color1[0],e.color1[1],e.color1[2]),o.uniform3f(n.uColor2,e.color2[0],e.color2[1],e.color2[2]),o.uniform3f(n.uColor3,e.color3[0],e.color3[1],e.color3[2]),o.uniform1f(n.uCycle,J),o.uniform1f(n.uEdge,e.edge),o.uniform4f(n.uMouse,s.x,s.y,s.presence*e.influence*.16,.2),o.uniform4fv(n.uRipples,L),o.uniform1f(n.uReveal,b),o.uniform1f(n.uLight,e.light?1:0),o.uniform1f(n.uOpacity,e.opacity),o.drawArrays(o.TRIANGLES,0,3);const Pe=Math.abs(R-s.presence)>.002;(e.speed>0&&!T||I<1||Pe||d.length>0||m)&&H&&O&&(y=requestAnimationFrame(Z))},g=()=>{y||V||!H||!O||(F=performance.now(),y=requestAnimationFrame(Z))};z.current=()=>{G(),g()};const ee=i=>{const e=A.getBoundingClientRect();return{x:i.clientX-e.left,y:i.clientY-e.top,inside:i.clientX>=e.left&&i.clientX<=e.right&&i.clientY>=e.top&&i.clientY<=e.bottom}},te=i=>{const e=ee(i);w.x=e.x,w.y=e.y,w.inside=e.inside,g()},oe=i=>{const e=P.current,c=ee(i);if(!c.inside||!e.clickRipple||T)return;const[m,R]=Q(c.x,c.y);d.push({x:m,y:R,age:0}),d.length>q&&d.shift(),g()},B=()=>{w.inside=!1,g()},W=i=>{i.pointerType!=="mouse"&&B()};window.addEventListener("pointermove",te,{passive:!0}),window.addEventListener("pointerdown",oe,{passive:!0}),window.addEventListener("pointerup",W,{passive:!0}),window.addEventListener("pointercancel",W,{passive:!0}),document.documentElement.addEventListener("pointerleave",B);const re=i=>{i.preventDefault(),V=!0,cancelAnimationFrame(y),y=0},ie=()=>Se(i=>i+1);f.addEventListener("webglcontextlost",re),f.addEventListener("webglcontextrestored",ie);const ne=new ResizeObserver(()=>{G(),g()});ne.observe(A);const ae=new IntersectionObserver(i=>{H=i.some(e=>e.isIntersecting),g()});ae.observe(A);const se=()=>{O=document.visibilityState!=="hidden",g()};return document.addEventListener("visibilitychange",se),G(),g(),()=>{cancelAnimationFrame(y),z.current=null,ne.disconnect(),ae.disconnect(),window.removeEventListener("pointermove",te),window.removeEventListener("pointerdown",oe),window.removeEventListener("pointerup",W),window.removeEventListener("pointercancel",W),document.documentElement.removeEventListener("pointerleave",B),document.removeEventListener("visibilitychange",se),f.removeEventListener("webglcontextlost",re),f.removeEventListener("webglcontextrestored",ie),o.isContextLost()||(o.deleteVertexArray(Y),o.deleteProgram(_.program))}},[$]),ce.jsx("div",{ref:X,className:`line-waves${U?` ${U}`:""}`,style:be,children:ce.jsx("canvas",{ref:N,className:"line-waves__canvas","aria-hidden":"true"})})};export{ze as default};
