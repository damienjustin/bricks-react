import{r as X,j as ee}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const Ie=`#version 300 es
in vec2 aPosition;
void main() {
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,ke=`#version 300 es
precision highp float;
uniform vec2 uResolution;
uniform float uDpr;
uniform int uShape;
uniform float uSides;
uniform vec2 uHalf;
uniform float uRadius;
uniform float uRound;
uniform sampler2D uFieldTexture;
uniform vec2 uField;
uniform float uThickness;
uniform float uFill;
uniform float uEchoes;
uniform float uSpacing;
uniform float uAngle;
out vec4 outColor;

const float PI = 3.14159265;

float sdRoundBox(vec2 p, vec2 b, float r) {
  vec2 q = abs(p) - b + r;
  return length(max(q, 0.0)) + min(max(q.x, q.y), 0.0) - r;
}

float sdPolygon(vec2 p, float r, float n) {
  float an = PI / n;
  vec2 acs = vec2(cos(an), sin(an));
  float bn = mod(atan(p.x, p.y), 2.0 * an) - an;
  p = length(p) * vec2(cos(bn), abs(sin(bn)));
  p -= r * acs;
  p.y += clamp(-p.y, 0.0, r * acs.y);
  return length(p) * sign(p.x);
}

float sdStar(vec2 p, float r, float n, float m) {
  float an = PI / n;
  float en = PI / m;
  vec2 acs = vec2(cos(an), sin(an));
  vec2 ecs = vec2(cos(en), sin(en));
  float bn = mod(atan(p.x, p.y), 2.0 * an) - an;
  p = length(p) * vec2(cos(bn), abs(sin(bn)));
  p -= r * acs;
  p += ecs * clamp(-dot(p, ecs), 0.0, r * acs.y / ecs.y);
  return length(p) * sign(p.x);
}

float shapeDistance(vec2 p) {
  if (uShape < 0) return 1e5;
  float c = cos(uAngle);
  float s = sin(uAngle);
  p = mat2(c, -s, s, c) * p;
  if (uShape == 0) return sdRoundBox(p, uHalf, uRound);
  if (uShape == 1) return length(p) - uRadius;
  if (uShape == 2) return sdPolygon(p, uRadius - uRound, uSides) - uRound;
  if (uShape == 3) return sdStar(p, uRadius - uRound, uSides, mix(2.0, uSides, 0.42)) - uRound;
  vec2 uv = p / (2.0 * uField.x) + 0.5;
  vec2 inside = clamp(uv, 0.0, 1.0);
  float d = texture(uFieldTexture, vec2(inside.x, 1.0 - inside.y)).r * uField.y;
  return d + length((uv - inside) * 2.0 * uField.x);
}

void main() {
  vec2 p = gl_FragCoord.xy / uDpr - 0.5 * uResolution;
  float d = shapeDistance(p);
  float aa = 1.0 / uDpr;
  float hw = 0.5 * uThickness;
  float cover = uFill > 0.5 ? clamp(0.5 - d / aa, 0.0, 1.0) : 0.0;
  for (int i = 0; i < 24; i++) {
    if (float(i) >= uEchoes) break;
    if (uFill > 0.5 && i == 0) continue;
    float x = uFill > 0.5 ? d - float(i) * uSpacing : d + float(i) * uSpacing;
    cover = max(cover, clamp((hw - abs(x)) / aa + 0.5, 0.0, 1.0));
  }
  outColor = vec4(cover, 0.0, 0.0, 1.0);
}`,Be=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform float uLod;
uniform vec2 uStep;
uniform vec2 uScale;
out vec4 outColor;

void main() {
  vec2 size = vec2(textureSize(uSource, int(uLod)));
  vec2 center = gl_FragCoord.xy * uScale;
  float sum = textureLod(uSource, center / size, uLod).r * 6.0;
  sum += textureLod(uSource, (center - uStep) / size, uLod).r * 4.0;
  sum += textureLod(uSource, (center + uStep) / size, uLod).r * 4.0;
  sum += textureLod(uSource, (center - 2.0 * uStep) / size, uLod).r;
  sum += textureLod(uSource, (center + 2.0 * uStep) / size, uLod).r;
  outColor = vec4(sum / 16.0, 0.0, 0.0, 1.0);
}`,ze=`#version 300 es
precision highp float;
uniform sampler2D uPyramid;
uniform float uMaxLod;
uniform vec2 uResolution;
uniform float uDpr;
uniform float uThickness;
uniform float uFill;
uniform float uEchoes;
uniform float uSpacing;
uniform vec3 uColor;
uniform float uBackdrop;
uniform float uBlur;
uniform vec3 uLens;
uniform vec2 uLensShape;
uniform float uFocus;
uniform float uChroma;
out vec4 outColor;

float bspline(vec2 uv, float lod) {
  vec2 size = vec2(textureSize(uPyramid, int(lod)));
  vec2 st = uv * size - 0.5;
  vec2 i = floor(st);
  vec2 f = st - i;
  vec2 f2 = f * f;
  vec2 f3 = f2 * f;
  vec2 w0 = (1.0 - 3.0 * f + 3.0 * f2 - f3) / 6.0;
  vec2 w1 = (4.0 - 6.0 * f2 + 3.0 * f3) / 6.0;
  vec2 w2 = (1.0 + 3.0 * f + 3.0 * f2 - 3.0 * f3) / 6.0;
  vec2 w3 = f3 / 6.0;
  vec2 g0 = w0 + w1;
  vec2 g1 = w2 + w3;
  vec2 p0 = (i - 0.5 + w1 / g0) / size;
  vec2 p1 = (i + 1.5 + w3 / g1) / size;
  float a = textureLod(uPyramid, p0, lod).r;
  float b = textureLod(uPyramid, vec2(p1.x, p0.y), lod).r;
  float c = textureLod(uPyramid, vec2(p0.x, p1.y), lod).r;
  float d = textureLod(uPyramid, p1, lod).r;
  return g0.y * (g0.x * a + g1.x * b) + g1.y * (g0.x * c + g1.x * d);
}

float blurred(vec2 uv, float sigma) {
  if (sigma <= 0.6) return textureLod(uPyramid, uv, 0.0).r;
  float lod = sigma < 1.7 ? (sigma - 0.6) / 1.1 : log2(sigma / 0.866);
  lod = clamp(lod, 0.0, uMaxLod);
  float base = floor(lod);
  float t = lod - base;
  float a = base < 0.5 ? textureLod(uPyramid, uv, 0.0).r : bspline(uv, base);
  if (t < 0.001) return a;
  return mix(a, bspline(uv, min(base + 1.0, uMaxLod)), t);
}

void main() {
  vec2 texel = 1.0 / vec2(textureSize(uPyramid, 0));
  vec2 uv = gl_FragCoord.xy * texel;
  vec2 p = gl_FragCoord.xy / uDpr - 0.5 * uResolution;
  vec2 toLens = p - uLens.xy;
  float lensDistance = length(toLens);
  float lens = uLens.z * (1.0 - smoothstep(uLensShape.x * (1.0 - uLensShape.y), uLensShape.x, lensDistance));
  float amount = mix(lens, 1.0 - lens, uFocus);
  float sigma = uBlur * amount * uDpr;
  vec2 dir = lensDistance > 0.001 ? toLens / lensDistance : vec2(0.0);
  vec2 split = dir * uChroma * 0.3 * sigma * texel;
  vec3 cover = vec3(
    blurred(uv - split, sigma * (1.0 + uChroma * 0.25)),
    blurred(uv, sigma),
    blurred(uv + split, sigma * (1.0 - uChroma * 0.2))
  );
  if (uFill < 0.5) {
    float spread = sigma / uDpr;
    float reach = uEchoes > 1.5 ? min(spread, uSpacing) : spread;
    cover *= 1.0 + 0.6 * max(reach - 0.5, 0.0) / max(uThickness, 0.5);
  }
  cover = mix(cover, 0.85 + 0.15 * (1.0 - exp((0.85 - cover) / 0.15)), step(0.85, cover));
  float grain = fract(sin(dot(gl_FragCoord.xy, vec2(12.9898, 78.233))) * 43758.5453) - 0.5;
  cover = clamp(cover + grain / 255.0, 0.0, 1.0);
  float alpha = max(max(cover.r, cover.g), cover.b);
  outColor = vec4(uColor * cover + (alpha - cover) * uBackdrop, alpha);
}`,Oe=["rect","circle","polygon","star"],p=512,ye=.35,H=1e20,M=(a,s,h)=>Math.min(h,Math.max(s,a)),be=(a,s,h)=>{const d=a.createShader(s);return d?(a.shaderSource(d,h),a.compileShader(d),a.getShaderParameter(d,a.COMPILE_STATUS)?d:(a.deleteShader(d),null)):null},te=(a,s,h)=>{const d=be(a,a.FRAGMENT_SHADER,h),l=a.createProgram();return!d||!l?null:(a.attachShader(l,s),a.attachShader(l,d),a.bindAttribLocation(l,0,"aPosition"),a.linkProgram(l),a.deleteShader(d),a.getProgramParameter(l,a.LINK_STATUS)?l:(a.deleteProgram(l),null))},re=(a,s,h)=>{const d={};for(const l of h)d[l]=a.getUniformLocation(s,l);return d},Re=(a,s,h,d,l,f,b)=>{for(let c=0;c<d;c++)l[c]=a[s+c*h];let m=0;f[0]=0,b[0]=-H,b[1]=H;for(let c=1;c<d;c++){let S=(l[c]+c*c-(l[f[m]]+f[m]*f[m]))/(2*(c-f[m]));for(;S<=b[m];)m--,S=(l[c]+c*c-(l[f[m]]+f[m]*f[m]))/(2*(c-f[m]));m++,f[m]=c,b[m]=S,b[m+1]=H}m=0;for(let c=0;c<d;c++){for(;b[m+1]<c;)m++;const S=c-f[m];a[s+c*h]=S*S+l[f[m]]}},Se=(a,s)=>{const h=new Float64Array(s),d=new Int32Array(s),l=new Float64Array(s+1);for(let f=0;f<s;f++)Re(a,f,s,s,h,d,l);for(let f=0;f<s;f++)Re(a,f*s,1,s,h,d,l)},Ne=a=>{const s=document.createElement("canvas");s.width=p,s.height=p;const h=s.getContext("2d",{willReadFrequently:!0});if(!h)return null;const d=a.naturalWidth||p,l=a.naturalHeight||p,f=p/(1+ye)/Math.max(d,l);h.drawImage(a,(p-d*f)/2,(p-l*f)/2,d*f,l*f);const b=h.getImageData(0,0,p,p).data,m=new Float64Array(p*p),c=new Float64Array(p*p);for(let g=0;g<p*p;g++){const D=b[g*4+3]/255,_=.5-D;m[g]=D>=.999?0:D<=.001?H:_>0?_*_:0,c[g]=D>=.999?H:D<=.001?0:_<0?_*_:0}Se(m,p),Se(c,p);const S=new Float32Array(p*p);for(let g=0;g<p*p;g++)S[g]=Math.sqrt(m[g])-Math.sqrt(c[g]);return S},Ve=({shape:a="rect",src:s,sides:h=6,size:d=.8,roundness:l=.2,thickness:f=2,fill:b=!1,echoes:m=1,spacing:c=12,color:S="#ffffff",blur:g=16,lensSize:D=.3,lensSoftness:_=.7,focus:Fe=!1,chroma:Ae=.3,rotation:Le=0,spin:_e=0,idle:we=!0,children:oe,className:ne="",style:Me})=>{const ae=X.useRef(null),ie=X.useRef(null),G=X.useRef(null),ue={shape:Math.max(0,Oe.indexOf(a)),src:s||"",sides:M(Math.round(h),3,12),size:M(d,.05,1),roundness:M(l,0,1),thickness:M(f,.5,40),fill:b,echoes:M(Math.round(m),1,24),spacing:Math.max(1,c),color:S,blur:Math.max(0,g),lensSize:M(D,.02,2),lensSoftness:M(_,0,1),focus:Fe,chroma:M(Ae,0,1),rotation:Le,spin:_e,idle:we},I=X.useRef(ue);return I.current=ue,X.useEffect(()=>{const C=ae.current,R=ie.current,e=R?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1});if(!C||!R||!e)return;const k=be(e,e.VERTEX_SHADER,Ie);if(!k)return;const V=te(e,k,ke),W=te(e,k,Be),j=te(e,k,ze);if(!V||!W||!j)return;const v=re(e,V,["uResolution","uDpr","uShape","uSides","uHalf","uRadius","uRound","uFieldTexture","uField","uThickness","uFill","uEchoes","uSpacing","uAngle"]),P=re(e,W,["uSource","uLod","uStep","uScale"]),T=re(e,j,["uPyramid","uMaxLod","uResolution","uDpr","uThickness","uFill","uEchoes","uSpacing","uColor","uBackdrop","uBlur","uLens","uLensShape","uFocus","uChroma"]),$=e.createVertexArray();e.bindVertexArray($);const se=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,se),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const ce=!!e.getExtension("EXT_color_buffer_float")?e.R16F:e.R8,le=e.createFramebuffer(),Y=e.createTexture();e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,Y),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.texImage2D(e.TEXTURE_2D,0,e.R16F,1,1,0,e.RED,e.FLOAT,new Float32Array([1e4]));const J=document.createElement("canvas");J.width=1,J.height=1;const B=J.getContext("2d",{willReadFrequently:!0}),Q=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,A={x:0,y:0,active:!1},E={x:0,y:0,power:0,placed:!1},n={texture:null,temps:[],sizes:[],levels:0,key:""},r={width:1,height:1,dpr:1,time:0,angle:0,color:[1,1,1],backdrop:0,colorKey:"",image:"none",request:0};let z=0,O=0,K=!0,N=!0;const De=()=>{n.texture&&e.deleteTexture(n.texture),n.temps.forEach(u=>e.deleteTexture(u));const t=R.width,o=R.height;n.levels=Math.min(10,Math.floor(Math.log2(Math.max(t,o)))+1),n.sizes=[];for(let u=0;u<n.levels;u++)n.sizes.push([Math.max(1,t>>u),Math.max(1,o>>u)]);const i=()=>{e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE)};n.texture=e.createTexture(),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,n.texture),e.texStorage2D(e.TEXTURE_2D,n.levels,ce,t,o),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR_MIPMAP_NEAREST),i(),n.temps=[null];for(let u=1;u<n.levels;u++){const x=e.createTexture();e.bindTexture(e.TEXTURE_2D,x),e.texStorage2D(e.TEXTURE_2D,1,ce,n.sizes[u][0],n.sizes[u-1][1]),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),i(),n.temps.push(x)}n.key=""},Pe=t=>{if(t===r.colorKey)return;r.colorKey=t,R.style.color=t;const o=getComputedStyle(R).color;if(R.style.color="",!B)return;B.clearRect(0,0,1,1),B.fillStyle=o,B.fillRect(0,0,1,1);const[i,u,x]=B.getImageData(0,0,1,1).data;r.color=[i/255,u/255,x/255],r.backdrop=.2126*r.color[0]+.7152*r.color[1]+.0722*r.color[2]<.5?1:0},Ue=t=>{const o=I.current,i=Math.min(r.width,r.height)/2,u=(1-o.size)*i,x=o.shape===0&&!o.src?r.width/2-u:o.size*i,y=o.shape===0&&!o.src?r.height/2-u:o.size*i;return[x*(.75*Math.sin(t*.37)+.2*Math.sin(t*1.13+1.7)),y*(.7*Math.sin(t*.53+.9)+.2*Math.cos(t*.91+.4))]},Xe=t=>{const{width:o,height:i}=r,u=Math.min(o,i)/2,x=(1-t.size)*u,y=Math.max(1,o/2-x),w=Math.max(1,i/2-x),U=t.size*u,Z=U*(1+ye);let q=t.shape;t.src&&(q=r.image==="ready"?4:r.image==="failed"?t.shape:-1);const Te=q===0?t.roundness*Math.min(y,w):t.roundness*U*(q===3?.12:.3),ve=(t.rotation+r.angle)*Math.PI/180,ge=[R.width,R.height,q,t.sides,y,w,U,Te,t.thickness,t.fill,t.echoes,t.spacing,ve.toFixed(5)].join("|");if(ge!==n.key){n.key=ge,e.bindFramebuffer(e.FRAMEBUFFER,le),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,n.texture,0),e.viewport(0,0,n.sizes[0][0],n.sizes[0][1]),e.useProgram(V),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,Y),e.uniform1i(v.uFieldTexture,0),e.uniform2f(v.uResolution,o,i),e.uniform1f(v.uDpr,r.dpr),e.uniform1i(v.uShape,q),e.uniform1f(v.uSides,t.sides),e.uniform2f(v.uHalf,y,w),e.uniform1f(v.uRadius,U),e.uniform1f(v.uRound,Te),e.uniform2f(v.uField,Z,2*Z/p),e.uniform1f(v.uThickness,t.thickness),e.uniform1f(v.uFill,t.fill?1:0),e.uniform1f(v.uEchoes,t.echoes),e.uniform1f(v.uSpacing,t.spacing),e.uniform1f(v.uAngle,ve),e.drawArrays(e.TRIANGLES,0,3),e.useProgram(W),e.uniform1i(P.uSource,0);for(let F=1;F<n.levels;F++)e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,n.temps[F],0),e.viewport(0,0,n.sizes[F][0],n.sizes[F-1][1]),e.bindTexture(e.TEXTURE_2D,n.texture),e.uniform1f(P.uLod,F-1),e.uniform2f(P.uStep,1,0),e.uniform2f(P.uScale,2,1),e.drawArrays(e.TRIANGLES,0,3),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,n.texture,F),e.viewport(0,0,n.sizes[F][0],n.sizes[F][1]),e.bindTexture(e.TEXTURE_2D,n.temps[F]),e.uniform1f(P.uLod,0),e.uniform2f(P.uStep,0,1),e.uniform2f(P.uScale,1,2),e.drawArrays(e.TRIANGLES,0,3);e.bindFramebuffer(e.FRAMEBUFFER,null)}},fe=()=>{const t=I.current;if(!n.texture)return;Pe(t.color),e.bindVertexArray($),e.disable(e.BLEND),Xe(t);const{width:o,height:i}=r;e.viewport(0,0,R.width,R.height),e.useProgram(j),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,n.texture),e.uniform1i(T.uPyramid,0),e.uniform1f(T.uMaxLod,n.levels-1),e.uniform2f(T.uResolution,o,i),e.uniform1f(T.uDpr,r.dpr),e.uniform1f(T.uThickness,t.thickness),e.uniform1f(T.uFill,t.fill?1:0),e.uniform1f(T.uEchoes,t.echoes),e.uniform1f(T.uSpacing,t.spacing),e.uniform3f(T.uColor,r.color[0],r.color[1],r.color[2]),e.uniform1f(T.uBackdrop,r.backdrop),e.uniform1f(T.uBlur,t.blur),e.uniform3f(T.uLens,E.x,E.y,E.power),e.uniform2f(T.uLensShape,t.lensSize*Math.min(o,i),t.lensSoftness),e.uniform1f(T.uFocus,t.focus?1:0),e.uniform1f(T.uChroma,t.chroma),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),e.drawArrays(e.TRIANGLES,0,3)},de=t=>{if(z=0,!N||!K)return;const o=I.current,i=O?Math.min(.05,(t-O)/1e3):1/60;O=t,r.time+=i,Q||(r.angle=(r.angle+o.spin*i)%360);const u=!A.active&&o.idle&&!Q;let x=E.x,y=E.y,w=0;A.active?(x=A.x,y=A.y,w=1):u&&([x,y]=Ue(r.time),w=.85),E.placed||(E.x=x,E.y=y,E.placed=!0);const U=1-Math.exp(-i*(A.active?10:3));E.x+=(x-E.x)*U,E.y+=(y-E.y)*U,E.power+=(w-E.power)*(1-Math.exp(-i*4)),fe(),!(Math.abs(x-E.x)<.1&&Math.abs(y-E.y)<.1&&Math.abs(w-E.power)<.002)||u||o.spin&&!Q?z=requestAnimationFrame(de):O=0},L=()=>{z||!N||!K||(z=requestAnimationFrame(de))},Ce=t=>{const o=++r.request;if(r.image=t?"loading":"none",L(),!t)return;const i=new Image;i.crossOrigin="anonymous",i.onload=()=>{if(!N||o!==r.request)return;let u=null;try{u=Ne(i)}catch{u=null}if(!u){r.image="failed",L();return}e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,Y),e.texImage2D(e.TEXTURE_2D,0,e.R16F,p,p,0,e.RED,e.FLOAT,u),r.image="ready",L()},i.onerror=()=>{!N||o!==r.request||(r.image="failed",L())},i.src=t},me=t=>{const o=C.getBoundingClientRect(),i=I.current.lensSize*Math.min(o.width,o.height),u=t.clientX-o.left,x=t.clientY-o.top;A.active=u>-i&&x>-i&&u<o.width+i&&x<o.height+i,A.x=u-o.width/2,A.y=o.height/2-x,L()},pe=()=>{A.active=!1,L()},he=()=>{r.dpr=Math.min(window.devicePixelRatio||1,2),r.width=Math.max(1,C.clientWidth),r.height=Math.max(1,C.clientHeight),R.width=Math.round(r.width*r.dpr),R.height=Math.round(r.height*r.dpr),De(),fe(),L()};G.current={load:Ce,wake:L};const xe=new ResizeObserver(he);xe.observe(C);const Ee=new IntersectionObserver(t=>{K=t.some(o=>o.isIntersecting),K&&(O=0,L())});return Ee.observe(C),window.addEventListener("pointermove",me,{passive:!0}),document.documentElement.addEventListener("pointerleave",pe),he(),()=>{N=!1,cancelAnimationFrame(z),G.current=null,xe.disconnect(),Ee.disconnect(),window.removeEventListener("pointermove",me),document.documentElement.removeEventListener("pointerleave",pe),n.texture&&e.deleteTexture(n.texture),n.temps.forEach(t=>e.deleteTexture(t)),e.deleteTexture(Y),e.deleteFramebuffer(le),e.deleteBuffer(se),e.deleteVertexArray($),e.deleteProgram(V),e.deleteProgram(W),e.deleteProgram(j),e.deleteShader(k)}},[]),X.useEffect(()=>{G.current?.load(s||"")},[s]),X.useEffect(()=>{G.current?.wake()}),ee.jsxs("div",{ref:ae,className:`shape-blur${ne?` ${ne}`:""}`,style:Me,children:[ee.jsx("canvas",{ref:ie,className:"shape-blur__canvas","aria-hidden":"true"}),oe&&ee.jsx("div",{className:"shape-blur__content",children:oe})]})};export{Ve as default};
