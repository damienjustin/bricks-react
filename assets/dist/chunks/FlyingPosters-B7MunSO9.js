import{r as R,j as vt}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Ht=`#version 300 es
in vec2 aPosition;
in vec4 aPoster;
uniform mat4 uProjection;
uniform float uCamera;
uniform vec2 uPoster;
uniform float uDepth;
uniform float uSpacing;
uniform float uLoop;
uniform float uColumnGap;
uniform float uColumns;
uniform float uScroll;
uniform float uAlternate;
uniform float uViewHeight;
uniform float uRotation;
uniform float uDistortion;
uniform vec3 uAxis;
uniform float uLean;
out vec2 vUv;
out float vItem;
out float vFacing;
out float vScreenY;

mat4 rotationMatrix(vec3 axis, float angle) {
  axis = normalize(axis);
  float s = sin(angle);
  float c = cos(angle);
  float oc = 1.0 - c;
  return mat4(
    oc * axis.x * axis.x + c, oc * axis.x * axis.y - axis.z * s, oc * axis.z * axis.x + axis.y * s, 0.0,
    oc * axis.x * axis.y + axis.z * s, oc * axis.y * axis.y + c, oc * axis.y * axis.z - axis.x * s, 0.0,
    oc * axis.z * axis.x - axis.y * s, oc * axis.y * axis.z + axis.x * s, oc * axis.z * axis.z + c, 0.0,
    0.0, 0.0, 0.0, 1.0
  );
}

vec3 rotate(vec3 v, vec3 axis, float angle) {
  return (rotationMatrix(axis, angle) * vec4(v, 1.0)).xyz;
}

float qinticInOut(float t) {
  return t < 0.5 ? 16.0 * pow(t, 5.0) : -0.5 * abs(pow(2.0 * t - 2.0, 5.0)) + 1.0;
}

void main() {
  float column = aPoster.x;
  float direction = uAlternate > 0.5 && mod(column, 2.0) > 0.5 ? -1.0 : 1.0;
  float base = -uLoop * 0.5 + (aPoster.y + 0.5) * uSpacing + column * 0.41 * uSpacing;
  float y = mod(base - uScroll * direction + uLoop * 0.5, uLoop) - uLoop * 0.5;
  float x = (column - (uColumns - 1.0) * 0.5) * uColumnGap;
  float position = 5.0 + (y + uViewHeight) / (2.0 * uViewHeight) * 10.0;
  float offset = (dot(vec2(1.0, 1.0), aPosition) + 0.25) / 0.5;
  float progress = clamp(
    (clamp(position * 0.05, 0.0, 1.0) - 0.01 * uDistortion * offset) / (1.0 - 0.01 * uDistortion),
    0.0,
    2.0
  );
  float angle = qinticInOut(progress) * uRotation;
  vec3 local = rotate(vec3(aPosition, 0.0), uAxis, angle);
  vec3 normal = rotate(vec3(0.0, 0.0, 1.0), uAxis, angle);
  local = rotate(local * vec3(uPoster, uDepth), vec3(1.0, 0.0, 0.0), uLean * direction);
  normal = rotate(normal, vec3(1.0, 0.0, 0.0), uLean * direction);
  vec3 world = local + vec3(x, y, 0.0);
  gl_Position = uProjection * vec4(world.xy, world.z - uCamera, 1.0);
  vUv = aPosition + 0.5;
  vItem = aPoster.z;
  vFacing = normal.z;
  vScreenY = gl_Position.y / gl_Position.w;
}`,zt=`#version 300 es
precision highp float;
uniform sampler2D uAtlas;
uniform float uCells;
uniform float uInset;
uniform vec2 uPoster;
uniform float uRadius;
uniform float uFade;
uniform float uShading;
uniform float uReveal;
in vec2 vUv;
in float vItem;
in float vFacing;
in float vScreenY;
out vec4 outColor;

void main() {
  vec2 p = (vUv - 0.5) * uPoster;
  float r = min(uRadius, 0.5 * min(uPoster.x, uPoster.y));
  vec2 q = abs(p) - (0.5 * uPoster - r);
  float d = length(max(q, 0.0)) + min(max(q.x, q.y), 0.0) - r;
  float aa = max(fwidth(d), 0.0001);
  float mask = r > 0.0 ? 1.0 - smoothstep(-aa, aa, d) : 1.0;
  vec2 cell = vec2(mod(vItem, uCells), floor(vItem / uCells));
  vec2 local = vec2(vUv.x, 1.0 - vUv.y);
  vec4 sampled = texture(uAtlas, (cell + uInset + local * (1.0 - 2.0 * uInset)) / uCells);
  vec3 color = sampled.rgb;
  color *= mix(1.0, 0.4 + 0.6 * abs(vFacing), uShading);
  float t = clamp((1.0 - abs(vScreenY)) / max(uFade, 0.0001), 0.0, 1.0);
  float fade = uFade > 0.0 ? t * t * t * (t * (t * 6.0 - 15.0) + 10.0) : 1.0;
  float alpha = sampled.a * mask * fade * uReveal;
  if (alpha < 0.002) discard;
  outColor = vec4(color * alpha, alpha);
}`,xt={vertical:[0,1,0],horizontal:[1,0,0],diagonal:[1,1,0]},Ot=45*Math.PI/180,Vt=20,y=100,k=1,A=(d,M,P)=>Math.min(P,Math.max(M,d)),gt=(d,M,P)=>{const T=d.createShader(M);return T?(d.shaderSource(T,P),d.compileShader(T),d.getShaderParameter(T,d.COMPILE_STATUS)?T:(d.deleteShader(T),null)):null},Et=d=>typeof d=="string"?{image:d}:d||{image:""},Kt=({items:d=[],planeWidth:M=320,planeHeight:P=320,distortion:T=3,scrollEase:Rt=.01,cameraFov:At=45,cameraZ:Tt=20,gap:yt,columns:Mt=1,columnGap:Pt=40,alternate:wt=!0,radius:_t=0,rotation:bt=180,axis:K="vertical",speed:It=0,lean:St=0,fade:Lt=0,shading:Ft=0,wheel:Dt=!0,drag:X=!0,pageScroll:Ut=0,onItemClick:Z,className:$="",style:Ct})=>{const J=R.useRef(null),Q=R.useRef(null),L=R.useRef(null),tt={planeWidth:Math.max(10,M),planeHeight:Math.max(10,P),distortion:A(T,0,50),scrollEase:A(Rt,.001,1),cameraFov:A(At,10,120),cameraZ:Math.max(1,Tt),gap:yt,columns:A(Math.round(Mt),1,8),columnGap:Math.max(0,Pt),alternate:wt,radius:Math.max(0,_t),rotation:bt,axis:xt[K]?K:"vertical",speed:It,lean:A(St,0,2),fade:A(Lt,0,1),shading:A(Ft,0,1),wheel:Dt,drag:X,pageScroll:Ut},g=R.useRef(tt);g.current=tt;const F=R.useRef(d);F.current=d;const N=R.useRef(Z);return N.current=Z,R.useEffect(()=>{const w=J.current,u=Q.current,t=u?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!0});if(!w||!u||!t)return;const G=gt(t,t.VERTEX_SHADER,Ht),H=gt(t,t.FRAGMENT_SHADER,zt),x=t.createProgram();if(!G||!H||!x||(t.attachShader(x,G),t.attachShader(x,H),t.linkProgram(x),!t.getProgramParameter(x,t.LINK_STATUS)))return;t.useProgram(x);const i={};for(const e of["uProjection","uCamera","uPoster","uDepth","uSpacing","uLoop","uColumnGap","uColumns","uScroll","uAlternate","uViewHeight","uRotation","uDistortion","uAxis","uLean","uAtlas","uCells","uInset","uRadius","uFade","uShading","uReveal"])i[e]=t.getUniformLocation(x,e);const et=[],z=[];for(let e=0;e<=k;e++)for(let a=0;a<=y;a++)et.push(a/y-.5,e/k-.5);for(let e=0;e<k;e++)for(let a=0;a<y;a++){const n=e*(y+1)+a;z.push(n+y+1,n,n+y+2,n,n+1,n+y+2)}const O=t.createVertexArray();t.bindVertexArray(O);const ot=t.createBuffer();t.bindBuffer(t.ARRAY_BUFFER,ot),t.bufferData(t.ARRAY_BUFFER,new Float32Array(et),t.STATIC_DRAW);const at=t.getAttribLocation(x,"aPosition");t.enableVertexAttribArray(at),t.vertexAttribPointer(at,2,t.FLOAT,!1,0,0);const nt=t.createBuffer();t.bindBuffer(t.ELEMENT_ARRAY_BUFFER,nt),t.bufferData(t.ELEMENT_ARRAY_BUFFER,new Uint16Array(z),t.STATIC_DRAW);const V=t.createBuffer();t.bindBuffer(t.ARRAY_BUFFER,V);const W=t.getAttribLocation(x,"aPoster");t.enableVertexAttribArray(W),t.vertexAttribPointer(W,4,t.FLOAT,!1,0,0),t.vertexAttribDivisor(W,1),t.bindVertexArray(null);const D=t.createTexture();t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,D),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_S,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_T,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR_MIPMAP_LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MAG_FILTER,t.LINEAR),t.texImage2D(t.TEXTURE_2D,0,t.RGBA,1,1,0,t.RGBA,t.UNSIGNED_BYTE,new Uint8Array([0,0,0,0])),t.uniform1i(i.uAtlas,0);const j=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,r={canvas:document.createElement("canvas"),cells:1,cell:512,images:[],aspect:0,dirty:!1},h={active:!1,id:-1,origin:0,startY:0,startX:0,start:0},o={width:1,height:1,dpr:1,scroll:0,target:0,velocity:0,lean:0,reveal:0,slots:0,count:0,layoutKey:"",pageY:window.scrollY};let _=0,b=0,U=!0,C=!0,rt=0;const I=()=>{const e=g.current,a=e.cameraFov*Math.PI/180,n=o.height/(2*Math.tan(Ot/2)*Vt),s=e.cameraZ*n,l=e.planeHeight+(e.gap??5*n),p=2*s*Math.tan(a/2)/o.height;return{fov:a,unit:n,spacing:l,distance:s,scale:p}},it=()=>{const e=g.current,a=F.current,{spacing:n,scale:s}=I(),l=Math.max(a.length,Math.ceil((o.height*s+e.planeHeight)/n)+1),p=[l,e.columns,a.length].join("|");if(p===o.layoutKey)return;o.layoutKey=p,o.slots=l,o.count=l*e.columns;const m=Math.max(1,a.length),v=new Float32Array(o.count*4);for(let f=0;f<e.columns;f++)for(let c=0;c<l;c++)v.set([f,c,(c+f*2)%m,0],(f*l+c)*4);t.bindBuffer(t.ARRAY_BUFFER,V),t.bufferData(t.ARRAY_BUFFER,v,t.STATIC_DRAW)},q=()=>{const e=g.current,a=e.planeWidth/e.planeHeight,n=r.canvas.getContext("2d");n&&(r.aspect=a,n.clearRect(0,0,r.canvas.width,r.canvas.height),r.images.forEach((s,l)=>{if(!s)return;const p=r.cell;let m=s.naturalWidth,v=s.naturalHeight;m/v>a?m=v*a:v=m/a;const f=l%r.cells*p,c=Math.floor(l/r.cells)*p;n.drawImage(s,(s.naturalWidth-m)/2,(s.naturalHeight-v)/2,m,v,f,c,p,p)}),r.dirty=!0)},Bt=()=>{r.dirty=!1,t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,D),t.texImage2D(t.TEXTURE_2D,0,t.RGBA,t.RGBA,t.UNSIGNED_BYTE,r.canvas),t.generateMipmap(t.TEXTURE_2D)},Yt=e=>{const a=++rt,n=e.map(Et),s=Math.max(1,n.length);r.cells=Math.ceil(Math.sqrt(s)),r.cell=A(Math.floor(4096/r.cells),128,1024),r.canvas.width=r.cells*r.cell,r.canvas.height=r.cells*r.cell,r.images=n.map(()=>null),q(),o.layoutKey="",n.forEach((l,p)=>{const m=new Image;m.crossOrigin="anonymous",m.decoding="async",m.onload=()=>{!C||a!==rt||(r.images[p]=m,q(),E())},m.src=l.image||""}),E()},Xt=(e,a)=>{const n=g.current,s=u.getBoundingClientRect(),{spacing:l,scale:p}=I(),m=(e-s.left-s.width/2)*p,v=(s.height/2-(a-s.top))*p,f=o.slots*l;for(let c=0;c<n.columns;c++){const S=n.alternate&&c%2===1?-1:1,Nt=(c-(n.columns-1)/2)*(n.planeWidth+n.columnGap);if(!(Math.abs(m-Nt)>n.planeWidth/2))for(let Y=0;Y<o.slots;Y++){const Gt=((-f/2+(Y+.5)*l+c*.41*l-o.scroll*S+f/2)%f+f)%f-f/2;if(Math.abs(v-Gt)<=n.planeHeight/2)return(Y+c*2)%Math.max(1,F.current.length)}}return-1},st=()=>{const e=g.current,{fov:a,unit:n,spacing:s,distance:l}=I(),p=o.width/o.height,m=1/Math.tan(a/2),v=Math.max(.5,l*.02),f=l*4,c=new Float32Array(16);c[0]=m/p,c[5]=m,c[10]=(f+v)/(v-f),c[11]=-1,c[14]=2*f*v/(v-f);const S=xt[e.axis];t.viewport(0,0,u.width,u.height),t.clearColor(0,0,0,0),t.clear(t.COLOR_BUFFER_BIT),t.disable(t.DEPTH_TEST),t.enable(t.BLEND),t.blendFunc(t.ONE,t.ONE_MINUS_SRC_ALPHA),t.useProgram(x),t.uniformMatrix4fv(i.uProjection,!1,c),t.uniform1f(i.uCamera,l),t.uniform2f(i.uPoster,e.planeWidth,e.planeHeight),t.uniform1f(i.uDepth,n),t.uniform1f(i.uSpacing,s),t.uniform1f(i.uLoop,o.slots*s),t.uniform1f(i.uColumnGap,e.planeWidth+e.columnGap),t.uniform1f(i.uColumns,e.columns),t.uniform1f(i.uScroll,o.scroll),t.uniform1f(i.uAlternate,e.alternate?1:0),t.uniform1f(i.uViewHeight,o.height),t.uniform1f(i.uRotation,e.rotation*Math.PI/180),t.uniform1f(i.uDistortion,e.distortion),t.uniform3f(i.uAxis,S[0],S[1],S[2]),t.uniform1f(i.uLean,o.lean),t.uniform1f(i.uCells,r.cells),t.uniform1f(i.uInset,1.5/r.cell),t.uniform1f(i.uRadius,e.radius),t.uniform1f(i.uFade,e.fade),t.uniform1f(i.uShading,e.shading),t.uniform1f(i.uReveal,o.reveal),t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,D),t.bindVertexArray(O),t.drawElementsInstanced(t.TRIANGLES,z.length,t.UNSIGNED_SHORT,0,o.count),t.bindVertexArray(null)},lt=e=>{if(_=0,!C||!U)return;const a=g.current,n=b?Math.min(.05,(e-b)/1e3):1/60;b=e,it(),r.aspect!==a.planeWidth/a.planeHeight&&q(),r.dirty&&Bt(),o.reveal=Math.min(1,o.reveal+n/(j?.01:.6)),!h.active&&!j&&(o.target-=a.speed*n);const s=o.scroll;o.scroll+=(o.target-o.scroll)*(1-Math.pow(1-a.scrollEase,n*60)),o.velocity+=((o.scroll-s)/n-o.velocity)*(1-Math.exp(-n*8));const l=j?0:A(-o.velocity*a.lean*6e-4,-.5,.5);o.lean+=(l-o.lean)*(1-Math.exp(-n*6)),st(),a.speed!==0||Math.abs(o.target-o.scroll)>.05||Math.abs(o.lean)>5e-4||o.reveal<1||r.dirty?_=requestAnimationFrame(lt):b=0},E=()=>{_||!C||!U||(_=requestAnimationFrame(lt))},ct=e=>{if(!g.current.wheel)return;e.preventDefault();const a=e.deltaMode===1?16:e.deltaMode===2?o.height:1;o.target+=e.deltaY*a*.01*I().unit,E()},ut=e=>{e.pointerType==="mouse"&&e.button!==0||(h.startX=e.clientX,h.startY=e.clientY,h.start=performance.now(),g.current.drag&&(u.setPointerCapture?.(e.pointerId),h.active=!0,h.id=e.pointerId,h.origin=o.scroll,E()))},ft=e=>{!h.active||e.pointerId!==h.id||(o.target=h.origin+(h.startY-e.clientY)*.1*I().unit,E())},B=e=>{const a=Math.hypot(e.clientX-h.startX,e.clientY-h.startY)<6&&performance.now()-h.start<450;if(h.active&&e.pointerId===h.id&&(h.active=!1,u.releasePointerCapture?.(e.pointerId)),a&&N.current){const n=Xt(e.clientX,e.clientY);n>=0&&N.current(Et(F.current[n]),n)}E()},mt=()=>{const e=g.current.pageScroll,a=window.scrollY;e&&(o.target+=(a-o.pageY)*e,E()),o.pageY=a},dt=()=>{o.dpr=Math.min(window.devicePixelRatio||1,2),o.width=Math.max(1,w.clientWidth),o.height=Math.max(1,w.clientHeight),u.width=Math.round(o.width*o.dpr),u.height=Math.round(o.height*o.dpr),o.layoutKey="",it(),st(),E()};L.current={loadItems:Yt,wake:E},u.addEventListener("wheel",ct,{passive:!1}),u.addEventListener("pointerdown",ut),u.addEventListener("pointermove",ft),u.addEventListener("pointerup",B),u.addEventListener("pointercancel",B),window.addEventListener("scroll",mt,{passive:!0});const ht=new ResizeObserver(dt);ht.observe(w);const pt=new IntersectionObserver(e=>{U=e.some(a=>a.isIntersecting),U&&(b=0,E())});return pt.observe(w),dt(),()=>{C=!1,cancelAnimationFrame(_),L.current=null,u.removeEventListener("wheel",ct),u.removeEventListener("pointerdown",ut),u.removeEventListener("pointermove",ft),u.removeEventListener("pointerup",B),u.removeEventListener("pointercancel",B),window.removeEventListener("scroll",mt),ht.disconnect(),pt.disconnect(),t.deleteTexture(D),t.deleteBuffer(ot),t.deleteBuffer(nt),t.deleteBuffer(V),t.deleteVertexArray(O),t.deleteProgram(x),t.deleteShader(G),t.deleteShader(H)}},[]),R.useEffect(()=>{L.current?.loadItems(d)},[d]),R.useEffect(()=>{L.current?.wake()}),vt.jsx("div",{ref:J,className:`flying-posters${$?` ${$}`:""}`,style:Ct,children:vt.jsx("canvas",{ref:Q,className:"flying-posters__canvas",style:{touchAction:X?"none":"auto",cursor:X?void 0:"default"}})})};export{Kt as default};
