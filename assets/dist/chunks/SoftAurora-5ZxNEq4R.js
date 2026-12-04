import{r as y,j as se}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const q=4,Ce=`#version 300 es
const vec2 corners[3] = vec2[3](vec2(-1.0, -1.0), vec2(3.0, -1.0), vec2(-1.0, 3.0));
void main() {
  gl_Position = vec4(corners[gl_VertexID], 0.0, 1.0);
}`,Pe=`#version 300 es
precision highp float;
uniform vec2 uResolution;
uniform float uFlow;
uniform float uHue;
uniform float uScale;
uniform float uBrightness;
uniform vec3 uColor1;
uniform vec3 uColor2;
uniform float uNoiseFreq;
uniform float uNoiseAmp;
uniform float uBandHeight;
uniform float uBandSpread;
uniform float uOctaveDecay;
uniform float uLayerOffset;
uniform vec2 uShift;
uniform vec4 uCursor;
uniform vec4 uPulses[${q}];
uniform float uSpectrum;
uniform float uTilt;
uniform vec3 uIntro;
uniform float uLightMode;
uniform float uOpacity;
out vec4 fragColor;

#define TAU 6.28318

vec3 gradientHash(vec3 p) {
  p = vec3(
    dot(p, vec3(127.1, 311.7, 234.6)),
    dot(p, vec3(269.5, 183.3, 198.3)),
    dot(p, vec3(169.5, 283.3, 156.9))
  );
  vec3 h = fract(sin(p) * 43758.5453123);
  float phi = acos(2.0 * h.x - 1.0);
  float theta = TAU * h.y;
  return vec3(cos(theta) * sin(phi), sin(theta) * cos(phi), cos(phi));
}

float quinticSmooth(float t) {
  float t2 = t * t;
  float t3 = t * t2;
  return 6.0 * t3 * t2 - 15.0 * t2 * t2 + 10.0 * t3;
}

vec3 cosineGradient(float t, vec3 a, vec3 b, vec3 c, vec3 d) {
  return a + b * cos(TAU * (c * t + d));
}

float perlin3D(float amplitude, float frequency, float px, float py, float pz) {
  float x = px * frequency;
  float y = py * frequency;

  float fx = floor(x);
  float fy = floor(y);
  float fz = floor(pz);
  float cx = ceil(x);
  float cy = ceil(y);
  float cz = ceil(pz);

  vec3 g000 = gradientHash(vec3(fx, fy, fz));
  vec3 g100 = gradientHash(vec3(cx, fy, fz));
  vec3 g010 = gradientHash(vec3(fx, cy, fz));
  vec3 g110 = gradientHash(vec3(cx, cy, fz));
  vec3 g001 = gradientHash(vec3(fx, fy, cz));
  vec3 g101 = gradientHash(vec3(cx, fy, cz));
  vec3 g011 = gradientHash(vec3(fx, cy, cz));
  vec3 g111 = gradientHash(vec3(cx, cy, cz));

  float d000 = dot(g000, vec3(x - fx, y - fy, pz - fz));
  float d100 = dot(g100, vec3(x - cx, y - fy, pz - fz));
  float d010 = dot(g010, vec3(x - fx, y - cy, pz - fz));
  float d110 = dot(g110, vec3(x - cx, y - cy, pz - fz));
  float d001 = dot(g001, vec3(x - fx, y - fy, pz - cz));
  float d101 = dot(g101, vec3(x - cx, y - fy, pz - cz));
  float d011 = dot(g011, vec3(x - fx, y - cy, pz - cz));
  float d111 = dot(g111, vec3(x - cx, y - cy, pz - cz));

  float sx = quinticSmooth(x - fx);
  float sy = quinticSmooth(y - fy);
  float sz = quinticSmooth(pz - fz);

  float lx00 = mix(d000, d100, sx);
  float lx10 = mix(d010, d110, sx);
  float lx01 = mix(d001, d101, sx);
  float lx11 = mix(d011, d111, sx);

  float ly0 = mix(lx00, lx10, sy);
  float ly1 = mix(lx01, lx11, sy);

  return amplitude * mix(ly0, ly1, sz);
}

float auroraGlow(float t, vec2 uv, float bend) {
  float noiseVal = 0.0;
  float freq = uNoiseFreq;
  float amp = uNoiseAmp;
  vec2 samplePos = uv * uScale;

  for (float i = 0.0; i < 3.0; i += 1.0) {
    noiseVal += perlin3D(amp, freq, samplePos.x, samplePos.y, t);
    amp *= uOctaveDecay;
    freq *= 2.0;
  }

  float yBand = uv.y * 10.0 - (uBandHeight + bend) * 10.0;
  return 0.3 * max(exp(uBandSpread * (1.0 - 1.1 * uIntro.y * abs(noiseVal * uIntro.z + yBand))), 0.0);
}

vec2 turn(vec2 p, vec2 center) {
  float c = cos(uTilt);
  float s = sin(uTilt);
  vec2 d = p - center;
  return center + vec2(c * d.x - s * d.y, s * d.x + c * d.y);
}

void main() {
  vec2 uv = gl_FragCoord.xy / uResolution.xy;
  vec2 center = vec2(0.5 * uResolution.x / uResolution.y, 0.5);
  vec2 screen = turn(gl_FragCoord.xy / uResolution.y, center);
  vec2 cursor = turn(uCursor.xy, center);
  vec2 field = screen + uShift;
  float t = 0.4 * uFlow;

  float reach = exp(-pow((screen.x - cursor.x) / 0.32, 2.0)) * uCursor.z;
  float gap = cursor.y + uShift.y - uBandHeight;
  float near = exp(-gap * gap / 0.16);
  float bend = reach * gap * near * 0.55;

  float pulse = 0.0;
  for (int i = 0; i < ${q}; i++) {
    vec4 wave = uPulses[i];
    if (wave.z <= 0.0) continue;
    float x = (abs(screen.x - turn(wave.xy, center).x) - wave.w * 0.55) / (0.1 + wave.w * 0.06);
    pulse += wave.z * exp(-x * x);
  }
  float boost = (1.0 + reach * near * 0.25 + pulse * 0.65) * uIntro.x;

  float glow1 = auroraGlow(t, field, bend) * boost;
  float glow2 = auroraGlow(t + uLayerOffset, field, bend) * boost;
  vec3 gradient1 = mix(vec3(1.0), cosineGradient(uv.x + uHue * 0.2, vec3(0.5), vec3(0.5), vec3(1.0), vec3(0.3, 0.20, 0.20)), uSpectrum);
  vec3 gradient2 = mix(vec3(1.0), cosineGradient(uv.x + uHue * 0.1, vec3(0.5), vec3(0.5), vec3(2.0, 1.0, 0.0), vec3(0.5, 0.20, 0.25)), uSpectrum);

  vec3 col = 0.99 * glow1 * gradient1 * uColor1;
  col += 0.99 * glow2 * gradient2 * uColor2;
  col *= uBrightness;

  float grain = (fract(52.9829189 * fract(dot(gl_FragCoord.xy, vec2(0.06711056, 0.00583715)))) - 0.5) / 255.0;
  if (uLightMode > 0.5) {
    float energy = max(col.r, max(col.g, col.b));
    vec3 hue = clamp(col / max(energy, 1e-4), 0.0, 1.0);
    vec3 average = (glow1 * uColor1 + glow2 * uColor2) / max(glow1 + glow2, 1e-4);
    float top = max(average.r, max(average.g, average.b));
    float spread = top - min(average.r, min(average.g, average.b));
    float core = smoothstep(0.55, 1.6, energy);
    float depth = 1.25 + 0.45 * core;
    vec3 tint = mix(average * 0.82, pow(average / max(top, 1e-4), vec3(depth + 0.6)), smoothstep(0.04, 0.2, spread));
    float vivid = smoothstep(0.12, 0.55, 1.0 - min(hue.r, min(hue.g, hue.b))) * smoothstep(0.04, 0.2, spread);
    vec3 ink = mix(tint, pow(hue, vec3(depth)), vivid) * mix(0.93, 0.8, core);
    float density = 0.88 * (1.0 - exp(-1.9 * pow(energy, 1.7)));
    density = clamp(density * uOpacity + grain, 0.0, 1.0);
    fragColor = vec4(ink * density, density);
  } else {
    float alpha = clamp(length(col), 0.0, 1.0);
    vec3 color = clamp(col, 0.0, 1.0);
    fragColor = vec4(clamp(color * alpha + grain, 0.0, alpha) * uOpacity, alpha * uOpacity);
  }
}`,w=(t,a,c)=>Math.min(c,Math.max(a,t)),le=t=>{const a=String(t||"").trim(),c=/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(a);if(c){const x=c[1].length===3?c[1].replace(/./g,m=>m+m):c[1];return[0,2,4].map(m=>parseInt(x.slice(m,m+2),16)/255)}const r=/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i.exec(a);return r?[r[1],r[2],r[3]].map(x=>w(parseFloat(x)/255,0,1)):null},fe=(t,a,c)=>{const r=t.createShader(a);return r?(t.shaderSource(r,c),t.compileShader(r),t.getShaderParameter(r,t.COMPILE_STATUS)?r:(console.error(t.getShaderInfoLog(r)),t.deleteShader(r),null)):null},Fe=t=>{const a=fe(t,t.VERTEX_SHADER,Ce),c=fe(t,t.FRAGMENT_SHADER,Pe),r=a&&c?t.createProgram():null;if(!a||!c||!r)return a&&t.deleteShader(a),c&&t.deleteShader(c),null;if(t.attachShader(r,a),t.attachShader(r,c),t.linkProgram(r),t.deleteShader(a),t.deleteShader(c),!t.getProgramParameter(r,t.LINK_STATUS))return console.error(t.getProgramInfoLog(r)),t.deleteProgram(r),null;const x={},m=t.getProgramParameter(r,t.ACTIVE_UNIFORMS);for(let E=0;E<m;E++){const L=t.getActiveUniform(r,E);L&&(x[L.name.replace(/\[0\]$/,"")]=t.getUniformLocation(r,L.name))}return{program:r,uniforms:x}},k=t=>{const a=w(t,0,1);return a*a*a*(a*(a*6-15)+10)},qe=({speed:t=.6,scale:a=1.5,brightness:c=1,color1:r="#f7f7f7",color2:x="#e100ff",noiseFrequency:m=2.5,noiseAmplitude:E=1,bandHeight:L=.5,bandSpread:ue=1,octaveDecay:de=.1,layerOffset:me=0,colorSpeed:pe=1,spectrum:ve=1,tilt:he=0,enableMouseInteraction:xe=!0,mouseInfluence:ge=.25,clickPulse:ye=!0,intro:we=!0,lightMode:Se=!1,opacity:be=1,className:X="",style:ze})=>{const $=y.useRef(null),j=y.useRef(null),I=y.useRef(null),[Y,Me]=y.useState(0),K={speed:Math.max(0,t),scale:Math.max(.01,a),brightness:Math.max(0,c),color1:le(r)||[.969,.969,.969],color2:le(x)||[.882,0,1],noiseFrequency:Math.max(.01,m),noiseAmplitude:Math.max(0,E),bandHeight:L,bandSpread:Math.max(0,ue),octaveDecay:Math.max(0,de),layerOffset:me,colorSpeed:pe,spectrum:w(ve,0,1),tilt:w(he,-90,90)*Math.PI/180,mouse:xe,influence:Math.max(0,ge),clickPulse:ye,intro:we,light:Se,opacity:w(be,0,1)},R=y.useRef(K);return R.current=K,y.useEffect(()=>{I.current?.()}),y.useEffect(()=>{const A=$.current,s=j.current;if(!A||!s)return;const o=s.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"high-performance"}),F=o?Fe(o):null;if(!o||!F)return;const B=window.matchMedia("(prefers-reduced-motion: reduce)").matches,W=o.createVertexArray(),S={width:1,height:1},p={x:.5,y:.5,inside:!1},l={x:.5,y:.5,presence:0},v=[],b=new Float32Array(q*4);let J=0,Q=0,z=R.current.intro&&!B&&Y===0?0:1,g=0,H=0,_=!0,D=document.visibilityState!=="hidden",N=!1,V=!1;const Ee=()=>{const n=R.current,e=A.getBoundingClientRect(),f=Math.max(1,e.width),C=Math.max(1,e.height),d=w(.35+.04*n.noiseFrequency*n.scale,.5,1),P=Math.max(1,Math.round(f*d)),M=Math.max(1,Math.round(C*d));(s.width!==P||s.height!==M)&&(s.width=P,s.height=M),S.width=f,S.height=C},U=()=>{V=!0,h()},Z=n=>{if(g=0,V&&(V=!1,Ee()),N)return;const e=R.current,f=w((n-H)/1e3||0,0,.05);H=Math.max(H,n);const C=B?.35:1;J+=f*e.speed*C,Q+=f*e.speed*e.colorSpeed*C,z<1&&(z=Math.min(1,z+f/2));const d=e.mouse&&p.inside,P=1-Math.exp(-f/.325);l.x+=((d?p.x:.5)-l.x)*P,l.y+=((d?p.y:.5)-l.y)*P,l.presence+=((d?1:0)-l.presence)*(1-Math.exp(-f/(d?.45:.8)));for(let u=v.length-1;u>=0;u--)v[u].age+=f,v[u].age>=2.6&&v.splice(u,1);b.fill(0),v.forEach((u,T)=>{b[T*4]=u.x,b[T*4+1]=u.y,b[T*4+2]=k(u.age/.18)*(1-k((u.age-.18)/2.42)),b[T*4+3]=u.age});const M=1-Math.pow(1-z,3),Le=S.width/S.height,Re=Math.min(1,e.influence*4)*l.presence;o.viewport(0,0,s.width,s.height),o.clearColor(0,0,0,0),o.clear(o.COLOR_BUFFER_BIT),o.useProgram(F.program),o.bindVertexArray(W);const i=F.uniforms;o.uniform2f(i.uResolution,s.width,s.height),o.uniform1f(i.uFlow,J),o.uniform1f(i.uHue,Q),o.uniform1f(i.uScale,e.scale),o.uniform1f(i.uBrightness,e.brightness),o.uniform3f(i.uColor1,e.color1[0],e.color1[1],e.color1[2]),o.uniform3f(i.uColor2,e.color2[0],e.color2[1],e.color2[2]),o.uniform1f(i.uNoiseFreq,e.noiseFrequency),o.uniform1f(i.uNoiseAmp,e.noiseAmplitude),o.uniform1f(i.uBandHeight,e.bandHeight),o.uniform1f(i.uBandSpread,e.bandSpread),o.uniform1f(i.uOctaveDecay,e.octaveDecay),o.uniform1f(i.uLayerOffset,e.layerOffset),o.uniform2f(i.uShift,(l.x-.5)*e.influence*(e.mouse?1:0),(l.y-.5)*e.influence*(e.mouse?1:0)),o.uniform4f(i.uCursor,l.x*Le,l.y,Re,0),o.uniform4fv(i.uPulses,b),o.uniform1f(i.uSpectrum,e.spectrum),o.uniform1f(i.uTilt,e.tilt),o.uniform3f(i.uIntro,k(z/.7),1+3*(1-M)*(1-M),.25+.75*M),o.uniform1f(i.uLightMode,e.light?1:0),o.uniform1f(i.uOpacity,e.opacity),o.drawArrays(o.TRIANGLES,0,3);const Ae=Math.abs(l.x-(d?p.x:.5))>1e-4||Math.abs(l.y-(d?p.y:.5))>1e-4||Math.abs((d?1:0)-l.presence)>.001||v.length>0;(e.speed>0||z<1||Ae)&&_&&D&&(g=requestAnimationFrame(Z))},h=()=>{g||N||!_||!D||(H=performance.now(),g=requestAnimationFrame(Z))};I.current=()=>{U(),h()};const ee=n=>{const e=A.getBoundingClientRect();return{x:(n.clientX-e.left)/Math.max(1,e.width),y:1-(n.clientY-e.top)/Math.max(1,e.height),inside:n.clientX>=e.left&&n.clientX<=e.right&&n.clientY>=e.top&&n.clientY<=e.bottom}},te=n=>{const e=ee(n);p.x=e.x,p.y=e.y,p.inside=e.inside,h()},oe=n=>{const e=R.current,f=ee(n);!f.inside||!e.clickPulse||B||(v.push({x:f.x*(S.width/S.height),y:f.y,age:0}),v.length>q&&v.shift(),h())},G=()=>{p.inside=!1,h()},O=n=>{n.pointerType!=="mouse"&&G()};window.addEventListener("pointermove",te,{passive:!0}),window.addEventListener("pointerdown",oe,{passive:!0}),window.addEventListener("pointerup",O,{passive:!0}),window.addEventListener("pointercancel",O,{passive:!0}),document.documentElement.addEventListener("pointerleave",G);const re=n=>{n.preventDefault(),N=!0,cancelAnimationFrame(g),g=0},ne=()=>Me(n=>n+1);s.addEventListener("webglcontextlost",re),s.addEventListener("webglcontextrestored",ne);const ae=new ResizeObserver(()=>{U(),h()});ae.observe(A);const ie=new IntersectionObserver(n=>{_=n.some(e=>e.isIntersecting),h()});ie.observe(A);const ce=()=>{D=document.visibilityState!=="hidden",h()};return document.addEventListener("visibilitychange",ce),U(),h(),()=>{cancelAnimationFrame(g),I.current=null,ae.disconnect(),ie.disconnect(),window.removeEventListener("pointermove",te),window.removeEventListener("pointerdown",oe),window.removeEventListener("pointerup",O),window.removeEventListener("pointercancel",O),document.documentElement.removeEventListener("pointerleave",G),document.removeEventListener("visibilitychange",ce),s.removeEventListener("webglcontextlost",re),s.removeEventListener("webglcontextrestored",ne),o.isContextLost()||(o.deleteVertexArray(W),o.deleteProgram(F.program))}},[Y]),se.jsx("div",{ref:$,className:`soft-aurora${X?` ${X}`:""}`,style:ze,children:se.jsx("canvas",{ref:j,className:"soft-aurora__canvas","aria-hidden":"true"})})};export{qe as default};
