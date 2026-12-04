/* empty css                 */import{r as j,j as a}from"./react-CUuyZoC8.js";import{d as q}from"./gsap-dUFMZmcB.js";import{S as U}from"./gsap-scrolltrigger-Kxs70kvg.js";import{R as $}from"./lenis-react-DpPgkFDu.js";import{bh as Z,Z as A,W as J,S as K,O as Q,aO as X,f as Y,i as ee,M as te}from"./three-BzcCX9L2.js";import"./helpers-CUz_VXi_.js";import"./gsap-observer-2bllSsOF.js";function ie(){return typeof window>"u"?!1:window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches??!1}const L=[{number:"01",title:"Design that feels alive",description:"Every component in Hyperiux Vault is built to react, transition, and guide attention naturally-making interfaces feel intentional instead of static."},{number:"02",title:"Motion with meaning",description:"Animations should explain, not distract. Interactions are designed to create clarity, rhythm, and confidence across every screen."},{number:"03",title:"Built for shipping",description:"Reusable structures, clean APIs, and production-ready patterns help ideas move from prototype to launch without rebuilding everything."},{number:"04",title:"Expressive by default",description:"Create visual identity through layout, typography, transitions, and composition-without sacrificing usability or performance."},{number:"05",title:"Human over interface",description:"Technology disappears when experiences feel effortless. The goal is simple: make products people enjoy returning to."}],T=["https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/banana.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/cherry.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/mango.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/pineapple.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/watermelon.png"],ne=`
 varying vec2 vUv;

 void main() {
 vUv = uv;
 gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
 }
`,re=`
 uniform sampler2D u_texture1;
 uniform sampler2D u_texture2;
 uniform float u_progress;
 uniform float u_numSlices;
 uniform vec2 u_resolution;
 uniform float u_gridSize;
 uniform float u_reducedMotion;

 varying vec2 vUv;

 vec2 getPixelatedUv(vec2 uv, vec2 resolution, float gridSize) {
 vec2 gridCount = max(floor(resolution / gridSize), vec2(1.0));
 vec2 cellSize = resolution / gridCount;
 vec2 pixelPos = uv * resolution;
 vec2 cellIndex = floor(pixelPos / cellSize);
 vec2 cellCenter = (cellIndex + 0.5) * cellSize;

 return cellCenter / resolution;
 }

 // Draw grid lines only (transparent background)
 float drawGridLines(vec2 uv, vec2 resolution, float gridSize) {
 vec2 gridCount = max(floor(resolution / gridSize), vec2(1.0));
 vec2 cellSize = resolution / gridCount;
 vec2 pixelPos = uv * resolution;
 float lineWidth = 1.0;

 // Vertical and horizontal lines
 float vLine = step(mod(pixelPos.x, cellSize.x), lineWidth);
 float hLine = step(mod(pixelPos.y, cellSize.y), lineWidth);

 return max(vLine, hLine);
 }

 void main() {
 vec2 uv = vUv;
 vec2 pixelatedUv = getPixelatedUv(uv, u_resolution, u_gridSize);

 // Grid lines (just the lines, transparent elsewhere)
 float gridLine = drawGridLines(uv, u_resolution, u_gridSize);
 vec4 gridColor = vec4(0.0, 0.0, 0.0, gridLine * 0.15); // Semi-transparent black lines

 vec4 texColor;

 if (u_reducedMotion > 0.5) {
 // Reduced motion: plain crossfade, no pixelation/slice-blind motion.
 vec4 tex1 = texture2D(u_texture1, uv);
 vec4 tex2 = texture2D(u_texture2, uv);
 texColor = mix(tex1, tex2, u_progress);
 } else {
 // Number of horizontal slices (blinds)
 float slices = u_numSlices;
 float sliceIndex = floor(uv.y * slices);
 float sliceNorm = sliceIndex / slices;
 float sliceHeight = 1.0 / slices;
 float posInSlice = fract(uv.y * slices);

 // Bottom slices transition first
 float sliceDelay = sliceNorm * 0.6;
 float sliceProgress = smoothstep(sliceDelay, sliceDelay + 0.4, u_progress);

 // Blind collapse effect
 float blindScale = 1.0 - sliceProgress;
 float visibleThreshold = 1.0 - blindScale;

 // Determine which texture to show based on blind position
 if (posInSlice < visibleThreshold) {
 // Collapsed part - show texture2
 texColor = texture2D(u_texture2, pixelatedUv);
 } else {
 // Visible part - show texture1 with slide offset
 vec2 adjustedUV = uv;
 float slideOffset = visibleThreshold * sliceHeight;
 adjustedUV.y = clamp(uv.y - slideOffset, 0.0, 1.0);
 texColor = texture2D(u_texture1, getPixelatedUv(adjustedUV, u_resolution, u_gridSize));
 }
 }

 // Composite: transparent background + grid lines + image
 // Start with grid on transparent background
 vec4 result = gridColor;

 // Blend image on top (image alpha determines visibility)
 result = vec4(
 mix(result.rgb, texColor.rgb, texColor.a),
 max(result.a, texColor.a)
 );

 gl_FragColor = result;
 }
`,E="256px";function z(i){return i?typeof i=="function"?i()??null:typeof i=="object"&&"current"in i?i.current??null:i:null}function se({root:i=null,rootMargin:c=E,threshold:x=0,observeTab:f=!0,observeOffscreen:o=!0,onChange:s}={}){let e=typeof document>"u"?!0:!document.hidden,d=!0,t=!1,l=null;const p=()=>!(t||f&&!e||o&&z(i)&&!d);let v=p();const n=()=>{if(t)return;const m=p();m!==v&&(v=m,s?.(m))},r=()=>{e=!document.hidden,n()};f&&typeof document<"u"&&document.addEventListener("visibilitychange",r);const b=()=>{if(!o||typeof IntersectionObserver>"u")return;const m=z(i);m&&(l=new IntersectionObserver(I=>{for(const u of I)d=u.isIntersecting;n()},{rootMargin:c,threshold:x}),l.observe(m))};return b(),{get isActive(){return p()},observe(m){t||(m!=null&&(i=m),l&&(l.disconnect(),l=null),d=!0,b(),n())},destroy(){t||(t=!0,f&&typeof document<"u"&&document.removeEventListener("visibilitychange",r),l&&(l.disconnect(),l=null))}}}function ae({onFrame:i,root:c=null,rootMargin:x=E,threshold:f=0,observeTab:o=!0,observeOffscreen:s=!0}){if(typeof i!="function")throw new TypeError("createSuspendedRaf: onFrame is required");let e=null,d=!1,t=!1;const l=()=>{e!=null&&(cancelAnimationFrame(e),e=null)},p=r=>{e=null,!(t||!d||!n.isActive)&&(i(r),!t&&d&&n.isActive&&(e=requestAnimationFrame(p)))},v=()=>{t||(d&&n.isActive?e==null&&(e=requestAnimationFrame(p)):l())},n=se({root:c,rootMargin:x,threshold:f,observeTab:o,observeOffscreen:s,onChange:v});return{start(){t||(d=!0,v())},stop(){d=!1,l()},get isRunning(){return d},get isActive(){return n.isActive},observe(r){n.observe(r),v()},destroy(){t||(t=!0,d=!1,l(),n.destroy())}}}q.registerPlugin(U);const oe=(i,c)=>new Promise((x,f)=>{const o=new Image;o.crossOrigin="anonymous",o.onload=()=>{const s=document.createElement("canvas");s.width=c,s.height=c;const e=s.getContext("2d");e.clearRect(0,0,c,c),e.drawImage(o,0,0,c,c),x(s)},o.onerror=f,o.src=i});function le({wrapperRef:i,gridSize:c=16,numSlices:x=32,canvasSize:f=599}){const o=j.useRef(null),s=j.useRef(!1);return j.useEffect(()=>{const e=o.current,d=i?.current;if(!e||!d||s.current)return;s.current=!0;let t,l,p,v,n,r=[],b=!0,m=null;const u=(()=>{if(typeof window>"u")return f;const g=f/599;return window.innerWidth<640?Math.round(320*g):window.innerWidth<768?Math.round(420*g):f})(),F=ie(),D=g=>{if(!b||!e)return;r=g,e.style.width=`${u}px`,e.style.height=`${u}px`,t=new J({alpha:!0,antialias:!0}),t.setSize(u,u),t.setPixelRatio(Math.min(window.devicePixelRatio,2)),t.setClearColor(0,0),e.innerHTML="",e.appendChild(t.domElement),l=new K,p=new Q(-u/2,u/2,u/2,-u/2,-1,1);const M=new X(u,u);n=new Y({uniforms:{u_texture1:{value:r[0]},u_texture2:{value:r[1]||r[0]},u_progress:{value:0},u_numSlices:{value:x},u_resolution:{value:new ee(u,u)},u_gridSize:{value:c},u_reducedMotion:{value:F?1:0}},vertexShader:ne,fragmentShader:re,transparent:!0}),v=new te(M,n),l.add(v);const S=T.length,h=window.innerHeight,H=h;U.create({trigger:d,start:"top top",end:"bottom bottom",scrub:!0,onUpdate:V=>{const k=e.getBoundingClientRect(),N=k.top,P=k.bottom,O=k.height||u,G=d.offsetHeight,W=V.progress*(G-h);let w=0,y=0;for(let _=1;_<S;_++){const C=_*H-W;if(C<=P&&C>=N){w=_-1,y=(P-C)/O;break}else C<N&&(w=_-1,y=1)}w=Math.max(0,Math.min(w,r.length-2)),y=Math.max(0,Math.min(1,y));const B=w,R=Math.min(w+1,r.length-1);y>=1?(n.uniforms.u_texture1.value=r[R],n.uniforms.u_texture2.value=r[Math.min(R+1,r.length-1)],n.uniforms.u_progress.value=0):(n.uniforms.u_texture1.value=r[B],n.uniforms.u_texture2.value=r[R],n.uniforms.u_progress.value=y)}}),m=ae({root:e,onFrame:()=>{b&&t.render(l,p)}}),m.start()};return(async()=>{try{const M=(await Promise.all(T.map(S=>oe(S,u)))).map(S=>{const h=new Z(S);return h.needsUpdate=!0,h.minFilter=A,h.magFilter=A,h});D(M)}catch(g){console.error("Error loading images:",g)}})(),()=>{b=!1,s.current=!1,m&&(m.destroy(),m=null),t&&(t.dispose(),t.forceContextLoss()),r.forEach(g=>g?.dispose()),e&&(e.innerHTML="")}},[i,c,x,f]),a.jsx("div",{ref:o,className:"max-sm:-translate-y-20 border-r border-t border-black/20"})}function be({bgColor:i="#F5F5F0",gridSize:c=16,numSlices:x=32,canvasSize:f=599}){const o=j.useRef(null);return a.jsx($,{root:!0,options:{autoRaf:!0,duration:1.5},children:a.jsxs("main",{className:"min-h-screen text-black",style:{backgroundColor:i},children:[a.jsxs("div",{ref:o,className:"relative",style:{height:`${L.length*100}vh`},children:[a.jsx("div",{className:"sticky top-0 overflow-hidden h-screen w-full flex items-center justify-center z-30 max-md:items-center",children:a.jsx(le,{wrapperRef:o,gridSize:c,numSlices:x,canvasSize:f})}),a.jsx("div",{className:"absolute inset-0 z-30 pointer-events-none px-10 max-lg:px-6 ",children:L.map((s,e)=>a.jsx("div",{className:"h-screen flex py-24 max-md:py-10 border-t border-black/40 max-lg:pb-20 max-md:pb-20 ",children:a.jsxs("div",{className:"w-full h-full mx-auto px-16 max-lg:px-0 max-md:px-0 flex flex-row justify-between items-start max-md:flex-col max-md:justify-end max-md:items-center pb-0 max-md:pb-0",children:[a.jsxs("div",{className:"w-80 shrink-0 flex flex-col items-start text-left max-lg:w-[40%] max-md:w-full max-md:items-center max-md:text-center",children:[a.jsx("span",{className:"text-[1.5vw] tracking-wider text-black/40 block mb-2 max-lg:text-[3vw] max-md:text-[5vw]",children:s.number}),a.jsx("h2",{className:"text-[3.5vw] max-lg:text-[7vw] max-md:text-[9vw] leading-[1.05] font-normal",style:{fontFamily:'"Times New Roman", Georgia, serif'},children:s.title}),a.jsx("p",{className:"hidden max-md:block mt-4 text-[1.2vw] leading-[1.2] max-lg:text-[2.5vw] max-md:text-[4.2vw] text-black/60 max-w-70",children:s.description})]}),a.jsx("div",{className:"w-125 shrink-0 max-lg:hidden"}),a.jsx("div",{className:"w-70 shrink-0 mt-auto max-lg:w-[50%] max-md:hidden",children:a.jsx("p",{className:"text-[1.2vw] leading-[1.2] max-lg:text-[2.5vw] max-md:text-[3vw]   text-black/60 text-right",children:s.description})})]})},e))})]}),a.jsx("div",{className:"w-full h-px bg-black/10"})]})})}export{be as default};
