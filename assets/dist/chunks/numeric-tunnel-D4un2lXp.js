/* empty css                 */import{h as w,C as y,a as M,i as P,b as C,j as D,T as F}from"./r3f-DIY3qSmT.js";import{r as t,j as a}from"./react-CUuyZoC8.js";import{d as j}from"./gsap-dUFMZmcB.js";import{S as E,f as k,i as I,ae as L,a5 as N,e as U}from"./three-BzcCX9L2.js";import"./postprocessing-CDGqX-ie.js";import"./helpers-CUz_VXi_.js";const A=""+new URL("roboto-flex-troika-idJciCNb.woff",import.meta.url).href;w({defaultFontURL:new URL(A,import.meta.url).href});const v={ringCount:5,countPerRing:10,ringRadius:2,ringStartScale:.01,ringEndScale:8,ringRotateSpeed:1.2,ringFadeInPhase:.1,ringFullVisiblePhase:.7,ringFadeOutPhase:.9,ringFontSize:.5,ringLetterSpacing:-.05,textColor:"#ffffff",crossfadeDuration:2,canvasFadeDuration:500,tunnelFadeOutDelay:5,loaderTickInterval:40,loaderStartDelay:1200,backgroundColor:"#000000"};function R(i,d,r,e){const u=Number(i);return Number.isFinite(u)?Math.min(r,Math.max(d,u)):e}function O({digitCount:i=v.ringCount*v.countPerRing,speed:d=1,depth:r=900,textColor:e=v.textColor,backgroundColor:u=v.backgroundColor}={}){const n=Math.round(R(i,0,540,v.ringCount*v.countPerRing)),m=n>0?v.ringCount:0,h=m?Math.max(1,Math.ceil(n/m)):0,o=R(d,.1,5,1),s=R(r,120,2700,900)/900;return{...v,countPerRing:h,ringEndScale:v.ringEndScale*s,ringRotateSpeed:v.ringRotateSpeed*o,loaderTickInterval:v.loaderTickInterval/o,loaderStartDelay:v.loaderStartDelay/o,crossfadeDuration:v.crossfadeDuration/o,tunnelFadeOutDelay:v.tunnelFadeOutDelay/o,textColor:e,backgroundColor:u}}function z({index:i,loaderValue:d,tunnelPhaseRef:r,config:e}){const u=t.useRef(null),n=t.useRef(null),m=t.useRef(null),h=i%2===0?1:-1,o=t.useRef(typeof window<"u"&&(window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches??!1)),s=t.useMemo(()=>new N({color:new U(e.textColor),transparent:!0,opacity:0,depthWrite:!1}),[e.textColor]);return t.useEffect(()=>(m.current=s,()=>{m.current=null,s.dispose()}),[s]),t.useEffect(()=>{const f=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!f)return;const l=c=>{o.current=c.matches};return o.current=f.matches,f.addEventListener?.("change",l),()=>f.removeEventListener?.("change",l)},[]),C((f,l)=>{if(!u.current||!n.current)return;const c=m.current;if(!c)return;const p=f.clock.getElapsedTime(),x=.25*(e.ringRotateSpeed/v.ringRotateSpeed),T=p*x-i/e.ringCount;if(T<0)u.current.scale.set(.001,.001,.001),c.opacity=0;else{const g=T%1,S=Math.pow(g,3)*e.ringEndScale+e.ringStartScale;u.current.scale.set(S,S,S);let b=0;g<e.ringFadeInPhase?b=g/e.ringFadeInPhase:g<=e.ringFullVisiblePhase?b=1:g<=e.ringFadeOutPhase?b=1-(g-e.ringFullVisiblePhase)/(e.ringFadeOutPhase-e.ringFullVisiblePhase):b=0,c.opacity=b*(1-r.current)}o.current||(n.current.rotation.z+=l*e.ringRotateSpeed*h)}),a.jsx("group",{ref:u,position:[0,0,-i*.01],children:a.jsx("group",{ref:n,children:Array.from({length:e.countPerRing}).map((f,l)=>{const c=l/e.countPerRing*Math.PI*2,p=Math.cos(c)*e.ringRadius,x=Math.sin(c)*e.ringRadius;return a.jsx(F,{position:[p,x,0],rotation:[0,0,c-Math.PI/2],fontSize:e.ringFontSize,anchorX:"center",anchorY:"middle",letterSpacing:e.ringLetterSpacing,material:s,children:d.toString().padStart(2,"0")},l)})})})}function V({loaderValue:i,tunnelPhaseRef:d,config:r}){return a.jsxs(a.Fragment,{children:[a.jsx("color",{attach:"background",args:[r.backgroundColor]}),Array.from({length:r.ringCount}).map((e,u)=>a.jsx(z,{index:u,loaderValue:i,tunnelPhaseRef:d,config:r},u))]})}function _({children:i,active:d,tunnelPhaseRef:r}){const{gl:e,camera:u,size:n,viewport:m}=M(),h=t.useMemo(()=>new E,[]),o=P(n.width,n.height,{samples:0,depth:!1}),s=t.useRef(null),f=t.useRef(typeof window<"u"&&(window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches??!1));t.useEffect(()=>{const c=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!c)return;const p=x=>{f.current=x.matches};return f.current=c.matches,c.addEventListener?.("change",p),()=>c.removeEventListener?.("change",p)},[]);const l=t.useMemo(()=>new k({depthTest:!1,depthWrite:!1,transparent:!0,uniforms:{tDiffuse:{value:o.texture},uTime:{value:0},uStrength:{value:10.5},uResolution:{value:new I(n.width,n.height)},uTunnelPhase:{value:0}},vertexShader:`
 varying vec2 vUv;
 varying float vDeform;
 uniform float uTime;
 uniform float uStrength;
 uniform float uTunnelPhase;
 void main() {
 vUv = uv;
 vec3 pos = position;

 float isLeft = step(0.0, -pos.x);
 float deform = isLeft * (1.0 - (pos.x + 0.5) * 2.0);

 deform *= sin(uTime * 2.4 + pos.y * 7.0 + pos.x * 5.2) * 0.23 * uStrength;
 pos.x += deform * 0.28 * uTunnelPhase;
 pos.z += isLeft * sin(uTime * 1.7 + pos.x * 10.0) * 0.15 * uStrength * uTunnelPhase;

 vDeform = deform * uTunnelPhase;
 gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
 }
 `,fragmentShader:`
 varying vec2 vUv;
 varying float vDeform;
 uniform sampler2D tDiffuse;
 uniform float uTunnelPhase;
 uniform float uTime;
 void main() {
 float aberrationAmount = vDeform * 0.04;
 vec2 offset = vec2(aberrationAmount, 0.0);

 vec4 cr = texture2D(tDiffuse, vUv + offset);
 vec4 cg = texture2D(tDiffuse, vUv);
 vec4 cb = texture2D(tDiffuse, vUv - offset);

 float alpha = max(cr.a, max(cg.a, cb.a));
 vec4 baseColor = vec4(cr.r, cg.g, cb.b, alpha);

 vec3 shiftColor = vec3(
 0.5 + 0.5 * sin(uTime * 3.0 + vUv.y * 10.0),
 0.5 + 0.5 * sin(uTime * 2.0 + vUv.x * 10.0 + 2.0),
 0.5 + 0.5 * sin(uTime * 4.0 + vUv.y * 5.0 + 4.0)
 );

 float shiftIntensity = abs(vDeform) * .2;

 vec3 finalColor = mix(
 baseColor.rgb,
 baseColor.rgb * shiftColor * 2.5 + shiftColor * alpha * 0.3,
 clamp(shiftIntensity, 0.0, 1.0)
 );

 gl_FragColor = vec4(finalColor, alpha * uTunnelPhase);
 }
 `}),[o.texture,n.width,n.height]);return t.useEffect(()=>{s.current=l,s.current.uniforms.uResolution.value.set(n.width,n.height)},[l,n.width,n.height]),t.useEffect(()=>()=>{s.current=null,l.dispose()},[l]),C(c=>{e.setRenderTarget(o),e.clear(!0,!0,!0),e.render(h,u),e.setRenderTarget(null);const p=s.current;p&&(p.uniforms.uTime.value=c.clock.getElapsedTime(),p.uniforms.uTunnelPhase.value=r.current,p.uniforms.uStrength.value=f.current?0:L.lerp(5.5,1,r.current))}),a.jsxs(a.Fragment,{children:[D(i,h),a.jsx("group",{children:i}),a.jsxs("mesh",{scale:[m.width,m.height,1],position:[0,0,0],renderOrder:10,children:[a.jsx("planeGeometry",{args:[1,1,48,48]}),a.jsx("primitive",{object:l,attach:"material"})]})]})}function q({loaderValue:i,onComplete:d,config:r}){const[e,u]=t.useState(!1),n=t.useRef(null),m=t.useRef(!1),h=t.useRef(0);return t.useEffect(()=>{let o,s;if(i>=100&&!m.current){m.current=!0,u(!0);let f=0;const l=r.crossfadeDuration,c=()=>{f+=1/60,h.current=Math.min(f/l,1),f<l?o=requestAnimationFrame(c):s=setTimeout(()=>{if(d){d();return}n.current&&j.to(n.current,{opacity:0,duration:r.canvasFadeDuration/1e3,ease:"power3.inOut"})},r.tunnelFadeOutDelay)};requestAnimationFrame(c)}return()=>{o!==void 0&&cancelAnimationFrame(o),s!==void 0&&clearTimeout(s)}},[i,d]),a.jsx("div",{ref:n,className:"h-full w-full",style:{backgroundColor:r.backgroundColor},children:a.jsxs(y,{dpr:1,orthographic:!0,camera:{zoom:100,position:[0,0,10]},gl:{powerPreference:"high-performance"},children:[a.jsx("color",{attach:"background",args:[r.backgroundColor]}),a.jsx(_,{active:e,tunnelPhaseRef:h,children:a.jsx(V,{loaderValue:i,tunnelPhaseRef:h,config:r})})]})})}function W({children:i,onComplete:d,config:r}){const[e,u]=t.useState(0),[n,m]=t.useState(!1),h=t.useMemo(()=>O(r),[r]);t.useEffect(()=>{let s;const f=setTimeout(()=>{s=setInterval(()=>{u(l=>l>=100?100:l+1)},h.loaderTickInterval)},h.loaderStartDelay);return()=>{clearTimeout(f),s&&clearInterval(s)}},[h.loaderStartDelay,h.loaderTickInterval]);const o=()=>{m(!0),d&&d()};return a.jsxs("div",{className:"relative h-screen w-full overflow-hidden",children:[i,!n&&a.jsx("div",{className:"absolute inset-0 z-400",children:a.jsx(q,{loaderValue:e,onComplete:o,config:h})})]})}function K({digitCount:i=50,speed:d=1,depth:r=900,textColor:e="#ffffff",backgroundColor:u="#000000"}){const[n,m]=t.useState(!1),[h,o]=t.useState(0),s=t.useRef(!1),f=t.useMemo(()=>({digitCount:i,speed:d,depth:r,textColor:e,backgroundColor:u}),[u,r,i,d,e]);t.useEffect(()=>{if(!s.current){s.current=!0;return}m(!1),o(p=>p+1)},[f]);const l=t.useCallback(()=>{m(!0)},[]),c=t.useCallback(()=>{m(!1),o(p=>p+1)},[]);return a.jsx(W,{onComplete:l,config:f,children:a.jsxs("div",{className:"h-screen w-full bg-white",children:[a.jsx("h2",{className:"absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-black text-[4vw] font-bold",children:"HYPERIUX VAULT"}),a.jsx("button",{type:"button",onClick:c,className:`absolute top-[calc(50%+5.5rem)] left-1/2 -translate-x-1/2 -translate-y-1/2
    rounded-full border border-black/10 bg-white/60 px-5 py-2
    text-sm font-medium text-black backdrop-blur-md

    transition-all duration-300
    hover:scale-105 hover:border-black/20 hover:bg-white/80
    active:scale-95
    ${n?"opacity-100":"pointer-events-none opacity-0"}`,children:"↻ Replay"})]})},h)}export{K as default};
