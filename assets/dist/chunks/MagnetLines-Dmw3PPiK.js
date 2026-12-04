import{r as de,j as nt}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const Xt=`#version 300 es
layout(location = 0) in vec2 aCorner;
layout(location = 1) in vec2 aCenter;
layout(location = 2) in vec4 aState;
uniform mat3 uView;
uniform vec2 uCanvas;
uniform vec2 uOffset;
uniform vec2 uLine;
uniform float uStretch;
uniform float uHead;
uniform float uPad;
uniform float uFar;
out vec2 vLocal;
out vec2 vHalf;
out float vEmphasis;
out float vFlash;
out float vAngle;
out float vShown;
void main() {
  float angle = aState.x;
  float emphasis = aState.y;
  float halfLength = uLine.x * (1.0 + uStretch * emphasis);
  float halfWidth = uLine.y;
  vec2 extent = vec2(halfLength + uPad, max(halfWidth, uHead * halfLength) + uPad);
  vec2 local = aCorner * extent;
  vec2 axis = vec2(cos(angle), sin(angle));
  vec2 point = aCenter + axis * local.x + vec2(-axis.y, axis.x) * local.y;
  vec3 screen = uView * vec3(point, 1.0);
  vec2 scale = vec2(2.0 / uCanvas.x, -2.0 / uCanvas.y);
  vec2 shift = vec2(-1.0 + 2.0 * uOffset.x / uCanvas.x, 1.0 - 2.0 * uOffset.y / uCanvas.y);
  gl_Position = vec4(screen.xy * scale + shift * screen.z, 0.0, screen.z);
  float depth = (uView * vec3(aCenter, 1.0)).z;
  vLocal = local;
  vHalf = vec2(halfLength, halfWidth);
  vEmphasis = emphasis;
  vFlash = aState.z;
  vAngle = angle;
  vShown = aState.w * (1.0 - smoothstep(uFar * 0.45, uFar, depth));
}`,$t=`#version 300 es
precision highp float;
in vec2 vLocal;
in vec2 vHalf;
in float vEmphasis;
in float vFlash;
in float vAngle;
in float vShown;
out vec4 fragColor;
uniform vec3 uColor;
uniform vec3 uAccent;
uniform float uAccentMix;
uniform float uOpacity;
uniform float uFade;
uniform int uShape;
uniform float uHead;
uniform float uRainbow;
uniform float uTone;
uniform float uPeriod;
uniform vec2 uCanvas;
uniform vec2 uOffset;
uniform vec2 uPixels;
uniform vec2 uEdge;

float ndot(vec2 a, vec2 b) {
  return a.x * b.x - a.y * b.y;
}

float rhombus(vec2 p, vec2 b) {
  p = abs(p);
  float h = clamp(ndot(b - 2.0 * p, b) / dot(b, b), -1.0, 1.0);
  float d = length(p - 0.5 * b * vec2(1.0 - h, 1.0 + h));
  return d * sign(p.x * b.y + p.y * b.x - b.x * b.y);
}

float triangle(vec2 p, vec2 q) {
  p.x = abs(p.x);
  vec2 a = p - q * clamp(dot(p, q) / dot(q, q), 0.0, 1.0);
  vec2 b = p - q * vec2(clamp(p.x / q.x, 0.0, 1.0), 1.0);
  float s = -sign(q.y);
  vec2 d = min(vec2(dot(a, a), s * (p.x * q.y - p.y * q.x)), vec2(dot(b, b), s * (p.y - q.y)));
  return -sqrt(d.x) * sign(d.y);
}

float capsule(vec2 p, float from, float to, float radius) {
  float x = clamp(p.x, from, to);
  return length(vec2(p.x - x, p.y)) - radius;
}

float feather(float distance, float zone) {
  if (zone <= 0.0) return 1.0;
  float t = clamp(distance / zone, 0.0, 1.0);
  return t * t * t * (t * (t * 6.0 - 15.0) + 10.0);
}

vec3 spectrum(float hue, float tone) {
  vec3 k = clamp(abs(fract(hue + vec3(0.0, 2.0, 1.0) / 3.0) * 6.0 - 3.0) - 1.0, 0.0, 1.0);
  k = k * k * (3.0 - 2.0 * k);
  float chroma = (1.0 - abs(2.0 * tone - 1.0)) * 0.92;
  return tone + chroma * (k - 0.5);
}

void main() {
  vec2 p = vLocal;
  float aa = max(length(fwidth(p)) * 0.7071, 0.0001);
  float halfWidth = max(vHalf.y, aa * 0.5);
  float thin = vHalf.y / halfWidth;
  float halfLength = max(vHalf.x, halfWidth);
  float d;
  if (uShape == 1) {
    float head = min(halfLength * 0.9, max(halfWidth * 4.5, halfLength * 0.55));
    float wing = max(uHead * halfLength, halfWidth * 2.2);
    float shaft = capsule(p, -halfLength + halfWidth, halfLength - head * 0.6, halfWidth);
    float tip = triangle(vec2(p.y, halfLength - p.x), vec2(wing, head));
    d = min(shaft, tip);
  } else if (uShape == 2) {
    d = rhombus(p, vec2(halfLength, max(uHead * halfLength, halfWidth)));
  } else {
    d = capsule(p, -halfLength + halfWidth, halfLength - halfWidth, halfWidth);
  }
  float coverage = clamp(0.5 - d / aa, 0.0, 1.0) * thin;
  if (coverage <= 0.0) discard;

  float emphasis = clamp(vEmphasis + vFlash, 0.0, 1.0);
  vec3 color = mix(uColor, uAccent, uAccentMix * emphasis);
  if (uShape == 2) {
    float north = smoothstep(-aa, aa, p.x);
    color = mix(uColor, uAccent, north);
  }
  if (uRainbow > 0.5) {
    float hue = fract(vAngle / uPeriod);
    vec3 tint = spectrum(hue, uTone);
    color = uShape == 2 ? mix(tint, uColor, 1.0 - smoothstep(-aa, aa, p.x)) : tint;
  }
  float alpha = uOpacity * mix(1.0 - uFade, 1.0, clamp(vEmphasis, 0.0, 1.0));
  alpha = clamp(alpha + vFlash * 0.6, 0.0, 1.0) * coverage * vShown;
  vec2 point = vec2(gl_FragCoord.x, uPixels.y - gl_FragCoord.y) * (uCanvas / uPixels) - uOffset;
  vec2 inside = min(point, uCanvas - 2.0 * uOffset - point);
  alpha *= feather(inside.x, uEdge.x) * feather(inside.y, uEdge.y);
  fragColor = vec4(color * alpha, alpha);
}`,zt=["orbit","attract","spiral","dipole"],Pt={line:0,arrow:1,needle:2},at=Math.PI*2,qe=520,ot=.34,It=700,jt=1.1,Gt=.65,st=4,Ne=3e4,I=(t,o,a)=>Math.min(a,Math.max(o,t)),rt=t=>t*t*t*(t*(t*6-15)+10),me=(t,o)=>{const a=o/2;return((t+a)%o+o)%o-a},Kt=(t,o)=>{let a=Math.imul(t+40503,2246822519)^Math.imul(o+9973,3266489917);return a=Math.imul(a^a>>>15,668265263),a=Math.imul(a^a>>>13,374761393),((a^a>>>16)>>>0)/4294967296*2-1},We=t=>{const o=String(t||"").trim(),a=/^#?([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(o);if(a){const d=a[1].length===3?a[1].replace(/./g,u=>u+u):a[1];return[0,2,4].map(u=>parseInt(d.slice(u,u+2),16)/255)}const r=/^rgba?\(\s*([\d.]+)[\s,]+([\d.]+)[\s,]+([\d.]+)/i.exec(o);if(r)return[r[1],r[2],r[3]].map(d=>I(parseFloat(d)/255,0,1));if(typeof document<"u"){const d=document.createElement("canvas").getContext("2d");if(d){d.fillStyle="#000000",d.fillStyle=o;const u=String(d.fillStyle);if(u!=="#000000"||/^(#0{3}|#0{6}|black)$/i.test(o))return We(u)}}return[.94,.94,.94]},Jt=t=>(Math.max(...t)+Math.min(...t))/2,Ct=(t,o,a)=>{const r=t.createShader(o);return r?(t.shaderSource(r,a),t.compileShader(r),r):null},Qt=t=>{const o=Ct(t,t.VERTEX_SHADER,Xt),a=Ct(t,t.FRAGMENT_SHADER,$t),r=o&&a?t.createProgram():null;return!o||!a||!r?(o&&t.deleteShader(o),a&&t.deleteShader(a),null):(t.attachShader(r,o),t.attachShader(r,a),t.linkProgram(r),{program:r,vertex:o,fragment:a})},_t=(t,{program:o,vertex:a,fragment:r})=>{const d=t.getProgramParameter(o,t.LINK_STATUS);if(!d){let l=!0;for(const M of[a,r])t.getShaderParameter(M,t.COMPILE_STATUS)||(console.error(t.getShaderInfoLog(M)),l=!1);l&&console.error(t.getProgramInfoLog(o))}if(t.deleteShader(a),t.deleteShader(r),!d)return t.deleteProgram(o),null;const u={},p=t.getProgramParameter(o,t.ACTIVE_UNIFORMS);for(let l=0;l<p;l++){const M=t.getActiveUniform(o,l);M&&(u[M.name]=t.getUniformLocation(o,M.name))}return{program:o,uniforms:u}},Ot=(t,o,a)=>{if(o&&t.getProgramParameter(a.program,o.COMPLETION_STATUS_KHR)===!1){requestAnimationFrame(()=>Ot(t,o,a));return}t.deleteShader(a.vertex),t.deleteShader(a.fragment),t.deleteProgram(a.program)},Bt=(t,o)=>{const a=[];for(let r=0;r<3;r++)for(let d=0;d<3;d++)a.push(t[r*3]*o[d]+t[r*3+1]*o[d+3]+t[r*3+2]*o[d+6]);return a},Tt=t=>{const[o,a,r,d,u,p,l,M,S]=t,w=u*S-p*M,N=p*l-d*S,J=d*M-u*l,Z=o*w+a*N+r*J;return[w,r*M-a*S,a*p-r*u,N,o*S-r*l,r*d-o*p,J,a*l-o*M,o*u-a*d].map(b=>b/Z)},De=(t,o,a)=>{const r=t[6]*o+t[7]*a+t[8];return[(t[0]*o+t[1]*a+t[2])/r,(t[3]*o+t[4]*a+t[5])/r,r]},Zt=(t,o,a,r,d)=>{const u=t*Math.PI/180,p=o*Math.PI/180,l=Math.max(a,r)*1.25,M=[Math.cos(p),0,0,Math.sin(u)*Math.sin(p),Math.cos(u),0,Math.sin(p)*Math.cos(u)/l,-Math.sin(u)/l,1];if(d){const X=Bt([1,0,a/2,0,1,r/2,0,0,1],M);return{forward:X,inverse:Tt(X),minScale:1,maxScale:1}}const S=[[-a/2,-r/2],[a/2,-r/2],[a/2,r/2],[-a/2,r/2]].map(([X,Ve])=>De(M,X,Ve)),w=S.map(X=>X[0]),N=S.map(X=>X[1]),J=Math.max(...w)-Math.min(...w),Z=Math.max(...N)-Math.min(...N),b=Math.min(1,a/Math.max(1,J),r/Math.max(1,Z)),ee=(Math.max(...w)+Math.min(...w))/2,V=(Math.max(...N)+Math.min(...N))/2,ie=[b,0,a/2-ee*b,0,b,r/2-V*b,0,0,1],pe=Bt(ie,M),xe=S.map(X=>b/Math.abs(X[2]));return{forward:pe,inverse:Tt(pe),minScale:Math.min(...xe),maxScale:Math.max(...xe)}},en=(t,o,a,r,d)=>{const u=t.inverse,p=Math.max(r,d)*2,l=[[-p,-p],[o+p,-p],[o+p,a+p],[-p,a+p]],M=([b,ee])=>u[6]*b+u[7]*ee+u[8]-1/st,S=[];if(l.forEach((b,ee)=>{const V=l[(ee+1)%l.length],ie=M(b),pe=M(V);if(ie>=0&&S.push(b),ie>=0!=pe>=0){const xe=ie/(ie-pe);S.push([b[0]+(V[0]-b[0])*xe,b[1]+(V[1]-b[1])*xe])}}),S.length<3)return null;let w=1/0,N=1/0,J=-1/0,Z=-1/0;for(const[b,ee]of S){const V=De(u,b,ee);w=Math.min(w,V[0]),N=Math.min(N,V[1]),J=Math.max(J,V[0]),Z=Math.max(Z,V[1])}return{fromColumn:Math.floor((w+o/2)/r-.5)-1,toColumn:Math.ceil((J+o/2)/r-.5)+1,fromRow:Math.floor((N+a/2)/d-.5)-1,toRow:Math.ceil((Z+a/2)/d-.5)+1}},tn=t=>{const o=t.length;let a=1/0,r=-1/0;for(let l=0;l<o;l++)a=Math.min(a,t[l]),r=Math.max(r,t[l]);const d=r>a?(o-1)/(r-a):0,u=new Uint32Array(o+1);for(let l=0;l<o;l++)u[Math.floor((t[l]-a)*d)+1]+=1;for(let l=0;l<o;l++)u[l+1]+=u[l];const p=new Uint32Array(o);for(let l=0;l<o;l++)p[u[Math.floor((t[l]-a)*d)]++]=l;for(let l=1;l<o;l++){const M=p[l],S=t[M];let w=l-1;for(;w>=0&&t[p[w]]>S;)p[w+1]=p[w],w-=1;p[w+1]=M}return p},on=({spacing:t=30,rows:o,columns:a,containerSize:r,lineColor:d="#efefef",accentColor:u,lineWidth:p=2,lineHeight:l=18,baseAngle:M=-10,mode:S="orbit",shape:w="line",rainbow:N=!1,radius:J=200,fade:Z=.65,edgeFade:b=0,stretch:ee=.4,reach:V=0,scatter:ie=0,inertia:pe=.35,bounce:xe=.3,ripple:X=.3,clickPulse:Ve=!0,intro:Ut=!0,idle:Yt=!1,tiltX:Ht=0,tiltY:kt=0,maxDevicePixelRatio:qt=2,className:it="",style:ct})=>{const lt=de.useRef(null),ft=de.useRef(null),ut=de.useRef(null),Xe=de.useRef(null),[ht,Nt]=de.useState(0),dt=typeof r=="number"?`${r}px`:r,$e=!!dt,ze=We(d),mt=u?We(u):null,pt={square:$e,spacing:Math.max(4,Number(t)||30),rows:o?I(Math.round(o),1,400):0,columns:a?I(Math.round(a),1,400):0,lineWidth:p,lineHeight:l,baseAngle:M*Math.PI/180,mode:zt.includes(S)?S:"orbit",shape:Pt[w]!==void 0?w:"line",color:ze,accent:mt??(w==="needle"?We("#f43f5e"):ze),accentMix:mt?1:0,rainbow:N,tone:I(Jt(ze),.42,.66),radius:Math.max(1,J),fade:I(Z,0,1),edgeFade:I(b,0,1),stretch:I(ee,0,2),reach:Math.max(0,V),scatter:I(ie,0,1),inertia:I(pe,0,1),bounce:I(xe,0,1),ripple:I(X,0,1),clickPulse:Ve,intro:Ut,idle:Yt,tiltX:I(Ht,-70,70),tiltY:I(kt,-70,70),maxRatio:I(qt,.5,3)},Ie=de.useRef(pt);return Ie.current=pt,de.useEffect(()=>{Xe.current?.()}),de.useEffect(()=>{const Ce=lt.current,R=ft.current,je=ut.current;if(!Ce||!R||!je)return;const e=R.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"}),_e=e?e.getExtension("KHR_parallel_shader_compile"):null,Fe=e?Qt(e):null;let Se=e&&Fe&&!_e?_t(e,Fe):null;if(!e||!Fe||!_e&&!Se)return;const Be=window.matchMedia("(prefers-reduced-motion: reduce)").matches,Ge=e.createVertexArray();e.bindVertexArray(Ge);const xt=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,xt),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const Ke=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Ke),e.enableVertexAttribArray(1),e.vertexAttribPointer(1,2,e.FLOAT,!1,0,0),e.vertexAttribDivisor(1,1);const Ue=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,Ue),e.enableVertexAttribArray(2),e.vertexAttribPointer(2,4,e.FLOAT,!1,0,0),e.vertexAttribDivisor(2,1),e.enable(e.BLEND),e.blendFunc(e.ONE,e.ONE_MINUS_SRC_ALPHA);const h={width:1,height:1,pad:0,ratio:1,view:null,length:20,thickness:2,fill:!0,edgePad:1,minScale:1,maxScale:1,introSpeed:It,bounds:[0,0,0,0],span:[0,0,0,0],key:""},m={x:0,y:0,vx:0,vy:0,time:0,seen:!1,inside:!1,away:0},E={x:0,y:0,heading:0},te=[];let ve=0,Ee=new Float32Array(0),Je=new Int32Array(0),vt=new Float32Array(0),Qe=new Float32Array(0),yt=new Float32Array(0),ne=new Float32Array(0),Le=new Float32Array(0),ye=new Float32Array(0),Me=new Float32Array(0),Ze=new Uint8Array(0),ge=new Float32Array(0),Ye=-1,we=Ie.current.intro&&!Be&&ht===0,ce=0,Pe=0,G=0,He=!0,ke=document.visibilityState!=="hidden",Te=!1,Oe=!0;const Mt=s=>typeof s=="number"?s:(je.style.width=String(s),je.getBoundingClientRect().width),Wt=(s,i,c,x,B,L)=>{const y=s/x,T=i/B,P=L?en(c,s,i,y,T):{fromColumn:0,toColumn:x-1,fromRow:0,toRow:B-1},F=c.forward,H=De(F,0,0),k=.49*Math.min(y,T),U=_=>{let O=0;if(!P)return O;for(let v=P.fromRow;v<=P.toRow;v++){const Y=(v+.5)*T-i/2;for(let q=P.fromColumn;q<=P.toColumn;q++){const K=(q+.5)*y-s/2,z=F[6]*K+F[7]*Y+F[8],se=(F[0]*K+F[1]*Y+F[2])/z,f=(F[3]*K+F[4]*Y+F[5])/z;if(L){if(z<=0||z>st)continue;const A=k/z;if(se<-A||se>s+A||f<-A||f>i+A)continue}_&&_(O,q,v,K,Y,z,se,f),O+=1}}return O},le=U(null),g=Math.min(le,Ne);let W=null;if(le>Ne){const _=new Float64Array(le);U((v,Y,q,K,z,se)=>{_[v]=se});const O=tn(_);W=new Int32Array(le).fill(-1);for(let v=0;v<g;v++)W[O[v]]=v}const[Ae,fe,oe,re]=h.span,Q=new Int32Array(oe*re);for(let _=0;_<ve;_++)Q[(Je[_*2+1]-fe)*oe+Je[_*2]-Ae]=_+1;const D={centers:new Float32Array(g*2),cells:new Int32Array(g*2),reveal:new Float32Array(g),seeds:new Float32Array(g),rests:new Float32Array(g),angles:new Float32Array(g),speeds:new Float32Array(g),seenX:new Float32Array(g),seenY:new Float32Array(g),pending:new Uint8Array(g)};let n=0,ue=1/0,be=0;const $=[1/0,1/0,-1/0,-1/0],C=[1/0,1/0,-1/0,-1/0];U((_,O,v,Y,q,K,z,se)=>{const f=W?W[_]:_;if(f<0)return;const A=Math.hypot(z-H[0],se-H[1]);D.centers[f*2]=Y,D.centers[f*2+1]=q,D.cells[f*2]=O,D.cells[f*2+1]=v,D.reveal[f]=A,D.seeds[f]=Kt(O,v),n=Math.max(n,A),ue=Math.min(ue,K),be=Math.max(be,K),$[0]=Math.min($[0],Y),$[1]=Math.min($[1],q),$[2]=Math.max($[2],Y),$[3]=Math.max($[3],q),C[0]=Math.min(C[0],O),C[1]=Math.min(C[1],v),C[2]=Math.max(C[2],O),C[3]=Math.max(C[3],v);const j=O-Ae,Re=v-fe,he=j>=0&&j<oe&&Re>=0&&Re<re?Q[Re*oe+j]-1:-1;if(he<0){D.pending[f]=1;return}D.angles[f]=ne[he],D.speeds[f]=Le[he],D.seenX[f]=ye[he],D.seenY[f]=Me[he]}),ve=g,{centers:Ee,cells:Je,reveal:vt,seeds:yt,rests:Qe,angles:ne,speeds:Le,seenX:ye,seenY:Me,pending:Ze}=D,ge=new Float32Array(g*4),h.introSpeed=Math.max(It,n/jt),h.bounds=g?$:[0,0,0,0],h.span=g?[C[0],C[1],C[2]-C[0]+1,C[3]-C[1]+1]:[0,0,0,0],h.minScale=g?1/be:1,h.maxScale=g?1/ue:1,e.bindBuffer(e.ARRAY_BUFFER,Ke),e.bufferData(e.ARRAY_BUFFER,Ee,e.STATIC_DRAW),e.bindBuffer(e.ARRAY_BUFFER,Ue),e.bufferData(e.ARRAY_BUFFER,ge.byteLength||16,e.DYNAMIC_DRAW)},Dt=()=>{const s=Ie.current,i=Ce.getBoundingClientRect(),c=Math.max(1,i.width),x=Math.max(1,i.height),B=Math.max(1,Mt(s.lineHeight)),L=Math.max(.25,Mt(s.lineWidth)),y=!s.square,T=y&&(s.tiltX!==0||s.tiltY!==0),P=Zt(s.tiltX,s.tiltY,c,x,y),F=Math.min(window.devicePixelRatio||1,s.maxRatio);let H=Math.max(1,Math.round(s.columns||(s.rows?s.rows*c/x:c/s.spacing))),k=Math.max(1,Math.round(s.rows||(s.columns?s.columns*x/c:x/s.spacing)));if(H*k>Ne){const Q=Math.sqrt(H*k/Ne);H=Math.max(1,Math.floor(H/Q)),k=Math.max(1,Math.floor(k/Q))}const U=[y,H,k,c.toFixed(1),x.toFixed(1),T?`${s.tiltX},${s.tiltY}`:""].join("|");U!==h.key&&(h.key=U,Wt(c,x,P,H,k,T));const le=y?h.minScale:P.minScale,g=y?h.maxScale:P.maxScale,W=y?0:Math.ceil((B*(1+s.stretch)+L*2)*Math.max(1,g)+8),Ae=c+W*2,fe=x+W*2;R.style.left=`${-W}px`,R.style.top=`${-W}px`,R.style.width=`${Ae}px`,R.style.height=`${fe}px`;const oe=Math.max(1,Math.round(Ae*F)),re=Math.max(1,Math.round(fe*F));(R.width!==oe||R.height!==re)&&(R.width=oe,R.height=re),Object.assign(h,{width:c,height:x,pad:W,ratio:F,view:P,length:B,thickness:L,fill:y,edgePad:2/(F*Math.max(.05,le))})},Vt=(s,i,c,x)=>{const B=c-Ee[i*2],L=x-Ee[i*2+1];if(s.mode==="dipole"){const T=Math.hypot(B,L)||1,P=-B/T,F=-L/T,H=Math.cos(E.heading),k=Math.sin(E.heading),U=H*P+k*F;return Math.atan2(3*U*F-k,3*U*P-H)}const y=Math.atan2(L,B);return s.mode==="attract"?y:s.mode==="spiral"?y+Math.PI/4:y+Math.PI/2},et=s=>{if(ce=0,Te)return;if(!Se){if(!_e||e.isContextLost())return;if(!e.getProgramParameter(Fe.program,_e.COMPLETION_STATUS_KHR)){Pe=Math.max(Pe,s),He&&ke&&(ce=requestAnimationFrame(et));return}if(Se=_t(e,Fe),!Se){Te=!0;return}}const i=Ie.current,c=I((s-Pe)/1e3||0,0,.05);Pe=Math.max(Pe,s),G+=c,Oe&&Dt(),Oe=!1;const x=i.shape==="line"?Math.PI:at,B=i.scatter*Math.PI*.5;for(let n=0;n<ve;n++)Qe[n]=i.baseAngle+Math.PI/2+yt[n]*B;const L=i.idle&&!Be&&(!m.seen||m.away>1.2);m.seen&&!m.inside&&(m.away+=c);let y=m.seen?m.x:0,T=m.seen?m.y:0;if(L){const n=Math.min(h.width,h.height)*.32;y=Math.cos(G*.37)*n+Math.sin(G*.21)*n*.35,T=Math.sin(G*.53+1.3)*n*.8}const P=1-Math.exp(-c/(m.seen&&!L?.035:.6));if(E.x+=(y-E.x)*P,E.y+=(T-E.y)*P,Math.hypot(m.vx,m.vy)>40){const n=me(Math.atan2(m.vy,m.vx)-E.heading,at);E.heading+=n*(1-Math.exp(-c/.25))}m.vx*=Math.exp(-c/.12),m.vy*=Math.exp(-c/.12),we&&Ye<0&&(Ye=G);const H=we?G-Ye:1/0;let k=!1;const U=i.inertia<=0||Be?0:Math.pow(6+42*Math.pow(1-i.inertia,2),2),le=U?2*Math.sqrt(U)*(1-.75*i.bounce):0,g=U?Math.max(1,Math.ceil(c/(1/240))):0,W=g?c/g:0,Ae=Be?0:i.ripple/900,fe=i.radius,oe=i.reach*.55,re=i.reach;for(let n=te.length-1;n>=0;n--)G-te[n].start>te[n].life&&te.splice(n,1);let Q=!1;for(let n=0;n<ve;n++){const ue=Ee[n*2],be=Ee[n*2+1],$=Ze[n]===1;if($)ye[n]=E.x,Me[n]=E.y;else{const f=Math.hypot(E.x-ue,E.y-be),A=Ae*f,j=A>0?1-Math.exp(-c/A):1;ye[n]+=(E.x-ye[n])*j,Me[n]+=(E.y-Me[n])*j,Math.abs(E.x-ye[n])+Math.abs(E.y-Me[n])>.05&&(Q=!0)}const C=ye[n],_=Me[n],O=Math.hypot(C-ue,_-be);let v=Vt(i,n,C,_);const Y=Qe[n];if(re>0){const f=I((re-O)/Math.max(1,re-oe),0,1);v=Y+me(v-Y,x)*rt(f)}let q=1;if(we){const f=(H-vt[n]/h.introSpeed)/Gt,A=rt(I(f,0,1));f<1&&(k=!0),v=Y+me(v-Y,x)*A,q=I(f*2.5,0,1)}if($)ne[n]=we?Y:v,Le[n]=0,Ze[n]=0;else if(!U)ne[n]=ne[n]+me(v-ne[n],x),Le[n]=0;else{let f=ne[n],A=Le[n];for(let j=0;j<g;j++)A+=(U*me(v-f,x)-le*A)*W,f+=A*W;Math.abs(A)<.002&&Math.abs(me(v-f,x))<5e-4?(f+=me(v-f,x),A=0):Q=!0,(f>40||f<-40)&&(f=me(f,at)),ne[n]=f,Le[n]=A}let K=0,z=0;for(const f of te){const A=(G-f.start)*qe,j=Math.hypot(ue-f.x,be-f.y),Re=(A-j)/(qe*ot);Re>0&&Re<1&&(K+=rt(Re)*x);const he=(A-j-qe*ot*.5)/60;z+=Math.exp(-he*he)*Math.max(0,1-(G-f.start)/f.life)}const se=Math.exp(-(O*O)/(fe*fe))*q;ge[n*4]=ne[n]+K,ge[n*4+1]=se,ge[n*4+2]=Math.min(1,z*.9)*q,ge[n*4+3]=q}if(we&&!k&&G-Ye>.2&&(we=!1),Math.abs(y-E.x)+Math.abs(T-E.y)>.05&&(Q=!0),e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,R.width,R.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),ve&&h.view){const n=Se.uniforms;e.useProgram(Se.program),e.uniformMatrix3fv(n.uView,!0,h.view.forward),e.uniform2f(n.uCanvas,h.width+h.pad*2,h.height+h.pad*2),e.uniform2f(n.uOffset,h.pad,h.pad),e.uniform2f(n.uLine,h.length/2,h.thickness/2),e.uniform1f(n.uStretch,i.stretch),e.uniform1f(n.uHead,i.shape==="needle"?.16:i.shape==="arrow"?.32:0),e.uniform1f(n.uPad,h.edgePad),e.uniform1f(n.uFar,h.fill?st:1e6),e.uniform3fv(n.uColor,i.color),e.uniform3fv(n.uAccent,i.accent),e.uniform1f(n.uAccentMix,i.accentMix),e.uniform1f(n.uOpacity,1),e.uniform1f(n.uFade,i.fade),e.uniform1i(n.uShape,Pt[i.shape]),e.uniform1f(n.uRainbow,i.rainbow?1:0),e.uniform1f(n.uTone,i.tone),e.uniform1f(n.uPeriod,x),e.uniform2f(n.uPixels,R.width,R.height),e.uniform2f(n.uEdge,i.edgeFade*.34*h.width,i.edgeFade*.44*h.height),e.bindVertexArray(Ge),e.bindBuffer(e.ARRAY_BUFFER,Ue),e.bufferSubData(e.ARRAY_BUFFER,0,ge),e.drawArraysInstanced(e.TRIANGLE_STRIP,0,4,ve)}(Q||we||te.length>0||L)&&He&&ke&&(ce=requestAnimationFrame(et))},ae=()=>{ce||Te||!He||!ke||(Pe=performance.now(),ce=requestAnimationFrame(et))};Xe.current=()=>{Oe=!0,ae()};const gt=(s,i)=>{if(!h.view)return null;const c=Ce.getBoundingClientRect(),[x,B,L]=De(h.view.inverse,s-c.left,i-c.top);if(L<=0)return null;const y=s>=c.left&&s<=c.right&&i>=c.top&&i<=c.bottom;return{x,y:B,inside:y}},tt=s=>{const i=gt(s.clientX,s.clientY);if(!i)return;const c=performance.now(),x=Math.max(1,c-m.time)/1e3;m.seen&&x<.2&&(m.vx=m.vx*.6+(i.x-m.x)/x*.4,m.vy=m.vy*.6+(i.y-m.y)/x*.4),m.time=c,m.x=i.x,m.y=i.y,m.seen=!0,m.inside=i.inside,i.inside&&(m.away=0),ae()},wt=s=>{if(tt(s),!Ie.current.clickPulse||Be||!ve)return;const c=gt(s.clientX,s.clientY);if(!c||!(h.fill?c.inside:Math.abs(c.x)<=h.width/2&&Math.abs(c.y)<=h.height/2))return;const[B,L,y,T]=h.bounds,P=Math.max(Math.hypot(c.x-B,c.y-L),Math.hypot(c.x-y,c.y-L),Math.hypot(c.x-B,c.y-T),Math.hypot(c.x-y,c.y-T));te.push({x:c.x,y:c.y,start:G,life:Math.min(6,P/qe+ot+.1)}),te.length>6&&te.shift(),ae()},At=()=>{m.inside=!1,ae()};window.addEventListener("pointermove",tt,{passive:!0}),window.addEventListener("pointerdown",wt,{passive:!0}),document.documentElement.addEventListener("pointerleave",At);const bt=s=>{s.preventDefault(),Te=!0,cancelAnimationFrame(ce),ce=0},Rt=()=>Nt(s=>s+1);R.addEventListener("webglcontextlost",bt),R.addEventListener("webglcontextrestored",Rt);const Ft=new ResizeObserver(()=>{Oe=!0,ae()});Ft.observe(Ce);const St=()=>{Oe=!0,ae()};window.addEventListener("resize",St);const Et=new IntersectionObserver(s=>{He=s.some(i=>i.isIntersecting),ae()});Et.observe(Ce);const Lt=()=>{ke=document.visibilityState!=="hidden",ae()};return document.addEventListener("visibilitychange",Lt),ae(),()=>{cancelAnimationFrame(ce),Xe.current=null,Ft.disconnect(),Et.disconnect(),window.removeEventListener("pointermove",tt),window.removeEventListener("pointerdown",wt),window.removeEventListener("resize",St),document.documentElement.removeEventListener("pointerleave",At),document.removeEventListener("visibilitychange",Lt),R.removeEventListener("webglcontextlost",bt),R.removeEventListener("webglcontextrestored",Rt),e.isContextLost()||(e.deleteBuffer(xt),e.deleteBuffer(Ke),e.deleteBuffer(Ue),e.deleteVertexArray(Ge),R.isConnected?Te||Ot(e,_e,Fe):e.getExtension("WEBGL_lose_context")?.loseContext())}},[ht]),nt.jsxs("div",{ref:lt,className:`magnet-lines${$e?" magnet-lines--square":""}${it?` ${it}`:""}`,style:$e?{width:dt,...ct}:ct,children:[nt.jsx("canvas",{ref:ft,className:"magnet-lines__canvas","aria-hidden":"true"}),nt.jsx("span",{ref:ut,className:"magnet-lines__probe","aria-hidden":"true"})]})};export{on as default};
