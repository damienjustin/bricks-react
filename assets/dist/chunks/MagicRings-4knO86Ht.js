import{r as D,j as xt}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const Tt=12,bt=3,ve=Tt+bt,J=128,Vt=`
const vec2 corners[3] = vec2[3](vec2(-1.0, -1.0), vec2(3.0, -1.0), vec2(-1.0, 3.0));
void main() {
  gl_Position = vec4(corners[gl_VertexID], 0.0, 1.0);
}`,Wt=`
layout(location = 0) in vec2 aSegment;
uniform mat3 uForward;
uniform vec2 uResolution;
uniform float uUnit;
uniform vec2 uCenter;
uniform vec4 uShape[SLOTS];
uniform vec4 uFrame[SLOTS];
uniform float uReach;
uniform float uSplit;
flat out int vSlot;
out vec2 vPlane;
void main() {
  vec4 shape = uShape[gl_InstanceID];
  vec2 origin = uCenter + uFrame[gl_InstanceID].xy;
  float angle = aSegment.x * 6.2831853;
  vec2 direction = vec2(cos(angle), sin(angle));
  vec3 inner = uForward * vec3(origin + direction * shape.x, 1.0);
  vec3 outer = uForward * vec3(origin + direction * (shape.x + 0.01), 1.0);
  float pixels = length(outer.xy / outer.z - inner.xy / inner.z) * 100.0 * uUnit;
  float band = uReach / max(pixels, 1e-3) + uSplit * shape.x;
  vec2 plane = origin + direction * max(shape.x + aSegment.y * band, 0.0);
  vec3 screen = uForward * vec3(plane, 1.0);
  gl_Position = vec4(screen.xy * (2.0 * uUnit / uResolution), 0.0, screen.z);
  vPlane = plane;
  vSlot = gl_InstanceID;
}`,jt=`
uniform vec2 uResolution;
uniform vec2 uScale;
uniform float uUnit;
uniform mat3 uInverse;
uniform vec2 uCenter;
uniform int uCount;
uniform vec4 uShape[SLOTS];
uniform vec4 uFrame[SLOTS];
uniform vec4 uTint[SLOTS];
uniform vec4 uHover;
uniform vec2 uBounds;
uniform float uSplit;
uniform float uOpacity;

out vec4 fragColor;

float hash(vec2 p) {
  vec3 q = fract(vec3(p.xyx) * 0.1031);
  q += dot(q, q.yzx + 33.33);
  return fract((q.x + q.y) * q.z);
}

float angleOf(vec2 v) {
  vec2 a = abs(v);
  float t = min(a.x, a.y) / max(max(a.x, a.y), 1e-6);
  float r = t * (0.5 + 0.1738 * (1.0 - t));
  return a.y > a.x ? 1.0 - r : r;
}

float nearness(vec2 plane) {
  vec2 offset = plane - uHover.xy;
  return uHover.z * exp(-dot(offset, offset) * uHover.w);
}

vec3 prismOf(vec3 tint) {
  return mix(tint, vec3(dot(tint, vec3(0.3333))), 0.65) * 0.85;
}

vec4 toneMap(vec3 light) {
  float peak = max(max(light.r, light.g), light.b);
  if (peak <= 0.0) return vec4(0.0);
  float level = 1.0 - exp(-peak);
  vec3 color = mix(light * (level / peak), vec3(level), smoothstep(1.4, 3.6, peak) * 0.4);
  return vec4(color, level);
}
`,qt=`
uniform vec4 uHalo;
uniform vec3 uRange;

float haloOf(float d) {
  float fall = exp(-d * uHalo.y);
  float tight = fall * fall;
  tight *= tight;
  float window = clamp(1.0 - (d - uRange.x) * uRange.y, 0.0, 1.0);
  return (uHalo.z * tight + uHalo.w * fall) * window * window;
}

void main() {
  vec3 projected = uInverse * vec3((gl_FragCoord.xy * uScale - 0.5 * uResolution) / uUnit, 1.0);
  vec2 plane = projected.xy / projected.z;
  vec2 base = plane - uCenter;
  float reach = length(base);
  if (projected.z <= 0.0 || reach < uBounds.x || reach > uBounds.y) {
    fragColor = vec4(0.0);
    return;
  }
  float boost = 1.0 + 1.6 * nearness(plane);
  float limit = uRange.z + uSplit;
  vec3 light = vec3(0.0);
  float alpha = 0.0;

  for (int i = 0; i < SLOTS; i++) {
    if (i >= uCount) break;
    vec4 shape = uShape[i];
    vec4 frame = uFrame[i];
    vec2 w = base - frame.xy;
    float len = length(w);
    float d = abs(len - shape.x);
    if (d > limit) continue;
    float a = angleOf(vec2(dot(w, frame.zw), frame.z * w.y - frame.w * w.x));
    if (a > shape.w) continue;
    float energy = shape.y * max(exp(-shape.z * a * a * a) - 0.002, 0.0) * boost;
    vec3 tint = uTint[i].rgb;
#ifdef PRISM
    float offset = uSplit * shape.x;
    vec3 halo = vec3(haloOf(abs(len - shape.x - offset)), haloOf(d), haloOf(abs(len - shape.x + offset)));
#else
    vec3 halo = vec3(haloOf(d));
#endif
#ifdef LIGHT
    float layer = clamp(energy * dot(halo, vec3(0.3333)), 0.0, 1.0);
    light = tint * layer + light * (1.0 - layer);
    alpha = layer + alpha * (1.0 - layer);
#else
#ifdef PRISM
    tint = prismOf(tint);
#endif
    light += tint * energy * halo;
#endif
  }
#ifdef LIGHT
  fragColor = vec4(light, alpha);
#elif defined(PACKED)
  fragColor = vec4(1.0 - exp(-light), 1.0);
#else
  fragColor = vec4(light, 1.0);
#endif
}`,Yt=`
uniform sampler2D uGlow;
uniform float uGrain;
uniform float uTime;

void main() {
  vec4 glow = texture(uGlow, gl_FragCoord.xy / uResolution);
  float grain = 1.0;
  if (uGrain > 0.0) grain += uGrain * (hash(gl_FragCoord.xy + fract(uTime * 7.31) * 413.0) - 0.5) * 1.8;
  float dither = (hash(gl_FragCoord.xy) - 0.5) / 255.0;
#ifdef LIGHT
  float alpha = clamp(glow.a * grain, 0.0, 1.0);
  if (alpha <= 0.0) {
    fragColor = vec4(0.0);
    return;
  }
  vec3 ink = glow.rgb * grain;
  alpha = clamp(alpha + dither, 0.0, 1.0);
  fragColor = vec4(min(ink, vec3(alpha)), alpha) * uOpacity;
#else
#ifdef PACKED
  vec3 light = -log(1.0 - min(glow.rgb, vec3(0.9995))) * grain;
#else
  vec3 light = glow.rgb * grain;
#endif
  vec4 color = toneMap(light);
  if (color.a <= 0.0) {
    fragColor = vec4(0.0);
    return;
  }
  float alpha = clamp(color.a + dither, 0.0, 1.0);
  fragColor = vec4(min(color.rgb, vec3(alpha)), alpha) * uOpacity;
#endif
}`,$t=`
flat in int vSlot;
in vec2 vPlane;
uniform float uWidth;

float coverage(float pixels, float halfWidth) {
  return clamp(max(halfWidth, 0.5) - pixels + 0.5, 0.0, 1.0) * min(halfWidth * 2.0, 1.0);
}

void main() {
  vec4 shape = uShape[vSlot];
  vec4 frame = uFrame[vSlot];
  vec4 tint = uTint[vSlot];
  vec2 w = vPlane - uCenter - frame.xy;
  float len = length(w);
  float stretch = 1.0 / max(length(vec2(dFdx(len), dFdy(len))), 1e-6);
  float a = angleOf(vec2(dot(w, frame.zw), frame.z * w.y - frame.w * w.x));
  float near = nearness(vPlane);
  float energy = shape.y * max(exp(-shape.z * a * a * a) - 0.002, 0.0) * (1.0 + 1.6 * near) * step(a, shape.w);
  float halfWidth = uWidth * (1.0 + 0.45 * near) * max(1.0 - a, 0.5) * tint.w;
  float pixels = abs(len - shape.x) * stretch;
#ifdef PRISM
  float offset = uSplit * shape.x;
  vec3 core = vec3(
    coverage(abs(len - shape.x - offset) * stretch, halfWidth),
    coverage(pixels, halfWidth),
    coverage(abs(len - shape.x + offset) * stretch, halfWidth)
  );
#else
  vec3 core = vec3(coverage(pixels, halfWidth));
#endif
#ifdef LIGHT
  float hot = core.g * clamp(1.0 - pixels / max(halfWidth * 0.35, 0.3), 0.0, 1.0);
  float layer = energy * max(max(core.r, core.g), core.b);
  if (layer <= 0.0) discard;
#ifdef PRISM
  vec3 color = clamp(1.0 - (1.0 - tint.rgb) * core * 1.4, 0.0, 1.0);
#else
  vec3 color = tint.rgb;
#endif
  color = mix(color, vec3(1.0), hot * 0.7);
  fragColor = vec4(color * layer, layer) * uOpacity;
#else
#ifdef PRISM
  vec4 color = toneMap(prismOf(tint.rgb) * energy * core * 1.7);
#else
  vec4 color = toneMap(tint.rgb * energy * core * 1.7);
#endif
  if (color.a <= 0.0) discard;
  fragColor = color * uOpacity;
#endif
}`,wt=(n,s)=>["#version 300 es","precision highp float;",`#define SLOTS ${ve}`,...s.map(i=>`#define ${i}`),n].join(`
`),Kt={glow:qt,compose:Yt,line:$t},Jt=["glow","compose","line"],Qt=["pulse","ripple","breathe"],k=3.45,Et=.5,St=2.6,pe=1.1,Rt=.9,A=(n,s,i)=>Math.min(i,Math.max(s,n)),W=(n,s,i)=>{const r=A((i-n)/(s-n),0,1);return r*r*(3-2*r)},Zt=n=>Math.min(W(0,.7,n),1-W(.5,3.25,n)),Mt=n=>n<=.04045?n/12.92:Math.pow((n+.055)/1.055,2.4),Ce=n=>{const s=String(n||"").trim(),i=/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(s);if(i){const l=i[1].length===3?i[1].replace(/./g,f=>f+f):i[1];return[0,2,4].map(f=>parseInt(l.slice(f,f+2),16)/255)}const r=/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i.exec(s);if(r)return[r[1],r[2],r[3]].map(l=>A(parseFloat(l)/255,0,1));if(typeof document<"u"){const l=document.createElement("canvas").getContext("2d");if(l){l.fillStyle="#000000",l.fillStyle=s;const f=String(l.fillStyle);if(f!=="#000000"||/^(#0{3}|#0{6}|black)$/i.test(s))return Ce(f)}}return[.66,.33,.97]},yt=(n,s,i)=>{const r=n.createShader(s);return r?(n.shaderSource(r,i),n.compileShader(r),r):null},en=(n,s,i)=>{const r=yt(n,n.VERTEX_SHADER,s),l=yt(n,n.FRAGMENT_SHADER,i),f=r&&l?n.createProgram():null;return!r||!l||!f?(r&&n.deleteShader(r),l&&n.deleteShader(l),null):(n.attachShader(f,r),n.attachShader(f,l),n.linkProgram(f),{program:f,vertex:r,fragment:l})},tn=(n,s)=>{const{program:i,vertex:r,fragment:l}=s,f=n.getProgramParameter(i,n.LINK_STATUS);if(!f&&!n.isContextLost()){const x=[r,l].filter(E=>!n.getShaderParameter(E,n.COMPILE_STATUS));x.length?x.forEach(E=>console.error(n.getShaderInfoLog(E))):console.error(n.getProgramInfoLog(i))}if(n.deleteShader(r),n.deleteShader(l),!f)return n.deleteProgram(i),null;const b={},F=n.getProgramParameter(i,n.ACTIVE_UNIFORMS);for(let x=0;x<F;x++){const E=n.getActiveUniform(i,x);E&&(b[E.name.replace(/\[0\]$/,"")]=n.getUniformLocation(i,E.name))}return{program:i,uniforms:b}},nn=n=>{const[s,i,r,l,f,b,F,x,E]=n,Q=f*E-b*x,Z=b*F-l*E,ee=l*x-f*F,ge=s*Q+i*Z+r*ee;return[Q,r*x-i*E,i*b-r*f,Z,s*E-r*F,r*l-s*b,ee,i*F-s*x,s*f-i*l].map(xe=>xe/ge)},on=(n,s)=>{const i=n*Math.PI/180,r=s*Math.PI/180,l=Math.cos(i),f=Math.sin(i),b=Math.cos(r),F=Math.sin(r),x=[b,F*f,0,0,l,0,F*l/St,-f/St,1];return{forward:x,inverse:nn(x)}},rn=(n,s,i)=>{const r=n[6]*s+n[7]*i+n[8];return[(n[0]*s+n[1]*i+n[2])/r,(n[3]*s+n[4]*i+n[5])/r,r]},cn=({color:n="#A855F7",colorTwo:s="#6366F1",ringCount:i=6,motion:r="pulse",speed:l=1,lineThickness:f=2,glow:b=1,baseRadius:F=.35,radiusStep:x=.1,expansion:E=.1,taper:Q=1.5,rotation:Z=0,spin:ee=0,tilt:ge=0,dispersion:xe=0,grain:Ft=0,opacity:At=1,followMouse:Lt=!1,mouseInfluence:_t=.2,hoverScale:Ct=1.2,hoverIntensity:It=1,parallax:Pt=.05,clickBurst:Ot=!0,intro:Ut=!0,theme:Bt="dark",maxDevicePixelRatio:Dt=2,className:Ie="",style:Gt})=>{const Pe=D.useRef(null),Oe=D.useRef(null),we=D.useRef(null),te=D.useRef(0),[Ue,Nt]=D.useState(0),Ee=Bt==="light",Be=Ce(n),De=Ce(s),Ge={color:Ee?Be:Be.map(Mt),colorTwo:Ee?De:De.map(Mt),ringCount:A(Math.round(i),1,Tt),motion:Qt.includes(r)?r:"pulse",speed:Math.max(0,l),lineThickness:Math.max(.25,f),glow:A(b,0,3),baseRadius:Math.max(.01,F),radiusStep:Math.max(0,x),expansion:E,taper:Math.max(.5,Q),rotation:Z*Math.PI/180,spin:ee,tilt:A(ge,-80,80),dispersion:A(xe,0,1),grain:A(Ft,0,1),opacity:A(At,0,1),followMouse:Lt,mouseInfluence:_t,hoverScale:Math.max(.5,Ct),hoverIntensity:Math.max(0,It),parallax:Pt,clickBurst:Ot,intro:Ut,light:Ee,maxRatio:A(Dt,.5,3)},C=D.useRef(Ge);return C.current=Ge,D.useEffect(()=>{we.current?.()}),D.useEffect(()=>{const j=Pe.current,m=Oe.current;if(!j||!m)return;cancelAnimationFrame(te.current),te.current=0;const e=m.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"});if(!e)return;const ne=e.getExtension("KHR_parallel_shader_compile"),q=new Map,Ne=t=>!ne||t.jobs.every(o=>!o||e.getProgramParameter(o.program,ne.COMPLETION_STATUS_KHR)),He=t=>{t.programs=t.jobs.map(o=>o&&tn(e,o)),t.jobs=[],t.pending=!1},ke=t=>{const o=t.join(",");let a=q.get(o);return a||(a={jobs:Jt.map(u=>en(e,wt(u==="line"?Wt:Vt,t),wt(`${jt}${Kt[u]}`,t))),programs:[],pending:!0},q.set(o,a),ne||He(a)),a};if(!ne&&ke([]).programs.includes(null))return;const Y=window.matchMedia("(prefers-reduced-motion: reduce)").matches,ze=e.createVertexArray(),Se=e.createVertexArray(),Xe=e.createBuffer(),Ve=new Float32Array((J+1)*4);for(let t=0;t<=J;t++)Ve.set([t/J,-1,t/J,1],t*4);e.bindVertexArray(Se),e.bindBuffer(e.ARRAY_BUFFER,Xe),e.bufferData(e.ARRAY_BUFFER,Ve,e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0),e.bindVertexArray(null);const oe=e.createTexture(),Re=e.createFramebuffer(),G={width:0,height:0};let Me=!!e.getExtension("EXT_color_buffer_float");const We=new Float32Array(ve*4),je=new Float32Array(ve*4),qe=new Float32Array(ve*4),N={width:1,height:1,ratio:1,unit:1},p={x:0,y:0,inside:!1,touch:!1},d={x:0,y:0,vx:0,vy:0,hover:0,hoverVelocity:0},L=[];let I=C.current.intro&&C.current.speed>0&&!Y&&Ue===0,P=I?0:1.6,z=0,O=0,X=0,re=!0,ae=document.visibilityState!=="hidden",ie=!1,se=null,Ye=C.current;const ye=t=>{const o=C.current,a=[];o.light&&a.push("LIGHT"),o.dispersion>0&&a.push("PRISM"),Me||a.push("PACKED");const c=ke(a);return t&&c.pending&&Ne(c)&&He(c),c.pending||(se=c,Ye=o),c.pending},$e=()=>{const t=C.current,o=j.getBoundingClientRect(),a=Math.min(window.devicePixelRatio||1,t.maxRatio),c=Math.max(1,Math.round(o.width*a)),u=Math.max(1,Math.round(o.height*a));(m.width!==c||m.height!==u)&&(m.width=c,m.height=u),Object.assign(N,{width:c,height:u,ratio:a,unit:Math.max(1,Math.min(c,u))});const M=Math.max(1,Math.ceil(c/2)),S=Math.max(1,Math.ceil(u/2));if(G.width===M&&G.height===S)return;Object.assign(G,{width:M,height:S});const y=T=>{e.bindTexture(e.TEXTURE_2D,oe),e.texImage2D(e.TEXTURE_2D,0,T?e.RGBA16F:e.RGBA8,M,S,0,e.RGBA,T?e.HALF_FLOAT:e.UNSIGNED_BYTE,null),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.bindFramebuffer(e.FRAMEBUFFER,Re),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,oe,0);const w=e.checkFramebufferStatus(e.FRAMEBUFFER)===e.FRAMEBUFFER_COMPLETE;return e.bindFramebuffer(e.FRAMEBUFFER,null),w};y(Me)||(Me=!1,y(!1))},Ht=(t,o,a)=>{const c=a>1?o/(a-1):0;if(t.motion==="ripple"){const y=a*t.radiusStep+t.expansion,T=k*Math.max(1,a)*.32,w=P/T+o/a,R=w-Math.floor(w),g=P-R*T>=-1e-4||!I?W(0,.12,R)*(1-W(.62,1,R)):0,H=R*Math.max(1,a-1);return{radius:t.baseRadius+R*y,life:g,virtual:H,mix:R,opening:1}}if(t.motion==="breathe"){const y=Math.sin(P/4*Math.PI*2-o*.55),T=I?W(o*.12,o*.12+.9,P):1;return{radius:t.baseRadius+o*t.radiusStep+t.expansion*.5*(1+y),life:(.78+.22*y)*T,virtual:o,mix:c,opening:1}}const u=P-o*Et,M=(u%k+k)%k,S=I&&u<0?0:Zt(M);return{radius:t.baseRadius+o*t.radiusStep+(1-Math.pow(1-M/k,2))*t.expansion,life:S,virtual:o,mix:c,opening:I&&u<k?W(0,.9,u):1}},Ke=()=>{if(!se)return;const t=Ye,o=t.ringCount,a=d.hover,c=Y?0:1,u=1+(t.hoverScale-1)*a*c,M=d.x*c,S=d.y*c,y=t.tilt-S*t.parallax*260,T=M*t.parallax*260,w=on(y,T),R=t.followMouse?[M*t.mouseInfluence,S*t.mouseInfluence]:[0,0],be=t.spin*P*.6;let g=0,H=1/0,le=0,Fe=0;const st=(v,h,_,B,ue,he,V,de)=>{if(h<=.002)return;const K=10*v*_*_*_;We.set([v,h,K,K>6.2?Math.cbrt(6.2/K):2],g*4),je.set([ue,he,Math.cos(B),Math.sin(B)],g*4),qe.set([t.color[0]+(t.colorTwo[0]-t.color[0])*V,t.color[1]+(t.colorTwo[1]-t.color[1])*V,t.color[2]+(t.colorTwo[2]-t.color[2])*V,de],g*4),H=Math.min(H,v),le=Math.max(le,v),Fe=Math.max(Fe,Math.hypot(ue,he)),g++};for(let v=0;v<o;v++){const h=Ht(t,v,o);let _=h.radius*u,B=h.life;for(const V of L){const de=z-V.start,K=(V.radius+de*Rt)*u,gt=Math.pow(Math.max(0,1-de/pe),1.5),me=(K-_)/.08;_+=.04*Math.exp(-me*me)*gt,B=Math.min(1.6,B+.9*Math.exp(-me*me*1.6)*gt)}const ue=Math.pow(t.taper,h.virtual)/Math.max(.08,h.opening),he=t.rotation+be*(v%2?-1:1)*(1+v*.15);st(_,B,ue,he,v*t.parallax*M,v*t.parallax*S,h.mix,1)}for(const v of L){const h=z-v.start,_=Math.pow(Math.max(0,1-h/pe),1.5),B=(v.radius+h*Rt)*u;st(B,1.5*_,.85,t.rotation,0,0,A(h/pe,0,1),1.15)}if(e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,m.width,m.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),!g)return;const[ct,lt,ft]=se.programs;if(!ct||!lt||!ft)return;const ut=(t.light?.3:1)*(1-t.dispersion*.45),ht=.012+.033*t.glow,kt=.5*Math.min(1,t.glow)*ut,zt=.9*t.glow*ut,fe=ht*4.5+.008,dt=t.dispersion*.03,mt=fe+dt*le+Fe+.01,pt=t.lineThickness*N.ratio,Xt=pt*(1+.45*t.hoverIntensity)*1.15+1.5,vt=rn(w.inverse,p.x,p.y),Ae=v=>{const h=v.uniforms;return e.useProgram(v.program),e.uniform2f(h.uResolution,m.width,m.height),e.uniform1f(h.uUnit,N.unit),e.uniform2f(h.uCenter,R[0],R[1]),e.uniform1i(h.uCount,g),e.uniform4fv(h.uShape,We),e.uniform4fv(h.uFrame,je),e.uniform4fv(h.uTint,qe),e.uniform4f(h.uHover,vt[0]-R[0],vt[1]-R[1],a*t.hoverIntensity,1/.03),e.uniform1f(h.uSplit,dt),e.uniform1f(h.uOpacity,t.opacity),h};e.bindVertexArray(ze),e.bindFramebuffer(e.FRAMEBUFFER,Re),e.viewport(0,0,G.width,G.height),e.clear(e.COLOR_BUFFER_BIT);const $=Ae(ct);e.uniform2f($.uScale,m.width/G.width,m.height/G.height),e.uniformMatrix3fv($.uInverse,!0,w.inverse),e.uniform2f($.uBounds,Math.max(0,H-mt),le+mt),e.uniform4f($.uHalo,0,1/ht,kt,zt),e.uniform3f($.uRange,fe*.45,1/(fe*.55),fe),e.drawArrays(e.TRIANGLES,0,3),e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,m.width,m.height);const Le=Ae(lt);e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,oe),e.uniform1i(Le.uGlow,0),e.uniform1f(Le.uGrain,t.grain),e.uniform1f(Le.uTime,z),e.drawArrays(e.TRIANGLES,0,3);const _e=Ae(ft);e.uniformMatrix3fv(_e.uForward,!0,w.forward),e.uniform1f(_e.uReach,Xt),e.uniform1f(_e.uWidth,pt),e.enable(e.BLEND),t.light?e.blendFunc(e.ONE,e.ONE_MINUS_SRC_ALPHA):e.blendFuncSeparate(e.ONE,e.ONE_MINUS_SRC_COLOR,e.ONE,e.ONE_MINUS_SRC_ALPHA),e.bindVertexArray(Se),e.drawArraysInstanced(e.TRIANGLE_STRIP,0,(J+1)*2,g),e.disable(e.BLEND),e.bindVertexArray(null)},Te=t=>{if(O=0,ie)return;const o=ye(!0);if(!se){X=Math.max(X,t),re&&ae&&(O=requestAnimationFrame(Te));return}const a=C.current,c=A((t-X)/1e3||0,0,.05);X=Math.max(X,t),z+=c,Y||(P+=c*a.speed);const u=p.inside?p.x/Math.max(1e-6,N.width/N.unit):0,M=p.inside?p.y/Math.max(1e-6,N.height/N.unit):0,S=70,y=2*Math.sqrt(S)*.9,T=Math.max(1,Math.ceil(c/(1/240))),w=c/T;for(let g=0;g<T;g++){d.vx+=(S*(u-d.x)-y*d.vx)*w,d.vy+=(S*(M-d.y)-y*d.vy)*w,d.x+=d.vx*w,d.y+=d.vy*w;const H=p.inside?1:0;d.hoverVelocity+=(40*(H-d.hover)-2*Math.sqrt(40)*d.hoverVelocity)*w,d.hover+=d.hoverVelocity*w}for(let g=L.length-1;g>=0;g--)z-L[g].start>pe&&L.splice(g,1);I&&P>(a.ringCount+2)*Et+k&&(I=!1),Ke();const R=Math.abs(d.vx)+Math.abs(d.vy)+Math.abs(d.hoverVelocity)>1e-4||Math.abs((p.inside?1:0)-d.hover)>.001;(a.speed>0&&!Y||R||L.length>0||I||o)&&re&&ae&&(O=requestAnimationFrame(Te))},U=()=>{O||ie||!re||!ae||(X=performance.now(),O=requestAnimationFrame(Te))},Je=()=>{$e(),ye(!1),Ke(),U()};we.current=Je;const Qe=t=>{const o=j.getBoundingClientRect(),a=t.clientX>=o.left&&t.clientX<=o.right&&t.clientY>=o.top&&t.clientY<=o.bottom,c=Math.max(1,Math.min(o.width,o.height));return{x:(t.clientX-o.left-o.width/2)/c,y:(o.top+o.height/2-t.clientY)/c,inside:a}},Ze=t=>{if(t.pointerType==="touch"&&!p.touch)return;const o=Qe(t);p.x=o.x,p.y=o.y,p.inside=o.inside,U()},et=t=>{const o=Qe(t);if(!o.inside)return;p.x=o.x,p.y=o.y,p.inside=!0,p.touch=t.pointerType==="touch";const a=C.current;a.clickBurst&&!Y&&(L.push({start:z,radius:Math.max(.04,a.baseRadius*.45)}),L.length>bt&&L.shift()),U()},ce=t=>{t.pointerType==="touch"&&(p.touch=!1,p.inside=!1,U())},tt=()=>{p.inside=!1,U()};window.addEventListener("pointermove",Ze,{passive:!0}),window.addEventListener("pointerdown",et,{passive:!0}),window.addEventListener("pointerup",ce,{passive:!0}),window.addEventListener("pointercancel",ce,{passive:!0}),document.documentElement.addEventListener("pointerleave",tt);const nt=t=>{t.preventDefault(),ie=!0,cancelAnimationFrame(O),O=0},ot=()=>Nt(t=>t+1);m.addEventListener("webglcontextlost",nt),m.addEventListener("webglcontextrestored",ot);const rt=new ResizeObserver(Je);rt.observe(j);const at=new IntersectionObserver(t=>{re=t.some(o=>o.isIntersecting),U()});at.observe(j);const it=()=>{ae=document.visibilityState!=="hidden",U()};return document.addEventListener("visibilitychange",it),$e(),ye(!1),U(),()=>{if(cancelAnimationFrame(O),we.current=null,rt.disconnect(),at.disconnect(),window.removeEventListener("pointermove",Ze),window.removeEventListener("pointerdown",et),window.removeEventListener("pointerup",ce),window.removeEventListener("pointercancel",ce),document.documentElement.removeEventListener("pointerleave",tt),document.removeEventListener("visibilitychange",it),m.removeEventListener("webglcontextlost",nt),m.removeEventListener("webglcontextrestored",ot),!e.isContextLost()){e.deleteVertexArray(ze),e.deleteTexture(oe),e.deleteFramebuffer(Re),e.deleteVertexArray(Se),e.deleteBuffer(Xe);const o=()=>{ie||e.isContextLost()||(q.forEach((a,c)=>{a.pending&&!Ne(a)||(a.jobs.forEach(u=>{u&&(e.deleteShader(u.vertex),e.deleteShader(u.fragment),e.deleteProgram(u.program))}),a.programs.forEach(u=>u&&e.deleteProgram(u.program)),q.delete(c))}),q.size&&requestAnimationFrame(o))};o()}const t=()=>{te.current=0,!m.isConnected&&!e.isContextLost()&&e.getExtension("WEBGL_lose_context")?.loseContext()};m.isConnected?te.current=requestAnimationFrame(t):t()}},[Ue]),xt.jsx("div",{ref:Pe,className:`magic-rings${Ie?` ${Ie}`:""}`,style:Gt,children:xt.jsx("canvas",{ref:Oe,className:"magic-rings__canvas","aria-hidden":"true"})})};export{cn as default};
