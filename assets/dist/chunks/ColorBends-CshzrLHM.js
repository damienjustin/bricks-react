import{r as u,j as oe}from"./react-DrkDv-GI.js";import{h as m,S as ue,O as ae,aI as se,g as $,n as ie,M as le,W as ce,c as fe,i as me}from"./three-Cu1tD-SU.js";import"./helpers-CUz_VXi_.js";const h=8,ve=`
#define MAX_COLORS ${h}
uniform vec2 uCanvas;
uniform float uTime;
uniform float uSpeed;
uniform vec2 uRot;
uniform int uColorCount;
uniform vec3 uColors[MAX_COLORS];
uniform int uTransparent;
uniform float uScale;
uniform float uFrequency;
uniform float uWarpStrength;
uniform vec2 uPointer; // in NDC [-1,1]
uniform float uMouseInfluence;
uniform float uParallax;
uniform float uNoise;
uniform int uIterations;
uniform float uIntensity;
uniform float uBandWidth;
varying vec2 vUv;

void main() {
  float t = uTime * uSpeed;
  vec2 p = vUv * 2.0 - 1.0;
  p += uPointer * uParallax * 0.1;
  vec2 rp = vec2(p.x * uRot.x - p.y * uRot.y, p.x * uRot.y + p.y * uRot.x);
  vec2 q = vec2(rp.x * (uCanvas.x / uCanvas.y), rp.y);
  q /= max(uScale, 0.0001);
  q /= 0.5 + 0.2 * dot(q, q);
  q += 0.2 * cos(t) - 7.56;
  vec2 shift = vec2(0.2 * cos(t) - 7.56);
  vec2 toward = (uPointer - rp);
  q += toward * uMouseInfluence * 0.2;

    for (int j = 0; j < 5; j++) {
      if (j >= uIterations - 1) break;
      vec2 rr = sin(1.5 * (q.yx * uFrequency) + 2.0 * cos(q * uFrequency));
      q += (rr - q) * 0.15;
      shift *= 0.85;
    }

    vec3 col = vec3(0.0);
    float a = 1.0;

    if (uColorCount > 0) {
      vec2 s = q;
      vec3 sumCol = vec3(0.0);
      float cover = 0.0;
      for (int i = 0; i < MAX_COLORS; ++i) {
            if (i >= uColorCount) break;
            s -= 0.01;
            vec2 r = sin(1.5 * (s.yx * uFrequency) + 2.0 * cos(s * uFrequency));
            float m0 = length(r + sin(5.0 * r.y * uFrequency - 3.0 * t + float(i)) / 4.0);
            float kBelow = clamp(uWarpStrength, 0.0, 1.0);
            float kMix = pow(kBelow, 0.3); // strong response across 0..1
            float gain = 1.0 + max(uWarpStrength - 1.0, 0.0); // allow >1 to amplify displacement
            vec2 disp = (r - s) * kBelow;
            vec2 warped = s + disp * gain;
            float spare = 1.0 - kBelow * gain;
            if (spare != 0.0) warped -= shift * spare;
            float m1 = length(warped + sin(5.0 * warped.y * uFrequency - 3.0 * t + float(i)) / 4.0);
            float m = mix(m0, m1, kMix);
            float w = 1.0 - exp(-uBandWidth / exp(uBandWidth * m));
            sumCol += uColors[i] * w;
            cover = max(cover, w);
      }
      col = clamp(sumCol, 0.0, 1.0);
      a = uTransparent > 0 ? cover : 1.0;
    } else {
        vec2 s = q;
        for (int k = 0; k < 3; ++k) {
            s -= 0.01;
            vec2 r = sin(1.5 * (s.yx * uFrequency) + 2.0 * cos(s * uFrequency));
            float m0 = length(r + sin(5.0 * r.y * uFrequency - 3.0 * t + float(k)) / 4.0);
            float kBelow = clamp(uWarpStrength, 0.0, 1.0);
            float kMix = pow(kBelow, 0.3);
            float gain = 1.0 + max(uWarpStrength - 1.0, 0.0);
            vec2 disp = (r - s) * kBelow;
            vec2 warped = s + disp * gain;
            float spare = 1.0 - kBelow * gain;
            if (spare != 0.0) warped -= shift * spare;
            float m1 = length(warped + sin(5.0 * warped.y * uFrequency - 3.0 * t + float(k)) / 4.0);
            float m = mix(m0, m1, kMix);
            col[k] = 1.0 - exp(-uBandWidth / exp(uBandWidth * m));
        }
        a = uTransparent > 0 ? max(max(col.r, col.g), col.b) : 1.0;
    }

    col *= uIntensity;

    if (uNoise > 0.0001) {
      float n = fract(sin(dot(gl_FragCoord.xy + vec2(uTime), vec2(12.9898, 78.233))) * 43758.5453123);
      col += (n - 0.5) * uNoise;
      col = clamp(col, 0.0, 1.0);
    }

    vec3 rgb = (uTransparent > 0) ? col * a : col;
    gl_FragColor = vec4(rgb, a);
}
`,de=`
varying vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position, 1.0);
}
`;function ye({className:H,style:Y,rotation:g=90,speed:w=.2,colors:L=[],transparent:v=!0,autoRotate:y=0,scale:C=1,frequency:R=1,warpStrength:x=1,mouseInfluence:q=1,parallax:S=.5,noise:k=.15,iterations:I=1,intensity:M=1.5,bandWidth:B=6}){const E=u.useRef(null),T=u.useRef(null),c=u.useRef(null),F=u.useRef(null),b=u.useRef(null),A=u.useRef(g),j=u.useRef(y),z=u.useRef(new m(0,0)),J=u.useRef(new m(0,0)),K=u.useRef(8),N={speed:w,scale:C,frequency:R,warpStrength:x,mouseInfluence:q,parallax:S,noise:k,iterations:I,intensity:M,bandWidth:B,transparent:v},_=u.useRef(N);return _.current=N,u.useEffect(()=>{const e=E.current,n=_.current,l=new ue,s=new ae(-1,1,1,-1,0,1),o=new se(2,2),t=Array.from({length:h},()=>new $(0,0,0)),a=new ie({vertexShader:de,fragmentShader:ve,uniforms:{uCanvas:{value:new m(1,1)},uTime:{value:0},uSpeed:{value:n.speed},uRot:{value:new m(1,0)},uColorCount:{value:0},uColors:{value:t},uTransparent:{value:n.transparent?1:0},uScale:{value:n.scale},uFrequency:{value:n.frequency},uWarpStrength:{value:n.warpStrength},uPointer:{value:new m(0,0)},uMouseInfluence:{value:n.mouseInfluence},uParallax:{value:n.parallax},uNoise:{value:n.noise},uIterations:{value:n.iterations},uIntensity:{value:n.intensity},uBandWidth:{value:n.bandWidth}},premultipliedAlpha:!0,transparent:!0});F.current=a;const Q=new le(o,a);l.add(Q);const r=new ce({antialias:!1,powerPreference:"high-performance",alpha:!0});T.current=r,r.outputColorSpace=fe,r.setPixelRatio(Math.min(window.devicePixelRatio||1,2)),r.setClearColor(0,n.transparent?0:1),r.domElement.style.width="100%",r.domElement.style.height="100%",r.domElement.style.display="block",e.appendChild(r.domElement);const Z=new me,d=()=>{const i=e.clientWidth||1,f=e.clientHeight||1;r.setSize(i,f,!1),a.uniforms.uCanvas.value.set(i,f),r.render(l,s)};if(d(),"ResizeObserver"in window){const i=new ResizeObserver(d);i.observe(e),b.current=i}else window.addEventListener("resize",d);let P=0,W=!0,p=!1;const O=()=>{if(c.current=null,!W||document.hidden)return;const i=Z.getDelta(),f=p?0:i;p=!1,P+=f,a.uniforms.uTime.value=P;const G=(A.current%360+j.current*P)*Math.PI/180,ee=Math.cos(G),ne=Math.sin(G);a.uniforms.uRot.value.set(ee,ne);const D=J.current,te=z.current,re=Math.min(1,f*K.current);D.lerp(te,re),a.uniforms.uPointer.value.copy(D),r.render(l,s),c.current=requestAnimationFrame(O)},X=()=>{c.current!==null||!W||document.hidden||(p=!0,c.current=requestAnimationFrame(O))},U=()=>{document.hidden||(p=!0,X())},V=new IntersectionObserver(i=>{W=i.some(f=>f.isIntersecting),X()});return V.observe(e),document.addEventListener("visibilitychange",U),c.current=requestAnimationFrame(O),()=>{c.current!==null&&cancelAnimationFrame(c.current),V.disconnect(),document.removeEventListener("visibilitychange",U),b.current?b.current.disconnect():window.removeEventListener("resize",d),o.dispose(),a.dispose(),r.dispose(),r.forceContextLoss(),r.domElement&&r.domElement.parentElement===e&&e.removeChild(r.domElement)}},[]),u.useEffect(()=>{const e=F.current,n=T.current;if(!e)return;A.current=g,j.current=y,e.uniforms.uSpeed.value=w,e.uniforms.uScale.value=C,e.uniforms.uFrequency.value=R,e.uniforms.uWarpStrength.value=x,e.uniforms.uMouseInfluence.value=q,e.uniforms.uParallax.value=S,e.uniforms.uNoise.value=k,e.uniforms.uIterations.value=I,e.uniforms.uIntensity.value=M,e.uniforms.uBandWidth.value=B;const l=o=>{const t=o.replace("#","").trim(),a=t.length===3?[parseInt(t[0]+t[0],16),parseInt(t[1]+t[1],16),parseInt(t[2]+t[2],16)]:[parseInt(t.slice(0,2),16),parseInt(t.slice(2,4),16),parseInt(t.slice(4,6),16)];return new $(a[0]/255,a[1]/255,a[2]/255)},s=(L||[]).filter(Boolean).slice(0,h).map(l);for(let o=0;o<h;o++){const t=e.uniforms.uColors.value[o];o<s.length?t.copy(s[o]):t.set(0,0,0)}e.uniforms.uColorCount.value=s.length,e.uniforms.uTransparent.value=v?1:0,n&&n.setClearColor(0,v?0:1)},[g,y,w,C,R,x,q,S,k,I,M,B,L,v]),u.useEffect(()=>{const e=F.current,n=E.current;if(!e||!n)return;const l=s=>{const o=n.getBoundingClientRect(),t=(s.clientX-o.left)/(o.width||1)*2-1,a=-((s.clientY-o.top)/(o.height||1)*2-1);z.current.set(t,a)};return n.addEventListener("pointermove",l),()=>{n.removeEventListener("pointermove",l)}},[]),oe.jsx("div",{ref:E,className:`color-bends-container ${H}`,style:Y})}export{ye as default};
