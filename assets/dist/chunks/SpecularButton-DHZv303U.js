import{r as I,j as D}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const T=24,Pe=Math.PI*2,Ce=`#version 300 es
in vec2 aPosition;
void main() {
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,ke=`#version 300 es
precision highp float;
uniform vec2 uCenter;
uniform vec2 uHalf;
uniform float uRadius;
uniform float uPx;
uniform float uSpot;
uniform vec2 uEntry;
uniform vec3 uLineColor;
uniform vec3 uBaseColor;
uniform float uIntensity;
uniform vec2 uWindow;
uniform float uThickness;
uniform float uGlow;
out vec4 outColor;

float roundedBox(vec2 p, vec2 b, float r) {
  vec2 q = abs(p) - b + r;
  return length(max(q, 0.0)) + min(max(q.x, q.y), 0.0) - r;
}

float loopPosition(vec2 p, vec2 b, float r) {
  vec2 inner = b - r;
  float arc = 1.5707963 * r;
  float quarter = inner.x + inner.y + arc;
  vec2 a = abs(p);
  vec2 q = a - inner;
  float s = q.x > 0.0 && q.y > 0.0
    ? inner.y + atan(q.y, q.x) * r
    : (q.x > q.y ? min(a.y, inner.y) : inner.y + arc + inner.x - min(a.x, inner.x));
  if (p.x < 0.0) s = p.y >= 0.0 ? 2.0 * quarter - s : 2.0 * quarter + s;
  else if (p.y < 0.0) s = 4.0 * quarter - s;
  return s / max(4.0 * quarter, 0.0001);
}

float lobe(float position, float center) {
  float gap = abs(fract(position - center + 0.5) - 0.5);
  return 1.0 - smoothstep(uWindow.x, uWindow.x + uWindow.y, gap);
}

void main() {
  vec2 p = gl_FragCoord.xy - uCenter;
  float d = roundedBox(p, uHalf, uRadius);
  float position = loopPosition(p, uHalf, uRadius);
  float key = lobe(position, uSpot);
  float back = lobe(position, uSpot + 0.5);
  float streak = key + back * 0.45;
  float width = max(uThickness * uPx * mix(1.0, max(key, back), 0.6), 0.35);
  float band = smoothstep(-width - 0.6, -width + 0.6, d) * (1.0 - smoothstep(-0.6, 0.6, d));
  float hair = smoothstep(-uPx - 0.6, -uPx + 0.6, d) * (1.0 - smoothstep(-0.6, 0.6, d));
  float inside = 1.0 - smoothstep(-0.6, 0.6, d);
  vec2 pool = (p - uEntry) / (uHalf.y * vec2(1.6, 1.1));
  float glow = streak * 0.2 * exp(-abs(d + width * 0.5) / (5.0 * uPx)) + inside * 0.08 * exp(-dot(pool, pool));
  float light = clamp((band * streak + glow * uGlow) * uIntensity, 0.0, 1.0);
  vec4 base = vec4(uBaseColor, 1.0) * hair * 0.6;
  outColor = vec4(uLineColor, 1.0) * light + base * (1.0 - light);
}`,qe=["uCenter","uHalf","uRadius","uPx","uSpot","uEntry","uLineColor","uBaseColor","uIntensity","uWindow","uThickness","uGlow"],N=(o,u,f)=>Math.min(f,Math.max(u,o)),B=o=>o-Math.floor(o),he=(o,u,f,r,M)=>{const p=f-M,b=r-M,v=Math.PI/2*M,s=p+b+v,A=Math.abs(o),P=Math.abs(u),g=A-p,R=P-b;let d;return g>0&&R>0?d=b+Math.atan2(R,g)*M:g>R?d=Math.min(P,b):d=b+v+p-Math.min(A,p),o<0?d=u>=0?2*s-d:2*s+d:u<0&&(d=4*s-d),B(d/Math.max(4*s,1e-4))},Le=(o,u,f,r)=>{const M=u-r,p=f-r,b=Math.PI/2*r,v=M+p+b;let s=B(o)*4*v,A=1,P=1;s>3*v?(s=4*v-s,P=-1):s>2*v?(s-=2*v,A=-1,P=-1):s>v&&(s=2*v-s,A=-1);let g=M-(s-p-b),R=f;if(s<=p)g=u,R=s;else if(s<=p+b){const d=(s-p)/Math.max(r,1e-4);g=M+Math.cos(d)*r,R=p+Math.sin(d)*r}return[g*A,R*P]},me=(o,u,f)=>{const r=o.createShader(u);return r?(o.shaderSource(r,f),o.compileShader(r),o.getShaderParameter(r,o.COMPILE_STATUS)?r:(o.deleteShader(r),null)):null},Ie=o=>{const u=me(o,o.VERTEX_SHADER,Ce),f=me(o,o.FRAGMENT_SHADER,ke),r=o.createProgram();return!u||!f||!r?null:(o.attachShader(r,u),o.attachShader(r,f),o.bindAttribLocation(r,0,"aPosition"),o.linkProgram(r),o.deleteShader(u),o.deleteShader(f),o.getProgramParameter(r,o.LINK_STATUS)?r:(o.deleteProgram(r),null))},_e=({children:o="Get Started",size:u="lg",radius:f=18,tint:r="#ffffff",tintOpacity:M=.04,blur:p=0,textColor:b="#f5f5f5",lineColor:v="#ffffff",baseColor:s="#525252",intensity:A=1,idleIntensity:P=.35,shineSize:g=10,shineFade:R=34,thickness:d=1.2,glow:pe=1,speed:xe=.35,followMouse:ve=!0,proximity:we=250,autoAnimate:be=!1,disabled:j=!1,onClick:ye,className:$="",type:Me="button",style:ge,...Re})=>{const K=I.useRef(null),Q=I.useRef(null),Y=I.useRef(null),J={radius:Math.max(0,f),lineColor:String(v),baseColor:String(s),intensity:Math.max(0,A),idleIntensity:N(P,0,1),shineSize:Math.max(0,g),shineFade:Math.max(0,R),thickness:Math.max(0,d),glow:Math.max(0,pe),speed:xe,followMouse:ve,proximity:Math.max(1,we),autoAnimate:be,disabled:j},G=I.useRef(J);return G.current=J,I.useEffect(()=>{const C=K.current,E=Q.current,t=E?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!C||!E||!t)return;const H=Ie(t);if(!H)return;const x={};for(const e of qe)x[e]=t.getUniformLocation(H,e);const Z=t.createBuffer(),O=t.createVertexArray();t.bindVertexArray(O),t.bindBuffer(t.ARRAY_BUFFER,Z),t.bufferData(t.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),t.STATIC_DRAW),t.enableVertexAttribArray(0),t.vertexAttribPointer(0,2,t.FLOAT,!1,0,0),t.bindVertexArray(null);const L=document.createElement("canvas").getContext("2d",{willReadFrequently:!0}),Ee=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,ee=new Map,c={width:1,height:1,ratio:1},y={x:0,y:0,known:!1},a={spot:0,level:0,press:0,ready:!1};let F=0,_=0,V=!0;const te=e=>{const n=ee.get(e);if(n)return n;let i=[1,1,1];if(L){L.clearRect(0,0,1,1),L.fillStyle="#000000",L.fillStyle=e,L.fillRect(0,0,1,1);const[l,h,w]=L.getImageData(0,0,1,1).data;i=[l/255,h/255,w/255]}return ee.set(e,i),i},ne=e=>Math.min(e.radius,c.width/2,c.height/2),U=e=>{const n=ne(e),i=n*(1-Math.SQRT1_2);return he(i-c.width/2,c.height/2-i,c.width/2,c.height/2,n)},Se=e=>{if(!e.followMouse||e.disabled||!y.known)return null;const n=C.getBoundingClientRect(),i=n.width/c.width||1,l=c.width/2,h=c.height/2,w=(y.x-n.left-n.width/2)/i,m=(n.top+n.height/2-y.y)/i,S=Math.hypot(Math.max(Math.abs(w)-l,0),Math.max(Math.abs(m)-h,0)),q=N(1-S/e.proximity,0,1),fe=q*q*(3-2*q),X=he(w,m,l,h,ne(e));if(S>0)return{spot:X,near:fe};const z=N(Math.min(l-Math.abs(w),h-Math.abs(m))/(h*.8),0,1),de=U(e)-w/l*.06-m/h*.02,Ae=de-X-Math.round(de-X);return{spot:B(X+Ae*z*z*(3-2*z)),near:fe}},oe=e=>{const{width:n,height:i}=c,l=E.width/(n+T*2),h=E.height/(i+T*2);t.viewport(0,0,E.width,E.height),t.clearColor(0,0,0,0),t.clear(t.COLOR_BUFFER_BIT),t.useProgram(H),t.uniform2f(x.uCenter,(T+n/2)*l,(T+i/2)*h),t.uniform2f(x.uHalf,n/2*l,i/2*h),t.uniform1f(x.uRadius,Math.min(e.radius,n/2,i/2)*l),t.uniform1f(x.uPx,c.ratio);const w=Math.min(e.radius,n/2,i/2),[m,S]=Le(a.spot,n/2,i/2,w),q=1-Math.min(.35*(i/2),Math.hypot(m,S))/Math.max(Math.hypot(m,S),1e-4);t.uniform1f(x.uSpot,a.spot),t.uniform2f(x.uEntry,m*q*l,S*q*h),t.uniform3fv(x.uLineColor,te(e.lineColor)),t.uniform3fv(x.uBaseColor,te(e.baseColor)),t.uniform1f(x.uIntensity,e.intensity*(a.level+a.press*.8)),t.uniform2f(x.uWindow,e.shineSize/360+a.press*.06,e.shineFade/360+1e-4),t.uniform1f(x.uThickness,e.thickness),t.uniform1f(x.uGlow,e.glow),t.bindVertexArray(O),t.drawArrays(t.TRIANGLES,0,3),t.bindVertexArray(null)},re=e=>{if(F=0,!V)return;const n=G.current,i=_?Math.min(.05,(e-_)/1e3):1/60;_=e;const l=Se(n),h=n.autoAnimate&&!Ee,w=!!l&&l.near>0;a.ready||(a.spot=U(n),a.level=n.autoAnimate?1:n.idleIntensity,a.ready=!0);let m=0;h&&!w?a.spot=B(a.spot+n.speed/Pe*i):(m=(w?l.spot:U(n))-a.spot,m-=Math.round(m),a.spot=B(a.spot+m*(1-Math.exp(-i*8))));const S=n.autoAnimate?1:n.idleIntensity+(1-n.idleIntensity)*(l?l.near:0);a.level+=(S-a.level)*(1-Math.exp(-i*7)),a.press*=Math.exp(-i*5),oe(n),Math.abs(m)>2e-4||Math.abs(S-a.level)>.001||a.press>.002||h&&!w?F=requestAnimationFrame(re):_=0},k=()=>{!F&&V&&(F=requestAnimationFrame(re))},ie=e=>{const n=e?.borderBoxSize?.[0];c.width=Math.max(1,n?n.inlineSize:C.offsetWidth),c.height=Math.max(1,n?n.blockSize:C.offsetHeight),c.ratio=Math.min(window.devicePixelRatio||1,3),E.width=Math.max(1,Math.round((c.width+T*2)*c.ratio)),E.height=Math.max(1,Math.round((c.height+T*2)*c.ratio)),a.ready&&oe(G.current),k()},ae=e=>{y.x=e.clientX,y.y=e.clientY,y.known=!0,k()},se=e=>{y.x=e.clientX,y.y=e.clientY,y.known=!0,G.current.disabled||(a.press=1),k()},W=e=>{e.pointerType!=="mouse"&&(y.known=!1,k())},ce=()=>{y.known=!1,k()},le=new ResizeObserver(e=>ie(e[e.length-1]));le.observe(C);const ue=new IntersectionObserver(e=>{V=e.some(n=>n.isIntersecting),V&&(_=0,k())});return ue.observe(C),window.addEventListener("pointermove",ae,{passive:!0}),window.addEventListener("pointerup",W,{passive:!0}),window.addEventListener("pointercancel",W,{passive:!0}),document.documentElement.addEventListener("pointerleave",ce),C.addEventListener("pointerdown",se),ie(),Y.current=k,()=>{cancelAnimationFrame(F),Y.current=null,le.disconnect(),ue.disconnect(),window.removeEventListener("pointermove",ae),window.removeEventListener("pointerup",W),window.removeEventListener("pointercancel",W),document.documentElement.removeEventListener("pointerleave",ce),C.removeEventListener("pointerdown",se),t.deleteBuffer(Z),t.deleteVertexArray(O),t.deleteProgram(H),E.isConnected||t.getExtension("WEBGL_lose_context")?.loseContext()}},[]),I.useEffect(()=>{Y.current?.()}),D.jsxs("button",{ref:K,type:Me,disabled:j,onClick:ye,className:`specular-button specular-button--${u}${$?` ${$}`:""}`,style:{"--sb-radius":`${f}px`,"--sb-tint":r,"--sb-tint-opacity":M,"--sb-blur":`${p}px`,"--sb-text-color":b,...ge},...Re,children:[D.jsx("canvas",{ref:Q,className:"specular-button__light","aria-hidden":"true"}),D.jsx("span",{className:"specular-button__label",children:o})]})};export{_e as default};
