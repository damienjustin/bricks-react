import{r as fe,j as ft}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Tt=`#version 300 es
in vec2 aPosition;
in vec2 aRest;
in vec4 aStrain;
in vec3 aDent;
uniform vec2 uViewport;
uniform vec2 uOffset;
out vec2 vRest;
out vec4 vStrain;
out vec3 vDent;
void main() {
  vRest = aRest;
  vStrain = aStrain;
  vDent = aDent;
  vec2 clip = (aPosition + uOffset) / uViewport * 2.0 - 1.0;
  gl_Position = vec4(clip.x, -clip.y, 0.0, 1.0);
}`,Rt=`#version 300 es
precision highp float;
in vec2 vRest;
in vec4 vStrain;
in vec3 vDent;
uniform sampler2D uField;
uniform vec3 uShadowColor;
uniform float uShadow;
uniform vec4 uParts[64];
uniform float uClock;

float arrival(float delay) {
  float t = max(uClock - delay, 0.0);
  float omega = 15.0;
  float zeta = 0.38;
  float damped = omega * sqrt(1.0 - zeta * zeta);
  return 1.0 - exp(-zeta * omega * t) * (cos(damped * t) + zeta * omega / damped * sin(damped * t));
}

float owner(vec2 rest) {
  ivec2 size = textureSize(uField, 0);
  ivec2 texel = clamp(ivec2(rest * vec2(size)), ivec2(0), size - 1);
  return floor(texelFetch(uField, texel, 0).w + 0.5);
}

vec3 settle(vec2 rest) {
  if (uClock > 9.0) return vec3(rest, 1.0);
  float id = owner(rest);
  if (id < 0.5 || id > 64.5) return vec3(rest, 1.0);
  vec4 part = uParts[int(id) - 1];
  float presence = arrival(part.z);
  float size = max(mix(0.5, 1.0, presence), 0.05);
  vec2 moved = part.xy + (rest - part.xy) / size;
  return vec3(moved, presence * step(abs(owner(moved) - id), 0.5));
}
out vec4 outColor;
void main() {
  vec3 arrived = settle(vRest);
  float shade = texture(uField, arrived.xy).z * uShadow * clamp(arrived.z, 0.0, 1.0) * (1.0 - 0.35 * clamp(vDent.x, 0.0, 1.0));
  outColor = vec4(uShadowColor * shade, shade);
}`,Ft=`#version 300 es
precision highp float;
in vec2 vRest;
in vec4 vStrain;
in vec3 vDent;
uniform sampler2D uField;
uniform sampler2D uSlope;
uniform sampler2D uPaint;
uniform vec3 uColor;
uniform float uPaintMix;
uniform float uMaterial;
uniform float uLight;
uniform float uInflate;
uniform mat3 uTurn;
uniform vec4 uParts[64];
uniform float uClock;
out vec4 outColor;

float arrival(float delay) {
  float t = max(uClock - delay, 0.0);
  float omega = 15.0;
  float zeta = 0.38;
  float damped = omega * sqrt(1.0 - zeta * zeta);
  return 1.0 - exp(-zeta * omega * t) * (cos(damped * t) + zeta * omega / damped * sin(damped * t));
}

float owner(vec2 rest) {
  ivec2 size = textureSize(uField, 0);
  ivec2 texel = clamp(ivec2(rest * vec2(size)), ivec2(0), size - 1);
  return floor(texelFetch(uField, texel, 0).w + 0.5);
}

vec3 settle(vec2 rest) {
  if (uClock > 9.0) return vec3(rest, 1.0);
  float id = owner(rest);
  if (id < 0.5 || id > 64.5) return vec3(rest, 1.0);
  vec4 part = uParts[int(id) - 1];
  float presence = arrival(part.z);
  float size = max(mix(0.5, 1.0, presence), 0.05);
  vec2 moved = part.xy + (rest - part.xy) / size;
  return vec3(moved, presence * step(abs(owner(moved) - id), 0.5));
}
vec4 cubic(float v) {
  vec4 n = vec4(1.0, 2.0, 3.0, 4.0) - v;
  vec4 s = n * n * n;
  float x = s.x;
  float y = s.y - 4.0 * s.x;
  float z = s.z - 4.0 * s.y + 6.0 * s.x;
  return vec4(x, y, z, 6.0 - x - y - z) / 6.0;
}

vec2 smoothSlope(vec2 uv) {
  vec2 size = vec2(textureSize(uSlope, 0));
  vec2 cell = uv * size - 0.5;
  vec2 f = fract(cell);
  cell -= f;
  vec4 xc = cubic(f.x);
  vec4 yc = cubic(f.y);
  vec4 corner = cell.xxyy + vec2(-0.5, 1.5).xyxy;
  vec4 sum = vec4(xc.xz + xc.yw, yc.xz + yc.yw);
  vec4 offset = (corner + vec4(xc.yw, yc.yw) / sum) / size.xxyy;
  vec2 a = texture(uSlope, offset.xz).xy;
  vec2 b = texture(uSlope, offset.yz).xy;
  vec2 c = texture(uSlope, offset.xw).xy;
  vec2 d = texture(uSlope, offset.yw).xy;
  float sx = sum.x / (sum.x + sum.y);
  float sy = sum.z / (sum.z + sum.w);
  return mix(mix(d, c, sx), mix(b, a, sx), sy);
}

float panel(vec3 r, vec3 center, vec2 size, float soft) {
  vec3 forward = normalize(center);
  vec3 side = normalize(cross(vec3(0.0, 1.0, 0.0), forward));
  vec3 lift = cross(forward, side);
  float facing = dot(r, forward);
  vec2 local = vec2(dot(r, side), dot(r, lift)) / max(facing, 0.1);
  vec2 q = abs(local) - size;
  float d = length(max(q, 0.0)) + min(max(q.x, q.y), 0.0);
  return smoothstep(soft, -soft, d) * smoothstep(0.05, 0.3, facing);
}

vec3 studio(vec3 r, float blur) {
  float y = r.y;
  vec3 skyLow = mix(vec3(0.92, 0.95, 1.0), vec3(1.0), uLight);
  vec3 skyHigh = mix(vec3(0.1, 0.11, 0.14), vec3(0.62, 0.64, 0.7), uLight);
  vec3 groundNear = mix(vec3(0.12, 0.11, 0.1), vec3(0.3, 0.29, 0.28), uLight);
  vec3 groundFar = mix(vec3(0.005), vec3(0.1), uLight);
  vec3 sky = mix(skyLow, skyHigh, smoothstep(0.0, 0.75, y));
  vec3 ground = mix(groundNear, groundFar, smoothstep(0.0, -0.4, y));
  float edge = 0.004 + blur;
  vec3 c = mix(ground, sky, smoothstep(-edge, edge, y));
  float glow = 0.035 + blur;
  c += vec3(2.2) * exp(-pow((y - 0.02) / glow, 2.0)) * (0.035 / glow);
  c += vec3(7.0) * panel(r, vec3(-0.55, 0.55, 0.62), vec2(0.36, 0.2), 0.025 + blur);
  c += vec3(4.5) * panel(r, vec3(0.9, 0.18, 0.4), vec2(0.045, 0.85), 0.01 + blur) * (0.045 / (0.045 + blur));
  c += vec3(3.2) * panel(r, vec3(-0.95, 0.1, 0.32), vec2(0.035, 0.7), 0.01 + blur) * (0.035 / (0.035 + blur));
  c += vec3(2.4) * panel(r, vec3(0.0, 0.92, 0.38), vec2(1.1, 0.045), 0.01 + blur) * (0.045 / (0.045 + blur));
  return c;
}

vec3 tone(vec3 x) {
  return clamp((x * (2.51 * x + 0.03)) / (x * (2.43 * x + 0.59) + 0.14), 0.0, 1.0);
}

void main() {
  vec3 arrived = settle(vRest);
  vec2 rest = arrived.xy;
  float presence = arrived.z;
  vec4 field = texture(uField, rest);
  float edge = field.y;
  float edgeWidth = max(fwidth(edge), 0.0001);
  if (edge < -3.0 * edgeWidth || presence <= 0.001) discard;
  float cover = clamp(edge / edgeWidth + 0.5, 0.0, 1.0);

  vec2 slope = smoothSlope(rest);
  mat2 strain = mat2(vStrain.xy, vStrain.zw);
  float area = max(determinant(strain), 0.2);
  float lift = uInflate * presence * inversesqrt(area);
  float keep = clamp(1.0 - vDent.x, 0.15, 1.6);
  vec2 restGradient = (slope * keep - field.x * vDent.yz) * lift;
  vec2 gradient = inverse(transpose(strain)) * restGradient;
  vec3 normal = normalize(vec3(-gradient.x, gradient.y, 1.0));
  float depth = field.x * keep * lift;

  vec3 turned = uTurn * normal;
  vec3 reflected = uTurn * reflect(vec3(0.0, 0.0, -1.0), normal);
  float footprint = length(fwidth(reflected));
  float facing = max(normal.z, 0.0);
  float fresnel = pow(1.0 - facing, 5.0);
  vec3 lightDir = normalize(vec3(-0.5, 0.62, 0.62));
  float wrap = max((dot(turned, lightDir) + 0.45) / 1.45, 0.0);
  float key = max(dot(turned, lightDir), 0.0);
  float occlusion = mix(0.55, 1.0, smoothstep(0.0, 12.0, depth));

  vec3 paint = texture(uPaint, rest).rgb;
  vec3 base = mix(uColor, paint, uPaintMix);
  vec3 color;
  if (uMaterial < 0.5) {
    vec3 env = studio(reflected, 0.04 + footprint * 0.6);
    float reflectance = 0.045 + 0.955 * fresnel;
    vec3 deep = base * base * 0.55;
    vec3 body = mix(deep, base * 1.08, wrap) * occlusion;
    body += base * pow(1.0 - facing, 2.0) * 0.18;
    color = body * (1.0 - reflectance) + tone(env * reflectance * 0.9);
  } else if (uMaterial < 1.5) {
    vec3 env = studio(reflected, footprint * 0.6);
    vec3 tint = mix(vec3(1.0), base, 0.6) * 0.92;
    vec3 reflectance = tint + (1.0 - tint) * fresnel;
    color = tone(env * reflectance * mix(0.55, 1.0, occlusion) * 1.1);
  } else if (uMaterial < 2.5) {
    vec3 env = studio(reflected, 0.03 + footprint * 0.6);
    float core = smoothstep(0.0, 1.0, facing);
    vec3 glow = mix(base * base * 0.35, min(base * 1.45 + 0.08, vec3(1.0)), core * core);
    vec3 body = glow * mix(0.7, 1.0, occlusion) + base * wrap * 0.18;
    float reflectance = 0.03 + 0.97 * fresnel;
    color = body * (1.0 - reflectance) + tone(env * reflectance * 0.85);
  } else {
    vec3 env = studio(reflected, 0.35 + footprint * 0.6);
    vec3 body = base * (0.3 + 0.7 * wrap) * mix(0.68, 1.0, occlusion);
    body += base * key * 0.12;
    color = body + tone(env * (0.012 + 0.18 * fresnel)) * 0.5;
  }
  float alpha = cover * smoothstep(0.0, 0.18, presence);
  outColor = vec4(color * alpha, alpha);
}`,St={balloon:0,chrome:1,jelly:2,clay:3},kt=720,Dt=5200,Ke=1/480,W=(v,h,_)=>Math.min(_,Math.max(h,v)),ut=(v,h,_)=>{const y=v.createShader(h);return y?(v.shaderSource(y,_),v.compileShader(y),v.getShaderParameter(y,v.COMPILE_STATUS)?y:(v.deleteShader(y),null)):null},dt=(v,h)=>{const _=ut(v,v.VERTEX_SHADER,Tt),y=ut(v,v.FRAGMENT_SHADER,h),x=v.createProgram();return!_||!y||!x?null:(v.attachShader(x,_),v.attachShader(x,y),v.bindAttribLocation(x,0,"aPosition"),v.bindAttribLocation(x,1,"aRest"),v.bindAttribLocation(x,2,"aStrain"),v.bindAttribLocation(x,3,"aDent"),v.linkProgram(x),v.deleteShader(_),v.deleteShader(y),v.getProgramParameter(x,v.LINK_STATUS)?x:(v.deleteProgram(x),null))},mt=(v,h,_)=>{const y={};for(const x of _)y[x]=v.getUniformLocation(h,x);return y},ht=(v,h,_,y,x)=>{let g=0;y[0]=0,x[0]=-1/0,x[1]=1/0;for(let w=1;w<h;w++){let X=(v[w]+w*w-(v[y[g]]+y[g]*y[g]))/(2*w-2*y[g]);for(;X<=x[g];)g--,X=(v[w]+w*w-(v[y[g]]+y[g]*y[g]))/(2*w-2*y[g]);g++,y[g]=w,x[g]=X,x[g+1]=1/0}g=0;for(let w=0;w<h;w++){for(;x[g+1]<w;)g++;_[w]=(w-y[g])*(w-y[g])+v[y[g]]}},xt=(v,h,_)=>{const y=Math.max(h,_),x=new Float64Array(y),g=new Float64Array(y),w=new Int32Array(y),X=new Float64Array(y+1);for(let L=0;L<h;L++){for(let A=0;A<_;A++)x[A]=v[A*h+L];ht(x,_,g,w,X);for(let A=0;A<_;A++)v[A*h+L]=g[A]}for(let L=0;L<_;L++){for(let A=0;A<h;A++)x[A]=v[L*h+A];ht(x,h,g,w,X);for(let A=0;A<h;A++)v[L*h+A]=Math.sqrt(g[A])}return v},_t=(v,h,_)=>{const x=new Float64Array(h*_),g=new Int32Array(h*_);for(let F=0;F<h;F++){let m=-1;for(let f=0;f<_;f++){const M=f*h+F;v[M]&&(m=f),g[M]=m,x[M]=m>=0?(f-m)*(f-m):1e20}m=-1;for(let f=_-1;f>=0;f--){const M=f*h+F;v[M]&&(m=f),m>=0&&(m-f)*(m-f)<x[M]&&(x[M]=(m-f)*(m-f),g[M]=m)}}const w=new Float32Array(h*_),X=new Float64Array(h),L=new Int32Array(h),A=new Float64Array(h+1);for(let F=0;F<_;F++){for(let f=0;f<h;f++)X[f]=x[F*h+f];let m=0;L[0]=0,A[0]=-1/0,A[1]=1/0;for(let f=1;f<h;f++){let M=(X[f]+f*f-(X[L[m]]+L[m]*L[m]))/(2*f-2*L[m]);for(;M<=A[m];)m--,M=(X[f]+f*f-(X[L[m]]+L[m]*L[m]))/(2*f-2*L[m]);m++,L[m]=f,A[m]=M,A[m+1]=1/0}m=0;for(let f=0;f<h;f++){for(;A[m+1]<f;)m++;const M=L[m],O=g[F*h+M];w[F*h+f]=O>=0?v[O*h+M]:0}}return w},Pt=(v,h,_)=>{const y=[{width:h,height:_,mask:v}];for(;Math.max(y[y.length-1].width,y[y.length-1].height)>48;){const g=y[y.length-1],w=Math.ceil(g.width/2),X=Math.ceil(g.height/2),L=new Float32Array(w*X);for(let A=0;A<X;A++)for(let F=0;F<w;F++){let m=0,f=0;for(let M=0;M<2;M++)for(let O=0;O<2;O++){const q=F*2+O,ie=A*2+M;q<g.width&&ie<g.height&&(m+=g.mask[ie*g.width+q],f++)}L[A*w+F]=m/f}y.push({width:w,height:X,mask:L})}let x=null;for(let g=y.length-1;g>=0;g--){const{width:w,height:X,mask:L}=y[g],A=new Float32Array(w*X);if(x){const f=y[g+1].width,M=y[g+1].height;for(let O=0;O<X;O++)for(let q=0;q<w;q++){const ie=W((q+.5)/2-.5,0,f-1),ve=W((O+.5)/2-.5,0,M-1),ue=Math.floor(ie),de=Math.floor(ve),Re=Math.min(f-1,ue+1),Fe=Math.min(M-1,de+1),me=ie-ue,pe=ve-de,ne=x[de*f+ue]*(1-me)+x[de*f+Re]*me,Z=x[Fe*f+ue]*(1-me)+x[Fe*f+Re]*me;A[O*w+q]=ne*(1-pe)+Z*pe}}const F=4**g,m=g===y.length-1?300:60;for(let f=0;f<m;f++)for(let M=0;M<X;M++)for(let O=0;O<w;O++){const q=M*w+O;if(L[q]<.5){A[q]=0;continue}const ie=O>0?A[q-1]:0,ve=O<w-1?A[q+1]:0,ue=M>0?A[q-w]:0,de=M<X-1?A[q+w]:0;A[q]+=((ie+ve+ue+de+F)*.25-A[q])*1.85}x=A}return x},Je=(v,h,_,y)=>{const x=Math.max(1,Math.round(y)),g=x/2.5,w=[];let X=0;for(let F=-x;F<=x;F++){const m=Math.exp(-(F*F)/(2*g*g));w.push(m),X+=m}for(let F=0;F<w.length;F++)w[F]/=X;const L=new Float32Array(h*_),A=new Float32Array(h*_);for(let F=0;F<_;F++)for(let m=0;m<h;m++){let f=0;for(let M=-x;M<=x;M++)f+=v[F*h+W(m+M,0,h-1)]*w[M+x];L[F*h+m]=f}for(let F=0;F<_;F++)for(let m=0;m<h;m++){let f=0;for(let M=-x;M<=x;M++)f+=L[W(F+M,0,_-1)*h+m]*w[M+x];A[F*h+m]=f}return A},It=({text:v="Squish",src:h="",fontFamily:_="system-ui, sans-serif",fontWeight:y=900,color:x="#3b5bff",imageColors:g=!0,material:w="balloon",inflate:X=1,stiffness:L=.5,wobble:A=.6,grabRadius:F=70,stretch:m=.5,press:f=.5,shadow:M=.5,intro:O=!0,theme:q="dark",dpr:ie,className:ve="",style:ue,...de})=>{const Re=fe.useRef(null),Fe=fe.useRef(null),me=fe.useRef(null),pe=fe.useRef(null),ne={text:String(v),src:String(h||""),fontFamily:String(_),fontWeight:y,color:String(x),imageColors:g,material:St[w]??0,inflate:W(X,.1,3),stiffness:W(L,0,1),wobble:W(A,0,1),grabRadius:W(F,10,400),stretch:W(m,0,1),press:W(f,0,1),shadow:W(M,0,1),intro:O,light:q==="light",dpr:ie},Z=fe.useRef(ne);Z.current=ne;const _e=`${ne.text}|${ne.src}|${ne.fontFamily}|${ne.fontWeight}`,Qe=fe.useRef(_e);return fe.useEffect(()=>{const ee=Re.current,ge=Fe.current,e=ge?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!ee||!ge||!e)return;const Pe=dt(e,Ft),Le=dt(e,Rt);if(!Pe||!Le)return;const j=mt(e,Pe,["uViewport","uOffset","uField","uPaint","uSlope","uColor","uPaintMix","uMaterial","uLight","uInflate","uTurn","uClock","uParts"]),he=mt(e,Le,["uViewport","uOffset","uField","uShadowColor","uShadow","uClock","uParts"]),ze=e.createTexture(),Ie=e.createTexture(),Ue=e.createTexture();for(const r of[ze,Ie,Ue])e.bindTexture(e.TEXTURE_2D,r),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,1,1,0,e.RGBA,e.UNSIGNED_BYTE,new Uint8Array(4));const Ce=e.createVertexArray(),Ye=e.createBuffer(),Ne=e.createBuffer(),Oe=e.createBuffer();e.bindVertexArray(Ce),e.bindBuffer(e.ARRAY_BUFFER,Ye),e.enableVertexAttribArray(1),e.vertexAttribPointer(1,2,e.FLOAT,!1,0,0),e.bindBuffer(e.ARRAY_BUFFER,Ne),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,36,0),e.enableVertexAttribArray(2),e.vertexAttribPointer(2,4,e.FLOAT,!1,36,8),e.enableVertexAttribArray(3),e.vertexAttribPointer(3,3,e.FLOAT,!1,36,24),e.bindBuffer(e.ELEMENT_ARRAY_BUFFER,Oe),e.bindVertexArray(null);const Se=document.createElement("canvas").getContext("2d",{willReadFrequently:!0}),we=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,Ae=new Float32Array(256),re=new Float32Array([1,0,0,0,1,0,0,0,1]),c={cols:0,rows:0,spacing:1,count:0,indices:0,restX:new Float32Array(0),restY:new Float32Array(0),x:new Float32Array(0),y:new Float32Array(0),vx:new Float32Array(0),vy:new Float32Array(0),dent:new Float32Array(0),dentV:new Float32Array(0),grip:new Float32Array(0),gripX:new Float32Array(0),gripY:new Float32Array(0),active:new Uint8Array(0),neighbors:new Int32Array(0),dynamic:new Float32Array(0),anchorX:new Float32Array(0),anchorY:new Float32Array(0),indexType:e.UNSIGNED_SHORT,activeCount:0,width:1,height:1},t={width:1,height:1,ready:!1,fieldWidth:1,fieldHeight:1,fieldScale:1,sdf:new Float32Array(0),parts:[],clock:Z.current.intro&&!we?0:10,colorKey:"",color:[.31,.42,1],pointer:{x:0,y:0,inside:!1,down:!1,startX:0,startY:0,startTime:0,dragging:!1},hover:{x:0,y:0,vx:0,vy:0,power:0},turn:{x:0,y:0,vx:0,vy:0},accumulator:0,energy:1,buildToken:0};let be=0,Me=0,Be=!0,qe=!0,Ge=0;const vt=r=>{if(!Se||!r)return[.31,.42,1];Se.fillStyle="#000000",Se.fillStyle=/^[0-9a-f]{3,8}$/i.test(r)?`#${r}`:r,Se.fillRect(0,0,1,1);const[l,u,i]=Se.getImageData(0,0,1,1).data;return[l/255,u/255,i/255]},Ve=(r,l)=>{const u=W(Math.round(r*t.fieldScale),0,t.fieldWidth-1),i=W(Math.round(l*t.fieldScale),0,t.fieldHeight-1);return t.sdf[i*t.fieldWidth+u]||-1e6},yt=()=>{const{width:r,height:l}=t,u=Math.max(7,Math.sqrt(r*l/Dt)),i=Math.ceil(r/u)+1,s=Math.ceil(l/u)+1,n=i*s,p=r/(i-1),I=l/(s-1);c.cols=i,c.rows=s,c.width=r,c.height=l,c.spacing=(p+I)/2,c.count=n,c.restX=new Float32Array(n),c.restY=new Float32Array(n),c.x=new Float32Array(n),c.y=new Float32Array(n),c.vx=new Float32Array(n),c.vy=new Float32Array(n),c.dent=new Float32Array(n),c.dentV=new Float32Array(n),c.grip=new Float32Array(n),c.gripX=new Float32Array(n),c.gripY=new Float32Array(n),c.active=new Uint8Array(n),c.dynamic=new Float32Array(n*9);const k=new Float32Array(n*2),D=-2.5*c.spacing;for(let E=0;E<s;E++)for(let R=0;R<i;R++){const b=E*i+R,N=R*p,G=E*I;c.restX[b]=N,c.restY[b]=G,c.x[b]=N,c.y[b]=G,k[b*2]=N/r,k[b*2+1]=G/l,c.active[b]=t.ready&&Ve(N,G)>D?1:0}const P=new Int32Array(n*8).fill(-1),o=[[-1,0],[1,0],[0,-1],[0,1],[-1,-1],[1,-1],[-1,1],[1,1]];for(let E=0;E<s;E++)for(let R=0;R<i;R++){const b=E*i+R;c.active[b]&&o.forEach(([N,G],se)=>{const oe=R+N,ye=E+G;if(oe<0||ye<0||oe>=i||ye>=s)return;const Ee=ye*i+oe;c.active[Ee]&&(P[b*8+se]=Ee)})}c.neighbors=P,c.activeCount=c.active.reduce((E,R)=>E+R,0);const B=-(Math.min(r,l)*.14+c.spacing*3),S=new Uint8Array(n);for(let E=0;E<n;E++)S[E]=t.ready&&Ve(c.restX[E],c.restY[E])>B?1:0;const U=[];for(let E=0;E<s-1;E++)for(let R=0;R<i-1;R++){const b=E*i+R,N=b+1,G=b+i,se=G+1;(S[b]||S[N]||S[G]||S[se])&&U.push(b,G,N,N,G,se)}const z=n>65535?new Uint32Array(U):new Uint16Array(U);c.indexType=n>65535?e.UNSIGNED_INT:e.UNSIGNED_SHORT,c.indices=U.length,e.bindBuffer(e.ARRAY_BUFFER,Ye),e.bufferData(e.ARRAY_BUFFER,k,e.STATIC_DRAW),e.bindBuffer(e.ELEMENT_ARRAY_BUFFER,Oe),e.bufferData(e.ELEMENT_ARRAY_BUFFER,z,e.STATIC_DRAW),Ze()},Ze=()=>{const{cols:r,rows:l,x:u,y:i,dent:s,dynamic:n,spacing:p}=c,I=c.width/Math.max(1,r-1),k=c.height/Math.max(1,l-1);for(let D=0;D<l;D++)for(let P=0;P<r;P++){const o=D*r+P,B=P>0?o-1:o,S=P<r-1?o+1:o,U=D>0?o-r:o,z=D<l-1?o+r:o,E=(S-B)*I||p,R=(z-U)/r*k||p,b=o*9;n[b]=u[o],n[b+1]=i[o],n[b+2]=(u[S]-u[B])/E,n[b+3]=(i[S]-i[B])/E,n[b+4]=(u[z]-u[U])/R,n[b+5]=(i[z]-i[U])/R,n[b+6]=s[o],n[b+7]=(s[S]-s[B])/E,n[b+8]=(s[z]-s[U])/R}e.bindBuffer(e.ARRAY_BUFFER,Ne),e.bufferData(e.ARRAY_BUFFER,n,e.DYNAMIC_DRAW)},We=async()=>{const r=Z.current,l=++t.buildToken,{width:u,height:i}=t,s=Math.min(1,kt/Math.max(u,i)),n=Math.max(8,Math.round(u*s)),p=Math.max(8,Math.round(i*s)),I=document.createElement("canvas");I.width=n,I.height=p;const k=I.getContext("2d",{willReadFrequently:!0});if(!k)return;let D=!1;if(r.src){const a=new Image;a.crossOrigin="anonymous",a.decoding="async",a.src=r.src;try{await a.decode()}catch{return}if(l!==t.buildToken)return;const T=Math.min(n*.78/a.naturalWidth,p*.74/a.naturalHeight),H=a.naturalWidth*T,Y=a.naturalHeight*T;k.drawImage(a,(n-H)/2,(p-Y)/2,H,Y),D=!0}else{const a=r.fontFamily,T=r.fontWeight;if(document.fonts&&await document.fonts.load(`${T} 100px ${a}`).catch(()=>null),l!==t.buildToken)return;const H=r.text.split(`
`);k.font=`${T} 100px ${a}`;let Y=1,d=0,K=0;for(const J of H){const V=k.measureText(J||" ");Y=Math.max(Y,V.actualBoundingBoxLeft+V.actualBoundingBoxRight),d=Math.max(d,V.actualBoundingBoxAscent),K=Math.max(K,V.actualBoundingBoxDescent)}const le=100*1.02,C=d+K+le*(H.length-1),$=Math.min(n*.8/Y,p*.7/C)*100;k.font=`${T} ${$}px ${a}`,k.fillStyle="#ffffff",k.textAlign="center",k.textBaseline="alphabetic";const te=$/100,je=(p-C*te)/2+d*te;H.forEach((J,V)=>{const ae=k.measureText(J||" "),Et=(ae.actualBoundingBoxLeft-ae.actualBoundingBoxRight)/2;k.fillText(J,n/2+Et,je+V*le*te)}),D=!0}if(!D||l!==t.buildToken)return;const P=k.getImageData(0,0,n,p).data,o=n*p,B=new Float32Array(o),S=new Float64Array(o),U=new Float64Array(o);for(let a=0;a<o;a++){const T=P[a*4+3]/255;B[a]=T,S[a]=T>.5?1e10:0,U[a]=T>.5?0:1e10}xt(S,n,p),xt(U,n,p);const z=new Float32Array(o),E=new Float32Array(o);for(let a=0;a<o;a++)z[a]=B[a]>.5?1:0,E[a]=B[a]>.02&&B[a]<.98?B[a]-.5:S[a]>0?S[a]-.5:.5-U[a];const R=new Int32Array(o),b=[],N=new Int32Array(o);for(let a=0;a<o;a++){if(!z[a]||R[a])continue;const T=b.length+1;let H=0,Y=0,d=0,K=0,le=1/0;for(N[Y++]=a,R[a]=T;H<Y;){const C=N[H++],$=C%n,te=(C-$)/n;d+=$,K+=te,$<le&&(le=$),$>0&&z[C-1]&&!R[C-1]&&(R[C-1]=T,N[Y++]=C-1),$<n-1&&z[C+1]&&!R[C+1]&&(R[C+1]=T,N[Y++]=C+1),te>0&&z[C-n]&&!R[C-n]&&(R[C-n]=T,N[Y++]=C-n),te<p-1&&z[C+n]&&!R[C+n]&&(R[C+n]=T,N[Y++]=C+n)}b.push({x:d/Y/s,y:K/Y/s,left:le,size:Y,delay:0})}const G=[...b].sort((a,T)=>a.left-T.left),se=G.length>1?Math.min(.07,.5/(G.length-1)):0;G.forEach((a,T)=>{a.delay=T*se});const oe=b.length<=64?_t(R,n,p):new Float32Array(o),ye=Je(Pt(z,n,p),n,p,2),Ee=Je(E,n,p,2),ke=Je(z,n,p,Math.max(4,Math.min(n,p)*.045)),xe=new Float32Array(o*4),De=new Float32Array(o),Q=new Float32Array(o);for(let a=0;a<o;a++){const T=Ee[a]/s;De[a]=T,Q[a]=Math.sqrt(Math.max(0,2*ye[a]))/s,xe[a*4]=Q[a],xe[a*4+1]=T,xe[a*4+2]=ke[a],xe[a*4+3]=oe[a]}const Te=new Float32Array(o*2);for(let a=0;a<p;a++)for(let T=0;T<n;T++){const H=a*n+T;let Y=(Q[a*n+Math.min(n-1,T+1)]-Q[a*n+Math.max(0,T-1)])*.5*s,d=(Q[Math.min(p-1,a+1)*n+T]-Q[Math.max(0,a-1)*n+T])*.5*s;const K=Math.hypot(Y,d);K>7&&(Y*=7/K,d*=7/K),Te[H*2]=Y,Te[H*2+1]=d}e.bindTexture(e.TEXTURE_2D,ze),e.texImage2D(e.TEXTURE_2D,0,e.RGBA16F,n,p,0,e.RGBA,e.FLOAT,xe),e.bindTexture(e.TEXTURE_2D,Ue),e.texImage2D(e.TEXTURE_2D,0,e.RG16F,n,p,0,e.RG,e.FLOAT,Te),e.bindTexture(e.TEXTURE_2D,Ie),e.pixelStorei(e.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!1),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,I),t.fieldWidth=n,t.fieldHeight=p,t.fieldScale=s,t.sdf=De,t.parts=b,Ae.fill(0),b.slice(0,64).forEach((a,T)=>{Ae[T*4]=a.x/u,Ae[T*4+1]=a.y/i,Ae[T*4+2]=a.delay}),t.ready=!0,yt(),ce()},pt=(r,l)=>{const{count:u,x:i,y:s,vx:n,vy:p,restX:I,restY:k,dent:D,dentV:P,active:o,neighbors:B,grip:S,gripX:U,gripY:z,spacing:E}=c,R=.4+l.stiffness*1.2,b=350*R*R,N=b*(52/Math.sqrt(R)/E)**2,G=we?.8:.5-l.wobble*.42,se=2*G*Math.sqrt(b),oe=b*1.4,ye=oe*(18/E)**2,Ee=2*(G+.06)*Math.sqrt(oe),ke=b*30,xe=1.2*Math.sqrt(ke),De=t.pointer.dragging?0:10,Q=t.hover,Te=l.grabRadius*.32,a=1/(2*Te*Te),T=Q.power*l.press,H=t.pointer.dragging?1.6:1;let Y=0;for(let d=0;d<u;d++){if(!o[d])continue;const K=i[d]-I[d],le=s[d]-k[d];let C=-b*K-se*n[d],$=-b*le-se*p[d],te=-oe*D[d]-Ee*P[d];const je=d*8;for(let J=0;J<8;J++){const V=B[je+J];if(V<0)continue;const ae=J<4?1:.5;C+=N*ae*(i[V]-I[V]-K),$+=N*ae*(s[V]-k[V]-le),te+=ye*ae*(D[V]-D[d])}if(T>.001){const J=i[d]-Q.x,V=s[d]-Q.y,ae=Math.exp(-(J*J+V*V)*a);te+=oe*2.6*H*T*ae,C+=(b*.3*J+De*Q.vx)*T*ae,$+=(b*.3*V+De*Q.vy)*T*ae}S[d]>0&&(C+=S[d]*(ke*(U[d]-i[d])-xe*n[d]),$+=S[d]*(ke*(z[d]-s[d])-xe*p[d])),n[d]+=C*r,p[d]+=$*r,P[d]+=te*r,Y+=Math.abs(n[d])+Math.abs(p[d])+Math.abs(P[d])*E}for(let d=0;d<u;d++)o[d]&&(i[d]+=n[d]*r,s[d]+=p[d]*r,D[d]=W(D[d]+P[d]*r,-.6,.85));return Y},gt=r=>{const{pointer:l}=t,{count:u,grip:i,gripX:s,gripY:n}=c;if(!l.dragging)return;const p=Math.max(20,Math.min(t.width,t.height)*(.08+r.stretch*.32)),I=l.x-l.startX,k=l.y-l.startY,D=Math.hypot(I,k),P=D>0?p*Math.tanh(D/p)/D:0;for(let o=0;o<u;o++)i[o]<=0||(s[o]=c.anchorX[o]+I*P,n[o]=c.anchorY[o]+k*P)},wt=(r,l,u)=>{const{count:i,x:s,y:n,grip:p,active:I}=c,k=u.grabRadius*.3,D=1/(2*k*k);c.anchorX=new Float32Array(i),c.anchorY=new Float32Array(i);let P=0;for(let o=0;o<i;o++){if(!I[o])continue;const B=s[o]-r,S=n[o]-l,U=Math.exp(-(B*B+S*S)*D);p[o]=U>.03?U:0,c.anchorX[o]=s[o],c.anchorY[o]=n[o],P+=p[o]}return P>0},At=()=>{c.grip.fill(0),t.pointer.dragging=!1},bt=(r,l,u)=>{const{count:i,x:s,y:n,vx:p,vy:I,dentV:k,active:D}=c,P=u.grabRadius,o=1/(2*P*P),B=.4+u.press;for(let S=0;S<i;S++){if(!D[S])continue;const U=s[S]-r,z=n[S]-l,E=Math.exp(-(U*U+z*z)*o);k[S]+=9*B*E,p[S]+=U*9*B*E,I[S]+=z*9*B*E}},et=(r,l)=>{const{cols:u,rows:i,x:s,y:n,active:p,spacing:I}=c;let k=1/0,D=-1;const P=Math.ceil(80/I),o=W(Math.round(r/(c.width/Math.max(1,u-1))),0,u-1),B=W(Math.round(l/(c.height/Math.max(1,i-1))),0,i-1);for(let S=Math.max(0,B-P);S<=Math.min(i-1,B+P);S++)for(let U=Math.max(0,o-P);U<=Math.min(u-1,o+P);U++){const z=S*u+U;if(!p[z])continue;const E=Math.hypot(s[z]-r,n[z]-l);E<k&&(k=E,D=z)}return D<0?!1:Ve(c.restX[D]+(r-s[D]),c.restY[D]+(l-n[D]))>-4};let He=!1;const Mt=()=>{const r=Z.current,l=Math.max(1,ee.clientWidth),u=Math.max(1,ee.clientHeight),i=Math.min(r.dpr||window.devicePixelRatio||1,2);if(ge.width=Math.max(1,Math.round(l*i)),ge.height=Math.max(1,Math.round(u*i)),l!==t.width||u!==t.height){const s=!t.ready&&!t.buildToken;t.width=l,t.height=u,window.clearTimeout(Ge),s?We():Ge=window.setTimeout(We,160)}},tt=()=>{He=!0,ce()},nt=()=>{const r=Z.current,l=r.color;if(l!==t.colorKey&&(t.colorKey=l,t.color=vt(r.color)),e.viewport(0,0,ge.width,ge.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),!t.ready||!c.indices)return;if(e.enable(e.BLEND),e.blendFunc(e.ONE,e.ONE_MINUS_SRC_ALPHA),e.bindVertexArray(Ce),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,ze),e.activeTexture(e.TEXTURE1),e.bindTexture(e.TEXTURE_2D,Ie),e.activeTexture(e.TEXTURE2),e.bindTexture(e.TEXTURE_2D,Ue),r.shadow>0){e.useProgram(Le),e.uniform2f(he.uViewport,c.width,c.height);const k=Math.min(c.width,c.height)*.035*r.inflate;e.uniform2f(he.uOffset,k*.25,k),e.uniform1i(he.uField,0),r.light?e.uniform3f(he.uShadowColor,.08,.08,.14):e.uniform3f(he.uShadowColor,0,0,0),e.uniform1f(he.uShadow,r.shadow*(r.light?.35:.7)),e.uniform1f(he.uClock,t.clock),e.uniform4fv(he.uParts,Ae),e.drawElements(e.TRIANGLES,c.indices,c.indexType,0)}e.useProgram(Pe),e.uniform2f(j.uViewport,c.width,c.height),e.uniform2f(j.uOffset,0,0),e.uniform1i(j.uField,0),e.uniform1i(j.uPaint,1),e.uniform1i(j.uSlope,2);const u=t.turn.x,i=t.turn.y,s=Math.cos(u),n=Math.sin(u),p=Math.cos(i),I=Math.sin(i);re[0]=s,re[1]=n*I,re[2]=-n*p,re[3]=0,re[4]=p,re[5]=I,re[6]=n,re[7]=-s*I,re[8]=s*p,e.uniformMatrix3fv(j.uTurn,!1,re),e.uniform3f(j.uColor,t.color[0],t.color[1],t.color[2]),e.uniform1f(j.uPaintMix,r.src&&r.imageColors?1:0),e.uniform1f(j.uMaterial,r.material),e.uniform1f(j.uLight,r.light?1:0),e.uniform1f(j.uInflate,r.inflate),e.uniform1f(j.uClock,t.clock),e.uniform4fv(j.uParts,Ae),e.drawElements(e.TRIANGLES,c.indices,c.indexType,0),e.bindVertexArray(null)},rt=r=>{if(be=0,He&&(He=!1,Mt()),!qe||!Be||document.hidden)return;const l=Z.current,u=Me?Math.min(.05,(r-Me)/1e3):1/60;Me=r,we||!l.intro?t.clock=10:t.ready&&t.clock<10&&(t.clock=t.clock+u>1.8?10:t.clock+u);const i=t.hover,s=t.pointer,n=t.ready&&(s.dragging||s.inside&&!s.down&&et(s.x,s.y)),p=1-Math.exp(-u/.05),I=i.x+(s.x-i.x)*p,k=i.y+(s.y-i.y)*p,D=1-Math.exp(-u/.04);i.vx+=((I-i.x)/Math.max(u,.001)-i.vx)*D,i.vy+=((k-i.y)/Math.max(u,.001)-i.vy)*D,i.x=I,i.y=k;const P=n?1:0;i.power+=(P-i.power)*(1-Math.exp(-u/(n?.12:.25)));const o=t.turn,B=s.inside&&!we?(s.x/Math.max(1,c.width)-.5)*.7:0,S=s.inside&&!we?(s.y/Math.max(1,c.height)-.5)*.4:0;o.vx+=(28*(B-o.x)-10*o.vx)*u,o.vy+=(28*(S-o.y)-10*o.vy)*u,o.x+=o.vx*u,o.y+=o.vy*u;const U=Math.abs(B-o.x)>5e-4||Math.abs(S-o.y)>5e-4||Math.abs(o.vx)>.001||Math.abs(o.vy)>.001;let z=0;if(t.ready){gt(l),t.accumulator+=u;let R=0;for(;t.accumulator>=Ke&&R<40;)z=pt(Ke,l),t.accumulator-=Ke,R++;R===40&&(t.accumulator=0),Ze()}t.energy=z,nt(),!t.ready||t.clock<10||Math.abs(P-i.power)>.002||U||Math.hypot(s.x-i.x,s.y-i.y)>.1||s.dragging||z>.05*Math.max(1,c.activeCount)?be=requestAnimationFrame(rt):Me=0},ce=()=>{!be&&qe&&Be&&!document.hidden&&(be=requestAnimationFrame(rt))},$e=r=>{const l=ee.getBoundingClientRect();t.pointer.x=r.clientX-l.left,t.pointer.y=r.clientY-l.top,t.pointer.inside=t.pointer.x>=0&&t.pointer.y>=0&&t.pointer.x<=l.width&&t.pointer.y<=l.height},ot=r=>{$e(r),ce()},at=r=>{if($e(r),!t.ready||!et(t.pointer.x,t.pointer.y))return;const l=Z.current;t.pointer.down=!0,t.pointer.startX=t.pointer.x,t.pointer.startY=t.pointer.y,t.pointer.startTime=performance.now(),t.pointer.dragging=wt(t.pointer.x,t.pointer.y,l),ee.setPointerCapture?.(r.pointerId),ce()},Xe=r=>{if(!t.pointer.down)return;$e(r);const l=Z.current,u=Math.hypot(t.pointer.x-t.pointer.startX,t.pointer.y-t.pointer.startY),i=performance.now()-t.pointer.startTime<260;At(),u<8&&i&&bt(t.pointer.x,t.pointer.y,l),t.pointer.down=!1,ce()},it=()=>{t.pointer.inside=!1,ce()},ct=()=>{Me=0,ce()},st=new ResizeObserver(tt);st.observe(ee);const lt=new IntersectionObserver(r=>{Be=r.some(l=>l.isIntersecting),Be&&(Me=0,ce())});return lt.observe(ee),ee.addEventListener("pointerdown",at),window.addEventListener("pointermove",ot,{passive:!0}),window.addEventListener("pointerup",Xe),window.addEventListener("pointercancel",Xe),ee.addEventListener("pointerleave",it),document.addEventListener("visibilitychange",ct),tt(),pe.current=()=>{t.ready=!1,t.clock=Z.current.intro&&!we?0:10,We()},me.current=()=>{be||nt(),ce()},()=>{qe=!1,t.buildToken++,cancelAnimationFrame(be),window.clearTimeout(Ge),me.current=null,pe.current=null,st.disconnect(),lt.disconnect(),ee.removeEventListener("pointerdown",at),window.removeEventListener("pointermove",ot),window.removeEventListener("pointerup",Xe),window.removeEventListener("pointercancel",Xe),ee.removeEventListener("pointerleave",it),document.removeEventListener("visibilitychange",ct),e.deleteBuffer(Ye),e.deleteBuffer(Ne),e.deleteBuffer(Oe),e.deleteVertexArray(Ce),e.deleteTexture(ze),e.deleteTexture(Ie),e.deleteTexture(Ue),e.deleteProgram(Pe),e.deleteProgram(Le)}},[]),fe.useEffect(()=>{Qe.current!==_e&&(Qe.current=_e,pe.current?.())},[_e]),fe.useEffect(()=>{me.current?.()}),ft.jsx("div",{ref:Re,className:`elastic-mesh${ve?` ${ve}`:""}`,style:ue,role:"img","aria-label":ne.src?"Elastic logo":ne.text,...de,children:ft.jsx("canvas",{ref:Fe,className:"elastic-mesh-canvas","aria-hidden":"true"})})};export{It as default};
