/* empty css                 */import{h as y,C as w,a as M,i as P,b as C,j as D,T as F}from"./r3f-DIY3qSmT.js";import{r as t,j as a}from"./react-CUuyZoC8.js";import{d as j}from"./gsap-dUFMZmcB.js";import{S as k,f as E,i as I,ae as L,a5 as N,e as U}from"./three-BzcCX9L2.js";import"./postprocessing-CDGqX-ie.js";import"./helpers-CUz_VXi_.js";const A=""+new URL("roboto-flex-troika-idJciCNb.woff",import.meta.url).href;y({defaultFontURL:new URL(A,import.meta.url).href});const p={ringCount:5,countPerRing:10,ringRadius:2,ringStartScale:.01,ringEndScale:8,ringRotateSpeed:1.2,ringFadeInPhase:.1,ringFullVisiblePhase:.7,ringFadeOutPhase:.9,ringFontSize:.5,ringLetterSpacing:-.05,textColor:"#ffffff",crossfadeDuration:2,canvasFadeDuration:500,tunnelFadeOutDelay:5,loaderTickInterval:40,loaderStartDelay:1200,backgroundColor:"#000000"};function T(u,d,r,e){const l=Number(u);return Number.isFinite(l)?Math.min(r,Math.max(d,l)):e}function O({digitCount:u=p.ringCount*p.countPerRing,speed:d=1,depth:r=900,textColor:e=p.textColor,backgroundColor:l=p.backgroundColor}={}){const n=Math.round(T(u,0,540,p.ringCount*p.countPerRing)),h=n>0?p.ringCount:0,m=h?Math.max(1,Math.ceil(n/h)):0,s=T(d,.1,5,1),i=T(r,120,2700,900)/900;return{...p,countPerRing:m,ringEndScale:p.ringEndScale*i,ringRotateSpeed:p.ringRotateSpeed*s,loaderTickInterval:p.loaderTickInterval/s,loaderStartDelay:p.loaderStartDelay/s,crossfadeDuration:p.crossfadeDuration/s,tunnelFadeOutDelay:p.tunnelFadeOutDelay/s,textColor:e,backgroundColor:l}}function z({index:u,loaderValue:d,tunnelPhaseRef:r,config:e}){const l=t.useRef(null),n=t.useRef(null),h=t.useRef(null),m=u%2===0?1:-1,s=t.useRef(typeof window<"u"&&(window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches??!1)),i=t.useMemo(()=>new N({color:new U(e.textColor),transparent:!0,opacity:0,depthWrite:!1}),[e.textColor]);return t.useEffect(()=>(h.current=i,()=>{h.current=null,i.dispose()}),[i]),t.useEffect(()=>{const f=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!f)return;const o=c=>{s.current=c.matches};return s.current=f.matches,f.addEventListener?.("change",o),()=>f.removeEventListener?.("change",o)},[]),C((f,o)=>{if(!l.current||!n.current)return;const c=h.current;if(!c)return;const v=f.clock.getElapsedTime(),x=.25*(e.ringRotateSpeed/p.ringRotateSpeed),S=v*x-u/e.ringCount;if(S<0)l.current.scale.set(.001,.001,.001),c.opacity=0;else{const b=S%1,R=Math.pow(b,3)*e.ringEndScale+e.ringStartScale;l.current.scale.set(R,R,R);let g=0;b<e.ringFadeInPhase?g=b/e.ringFadeInPhase:b<=e.ringFullVisiblePhase?g=1:b<=e.ringFadeOutPhase?g=1-(b-e.ringFullVisiblePhase)/(e.ringFadeOutPhase-e.ringFullVisiblePhase):g=0,c.opacity=g*(1-r.current)}s.current||(n.current.rotation.z+=o*e.ringRotateSpeed*m)}),a.jsx("group",{ref:l,position:[0,0,-u*.01],children:a.jsx("group",{ref:n,children:Array.from({length:e.countPerRing}).map((f,o)=>{const c=o/e.countPerRing*Math.PI*2,v=Math.cos(c)*e.ringRadius,x=Math.sin(c)*e.ringRadius;return a.jsx(F,{position:[v,x,0],rotation:[0,0,c-Math.PI/2],fontSize:e.ringFontSize,anchorX:"center",anchorY:"middle",letterSpacing:e.ringLetterSpacing,material:i,children:d.toString().padStart(2,"0")},o)})})})}function V({loaderValue:u,tunnelPhaseRef:d,config:r}){return a.jsxs(a.Fragment,{children:[a.jsx("color",{attach:"background",args:[r.backgroundColor]}),Array.from({length:r.ringCount}).map((e,l)=>a.jsx(z,{index:l,loaderValue:u,tunnelPhaseRef:d,config:r},l))]})}function _({children:u,active:d,tunnelPhaseRef:r}){const{gl:e,camera:l,size:n,viewport:h}=M(),m=t.useMemo(()=>new k,[]),s=P(n.width,n.height,{samples:0,depth:!1}),i=t.useRef(null),f=t.useRef(typeof window<"u"&&(window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches??!1));t.useEffect(()=>{const c=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!c)return;const v=x=>{f.current=x.matches};return f.current=c.matches,c.addEventListener?.("change",v),()=>c.removeEventListener?.("change",v)},[]);const o=t.useMemo(()=>new E({depthTest:!1,depthWrite:!1,transparent:!0,uniforms:{tDiffuse:{value:s.texture},uTime:{value:0},uStrength:{value:10.5},uResolution:{value:new I(n.width,n.height)},uTunnelPhase:{value:0}},vertexShader:`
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
 `}),[s.texture,n.width,n.height]);return t.useEffect(()=>{i.current=o,i.current.uniforms.uResolution.value.set(n.width,n.height)},[o,n.width,n.height]),t.useEffect(()=>()=>{i.current=null,o.dispose()},[o]),C(c=>{e.setRenderTarget(s),e.clear(!0,!0,!0),e.render(m,l),e.setRenderTarget(null);const v=i.current;v&&(v.uniforms.uTime.value=c.clock.getElapsedTime(),v.uniforms.uTunnelPhase.value=r.current,v.uniforms.uStrength.value=f.current?0:L.lerp(5.5,1,r.current))}),a.jsxs(a.Fragment,{children:[D(u,m),a.jsx("group",{children:u}),a.jsxs("mesh",{scale:[h.width,h.height,1],position:[0,0,0],renderOrder:10,children:[a.jsx("planeGeometry",{args:[1,1,48,48]}),a.jsx("primitive",{object:o,attach:"material"})]})]})}function q({loaderValue:u,onComplete:d,config:r}){const[e,l]=t.useState(!1),n=t.useRef(null),h=t.useRef(!1),m=t.useRef(0);return t.useEffect(()=>{let s,i;if(u>=100&&!h.current){h.current=!0,l(!0);let f=0;const o=r.crossfadeDuration,c=()=>{f+=1/60,m.current=Math.min(f/o,1),f<o?s=requestAnimationFrame(c):i=setTimeout(()=>{if(d){d();return}n.current&&j.to(n.current,{opacity:0,duration:r.canvasFadeDuration/1e3,ease:"power3.inOut"})},r.tunnelFadeOutDelay)};requestAnimationFrame(c)}return()=>{s!==void 0&&cancelAnimationFrame(s),i!==void 0&&clearTimeout(i)}},[u,d]),a.jsx("div",{ref:n,className:"h-full w-full",style:{backgroundColor:r.backgroundColor},children:a.jsxs(w,{dpr:1,orthographic:!0,camera:{zoom:100,position:[0,0,10]},gl:{powerPreference:"high-performance"},children:[a.jsx("color",{attach:"background",args:[r.backgroundColor]}),a.jsx(_,{active:e,tunnelPhaseRef:m,children:a.jsx(V,{loaderValue:u,tunnelPhaseRef:m,config:r})})]})})}function W({children:u,onComplete:d,config:r}){const[e,l]=t.useState(0),[n,h]=t.useState(!1),m=t.useMemo(()=>O(r),[r]);t.useEffect(()=>{let i;const f=setTimeout(()=>{i=setInterval(()=>{l(o=>o>=100?100:o+1)},m.loaderTickInterval)},m.loaderStartDelay);return()=>{clearTimeout(f),i&&clearInterval(i)}},[m.loaderStartDelay,m.loaderTickInterval]);const s=()=>{h(!0),d&&d()};return a.jsxs("div",{className:"relative h-screen w-full overflow-hidden",children:[u,!n&&a.jsx("div",{className:"absolute inset-0 z-400",children:a.jsx(q,{loaderValue:e,onComplete:s,config:m})})]})}function K({digitCount:u=50,speed:d=1,depth:r=900,textColor:e="#ffffff",backgroundColor:l="#000000",heading:n="HYPERIUX VAULT",replayLabel:h="↻ Replay",hideReplay:m=!1,pageColor:s,headingColor:i}){const[f,o]=t.useState(!1),[c,v]=t.useState(0),x=t.useRef(!1),S=t.useMemo(()=>({digitCount:u,speed:d,depth:r,textColor:e,backgroundColor:l}),[l,r,u,d,e]);t.useEffect(()=>{if(!x.current){x.current=!0;return}o(!1),v(g=>g+1)},[S]);const b=t.useCallback(()=>{o(!0)},[]),R=t.useCallback(()=>{o(!1),v(g=>g+1)},[]);return a.jsx(W,{onComplete:b,config:S,children:a.jsxs("div",{className:"h-screen w-full bg-white",style:s?{backgroundColor:s}:void 0,children:[a.jsx("h2",{"data-rbb-part":"heading",className:"absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-black text-[4vw] font-bold",style:i?{color:i}:void 0,children:n}),!m&&a.jsx("button",{"data-rbb-part":"replay",type:"button",onClick:R,className:`absolute top-[calc(50%+5.5rem)] left-1/2 -translate-x-1/2 -translate-y-1/2
    rounded-full border border-black/10 bg-white/60 px-5 py-2
    text-sm font-medium text-black backdrop-blur-md

    transition-all duration-300
    hover:scale-105 hover:border-black/20 hover:bg-white/80
    active:scale-95
    ${f?"opacity-100":"pointer-events-none opacity-0"}`,children:h})]})},c)}export{K as default};
