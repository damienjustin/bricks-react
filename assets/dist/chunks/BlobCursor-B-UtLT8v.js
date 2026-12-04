import{r as be,j as Dt}from"./react-CUuyZoC8.js";import{W as _t,c as Ot,A as qt,V as Ft,S as Nt,ba as Ht,bb as Xt,O as jt,t as Gt,i as Ut,q as nt,a5 as st,aJ as Zt,aK as Vt,M as at,aO as rt,bc as Jt,bd as $t,v as Wt,u as Yt,h as ye,e as Qt,Q as Kt}from"./three-BzcCX9L2.js";import"./helpers-CUz_VXi_.js";const V=8,eo=.7,to=.6,it=16,xe=96,we=48,oo=30,no=["chrome","jelly","pearl","ink"],so=["normal","difference","exclusion","multiply","screen","overlay"],ao='a, button, input, select, textarea, label, summary, [role="button"], [data-blob-grow]',ro=`
#define BLOB_MAX ${we}
uniform vec4 blobSeg[BLOB_MAX];
uniform vec4 blobInfo[BLOB_MAX];
uniform int blobCount;
uniform int blobHeadEnd;
uniform int blobTubeEnd;
uniform float blobJoin;
uniform float blobLift;
uniform float blobTop;
uniform float blobRef;
uniform vec2 blobDepth;
varying vec2 vBlobSpot;

vec4 blobPart(vec2 p, int i, float z) {
  vec4 seg = blobSeg[i];
  vec2 r = blobInfo[i].xy;
  vec2 axis = seg.zw - seg.xy;
  float len = length(axis);
  if (len <= abs(r.x - r.y) + 0.001) {
    vec2 d = p - (r.x >= r.y ? seg.xy : seg.zw);
    float dist = max(sqrt(dot(d, d) + z * z), 0.0001);
    return vec4(dist - max(r.x, r.y), vec3(d, z) / dist);
  }
  vec2 dir = axis / len;
  vec2 rel = p - seg.xy;
  float u = dot(rel, dir);
  vec2 side = rel - dir * u;
  float w = sqrt(dot(side, side) + z * z);
  float b = (r.x - r.y) / len;
  float a = sqrt(1.0 - b * b);
  float along = a * u - b * w;
  vec3 f = vec3(a * w + b * u - r.x, a, b);
  if (along < 0.0) {
    float d = max(sqrt(w * w + u * u), 0.0001);
    f = vec3(d - r.x, w / d, u / d);
  } else if (along > a * len) {
    float d = max(sqrt(w * w + (u - len) * (u - len)), 0.0001);
    f = vec3(d - r.y, w / d, (u - len) / d);
  }
  return vec4(f.x, vec3(dir * f.z, 0.0) + vec3(side, z) / max(w, 0.0001) * f.y);
}

vec4 blobSmooth(vec4 a, vec4 b, float k) {
  float h = k > 0.0 ? max(k - abs(a.x - b.x), 0.0) / k : 0.0;
  float weight = b.x < a.x ? 1.0 - 0.5 * h * h : 0.5 * h * h;
  return vec4(min(a.x, b.x) - h * h * h * k / 6.0, mix(a.yzw, b.yzw, weight));
}

vec4 blobShape(vec2 p, float z) {
  vec4 body = blobPart(p, 0, z);
  for (int i = 1; i < BLOB_MAX; i++) {
    if (i >= blobHeadEnd) break;
    body = blobSmooth(body, blobPart(p, i, z), blobInfo[i].z);
  }
  if (blobTubeEnd > blobHeadEnd) {
    vec4 tube = blobPart(p, blobHeadEnd, z);
    for (int i = blobHeadEnd + 1; i < BLOB_MAX; i++) {
      if (i >= blobTubeEnd) break;
      tube = blobSmooth(tube, blobPart(p, i, z), blobInfo[i].z);
    }
    body = blobSmooth(body, tube, blobJoin);
  }
  for (int i = blobTubeEnd; i < BLOB_MAX; i++) {
    if (i >= blobCount) break;
    body = blobSmooth(body, blobPart(p, i, z), blobInfo[i].z);
  }
  return body;
}
`,io=`
  vec4 blobBase = blobShape(vBlobSpot, 0.0);
  float blobAlpha = clamp(0.5 - blobBase.x / max(fwidth(blobBase.x), 0.0001), 0.0, 1.0);
  if (blobAlpha <= 0.0) discard;
  float blobLow = 0.0;
  float blobHigh = blobTop;
  float blobZ = min(sqrt(max(-blobBase.x, 0.0) * max(2.0 * blobRef + blobBase.x, 0.0)), blobTop);
  for (int k = 0; k < 8; k++) {
    vec4 blobTry = blobShape(vBlobSpot, blobZ);
    if (blobTry.x > 0.0) blobHigh = blobZ;
    else blobLow = blobZ;
    float blobNext = blobZ - blobTry.x / max(blobTry.w, 0.0001);
    blobZ = blobNext > blobLow && blobNext < blobHigh ? blobNext : 0.5 * (blobLow + blobHigh);
  }
  vec4 blobAt = blobShape(vBlobSpot, blobZ);
  vec3 blobNormal = normalize(vec3(blobAt.yz, blobAt.w / blobLift));
  gl_FragDepth = blobDepth.x - blobDepth.y * blobZ * blobLift;
`,lo=`
  float faceDirection = 1.0;
  vec3 normal = normalize((viewMatrix * vec4(blobNormal, 0.0)).xyz);
  vec3 nonPerturbedNormal = normal;
`,lt=(k,J,$)=>{Object.assign(k.uniforms,J),k.vertexShader=k.vertexShader.replace("void main() {",`varying vec2 vBlobSpot;
void main() {`).replace("#include <project_vertex>",`#include <project_vertex>
	vBlobSpot = (modelMatrix * vec4(transformed, 1.0)).xy;`),k.fragmentShader=k.fragmentShader.replace("void main() {",`${ro}
void main() {
${$}`).replace("vec4 diffuseColor = vec4( diffuse, opacity );","vec4 diffuseColor = vec4( diffuse, opacity * blobAlpha );").replace("#include <normal_fragment_begin>",lo)},u=(k,J,$)=>Math.min($,Math.max(J,k)),l=(k,J,$)=>k+(J-k)*$,_e=()=>({x:0,y:0,vx:0,vy:0,size:0}),uo=({material:k="chrome",color:J="#3B82F6",size:$=140,morph:ct=0,morphSpeed:bt=.4,depth:ht=1,trail:ut=16,lag:dt=.55,goo:pt=1,stretch:ft=.6,wobble:vt=1,drip:mt=0,splash:yt=!0,splashCount:xt=6,splashSpeed:wt=.5,splashSize:Mt=.5,splashGravity:gt=0,regrow:St=.5,shine:zt=1,shadow:Et=!1,blend:Oe="normal",hideCursor:At=!0,className:kt="",style:Bt})=>{const qe=be.useRef(null),O=be.useRef(null),Me=be.useRef(null);return O.current={material:no.includes(k)?k:"chrome",color:J,size:u($,12,400),morph:u(ct,0,1),morphSpeed:u(bt,0,1),depth:u(ht,0,1),trail:u(Math.round(ut),0,it),lag:u(dt,0,1),goo:u(pt,0,1),stretch:u(ft,0,1),wobble:u(vt,0,1),drip:u(mt,0,1),splash:yt,splashCount:u(Math.round(xt),1,32),splashSpeed:u(wt,0,1),splashSize:u(Mt,0,1),splashGravity:u(gt,0,1),regrow:u(St,0,1),shine:u(zt,0,1),shadow:Et,blend:so.includes(Oe)?Oe:"normal",hideCursor:At},be.useEffect(()=>{Me.current?.()}),be.useEffect(()=>{const X=qe.current;if(!X)return;let S;try{S=new _t({alpha:!0,antialias:!0,premultipliedAlpha:!0})}catch{return}S.setClearColor(0,0),S.outputColorSpace=Ot,S.toneMapping=qt,S.toneMappingExposure=1,S.shadowMap.enabled=!0,S.shadowMap.type=Ft,S.shadowMap.autoUpdate=!0;const K=S.domElement;K.className="blob-cursor-canvas",K.setAttribute("aria-hidden","true"),X.appendChild(K);const W=new Nt,Fe=new Ht(S),Rt=new Xt,Ne=Fe.fromScene(Rt,.03);Fe.dispose(),W.environment=Ne.texture,W.environmentRotation.set(-.9,.35,0);const B=new jt(-1,1,1,-1,1,6e3);B.position.set(0,0,2e3);const T=new Gt(16777215,1.4);T.castShadow=!0,T.shadow.mapSize.set(2048,2048),T.shadow.radius=14,T.shadow.blurSamples=20,T.shadow.bias=-4e-4,W.add(T,T.target);const C={blobSeg:{value:new Float32Array(we*4)},blobInfo:{value:new Float32Array(we*4)},blobCount:{value:0},blobHeadEnd:{value:0},blobTubeEnd:{value:0},blobJoin:{value:0},blobLift:{value:1},blobTop:{value:1},blobRef:{value:1},blobDepth:{value:new Ut((B.position.z-B.near)/(B.far-B.near),1/(B.far-B.near))}},He=e=>lt(e,C,io),ae=new nt({transparent:!0}),he=new st({transparent:!0});ae.onBeforeCompile=He,he.onBeforeCompile=He;const ge=new Zt({depthPacking:Vt});ge.onBeforeCompile=e=>lt(e,C,"if (blobShape(vBlobSpot, 0.0).x > 0.0) discard;");const ue=new nt,Se=new st,q=new at(new rt(1,1),ae);q.castShadow=!0,q.frustumCulled=!1,q.customDepthMaterial=ge,W.add(q);const j=new at(new rt(1,1),new Jt({opacity:.22}));j.receiveShadow=!0,W.add(j);const Xe=new $t(1,32,24),M=new Wt(Xe,ue,xe);M.castShadow=!0,M.frustumCulled=!1,M.count=0,W.add(M);const je=new Yt,ze=new Kt,Ge=new ye,Lt=new ye(1,0,0),Ue=new ye,Ze=new ye,re=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,p={width:1,height:1},c={x:0,y:0,inside:!1,down:!1,hover:!1,seen:!1},b=_e(),I=Array.from({length:V},(e,t)=>({..._e(),spread:t/(V-1),angle:t/V*Math.PI*2,shape:0,tx:0,ty:0,grow:1})),D=Array.from({length:it},_e),L=[],m={value:0,velocity:0},x={value:1,wait:0},de=Array.from({length:4},()=>Math.random()*Math.PI*2);let ie=Math.random()*60,Ee=0,le=0,Ae=0,ke=!0,ee=null,pe=0,Be=!1;const Ct=()=>{p.width=Math.max(1,X.clientWidth),p.height=Math.max(1,X.clientHeight),S.setPixelRatio(Math.min(window.devicePixelRatio||1,2)),S.setSize(p.width,p.height,!1),B.left=-p.width/2,B.right=p.width/2,B.top=p.height/2,B.bottom=-p.height/2,B.updateProjectionMatrix();const e=Math.max(p.width,p.height)*.75,t=T.shadow.camera;t.left=-e,t.right=e,t.top=e,t.bottom=-e,t.near=1,t.far=e*6,t.updateProjectionMatrix(),j.scale.set(p.width*1.5,p.height*1.5,1)},Ve=()=>{Be=!0,Y()},Je=()=>{const e=O.current,t=new Qt;try{t.set(e.color)}catch{t.set("#ffffff")}for(const n of[ae,ue])n.color.copy(t),n.metalness=0,n.roughness=.2,n.clearcoat=0,n.clearcoatRoughness=0,n.iridescence=0,n.envMapIntensity=1,e.material==="chrome"?(n.metalness=1,n.roughness=l(.3,.04,e.shine),n.envMapIntensity=l(.9,1.3,e.shine)):e.material==="jelly"?(n.roughness=l(.5,.18,e.shine),n.clearcoat=1,n.clearcoatRoughness=l(.25,.02,e.shine),n.envMapIntensity=l(.5,.9,e.shine)):e.material==="pearl"&&(n.metalness=.35,n.roughness=l(.4,.1,e.shine),n.clearcoat=1,n.clearcoatRoughness=.05,n.iridescence=1,n.iridescenceIOR=1.75,n.iridescenceThicknessRange=[240,820],n.envMapIntensity=1.15),n.needsUpdate=!0;he.color.copy(t),Se.color.copy(t);const s=e.material==="ink";q.material=s?he:ae,M.material=s?Se:ue,j.material.opacity=.22,X.style.mixBlendMode=e.blend;const d=X.parentElement;if(e.hideCursor&&d&&!ee){const n=d.style.cursor;d.style.cursor="none",ee=()=>{d.style.cursor=n}}else!e.hideCursor&&ee&&(ee(),ee=null);Y()},$e=(e,t)=>{for(const s of[b,...I,...D])s.x=e,s.y=t,s.vx=0,s.vy=0},We=e=>{const t=X.getBoundingClientRect(),s=e.clientX-t.left,d=e.clientY-t.top;return{x:s,y:d,inside:s>=0&&d>=0&&s<=t.width&&d<=t.height}},Ye=e=>{if(e.pointerType==="touch"&&!c.down)return;const t=We(e);t.inside&&(!c.inside||!c.seen)&&m.value<.05&&$e(t.x,t.y),c.x=t.x,c.y=t.y,c.inside=t.inside,c.seen=!0;const s=e.target instanceof Element?e.target:null;c.hover=t.inside&&!!s?.closest(ao),Y()},It=()=>{const e=O.current,t=e.size/2*Math.cbrt(x.value);for(const v of I){const R=Math.random()*Math.PI*2,P=t*l(4,9,Math.random())*l(.6,1.2,e.wobble);v.vx+=Math.cos(R)*P,v.vy+=Math.sin(R)*P}if(!e.splash)return;const s=l(.12,.42,e.splashSize),d=l(320,1600,e.splashSpeed),n=Math.random()*Math.PI*2,w=[];let f=0;for(let v=0;v<e.splashCount;v++){const R=n+v/e.splashCount*Math.PI*2+(Math.random()-.5)*(Math.PI/e.splashCount),P=Math.random(),z=d*l(1.3,.75,P)*l(.85,1.15,Math.random()),g=e.size/2*s*l(.65,1.3,P),_=Math.cos(R)*z+b.vx*.4,G=Math.sin(R)*z+b.vy*.4;f+=Math.pow(g/(e.size/2),3),w.push({x:b.x+Math.cos(R)*t*.35,y:b.y+Math.sin(R)*t*.35,vx:_,vy:G,cx:_*.45,cy:G*.45,r:g,share:0,age:0,life:oo,drag:.6,free:!1,sink:-1})}const F=x.value;x.value=Math.max(.2,F-u(f*2.4,.25,.7)),x.wait=.28;for(const v of w)v.share=(F-x.value)*Math.pow(v.r/(e.size/2),3)/f,L.length>=xe&&L.shift(),L.push(v)},Qe=e=>{const t=We(e);t.inside&&(e.pointerType==="touch"&&m.value<.05&&$e(t.x,t.y),c.x=t.x,c.y=t.y,c.inside=!0,c.seen=!0,c.down=!0,m.velocity-=2,re||It(),Y())},fe=e=>{c.down&&(c.down=!1,m.velocity+=1.2,e.pointerType==="touch"&&(c.inside=!1),Y())},Ke=e=>{e.relatedTarget||(c.inside=!1,c.down=!1,Y())},et=()=>{c.inside=!1,c.down=!1,Y()},Re=(e,t,s,d,n,w,f=0,F=0)=>{e.vx+=((t-e.x)*d-(e.vx-f)*n)*w,e.vy+=((s-e.y)*d-(e.vy-F)*n)*w,e.x+=e.vx*w,e.y+=e.vy*w},Pt=e=>{const t=O.current,s=t.size/2,d=Math.max(1,Math.ceil(e/(1/240))),n=e/d,w=re?2400:l(1200,160,t.lag),f=l(900,260,t.lag),F=l(3e4,1500,t.stretch),v=2*Math.sqrt(F)*l(.95,.65,t.wobble),R=l(.95,.4,t.wobble),P=c.inside&&c.seen,z=P?c.down?.86:c.hover?1.3:1:0;re||(ie+=e*4*Math.pow(t.morphSpeed,1.5));const g=t.morph*(.6+.4*Math.sin(ie*.71+de[0])),_=ie*.23+de[1],G=t.morph*.8*(.5+.5*Math.sin(ie*.53+de[2])),Le=de[3]-ie*.17;let ve=0;for(const r of I)r.shape=g*Math.cos(2*(r.angle-_))+G*Math.cos(3*(r.angle-Le)),ve+=r.shape*r.shape/V;const te=1/(1+.3*ve);for(const r of I){const i=s*u(.14+.75*r.shape,0,.8)*te;r.tx=Math.cos(r.angle)*i,r.ty=Math.sin(r.angle)*i,r.grow=(1+.35*r.shape)*te}for(let r=0;r<d;r++){Re(b,c.x,c.y,w,2*Math.sqrt(w)*.9,n);for(const a of I){const E=f*l(1.3,.7,a.spread);Re(a,b.x+a.tx,b.y+a.ty,E,2*Math.sqrt(E)*R,n,b.vx,b.vy)}for(let a=0;a<t.trail;a++){const E=a>0?D[a-1]:b;Re(D[a],E.x,E.y,F,v,n)}const i=t.splashGravity*2200,y=1-Math.exp(-18*n);for(const a of L){if(a.age+=n,a.sink>=0){const N=Math.min(1,a.sink+n/.14);x.value=Math.min(1.35,x.value+a.share*(N-a.sink)),a.sink=N,a.x+=(b.x-a.x)*y,a.y+=(b.y-a.y)*y;continue}const E=Math.exp(-a.drag*n);a.vx=a.cx+(a.vx-a.cx)*E,a.vy=a.cy+(a.vy-a.cy)*E+i*n,a.x+=a.vx*n,a.y+=a.vy*n}m.velocity+=((z-m.value)*300-m.velocity*2*Math.sqrt(300)*l(.8,.38,t.wobble))*n,m.value+=m.velocity*n,m.value<0&&(m.value=0,m.velocity=Math.max(0,m.velocity))}const Ce=s*Math.max(m.value,0)*Math.cbrt(x.value),oe=(r,i)=>i.some(y=>y.size>0&&Math.hypot(r.x-y.x,r.y-y.y)<y.size+r.r*.9),U=t.trail>0?D[t.trail-1]:I[V-1],Ie=Math.hypot(b.vx,b.vy);for(P&&!re&&(Ee+=e*t.drip*26*u((Ie-600)/1800,0,1));Ee>=1;){Ee-=1;const r=s*l(.07,.17,Math.random());if(Math.hypot(U.x-b.x,U.y-b.y)<Ce+r*2)continue;const i=Math.pow(r/s,3)*2.4;x.value=Math.max(.2,x.value-i),L.length>=xe&&L.shift(),L.push({x:U.x+(Math.random()-.5)*r,y:U.y+(Math.random()-.5)*r,vx:U.vx*.2,vy:U.vy*.2,cx:0,cy:0,r,share:i,age:0,life:l(2.5,4,Math.random()),drag:9,free:!0,sink:-1})}for(let r=L.length-1;r>=0;r--){const i=L[r];if(i.free&&i.sink<0&&i.age>.3&&m.value>.05&&(oe(i,I)||oe(i,D))){i.sink=0;const E=Math.min(.5,i.share*4);for(const N of I)N.vx+=(i.vx-b.vx)*E,N.vy+=(i.vy-b.vy)*E}const y=i.r*3;(i.x<-y||i.y<-y||i.x>p.width+y||i.y>p.height+y||i.sink>=1||i.age>i.life)&&L.splice(r,1)}x.wait>0?x.wait-=e:x.value+=(1-x.value)*(1-Math.exp(-e*l(.9,6,t.regrow)))},Tt=()=>{const e=O.current,s=e.size/2*Math.max(m.value,0)*Math.cbrt(x.value),d=s>=.5,n=s*l(.3,.9,e.goo),w=s+n,f=l(.3,1,e.depth),F=we-V-e.trail,v=[],R=[];M.count=0;for(const o of I)o.size=0;for(const o of D)o.size=0;for(const o of L){const h=Math.hypot(o.x-b.x,o.y-b.y),Z=o.free||!d?1:u((h-s*.55)/(s*.6),0,1),ne=Math.min(Z*Z*(3-2*Z),o.age/.06,(o.life-o.age)/.9),A=o.r*ne*(o.sink<0?1:Math.cbrt(1-o.sink));if(A<.6)continue;if(d&&R.length<F&&(o.sink>=0||!o.free&&h<w+A)){const Q=o.sink>=0?0:u((h-s*.6)/(w+A-s*.6),0,1);R.push([o.x,o.y,o.x,o.y,A,A,Math.min(n,A*1.2)*(1-Q*Q*(3-2*Q))]);continue}if(o.free=!0,M.count>=xe)continue;const ce=Math.hypot(o.vx,o.vy),me=d?u((h-w-A)/(A*2),0,1):1,se=1+Math.min(ce/2600,.6)*e.stretch*me;Ge.set(o.vx,-o.vy,0),ce>1?ze.setFromUnitVectors(Lt,Ge.normalize()):ze.identity(),Ue.set(o.x-p.width/2,p.height/2-o.y,0),Ze.set(A*se,A/Math.sqrt(se),A/Math.sqrt(se)*f),je.compose(Ue,ze,Ze),M.setMatrixAt(M.count,je),M.count++}M.instanceMatrix.needsUpdate=!0;const P=-(e.size/2)*.9*f;if(j.position.set(0,0,P),T.target.position.set(0,0,P),T.position.set(-.42,.5,.76).multiplyScalar(Math.max(p.width,p.height)*2),!d)return{blob:!1,spray:M.count>0};for(const o of I){const h=s*eo*o.grow;o.size=h+s*.3,v.push([o.x,o.y,o.x,o.y,h,h,s*to])}const z=[b,...D.slice(0,e.trail)],g=[0];for(let o=1;o<z.length;o++)g.push(g[o-1]+Math.hypot(z[o].x-z[o-1].x,z[o].y-z[o-1].y));const _=g[g.length-1],G=u(_/s,0,1),Le=s*l(.6,.95,G*G*(3-2*G)),ve=l(.75,1.6,u(_/(s*6),0,1)),te=o=>l(s*.1,Le,Math.pow(1-o,ve)),Ce=o=>{let h=1;for(;h<g.length-1&&g[h]<o;)h++;const Z=g[h]-g[h-1],ne=Z>0?u((o-g[h-1])/Z,0,1):0;return[l(z[h-1].x,z[h].x,ne),l(z[h-1].y,z[h].y,ne)]};for(let o=0;o<e.trail;o++)D[o].size=te(_>0?g[o+1]/_:1);let oe=[b.x,b.y];for(let o=1;o<=e.trail;o++){const h=Ce(_*o/e.trail);v.push([oe[0],oe[1],h[0],h[1],te((o-1)/e.trail),te(o/e.trail),s*.06]),oe=h}v.push(...R);const U=C.blobSeg.value,Ie=C.blobInfo.value;let r=1/0,i=1/0,y=-1/0,a=-1/0;const E=s*l(.2,.6,e.goo);let N=E;return v.forEach(([o,h,Z,ne,A,ce,me],se)=>{const Q=o-p.width/2,Pe=p.height/2-h,Te=Z-p.width/2,De=p.height/2-ne,H=Math.max(A,ce)+me;U.set([Q,Pe,Te,De],se*4),Ie.set([A,ce,me,0],se*4),r=Math.min(r,Q-H,Te-H),y=Math.max(y,Q+H,Te+H),i=Math.min(i,Pe-H,De-H),a=Math.max(a,Pe+H,De+H),N=Math.max(N,H)}),C.blobCount.value=v.length,C.blobHeadEnd.value=V,C.blobTubeEnd.value=V+e.trail,C.blobJoin.value=E,C.blobTop.value=N,C.blobRef.value=s,C.blobLift.value=f,q.position.set((r+y)/2,(i+a)/2,0),q.scale.set(y-r+4,a-i+4,1),{blob:!0,spray:M.count>0}},tt=e=>{if(le=0,Be&&(Be=!1,Ct()),!ke)return;const t=Math.min(1/30,Math.max(1/240,(e-Ae)/1e3));Ae=e,Pt(t);const s=Tt(),d=s.blob||s.spray;q.visible=s.blob,M.visible=s.spray,j.visible=d&&O.current.shadow,S.render(W,B);let n=Math.hypot(b.vx,b.vy)+Math.abs(m.velocity)*40+L.length*100+Math.abs(1-x.value)*400;for(const f of I)n+=Math.hypot(f.vx,f.vy);for(let f=0;f<O.current.trail;f++)n+=Math.hypot(D[f].vx,D[f].vy);const w=c.inside&&O.current.morph>0&&O.current.morphSpeed>0&&!re;pe=n>1.5||w?0:pe+t,!(!d&&!c.inside)&&(pe>.4||(le=requestAnimationFrame(tt)))};function Y(){le||!ke||(pe=0,Ae=performance.now(),le=requestAnimationFrame(tt))}const ot=new ResizeObserver(Ve);return ot.observe(X),window.addEventListener("pointermove",Ye,{passive:!0}),window.addEventListener("pointerdown",Qe,{passive:!0}),window.addEventListener("pointerup",fe,{passive:!0}),window.addEventListener("pointercancel",fe,{passive:!0}),document.addEventListener("pointerout",Ke),window.addEventListener("blur",et),Me.current=Je,Ve(),Je(),()=>{ke=!1,cancelAnimationFrame(le),Me.current=null,ee?.(),ot.disconnect(),window.removeEventListener("pointermove",Ye),window.removeEventListener("pointerdown",Qe),window.removeEventListener("pointerup",fe),window.removeEventListener("pointercancel",fe),document.removeEventListener("pointerout",Ke),window.removeEventListener("blur",et),q.geometry.dispose(),ae.dispose(),he.dispose(),ge.dispose(),Xe.dispose(),M.dispose(),ue.dispose(),Se.dispose(),j.geometry.dispose(),j.material.dispose(),Ne.dispose(),S.dispose(),K.parentNode&&K.parentNode.removeChild(K)}},[]),Dt.jsx("div",{ref:qe,className:`blob-cursor ${kt}`.trim(),style:Bt})};export{uo as default};
