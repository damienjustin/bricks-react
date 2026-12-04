/* empty css                 */import{r as y,j as O}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";function pe(e,a={}){if(!e)return()=>{};const{onLost:n,onRestored:r}=a,i=d=>{d.preventDefault(),n&&n(d)},c=d=>{r&&r(d)};return e.addEventListener("webglcontextlost",i,!1),e.addEventListener("webglcontextrestored",c,!1),()=>{e.removeEventListener("webglcontextlost",i,!1),e.removeEventListener("webglcontextrestored",c,!1)}}const ee="256px";function H(e){return e?typeof e=="function"?e()??null:typeof e=="object"&&"current"in e?e.current??null:e:null}function _e({root:e=null,rootMargin:a=ee,threshold:n=0,observeTab:r=!0,observeOffscreen:i=!0,onChange:c}={}){let d=typeof document>"u"?!0:!document.hidden,E=!0,u=!1,m=null;const U=()=>!(u||r&&!d||i&&H(e)&&!E);let b=U();const h=()=>{if(u)return;const f=U();f!==b&&(b=f,c?.(f))},g=()=>{d=!document.hidden,h()};r&&typeof document<"u"&&document.addEventListener("visibilitychange",g);const T=()=>{if(!i||typeof IntersectionObserver>"u")return;const f=H(e);f&&(m=new IntersectionObserver(_=>{for(const I of _)E=I.isIntersecting;h()},{rootMargin:a,threshold:n}),m.observe(f))};return T(),{get isActive(){return U()},observe(f){u||(f!=null&&(e=f),m&&(m.disconnect(),m=null),E=!0,T(),h())},destroy(){u||(u=!0,r&&typeof document<"u"&&document.removeEventListener("visibilitychange",g),m&&(m.disconnect(),m=null))}}}function Ae({onFrame:e,root:a=null,rootMargin:n=ee,threshold:r=0,observeTab:i=!0,observeOffscreen:c=!0}){if(typeof e!="function")throw new TypeError("createSuspendedRaf: onFrame is required");let d=null,E=!1,u=!1;const m=()=>{d!=null&&(cancelAnimationFrame(d),d=null)},U=g=>{d=null,!(u||!E||!h.isActive)&&(e(g),!u&&E&&h.isActive&&(d=requestAnimationFrame(U)))},b=()=>{u||(E&&h.isActive?d==null&&(d=requestAnimationFrame(U)):m())},h=_e({root:a,rootMargin:n,threshold:r,observeTab:i,observeOffscreen:c,onChange:b});return{start(){u||(E=!0,b())},stop(){E=!1,m()},get isRunning(){return E},get isActive(){return h.isActive},observe(g){h.observe(g),b()},destroy(){u||(u=!0,E=!1,m(),h.destroy())}}}const Ue=new Float32Array([-1,-1,1,-1,-1,1,-1,1,1,-1,1,1]),q=0,K=1,C=2,P=.5,Le=16.67,be=64,ge=.001,Ie=8e-5,z=.015,j=.085,G=180,M=.3,we="https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/interactive-blur-reveal-noise.png",Pe=`#version 300 es
in vec2 position;

void main() {
  gl_Position = vec4(position, 0.0, 1.0);
}
`,De=`#version 300 es
precision highp float;

uniform vec2      iResolution;
uniform float     iTime;
uniform sampler2D iChannel0;
uniform sampler2D iChannel1;
uniform sampler2D iMask;

out vec4 fragColor;

vec2 distortUv(vec2 uv) {
  vec2 noiseUv = uv * 2.2;
  vec2 noiseOffset = texture(iChannel1, noiseUv).xy - 0.5;

  return uv + noiseOffset * 0.012;
}

vec4 blur21(sampler2D tex, vec2 uv, float radiusPx) {
  vec2 px = radiusPx / iResolution;
  vec4 color = vec4(0.0);

  color += texture(tex, uv) * 0.12;

  color += texture(tex, uv + px * vec2(1.0, 0.0)) * 0.08;
  color += texture(tex, uv + px * vec2(-1.0, 0.0)) * 0.08;
  color += texture(tex, uv + px * vec2(0.0, 1.0)) * 0.08;
  color += texture(tex, uv + px * vec2(0.0, -1.0)) * 0.08;

  color += texture(tex, uv + px * vec2(1.0, 1.0)) * 0.065;
  color += texture(tex, uv + px * vec2(-1.0, 1.0)) * 0.065;
  color += texture(tex, uv + px * vec2(1.0, -1.0)) * 0.065;
  color += texture(tex, uv + px * vec2(-1.0, -1.0)) * 0.065;

  color += texture(tex, uv + px * vec2(2.0, 0.0)) * 0.045;
  color += texture(tex, uv + px * vec2(-2.0, 0.0)) * 0.045;
  color += texture(tex, uv + px * vec2(0.0, 2.0)) * 0.045;
  color += texture(tex, uv + px * vec2(0.0, -2.0)) * 0.045;

  color += texture(tex, uv + px * vec2(3.0, 1.0)) * 0.025;
  color += texture(tex, uv + px * vec2(-3.0, 1.0)) * 0.025;
  color += texture(tex, uv + px * vec2(3.0, -1.0)) * 0.025;
  color += texture(tex, uv + px * vec2(-3.0, -1.0)) * 0.025;

  return color;
}

vec3 filmGrain(vec2 uv) {
  vec2 coarseUv = uv * (iResolution.xy / 260.0) + vec2(iTime * 0.035, -iTime * 0.028);
  vec2 fineUv = uv * (iResolution.xy / 120.0) + vec2(-iTime * 0.055, iTime * 0.041);

  vec3 coarse = texture(iChannel1, coarseUv).rgb - 0.5;
  float fine = texture(iChannel1, fineUv).r - 0.5;
  vec3 chroma = vec3(coarse.r, coarse.g * 0.9, coarse.b * 1.1);

  return chroma * 0.95 + fine * 0.65;
}

void main() {
  vec2 screenUv = gl_FragCoord.xy / iResolution.xy;
  screenUv.y = 1.0 - screenUv.y;

  vec2 imageUv = screenUv;

  vec4 frostedImage = blur21(iChannel0, distortUv(imageUv), 42.0);
  vec4 clearImage = texture(iChannel0, imageUv);

  float mask = texture(iMask, screenUv).a;

  float cloudNoise = texture(iChannel1, screenUv * 7.0).r;
  float fineNoise = texture(iChannel1, screenUv * 22.0).r;

  float revealMask = smoothstep(
    0.04,
    0.95,
    mask + cloudNoise * 0.08 + fineNoise * 0.035
  );

  frostedImage.rgb = mix(frostedImage.rgb, vec3(0.70, 0.76, 0.78), 0.18);
  frostedImage.rgb *= 0.96;

  vec4 mixed = mix(frostedImage, clearImage, revealMask);

  float grainAmount = mix(0.24, 0.12, revealMask);
  mixed.rgb += filmGrain(screenUv) * grainAmount;

  vec2 vignetteDelta = screenUv - 0.5;
  float vignette = smoothstep(0.85, 0.25, dot(vignetteDelta, vignetteDelta) * 1.35);
  mixed.rgb *= mix(0.96, 1.0, vignette);

  fragColor = vec4(clamp(mixed.rgb, 0.0, 1.0), 1.0);
}
`;function $(e,a,n){const r=e.createShader(a);if(e.shaderSource(r,n),e.compileShader(r),!e.getShaderParameter(r,e.COMPILE_STATUS)){const i=e.getShaderInfoLog(r)||"Shader compilation failed.";throw e.deleteShader(r),new Error(i)}return r}function Se(e,a,n){const r=$(e,e.VERTEX_SHADER,a),i=$(e,e.FRAGMENT_SHADER,n),c=e.createProgram();if(e.attachShader(c,r),e.attachShader(c,i),e.linkProgram(c),!e.getProgramParameter(c,e.LINK_STATUS)){const d=e.getProgramInfoLog(c)||"Program linking failed.";throw e.deleteShader(r),e.deleteShader(i),e.deleteProgram(c),new Error(d)}return e.deleteShader(r),e.deleteShader(i),c}function ye(e){return typeof e=="string"?e:e?.src?e.src:e}function Me(e){return!(typeof e!="string"||e.startsWith("data:")||e.startsWith("blob:"))}function J(e){return new Promise((a,n)=>{if(e instanceof HTMLImageElement){e.complete?a(e):(e.onload=()=>a(e),e.onerror=n);return}const r=ye(e);if(!r){n(new Error("A valid image URL is required."));return}const i=new Image;Me(r)&&(i.crossOrigin="anonymous",i.referrerPolicy="no-referrer"),i.onload=()=>a(i),i.onerror=()=>{n(new Error(`Unable to load texture image: ${r}. If this is a remote public URL, the server must allow CORS for WebGL textures.`))},i.src=r})}function Q(e,a,n,r=!1){const i=e.createTexture();return e.activeTexture(e.TEXTURE0+n),e.bindTexture(e.TEXTURE_2D,i),e.pixelStorei(e.UNPACK_FLIP_Y_WEBGL,!1),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,a),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,r?e.REPEAT:e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,r?e.REPEAT:e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),i}function Ce(e,a,n){const r=e.createTexture();return e.activeTexture(e.TEXTURE0+n),e.bindTexture(e.TEXTURE_2D,r),e.pixelStorei(e.UNPACK_FLIP_Y_WEBGL,!1),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,a),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),r}function Xe(e,a,n){return e>=n.left&&e<=n.right&&a>=n.top&&a<=n.bottom}function Z(e,a,n){return{x:(e-n.left)/n.width,y:(a-n.top)/n.height}}function Fe(e,a,n,r,i){const c=e.createRadialGradient(a,n,r*.1,a,n,i);c.addColorStop(0,"rgba(255,255,255,1)"),c.addColorStop(.35,"rgba(255,255,255,0.72)"),c.addColorStop(1,"rgba(255,255,255,0)"),e.globalCompositeOperation="source-over",e.fillStyle=c,e.beginPath(),e.arc(a,n,i,0,Math.PI*2),e.fill()}function X(e,a,n,r){const i=Number(e);return Number.isFinite(i)?Math.min(n,Math.max(a,i)):r}function ke({iChannel0:e="https://picsum.photos/seed/hover7/800/1000",iChannel1:a="https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/interactive-blur-reveal-noise.png",mouseRadius:n=G,mouseInteraction:r=!0,duration:i=M,className:c,style:d}){const E=y.useRef(null),u=y.useRef({mouseRadius:G,mouseInteraction:!0,duration:M});y.useEffect(()=>{u.current={mouseRadius:X(n,40,420,G),mouseInteraction:r,duration:X(i,.08,1.5,M)}},[i,r,n]);const m=y.useRef({isInside:!1,targetX:P,targetY:P,x:P,y:P,previousX:P,previousY:P,lastTime:0,lastMoveTime:0,hasDrawn:!1});y.useEffect(()=>{let T=!1,f=null,_;async function I(){if(!E.current)return;const l=E.current;if(!l)return;const t=l.getContext("webgl2",{alpha:!1,antialias:!1,preserveDrawingBuffer:!1});if(!t){console.error("WebGL2 is required for this shader.");return}const x=document.createElement("canvas"),v=x.getContext("2d",{alpha:!0,willReadFrequently:!1});if(!v)return;const L=Se(t,Pe,De),F=t.createBuffer(),B=t.getAttribLocation(L,"position"),re=t.getUniformLocation(L,"iResolution"),ne=t.getUniformLocation(L,"iTime"),oe=t.getUniformLocation(L,"iChannel0"),ie=t.getUniformLocation(L,"iChannel1"),ae=t.getUniformLocation(L,"iMask");t.useProgram(L),t.bindBuffer(t.ARRAY_BUFFER,F),t.bufferData(t.ARRAY_BUFFER,Ue,t.STATIC_DRAW),t.enableVertexAttribArray(B),t.vertexAttribPointer(B,2,t.FLOAT,!1,0,0);const[se,ce]=await Promise.all([J(e),J(we)]);if(T){t.deleteBuffer(F),t.deleteProgram(L);return}const ue=Q(t,se,q),fe=Q(t,ce,K,!0),N=Ce(t,x,C);t.uniform1i(oe,q),t.uniform1i(ie,K),t.uniform1i(ae,C);function le(){const s=Math.min(window.devicePixelRatio||1,2),o=Math.floor(window.innerWidth*s),R=Math.floor(window.innerHeight*s);l.width===o&&l.height===R||(l.width=o,l.height=R,l.style.width="100vw",l.style.height="100vh",x.width=o,x.height=R,v.clearRect(0,0,x.width,x.height),t.viewport(0,0,l.width,l.height),t.activeTexture(t.TEXTURE0+C),t.bindTexture(t.TEXTURE_2D,N),t.texImage2D(t.TEXTURE_2D,0,t.RGBA,t.RGBA,t.UNSIGNED_BYTE,x))}function de(s,o){const R=l.getBoundingClientRect(),p=m.current,A=Xe(s,o,R);if(p.isInside=A,!A)return;const w=Z(s,o,R);p.targetX=w.x,p.targetY=w.y,p.lastMoveTime=performance.now()}function k(s){de(s.clientX,s.clientY)}function W(s){if(!s.relatedTarget){const o=m.current;o.isInside=!1,o.hasDrawn=!1}}function ve(s,o){const R=u.current.duration*1e3,p=s-o.lastMoveTime,A=X(j*(M/u.current.duration),.015,.22,j),w=X(z*(M/u.current.duration),.003,.08,z),S=p>R?A:w;v.save(),v.globalCompositeOperation="destination-out",v.fillStyle=`rgba(0,0,0,${S})`,v.fillRect(0,0,x.width,x.height),v.restore()}function me(s,o,R){const p=u.current.duration*1e3,A=u.current.mouseRadius,w=A*1.17,S=A*1.05,xe=R-s.lastMoveTime;if(!(u.current.mouseInteraction&&s.isInside&&xe<=p&&o>Ie)){s.hasDrawn=!1;return}const Y=s.x*x.width,V=s.y*x.height,he=s.previousX*x.width,Re=s.previousY*x.height;v.save(),v.globalCompositeOperation="source-over",v.lineCap="round",v.lineJoin="round",v.strokeStyle="rgba(255,255,255,0.72)",v.lineWidth=S,s.hasDrawn&&(v.beginPath(),v.moveTo(he,Re),v.lineTo(Y,V),v.stroke()),Fe(v,Y,V,A,w),v.restore(),s.hasDrawn=!0}function Ee(){t.activeTexture(t.TEXTURE0+C),t.bindTexture(t.TEXTURE_2D,N),t.texSubImage2D(t.TEXTURE_2D,0,0,0,t.RGBA,t.UNSIGNED_BYTE,x)}function Te(){le();const s=performance.now(),o=m.current,R=o.lastTime?Math.min(be,s-o.lastTime):Le;o.lastTime=s;const p=u.current.mouseInteraction?1-Math.pow(ge,R/1e3):0;o.previousX=o.x,o.previousY=o.y,o.x+=(o.targetX-o.x)*p,o.y+=(o.targetY-o.y)*p;const A=o.x-o.previousX,w=o.y-o.previousY,S=Math.hypot(A,w);ve(s,o),me(o,S,s),Ee(),t.clear(t.COLOR_BUFFER_BIT),t.uniform2f(re,l.width,l.height),t.uniform1f(ne,s/1e3),t.drawArrays(t.TRIANGLES,0,6)}return window.addEventListener("pointermove",k,{passive:!0}),window.addEventListener("mouseout",W),f=Ae({root:l,onFrame:Te}),f.start(),()=>{window.removeEventListener("pointermove",k),window.removeEventListener("mouseout",W),f?.destroy(),f=null,t.deleteTexture(ue),t.deleteTexture(fe),t.deleteTexture(N),t.deleteBuffer(F),t.deleteProgram(L)}}const D=()=>{I().then(l=>{if(T){l&&l();return}_=l}).catch(l=>{console.warn("InteractiveBlurReveal could not initialize. The provided texture URL must be directly loadable by the browser and must allow CORS for WebGL.",l?.message||l)})},te=pe(E.current,{onLost:()=>{_?(_(),_=void 0):(f?.destroy(),f=null)},onRestored:()=>{T||D()}});return D(),()=>{T=!0,te(),_?_():(f?.destroy(),f=null)}},[e]);function U(T){if(!r)return;const f=E.current;if(!f)return;const _=f.getBoundingClientRect(),I=m.current,D=Z(T.clientX,T.clientY,_);I.isInside=!0,I.targetX=D.x,I.targetY=D.y,I.lastMoveTime=performance.now()}function b(T){U(T)}function h(T){U(T)}function g(){const T=m.current;T.isInside=!1,T.hasDrawn=!1}return O.jsx(O.Fragment,{children:O.jsx("canvas",{ref:E,"aria-hidden":"true",onPointerEnter:b,onPointerMove:h,onPointerLeave:g,className:c,style:{position:"fixed",inset:0,width:"100vw",height:"100vh",display:"block",...d}})})}export{ke as default};
