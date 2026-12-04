/* empty css                 */import{r as k,j as l}from"./react-CUuyZoC8.js";import{d as q}from"./gsap-dUFMZmcB.js";import{S as U}from"./gsap-scrolltrigger-Kxs70kvg.js";import{R as $}from"./lenis-react-DpPgkFDu.js";import{bh as K,Z as T,W as Z,S as J,O as Q,aO as X,f as Y,i as ee,M as te}from"./three-BzcCX9L2.js";import"./helpers-CUz_VXi_.js";import"./gsap-observer-2bllSsOF.js";function ie(){return typeof window>"u"?!1:window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches??!1}const re=[{number:"01",title:"Design that feels alive",description:"Every component in Hyperiux Vault is built to react, transition, and guide attention naturally-making interfaces feel intentional instead of static."},{number:"02",title:"Motion with meaning",description:"Animations should explain, not distract. Interactions are designed to create clarity, rhythm, and confidence across every screen."},{number:"03",title:"Built for shipping",description:"Reusable structures, clean APIs, and production-ready patterns help ideas move from prototype to launch without rebuilding everything."},{number:"04",title:"Expressive by default",description:"Create visual identity through layout, typography, transitions, and composition-without sacrificing usability or performance."},{number:"05",title:"Human over interface",description:"Technology disappears when experiences feel effortless. The goal is simple: make products people enjoy returning to."}],R=["https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/banana.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/cherry.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/mango.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/pineapple.png","https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images/pixelated-image/watermelon.png"],ne=`
 varying vec2 vUv;

 void main() {
 vUv = uv;
 gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
 }
`,se=`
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
`,E="256px";function z(n){return n?typeof n=="function"?n()??null:typeof n=="object"&&"current"in n?n.current??null:n:null}function ae({root:n=null,rootMargin:c=E,threshold:x=0,observeTab:u=!0,observeOffscreen:o=!0,onChange:m}={}){let s=typeof document>"u"?!0:!document.hidden,a=!0,e=!1,t=null;const i=()=>!(e||u&&!s||o&&z(n)&&!a);let g=i();const f=()=>{if(e)return;const r=i();r!==g&&(g=r,m?.(r))},v=()=>{s=!document.hidden,f()};u&&typeof document<"u"&&document.addEventListener("visibilitychange",v);const p=()=>{if(!o||typeof IntersectionObserver>"u")return;const r=z(n);r&&(t=new IntersectionObserver(_=>{for(const b of _)a=b.isIntersecting;f()},{rootMargin:c,threshold:x}),t.observe(r))};return p(),{get isActive(){return i()},observe(r){e||(r!=null&&(n=r),t&&(t.disconnect(),t=null),a=!0,p(),f())},destroy(){e||(e=!0,u&&typeof document<"u"&&document.removeEventListener("visibilitychange",v),t&&(t.disconnect(),t=null))}}}function oe({onFrame:n,root:c=null,rootMargin:x=E,threshold:u=0,observeTab:o=!0,observeOffscreen:m=!0}){if(typeof n!="function")throw new TypeError("createSuspendedRaf: onFrame is required");let s=null,a=!1,e=!1;const t=()=>{s!=null&&(cancelAnimationFrame(s),s=null)},i=v=>{s=null,!(e||!a||!f.isActive)&&(n(v),!e&&a&&f.isActive&&(s=requestAnimationFrame(i)))},g=()=>{e||(a&&f.isActive?s==null&&(s=requestAnimationFrame(i)):t())},f=ae({root:c,rootMargin:x,threshold:u,observeTab:o,observeOffscreen:m,onChange:g});return{start(){e||(a=!0,g())},stop(){a=!1,t()},get isRunning(){return a},get isActive(){return f.isActive},observe(v){f.observe(v),g()},destroy(){e||(e=!0,a=!1,t(),f.destroy())}}}q.registerPlugin(U);const le=(n,c)=>new Promise((x,u)=>{const o=new Image;o.crossOrigin="anonymous",o.onload=()=>{const m=document.createElement("canvas");m.width=c,m.height=c;const s=m.getContext("2d");s.clearRect(0,0,c,c),s.drawImage(o,0,0,c,c),x(m)},o.onerror=u,o.src=n});function ce({wrapperRef:n,gridSize:c=16,numSlices:x=32,canvasSize:u=599,images:o=R}){const m=o.join("|"),s=k.useRef(null),a=k.useRef(!1);return k.useEffect(()=>{const e=s.current,t=n?.current;if(!e||!t||a.current)return;a.current=!0;let i,g,f,v,p,r=[],_=!0,b=null;const d=(()=>{if(typeof window>"u")return u;const h=u/599;return window.innerWidth<640?Math.round(320*h):window.innerWidth<768?Math.round(420*h):u})(),F=ie(),D=h=>{if(!_||!e)return;r=h,e.style.width=`${d}px`,e.style.height=`${d}px`,i=new Z({alpha:!0,antialias:!0}),i.setSize(d,d),i.setPixelRatio(Math.min(window.devicePixelRatio,2)),i.setClearColor(0,0),e.innerHTML="",e.appendChild(i.domElement),g=new J,f=new Q(-d/2,d/2,d/2,-d/2,-1,1);const I=new X(d,d);p=new Y({uniforms:{u_texture1:{value:r[0]},u_texture2:{value:r[1]||r[0]},u_progress:{value:0},u_numSlices:{value:x},u_resolution:{value:new ee(d,d)},u_gridSize:{value:c},u_reducedMotion:{value:F?1:0}},vertexShader:ne,fragmentShader:se,transparent:!0}),v=new te(I,p),g.add(v);const C=o.length,w=window.innerHeight,H=w;U.create({trigger:t,start:"top top",end:"bottom bottom",scrub:!0,onUpdate:V=>{const N=e.getBoundingClientRect(),A=N.top,L=N.bottom,O=N.height||d,G=t.offsetHeight,W=V.progress*(G-w);let y=0,S=0;for(let j=1;j<C;j++){const M=j*H-W;if(M<=L&&M>=A){y=j-1,S=(L-M)/O;break}else M<A&&(y=j-1,S=1)}y=Math.max(0,Math.min(y,r.length-2)),S=Math.max(0,Math.min(1,S));const B=y,P=Math.min(y+1,r.length-1);S>=1?(p.uniforms.u_texture1.value=r[P],p.uniforms.u_texture2.value=r[Math.min(P+1,r.length-1)],p.uniforms.u_progress.value=0):(p.uniforms.u_texture1.value=r[B],p.uniforms.u_texture2.value=r[P],p.uniforms.u_progress.value=S)}}),b=oe({root:e,onFrame:()=>{_&&i.render(g,f)}}),b.start()};return(async()=>{try{const I=(await Promise.all(o.map(C=>le(C,d)))).map(C=>{const w=new K(C);return w.needsUpdate=!0,w.minFilter=T,w.magFilter=T,w});D(I)}catch(h){console.error("Error loading images:",h)}})(),()=>{_=!1,a.current=!1,b&&(b.destroy(),b=null),i&&(i.dispose(),i.forceContextLoss()),r.forEach(h=>h?.dispose()),e&&(e.innerHTML="")}},[n,c,x,u,m]),l.jsx("div",{ref:s,className:"max-sm:-translate-y-20 border-r border-t border-black/20"})}function ye({bgColor:n="#F5F5F0",gridSize:c=16,numSlices:x=32,canvasSize:u=599,items:o,textColor:m}){const s=k.useRef(null),a=o&&o.length?o:re.map((t,i)=>({...t,image:R[i]})),e=a.map((t,i)=>t.image||R[i%R.length]);return l.jsx($,{root:!0,options:{autoRaf:!0,duration:1.5},children:l.jsxs("main",{className:"min-h-screen text-black",style:{backgroundColor:n,...m?{color:m}:{}},children:[l.jsxs("div",{ref:s,className:"relative",style:{height:`${a.length*100}vh`},children:[l.jsx("div",{className:"sticky top-0 overflow-hidden h-screen w-full flex items-center justify-center z-30 max-md:items-center",children:l.jsx(ce,{wrapperRef:s,gridSize:c,numSlices:x,canvasSize:u,images:e})}),l.jsx("div",{className:"absolute inset-0 z-30 pointer-events-none px-10 max-lg:px-6 ",children:a.map((t,i)=>l.jsx("div",{"data-rbb-part":"section",className:"h-screen flex py-24 max-md:py-10 border-t border-black/40 max-lg:pb-20 max-md:pb-20 ",children:l.jsxs("div",{className:"w-full h-full mx-auto px-16 max-lg:px-0 max-md:px-0 flex flex-row justify-between items-start max-md:flex-col max-md:justify-end max-md:items-center pb-0 max-md:pb-0",children:[l.jsxs("div",{className:"w-80 shrink-0 flex flex-col items-start text-left max-lg:w-[40%] max-md:w-full max-md:items-center max-md:text-center",children:[l.jsx("span",{"data-rbb-part":"number",className:"text-[1.5vw] tracking-wider text-black/40 block mb-2 max-lg:text-[3vw] max-md:text-[5vw]",children:t.number}),l.jsx("h2",{"data-rbb-part":"title",className:"text-[3.5vw] max-lg:text-[7vw] max-md:text-[9vw] leading-[1.05] font-normal",style:{fontFamily:'"Times New Roman", Georgia, serif'},children:t.title}),l.jsx("p",{"data-rbb-part":"descriptionMobile",className:"hidden max-md:block mt-4 text-[1.2vw] leading-[1.2] max-lg:text-[2.5vw] max-md:text-[4.2vw] text-black/60 max-w-70",children:t.description})]}),l.jsx("div",{className:"w-125 shrink-0 max-lg:hidden"}),l.jsx("div",{className:"w-70 shrink-0 mt-auto max-lg:w-[50%] max-md:hidden",children:l.jsx("p",{"data-rbb-part":"description",className:"text-[1.2vw] leading-[1.2] max-lg:text-[2.5vw] max-md:text-[3vw]   text-black/60 text-right",children:t.description})})]})},i))})]}),l.jsx("div",{className:"w-full h-px bg-black/10"})]})})}export{ye as default};
