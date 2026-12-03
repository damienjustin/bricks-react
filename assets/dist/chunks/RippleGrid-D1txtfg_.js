import{r as b,j as se}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const k=12,Pe={lines:0,dots:1,cross:2},Ee=`#version 300 es
in vec2 aPosition;
void main() {
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,be=`#version 300 es
precision highp float;
uniform vec2 uView;
uniform float uRatio;
uniform float uCell;
uniform float uLineWidth;
uniform float uGlow;
uniform float uTilt;
uniform float uFocal;
uniform vec2 uTurn;
uniform vec4 uRipples[${k}];
uniform int uRippleCount;
uniform float uWaveLength;
uniform float uWaveSpeed;
uniform float uStrength;
uniform vec3 uPointer;
uniform vec3 uColor;
uniform vec3 uInk;
uniform float uPresence;
uniform float uReveal;
uniform float uFade;
uniform float uOpacity;
uniform float uLightMode;
uniform int uVariant;
out vec4 outColor;

float smootherstep(float edge, float x) {
  float t = clamp(x / max(edge, 0.0001), 0.0, 1.0);
  return t * t * t * (t * (t * 6.0 - 15.0) + 10.0);
}

float hash(vec2 p) {
  p = fract(p * vec2(123.34, 456.21));
  p += dot(p, p + 45.32);
  return fract(p.x * p.y);
}

void main() {
  vec2 css = gl_FragCoord.xy / uRatio;
  vec2 screen = vec2(css.x - uView.x * 0.5, uView.y * 0.5 - css.y);
  vec2 plane = screen;
  float horizon = 1.0;
  if (uTilt > 0.0001) {
    float depth = uFocal + screen.y * tan(uTilt);
    horizon = smoothstep(0.0, uFocal * 0.35, depth);
    float scale = uFocal / max(depth, 0.001);
    plane = vec2(screen.x * scale, screen.y * scale / cos(uTilt));
  }

  vec2 push = vec2(0.0);
  float lift = 0.0;
  for (int i = 0; i < ${k}; i++) {
    if (i >= uRippleCount) break;
    vec4 ripple = uRipples[i];
    vec2 delta = plane - ripple.xy;
    float dist = length(delta);
    float x = (dist - ripple.z * uWaveSpeed) / uWaveLength;
    float packet = exp(-x * x * 1.8);
    float spread = 1.0 / (1.0 + dist / (uWaveLength * 5.0));
    float calm = smoothstep(0.0, uWaveLength * 0.9, dist);
    float wave = sin(x * 6.28318) * packet * spread * calm * ripple.w;
    push += (dist > 0.001 ? delta / dist : vec2(0.0)) * wave;
    lift += wave;
  }

  vec2 bent = plane + push * uStrength * uCell * 0.22;
  vec2 grid = mat2(uTurn.x, uTurn.y, -uTurn.y, uTurn.x) * bent / uCell;
  vec2 fw = max(fwidth(grid), vec2(0.00001));
  vec2 offset = abs(fract(grid - 0.5) - 0.5);
  vec2 dist = offset / fw;
  float width = max(uLineWidth * uRatio, 1.0);
  float thin = min(uLineWidth * uRatio, 1.0);
  float shape = 0.0;
  float edge = min(dist.x, dist.y);
  if (uVariant == 1) {
    edge = length(dist);
    shape = (1.0 - smoothstep(width * 1.7 - 0.5, width * 1.7 + 0.5, edge)) * thin * 1.8;
  } else if (uVariant == 2) {
    float arm = 0.16;
    vec2 cover = (1.0 - smoothstep(width * 0.5 - 0.5, width * 0.5 + 0.5, dist)) * thin;
    vec2 reach = 1.0 - smoothstep(arm - fw * 0.5, arm + fw * 0.5, offset);
    shape = max(cover.x * reach.y, cover.y * reach.x);
    edge = max(min(dist.x, dist.y), length(max(offset - arm, 0.0) / fw));
  } else {
    vec2 cover = (1.0 - smoothstep(width * 0.5 - 0.5, width * 0.5 + 0.5, dist)) * thin;
    shape = max(cover.x, cover.y);
  }
  float halo = exp(-edge / (uRatio * 2.4)) * uGlow;
  float far = 1.0 - smoothstep(0.18, 0.5, max(fw.x, fw.y));

  vec2 toPointer = (plane - uPointer.xy) / (uCell * 3.2);
  float near = uPointer.z * exp(-dot(toPointer, toPointer));
  float shine = max(1.0 + lift * 3.4 * uStrength, 0.25) * (1.0 + near * 1.6);

  float radius = length(plane);
  float reveal = 1.0 - smoothstep(uReveal - uCell * 4.0, uReveal, radius);
  vec2 uv = gl_FragCoord.xy / (uView * uRatio);
  float edgeFade = uFade * 0.5;
  float mask = smootherstep(edgeFade, uv.x) * smootherstep(edgeFade, 1.0 - uv.x) * smootherstep(edgeFade, uv.y) * smootherstep(edgeFade, 1.0 - uv.y);
  mask *= horizon * far * reveal * uPresence * uOpacity;

  float level = (shape * 0.26 + halo * 0.1) * shine * mask;
  float dither = (hash(gl_FragCoord.xy) - 0.5) / 255.0;
  if (uLightMode > 0.5) {
    float alpha = clamp(level * 1.2 + dither, 0.0, 1.0);
    outColor = vec4(uInk * alpha, alpha);
  } else {
    float alpha = clamp(level + dither, 0.0, 1.0);
    vec3 color = mix(uColor, vec3(1.0), clamp(level - 0.7, 0.0, 1.0));
    outColor = vec4(color * alpha, alpha);
  }
}`,Le=1.6,Y=(o,m,v)=>Math.min(v,Math.max(m,o)),le=(o,m,v)=>{const l=o.createShader(m);return l?(o.shaderSource(l,v),o.compileShader(l),o.getShaderParameter(l,o.COMPILE_STATUS)?l:(o.deleteShader(l),null)):null},Fe=o=>{const m=le(o,o.VERTEX_SHADER,Ee),v=le(o,o.FRAGMENT_SHADER,be),l=o.createProgram();if(!m||!v||!l)return null;if(o.attachShader(l,m),o.attachShader(l,v),o.bindAttribLocation(l,0,"aPosition"),o.linkProgram(l),o.deleteShader(m),o.deleteShader(v),!o.getProgramParameter(l,o.LINK_STATUS))return o.deleteProgram(l),null;const I={},O=o.getProgramParameter(l,o.ACTIVE_UNIFORMS);for(let L=0;L<O;L++){const F=o.getActiveUniform(l,L);F&&(I[F.name.replace("[0]","")]=o.getUniformLocation(l,F.name))}return{program:l,uniforms:I}},ke=({color:o="#ffffff",variant:m="lines",cellSize:v=48,lineWidth:l=1,glow:I=.6,rippleStrength:O=1,rippleSpeed:L=1,rippleSize:F=1,autoRipple:ce="center",rippleInterval:ue=2.6,tilt:fe=0,rotation:he=0,mouseInteraction:de=!0,clickRipple:pe=!0,intro:me=!0,fade:ve=.5,opacity:ge=1,lightMode:xe=!1,paused:we=!1,dpr:Re,className:U="",...Me})=>{const j=b.useRef(null),$=b.useRef(null),N=b.useRef(null),q={color:String(o),variant:Pe[m]??0,cellSize:Math.max(8,v),lineWidth:Math.max(.25,l),glow:Math.max(0,I),rippleStrength:Math.max(0,O),rippleSpeed:Math.max(.05,L),rippleSize:Math.max(.2,F),autoRipple:ce,rippleInterval:Math.max(.3,ue),tilt:Y(fe,0,80),rotation:he,mouseInteraction:de,clickRipple:pe,intro:me,fade:Y(ve,0,1),opacity:Y(ge,0,1),lightMode:xe,paused:we,dpr:Re},p=b.useRef(q);return p.current=q,b.useEffect(()=>{const M=j.current,g=$.current,e=g?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!M||!g||!e)return;const V=Fe(e);if(!V)return;const a=V.uniforms,H=e.createBuffer(),X=e.createVertexArray();e.bindVertexArray(X),e.bindBuffer(e.ARRAY_BUFFER,H),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const A=document.createElement("canvas").getContext("2d",{willReadFrequently:!0}),x=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,K=new Map,ye=t=>{const n=K.get(t);if(n)return n;let r=[1,1,1];if(A){A.clearRect(0,0,1,1),A.fillStyle="#ffffff",A.fillStyle=t,A.fillRect(0,0,1,1);const[s,i,u]=A.getImageData(0,0,1,1).data;r=[s,i,u].map(h=>Math.pow(h/255,2.2))}return K.set(t,r),r},d={width:1,height:1,ratio:1},f={x:0,y:0,inside:!1,planeX:0,planeY:0,travel:0},c={clock:0,intro:p.current.intro&&!x?0:1,glow:0,nextAuto:.4},w=[],C=new Float32Array(k*4);let P=0,E=0,W=!0;const J=()=>d.height*1.15,B=(t,n)=>{const r=p.current,s=t-d.width/2,i=n-d.height/2,u=r.tilt*Math.PI/180;if(u<=1e-4)return[s,i];const h=J(),R=h+i*Math.tan(u);if(R<=h*.05)return null;const z=h/R;return[s*z,i*z/Math.cos(u)]},T=(t,n,r)=>{w.push({x:t,y:n,born:c.clock,strength:r}),w.length>k&&w.shift()},D=()=>{const t=p.current,n=c.intro*c.intro*(3-2*c.intro),r=t.cellSize*2.4*t.rippleSize,s=240*t.rippleSpeed;let i=0;for(let S=w.length-1;S>=0&&i<k;S--){const _=w[S],ae=c.clock-_.born;C[i*4]=_.x,C[i*4+1]=_.y,C[i*4+2]=ae,C[i*4+3]=_.strength*Math.exp(-ae*.55),i++}const u=t.rotation*Math.PI/180,h=ye(t.color),R=.2126*h[0]+.7152*h[1]+.0722*h[2],z=Math.min(1,.12/Math.max(R,.001)),Se=h.map(S=>Math.pow(Math.min(1,S*z),1/2.2)),Ae=Math.hypot(d.width,d.height);e.bindVertexArray(X),e.viewport(0,0,g.width,g.height),e.useProgram(V.program),e.uniform2f(a.uView,d.width,d.height),e.uniform1f(a.uRatio,d.ratio),e.uniform1f(a.uCell,t.cellSize),e.uniform1f(a.uLineWidth,t.lineWidth),e.uniform1f(a.uGlow,t.glow),e.uniform1f(a.uTilt,t.tilt*Math.PI/180),e.uniform1f(a.uFocal,J()),e.uniform2f(a.uTurn,Math.cos(u),Math.sin(u)),e.uniform4fv(a.uRipples,C),e.uniform1i(a.uRippleCount,i),e.uniform1f(a.uWaveLength,r),e.uniform1f(a.uWaveSpeed,s),e.uniform1f(a.uStrength,t.rippleStrength),e.uniform3f(a.uPointer,f.planeX,f.planeY,c.glow),e.uniform3fv(a.uColor,h.map(S=>Math.pow(S,1/2.2))),e.uniform3fv(a.uInk,Se),e.uniform1f(a.uPresence,Math.min(1,n*1.6)),e.uniform1f(a.uReveal,t.intro&&!x?n*Ae*1.4+t.cellSize*4:1e6),e.uniform1f(a.uFade,t.fade),e.uniform1f(a.uOpacity,t.opacity),e.uniform1f(a.uLightMode,t.lightMode?1:0),e.uniform1i(a.uVariant,t.variant),e.drawArrays(e.TRIANGLES,0,3)},Q=t=>{if(P=0,!W||document.hidden)return;const n=p.current,r=E?Math.min(.05,(t-E)/1e3):1/60;E=t;const s=!n.paused&&!x;if(s&&(c.clock+=r),!n.intro||x?c.intro=1:c.intro<1&&(c.intro=Math.min(1,c.intro+r/Le)),s&&n.autoRipple!=="none"&&c.clock>=c.nextAuto){if(n.autoRipple==="random"){const R=B(Math.random()*d.width,d.height*(.2+Math.random()*.7));R&&T(R[0],R[1],.75)}else T(0,0,1);c.nextAuto=c.clock+n.rippleInterval}const i=9/Math.max(.2,n.rippleSpeed);for(;w.length&&c.clock-w[0].born>i;)w.shift();const u=n.mouseInteraction&&f.inside&&!x;c.glow+=((u?1:0)-c.glow)*(1-Math.exp(-r*(u?6:2.5))),D();const h=c.intro<1||Math.abs((u?1:0)-c.glow)>.002;s||h?P=requestAnimationFrame(Q):E=0},y=()=>{!P&&W&&!document.hidden&&(P=requestAnimationFrame(Q))},G=()=>{const t=p.current,n=Math.max(1,M.clientWidth),r=Math.max(1,M.clientHeight),s=Math.min(t.dpr||window.devicePixelRatio||1,2);d.width=n,d.height=r,g.width=Math.max(1,Math.round(n*s)),g.height=Math.max(1,Math.round(r*s)),d.ratio=g.width/n,D(),y()},Z=t=>{const n=M.getBoundingClientRect(),r=t.clientX-n.left,s=t.clientY-n.top;f.inside=r>=0&&s>=0&&r<=n.width&&s<=n.height;const i=f.inside?B(r,s):null;if(i){const u=p.current,h=Math.hypot(i[0]-f.planeX,i[1]-f.planeY);f.planeX=i[0],f.planeY=i[1],u.mouseInteraction&&!x&&h<u.cellSize*6&&(f.travel+=h,f.travel>u.cellSize*1.6&&(f.travel=0,T(i[0],i[1],.32)))}else f.inside=!1;f.x=r,f.y=s,y()},ee=t=>{if(!p.current.clickRipple||x)return;const r=M.getBoundingClientRect(),s=t.clientX-r.left,i=t.clientY-r.top;if(s<0||i<0||s>r.width||i>r.height)return;const u=B(s,i);u&&T(u[0],u[1],1.2),y()},te=()=>{f.inside=!1,y()},oe=()=>{E=0,y()},ne=new ResizeObserver(G);ne.observe(M);const ie=new IntersectionObserver(t=>{W=t.some(n=>n.isIntersecting),W&&(E=0,y())});ie.observe(M),window.addEventListener("pointermove",Z,{passive:!0}),window.addEventListener("pointerdown",ee,{passive:!0}),document.documentElement.addEventListener("pointerleave",te),document.addEventListener("visibilitychange",oe),p.current.intro&&!x&&T(0,0,1.1),G();let re=p.current.dpr;return N.current=()=>{const t=p.current;if(t.dpr!==re){re=t.dpr,G();return}P||D(),y()},()=>{cancelAnimationFrame(P),N.current=null,ne.disconnect(),ie.disconnect(),window.removeEventListener("pointermove",Z),window.removeEventListener("pointerdown",ee),document.documentElement.removeEventListener("pointerleave",te),document.removeEventListener("visibilitychange",oe),e.deleteProgram(V.program),e.deleteBuffer(H),e.deleteVertexArray(X),g.isConnected||e.getExtension("WEBGL_lose_context")?.loseContext()}},[]),b.useEffect(()=>{N.current?.()}),se.jsx("div",{ref:j,className:`ripple-grid-container${U?` ${U}`:""}`,...Me,children:se.jsx("canvas",{ref:$,className:"ripple-grid-canvas","aria-hidden":"true"})})};export{ke as RippleGrid,ke as default};
