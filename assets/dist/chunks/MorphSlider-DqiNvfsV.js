import{r as a,j as n}from"./react-CUuyZoC8.js";import{d as C}from"./gsap-dUFMZmcB.js";import{R as J,a as Q,P as Z,M as ee,T as j}from"./ogl-tz4nA_Zi.js";import"./helpers-CUz_VXi_.js";const O={melt:0,ripple:1,shear:2,swirl:3},te=[{image:"https://images.unsplash.com/photo-1782977389500-dd7adad33ebe?q=80&w=1600&auto=format&fit=crop",caption:"One"},{image:"https://images.unsplash.com/photo-1781499455083-6ccc3beb20cd?q=80&w=1600&auto=format&fit=crop",caption:"Two"},{image:"https://images.unsplash.com/photo-1776394254711-4a0d7345269a?q=80&w=1600&auto=format&fit=crop",caption:"Three"},{image:"https://images.unsplash.com/photo-1781242629922-6f39cc3671cd?q=80&w=1600&auto=format&fit=crop",caption:"Four"}],re=`
attribute vec2 position;
attribute vec2 uv;
varying vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position, 0.0, 1.0);
}
`,ie=`
precision highp float;

uniform sampler2D tCurrent;
uniform sampler2D tNext;
uniform vec2 uResolution;
uniform vec2 uCurrentSize;
uniform vec2 uNextSize;
uniform float uProgress;
uniform float uDir;
uniform int uMode;
uniform float uIntensity;
uniform float uScale;
uniform float uAberration;
uniform float uDrift;
uniform float uTime;
uniform float uReduce;
uniform vec2 uPointer;
uniform vec3 uOverlay;

varying vec2 vUv;

const float PI = 3.14159265359;

float hash11(float p) {
  p = fract(p * 0.1031);
  p *= p + 33.33;
  p *= p + p;
  return fract(p);
}

float hash21(vec2 p) {
  vec3 p3 = fract(vec3(p.xyx) * 0.1031);
  p3 += dot(p3, p3.yzx + 33.33);
  return fract((p3.x + p3.y) * p3.z);
}

float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * (3.0 - 2.0 * f);
  float a = hash21(i);
  float b = hash21(i + vec2(1.0, 0.0));
  float c = hash21(i + vec2(0.0, 1.0));
  float d = hash21(i + vec2(1.0, 1.0));
  return mix(mix(a, b, u.x), mix(c, d, u.x), u.y);
}

float fbm(vec2 p) {
  float v = 0.0;
  float a = 0.5;
  for (int i = 0; i < 5; i++) {
    v += a * noise(p);
    p *= 2.0;
    a *= 0.5;
  }
  return v;
}

mat2 rot(float a) {
  float s = sin(a);
  float c = cos(a);
  return mat2(c, -s, s, c);
}

vec2 coverUV(vec2 uv, vec2 res, vec2 img) {
  float rA = res.x / max(res.y, 1.0);
  float iA = img.x / max(img.y, 1.0);
  vec2 s = vec2(1.0);
  float ratio = rA / max(iA, 0.0001);
  if (ratio > 1.0) {
    s.y = 1.0 / ratio;
  } else {
    s.x = ratio;
  }
  return (uv - 0.5) * s + 0.5;
}

void main() {
  float p = clamp(uProgress, 0.0, 1.0);
  float env = sin(p * PI);

  vec2 uv = vUv;

  uv += vec2(sin(uTime * 0.25 + uv.y * 4.0), cos(uTime * 0.22 + uv.x * 4.0)) * uDrift * 0.008;
  uv = (uv - 0.5) * (1.0 - uDrift * 0.02 * sin(uTime * 0.4)) + 0.5;

  vec2 uvC = uv;
  vec2 uvN = uv;
  float m = smoothstep(0.0, 1.0, p);

  if (uReduce < 0.5) {
    if (uMode == 3) {
      vec2 c = uv - 0.5;
      float r = length(c);
      float ang = env * uIntensity * 3.5 * (1.0 - r);
      uvC = rot(ang) * c + 0.5;
      uvN = rot(-ang) * c + 0.5;
      m = smoothstep(0.0, 1.0, p);
    } else if (uMode == 1) {
      float d = distance(uv, uPointer);
      float ring = p * 1.6;
      float wave = sin((d - ring) * 30.0) * env;
      vec2 dir = normalize(uv - uPointer + 1e-4);
      vec2 disp = dir * wave * uIntensity * 0.25;
      uvC = uv + disp;
      uvN = uv + disp * 0.6;
      m = 1.0 - smoothstep(ring - 0.03, ring + 0.03, d);
    } else if (uMode == 2) {
      float slices = 14.0;
      float row = floor(uv.y * slices);
      float rnd = hash11(row);
      vec2 disp = vec2((rnd - 0.5) * env * uIntensity * 0.6, 0.0);
      uvC = uv + disp;
      uvN = uv + disp;
      float localX = uDir > 0.0 ? uv.x : 1.0 - uv.x;
      float th = p * 1.5 - 0.25 + (rnd - 0.5) * 0.25;
      m = 1.0 - smoothstep(th - 0.06, th + 0.06, localX);
    } else {
      float nn = fbm(uv * uScale + uTime * 0.03);
      float warp = fbm(uv * uScale * 1.7 - uTime * 0.02);
      vec2 g = vec2(nn, warp) - 0.5;
      uvC = uv + g * uIntensity * 0.5 * p;
      uvN = uv - g * uIntensity * 0.5 * (1.0 - p);
      m = smoothstep(nn - 0.15, nn + 0.15, p);
    }
  }

  vec2 sC = coverUV(uvC, uResolution, uCurrentSize);
  vec2 sN = coverUV(uvN, uResolution, uNextSize);

  float ca = uReduce < 0.5 ? uAberration * env * 0.03 : 0.0;

  vec3 colC = vec3(
    texture2D(tCurrent, sC + vec2(ca, 0.0)).r,
    texture2D(tCurrent, sC).g,
    texture2D(tCurrent, sC - vec2(ca, 0.0)).b
  );
  vec3 colN = vec3(
    texture2D(tNext, sN + vec2(ca, 0.0)).r,
    texture2D(tNext, sN).g,
    texture2D(tNext, sN - vec2(ca, 0.0)).b
  );

  vec3 col = mix(colC, colN, m);

  float vig = smoothstep(1.25, 0.25, length(uv - 0.5));
  col = mix(col, uOverlay, (1.0 - vig) * 0.28);

  gl_FragColor = vec4(col, 1.0);
}
`;function se(u){const t=new Uint8Array(64);for(let r=0;r<16;r++)t[r*4]=24,t[r*4+1]=24,t[r*4+2]=28,t[r*4+3]=255;return new j(u,{image:t,width:4,height:4,generateMipmaps:!1})}function k(u){let e=(u||"#000000").replace("#","");e.length===3&&(e=e.split("").map(r=>r+r).join(""));const t=parseInt(e,16);return[(t>>16&255)/255,(t>>8&255)/255,(t&255)/255]}class ne{constructor(e,t){this.animating=!1,this.dragging=!1,this.dragDir=0,this.tween=null,this.raf=0,this.container=e,this.items=t.items,this.getOptions=t.getOptions,this.onIndexChange=t.onIndexChange,this.reducedMotion=t.reducedMotion,this.current=t.startIndex,this.shownIndex=t.startIndex,this.renderer=new J({alpha:!1,antialias:!0,dpr:Math.min(window.devicePixelRatio||1,t.dprCap)}),this.gl=this.renderer.gl,this.gl.clearColor(.05,.05,.06,1),this.canvas=this.gl.canvas,this.canvas.className="morph-slider-canvas",e.appendChild(this.canvas),this.geometry=new Q(this.gl),this.textures=this.items.map(()=>se(this.gl)),this.sizes=this.items.map(()=>[1,1]);const r=this.getOptions();this.program=new Z(this.gl,{vertex:re,fragment:ie,uniforms:{tCurrent:{value:this.textures[this.current]},tNext:{value:this.textures[this.current]},uResolution:{value:[1,1]},uCurrentSize:{value:this.sizes[this.current]},uNextSize:{value:this.sizes[this.current]},uProgress:{value:0},uDir:{value:1},uMode:{value:O[r.transition]??0},uIntensity:{value:r.intensity},uScale:{value:r.scale},uAberration:{value:r.aberration},uDrift:{value:r.drift},uTime:{value:0},uReduce:{value:this.reducedMotion?1:0},uPointer:{value:[.5,.5]},uOverlay:{value:k(r.overlayColor)}}}),this.mesh=new ee(this.gl,{geometry:this.geometry,program:this.program}),this.boundContextLost=this.onContextLost.bind(this),this.canvas.addEventListener("webglcontextlost",this.boundContextLost,!1),this.resizeObserver=new ResizeObserver(()=>this.resize()),this.resizeObserver.observe(e),this.resize(),this.loadTextures(),this.boundLoop=this.loop.bind(this),this.raf=requestAnimationFrame(this.boundLoop)}loadTextures(){this.items.forEach((e,t)=>{const r=new Image;r.crossOrigin="anonymous",r.src=e.image,r.onload=()=>{const o=new j(this.gl,{generateMipmaps:!1});o.image=r,this.textures[t]=o,this.sizes[t]=[r.naturalWidth||1,r.naturalHeight||1],t===this.current&&(this.program.uniforms.tCurrent.value=o,this.program.uniforms.uCurrentSize.value=this.sizes[t])},r.onerror=()=>{}})}resize(){const e=this.container.getBoundingClientRect(),t=Math.max(e.width,1),r=Math.max(e.height,1);this.renderer.setSize(t,r),this.program.uniforms.uResolution.value=[this.gl.canvas.width,this.gl.canvas.height],this.renderer.render({scene:this.mesh})}syncOptions(){const e=this.getOptions();this.program.uniforms.uMode.value=O[e.transition]??0,this.program.uniforms.uIntensity.value=e.intensity,this.program.uniforms.uScale.value=e.scale,this.program.uniforms.uAberration.value=e.aberration,this.program.uniforms.uDrift.value=e.drift,this.program.uniforms.uOverlay.value=k(e.overlayColor)}loop(e){this.program.uniforms.uTime.value=e*.001,!this.dragging&&!this.animating&&this.syncOptions(),this.renderer.render({scene:this.mesh}),this.raf=requestAnimationFrame(this.boundLoop)}wrap(e){const t=this.items.length;return(e%t+t)%t}prepareNext(e){const t=this.wrap(this.current+e);return this.program.uniforms.tCurrent.value=this.textures[this.current],this.program.uniforms.uCurrentSize.value=this.sizes[this.current],this.program.uniforms.tNext.value=this.textures[t],this.program.uniforms.uNextSize.value=this.sizes[t],this.program.uniforms.uDir.value=e,t}goTo(e){if(this.animating||this.dragging||this.items.length<2)return;const t=this.getOptions();if(!t.loop){const l=this.current+e;if(l<0||l>this.items.length-1)return}this.syncOptions();const r=this.prepareNext(e);this.animating=!0,this.announce(r);const o=this.reducedMotion?Math.min(t.duration,.4):t.duration;this.tween=C.fromTo(this.program.uniforms.uProgress,{value:0},{value:1,duration:o,ease:t.ease,onComplete:()=>this.commit(r)})}announce(e){e!==this.shownIndex&&(this.shownIndex=e,this.onIndexChange(e))}commit(e){this.current=e,this.program.uniforms.tCurrent.value=this.textures[e],this.program.uniforms.uCurrentSize.value=this.sizes[e],this.program.uniforms.uProgress.value=0,this.animating=!1,this.tween=null,this.announce(e)}next(){this.goTo(1)}prev(){this.goTo(-1)}setPointer(e,t){this.program.uniforms.uPointer.value=[e,t]}beginDrag(){return this.animating||this.items.length<2?!1:(this.dragging=!0,this.dragDir=0,this.syncOptions(),!0)}drag(e){if(!this.dragging)return;const t=this.getOptions(),r=e<0?1:-1;if(!t.loop){const l=this.current+r;if(l<0||l>this.items.length-1){this.program.uniforms.uProgress.value=0;return}}r!==this.dragDir&&(this.dragDir=r,this.prepareNext(r));const o=Math.min(Math.abs(e),1);this.program.uniforms.uProgress.value=o,this.announce(o>.5?this.wrap(this.current+r):this.current)}endDrag(){if(!this.dragging)return;this.dragging=!1;const e=this.program.uniforms.uProgress.value;if(this.dragDir===0)return;const t=this.wrap(this.current+this.dragDir),r=this.reducedMotion?.3:.5;this.animating=!0,e>.4?(this.announce(t),this.tween=C.to(this.program.uniforms.uProgress,{value:1,duration:r,ease:"power2.out",onComplete:()=>this.commit(t)})):(this.announce(this.current),this.tween=C.to(this.program.uniforms.uProgress,{value:0,duration:r,ease:"power2.out",onComplete:()=>{this.animating=!1,this.tween=null}}))}onContextLost(e){e.preventDefault(),cancelAnimationFrame(this.raf)}destroy(){cancelAnimationFrame(this.raf),this.tween&&this.tween.kill(),this.resizeObserver.disconnect(),this.canvas.removeEventListener("webglcontextlost",this.boundContextLost),this.textures.forEach(t=>{t&&t.texture&&this.gl.deleteTexture(t.texture)}),this.program&&this.program.program&&this.gl.deleteProgram(this.program.program);const e=this.gl.getExtension("WEBGL_lose_context");e&&e.loseContext(),this.canvas.parentNode&&this.canvas.parentNode.removeChild(this.canvas)}}function le({items:u=te,startIndex:e=0,transition:t="melt",duration:r=1.1,ease:o="power2.inOut",intensity:l=.55,scale:b=2.4,aberration:y=.35,drift:N=.4,autoplay:z=!1,autoplayDelay:D=4,loop:M=!0,radius:A=16,overlayColor:T="#000000",showCaptions:F=!0,showControls:U=!0,showIndicators:$=!0,ariaLabel:q="Image morph slider",prevLabel:X="Previous slide",nextLabel:B="Next slide",slideLabel:W="Go to slide",className:_="",...V}){const f=a.useRef(null),h=a.useRef(null),[c,P]=a.useState(e),[S,L]=a.useState(!1),R=a.useRef({transition:t,duration:r,ease:o,intensity:l,scale:b,aberration:y,drift:N,overlayColor:T,loop:M});R.current={transition:t,duration:r,ease:o,intensity:l,scale:b,aberration:y,drift:N,overlayColor:T,loop:M},a.useEffect(()=>{if(!f.current)return;const i=window.matchMedia("(prefers-reduced-motion: reduce)").matches,s=new ne(f.current,{items:u,startIndex:e,reducedMotion:i,dprCap:2,getOptions:()=>R.current,onIndexChange:P});return h.current=s,P(e),()=>{s.destroy(),h.current=null}},[u,e]);const x=a.useCallback(()=>h.current?.next(),[]),w=a.useCallback(()=>h.current?.prev(),[]);a.useEffect(()=>{if(!z||S)return;const i=window.setTimeout(()=>h.current?.next(),Math.max(D,1)*1e3);return()=>window.clearTimeout(i)},[z,D,S,c]),a.useEffect(()=>{const i=f.current;if(!i)return;let s=0,v=1,d=!1;const I=p=>{const m=i.getBoundingClientRect();v=m.width||1,s=p.clientX;const K=(p.clientX-m.left)/m.width,Y=(p.clientY-m.top)/m.height;if(h.current?.setPointer(K,1-Y),d=h.current?.beginDrag()??!1,d&&i.setPointerCapture)try{i.setPointerCapture(p.pointerId)}catch{}},E=p=>{if(!d)return;const m=(p.clientX-s)/v;h.current?.drag(m)},g=()=>{d&&(d=!1,h.current?.endDrag())};return i.addEventListener("pointerdown",I),i.addEventListener("pointermove",E),i.addEventListener("pointerup",g),i.addEventListener("pointercancel",g),()=>{i.removeEventListener("pointerdown",I),i.removeEventListener("pointermove",E),i.removeEventListener("pointerup",g),i.removeEventListener("pointercancel",g)}},[]);const G=a.useCallback(i=>{i.key==="ArrowRight"?(i.preventDefault(),x()):i.key==="ArrowLeft"&&(i.preventDefault(),w())},[x,w]),H=u.some(i=>i.caption);return n.jsxs("div",{className:`morph-slider ${_}`.trim(),style:{borderRadius:`${A}px`,"--ms-swap":`${(r*.66).toFixed(3)}s`,"--ms-dot":`${(r*.45).toFixed(3)}s`},onMouseEnter:()=>L(!0),onMouseLeave:()=>L(!1),...V,children:[n.jsx("div",{ref:f,className:"morph-slider-stage",role:"group","aria-roledescription":"carousel","aria-label":q,tabIndex:0,onKeyDown:G}),F&&H&&n.jsx("div",{className:"morph-slider-caption","aria-live":"polite",children:u.map((i,s)=>i.caption?n.jsx("span",{"aria-hidden":s===c?void 0:!0,className:`morph-slider-caption-text ${s===c?"is-active":""}`,children:i.caption},s):null)}),U&&n.jsxs("div",{className:"morph-slider-controls",children:[n.jsx("button",{type:"button",className:"morph-slider-btn","aria-label":X,onClick:w,children:n.jsx("svg",{viewBox:"0 0 24 24",width:"18",height:"18","aria-hidden":"true",children:n.jsx("path",{d:"M15 5l-7 7 7 7",fill:"none",stroke:"currentColor",strokeWidth:"2",strokeLinecap:"round",strokeLinejoin:"round"})})}),n.jsx("button",{type:"button",className:"morph-slider-btn","aria-label":B,onClick:x,children:n.jsx("svg",{viewBox:"0 0 24 24",width:"18",height:"18","aria-hidden":"true",children:n.jsx("path",{d:"M9 5l7 7-7 7",fill:"none",stroke:"currentColor",strokeWidth:"2",strokeLinecap:"round",strokeLinejoin:"round"})})})]}),$&&n.jsx("div",{className:"morph-slider-indicators",role:"tablist","aria-label":"Slides",children:u.map((i,s)=>n.jsx("button",{type:"button",role:"tab","aria-selected":s===c,"aria-label":`${W} ${s+1}`,className:`morph-slider-dot ${s===c?"is-active":""}`,onClick:()=>{const v=h.current;!v||s===c||v.goTo(s>c?1:-1)}},s))})]})}export{le as default};
