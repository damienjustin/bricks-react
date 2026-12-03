import{r as X,j as $e}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const pt=`#version 300 es
in vec3 aPosition;
in vec3 aNormal;
in vec2 aUv;
in vec2 aCenter;
in vec4 aRotation;
in vec2 aState;
uniform mat4 uProjection;
uniform float uSize;
out vec3 vNormal;
out vec2 vUv;
out float vFlash;

vec3 turn(vec4 q, vec3 v) {
  return v + 2.0 * cross(q.xyz, cross(q.xyz, v) + q.w * v);
}

void main() {
  vec3 local = turn(aRotation, aPosition * uSize * aState.y);
  vNormal = turn(aRotation, aNormal);
  vUv = aUv;
  vFlash = aState.x;
  gl_Position = uProjection * vec4(vec3(aCenter, 0.0) + local, 1.0);
}`,xt=`#version 300 es
precision highp float;
in vec3 vNormal;
in vec2 vUv;
in float vFlash;
uniform vec3 uFace;
uniform vec3 uEdge;
uniform vec3 uRipple;
uniform vec3 uLight;
uniform float uShading;
uniform float uEdgeWidth;
uniform float uStyle;
uniform float uMarks;
uniform float uOpacity;
out vec4 outColor;

void main() {
  vec2 span = max(fwidth(vUv), vec2(0.00001));
  vec2 border = min(vUv, 1.0 - vUv) / span;
  bool vertical = border.x < border.y;
  float distance = min(border.x, border.y);
  float halfWidth = uEdgeWidth * 0.5;
  float cover = 1.0 - smoothstep(halfWidth - 0.5, halfWidth + 0.5, distance);
  float along = vertical ? vUv.y : vUv.x;
  float phase = along * uMarks;
  float step = max(vertical ? span.y : span.x, 0.00001) * uMarks;
  float offset = abs(fract(phase + 0.5) - 0.5);
  if (uStyle > 0.5 && uStyle < 1.5) {
    cover *= 1.0 - smoothstep(0.25 - step, 0.25 + step, offset);
  } else if (uStyle > 1.5 && uStyle < 2.5) {
    float radius = max(uEdgeWidth * 0.9, 1.0);
    float dot = length(vec2(offset / step, distance));
    cover = 1.0 - smoothstep(radius - 0.75, radius + 0.75, dot);
  } else if (uStyle > 2.5) {
    cover = 0.0;
  }
  vec3 normal = normalize(vNormal);
  cover *= smoothstep(0.06, 0.28, abs(normal.z));
  float side = clamp(1.0 - normal.z, 0.0, 1.0);
  float toward = clamp(0.6 + 0.6 * dot(normalize(normal.xy + vec2(0.00001)), normalize(uLight.xy)), 0.0, 1.0);
  vec3 face = mix(uFace, uEdge, side * mix(0.12, 0.42, toward) * uShading);
  face = mix(face, uRipple, vFlash * 0.22);
  vec3 edge = mix(uEdge, uRipple, vFlash);
  vec3 color = mix(face, edge, cover);
  float alpha = mix(uOpacity, 1.0, cover);
  outColor = vec4(color * alpha, alpha);
}`,gt=[[0,0,1,1,0,0,0,1,0],[0,0,-1,-1,0,0,0,1,0],[1,0,0,0,0,-1,0,1,0],[-1,0,0,0,0,1,0,1,0],[0,1,0,1,0,0,0,0,-1],[0,-1,0,1,0,0,0,0,1]],yt=()=>{const o=[],d=[];return gt.forEach(([i,a,u,h,m,v,M,x,g],w)=>{[[0,0],[1,0],[1,1],[0,1]].forEach(([B,O])=>{o.push(i*.5+(B-.5)*h+(O-.5)*M,a*.5+(B-.5)*m+(O-.5)*x,u*.5+(B-.5)*v+(O-.5)*g,i,a,u,B,O)});const E=w*4;d.push(E,E+1,E+2,E,E+2,E+3)}),{vertices:new Float32Array(o),indices:new Uint16Array(d)}},At={solid:0,dashed:1,dotted:2,none:3},Je=1.1,K=(o,d,i)=>Math.min(i,Math.max(d,o)),Qe=(o,d,i)=>{const a=o.createShader(d);return a?(o.shaderSource(a,i),o.compileShader(a),o.getShaderParameter(a,o.COMPILE_STATUS)?a:(o.deleteShader(a),null)):null},Mt=o=>{const d=Qe(o,o.VERTEX_SHADER,pt),i=Qe(o,o.FRAGMENT_SHADER,xt),a=o.createProgram();if(!d||!i||!a)return null;if(o.attachShader(a,d),o.attachShader(a,i),["aPosition","aNormal","aUv","aCenter","aRotation","aState"].forEach((m,v)=>o.bindAttribLocation(a,v,m)),o.linkProgram(a),o.deleteShader(d),o.deleteShader(i),!o.getProgramParameter(a,o.LINK_STATUS))return o.deleteProgram(a),null;const u={},h=o.getProgramParameter(a,o.ACTIVE_UNIFORMS);for(let m=0;m<h;m++){const v=o.getActiveUniform(a,m);v&&(u[v.name]=o.getUniformLocation(a,v.name))}return{program:a,uniforms:u}},bt=(o,d,i,a)=>{const u=Math.hypot(o,d);if(u<1e-6){i[a]=0,i[a+1]=0,i[a+2]=0,i[a+3]=1;return}const h=Math.sin(u/2)/u;i[a]=o*h,i[a+1]=d*h,i[a+2]=0,i[a+3]=Math.cos(u/2)},wt=(o,d,i,a)=>{const[u,h,m,v]=o,[M,x,g,w]=d;i[a]=v*M+u*w+h*g-m*x,i[a+1]=v*x-u*g+h*w+m*M,i[a+2]=v*g+u*x-h*M+m*w,i[a+3]=v*w-u*M-h*x-m*g},Et=(o,d,i,a)=>{const u=o/2/i,h=d/2/i,m=Math.max(u,h)*4+4;if(a<=.001)return new Float32Array([1/u,0,0,0,0,1/h,0,0,0,0,-1/m,0,0,0,0,1]);const v=(8+a*52)*Math.PI/180,M=h/Math.tan(v/2),x=Math.max(.1,M-m),g=M+m,w=1/Math.tan(v/2),E=u/h;return new Float32Array([w/E,0,0,0,0,w,0,0,0,0,(g+x)/(x-g),-1,0,0,2*g*x/(x-g)-(g+x)/(x-g)*M,M])},Ft=({gridSize:o=10,gap:d=.18,faceColor:i="#120F17",edgeColor:a="#ffffff",edgeWidth:u=1,edgeStyle:h="solid",faceOpacity:m=1,shading:v=.6,maxAngle:M=45,radius:x=3,speed:g=1,bounce:w=.4,brush:E=1,perspective:B=0,autoAnimate:O=!0,rippleOnClick:Ze=!0,rippleColor:et="#ffffff",rippleSpeed:tt=1,intro:nt=!0,paused:rt=!1,dpr:at,className:be="",...ot})=>{const we=X.useRef(null),Ee=X.useRef(null),ie=X.useRef(null),Re={gridSize:Math.round(K(o,1,40)),gap:K(d,0,.9),faceColor:String(i),edgeColor:String(a),edgeWidth:Math.max(0,u),edgeStyle:h,faceOpacity:K(m,0,1),shading:Math.max(0,v),maxAngle:M,radius:Math.max(.5,x),speed:Math.max(.05,g),bounce:K(w,0,1),brush:Math.max(0,E),perspective:K(B,0,1),autoAnimate:O,rippleOnClick:Ze,rippleColor:String(et),rippleSpeed:Math.max(.05,tt),intro:nt,paused:rt,dpr:at},R=X.useRef(Re);return R.current=Re,X.useEffect(()=>{const F=we.current,I=Ee.current,e=I?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!0,depth:!0,stencil:!1});if(!F||!I||!e)return;const ee=Mt(e);if(!ee)return;const Se=yt(),ce=e.createVertexArray();e.bindVertexArray(ce);const Fe=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Fe),e.bufferData(e.ARRAY_BUFFER,Se.vertices,e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,3,e.FLOAT,!1,32,0),e.enableVertexAttribArray(1),e.vertexAttribPointer(1,3,e.FLOAT,!1,32,12),e.enableVertexAttribArray(2),e.vertexAttribPointer(2,2,e.FLOAT,!1,32,24);const Ce=e.createBuffer();e.bindBuffer(e.ELEMENT_ARRAY_BUFFER,Ce),e.bufferData(e.ELEMENT_ARRAY_BUFFER,Se.indices,e.STATIC_DRAW);const se=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,se),[[3,2,0],[4,4,8],[5,2,24]].forEach(([t,n,s])=>{e.enableVertexAttribArray(t),e.vertexAttribPointer(t,n,e.FLOAT,!1,32,s),e.vertexAttribDivisor(t,1)});const z=document.createElement("canvas").getContext("2d",{willReadFrequently:!0}),Te=new Map,le=t=>{const n=Te.get(t);if(n)return n;let s=[1,1,1];if(z){z.clearRect(0,0,1,1),z.fillStyle="#ffffff",z.fillStyle=t,z.fillRect(0,0,1,1);const[l,A,b]=z.getImageData(0,0,1,1).data;s=[l/255,A/255,b/255]}return Te.set(t,s),s},$=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,y={width:1,height:1,ratio:1,scale:1},p={x:0,y:0,inside:!1,moved:0},c={x:0,y:0,vx:0,vy:0,weight:0,primed:!1},f={size:0,count:0};let D=new Float32Array(0),W=new Float32Array(0),P=new Float32Array(0),L=new Float32Array(0),k=new Float32Array(0);const C=[];let ue=new Float32Array(0),N=new Float32Array(0),S=0,U=R.current.intro&&!$?0:99,Y=0,V=0,te=!0;const Pe=t=>{if(f.size===t)return;f.size=t,f.count=t*t,D=new Float32Array(f.count),W=new Float32Array(f.count),P=new Float32Array(f.count),L=new Float32Array(f.count),k=new Float32Array(f.count),ue=new Float32Array(f.count),N=new Float32Array(f.count*8);const n=(t-1)/2;for(let s=0;s<f.count;s++){const l=s%t,A=Math.floor(s/t);ue[s]=Math.hypot(l-n,A-n)/Math.max(1,t/2)}},it=t=>{const n=f.size,s=(n-1)/2;return[t%n-s,s-Math.floor(t/n)]},Le=(t,n)=>[(t-y.width/2)/y.scale,(y.height/2-n)/y.scale],ct=(t,n)=>{if(!R.current.rippleOnClick||$)return;const[l,A]=Le(t,n);C.push({x:l,y:A,born:S}),C.length>6&&C.shift(),_()},fe=()=>{const t=R.current,n=I.width,s=I.height;if(e.viewport(0,0,n,s),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT|e.DEPTH_BUFFER_BIT),!f.count)return;e.useProgram(ee.program),e.bindVertexArray(ce),e.bindBuffer(e.ARRAY_BUFFER,se),e.bufferData(e.ARRAY_BUFFER,N,e.DYNAMIC_DRAW);const l=ee.uniforms;e.uniformMatrix4fv(l.uProjection,!1,Et(y.width,y.height,y.scale,t.perspective)),e.uniform1f(l.uSize,1-t.gap),e.uniform3fv(l.uFace,le(t.faceColor)),e.uniform3fv(l.uEdge,le(t.edgeColor)),e.uniform3fv(l.uRipple,le(t.rippleColor));const A=[-.42,.55,.72],b=Math.hypot(...A);e.uniform3f(l.uLight,A[0]/b,A[1]/b,A[2]/b),e.uniform1f(l.uShading,t.shading),e.uniform1f(l.uEdgeWidth,t.edgeWidth*y.ratio),e.uniform1f(l.uStyle,At[t.edgeStyle]??0);const ne=(1-t.gap)*y.scale,me=t.edgeStyle==="dotted"?Math.max(4,t.edgeWidth*4):Math.max(6,t.edgeWidth*6);e.uniform1f(l.uMarks,Math.max(1,Math.round(ne/me))),e.uniform1f(l.uOpacity,t.faceOpacity),e.enable(e.DEPTH_TEST),e.enable(e.CULL_FACE),e.enable(e.BLEND),e.blendFunc(e.ONE,e.ONE_MINUS_SRC_ALPHA),t.faceOpacity>=.999?(e.depthMask(!0),e.cullFace(e.BACK),e.drawElementsInstanced(e.TRIANGLES,36,e.UNSIGNED_SHORT,0,f.count)):(e.depthMask(!1),e.cullFace(e.FRONT),e.drawElementsInstanced(e.TRIANGLES,36,e.UNSIGNED_SHORT,0,f.count),e.cullFace(e.BACK),e.drawElementsInstanced(e.TRIANGLES,36,e.UNSIGNED_SHORT,0,f.count),e.depthMask(!0))},de=t=>{const n=R.current;Pe(n.gridSize),S+=t,U<99&&(U+=t);const s=n.autoAnimate&&!$&&(!p.inside||S-p.moved>3);let l=c.x,A=c.y,b=!1;if(p.inside&&S-p.moved<=3)[l,A]=Le(p.x,p.y),b=!0;else if(s){const r=f.size*.42;l=Math.sin(S*.37)*r*Math.cos(S*.11),A=Math.sin(S*.53+1.2)*r,b=!0}!c.primed&&b&&(c.x=l,c.y=A,c.primed=!0);const ne=1-Math.exp(-t*18),me=c.x,st=c.y;c.x+=(l-c.x)*ne,c.y+=(A-c.y)*ne;const ke=1-Math.exp(-t*10);c.vx+=((c.x-me)/Math.max(t,.001)-c.vx)*ke,c.vy+=((c.y-st)/Math.max(t,.001)-c.vy)*ke,c.weight+=((b?1:0)-c.weight)*(1-Math.exp(-t*(b?6:2.5)));const ve=160*n.speed*n.speed,Ye=2*(1-.82*n.bounce)*Math.sqrt(ve),lt=n.maxAngle*Math.PI/180,ut=.8,pe=8*n.rippleSpeed,ft=Math.exp(-t*3.2),dt=f.size*1.5+2;for(let r=C.length-1;r>=0;r--)(S-C[r].born)*pe>dt&&C.splice(r,1);const H=Math.hypot(c.vx,c.vy),ht=H>1e-4?-c.vy/H:0,mt=H>1e-4?c.vx/H:0,xe=$?0:Math.min(H,40)*n.brush*1.6;let re=!1;for(let r=0;r<f.count;r++){const[ge,ye]=it(r),Ve=ge-c.x,He=ye-c.y,j=Math.hypot(Ve,He),J=j/n.radius,Q=J<1?(1-J*J)*(1-J*J)*c.weight:0;let ae=0,oe=0;if(Q>0&&j>1e-4){const T=lt*Q*(j/Math.hypot(j,ut));ae=He/j*T,oe=-Ve/j*T}Q>0&&xe>0&&(P[r]+=ht*xe*Q*t*4,L[r]+=mt*xe*Q*t*4),k[r]*=ft;for(let T=0;T<C.length;T++){const q=C[T],Ge=ge-q.x,Xe=ye-q.y,G=Math.hypot(Ge,Xe),Ke=(S-q.born)*pe;if(G>Ke||G<=Ke-pe*t||G<1e-4)continue;const Me=Math.exp(-G/(f.size*.8));P[r]-=Xe/G*13*Me,L[r]+=Ge/G*13*Me,k[r]=Math.max(k[r],Me)}k[r]>.01&&(re=!0),$?(D[r]=ae,W[r]=oe,P[r]=0,L[r]=0):(P[r]+=(ve*(ae-D[r])-Ye*P[r])*t,L[r]+=(ve*(oe-W[r])-Ye*L[r])*t,D[r]+=P[r]*t,W[r]+=L[r]*t),(Math.abs(ae-D[r])+Math.abs(oe-W[r])>5e-4||Math.abs(P[r])+Math.abs(L[r])>5e-4)&&(re=!0);let je=1,Ae=0;if(U<99){const T=K((U-ue[r]*.55)/Je,0,1),q=1-Math.pow(1-T,3);je=q,Ae=(1-q)*(Math.PI/2),T<1&&(re=!0)}const qe=[0,0,0,1];bt(D[r],W[r],qe,0);const vt=[Math.sin(Ae/2),0,0,Math.cos(Ae/2)],Z=r*8;N[Z]=ge,N[Z+1]=ye,wt(qe,vt,N,Z+2),N[Z+6]=k[r],N[Z+7]=je}return U>=Je+.6&&U<99&&(U=99),re||s||C.length>0||b&&H>.01||Math.abs((b?1:0)-c.weight)>.002},Ne=t=>{if(Y=0,!te||document.hidden)return;const n=R.current,s=V?Math.min(.05,(t-V)/1e3):1/60;V=t;const l=n.paused?!1:de(s);fe(),l?Y=requestAnimationFrame(Ne):V=0},_=()=>{!Y&&te&&!document.hidden&&(Y=requestAnimationFrame(Ne))},he=()=>{const t=R.current,n=Math.max(1,F.clientWidth),s=Math.max(1,F.clientHeight);y.ratio=Math.min(t.dpr||window.devicePixelRatio||1,2),y.width=n,y.height=s,y.scale=Math.min(n,s)/(t.gridSize+.9),I.width=Math.max(1,Math.round(n*y.ratio)),I.height=Math.max(1,Math.round(s*y.ratio)),Pe(t.gridSize),de(0),fe(),_()},Ue=t=>{const n=F.getBoundingClientRect();p.x=t.clientX-n.left,p.y=t.clientY-n.top,p.inside=p.x>=0&&p.y>=0&&p.x<=n.width&&p.y<=n.height,p.inside&&(p.moved=S),_()},_e=()=>{p.inside=!1,_()},Be=t=>{const n=F.getBoundingClientRect();ct(t.clientX-n.left,t.clientY-n.top)},Oe=()=>{V=0,_()},Ie=new ResizeObserver(he);Ie.observe(F);const ze=new IntersectionObserver(t=>{te=t.some(n=>n.isIntersecting),te&&(V=0,_())});ze.observe(F),window.addEventListener("pointermove",Ue,{passive:!0}),document.documentElement.addEventListener("pointerleave",_e),F.addEventListener("pointerdown",Be),document.addEventListener("visibilitychange",Oe),he();let De=R.current.gridSize,We=R.current.dpr;return ie.current=()=>{const t=R.current;if(t.gridSize!==De||t.dpr!==We){De=t.gridSize,We=t.dpr,he();return}Y||(de(0),fe()),_()},()=>{cancelAnimationFrame(Y),ie.current=null,Ie.disconnect(),ze.disconnect(),window.removeEventListener("pointermove",Ue),document.documentElement.removeEventListener("pointerleave",_e),F.removeEventListener("pointerdown",Be),document.removeEventListener("visibilitychange",Oe),e.deleteBuffer(Fe),e.deleteBuffer(Ce),e.deleteBuffer(se),e.deleteVertexArray(ce),e.deleteProgram(ee.program)}},[]),X.useEffect(()=>{ie.current?.()}),$e.jsx("div",{ref:we,className:`cubes-container${be?` ${be}`:""}`,...ot,children:$e.jsx("canvas",{ref:Ee,className:"cubes-canvas","aria-hidden":"true"})})};export{Ft as Cubes,Ft as default};
