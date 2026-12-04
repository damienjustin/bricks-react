/* empty css                 */import{r as b,j as X}from"./react-CUuyZoC8.js";import{W as $,S as Y,O as N,al as j,i as P,bA as B,Y as F,a0 as z,aO as J,f as K,M as Q}from"./three-BzcCX9L2.js";import"./helpers-CUz_VXi_.js";const q="256px";function k(n){return n?typeof n=="function"?n()??null:typeof n=="object"&&"current"in n?n.current??null:n:null}function Z({root:n=null,rootMargin:c=q,threshold:m=0,observeTab:l=!0,observeOffscreen:d=!0,onChange:a}={}){let o=typeof document>"u"?!0:!document.hidden,r=!0,s=!1,u=null;const v=()=>!(s||l&&!o||d&&k(n)&&!r);let f=v();const t=()=>{if(s)return;const i=v();i!==f&&(f=i,a?.(i))},h=()=>{o=!document.hidden,t()};l&&typeof document<"u"&&document.addEventListener("visibilitychange",h);const E=()=>{if(!d||typeof IntersectionObserver>"u")return;const i=k(n);i&&(u=new IntersectionObserver(R=>{for(const U of R)r=U.isIntersecting;t()},{rootMargin:c,threshold:m}),u.observe(i))};return E(),{get isActive(){return v()},observe(i){s||(i!=null&&(n=i),u&&(u.disconnect(),u=null),r=!0,E(),t())},destroy(){s||(s=!0,l&&typeof document<"u"&&document.removeEventListener("visibilitychange",h),u&&(u.disconnect(),u=null))}}}function ee({onFrame:n,root:c=null,rootMargin:m=q,threshold:l=0,observeTab:d=!0,observeOffscreen:a=!0}){if(typeof n!="function")throw new TypeError("createSuspendedRaf: onFrame is required");let o=null,r=!1,s=!1;const u=()=>{o!=null&&(cancelAnimationFrame(o),o=null)},v=h=>{o=null,!(s||!r||!t.isActive)&&(n(h),!s&&r&&t.isActive&&(o=requestAnimationFrame(v)))},f=()=>{s||(r&&t.isActive?o==null&&(o=requestAnimationFrame(v)):u())},t=Z({root:c,rootMargin:m,threshold:l,observeTab:d,observeOffscreen:a,onChange:f});return{start(){s||(r=!0,f())},stop(){r=!1,u()},get isRunning(){return r},get isActive(){return t.isActive},observe(h){t.observe(h),f()},destroy(){s||(s=!0,r=!1,u(),t.destroy())}}}const _="https://picsum.photos/seed/h13/1600/1200",te=`
 varying vec2 vUv;
 void main() {
 vUv = uv;
 gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
 }
`,ne=`
 uniform sampler2D uTexture;
 uniform vec2 uResolution;
 uniform vec2 uTextureSize;
 uniform vec2 uMouse;
 uniform float uParallaxStrength;
 uniform float uDistortionMultiplier;
 uniform float uGlassStrength;
 uniform float uStripesFrequency;
 uniform float uGlassSmoothness;
 uniform float uEdgePadding;

 varying vec2 vUv;

 vec2 getCoverUV(vec2 uv, vec2 textureSize) {
 if (textureSize.x < 1.0 || textureSize.y < 1.0) return uv;

 vec2 s = uResolution / textureSize;
 float scale = max(s.x, s.y);

 vec2 scaledSize = textureSize * scale;
 vec2 offset = (uResolution - scaledSize) * 0.5;

 return (uv * uResolution - offset) / scaledSize;
 }

 float displacement(float x, float num_stripes, float strength) {
 float modulus = 1.0 / num_stripes;
 return mod(x, modulus) * strength;
 }

 float fractalGlass(float x) {
 float stripeWidth = 1.0 / uStripesFrequency;
 float sampleStep = uGlassSmoothness * stripeWidth;
 float d = 0.0;
 for (int i = -5; i <= 5; i++) {
 d += displacement(x + float(i) * sampleStep, uStripesFrequency, uGlassStrength);
 }
 d = d / 11.0;
 return x + d;
 }

 float smoothEdge(float x, float padding) {
 float edge = padding;
 if (x < edge) {
 return smoothstep(0.0, edge, x);
 } else if (x > 1.0 - edge) {
 return smoothstep(1.0, 1.0 - edge, x);
 }
 return 1.0;
 }

 void main() {
 vec2 uv = vUv;

 float originalX = uv.x;

 float edgeFactor = smoothEdge(originalX, uEdgePadding);

 float distortedX = fractalGlass(originalX);

 uv.x = mix(originalX, distortedX, edgeFactor);

 float distortionFactor = uv.x - originalX;

 float parallaxDirection = -sign(0.5 - uMouse.x);

 // Base shift P plus extra per-stripe distortion scaled by |P|. Using the
 // signed P for the extra term (P * (1 + d * m)) made the sample
 // x + P + d * (1 + P * m): with the cursor left of centre P is negative, and
 // where P * m hit -1 the stripe distortion cancelled out completely - one
 // cursor position showed the image with no fractal effect.
 float parallaxShift = parallaxDirection * abs(uMouse.x - 0.5) * uParallaxStrength;
 vec2 parallaxOffset = vec2(
 parallaxShift + abs(parallaxShift) * abs(distortionFactor) * uDistortionMultiplier,
 0.0
 );

 parallaxOffset *= edgeFactor;

 uv += parallaxOffset;

 vec2 coverUV = getCoverUV(uv, uTextureSize);

 // Strong parallax pushes the sample past the image edge. Clamping it
 // repeated the edge pixel across a whole band, so that band showed no
 // fractal distortion at all. Mirroring keeps real image detail there.
 coverUV = 1.0 - abs(1.0 - mod(coverUV, 2.0));

 vec4 color = texture2D(uTexture, coverUV);

 gl_FragColor = color;
 }
`;function T(n){return typeof n=="string"?n:n?.src?n.src:n}function H(n,c=_){return new Promise((m,l)=>{const d=T(n)||c;if(!d){l(new Error("A valid image URL is required."));return}fetch(d,{mode:"cors",credentials:"omit",cache:"no-store"}).then(a=>{if(!a.ok)throw new Error(`Image request failed with ${a.status}`);return a.blob()}).then(a=>{const o=URL.createObjectURL(a),r=new Image;r.onload=()=>m({image:r,objectUrl:o}),r.onerror=()=>{URL.revokeObjectURL(o),l(new Error(`Unable to decode glass strip image: ${d}`))},r.src=o}).catch(a=>{if(d!==c){H(c,c).then(m).catch(l);return}l(new Error(`Unable to load glass strip image: ${d}. Current origin is ${window.location.origin}. Make sure the URL allows CORS for this site. ${a?.message||""}`))})})}function ae({imageSrc:n=_,videoSrc:c=null,mediaType:m="image",stripesFrequency:l=40,glassStrength:d=2,glassSmoothness:a=.014,parallaxStrength:o=.15,distortionMultiplier:r=8,edgePadding:s=.12}){const u=b.useRef(null),v=b.useRef(null),f=b.useRef(null);return b.useEffect(()=>{const t=u.current;if(!t)return;const h=t.clientWidth,E=t.clientHeight,i=new $({antialias:!0});i.setPixelRatio(Math.min(window.devicePixelRatio,2)),i.setSize(h,E),i.domElement.setAttribute("aria-hidden","true"),t.appendChild(i.domElement);const R=new Y,U=new N(-1,1,1,-1,.1,10);U.position.z=1;const p={uTexture:{value:new j},uResolution:{value:new P(h,E)},uTextureSize:{value:new P(1,1)},uMouse:{value:new P(.5,.5)},uParallaxStrength:{value:o},uDistortionMultiplier:{value:r},uGlassStrength:{value:d},uStripesFrequency:{value:l},uGlassSmoothness:{value:a},uEdgePadding:{value:s}};f.current=p;let x=null,w=null,g=null,M=null,A=!1;if(m==="video"&&c){x=document.createElement("video");const e=x;e.crossOrigin="anonymous",e.referrerPolicy="no-referrer",e.loop=!0,e.muted=!0,e.playsInline=!0,e.autoplay=!0,e.src=T(c),v.current=e,e.addEventListener("loadedmetadata",()=>{p.uTextureSize.value.set(e.videoWidth,e.videoHeight)}),x.play().catch(()=>{}),w=new B(x),w.minFilter=F,w.magFilter=F,w.wrapS=z,w.wrapT=z,p.uTexture.value=w}else H(n).then(({image:e,objectUrl:S})=>{A||(M=S,g=new j(e),g.needsUpdate=!0,g.minFilter=F,g.magFilter=F,g.wrapS=z,g.wrapT=z,p.uTexture.value=g,p.uTextureSize.value.set(e.naturalWidth||e.width||1920,e.naturalHeight||e.height||1080))}).catch(e=>{console.warn(`Unable to load glass strip texture: ${T(n)}. Make sure the public URL allows CORS for this site.`,e)});const O=new J(2,2),G=new K({vertexShader:te,fragmentShader:ne,uniforms:p});R.add(new Q(O,G));const L={x:.5,y:.5},y={x:.5,y:.5},C=(e,S)=>{L.x=e/window.innerWidth,L.y=1-S/window.innerHeight},V=e=>C(e.clientX,e.clientY),W=e=>C(e.touches[0].clientX,e.touches[0].clientY);window.addEventListener("mousemove",V),window.addEventListener("touchmove",W,{passive:!0});const D=()=>{const e=t.clientWidth,S=t.clientHeight;i.setSize(e,S),p.uResolution.value.set(e,S)};window.addEventListener("resize",D);const I=ee({root:t,onFrame:()=>{y.x+=(L.x-y.x)*.04,y.y+=(L.y-y.y)*.04,p.uMouse.value.set(y.x,y.y),i.render(R,U)}});return I.start(),()=>{A=!0,f.current=null,I.destroy(),window.removeEventListener("mousemove",V),window.removeEventListener("touchmove",W),window.removeEventListener("resize",D),x&&(x.pause(),x.src="",v.current=null),w?.dispose(),g?.dispose(),M&&URL.revokeObjectURL(M),i.dispose(),G.dispose(),O.dispose(),t.contains(i.domElement)&&t.removeChild(i.domElement)}},[n,c,m]),b.useEffect(()=>{const t=f.current;t&&(t.uParallaxStrength.value=o,t.uDistortionMultiplier.value=r,t.uGlassStrength.value=d,t.uStripesFrequency.value=l,t.uGlassSmoothness.value=a,t.uEdgePadding.value=s)},[l,d,a,o,r,s]),X.jsx("div",{ref:u,style:{position:"fixed",inset:0,width:"100vw",height:"100vh",overflow:"hidden",background:"#000"},children:X.jsx("div",{className:`
        hidden
        max-lg:flex
        fixed
        bottom-6
        left-1/2
        -translate-x-1/2
        z-50
        px-4
        py-2
        rounded-full
        bg-white/10
        backdrop-blur-md
        text-white
        text-center
        text-sm
        leading-tight
        pointer-events-none
        max-md:px-[7vw] max-md:py-[4vw]
      `,children:"Works best on desktop"})})}export{ae as default};
