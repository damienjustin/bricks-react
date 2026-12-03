import{r as H,j as Ee}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const A=96,ye=.18,Et=1024,We=96,ae=260,yt={gloss:0,matte:1,holo:2};let qe=1;const Tt=`#version 300 es
in vec2 aGrid;
uniform vec2 uCanvas;
uniform vec2 uMesh;
uniform vec2 uCenter;
uniform vec2 uDir;
uniform float uFold;
uniform float uRadius;
uniform float uAngle;
uniform float uScale;
uniform float uLift;
uniform int uPass;
uniform vec2 uShadowOffset;
uniform vec2 uShadowSlope;
out vec2 vUv;
out float vFold;
out vec3 vNormal;
out vec3 vPos;
out float vHeight;
out float vCurl;
const float PI = 3.14159265;

void main() {
  vec2 local = (aGrid - 0.5) * uMesh;
  float s = dot(local, uDir);
  float d = uFold - s;
  vec3 normal = vec3(0.0, 0.0, 1.0);
  float z = 0.0;
  vec2 p = local;
  if (d > 0.0) {
    float theta = d / uRadius;
    float along = uFold + d - PI * uRadius;
    z = 2.0 * uRadius;
    normal = vec3(0.0, 0.0, -1.0);
    if (theta < PI) {
      along = uFold - uRadius * sin(theta);
      z = uRadius * (1.0 - cos(theta));
      normal = vec3(uDir * sin(theta), cos(theta));
    }
    p += (along - s) * uDir;
  }
  float c = cos(uAngle);
  float sn = sin(uAngle);
  vec2 turned = vec2(c * p.x - sn * p.y, sn * p.x + c * p.y) * uScale;
  vNormal = vec3(c * normal.x - sn * normal.y, sn * normal.x + c * normal.y, normal.z);
  vUv = aGrid;
  vFold = d;
  vCurl = z * uScale;
  float height = z * uScale + uLift;
  vec2 screen = uCenter + turned;
  float depth = 0.0;
  if (uPass == 0 || uPass == 2) {
    vHeight = uPass == 0 ? height : z * uScale;
    screen += uShadowOffset + uShadowSlope * vHeight;
  } else {
    vHeight = height;
    depth = clamp(-height / 1000.0, -1.0, 1.0);
  }
  vPos = vec3(uCenter + turned, height);
  gl_Position = vec4(screen.x / uCanvas.x * 2.0 - 1.0, 1.0 - screen.y / uCanvas.y * 2.0, depth, 1.0);
}`,Rt=`#version 300 es
precision highp float;
precision highp int;
uniform sampler2D uImage;
uniform int uPass;
uniform int uFinish;
uniform vec3 uBack;
uniform vec3 uLight;
uniform float uShine;
uniform float uShadow;
uniform float uTexel;
uniform float uLod;
uniform float uRadius;
uniform vec2 uGlint;
in vec2 vUv;
in float vFold;
in vec3 vNormal;
in vec3 vPos;
in float vHeight;
in float vCurl;
out vec4 outColor;

float hash(vec2 p) {
  vec3 q = fract(vec3(p.xyx) * 0.1031);
  q += dot(q, q.yzx + 33.33);
  return fract((q.x + q.y) * q.z);
}

vec3 spectrum(float t) {
  t = fract(t) * 6.0;
  vec3 a = vec3(1.0, 0.478, 0.46);
  vec3 b = vec3(1.0, 0.928, 0.38);
  vec3 c = vec3(0.659, 1.0, 0.38);
  vec3 d = vec3(0.52, 1.0, 0.968);
  vec3 e = vec3(0.48, 0.584, 1.0);
  vec3 f = vec3(0.68, 0.52, 1.0);
  if (t < 1.0) return mix(a, b, t);
  if (t < 2.0) return mix(b, c, t - 1.0);
  if (t < 3.0) return mix(c, d, t - 2.0);
  if (t < 4.0) return mix(d, e, t - 3.0);
  if (t < 5.0) return mix(e, f, t - 4.0);
  return mix(f, a, t - 5.0);
}

float bars(float t) {
  t = fract(t) * 12.0;
  if (t < 3.8) return mix(0.08, 0.6, t / 3.8);
  if (t < 4.5) return mix(0.6, 0.72, (t - 3.8) / 0.7);
  if (t < 5.2) return mix(0.72, 0.6, (t - 4.5) / 0.7);
  if (t < 10.0) return mix(0.6, 0.08, (t - 5.2) / 4.8);
  return 0.08;
}

void main() {
  if (uPass == 0) {
    float alpha;
    if (vFold > 0.0) {
      alpha = textureLod(uImage, vUv, log2(max(1.5 * uTexel, 1.0))).a * (1.0 - smoothstep(0.0, uRadius, vCurl));
    } else {
      alpha = textureLod(uImage, vUv, log2(max((1.2 + vHeight * 0.55) * uTexel, 1.0))).a;
    }
    outColor = vec4(0.0, 0.0, 0.0, alpha * uShadow / (1.0 + vHeight * 0.03));
    return;
  }
  if (uPass == 2) {
    if (vFold <= 0.0) discard;
    float alpha = textureLod(uImage, vUv, log2(max(uTexel, 1.0))).a * smoothstep(0.0, uRadius, vCurl);
    outColor = vec4(alpha);
    return;
  }
  if (uPass == 1 && vFold > 0.0) discard;
  if (uPass == 3 && vFold <= 0.0) discard;
  vec4 art = textureLod(uImage, vUv, uLod);
  if (art.a < 0.004) discard;
  bool front = vNormal.z >= 0.0;
  vec3 n = normalize(front ? vNormal : -vNormal);
  vec3 toLight = normalize(uLight - vPos);
  vec3 halfway = normalize(toLight + vec3(0.0, 0.0, 1.0));
  float diffuse = max(dot(n, toLight), 0.0);
  float nh = max(dot(n, halfway), 0.0);
  vec3 key = normalize(vec3(-0.45, -0.6, 0.66));
  float shade = clamp(0.5 + 0.25 * dot(n, key) / key.z + 0.25 * n.z, 0.5, front ? 1.0 : 1.08);
  if (uPass == 1) shade = 1.0;
  vec3 color;
  if (!front) {
    float grain = hash(floor(vUv * 700.0)) * 0.06 - 0.03;
    color = uBack * (0.7 + 0.3 * diffuse + grain) * art.a + vec3(pow(nh, 24.0) * 0.2 * uShine) * art.a;
  } else if (uFinish == 1) {
    color = art.rgb * (0.8 + 0.22 * diffuse) + vec3(pow(nh, 8.0) * 0.08 * uShine) * art.a;
  } else if (uFinish == 2) {
    vec3 albedo = art.rgb / art.a;
    float lum = dot(albedo, vec3(0.299, 0.587, 0.114));
    float foil = smoothstep(0.5, 0.92, lum);
    vec2 q = vUv - uGlint;
    float near = exp(-dot(q, q) * 3.0);
    float tilt = dot(n.xy, vec2(0.6, 0.8)) * 1.6;
    vec3 rainbow = spectrum((vUv.x + vUv.y) * 0.85 - (uGlint.x + uGlint.y) * 1.2 + tilt);
    float streak = bars((vUv.x - vUv.y) * 2.6 + uGlint.x * 1.8 - uGlint.y * 0.6 + tilt * 0.5);
    float band = smoothstep(0.32, 0.7, streak);
    vec3 silver = vec3(0.8, 0.82, 0.86) * (0.88 + 0.16 * diffuse);
    vec3 film = mix(silver, rainbow * 1.08, clamp(band * (0.55 + 0.45 * near) + 0.18 * near, 0.0, 1.0));
    vec3 ink = albedo * (0.86 + 0.14 * diffuse) + rainbow * band * 0.22 * (0.4 + 0.6 * near);
    vec3 base = mix(albedo * (0.86 + 0.14 * diffuse), mix(ink, film, foil), uShine * 0.6 + 0.4);
    vec2 cell = floor(vUv * 180.0);
    vec2 jitter = vec2(hash(cell), hash(cell + 7.3)) * 0.6 + 0.2;
    float dist = length(fract(vUv * 180.0) - jitter);
    vec3 facet = normalize(vec3(vec2(hash(cell + 2.1), hash(cell + 5.7)) * 2.0 - 1.0, 1.6));
    float glint = pow(max(dot(facet, halfway), 0.0), 60.0) * smoothstep(0.32, 0.05, dist) * step(0.55, hash(cell + 3.1)) * (0.15 + 0.85 * foil);
    color = (base + spectrum(hash(cell) + uGlint.x) * glint * 1.6 * uShine + vec3(pow(nh, 140.0) * 0.4 * uShine)) * art.a;
  } else {
    color = art.rgb * (0.86 + 0.16 * diffuse) + vec3(pow(nh, 220.0) * 0.4 + pow(nh, 24.0) * 0.03) * uShine * art.a;
  }
  float bend = uPass == 3 ? smoothstep(0.0, uRadius * 0.6, vCurl) : 0.0;
  float glare = pow(max(dot(n, normalize(key + vec3(0.0, 0.0, 1.0))), 0.0), 28.0) * bend * (0.18 + 0.3 * uShine);
  outColor = vec4(min(color * shade + vec3(glare) * art.a, vec3(art.a)), art.a);
}`,wt=`#version 300 es
out vec2 vUv;
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  vUv = p;
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,Mt=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform vec2 uStep;
uniform float uSigma;
uniform float uStrength;
uniform int uMode;
in vec2 vUv;
out vec4 outColor;

void main() {
  if (uMode == 1) {
    outColor = vec4(0.0, 0.0, 0.0, texture(uSource, vUv).a * uStrength);
    return;
  }
  vec4 sum = vec4(0.0);
  float total = 0.0;
  for (int i = -8; i <= 8; i++) {
    float offset = float(i);
    float weight = exp(-0.5 * offset * offset / (uSigma * uSigma));
    sum += texture(uSource, vUv + uStep * offset) * weight;
    total += weight;
  }
  outColor = sum / total;
}`,_=(c,T,U)=>Math.min(U,Math.max(T,c)),Ye=c=>Math.atan2(Math.sin(c),Math.cos(c)),$e=c=>c*Math.PI/180,Te=(c,T,U,v,w,u)=>{const R=2*Math.PI*v,C=`${T}V`;c[C]+=(R*R*(U-c[T])-2*w*R*c[C])*u,c[T]+=c[C]*u},je=(c,T,U)=>{const v=c.createShader(T);return v?(c.shaderSource(v,U),c.compileShader(v),c.getShaderParameter(v,c.COMPILE_STATUS)?v:(c.deleteShader(v),null)):null},Ke=(c,T,U)=>{const v=je(c,c.VERTEX_SHADER,T),w=je(c,c.FRAGMENT_SHADER,U),u=c.createProgram();if(!v||!w||!u)return null;if(c.attachShader(u,v),c.attachShader(u,w),c.bindAttribLocation(u,0,"aGrid"),c.linkProgram(u),c.deleteShader(v),c.deleteShader(w),!c.getProgramParameter(u,c.LINK_STATUS))return c.deleteProgram(u),null;const R={},C=c.getProgramParameter(u,c.ACTIVE_UNIFORMS);for(let $=0;$<C;$++){const j=c.getActiveUniform(u,$);j&&(R[j.name]=c.getUniformLocation(u,j.name))}return{program:u,uniforms:R}},bt=c=>{const T=[...c].sort((u,R)=>u[0]-R[0]||u[1]-R[1]);if(T.length<3)return T;const U=(u,R,C)=>(R[0]-u[0])*(C[1]-u[1])-(R[1]-u[1])*(C[0]-u[0]),v=[];T.forEach(u=>{for(;v.length>=2&&U(v[v.length-2],v[v.length-1],u)<=0;)v.pop();v.push(u)});const w=[];for(let u=T.length-1;u>=0;u--){const R=T[u];for(;w.length>=2&&U(w[w.length-2],w[w.length-1],R)<=0;)w.pop();w.push(R)}return v.slice(0,-1).concat(w.slice(0,-1))},_t=({imageSrc:c,width:T=200,rotate:U=0,peelDirection:v=0,peelBackHoverPct:w=25,peelBackActivePct:u=40,curlRadius:R=12,finish:C="gloss",backColor:$="#d4d4d8",lightingIntensity:j=.5,shadowIntensity:Ze=.6,followPointer:Je=!0,draggable:Qe=!0,swing:et=1,friction:tt=.5,bounce:ot=.35,intro:rt=!0,initialPosition:nt="center",onDragStart:it,onDragEnd:at,dpr:st,className:Re="",style:ct,...lt})=>{const we=H.useRef(null),Me=H.useRef(null),be=H.useRef(null),se=H.useRef(null),Se={imageSrc:c,width:Math.max(16,T),rotate:$e(U),peelDirection:$e(v),hoverPeel:_(w,0,100)/100,activePeel:_(u,0,100)/100,curlRadius:Math.max(2,R),finish:yt[C]??0,backColor:$,lighting:_(j,0,1),shadow:_(Ze,0,1),followPointer:Je,draggable:Qe,swing:_(et,0,3),friction:_(tt,0,1),bounce:_(ot,0,1),intro:rt,initialPosition:nt,onDragStart:it,onDragEnd:at,dpr:st},g=H.useRef(Se);return g.current=Se,H.useEffect(()=>{const k=we.current,X=Me.current,p=be.current,G=k?.parentElement,e=X?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!0,depth:!0,stencil:!1});if(!k||!X||!p||!G||!e)return;const V=Ke(e,Tt,Rt),K=Ke(e,wt,Mt);if(!V||!K)return;const d=V.uniforms,z=K.uniforms,Q=[0,1].map(()=>{const r=e.createTexture();e.bindTexture(e.TEXTURE_2D,r),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE);const o=e.createFramebuffer();return{texture:r,buffer:o,width:0,height:0}}),ut=()=>{const r=Math.max(1,Math.round(F.size/2)),o=r;Q.forEach(n=>{n.width===r&&n.height===o||(n.width=r,n.height=o,e.bindTexture(e.TEXTURE_2D,n.texture),e.texImage2D(e.TEXTURE_2D,0,e.RGBA8,r,o,0,e.RGBA,e.UNSIGNED_BYTE,null),e.bindFramebuffer(e.FRAMEBUFFER,n.buffer),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,n.texture,0))}),e.bindFramebuffer(e.FRAMEBUFFER,null)},ce=new Float32Array((A+1)*(A+1)*2);for(let r=0;r<=A;r++)for(let o=0;o<=A;o++){const n=(r*(A+1)+o)*2;ce[n]=o/A,ce[n+1]=r/A}const Ae=new Uint16Array(A*A*6);let _e=0;for(let r=0;r<A;r++)for(let o=0;o<A;o++){const n=r*(A+1)+o,i=n+1,a=n+A+1,s=a+1;Ae.set([n,i,s,n,s,a],_e),_e+=6}const le=e.createVertexArray();e.bindVertexArray(le);const Pe=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Pe),e.bufferData(e.ARRAY_BUFFER,ce,e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const Ue=e.createBuffer();e.bindBuffer(e.ELEMENT_ARRAY_BUFFER,Ue),e.bufferData(e.ELEMENT_ARRAY_BUFFER,Ae,e.STATIC_DRAW);const ue=e.createTexture(),D=document.createElement("canvas"),O=D.getContext("2d",{willReadFrequently:!0}),W=document.createElement("canvas").getContext("2d",{willReadFrequently:!0}),Fe=new Map,ft=r=>{const o=String(r),n=Fe.get(o);if(n)return n;let i=[.83,.83,.85];if(W){W.clearRect(0,0,1,1),W.fillStyle="#d4d4d8",W.fillStyle=o,W.fillRect(0,0,1,1);const[a,s,x]=W.getImageData(0,0,1,1).data;i=[a/255,s/255,x/255]}return Fe.set(o,i),i},Le=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,l={ready:!1,aspect:1,meshX:1,meshY:1,texel:1,mask:null,maskW:1,maskH:1,hull:[]},F={ratio:1,size:1,density:0},L={width:1,height:1},t={x:0,y:0,vx:0,vy:0,placed:!1,swing:0,swingV:0,peel:0,peelV:0,lift:0,liftV:0,dir:g.current.peelDirection,hover:!1,local:{x:0,y:0},press:null,pivotV:{x:0,y:0},light:{x:0,y:0,z:ae},pointer:{x:0,y:0,inside:!1},intro:g.current.intro&&!Le?0:1};t.intro<1&&(t.lift=1.5,t.peel=.3,t.swing=.1,t.dir+=.6);let Z=0,q=0,ee=!0,fe=null,Ie=!0;const Y=()=>g.current.width*l.aspect,ht=(r,o)=>{const i=g.current.width,a=Y();if(!l.hull.length){const E=(Math.abs(r)*i+Math.abs(o)*a)/2;return[-E,E]}let s=1/0,x=-1/0;return l.hull.forEach(([E,I])=>{const f=E*i*r+I*a*o;f<s&&(s=f),f>x&&(x=f)}),[s,x]},De=r=>{if(fe=r,l.ready=!1,!r)return;const o=new Image;o.crossOrigin="anonymous",o.decoding="async",o.onload=()=>{if(!Ie||fe!==r||!O)return;const n=o.naturalWidth||1,i=o.naturalHeight||1,a=Math.min(1,Et/(Math.max(n,i)*(1+2*ye))),s=Math.max(1,Math.round(n*a)),x=Math.max(1,Math.round(i*a)),E=Math.round(s*ye),I=Math.round(x*ye);D.width=s+E*2,D.height=x+I*2,O.clearRect(0,0,D.width,D.height),O.drawImage(o,E,I,s,x),e.bindTexture(e.TEXTURE_2D,ue),e.pixelStorei(e.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!0),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,D),e.pixelStorei(e.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!1),e.generateMipmap(e.TEXTURE_2D),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR_MIPMAP_LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),l.aspect=i/n,l.meshX=D.width/s,l.meshY=D.height/x,l.texel=D.width;const f=Math.max(8,Math.round(We*Math.min(1,n/i))),y=Math.max(8,Math.round(We*Math.min(1,i/n)));D.width=f,D.height=y,O.clearRect(0,0,f,y),O.drawImage(o,0,0,f,y);const J=O.getImageData(0,0,f,y).data,S=new Uint8Array(f*y).fill(255),N=[],M=(h,m)=>{const b=m*f+h;S[b]===0||J[b*4+3]>100||(S[b]=0,N.push(b))};for(let h=0;h<f;h++)M(h,0),M(h,y-1);for(let h=0;h<y;h++)M(0,h),M(f-1,h);for(;N.length;){const h=N.pop(),m=h%f,b=(h-m)/f;m>0&&M(m-1,b),m<f-1&&M(m+1,b),b>0&&M(m,b-1),b<y-1&&M(m,b+1)}const B=[];for(let h=0;h<y;h++)for(let m=0;m<f;m++)J[(h*f+m)*4+3]>127&&B.push([(m+.5)/f-.5,(h+.5)/y-.5]);l.mask=S,l.maskW=f,l.maskH=y,l.hull=bt(B),l.ready=!0,te(),P()},o.src=r};let he=!1;const dt=()=>{const r=g.current;F.ratio=Math.min(r.dpr||window.devicePixelRatio||1,2),L.width=Math.max(1,G.clientWidth),L.height=Math.max(1,G.clientHeight);const o=Y(),n=Math.ceil(Math.hypot(r.width,o)*1.16+2*(36+r.curlRadius));if((n!==F.size||F.ratio!==F.density)&&(F.size=n,F.density=F.ratio,k.style.width=`${n}px`,k.style.height=`${n}px`,X.width=Math.round(n*F.ratio),X.height=Math.round(n*F.ratio)),p.style.width=`${r.width}px`,p.style.height=`${o}px`,!t.placed){const i=r.initialPosition,a=i&&typeof i=="object"?i:{x:0,y:0};t.x=L.width/2+(a.x||0),t.y=L.height/2+(a.y||0),t.light={x:t.x-r.width*.45,y:t.y-o*.9,z:ae*1.6},t.placed=!0}de()},te=()=>{he=!0,P()},mt=()=>{const r=g.current,o=r.rotate+t.swing,n=1+.07*Math.max(0,t.lift),i=r.width/2*n,a=Y()/2*n,s=Math.abs(Math.cos(o)),x=Math.abs(Math.sin(o));return{x:i*s+a*x,y:i*x+a*s}},de=()=>{const r=g.current,o=mt(),n=Math.min(o.x,L.width/2),i=Math.max(L.width-o.x,L.width/2),a=Math.min(o.y,L.height/2),s=Math.max(L.height-o.y,L.height/2);t.x<n?(t.x=n,t.vx<0&&(t.vx=-t.vx*r.bounce)):t.x>i&&(t.x=i,t.vx>0&&(t.vx=-t.vx*r.bounce)),t.y<a?(t.y=a,t.vy<0&&(t.vy=-t.vy*r.bounce)):t.y>s&&(t.y=s,t.vy>0&&(t.vy=-t.vy*r.bounce))},oe=r=>{const o=G.getBoundingClientRect();return{x:r.clientX-o.left-G.clientLeft,y:r.clientY-o.top-G.clientTop}},me=r=>{const n=-(g.current.rotate+t.swing),i=1+.07*Math.max(0,t.lift),a=r.x-t.x,s=r.y-t.y;return{x:(Math.cos(n)*a-Math.sin(n)*s)/i,y:(Math.sin(n)*a+Math.cos(n)*s)/i}},vt=r=>{if(!l.mask)return!1;const o=g.current,n=Math.floor((r.x/o.width+.5)*l.maskW),i=Math.floor((r.y/Y()+.5)*l.maskH);return n<0||i<0||n>=l.maskW||i>=l.maskH?!1:l.mask[i*l.maskW+n]>100},xt=()=>{const r=g.current,o=F.size;k.style.transform=`translate3d(${t.x-o/2}px, ${t.y-o/2}px, 0)`;const n=r.rotate+t.swing,i=1+.07*Math.max(0,t.lift);if(p.style.transform=`translate(-50%, -50%) rotate(${n}rad) scale(${i})`,e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,X.width,X.height),e.clearColor(0,0,0,0),e.clearDepth(1),e.clear(e.COLOR_BUFFER_BIT|e.DEPTH_BUFFER_BIT),!l.ready)return;const a=r.width,s=Y(),x=-Math.sin(t.dir),E=Math.cos(t.dir),[I,f]=ht(x,E),y=_(t.peel,0,1),J=I+y*(f-I),S=Math.max(0,t.lift),N=o/2,M=A*A*6,B=y>.001;e.useProgram(V.program),e.bindVertexArray(le),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,ue),e.uniform1i(d.uImage,0),e.uniform2f(d.uCanvas,o,o),e.uniform2f(d.uMesh,a*l.meshX,s*l.meshY),e.uniform2f(d.uCenter,N,N),e.uniform2f(d.uDir,x,E),e.uniform1f(d.uFold,J),e.uniform1f(d.uRadius,r.curlRadius),e.uniform1f(d.uAngle,n),e.uniform1f(d.uScale,i),e.uniform1f(d.uLift,S*26),e.uniform2f(d.uShadowOffset,1.2,2.4),e.uniform2f(d.uShadowSlope,.28,.55),e.uniform1i(d.uFinish,r.finish),e.uniform3fv(d.uBack,ft(r.backColor)),e.uniform3f(d.uLight,t.light.x-(t.x-N),t.light.y-(t.y-N),t.light.z),e.uniform1f(d.uShine,r.lighting),e.uniform1f(d.uShadow,r.shadow*.55),e.uniform1f(d.uTexel,l.texel/(a*l.meshX)),e.uniform1f(d.uLod,Math.max(0,Math.log2(l.texel/(a*l.meshX*i*F.ratio))));const h=me(t.light);if(e.uniform2f(d.uGlint,h.x/(a*l.meshX)+.5,h.y/(s*l.meshY)+.5),e.disable(e.DEPTH_TEST),B){ut();const[m,b]=Q;e.bindFramebuffer(e.FRAMEBUFFER,m.buffer),e.viewport(0,0,m.width,m.height),e.clear(e.COLOR_BUFFER_BIT),e.disable(e.BLEND),e.uniform1i(d.uPass,2),e.drawElements(e.TRIANGLES,M,e.UNSIGNED_SHORT,0),e.useProgram(K.program),e.uniform1i(z.uSource,1),e.uniform1i(z.uMode,0),e.uniform1f(z.uSigma,Math.min(4,(2.5+r.curlRadius*.15)/2)),e.activeTexture(e.TEXTURE1),e.bindFramebuffer(e.FRAMEBUFFER,b.buffer),e.bindTexture(e.TEXTURE_2D,m.texture),e.uniform2f(z.uStep,1/m.width,0),e.drawArrays(e.TRIANGLES,0,3),e.bindFramebuffer(e.FRAMEBUFFER,m.buffer),e.bindTexture(e.TEXTURE_2D,b.texture),e.uniform2f(z.uStep,0,1/m.height),e.drawArrays(e.TRIANGLES,0,3),e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,X.width,X.height),e.useProgram(V.program),e.activeTexture(e.TEXTURE0)}e.enable(e.BLEND),e.blendFunc(e.ONE,e.ONE_MINUS_SRC_ALPHA),e.uniform1i(d.uPass,0),e.drawElements(e.TRIANGLES,M,e.UNSIGNED_SHORT,0),e.uniform1i(d.uPass,1),e.drawElements(e.TRIANGLES,M,e.UNSIGNED_SHORT,0),B&&(e.useProgram(K.program),e.activeTexture(e.TEXTURE1),e.bindTexture(e.TEXTURE_2D,Q[0].texture),e.uniform1i(z.uMode,1),e.uniform1f(z.uStrength,r.shadow*.6),e.drawArrays(e.TRIANGLES,0,3),e.useProgram(V.program),e.activeTexture(e.TEXTURE0),e.enable(e.DEPTH_TEST),e.depthFunc(e.LESS),e.uniform1i(d.uPass,3),e.drawElements(e.TRIANGLES,M,e.UNSIGNED_SHORT,0),e.disable(e.DEPTH_TEST))},Ne=r=>{if(Z=0,he&&(he=!1,dt()),!ee||document.hidden)return;const o=g.current,n=q?_((r-q)/1e3,.001,1/30):1/60;q=r,o.imageSrc!==fe&&De(o.imageSrc);const i=Y();t.intro<1&&l.ready&&(t.intro=Math.min(1,t.intro+n/1.1));const a=t.press,s=a&&a.moving?a:null;if(s){const S=s.pointer,N=s.pivot,M=1-Math.exp(-n/.045),B=t.pivotV.x+((S.x-N.x)/n-t.pivotV.x)*M,h=t.pivotV.y+((S.y-N.y)/n-t.pivotV.y)*M,m=(B-t.pivotV.x)/n,b=(h-t.pivotV.y)/n;t.pivotV.x=B,t.pivotV.y=h,s.pivot={x:S.x,y:S.y};const ne=o.rotate+t.swing,xe=-(Math.cos(ne)*s.grab.x-Math.sin(ne)*s.grab.y),pe=-(Math.sin(ne)*s.grab.x+Math.cos(ne)*s.grab.y),pt=(o.width*o.width+i*i)/12+xe*xe+pe*pe,gt=(xe*-_(b,-24e3,24e3)-pe*-_(m,-24e3,24e3))/pt,ge=2*Math.PI*1.5;t.swingV+=(gt*1.1*o.swing-ge*ge*t.swing-2*.45*ge*t.swingV)*n,t.swing=_(t.swing+t.swingV*n,-1.2,1.2);const ie=o.rotate+t.swing,Oe=1+.07*Math.max(0,t.lift);t.x=S.x-(Math.cos(ie)*s.grab.x-Math.sin(ie)*s.grab.y)*Oe,t.y=S.y-(Math.sin(ie)*s.grab.x+Math.cos(ie)*s.grab.y)*Oe,de()}else{Te(t,"swing",0,1.4,.32,n);const S=Math.exp(-n*(1.5+9*o.friction));t.vx*=S,t.vy*=S,Math.hypot(t.vx,t.vy)<4&&(t.vx=0,t.vy=0),t.x+=t.vx*n,t.y+=t.vy*n,de()}const x=t.intro<.2,E=x?.3:a?o.activePeel:t.hover?o.hoverPeel:0;Te(t,"peel",E,a||t.hover?3:3.6,a||t.hover?.7:.62,n),Te(t,"lift",s?1:0,3.2,.55,n);let I=o.peelDirection;a&&Math.hypot(a.grab.x,a.grab.y)>Math.min(o.width,i)*.12?I=Math.atan2(a.grab.x,-a.grab.y):o.followPointer&&t.hover&&Math.hypot(t.local.x,t.local.y)>Math.min(o.width,i)*.12&&(I=Math.atan2(t.local.x,-t.local.y)),x||(t.dir+=Ye(I-t.dir)*(1-Math.exp(-n/.12)));const f=t.pointer.inside?{x:t.pointer.x,y:t.pointer.y,z:ae}:{x:t.x-o.width*.45,y:t.y-i*.9,z:ae*1.6},y=1-Math.exp(-n/.08);t.light.x+=(f.x-t.light.x)*y,t.light.y+=(f.y-t.light.y)*y,t.light.z+=(f.z-t.light.z)*y,X.style.opacity=String(_(t.intro/.12,0,1)),xt(),t.intro<1&&l.ready||a||Math.abs(t.peel-E)>5e-4||Math.abs(t.peelV)>5e-4||Math.abs(t.lift-(s?1:0))>5e-4||Math.abs(t.liftV)>5e-4||Math.abs(t.swing)>5e-4||Math.abs(t.swingV)>5e-4||t.vx!==0||t.vy!==0||Math.abs(Ye(I-t.dir))>.002||Math.hypot(f.x-t.light.x,f.y-t.light.y,f.z-t.light.z)>.5?Z=requestAnimationFrame(Ne):q=0};function P(){!Z&&ee&&!document.hidden&&(Z=requestAnimationFrame(Ne))}const ve=r=>{const o=oe(r);t.local=me(o);const n=vt(t.local);n!==t.hover&&(t.hover=n),p.style.cursor=n&&g.current.draggable?t.press?"grabbing":"grab":""},Ce=r=>{const o=oe(r);t.pointer.x=o.x,t.pointer.y=o.y,t.pointer.inside=o.x>=0&&o.y>=0&&o.x<=L.width&&o.y<=L.height,P()},Xe=r=>{const o=t.press;if(!o)ve(r);else if(o.id===r.pointerId){const n=oe(r);o.pointer=n,!o.moving&&Math.hypot(n.x-o.origin.x,n.y-o.origin.y)>3&&(o.moving=g.current.draggable,o.moving&&g.current.onDragStart?.()),o.samples.push({x:n.x,y:n.y,t:performance.now()}),o.samples.length>8&&o.samples.shift()}P()},Ge=()=>{t.press||(t.hover=!1,p.style.cursor="",P())},Be=r=>{const o=g.current;if(r.button!==0||!l.ready||(ve(r),!t.hover))return;const n=oe(r);t.press={id:r.pointerId,grab:me(n),origin:n,pointer:n,pivot:n,moving:!1,samples:[]},t.pivotV={x:0,y:0},t.vx=0,t.vy=0,p.setPointerCapture?.(r.pointerId),o.draggable&&(p.style.cursor="grabbing",qe+=1,k.style.zIndex=String(qe)),r.preventDefault(),P()},re=r=>{const o=t.press;if(!o||o.id!==r.pointerId)return;t.press=null,p.hasPointerCapture?.(r.pointerId)&&p.releasePointerCapture(r.pointerId);const n=performance.now(),i=o.samples.filter(a=>n-a.t<90);if(o.moving&&i.length>1&&!Le){const a=i[0],s=i[i.length-1],x=Math.max(s.t-a.t,16)/1e3,E=2600;t.vx=_((s.x-a.x)/x,-E,E),t.vy=_((s.y-a.y)/x,-E,E)}ve(r),r.pointerType!=="mouse"&&(t.hover=!1),o.moving&&g.current.onDragEnd?.(),P()},ze=()=>{t.pointer.inside=!1,P()},He=()=>{q=0,P()},ke=new ResizeObserver(()=>{te(),P()});ke.observe(G);const Ve=new IntersectionObserver(r=>{ee=r.some(o=>o.isIntersecting),ee&&(q=0,P())});return Ve.observe(G),window.addEventListener("pointermove",Ce,{passive:!0}),document.documentElement.addEventListener("pointerleave",ze),document.addEventListener("visibilitychange",He),p.addEventListener("pointermove",Xe),p.addEventListener("pointerleave",Ge),p.addEventListener("pointerdown",Be),p.addEventListener("pointerup",re),p.addEventListener("pointercancel",re),De(g.current.imageSrc),te(),se.current=()=>{te(),P()},P(),()=>{Ie=!1,cancelAnimationFrame(Z),se.current=null,ke.disconnect(),Ve.disconnect(),window.removeEventListener("pointermove",Ce),document.documentElement.removeEventListener("pointerleave",ze),document.removeEventListener("visibilitychange",He),p.removeEventListener("pointermove",Xe),p.removeEventListener("pointerleave",Ge),p.removeEventListener("pointerdown",Be),p.removeEventListener("pointerup",re),p.removeEventListener("pointercancel",re),e.deleteTexture(ue),Q.forEach(r=>{e.deleteTexture(r.texture),e.deleteFramebuffer(r.buffer)}),e.deleteProgram(K.program),e.deleteBuffer(Pe),e.deleteBuffer(Ue),e.deleteVertexArray(le),e.deleteProgram(V.program),X.isConnected||e.getExtension("WEBGL_lose_context")?.loseContext()}},[]),H.useEffect(()=>{se.current?.()}),Ee.jsxs("div",{ref:we,className:`sticker-peel${Re?` ${Re}`:""}`,style:ct,...lt,children:[Ee.jsx("canvas",{ref:Me,className:"sticker-peel-canvas","aria-hidden":"true"}),Ee.jsx("div",{ref:be,className:"sticker-peel-hit"})]})};export{_t as default};
