import{r as ie,j as Je}from"./react-F6ly4Gw8.js";import{R as Ze,a as et,T as Te,M as Be,b as tt,P as at}from"./ogl-tz4nA_Zi.js";import"./helpers-CUz_VXi_.js";const nt="https://images.unsplash.com/photo-1737071371043-761e02b1ef95?q=80&w=1400&auto=format&fit=crop",ot={bayer:0,noise:1,lines:2},De={atkinson:[[1,0,1/8],[2,0,1/8],[-1,1,1/8],[0,1,1/8],[1,1,1/8],[0,2,1/8]],floyd:[[1,0,7/16],[-1,1,3/16],[0,1,5/16],[1,1,1/16]]},_e=.5,We=4,Oe=1.2,He=1.6,rt=1100,ye=r=>{let o=String(r||"").replace("#","");o.length===3&&(o=o.replace(/./g,d=>d+d));const v=parseInt(o.slice(0,6),16);return Number.isNaN(v)?[0,0,0]:[(v>>16&255)/255,(v>>8&255)/255,(v&255)/255]},st=(r,o,v,d,x)=>{const l=r/o/(v/d);return x?l>1?[l,1]:[1,1/l]:l>1?[1,1/l]:[l,1]},it=(r,o,v)=>[o*(.5+.33*Math.sin(r*.53)+.08*Math.sin(r*1.31+.6)),v*(.5+.28*Math.sin(r*.71+1.1)+.07*Math.cos(r*1.57))],lt=(r,o)=>{r.canvas.width=32,r.canvas.height=32,r.drawImage(o,0,0,32,32);const d=r.getImageData(0,0,32,32).data,x=[0,0,0],l=[0,0,0];let p=0;for(let R=0;R<32;R++)for(let u=0;u<32;u++)if(!(u>0&&R>0&&u<31&&R<31)){for(let s=0;s<3;s++){const C=d[(R*32+u)*4+s]/255;x[s]+=C,l[s]+=C*C}p++}const b=[x[0]/p,x[1]/p,x[2]/p],E=b.reduce((R,u,s)=>R+Math.sqrt(Math.max(0,l[s]/p-u*u)),0)/3;return{matte:b,plain:E<.06}};let Me=null;const ut=()=>{if(Me)return Me;const r=64,o=r*r,v=r-1,d=[];for(let t=-6;t<=6;t++)for(let a=-6;a<=6;a++)d.push(a,t,Math.exp(-(a*a+t*t)/4.5));const x=new Float32Array(o),l=new Uint8Array(o),p=(t,a)=>{const S=t%r,A=(t-S)/r;for(let y=0;y<d.length;y+=3)x[(A+d[y+1]&v)*r+(S+d[y]&v)]+=a*d[y+2]},b=(t,a)=>{let S=0,A=a?-1/0:1/0;for(let y=0;y<o;y++)l[y]===t&&(a?x[y]>A:x[y]<A)&&(A=x[y],S=y);return S};let E=7;const R=()=>(E=E*16807%2147483647,E/2147483647),u=Math.round(o*.1);for(let t=0;t<u;){const a=Math.floor(R()*o);l[a]||(l[a]=1,p(a,1),t++)}for(let t=0;t<o;t++){const a=b(1,!0);l[a]=0,p(a,-1);const S=b(0,!1);if(l[S]=1,p(S,1),S===a)break}const s=l.slice(),C=x.slice(),U=new Uint16Array(o);for(let t=u-1;t>=0;t--){const a=b(1,!0);l[a]=0,p(a,-1),U[a]=t}l.set(s),x.set(C);for(let t=u;t<o;t++){const a=b(0,!1);l[a]=1,p(a,1),U[a]=t}const k=new Uint8Array(o*4);for(let t=0;t<o;t++){const a=Math.floor(U[t]/o*256);k[t*4]=a,k[t*4+1]=a,k[t*4+2]=a,k[t*4+3]=255}return Me=k,k},ct=(r,o,v,d,x,l,p)=>{const b=l?3:1,E=new Float32Array(o*v*b);for(let s=0;s<o*v;s++){const C=r[s*4]/255,U=r[s*4+1]/255,k=r[s*4+2]/255;l?(E[s*3]=p(C),E[s*3+1]=p(U),E[s*3+2]=p(k)):E[s]=p(.2126*C+.7152*U+.0722*k)}const R=x-1,u=new Uint8Array(o*v*4);for(let s=0;s<v;s++){const C=s&1?-1:1;for(let U=0;U<o;U++){const k=C>0?U:o-1-U,t=s*o+k;for(let a=0;a<b;a++){const S=E[t*b+a],A=Math.min(R,Math.max(0,Math.round(S*R)))/R,y=S-A,ee=Math.round(A*255);l?u[t*4+a]=ee:u[t*4]=u[t*4+1]=u[t*4+2]=ee;for(let T=0;T<d.length;T++){const j=k+d[T][0]*C,f=s+d[T][1];j<0||j>=o||f>=v||(E[(f*o+j)*b+a]+=y*d[T][2])}}u[t*4+3]=255}}return u},vt=`#version 300 es
in vec2 position;
in vec2 uv;
out vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position, 0.0, 1.0);
}
`,ft=`#version 300 es
precision highp float;

uniform sampler2D tPrev;
uniform vec2 uSize;
uniform vec2 uFrom;
uniform vec2 uTo;
uniform float uRadius;
uniform float uSoftness;
uniform float uStrength;
uniform float uFade;
uniform float uHold;

in vec2 vUv;
out vec4 fragColor;

float strokeDistance(vec2 p, vec2 a, vec2 b) {
  vec2 ab = b - a;
  float h = clamp(dot(p - a, ab) / max(dot(ab, ab), 0.0001), 0.0, 1.0);
  return length(p - a - ab * h);
}

void main() {
  vec2 p = vec2(vUv.x, 1.0 - vUv.y) * uSize;
  float trail = max(texture(tPrev, vUv).r - uFade, 0.0);
  float band = max(uRadius * uSoftness, 1.0) * uHold;
  float d = strokeDistance(p, uFrom, uTo);
  trail = max(trail, clamp((uRadius - d) / band, 0.0, 1.0) * uStrength);
  fragColor = vec4(trail, 0.0, 0.0, 1.0);
}
`,mt=`#version 300 es
precision highp float;
precision highp int;

uniform sampler2D tImage;
uniform sampler2D tMask;
uniform sampler2D tNoise;
uniform sampler2D tDiffused;
uniform vec2 uResolution;
uniform vec2 uCover;
uniform float uLod;
uniform float uCell;
uniform int uPattern;
uniform int uPalette;
uniform float uLevels;
uniform vec3 uInk;
uniform vec3 uPaper;
uniform vec3 uRimColor;
uniform float uRim;
uniform float uContrast;
uniform float uBrightness;
uniform float uReverse;
uniform float uIntro;
uniform float uHold;
uniform vec3 uMatte;
uniform float uKey;
uniform vec2 uSize;
uniform vec4 uBursts[4];
uniform float uBurstWidth;

in vec2 vUv;
out vec4 fragColor;

float bayer(vec2 cell) {
  ivec2 p = ivec2(mod(cell, 8.0));
  int v = p.x ^ p.y;
  int m = ((v & 1) << 5) | ((p.y & 1) << 4) | ((v & 2) << 2) | ((p.y & 2) << 1) | ((v & 4) >> 1) | ((p.y & 4) >> 2);
  return (float(m) + 0.5) / 64.0;
}

float blueNoise(vec2 cell) {
  return (texelFetch(tNoise, ivec2(mod(cell, 64.0)), 0).r * 255.0 + 0.5) / 256.0;
}

float engraving(vec2 cell) {
  float period = 6.0;
  float f = (mod(cell.x + cell.y, period) + 0.5) / period;
  return clamp(abs(f * 2.0 - 1.0) + (bayer(cell) - 0.5) * (2.0 / period), 0.0, 1.0);
}

vec2 imageUv(vec2 uv) {
  return (uv - 0.5) * uCover + 0.5;
}

float within(vec2 p) {
  vec2 s = step(vec2(0.0), p) * step(p, vec2(1.0));
  return s.x * s.y;
}

vec3 grade(vec3 c) {
  return pow(clamp((c - 0.5) * uContrast + 0.5 + uBrightness, 0.0, 1.0), vec3(1.6));
}

float shockwave(vec2 p) {
  float value = 0.0;
  for (int i = 0; i < 4; i++) {
    vec4 burst = uBursts[i];
    if (burst.w <= 0.0) continue;
    float offset = distance(p, burst.xy) - burst.z;
    float edge = offset > 0.0 ? offset / (uBurstWidth * 0.35) : -offset / uBurstWidth;
    value = max(value, clamp(1.0 - edge, 0.0, 1.0) * burst.w);
  }
  return value;
}

vec3 toned(vec3 c) {
  return uPalette == 1 ? grade(c) : grade(vec3(dot(c, vec3(0.2126, 0.7152, 0.0722))));
}

vec3 quantize(vec3 v, float t) {
  float steps = max(uLevels - 1.0, 1.0);
  vec3 s = v * steps;
  vec3 base = floor(s);
  return min(base + step(vec3(t), s - base), vec3(steps)) / steps;
}

void main() {
  vec2 px = vec2(gl_FragCoord.x, uResolution.y - gl_FragCoord.y);
  vec2 cell = floor(px / uCell);
  vec2 center = (cell + 0.5) * uCell;
  vec2 cellUv = vec2(center.x / uResolution.x, 1.0 - center.y / uResolution.y);

  vec2 sampleUv = imageUv(cellUv);
  float framed = within(sampleUv);
  vec3 level;
  if (uPattern == 3) {
    level = texelFetch(tDiffused, ivec2(cell), 0).rgb;
  } else {
    vec3 c = mix(uMatte, textureLod(tImage, sampleUv, uLod).rgb, framed);
    float t = uPattern == 1 ? blueNoise(cell) : (uPattern == 2 ? engraving(cell) : bayer(cell));
    level = quantize(toned(c), t);
  }

  vec3 color = mix(uInk, mix(uInk, uPaper, level), max(framed, uKey));
  vec3 backdrop = mix(uInk, uPaper, toned(uMatte));
  vec2 photoUv = imageUv(vUv);
  vec3 raw = texture(tImage, photoUv).rgb;
  float plain = uKey * (1.0 - smoothstep(0.05, 0.22, distance(raw, uMatte)));
  vec3 photo = mix(mix(uInk, backdrop, uKey), mix(raw, backdrop, plain), within(photoUv));

  vec2 point = vec2(cellUv.x, 1.0 - cellUv.y) * uSize;
  float mask = max(clamp(texture(tMask, cellUv).r * uHold, 0.0, 1.0), shockwave(point));
  float shown = mix(mask, 1.0 - mask, uReverse);
  float order = bayer(cell.yx);
  float low = order * (1.0 - uRim);
  color = mix(color, uRimColor, step(low, shown) * step(0.001, uRim));
  color = mix(color, photo, step(low + uRim, shown));

  vec2 aspect = vec2(uResolution.x / uResolution.y, 1.0);
  float spread = length((cellUv - 0.5) * aspect) / length(aspect * 0.5);
  float appear = step(spread * 0.72 + bayer(cell + vec2(3.0, 5.0)) * 0.28, uIntro * 1.001);
  fragColor = vec4(mix(uInk, color, appear), 1.0);
}
`,gt=({src:r=nt,fit:o="contain",pattern:v="floyd",pixelSize:d=2,levels:x=2,palette:l="duotone",inkColor:p="#120f17",paperColor:b="#f4f1ea",contrast:E=1.15,brightness:R=0,revealRadius:u=200,softness:s=.6,linger:C=1,rimColor:U="#a78bfa",rim:k=0,reverse:t=!1,wander:a=!1,clickBurst:S=!0,className:A="",style:y})=>{const ee=ie.useRef(null),T=ie.useRef(null),j=ie.useRef(()=>{});return ie.useEffect(()=>{T.current={fit:o,pattern:v,pixelSize:d,levels:x,palette:l,inkColor:p,paperColor:b,contrast:E,brightness:R,revealRadius:u,softness:s,linger:C,rimColor:U,rim:k,reverse:t,wander:a,clickBurst:S},j.current()}),ie.useEffect(()=>{const f=ee.current;if(!f)return;const qe=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches,D=new Ze({dpr:Math.min(window.devicePixelRatio||1,2),alpha:!1,antialias:!1}),m=D.gl,g=m.canvas;g.style.display="block",g.style.width="100%",g.style.height="100%",f.appendChild(g);const we=m,ve=D.isWebgl2&&!!D.getExtension("EXT_color_buffer_float"),Re=new et(m),be=()=>new Te(m,{image:new Uint8Array(4),width:1,height:1,generateMipmaps:!1,flipY:!1,minFilter:m.NEAREST,magFilter:m.NEAREST}),Ee=new Te(m,{minFilter:m.LINEAR_MIPMAP_LINEAR,magFilter:m.LINEAR}),$=be(),te=be(),le=(n,e)=>new tt(m,{width:n,height:e,depth:!1,type:ve?we.HALF_FLOAT:m.UNSIGNED_BYTE,internalFormat:ve?we.RGBA16F:m.RGBA,minFilter:m.LINEAR,magFilter:m.LINEAR}),Ke=n=>{m.deleteFramebuffer(n.buffer),m.deleteTexture(n.texture.texture)};let z=[le(2,2),le(2,2)];const P={tPrev:{value:z[0].texture},uSize:{value:[1,1]},uFrom:{value:[0,0]},uTo:{value:[0,0]},uRadius:{value:1},uSoftness:{value:.5},uStrength:{value:0},uFade:{value:1},uHold:{value:He}},i={tImage:{value:Ee},tMask:{value:z[0].texture},tNoise:{value:$},tDiffused:{value:te},uResolution:{value:[1,1]},uCover:{value:[1,1]},uLod:{value:0},uCell:{value:3},uPattern:{value:0},uPalette:{value:0},uLevels:{value:2},uInk:{value:[0,0,0]},uPaper:{value:[1,1,1]},uRimColor:{value:[1,1,1]},uRim:{value:0},uContrast:{value:1},uBrightness:{value:0},uReverse:{value:0},uIntro:{value:0},uHold:{value:He},uMatte:{value:[0,0,0]},uKey:{value:0},uSize:{value:[1,1]},uBursts:{value:Array.from({length:We*4},()=>0)},uBurstWidth:{value:60}},ke=(n,e)=>new at(m,{vertex:vt,fragment:n,uniforms:e,depthTest:!1,depthWrite:!1}),Se=new Be(m,{geometry:Re,program:ke(ft,P)}),je=new Be(m,{geometry:Re,program:ke(mt,i)}),fe=document.createElement("canvas"),B=fe.getContext("2d",{willReadFrequently:!0});let I=null,Ce=0,Ue="",Ie=!1,_=1,W=1,me=!0,ae=0,de=performance.now(),Fe=0,Q=0,V=0;const h={x:0,y:0,inside:!1,fresh:!0,placed:!1},w={x:0,y:0,px:0,py:0},O=[];let he=!1;const Ge=()=>{_=Math.max(1,f.clientWidth),W=Math.max(1,f.clientHeight),D.setSize(_,W),i.uResolution.value=[g.width,g.height],P.uSize.value=[_,W],i.uSize.value=[_,W];const n=Math.max(2,Math.round(_*_e)),e=Math.max(2,Math.round(W*_e));if(n!==z[0].width||e!==z[0].height){const M=z;z=[le(n,e),le(n,e)],P.tPrev.value=M[0].texture,P.uStrength.value=0,P.uFade.value=0,D.render({scene:Se,target:z[0]}),M.forEach(Ke)}h.placed||(h.x=_/2,h.y=W/2)},Le=()=>{he=!0,H()},Xe=(n,e)=>{if(!I||!B)return;const M=Math.ceil(g.width/n),F=Math.ceil(g.height/n),G=[e.pattern,e.levels,e.palette,e.contrast,e.brightness,e.fit,M,F,g.width,g.height].join("|");if(G===Ue)return;Ue=G;const[X,K]=i.uCover.value,oe=I.naturalWidth,re=I.naturalHeight;fe.width=M,fe.height=F,B.imageSmoothingEnabled=!0,B.imageSmoothingQuality="high";const[se,J,pe]=i.uMatte.value;B.fillStyle=`rgb(${se*255}, ${J*255}, ${pe*255})`,B.fillRect(0,0,M,F);const Z=(.5-.5*X)*oe,ce=(.5-.5*K)*re,c=M*n/g.width*X*oe,N=F*n/g.height*K*re,L=Math.max(Z,0),Y=Math.max(ce,0),ge=Math.min(Z+c,oe),xe=Math.min(ce+N,re);ge>L&&xe>Y&&B.drawImage(I,L,Y,ge-L,xe-Y,(L-Z)/c*M,(Y-ce)/N*F,(ge-L)/c*M,(xe-Y)/N*F);const $e=Ve=>Math.pow(Math.min(1,Math.max(0,(Ve-.5)*e.contrast+.5+e.brightness)),1.6),Qe=B.getImageData(0,0,M,F).data;te.image=ct(Qe,M,F,De[e.pattern],e.levels,e.palette==="rgb",$e),te.width=M,te.height=F,te.needsUpdate=!0},Pe=n=>{ae=0,he&&(he=!1,Ge());const e=T.current;if(!e)return;const M=Math.min(.05,Math.max(0,(n-de)/1e3));de=n;const F=e.wander&&!qe;let G=h.x,X=h.y;if(!h.inside&&F){V=Math.min(1,V+M/1.2);const[c,N]=it(n/1e3,_,W),L=V*V*(3-2*V);G+=(c-G)*L,X+=(N-X)*L}else V=0;if(Q+=((h.inside||F?1:0)-Q)*(1-Math.exp(-M/.16)),h.fresh)w.x=w.px=G,w.y=w.py=X,h.fresh=!1;else{const c=1-Math.exp(-M/.035);w.x+=(G-w.x)*c,w.y+=(X-w.y)*c}const K=i.uBursts.value;K.fill(0);for(let c=O.length-1;c>=0;c--)(n-O[c].start)/1e3>=Oe&&O.splice(c,1);O.forEach((c,N)=>{const L=Math.max(0,(n-c.start)/1e3/Oe),Y=Math.hypot(Math.max(c.x,_-c.x),Math.max(c.y,W-c.y))+i.uBurstWidth.value;K[N*4]=c.x,K[N*4+1]=c.y,K[N*4+2]=Y*Math.sin(L*Math.PI/2),K[N*4+3]=1-L*L*L}),Q>.002&&(Fe=n+e.linger*1e3+150);const oe=ve?0:1.5/255,re=e.linger>0?M/e.linger:1;P.tPrev.value=z[0].texture,P.uFrom.value=[w.px,w.py],P.uTo.value=[w.x,w.y],P.uRadius.value=e.revealRadius*(.45+.55*Q),P.uSoftness.value=e.softness,P.uStrength.value=Q,P.uFade.value=Math.max(re,oe),i.uBurstWidth.value=Math.max(60,e.revealRadius*.9),D.render({scene:Se,target:z[1]}),z.reverse(),w.px=w.x,w.py=w.y;const se=Math.max(1,Math.round(e.pixelSize*D.dpr));I&&(i.uCover.value=st(g.width,g.height,I.naturalWidth,I.naturalHeight,e.fit==="contain"));let J=ot[e.pattern]??0;if(De[e.pattern]&&(J=0,I&&!Ie))try{Xe(se,e),J=3}catch{Ie=!0}J===1&&$.width!==64&&($.image=ut(),$.width=64,$.height=64,$.needsUpdate=!0);const pe=I?i.uCover.value[0]*I.naturalWidth/g.width:1;i.tMask.value=z[0].texture,i.uCell.value=se,i.uLod.value=Math.log2(Math.max(se*pe,1)),i.uPattern.value=J,i.uPalette.value=e.palette==="rgb"?1:0,i.uLevels.value=Math.max(2,Math.round(e.levels)),i.uInk.value=ye(e.inkColor),i.uPaper.value=ye(e.paperColor),i.uRimColor.value=ye(e.rimColor),i.uRim.value=Math.min(Math.max(e.rim,0),.95),i.uContrast.value=e.contrast,i.uBrightness.value=e.brightness,i.uReverse.value=e.reverse?1:0;const Z=I?Math.min(1,(n-Ce)/rt):0;i.uIntro.value=1-Math.pow(1-Z,2),D.render({scene:je}),(h.inside||F||Q>.002||O.length>0||n<Fe||I&&Z<1)&&me&&(ae=requestAnimationFrame(Pe))},H=()=>{ae||!me||(de=performance.now(),ae=requestAnimationFrame(Pe))};j.current=H;const q=new Image;q.crossOrigin="anonymous",q.decoding="async",q.onload=()=>{I=q,Ee.image=q;try{if(B){const n=lt(B,q);i.uMatte.value=n.matte,i.uKey.value=n.plain?1:0}}catch{}Ce=performance.now(),H()},q.src=r;const Ye=n=>{const e=f.getBoundingClientRect();h.x=n.clientX-e.left,h.y=n.clientY-e.top,h.placed=!0},ne=n=>{Ye(n),h.inside||(h.inside=!0,h.fresh=!0),H()},ue=()=>{h.inside=!1,H()},ze=n=>{ne(n),!(!T.current?.clickBurst||n.pointerType==="mouse"&&n.button!==0)&&(O.push({x:h.x,y:h.y,start:performance.now()}),O.length>We&&O.shift())};f.addEventListener("pointermove",ne,{passive:!0}),f.addEventListener("pointerenter",ne,{passive:!0}),f.addEventListener("pointerdown",ze,{passive:!0}),f.addEventListener("pointerleave",ue,{passive:!0}),f.addEventListener("pointercancel",ue,{passive:!0});const Ae=new ResizeObserver(()=>{Le(),H()});Ae.observe(f);const Ne=new IntersectionObserver(([n])=>{me=n.isIntersecting,H()});return Ne.observe(f),Le(),H(),()=>{cancelAnimationFrame(ae),j.current=()=>{},Ae.disconnect(),Ne.disconnect(),q.onload=null,f.removeEventListener("pointermove",ne),f.removeEventListener("pointerenter",ne),f.removeEventListener("pointerdown",ze),f.removeEventListener("pointerleave",ue),f.removeEventListener("pointercancel",ue),m.getExtension("WEBGL_lose_context")?.loseContext(),g.parentNode&&g.parentNode.removeChild(g)}},[r]),Je.jsx("div",{ref:ee,className:`dither-veil ${A}`.trim(),style:y})};export{gt as default};
