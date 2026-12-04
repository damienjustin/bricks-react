import{r as q,j as C}from"./react-CUuyZoC8.js";import{R as An,P as St,T as It,M as Pt,c as En,b as Rn,a as kn}from"./ogl-tz4nA_Zi.js";import"./helpers-CUz_VXi_.js";const F=m=>`https://images.unsplash.com/${m}?w=1200&q=80&auto=format&fit=max`,Ct=[{src:F("photo-1737071371043-761e02b1ef95"),alt:"An iridescent chrome sculpture of a head",title:"Iridescence"},{src:F("photo-1693645325828-62cd35c8da8f"),alt:"A person in dark clothes standing in front of a white backdrop",title:"White Room"},{src:F("photo-1739056238917-d89cd05c48d5"),alt:"A twisted chrome form on black",title:"Liquid Metal"},{src:F("photo-1747191092806-c7da11881986"),alt:"A clay bust shown in profile",title:"Clay Study"},{src:F("photo-1605034313761-73ea4a0cfbf3"),alt:"Black and white low top sneakers",title:"Low Tops"},{src:F("photo-1495462911434-be47104d70fa"),alt:"A woman in a wide black hat",title:"Brim"},{src:F("photo-1786835568925-20cd20007ed0"),alt:"Three swirling shapes in white, gold and silver on grey",title:"Three Forms"},{src:F("photo-1770249196550-ff6c641165cb"),alt:"A chrome humanoid sculpture",title:"Automaton"},{src:F("photo-1787181875088-087d612262a7"),alt:"A black textured sculpture with an opening at its center",title:"Obsidian"},{src:F("photo-1770062422885-2dfcbe8fb65b"),alt:"A woman in a white shirt crouching on a dark set",title:"Poise"},{src:F("photo-1726910133626-9b573eca70ff"),alt:"Black curved shapes stacked like a fan",title:"Fins"},{src:F("photo-1604854574958-59047362c165"),alt:"A white plaster bust on a black table",title:"Plaster"}],Lt={liquid:{lensWidth:.74,lensHeight:1.18,tilt:62,roundness:1,bend:.34,reach:.38,curl:"twist",dispersion:.45,liquid:0,followCursor:!1},ribbon:{lensWidth:.8,lensHeight:.8,tilt:0,roundness:1,bend:.34,reach:.34,curl:"twist",dispersion:.4,liquid:0,followCursor:!1},vortex:{lensWidth:.7,lensHeight:.95,tilt:30,roundness:1,bend:.46,reach:.3,curl:"twist",dispersion:.5,liquid:0,followCursor:!1},arch:{lensWidth:.8,lensHeight:.8,tilt:0,roundness:1,bend:.3,reach:.36,curl:"rise",dispersion:.4,liquid:0,followCursor:!1}},Sn={portrait:.75,square:1,landscape:4/3},_t=12,In=45e5,Ft={rise:2.1,bloom:1.6,spin:2.2,deal:1.5,fade:.35},de=(m,b)=>((m+b/2)%b+b)%b-b/2,$=m=>Math.min(Math.max(m,0),1),U=m=>1-Math.pow(1-$(m),3),Pn=m=>1-Math.pow(1-$(m),5),fe=m=>{const b=$(m);return b<.5?4*b*b*b:1-Math.pow(-2*b+2,3)/2},Cn=`#version 300 es
in vec3 position;
in vec2 uv;
uniform vec4 uRect;
uniform vec2 uResolution;
out vec2 vUv;
out vec2 vLocal;
void main() {
  vUv = uv;
  vLocal = vec2(position.x, -position.y) * uRect.zw;
  vec2 px = uRect.xy + vLocal;
  gl_Position = vec4(px.x / uResolution.x * 2.0 - 1.0, 1.0 - px.y / uResolution.y * 2.0, 0.0, 1.0);
}
`,Ln=`#version 300 es
precision highp float;
uniform sampler2D tMap;
uniform vec2 uSize;
uniform vec2 uImage;
uniform float uRadius;
uniform float uAlpha;
uniform float uReady;
uniform float uShift;
uniform float uDpr;
uniform vec3 uPlaceholder;
in vec2 vUv;
in vec2 vLocal;
out vec4 fragColor;

float roundedBox(vec2 p, vec2 b, float r) {
  vec2 q = abs(p) - b + r;
  return length(max(q, 0.0)) + min(max(q.x, q.y), 0.0) - r;
}

void main() {
  float sd = roundedBox(vLocal, uSize * 0.5, min(uRadius, min(uSize.x, uSize.y) * 0.5));
  float mask = clamp(0.5 - sd * uDpr, 0.0, 1.0);
  vec2 local = vLocal / uSize + 0.5;
  float cardAspect = uSize.x / uSize.y;
  float imageAspect = uImage.x / max(uImage.y, 1.0);
  vec2 scale = imageAspect > cardAspect ? vec2(cardAspect / imageAspect, 1.0) : vec2(1.0, imageAspect / cardAspect);
  scale /= 1.08;
  vec2 uv = vec2(local.x, 1.0 - local.y);
  uv = (uv - 0.5) * scale + 0.5;
  uv.x += uShift * (1.0 - scale.x) * 0.5;
  vec3 image = texture(tMap, uv).rgb;
  vec3 color = mix(uPlaceholder, image, uReady);
  float alpha = mask * uAlpha;
  fragColor = vec4(color * alpha, alpha);
}
`,_n=`#version 300 es
in vec2 position;
void main() {
  gl_Position = vec4(position, 0.0, 1.0);
}
`,Fn=`#version 300 es
precision highp float;
uniform sampler2D tScene;
uniform vec2 uResolution;
uniform float uDpr;
uniform vec2 uCenter;
uniform vec2 uHalf;
uniform float uAngle;
uniform float uExponent;
uniform float uInner;
uniform float uOuter;
uniform float uFlow;
uniform float uCurl;
uniform float uDispersion;
uniform float uStrength;
uniform float uSceneAlpha;
out vec4 fragColor;

void main() {
  vec2 frag = gl_FragCoord.xy / uDpr;
  vec2 uv = frag / uResolution;
  vec2 rel = frag - vec2(uCenter.x, uResolution.y - uCenter.y);
  float ca = cos(uAngle);
  float sa = sin(uAngle);
  vec2 local = vec2(ca * rel.x + sa * rel.y, -sa * rel.x + ca * rel.y);
  vec2 k = max(abs(local) / uHalf, vec2(1e-5));
  float nd = pow(pow(k.x, uExponent) + pow(k.y, uExponent), 1.0 / uExponent);
  vec2 grad = pow(k, vec2(uExponent - 1.0)) * sign(local) / uHalf * pow(nd, 1.0 - uExponent);
  float glen = max(length(grad), 1e-6);
  float edge = (nd - 1.0) / glen;
  vec2 outward = grad / glen;
  vec2 normal = vec2(ca * outward.x - sa * outward.y, sa * outward.x + ca * outward.y);
  vec2 along = vec2(-normal.y, normal.x);

  float t = clamp((edge + uInner) / (uInner + uOuter), 0.0, 1.0);
  float ramp = t * t * t * (t * (t * 6.0 - 15.0) + 10.0);
  float slope = 16.0 * t * t * (1.0 - t) * (1.0 - t);
  float reachX = rel.x / (uResolution.x * 0.5);
  float side = smoothstep(0.02, 0.3, abs(reachX)) * (uCurl == 0.0 ? sign(reachX) : uCurl);
  float lift = ramp * side * uFlow * uStrength;
  vec2 swirl = along * along.y * side * slope * uFlow * uStrength * 0.35;
  vec2 drift = vec2(0.0, -lift) - swirl;
  vec2 shifted = uv + drift / uResolution;

  vec2 texels = uResolution * uDpr;
  vec2 gx = dFdx(shifted);
  vec2 gy = dFdy(shifted);
  gx *= min(1.0, 3.0 / max(length(gx * texels), 1e-4));
  gy *= min(1.0, 3.0 / max(length(gy * texels), 1e-4));

  vec4 color = textureGrad(tScene, shifted, gx, gy);
  vec2 spread = vec2(0.0, side * slope * uFlow * uStrength) / uResolution * uDispersion;
  float spreadPx = length(spread * texels);
  if (color.a > 0.002 && spreadPx > 0.25) {
    vec3 base = color.rgb / color.a;
    vec3 sumColor = vec3(0.0);
    vec3 sumWeight = vec3(0.0);
    for (int i = 0; i < ${_t}; i++) {
      float s = (float(i) + 0.5) / float(${_t});
      vec4 c = textureGrad(tScene, shifted + spread * (s - 0.5), gx, gy);
      vec3 w = max(1.0 - abs(vec3(s) - vec3(0.15, 0.5, 0.85)) * 2.6, 0.0) * c.a;
      sumColor += c.rgb * (w / max(c.a, 0.002));
      sumWeight += w;
    }
    vec3 split = mix(base, sumColor / max(sumWeight, vec3(1e-4)), clamp(sumWeight * 2.0, 0.0, 1.0));
    color.rgb = mix(color.rgb, clamp(split, 0.0, 1.0) * color.a, smoothstep(0.25, 1.5, spreadPx));
  }

  fragColor = color * uSceneAlpha;
}
`,Dn=({value:m})=>C.jsx("span",{className:"flex-carousel__digits",children:String(m).padStart(2,"0").split("").map((b,Se)=>C.jsx("span",{className:"flex-carousel__digit",children:C.jsx("span",{className:"flex-carousel__reel",style:{transform:`translateY(${-Number(b)*10}%)`},children:"0123456789".split("").map(ae=>C.jsx("span",{children:ae},ae))})},Se))}),On=({items:m=Ct,preset:b="liquid",intro:Se="rise",cardHeight:ae=.5,gap:Dt=12,radius:qt=0,fit:Tt="natural",lensWidth:Nt,lensHeight:Ot,tilt:Ht,roundness:Wt,bend:Xt,reach:jt,curl:zt,dispersion:Bt,liquid:Ut,followCursor:$t,squeeze:Yt=.2,focusOnClick:Gt=!0,autoplay:Kt=!1,interval:Vt=4,captions:Qt=!0,captureWheel:Jt=!0,onChange:Ge,onSelect:Ke,ariaLabel:Zt="Image carousel",className:en="",style:tn})=>{const Ve=q.useRef(null),K=q.useRef(null),W=q.useRef(m),he=q.useRef(null),pe=q.useRef({onChange:Ge,onSelect:Ke}),[se,nn]=q.useState(0),[an,Qe]=q.useState(!1),[sn,Ie]=q.useState(!1),rn=Lt[b]||Lt.liquid,T=(l,E)=>l??rn[E],V=m&&m.length?m:Ct,on=V.map(l=>l.src).join("|");q.useEffect(()=>{W.current=V,pe.current={onChange:Ge,onSelect:Ke},K.current={intro:Se,cardHeight:ae,gap:Dt,radius:qt,fit:Tt,lensWidth:T(Nt,"lensWidth"),lensHeight:T(Ot,"lensHeight"),tilt:T(Ht,"tilt"),roundness:T(Wt,"roundness"),bend:T(Xt,"bend"),reach:T(jt,"reach"),curl:T(zt,"curl"),dispersion:T(Bt,"dispersion"),liquid:T(Ut,"liquid"),followCursor:T($t,"followCursor"),squeeze:Yt,focusOnClick:Gt,autoplay:Kt,interval:Vt,captureWheel:Jt},he.current?.wake()}),q.useEffect(()=>{he.current?.setItems(W.current)},[on]),q.useEffect(()=>{const l=Ve.current;if(!l)return;const E=new An({dpr:Math.min(window.devicePixelRatio||1,2),alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1}),p=E.gl;if(!E.isWebgl2){p.getExtension("WEBGL_lose_context")?.loseContext();return}p.clearColor(0,0,0,0);const j=p.canvas;j.style.display="block",j.style.width="100%",j.style.height="100%",j.setAttribute("aria-hidden","true"),l.prepend(j);const k=new St(p,{vertex:Cn,fragment:Ln,transparent:!0,depthTest:!1,depthWrite:!1,uniforms:{tMap:{value:new It(p)},uRect:{value:[0,0,1,1]},uResolution:{value:[1,1]},uSize:{value:[1,1]},uImage:{value:[1,1]},uRadius:{value:16},uAlpha:{value:1},uReady:{value:0},uShift:{value:0},uDpr:{value:1},uPlaceholder:{value:[.5,.5,.5]}}});k.setBlendFunc(p.ONE,p.ONE_MINUS_SRC_ALPHA);const cn=new Pt(p,{geometry:new En(p),program:k}),z=new Rn(p,{width:2,height:2,depth:!1,minFilter:p.LINEAR_MIPMAP_LINEAR,magFilter:p.LINEAR}),M={tScene:{value:z.texture},uResolution:{value:[1,1]},uDpr:{value:1},uCenter:{value:[0,0]},uHalf:{value:[1,1]},uAngle:{value:0},uExponent:{value:2},uInner:{value:60},uOuter:{value:80},uFlow:{value:0},uCurl:{value:0},uDispersion:{value:0},uStrength:{value:0},uSceneAlpha:{value:0}},un=new Pt(p,{geometry:new kn(p),program:new St(p,{vertex:_n,fragment:Fn,uniforms:M,depthTest:!1,depthWrite:!1})}),Q=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,dn=E.getExtension("EXT_texture_filter_anisotropic")?8:0;let L=[],g=1,D=1,d=0,S=0,f=0,_="spring",Je=0,J=0,Pe=performance.now(),re=!0,oe=!0,A=!0,O=-1,Z=-1/0,Ze=performance.now(),Ce=!1,ee=0,ge=0,te=null,Le=!1,ve="",_e=1,ie=0,et=0;const v={x:0,y:0,vx:0,vy:0,ready:!1},s={x:0,y:0,over:!1,down:!1,id:-1,startX:0,startY:0,startPos:0,dragging:!1,touch:!1,samples:[]},u={kind:"none",t:0,running:!1,done:!1,readyAt:0},c={index:-1,pending:-1,t:0,v:0,target:0};let me=[];const fn=(e,t)=>{const a=new It(p,{generateMipmaps:!0,minFilter:p.LINEAR_MIPMAP_LINEAR,magFilter:p.LINEAR,anisotropy:dn}),n={item:e,index:t,texture:a,aspect:.8,loaded:!1,failed:!1,ready:0,color:[.5,.5,.5],image:[1,1],dispose:()=>{}},o=new Image;return o.crossOrigin="anonymous",o.decoding="async",o.onload=()=>{if(!(!oe||!L.includes(n))){a.image=o,a.update(),n.image=[o.naturalWidth||1,o.naturalHeight||1],n.aspect=n.image[0]/n.image[1];try{const r=document.createElement("canvas");r.width=8,r.height=8;const i=r.getContext("2d",{willReadFrequently:!0});if(i){i.drawImage(o,0,0,8,8);const I=i.getImageData(0,0,8,8).data,P=[0,0,0];for(let w=0;w<I.length;w+=4)P[0]+=I[w],P[1]+=I[w+1],P[2]+=I[w+2];n.color=P.map(w=>w/64/255)}}catch{n.color=[.5,.5,.5]}n.loaded=!0,A=!0,x()}},o.onerror=()=>{oe&&(n.failed=!0,A=!0,x())},o.src=e.src,n.dispose=()=>{o.onload=null,o.onerror=null,p.deleteTexture(a.texture)},n},tt=e=>{L.forEach(t=>t.dispose()),L=e.map(fn),O=-1,te=null,Le=!0,c.target=0,c.t=0,c.v=0,c.pending=-1,Ie(!1),u.readyAt=performance.now(),A=!0,x()},xe=e=>{const t=Math.max(24,e.cardHeight*D),a=Sn[e.fit],n=L.map(i=>(a||i.aspect)*t),o=[];let r=0;for(let i=0;i<n.length;i++)o.push(r+n[i]/2),r+=n[i]+e.gap;return{cardH:t,widths:n,centers:o,gap:e.gap,loop:Math.max(r,1)}},we=(e,t)=>{let a=0,n=1/0;for(let o=0;o<e.centers.length;o++){const r=Math.abs(de(e.centers[o]-t,e.loop));r<n&&(n=r,a=o)}return a},Y=(e,t)=>{const a=we(e,t);return t+de(e.centers[a]-t,e.loop)},nt=(e,t,a)=>{const n=we(e,a),o=de(a-e.centers[n],e.loop);return Math.round((a-o-e.centers[n])/e.loop)*t.loop+t.centers[n]+o*(t.widths[n]/e.widths[n])},ye=(e,t)=>{let a=Y(e,f),n=we(e,a);const o=e.centers.length;for(let r=0;r<Math.abs(t);r++){const i=(n+(t>0?1:o-1))%o,I=t>0?e.widths[n]/2+e.gap+e.widths[i]/2:-(e.widths[i]/2+e.gap+e.widths[n]/2);a+=I,n=i}f=a,_="spring",A=!0,x()},at=(e,t)=>{const a=(t%e.centers.length+e.centers.length)%e.centers.length;f=f+de(e.centers[a]-f,e.loop),_="spring",A=!0,x()},Fe=e=>{c.index=e,c.pending=-1,c.target=1,Ie(!0),A=!0,x()},H=()=>(c.pending=-1,c.target===0?!1:(c.target=0,Ie(!1),A=!0,x(),!0)),be=()=>{u.running&&(u.t=1)},hn=()=>{const e=u.running?u.t:u.done?1:0,t={sceneAlpha:1,strength:1,card:null};if(!u.done&&!u.running)return t.sceneAlpha=0,t.strength=0,t;if(e>=1)return t;const a=u.kind;return a==="rise"?(t.strength=fe((e-.3)/.65),t.card=n=>{const o=Math.min(Math.abs(n)/(g*.6),1)*.34,r=$((e-o)/.6);return{alpha:$(r*4),x:0,y:(1-Pn(r))*D*.62,scale:.5+.5*fe((r-.18)/.82)}}):a==="bloom"?(t.strength=fe((e-.2)/.8),t.card=n=>{const o=Math.min(Math.abs(n)/(g*.6),1)*.25,r=U((e-o)/.55);return{alpha:r,x:0,y:0,scale:.92+.08*r}}):a==="spin"?(t.sceneAlpha=U(e/.25),t.strength=U((e-.55)/.45)):a==="deal"?(t.strength=U((e-.45)/.5),t.card=n=>{const o=Math.min(Math.abs(n)/(g*.6),1)*.3,r=U((e-.12-o)/.5);return{alpha:U((e-o)/.12),x:-n*(1-r),y:0,scale:1}}):(t.sceneAlpha=U(e),t.strength=U(e)),t},pn=(e,t)=>{const a=Q&&e.intro!=="none"?"fade":e.intro;if(u.kind=Ft[a]?a:"none",u.running=u.kind!=="none",u.done=!u.running,u.t=0,u.done&&Qe(!0),u.kind==="spin"){const n=t.loop*1.6+g;d=f+n,S=-n*3,_="spring"}};let De=!1;const gn=()=>{g=Math.max(1,l.clientWidth),D=Math.max(1,l.clientHeight),E.dpr=Math.min(window.devicePixelRatio||1,2,Math.sqrt(In/(g*D))),E.setSize(g,D),z.setSize(Math.max(2,Math.round(g*E.dpr)),Math.max(2,Math.round(D*E.dpr))),M.tScene.value=z.texture,A=!0},st=()=>{De=!0,x()},qe=e=>{if(J=0,De&&(De=!1,gn()),!oe)return;const t=K.current,a=Math.min(.05,Math.max(.001,(e-Pe)/1e3));if(Pe=e,!t||!L.length){re&&(J=requestAnimationFrame(qe));return}const n=xe(t),o=L.length;let r=!1;if(Le?(f=Y(n,f),d=f,S=0,Le=!1):te&&te.loop!==n.loop&&(d=nt(te,n,d),f=nt(te,n,f),s.startPos=d+(s.x-s.startX),r=!0),te=n,!u.running&&!u.done&&(L.every(y=>y.loaded||y.failed)||e-u.readyAt>3500)&&(f=Y(n,f),d=f,pn(t,n)),u.running&&(u.t=Math.min(1,u.t+a/(Ft[u.kind]||1)),u.t>=1&&(u.running=!1,u.done=!0,Qe(!0)),r=!0),_==="wheel"&&e-Je>150&&(f=Y(n,f),_="spring"),s.dragging)r=!0;else{const y=u.running&&u.kind==="spin"?9:_==="wheel"?80:55,le=2*Math.sqrt(y),ne=Math.ceil(a/(1/240)),ce=a/ne;for(let ue=0;ue<ne;ue++){const Re=y*(f-d)-le*S;S+=Re*ce,d+=S*ce}Math.abs(f-d)<.05&&Math.abs(S)<.5?(d=f,S=0):r=!0}if(Math.abs(d)>n.loop*8){const R=Math.round(d/n.loop)*n.loop;d-=R,f-=R,s.startPos-=R}const i=we(n,d);i!==O&&(O=i,nn(i),pe.current.onChange?.(i,W.current[i])),c.pending>=0&&_==="spring"&&Math.abs(f-d)<1.5&&Math.abs(S)<30&&(i===c.pending?Fe(i):c.pending=-1),t.autoplay&&!Q&&u.done&&c.target===0&&c.t<.01&&!s.over&&!s.down&&!Ce&&_==="spring"&&Math.abs(f-d)<1&&e-Z>3e3&&e-Ze>t.interval*1e3&&(Ze=e,ye(n,1)),t.autoplay&&!Q&&(r=!0);const I=Math.abs(d-et)/a;et=d;const P=Q?0:Math.min(I/2600,1);ie+=(P-ie)*(1-Math.exp(-a/(P>ie?.07:.35))),ie>.001&&(r=!0);const w=Q?0:t.liquid,Me=Math.max(-1,Math.min(1,S/2200)),mt=120,vn=2*Math.sqrt(mt)*.32;ge+=(mt*(Me-ee)-vn*ge)*a,ee+=ge*a,(Math.abs(ee)>5e-4||Math.abs(ge)>.005)&&(r=!0);const xt=64;c.v+=(xt*(c.target-c.t)-2*Math.sqrt(xt)*c.v)*a,c.t+=c.v*a,Math.abs(c.target-c.t)<5e-4&&Math.abs(c.v)<.001?(c.t=c.target,c.v=0):r=!0;const Ne=$(c.t),Oe=fe(Ne),mn=c.index>=0&&c.index<o?n.widths[c.index]:n.cardH,wt=Math.max(1,Math.min(1.3,D*.84/n.cardH,g*.92/mn)),yt=1+(wt-1)*Oe;Math.abs(yt-_e)>5e-4&&(_e=yt,l.style.setProperty("--flex-carousel-lift",_e.toFixed(4)));const Ae=hn(),He=g/2,We=D/2,bt=t.followCursor&&s.over&&!s.dragging&&!s.touch&&c.target===0,Mt=bt?s.x:He,At=bt?s.y:We;v.ready||(v.x=He,v.y=We,v.ready=!0);const Xe=110,Et=2*Math.sqrt(Xe)*.8;v.vx+=(Xe*(Mt-v.x)-Et*v.vx)*a,v.vy+=(Xe*(At-v.y)-Et*v.vy)*a,v.x+=v.vx*a,v.y+=v.vy*a,(Math.abs(Mt-v.x)+Math.abs(At-v.y)>.2||Math.abs(v.vx)+Math.abs(v.vy)>.5)&&(r=!0);const xn=n.cardH;let je=t.lensWidth*g/2,ze=t.lensHeight*g/2;const Rt=Math.abs(ee)*w;je*=1+Rt*.16,ze*=1-Rt*.08;const wn=v.x-ee*14*w;for(let R=0;R<o;R++){const y=L[R];y.loaded&&y.ready<1&&(y.ready=Math.min(1,y.ready+a/.45),r=!0)}const yn=!u.done;if(A||r||s.dragging){A=!1,me=[];const R=E.dpr;k.uniforms.uResolution.value=[g,D],k.uniforms.uDpr.value=R,k.uniforms.uRadius.value=t.radius;const y=1-$(t.squeeze)*ie,le=[];for(let h=0;h<o;h++){const N=n.widths[h],bn=de(n.centers[h]-d,n.loop);for(let Be=-3;Be<=3;Be++){const G=bn+Be*n.loop;if(Math.abs(G)-N/2>g+40)continue;const B=Ae.card?Ae.card(G):null;let ke=He+G+(B?B.x:0),Ue=y*(B?B.scale:1),$e=B?B.alpha:1;if(Ne>0)if(h===c.index&&Math.abs(G)<N)Ue*=1+(wt-1)*Oe;else{const Mn=Math.min(Math.abs(G)/g,1)*.25,kt=fe(Ne*1.25-Mn);ke+=Math.sign(G)*kt*g*.7,$e*=1-kt}const Ye=N*Ue;$e<=.001||ke+Ye/2<-40||ke-Ye/2>g+40||le.push({i:h,rel:G,x:ke,y:We+(B?B.y:0),cw:Ye,ch:xn*Ue,alpha:$e})}}le.sort((h,N)=>Math.abs(N.rel)-Math.abs(h.rel));let ne=!0;for(const h of le){const N=L[h.i];k.uniforms.tMap.value=N.texture,k.uniforms.uRect.value=[h.x,h.y,h.cw+2,h.ch+2],k.uniforms.uSize.value=[h.cw,h.ch],k.uniforms.uImage.value=N.image,k.uniforms.uAlpha.value=h.alpha,k.uniforms.uReady.value=N.ready,k.uniforms.uShift.value=Q?0:Math.max(-1,Math.min(1,h.rel/(g*.75))),k.uniforms.uPlaceholder.value=N.color,E.render({scene:cn,target:z,clear:ne}),ne=!1,me.push({index:h.i,x0:h.x-h.cw/2,x1:h.x+h.cw/2,y0:h.y-h.ch/2,y1:h.y+h.ch/2})}ne&&(E.bindFramebuffer(z),p.viewport(0,0,z.width,z.height),p.clear(p.COLOR_BUFFER_BIT)),E.bindFramebuffer(),z.texture.bind(),p.generateMipmap(p.TEXTURE_2D),M.uResolution.value=[g,D],M.uDpr.value=R,M.uCenter.value=[wn,v.y],M.uHalf.value=[Math.max(je,1),Math.max(ze,1)],M.uAngle.value=t.tilt*Math.PI/180,M.uExponent.value=2+Math.pow(1-$(t.roundness),1.5)*10;const ce=Math.max(je,1),ue=Math.max(ze,1),Re=Math.max(4,t.reach*(ce+ue)*.5);M.uInner.value=Re,M.uOuter.value=Re*1.6,M.uFlow.value=t.bend*(ce+ue)*.45,M.uCurl.value=t.curl==="rise"?1:t.curl==="fall"?-1:0,M.uDispersion.value=t.dispersion*.12*(1+Math.abs(ee)*w*1.2),M.uStrength.value=Ae.strength*(1-Oe),M.uSceneAlpha.value=Ae.sceneAlpha,E.render({scene:un})}let Ee="";if(s.over&&!s.dragging&&u.done&&t.focusOnClick){const R=me.find(y=>s.x>=y.x0&&s.x<=y.x1&&s.y>=y.y0&&s.y<=y.y1);c.target>0?Ee="close":R&&(Ee="open")}Ee!==ve&&(ve=Ee,ve?l.setAttribute("data-hover",ve):l.removeAttribute("data-hover")),re&&(r||yn||A||s.down)&&(J=requestAnimationFrame(qe))},x=()=>{J||!re||!oe||(Pe=performance.now(),J=requestAnimationFrame(qe))},Te=e=>{const t=l.getBoundingClientRect();return[e.clientX-t.left,e.clientY-t.top]},rt=e=>{if(e.button!==void 0&&e.button>0)return;be();const[t,a]=Te(e);s.down=!0,s.id=e.pointerId,s.touch=e.pointerType==="touch",s.startX=t,s.startY=a,s.x=t,s.y=a,s.startPos=d,s.dragging=!1,s.samples=[{x:t,t:performance.now()}],Z=performance.now(),Math.abs(S)>40&&(f=d,S=0),A=!0,x()},ot=e=>{const[t,a]=Te(e);if(s.x=t,s.y=a,s.over=!0,s.down&&e.pointerId===s.id){const n=t-s.startX,o=a-s.startY,r=s.touch?10:5;if(!s.dragging){if(s.touch&&Math.abs(o)>r&&Math.abs(o)>Math.abs(n)){s.down=!1;return}if(Math.abs(n)>r){s.dragging=!0,s.startX=t,s.startPos=d,H();try{l.setPointerCapture(e.pointerId)}catch{s.dragging=!0}l.setAttribute("data-dragging","")}}if(s.dragging){d=s.startPos-(t-s.startX),f=d,S=0;const i=performance.now();for(s.samples.push({x:t,t:i});s.samples.length>2&&i-s.samples[0].t>100;)s.samples.shift()}}A=!0,x()},it=e=>{if(!s.down||e.pointerId!==s.id)return;s.down=!1,l.removeAttribute("data-dragging");const t=K.current;if(!t)return;const a=xe(t);if(Z=performance.now(),s.dragging){s.dragging=!1;const i=performance.now(),I=s.samples[0],P=s.samples[s.samples.length-1];let w=0;I&&P&&P.t>I.t&&i-P.t<70&&(w=-((P.x-I.x)/(P.t-I.t))*1e3),S=w;const Me=Y(a,d+w*.32);f=Me,Math.abs(w)>400&&Math.abs(Me-d)<1&&ye(a,w>0?1:-1),_="spring",x();return}if(H())return;const[n,o]=Te(e),r=me.find(i=>n>=i.x0&&n<=i.x1&&o>=i.y0&&o<=i.y1);if(r)if(r.index===O&&Math.abs(f-d)<2){pe.current.onSelect?.(r.index,W.current[r.index]);const i=W.current[r.index]?.link;i?window.location.assign(i):t.focusOnClick&&Fe(r.index)}else{const i=(r.x0+r.x1)/2-g/2;f=Y(a,d+i),_="spring",t.focusOnClick&&(c.pending=r.index),x()}},lt=()=>{s.over=!1,A=!0,x()},ct=()=>{s.down=!1,s.dragging=!1,l.removeAttribute("data-dragging");const e=K.current;e&&(f=Y(xe(e),d),_="spring",x())},ut=e=>{const t=K.current;if(!t||e.ctrlKey)return;let a=e.deltaX,n=e.deltaY;e.shiftKey&&Math.abs(a)<Math.abs(n)&&(a=n,n=0);const o=e.deltaMode===1?16:e.deltaMode===2?D:1,r=Math.abs(a)>Math.abs(n);if(!r&&!t.captureWheel||(e.preventDefault(),be(),Z=performance.now(),H()))return;const i=Math.max(-120,Math.min(120,(r?a:n)*o));f+=i*1.25,_="wheel",Je=performance.now(),x()},dt=e=>{const t=K.current;if(!t)return;const a=xe(t);if(e.key==="ArrowRight"||e.key==="ArrowDown")e.preventDefault(),be(),H(),Z=performance.now(),ye(a,1);else if(e.key==="ArrowLeft"||e.key==="ArrowUp")e.preventDefault(),be(),H(),Z=performance.now(),ye(a,-1);else if(e.key==="Home")e.preventDefault(),H(),at(a,0);else if(e.key==="End")e.preventDefault(),H(),at(a,L.length-1);else if(e.key==="Escape")H()&&e.preventDefault();else if(e.key==="Enter"||e.key===" "){if(e.preventDefault(),H()||O<0)return;pe.current.onSelect?.(O,W.current[O]);const n=W.current[O]?.link;n?window.location.assign(n):t.focusOnClick&&Fe(O)}},ft=()=>{Ce=!0},ht=()=>{Ce=!1},pt=()=>{document.hidden||x()};l.addEventListener("pointerdown",rt),l.addEventListener("pointermove",ot),l.addEventListener("pointerup",it),l.addEventListener("pointerleave",lt),l.addEventListener("pointercancel",ct),l.addEventListener("wheel",ut,{passive:!1}),l.addEventListener("keydown",dt),l.addEventListener("focus",ft),l.addEventListener("blur",ht),document.addEventListener("visibilitychange",pt);const gt=new ResizeObserver(st);gt.observe(l);const vt=new IntersectionObserver(([e])=>{re=e.isIntersecting,x()});return vt.observe(l),he.current={wake:()=>{A=!0,x()},setItems:tt},st(),tt(W.current),()=>{oe=!1,re=!1,he.current=null,cancelAnimationFrame(J),gt.disconnect(),vt.disconnect(),l.removeEventListener("pointerdown",rt),l.removeEventListener("pointermove",ot),l.removeEventListener("pointerup",it),l.removeEventListener("pointerleave",lt),l.removeEventListener("pointercancel",ct),l.removeEventListener("wheel",ut),l.removeEventListener("keydown",dt),l.removeEventListener("focus",ft),l.removeEventListener("blur",ht),document.removeEventListener("visibilitychange",pt),L.forEach(e=>e.dispose()),L=[],p.getExtension("WEBGL_lose_context")?.loseContext(),j.parentNode&&j.parentNode.removeChild(j)}},[]);const X=V[se]||V[0],ln=X?X.title||X.alt||`Image ${se+1}`:"";return C.jsxs("div",{ref:Ve,className:`flex-carousel ${en}`.trim(),style:{...tn,"--flex-carousel-half":`${Math.min(Math.max(ae,.05),1)*50}%`},role:"region","aria-roledescription":"carousel","aria-label":Zt,tabIndex:0,children:[Qt&&X&&an&&C.jsxs("div",{className:"flex-carousel__caption","aria-hidden":"true",children:[C.jsxs("span",{className:"flex-carousel__title",children:[X.title||X.alt,X.subtitle&&C.jsx("span",{className:"flex-carousel__subtitle",children:X.subtitle})]},se),C.jsxs("span",{className:"flex-carousel__count","data-hidden":sn?"":void 0,children:[C.jsx(Dn,{value:se+1}),C.jsx("span",{className:"flex-carousel__slash",children:"/"}),C.jsx("span",{children:String(V.length).padStart(2,"0")})]})]}),C.jsx("div",{className:"flex-carousel__live","aria-live":"polite","aria-atomic":"true",children:`${ln}, ${se+1} of ${V.length}`})]})};export{On as default};
