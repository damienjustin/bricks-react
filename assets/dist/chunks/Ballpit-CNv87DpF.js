import{r as yt,j as Ye}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const Ue=50,Mt=20,xe=1.5,gt=16,Yt=12,De=.01,Xe={satin:{roughness:.42,metalness:0,coat:.35,coatRoughness:.22,scatter:1,frost:0},matte:{roughness:.92,metalness:0,coat:0,coatRoughness:.5,scatter:.5,frost:0},gloss:{roughness:.2,metalness:0,coat:1,coatRoughness:.08,scatter:1,frost:0},frosted:{roughness:.55,metalness:0,coat:.6,coatRoughness:.18,scatter:1.5,frost:1},metal:{roughness:.3,metalness:1,coat:0,coatRoughness:.2,scatter:0,frost:0}},Ao=`#version 300 es
precision highp float;
layout(location = 0) in vec2 aCorner;
layout(location = 1) in vec4 aSphere;
layout(location = 2) in vec4 aColor;
layout(location = 3) in vec4 aShade;
uniform mat4 uProj;
uniform float uCameraZ;
uniform float uPixel;
out vec3 vPoint;
flat out vec3 vCenter;
flat out float vRadius;
flat out vec4 vColor;
flat out vec4 vShade;
void main() {
  vec3 c = vec3(aSphere.xy, aSphere.z - uCameraZ);
  float r = aSphere.w;
  float d = length(c);
  vec3 toCamera = -c / d;
  vec3 right = normalize(cross(vec3(0.0, 1.0, 0.0), toCamera));
  vec3 up = cross(toCamera, right);
  float reach = r * d / sqrt(max(d * d - r * r, 1e-4)) + uPixel * d * 2.0;
  vec3 p = c + (right * aCorner.x + up * aCorner.y) * reach;
  vPoint = p;
  vCenter = c;
  vRadius = r;
  vColor = aColor;
  vShade = aShade;
  gl_Position = uProj * vec4(p, 1.0);
}`,bo=`#version 300 es
precision highp float;
in vec3 vPoint;
flat in vec3 vCenter;
flat in float vRadius;
flat in vec4 vColor;
flat in vec4 vShade;
uniform mat4 uProj;
uniform vec3 uLightPos;
uniform vec3 uLight;
uniform float uExposure;
uniform float uShadow;
uniform vec4 uSurface;
uniform vec2 uExtra;
out vec4 outColor;

const float PI = 3.14159265;

float lobe(vec3 d, vec3 axis, float sharp) {
  return pow(max(dot(d, axis), 0.0), sharp) * (sharp + 1.0) * 0.16;
}

vec3 studio(vec3 d, float rough) {
  float r = clamp(rough, 0.0, 1.0);
  float sharp = mix(60.0, 1.2, sqrt(r));
  vec3 col = mix(vec3(0.085, 0.085, 0.09), vec3(0.38, 0.38, 0.39), smoothstep(-0.7, 0.9, d.y));
  col += vec3(1.0, 0.99, 0.97) * 2.6 * lobe(d, normalize(vec3(-0.42, 0.78, 0.47)), sharp);
  col += vec3(0.97, 0.98, 1.0) * 1.1 * lobe(d, normalize(vec3(0.78, 0.22, 0.58)), sharp * 0.7);
  col += vec3(1.0) * 1.3 * lobe(d, normalize(vec3(0.15, 0.55, -0.82)), sharp * 0.8);
  return col;
}

vec2 envBRDF(float NoV, float rough) {
  vec4 c0 = vec4(-1.0, -0.0275, -0.572, 0.022);
  vec4 c1 = vec4(1.0, 0.0425, 1.04, -0.04);
  vec4 r = rough * c0 + c1;
  float a = min(r.x * r.x, exp2(-9.28 * NoV)) * r.x + r.y;
  return vec2(-1.04, 1.04) * a + r.zw;
}

float ggx(float NoH, float a) {
  float a2 = a * a;
  float d = NoH * NoH * (a2 - 1.0) + 1.0;
  return a2 / (PI * d * d);
}

float smith(float NoV, float NoL, float a) {
  float k = a * 0.5;
  return 0.25 / max((NoV * (1.0 - k) + k) * (NoL * (1.0 - k) + k), 1e-4);
}

vec3 aces(vec3 x) {
  return clamp((x * (2.51 * x + 0.03)) / (x * (2.43 * x + 0.59) + 0.14), 0.0, 1.0);
}

void main() {
  vec3 rd = normalize(vPoint);
  float b = dot(vCenter, rd);
  float h = length(vCenter - rd * b);
  float r = vRadius;
  float aa = max(fwidth(h), 1e-5);
  float cover = clamp((r - h) / aa + 0.5, 0.0, 1.0);
  if (cover <= 0.002) discard;
  float hc = min(h, r * 0.9995);
  float t = b - sqrt(r * r - hc * hc);
  vec3 pos = rd * t;
  vec3 n = normalize(pos - vCenter);
  vec4 clip = uProj * vec4(pos, 1.0);
  gl_FragDepth = clamp(clip.z / clip.w * 0.5 + 0.5, 0.0, 1.0);

  vec3 v = -rd;
  vec3 albedo = vColor.rgb;
  bool lamp = vColor.a > 0.5;
  vec3 dn = fwidth(n);
  float rough = sqrt(min(uSurface.x * uSurface.x + dot(dn, dn) * 0.6, 1.0));
  float metal = uSurface.y;
  float coat = uSurface.z;
  float coatRough = sqrt(min(uSurface.w * uSurface.w + dot(dn, dn) * 0.6, 1.0));
  float NoV = clamp(dot(n, v), 1e-4, 1.0);
  vec3 R = reflect(-v, n);

  float occlusion = vShade.w * smoothstep(-0.15, 0.9, dot(n, vShade.xyz));
  float ao = 1.0 - uShadow * occlusion;
  float specAo = 1.0 - uShadow * occlusion * 0.7;

  vec3 L = uLightPos - pos;
  float dist2 = dot(L, L);
  L *= inversesqrt(dist2);
  vec3 radiance = lamp ? vec3(0.0) : uLight / (dist2 + 1.0);
  float NoL = clamp(dot(n, L), 0.0, 1.0);
  vec3 H = normalize(L + v);
  float NoH = clamp(dot(n, H), 0.0, 1.0);
  float VoH = clamp(dot(v, H), 0.0, 1.0);

  vec3 F0 = mix(vec3(0.04), albedo, metal);
  vec2 ab = envBRDF(NoV, rough);
  vec3 Fr = max(vec3(1.0 - rough), F0) - F0;
  vec3 kS = F0 + Fr * pow(1.0 - NoV, 5.0);
  vec3 diffuseColor = albedo * (1.0 - metal);
  vec3 irradiance = studio(n, 1.0) * 1.15;
  vec3 envSpec = studio(R, rough) * (F0 * ab.x + ab.y);
  vec3 col = diffuseColor * irradiance * (1.0 - kS) * ao + envSpec * specAo;
  vec3 F = F0 + (1.0 - F0) * pow(1.0 - VoH, 5.0);
  float a = max(rough * rough, 0.06);
  vec3 spec = ggx(NoH, a) * smith(NoV, NoL, a) * F;
  float wrap = clamp((dot(n, L) + 0.3) / 1.3, 0.0, 1.0);
  col += (diffuseColor * (1.0 - F) / PI * wrap + spec * NoL) * radiance;
  vec3 sh = normalize(L + n * 0.1);
  float scatter = pow(clamp(dot(v, -sh), 0.0, 1.0), 2.0) * 10.0 + 0.04;
  col += scatter * albedo * radiance * 0.03 * uExtra.x;
  float alpha = 1.0;
  if (uExtra.y > 0.5) {
    float rim = pow(1.0 - NoV, 2.5);
    col += albedo * (studio(-R, 1.0) * 0.35 + 0.06) * (1.0 - rim);
    col += radiance * albedo * pow(max(dot(-v, L), 0.0), 3.0) * 0.08;
    alpha = mix(0.5, 0.96, rim);
  }
  if (coat > 0.0) {
    float Fc = 0.04 + 0.96 * pow(1.0 - NoV, 5.0);
    float ca = max(coatRough * coatRough, 0.03);
    vec3 coatEnv = studio(R, coatRough) * Fc;
    float coatSpec = ggx(NoH, ca) * smith(NoV, NoL, ca) * (0.04 + 0.96 * pow(1.0 - VoH, 5.0)) * NoL;
    col = col * (1.0 - Fc * coat) + (coatEnv * specAo + radiance * coatSpec) * coat;
    alpha = mix(alpha, 1.0, Fc * coat);
  }
  if (lamp) col += uLight * 0.0025 * (0.4 + 0.6 * albedo);
  col = aces(col * uExposure);
  col = pow(col, vec3(1.0 / 2.2));
  col += (fract(sin(dot(gl_FragCoord.xy, vec2(12.9898, 78.233))) * 43758.5453) - 0.5) / 255.0;
  float a2 = alpha * cover;
  outColor = vec4(col * a2, a2);
}`,O=(p,T,H)=>Math.min(H,Math.max(T,p)),je=(p,T,H)=>{const b=p.createShader(T);return b?(p.shaderSource(b,H),p.compileShader(b),p.getShaderParameter(b,p.COMPILE_STATUS)?b:(p.deleteShader(b),null)):null},Ro=p=>{const T=je(p,p.VERTEX_SHADER,Ao),H=je(p,p.FRAGMENT_SHADER,bo),b=p.createProgram();if(!T||!H||!b)return null;if(p.attachShader(b,T),p.attachShader(b,H),p.linkProgram(b),p.deleteShader(T),p.deleteShader(H),!p.getProgramParameter(b,p.LINK_STATUS))return p.deleteProgram(b),null;const st={},re=p.getProgramParameter(b,p.ACTIVE_UNIFORMS);for(let It=0;It<re;It++){const Nt=p.getActiveUniform(b,It);Nt&&(st[Nt.name]=p.getUniformLocation(b,Nt.name))}return{program:b,uniforms:st}},qe=p=>{let T;if(typeof p=="number")T=[(p>>16&255)/255,(p>>8&255)/255,(p&255)/255];else{let H=String(p||"#ffffff").replace("#","").trim();(H.length===3||H.length===4)&&(H=H.slice(0,3).split("").map(st=>st+st).join(""));const b=parseInt(H.slice(0,6),16);T=Number.isNaN(b)?[1,1,1]:[(b>>16&255)/255,(b>>8&255)/255,(b&255)/255]}return T.map(H=>Math.pow(H,2.2))},So=({count:p=200,colors:T=["#ffffff"],material:H="satin",minSize:b=.5,maxSize:st=1,gravity:re=.5,friction:It=.9975,wallBounce:Nt=.95,bounce:Oe=.85,depth:We=2,drift:Ze=0,followCursor:Ge=!0,cursorSize:$e=1,grab:Ke=!0,clickEffect:Qe="burst",lightColor:Je="#ffffff",lightIntensity:ce=1,exposure:to=1,shadows:eo=.6,intro:oo=!0,dpr:no,className:ao="",style:ro})=>{const ve=yt.useRef(null),pe=yt.useRef(null),se=yt.useRef(null),we=yt.useRef(0),ye={count:Math.round(O(p,1,4e3)),colors:Array.isArray(T)&&T.length?T:["#ffffff"],material:Xe[H]?H:"satin",minSize:Math.max(.05,Math.min(b,st)),maxSize:Math.max(.05,Math.max(b,st)),gravity:re,friction:O(It,.5,1),wallBounce:O(Nt,0,1),bounce:O(Oe,0,1),depth:Math.max(0,We),drift:Math.max(0,Ze),followCursor:Ge,cursorSize:Math.max(0,$e),grab:Ke,clickEffect:Qe,lightColor:Je,lightIntensity:ce>20?ce/200:Math.max(0,ce),exposure:Math.max(0,to),shadows:O(eo,0,1),intro:oo,dpr:no},it=yt.useRef(ye);return it.current=ye,yt.useEffect(()=>{window.clearTimeout(we.current);const mt=ve.current,xt=pe.current,c=xt?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!0,stencil:!1,powerPreference:"high-performance"});if(!mt||!xt||!c)return;const Ut=Ro(c);if(!Ut)return;const ot=Ut.uniforms,Dt=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,f={width:1,height:1,ratio:1,halfW:9,halfH:9,fit:1,tan:Math.tan(Ue*Math.PI/360)},vt=new Float32Array(16),ie=c.createVertexArray();c.bindVertexArray(ie);const Me=c.createBuffer();c.bindBuffer(c.ARRAY_BUFFER,Me),c.bufferData(c.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),c.STATIC_DRAW),c.enableVertexAttribArray(0),c.vertexAttribPointer(0,2,c.FLOAT,!1,0,0);const Xt=c.createBuffer();c.bindBuffer(c.ARRAY_BUFFER,Xt);for(let t=0;t<3;t++)c.enableVertexAttribArray(1+t),c.vertexAttribPointer(1+t,4,c.FLOAT,!1,Yt*4,t*16),c.vertexAttribDivisor(1+t,1);c.bindVertexArray(null);let le=0,R=0,L=new Float32Array(0),S=new Float32Array(0),E=new Float32Array(0),y=new Float32Array(0),M=new Float32Array(0),z=new Float32Array(0),V=new Float32Array(0),At=new Float32Array(0),Vt=new Float32Array(0),jt=new Float32Array(0),X=new Float32Array(0),lt=new Float32Array(0),Bt=new Uint16Array(0),nt=new Uint8Array(0),qt=new Int32Array(0),fe=new Int32Array(0),at=new Int32Array(1),g=new Float32Array(Yt),ft=new Int32Array(2),he=new Int32Array(2),Ot=[],ge="",Ae="";const co=t=>{const o=(e,s=1)=>{const u=new Float32Array(t*s);return u.set(e.subarray(0,Math.min(e.length,u.length))),u},a=e=>{const s=new Uint8Array(t);return s.set(e.subarray(0,Math.min(e.length,s.length))),s};L=o(L),S=o(S),E=o(E),y=o(y),M=o(M),z=o(z),V=o(V),At=o(At),Vt=o(Vt),jt=o(jt),X=o(X,4),lt=o(lt,3);const n=new Uint16Array(t);n.set(Bt.subarray(0,Math.min(Bt.length,t))),Bt=n,nt=a(nt),qt=new Int32Array(t),fe=new Int32Array(t),at=new Int32Array(t+1),g=new Float32Array((t+1)*Yt),le=t,c.bindBuffer(c.ARRAY_BUFFER,Xt),c.bufferData(c.ARRAY_BUFFER,g.byteLength,c.DYNAMIC_DRAW)},C={inside:!1,down:!1,downX:0,downY:0,downAt:0,moved:!1},d={x:0,y:0,z:0,r:0,tx:0,ty:0,vx:0,vy:0},N={x:0,y:5,z:6,flash:0},m={index:-1,ox:0,oy:0,tx:0,ty:0,vx:0,vy:0};let Wt=0,Ht=0,_t=0,Zt=0,Gt=!0,$t=0;const so=(t,o,a)=>{const n=V[t],e=Math.max(o.depth-n,0);if(nt[t]=1,a&&o.gravity>.05)L[t]=(Math.random()*2-1)*Math.max(f.halfW-n,.01),S[t]=f.halfH+n+Math.random()*f.halfH*2.2,E[t]=(Math.random()*2-1)*e,y[t]=(Math.random()-.5)*2,M[t]=-(4+Math.random()*5),z[t]=0,nt[t]=0;else if(a){const s=(Math.random()*2-1)*Math.max(f.halfW-n,.01),u=(Math.random()*2-1)*Math.max(f.halfH-n,.01),h=(Math.random()*2-1)*e;L[t]=(Math.random()*2-1)*.6,S[t]=(Math.random()*2-1)*.6,E[t]=(Math.random()*2-1)*Math.min(e,.3),y[t]=(s-L[t])*2.2,M[t]=(u-S[t])*2.2,z[t]=(h-E[t])*2.2,Ht=1}else L[t]=(Math.random()*2-1)*Math.max(f.halfW-n,.01),S[t]=(Math.random()*2-1)*Math.max(f.halfH-n,.01),E[t]=(Math.random()*2-1)*e,y[t]=0,M[t]=0,z[t]=0},io=t=>{for(let o=0;o<R;o++)V[o]=(t.minSize+Vt[o]*(t.maxSize-t.minSize))*f.fit,At[o]=1/(V[o]*V[o]*V[o])},lo=t=>{Ot=t.colors.map(qe),ge=t.colors.join("|")},be=(t,o)=>{const a=`${t.minSize}:${t.maxSize}:${f.fit}`;if(t.count!==R){t.count>le&&co(Math.max(t.count,Math.ceil(le*1.5)));const n=R;R=t.count;for(let e=n;e<R;e++)Vt[e]=Math.random(),Bt[e]=e,jt[e]=Math.random()*Math.PI*2,V[e]=(t.minSize+Vt[e]*(t.maxSize-t.minSize))*f.fit,At[e]=1/(V[e]*V[e]*V[e]),so(e,t,(o?t.intro:!0)&&!Dt);for(let e=0;e<=R;e++)at[e]=e}a!==Ae&&(Ae=a,io(t)),t.colors.join("|")!==ge&&lo(t)};let ht=0,W=0,bt=new Int32Array(0),Rt=new Float32Array(0),Kt=new Float64Array(0),Qt=new Float32Array(0);const F={scale:1,x0:0,y0:0,z0:0,nx:1,ny:1,nz:1},fo=(t,o)=>{F.scale=1/t,F.x0=-f.halfW-t,F.y0=-f.halfH-t,F.z0=-Math.max(o.depth,o.maxSize)-t,F.nx=Math.max(1,Math.ceil((f.halfW*2+t*2)*F.scale)+1),F.ny=Math.max(1,Math.ceil((f.halfH*2+t*2)*F.scale)+1),F.nz=Math.max(1,Math.ceil((Math.max(o.depth,o.maxSize)*2+t*2)*F.scale)+1);const a=F.nx*F.ny*F.nz;ft.length<a+1&&(ft=new Int32Array(a+1),he=new Int32Array(a+1)),ft.fill(0,0,a+1);for(let n=0;n<R;n++){const e=O(Math.floor((L[n]-F.x0)*F.scale),0,F.nx-1),s=O(Math.floor((S[n]-F.y0)*F.scale),0,F.ny-1),h=(O(Math.floor((E[n]-F.z0)*F.scale),0,F.nz-1)*F.ny+s)*F.nx+e;qt[n]=h,ft[h+1]++}for(let n=1;n<=a;n++)ft[n]+=ft[n-1];he.set(ft.subarray(0,a+1));for(let n=0;n<R;n++)fe[he[qt[n]]++]=n},zt=(t,o,a,n,e,s,u,h)=>{if(o>=u||W>=ht)return;const r=y[t]*a+M[t]*n+z[t]*e,l=W,w=Math.fround(o);bt[l*2]=t,bt[l*2+1]=-2,Rt[l*3]=a,Rt[l*3+1]=n,Rt[l*3+2]=e,Kt[l]=w>0?-w/h:Math.fround(r<-1.5?-s*r:0),Qt[l]=0,W++},ho=(t,o,a,n)=>{const e=m.index,{nx:s,ny:u,nz:h}=F,r=L,l=S,w=E,P=y,k=M,U=z,v=V,i=X,A=qt,I=ft,j=fe,Y=bt,Z=Rt,G=Kt,$=Qt,J=ht,K=t.bounce;W=0;for(let x=0;x<R;x++){const tt=A[x],_=tt%s,rt=Math.floor(tt/s)%u,ct=Math.floor(tt/(s*u)),Q=r[x],te=l[x],ee=w[x],me=v[x],Mo=_>0?_-1:_,go=_<s-1?_+2:_+1;for(let q=ct>0?-1:0;q<=(ct<h-1?1:0);q++)for(let et=rt>0?-1:0;et<=(rt<u-1?1:0);et++){const Ft=((ct+q)*u+rt+et)*s,Tt=I[Ft+go];for(let pt=I[Ft+Mo];pt<Tt;pt++){const B=j[pt];if(B<=x)continue;const St=r[B]-Q,Et=l[B]-te,Lt=w[B]-ee,Pt=St*St+Et*Et+Lt*Lt,D=me+v[B],kt=Math.max(D+n,a?D*1.4:0);if(Pt>=kt*kt||Pt<1e-12)continue;const Ct=Math.sqrt(Pt),oe=St/Ct,ne=Et/Ct,ae=Lt/Ct;if(a){const ut=O(1-(Ct-D)/(D*.4),0,1);i[x*4]+=oe*ut,i[x*4+1]+=ne*ut,i[x*4+2]+=ae*ut,i[x*4+3]+=ut,i[B*4]-=oe*ut,i[B*4+1]-=ne*ut,i[B*4+2]-=ae*ut,i[B*4+3]+=ut}if(Ct>=D+n||W>=J||x===e&&B===e)continue;const Te=(P[B]-P[x])*oe+(k[B]-k[x])*ne+(U[B]-U[x])*ae,wt=W,ke=Math.fround(Ct-D);Y[wt*2]=x,Y[wt*2+1]=B,Z[wt*3]=oe,Z[wt*3+1]=ne,Z[wt*3+2]=ae,G[wt]=ke>0?-ke/o:Math.fround(Te<-1.5?-K*Te:0),$[wt]=0,W++}}if(x!==e){const q=me,et=Math.max(t.depth-q,0);zt(x,Q+f.halfW-q,1,0,0,t.wallBounce,n,o),zt(x,f.halfW-q-Q,-1,0,0,t.wallBounce,n,o),zt(x,te+f.halfH-q,0,1,0,t.wallBounce,n,o),nt[x]&&zt(x,f.halfH-q-te,0,-1,0,t.wallBounce,n,o),zt(x,ee+et,0,0,1,t.wallBounce,n,o),zt(x,et-ee,0,0,-1,t.wallBounce,n,o)}if(d.r>.01&&x!==e&&W<J){const q=Q-d.x,et=te-d.y,Ft=ee-d.z,Tt=me+d.r,pt=q*q+et*et+Ft*Ft;if(pt<(Tt+n)*(Tt+n)&&pt>1e-12){const B=Math.sqrt(pt),St=q/B,Et=et/B,Lt=Ft/B,Pt=(P[x]-d.vx)*St+(k[x]-d.vy)*Et+U[x]*Lt,D=W,kt=Math.fround(B-Tt);Y[D*2]=x,Y[D*2+1]=-1,Z[D*3]=St,Z[D*3+1]=Et,Z[D*3+2]=Lt,G[D]=kt>0?-kt/o:Math.fround(Pt<-1.5?-K*Pt:0),$[D]=0,W++}}}},uo=()=>{const t=m.index,o=R>800?5:8,a=y,n=M,e=z,s=At,u=bt,h=Rt,r=Kt,l=Qt,w=W,P=d.vx,k=d.vy;for(let U=0;U<o;U++)for(let v=0;v<w;v++){const i=u[v*2],A=u[v*2+1],I=h[v*3],j=h[v*3+1],Y=h[v*3+2],Z=r[v],G=l[v];if(A<0){const rt=A===-1?(a[i]-P)*I+(n[i]-k)*j+e[i]*Y:a[i]*I+n[i]*j+e[i]*Y,ct=Math.max(G+Z-rt,0),Q=ct-G;l[v]=ct,a[i]+=Q*I,n[i]+=Q*j,e[i]+=Q*Y;continue}const $=i===t?0:s[i],J=A===t?0:s[A],K=$+J;if(K<=0)continue;const x=(a[A]-a[i])*I+(n[A]-n[i])*j+(e[A]-e[i])*Y,tt=Math.max(G+(Z-x)/K,0),_=tt-G;l[v]=tt,a[i]-=_*$*I,n[i]-=_*$*j,e[i]-=_*$*Y,a[A]+=_*J*I,n[A]+=_*J*j,e[A]+=_*J*Y}},mo=()=>{const t=m.index,o=L,a=S,n=E,e=V,s=At,u=bt,h=W,r=d.x,l=d.y,w=d.z,P=d.r;for(let k=0;k<2;k++)for(let U=0;U<h;U++){const v=u[U*2],i=u[U*2+1];if(i===-2)continue;if(i<0){const x=o[v]-r,tt=a[v]-l,_=n[v]-w,rt=Math.sqrt(x*x+tt*tt+_*_),ct=e[v]+P-rt-De;if(ct<=0||rt<1e-6)continue;const Q=ct*.5/rt;o[v]+=x*Q,a[v]+=tt*Q,n[v]+=_*Q;continue}const A=o[i]-o[v],I=a[i]-a[v],j=n[i]-n[v],Y=Math.sqrt(A*A+I*I+j*j),Z=e[v]+e[i]-Y-De;if(Z<=0||Y<1e-6)continue;const G=v===t?0:s[v],$=i===t?0:s[i],J=G+$;if(J<=0)continue;const K=Z*.3/(Y*J);o[v]-=A*K*G,a[v]-=I*K*G,n[v]-=j*K*G,o[i]+=A*K*$,a[i]+=I*K*$,n[i]+=j*K*$}},xo=t=>{const o=f.halfW,a=f.halfH,n=t.wallBounce;for(let e=0;e<R;e++){const s=V[e];L[e]<-o+s?(L[e]=-o+s,y[e]<0&&(y[e]=y[e]<-1.5?-y[e]*n:0)):L[e]>o-s&&(L[e]=o-s,y[e]>0&&(y[e]=y[e]>1.5?-y[e]*n:0)),S[e]<-a+s?(S[e]=-a+s,M[e]<0&&(M[e]=M[e]<-1.5?-M[e]*n:0),y[e]*=.995,z[e]*=.995):nt[e]&&S[e]>a-s&&(S[e]=a-s,M[e]>0&&(M[e]=M[e]>1.5?-M[e]*n:0)),!nt[e]&&S[e]<a-s&&(nt[e]=1);const u=Math.max(t.depth-s,0);E[e]<-u?(E[e]=-u,z[e]<0&&(z[e]=z[e]<-1.5?-z[e]*n:0)):E[e]>u&&(E[e]=u,z[e]>0&&(z[e]=z[e]>1.5?-z[e]*n:0))}},vo=(t,o,a)=>{const n=t.gravity*45,e=Math.pow(t.friction,o*60)*(Ht>0?Math.exp(-2.2*o):1),s=Dt?0:t.drift*2.2,u=t.maxSize*f.fit,h=u*.3;ht<R*12&&(ht=R*12,bt=new Int32Array(ht*2),Rt=new Float32Array(ht*3),Kt=new Float64Array(ht),Qt=new Float32Array(ht));for(let r=0;r<R;r++){if(r===m.index){const w=1-Math.exp(-o/.02);y[r]=(m.tx-L[r])*w/o,M[r]=(m.ty-S[r])*w/o,z[r]=0;continue}if(M[r]-=n*o,s){const w=jt[r];y[r]+=Math.sin(Wt*.63+w)*s*o,M[r]+=Math.cos(Wt*.47+w*1.7)*s*o,z[r]+=Math.sin(Wt*.41+w*2.3)*s*o*.5}y[r]*=e,M[r]*=e,z[r]*=e;const l=y[r]*y[r]+M[r]*M[r]+z[r]*z[r];if(l>gt*gt){const w=gt/Math.sqrt(l);y[r]*=w,M[r]*=w,z[r]*=w}}fo(u*(a?2.8:2.3),t),a&&X.fill(0,0,R*4),ho(t,o,a,h),uo();for(let r=0;r<R;r++)L[r]+=y[r]*o,S[r]+=M[r]*o,E[r]+=z[r]*o;if(mo(),xo(t),a)for(let r=0;r<R;r++){const l=S[r]-V[r]+f.halfH,w=V[r]*.5;if(l>=w)continue;const P=1-Math.max(l,0)/w;X[r*4+1]-=P,X[r*4+3]+=P}if(m.index>=0){const r=m.index;m.vx+=(y[r]-m.vx)*(1-Math.exp(-o/.05)),m.vy+=(M[r]-m.vy)*(1-Math.exp(-o/.05))}},Re=(t,o)=>{const a=mt.getBoundingClientRect(),n=(t-a.left)/Math.max(a.width,1)*2-1,e=1-(o-a.top)/Math.max(a.height,1)*2;return[n*f.tan*(f.width/f.height),e*f.tan,-1]},Jt=(t,o)=>{const a=(o-Mt)/t[2];return[t[0]*a,t[1]*a]},po=t=>{const o=Math.hypot(t[0],t[1],t[2]),a=t[0]/o,n=t[1]/o,e=t[2]/o;let s=-1,u=1/0;for(let h=0;h<R;h++){const r=-L[h],l=-S[h],w=Mt-E[h],P=r*a+l*n+w*e,k=V[h]*1.15,U=r*r+l*l+w*w-k*k,v=P*P-U;if(v<0)continue;const i=-P-Math.sqrt(v);i>0&&i<u&&(u=i,s=h)}return s},wo=(t,o)=>{const a=it.current,n=f.halfH*.7;for(let e=0;e<R;e++){const s=L[e]-t,u=S[e]-o,h=E[e],r=Math.hypot(s,u,h);if(r>=n||r<1e-4)continue;const l=Math.pow(1-r/n,2)*26*(1+.6/(V[e]+.4));y[e]+=s/r*l,M[e]+=u/r*l+l*.25,z[e]+=h/r*l*.5}N.x=t,N.y=o,N.z=Math.max(a.depth,1)+1.5,N.flash=1};let ze=it.current.dpr;const de=()=>{const t=it.current;ze=t.dpr,f.width=Math.max(1,mt.clientWidth),f.height=Math.max(1,mt.clientHeight),f.ratio=Math.min(t.dpr||window.devicePixelRatio||1,2),xt.width=Math.max(1,Math.round(f.width*f.ratio)),xt.height=Math.max(1,Math.round(f.height*f.ratio));const o=f.width/f.height,a=Math.tan(Ue*Math.PI/360);f.tan=o>xe?a*xe/o:a,f.halfH=f.tan*Mt,f.halfW=f.halfH*o,f.fit=O(Math.sqrt(f.halfW*f.halfH/(a*a*Mt*Mt*xe)),.4,1);const n=1/f.tan,e=1,s=80;vt.fill(0),vt[0]=n/o,vt[5]=n,vt[10]=(s+e)/(e-s),vt[11]=-1,vt[14]=2*s*e/(e-s),R||be(t,!0),Fe(),dt()},Fe=()=>{const t=it.current,o=Xe[t.material];let a=0;const n=R+1;for(let u=1;u<n;u++){const h=at[u],r=h===R?d.z:E[h];let l=u-1;for(;l>=0&&(at[l]===R?d.z:E[at[l]])>r;)at[l+1]=at[l],l--;at[l+1]=h}for(let u=0;u<n;u++){const h=at[u],r=a*Yt;if(h===R){if(d.r<.01||!t.followCursor)continue;const l=Ot[0]||[1,1,1];g[r]=d.x,g[r+1]=d.y,g[r+2]=d.z,g[r+3]=d.r,g[r+4]=l[0],g[r+5]=l[1],g[r+6]=l[2],g[r+7]=1,g[r+8]=0,g[r+9]=0,g[r+10]=0,g[r+11]=0}else{const l=Ot[Bt[h]%Ot.length];g[r]=L[h],g[r+1]=S[h],g[r+2]=E[h],g[r+3]=V[h],g[r+4]=l[0],g[r+5]=l[1],g[r+6]=l[2],g[r+7]=0;const w=X[h*4+3],P=Math.hypot(X[h*4],X[h*4+1],X[h*4+2])||1;g[r+8]=X[h*4]/P,g[r+9]=X[h*4+1]/P,g[r+10]=X[h*4+2]/P,g[r+11]=Math.min(w*.55,1)}a++}if(c.viewport(0,0,xt.width,xt.height),c.clearColor(0,0,0,0),c.clearDepth(1),c.clear(c.COLOR_BUFFER_BIT|c.DEPTH_BUFFER_BIT),!a)return;c.enable(c.DEPTH_TEST),c.depthFunc(c.LEQUAL),c.enable(c.BLEND),c.blendFunc(c.ONE,c.ONE_MINUS_SRC_ALPHA),c.useProgram(Ut.program),c.uniformMatrix4fv(ot.uProj,!1,vt),c.uniform1f(ot.uCameraZ,Mt),c.uniform1f(ot.uPixel,2*f.tan/xt.height);const e=qe(t.lightColor),s=t.lightIntensity*60*(1+N.flash*3);c.uniform3f(ot.uLight,e[0]*s,e[1]*s,e[2]*s),c.uniform3f(ot.uLightPos,N.x,N.y,N.z-Mt),c.uniform1f(ot.uExposure,t.exposure),c.uniform1f(ot.uShadow,t.shadows),c.uniform4f(ot.uSurface,o.roughness,o.metalness,o.coat,o.coatRoughness),c.uniform2f(ot.uExtra,o.scatter,o.frost),c.bindBuffer(c.ARRAY_BUFFER,Xt),c.bufferSubData(c.ARRAY_BUFFER,0,g,0,a*Yt),c.bindVertexArray(ie),c.drawArraysInstanced(c.TRIANGLE_STRIP,0,4,a),c.bindVertexArray(null)},Se=t=>{if(_t=0,!Gt||document.hidden)return;const o=it.current;o.dpr!==ze&&de();const a=Zt?O((t-Zt)/1e3,0,1/20):1/60;Zt=t,Wt+=a,Ht=Math.max(0,Ht-a),be(o,!1);const n=o.followCursor&&C.inside&&m.index<0?o.cursorSize*f.fit:0;d.r+=(n-d.r)*(1-Math.exp(-a/.12));const e=1-Math.exp(-a/.06),s=d.x,u=d.y;d.x+=(d.tx-d.x)*e,d.y+=(d.ty-d.y)*e,d.vx=O((d.x-s)/Math.max(a,.001),-gt,gt),d.vy=O((d.y-u)/Math.max(a,.001),-gt,gt);const h=0,r=f.halfH*.75,l=o.depth+4,w=C.inside?[d.x,d.y,o.followCursor?d.z:1.5]:N.flash>.05?[N.x,N.y,N.z]:[h,r,l],P=1-Math.exp(-a/.08);if(N.x+=(w[0]-N.x)*P,N.y+=(w[1]-N.y)*P,N.z+=(w[2]-N.z)*P,N.flash*=Math.exp(-a/.3),a>1e-4){const i=Math.min(6,Math.max(1,Math.ceil(a/.005555555555555556))),A=a/i;for(let I=0;I<i;I++)vo(o,A,I===i-1)}Fe();let k=0;for(let i=0;i<R;i++){const A=i*3,I=Math.abs(L[i]-lt[A])+Math.abs(S[i]-lt[A+1])+Math.abs(E[i]-lt[A+2]);I>k&&(k=I),lt[A]=L[i],lt[A+1]=S[i],lt[A+2]=E[i]}$t=k/Math.max(a,.001)>.6||C.inside||m.index>=0||N.flash>.01||Ht>0||d.r>.01||o.drift>0&&!Dt?0:$t+a,$t<.8&&(_t=requestAnimationFrame(Se))};function dt(){$t=0,!_t&&Gt&&!document.hidden&&(Zt=0,_t=requestAnimationFrame(Se))}const ue=t=>{const o=mt.getBoundingClientRect(),a=t.clientX-o.left,n=t.clientY-o.top;return a>=0&&n>=0&&a<=o.width&&n<=o.height},Ee=t=>{const o=Re(t.clientX,t.clientY),[a,n]=Jt(o,d.z);if(d.tx=a,d.ty=n,m.index>=0){const[e,s]=Jt(o,E[m.index]);m.tx=e-m.ox,m.ty=s-m.oy}return o},Le=t=>{const o=C.inside;C.inside=ue(t)||m.index>=0,C.inside&&(Ee(t),o||(d.x=d.tx,d.y=d.ty),C.down&&Math.hypot(t.clientX-C.downX,t.clientY-C.downY)>6&&(C.moved=!0)),(C.inside||o)&&dt()},yo=t=>t instanceof Element&&t.closest('a, button, input, textarea, select, label, [role="button"]'),Pe=t=>{if(t.button!==0||!ue(t)||yo(t.target))return;const o=it.current;C.down=!0,C.moved=!1,C.downX=t.clientX,C.downY=t.clientY,C.downAt=performance.now();const a=Ee(t);if(o.grab){const n=po(a);if(n>=0){const[e,s]=Jt(a,E[n]);m.index=n,m.ox=e-L[n],m.oy=s-S[n],m.tx=L[n],m.ty=S[n],m.vx=0,m.vy=0,t.pointerType==="mouse"&&t.preventDefault()}}dt()},Ce=t=>{const o=it.current;if(m.index>=0){const a=m.index,n=Math.hypot(m.vx,m.vy),e=n>22?22/n:1;y[a]=m.vx*e,M[a]=m.vy*e,m.index=-1,nt[a]=1}else if(t&&C.down&&!C.moved&&performance.now()-C.downAt<400&&o.clickEffect==="burst"&&!Dt&&ue(t)){const[a,n]=Jt(Re(t.clientX,t.clientY),0);wo(a,n)}C.down=!1,dt()},Ie=t=>Ce(t),Ne=()=>Ce(null),Ve=()=>{C.inside=m.index>=0,dt()},Be=()=>dt(),He=new ResizeObserver(de);He.observe(mt);const _e=new IntersectionObserver(t=>{Gt=t.some(o=>o.isIntersecting),Gt&&dt()});return _e.observe(mt),window.addEventListener("pointermove",Le,{passive:!0}),window.addEventListener("pointerdown",Pe),window.addEventListener("pointerup",Ie,{passive:!0}),window.addEventListener("pointercancel",Ne,{passive:!0}),document.documentElement.addEventListener("pointerleave",Ve),document.addEventListener("visibilitychange",Be),de(),se.current=dt,()=>{cancelAnimationFrame(_t),se.current=null,He.disconnect(),_e.disconnect(),window.removeEventListener("pointermove",Le),window.removeEventListener("pointerdown",Pe),window.removeEventListener("pointerup",Ie),window.removeEventListener("pointercancel",Ne),document.documentElement.removeEventListener("pointerleave",Ve),document.removeEventListener("visibilitychange",Be),c.deleteBuffer(Me),c.deleteBuffer(Xt),c.deleteVertexArray(ie),c.deleteProgram(Ut.program),we.current=window.setTimeout(()=>c.getExtension("WEBGL_lose_context")?.loseContext(),0)}},[]),yt.useEffect(()=>{se.current?.()}),Ye.jsx("div",{ref:ve,className:ao,style:{position:"relative",width:"100%",height:"100%",overflow:"hidden",...ro},children:Ye.jsx("canvas",{ref:pe,style:{display:"block",width:"100%",height:"100%"},"aria-hidden":"true"})})};export{So as default};
