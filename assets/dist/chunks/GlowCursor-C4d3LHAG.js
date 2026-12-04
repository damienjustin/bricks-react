import{r as N,j as Q}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const He=`#version 300 es
in vec2 aPosition;
uniform vec2 uTexel;
out vec2 vUv;
out vec2 vL;
out vec2 vR;
out vec2 vT;
out vec2 vB;
void main() {
  vUv = aPosition * 0.5 + 0.5;
  vL = vUv - vec2(uTexel.x, 0.0);
  vR = vUv + vec2(uTexel.x, 0.0);
  vT = vUv + vec2(0.0, uTexel.y);
  vB = vUv - vec2(0.0, uTexel.y);
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,U=`#version 300 es
precision highp float;
precision highp sampler2D;
in vec2 vUv;
in vec2 vL;
in vec2 vR;
in vec2 vT;
in vec2 vB;
out vec4 outColor;
`,We=`${U}
uniform sampler2D uTarget;
uniform float uAspect;
uniform vec2 uA;
uniform vec2 uB;
uniform float uRadius;
uniform float uWide;
uniform vec3 uValue;
uniform float uMode;
uniform float uStrength;
float erf(float x) {
  float x2 = x * x;
  float a = 0.147;
  return sign(x) * sqrt(1.0 - exp(-x2 * (1.2732395 + a * x2) / (1.0 + a * x2)));
}
float sweep(float along, float length, float across, float radius) {
  return exp(-across * across / (radius * radius)) * 0.5 * (erf(along / radius) - erf((along - length) / radius));
}
void main() {
  vec2 p = vec2(vUv.x * uAspect, vUv.y);
  vec2 a = vec2(uA.x * uAspect, uA.y);
  vec2 ab = vec2(uB.x * uAspect, uB.y) - a;
  float len = length(ab);
  vec2 dir = len > 1e-6 ? ab / len : vec2(1.0, 0.0);
  vec2 ap = p - a;
  vec3 base = texture(uTarget, vUv).xyz;
  if (uMode > 1.5) {
    float along = dot(ap, dir);
    float across = dot(ap, vec2(-dir.y, dir.x));
    if (uMode > 2.5) {
      outColor = vec4(mix(base, uValue, sweep(along, len, across, uRadius) * uStrength), 1.0);
      return;
    }
    vec3 add = vec3(uValue.xy * sweep(along, len, across, uRadius), uValue.z * sweep(along, len, across, uWide));
    outColor = vec4(base + add, 1.0);
    return;
  }
  float h = clamp(dot(ap, ab) / max(dot(ab, ab), 1e-9), 0.0, 1.0);
  vec2 d = ap - ab * h;
  float r2 = dot(d, d);
  float falloff = exp(-r2 / (uRadius * uRadius));
  float wide = exp(-r2 / (uWide * uWide));
  vec3 result = uMode > 0.5 ? mix(base, uValue, falloff * uStrength) : base + vec3(uValue.xy * falloff, uValue.z * wide);
  outColor = vec4(result, 1.0);
}`,ze=`${U}
uniform sampler2D uVelocity;
uniform sampler2D uSource;
uniform vec2 uVelocityTexel;
uniform float uDt;
uniform vec4 uDecay;
void main() {
  vec2 coord = vUv - uDt * texture(uVelocity, vUv).xy * uVelocityTexel;
  outColor = texture(uSource, coord) * uDecay;
}`,je=`${U}
uniform sampler2D uVelocity;
uniform sampler2D uSource;
uniform sampler2D uForward;
uniform sampler2D uBack;
uniform vec2 uVelocityTexel;
uniform vec2 uSourceTexel;
uniform float uDt;
uniform vec4 uDecay;
void main() {
  vec2 coord = vUv - uDt * texture(uVelocity, vUv).xy * uVelocityTexel;
  vec4 forward = texture(uForward, vUv);
  vec4 corrected = forward + 0.5 * (texture(uSource, vUv) - texture(uBack, vUv));
  vec2 base = (floor(coord / uSourceTexel - 0.5) + 0.5) * uSourceTexel;
  vec4 a = texture(uSource, base);
  vec4 b = texture(uSource, base + vec2(uSourceTexel.x, 0.0));
  vec4 c = texture(uSource, base + vec2(0.0, uSourceTexel.y));
  vec4 d = texture(uSource, base + uSourceTexel);
  vec4 low = min(min(a, b), min(c, d));
  vec4 high = max(max(a, b), max(c, d));
  outColor = clamp(corrected, low, high) * uDecay;
}`,qe=`${U}
uniform sampler2D uVelocity;
void main() {
  float left = texture(uVelocity, vL).x;
  float right = texture(uVelocity, vR).x;
  float top = texture(uVelocity, vT).y;
  float bottom = texture(uVelocity, vB).y;
  vec2 center = texture(uVelocity, vUv).xy;
  if (vL.x < 0.0) left = -center.x;
  if (vR.x > 1.0) right = -center.x;
  if (vT.y > 1.0) top = -center.y;
  if (vB.y < 0.0) bottom = -center.y;
  outColor = vec4(0.5 * (right - left + top - bottom), 0.0, 0.0, 1.0);
}`,Ye=`${U}
uniform sampler2D uSource;
uniform float uValue;
void main() {
  outColor = texture(uSource, vUv) * uValue;
}`,Ke=`${U}
uniform sampler2D uPressure;
uniform sampler2D uDivergence;
void main() {
  float left = texture(uPressure, vL).x;
  float right = texture(uPressure, vR).x;
  float top = texture(uPressure, vT).x;
  float bottom = texture(uPressure, vB).x;
  float divergence = texture(uDivergence, vUv).x;
  outColor = vec4((left + right + bottom + top - divergence) * 0.25, 0.0, 0.0, 1.0);
}`,Qe=`${U}
uniform sampler2D uPressure;
uniform sampler2D uVelocity;
void main() {
  float left = texture(uPressure, vL).x;
  float right = texture(uPressure, vR).x;
  float top = texture(uPressure, vT).x;
  float bottom = texture(uPressure, vB).x;
  vec2 velocity = texture(uVelocity, vUv).xy - vec2(right - left, top - bottom);
  outColor = vec4(velocity, 0.0, 1.0);
}`,Fe=`
uniform vec3 uColor;
uniform vec3 uSecondary;
uniform float uIntensity;
uniform float uHotspot;
vec3 shade(vec3 dye) {
  float energy = max(dye.x, 0.0);
  float heat = clamp(dye.y, 0.0, energy);
  float gas = max(dye.z, 0.0);
  float fresh = heat / max(energy, 0.0001);
  vec3 tint = mix(uSecondary, uColor, fresh);
  return (tint * energy + uSecondary * gas + vec3(heat * heat * 0.3 * uHotspot)) * uIntensity;
}
`,Je=`${U}${Fe}
uniform sampler2D uDye;
uniform vec2 uDyeTexel;
void main() {
  vec2 o = uDyeTexel * 0.5;
  vec3 light = shade(texture(uDye, vUv + vec2(-o.x, -o.y)).xyz);
  light += shade(texture(uDye, vUv + vec2(o.x, -o.y)).xyz);
  light += shade(texture(uDye, vUv + vec2(-o.x, o.y)).xyz);
  light += shade(texture(uDye, vUv + vec2(o.x, o.y)).xyz);
  outColor = vec4(light * 0.25, 1.0);
}`,Ze=`${U}
uniform sampler2D uSource;
uniform vec2 uSourceTexel;
void main() {
  vec2 o = uSourceTexel;
  vec3 color = texture(uSource, vUv).rgb * 4.0;
  color += texture(uSource, vUv + vec2(-o.x, -o.y)).rgb;
  color += texture(uSource, vUv + vec2(o.x, -o.y)).rgb;
  color += texture(uSource, vUv + vec2(-o.x, o.y)).rgb;
  color += texture(uSource, vUv + vec2(o.x, o.y)).rgb;
  outColor = vec4(color / 8.0, 1.0);
}`,et=`${U}
uniform sampler2D uSource;
uniform vec2 uSourceTexel;
void main() {
  vec2 o = uSourceTexel;
  vec3 color = texture(uSource, vUv + vec2(-o.x * 2.0, 0.0)).rgb;
  color += texture(uSource, vUv + vec2(o.x * 2.0, 0.0)).rgb;
  color += texture(uSource, vUv + vec2(0.0, -o.y * 2.0)).rgb;
  color += texture(uSource, vUv + vec2(0.0, o.y * 2.0)).rgb;
  color += texture(uSource, vUv + vec2(-o.x, -o.y)).rgb * 2.0;
  color += texture(uSource, vUv + vec2(o.x, -o.y)).rgb * 2.0;
  color += texture(uSource, vUv + vec2(-o.x, o.y)).rgb * 2.0;
  color += texture(uSource, vUv + vec2(o.x, o.y)).rgb * 2.0;
  outColor = vec4(color / 12.0, 1.0);
}`,tt=`${U}${Fe}
uniform sampler2D uDye;
uniform sampler2D uBloom;
uniform float uGlow;
uniform float uGrain;
uniform float uTime;
uniform float uLight;
float hash(vec2 p) {
  p = fract(p * vec2(123.34, 456.21));
  p += dot(p, p + 45.32);
  return fract(p.x * p.y);
}
void main() {
  vec3 dye = texture(uDye, vUv).xyz;
  vec3 light = shade(dye);
  vec3 bloom = texture(uBloom, vUv).rgb * uGlow;
  float edge = smoothstep(0.0, 0.02, min(min(vUv.x, 1.0 - vUv.x), min(vUv.y, 1.0 - vUv.y)));
  float grain = 1.0 + (hash(gl_FragCoord.xy + fract(uTime * 13.7) * 97.0) - 0.5) * uGrain * 2.0;
  if (uLight > 0.5) {
    float energy = max(dye.x, 0.0);
    float heat = clamp(dye.y, 0.0, energy);
    float gas = max(dye.z, 0.0);
    float fresh = heat / max(energy, 0.0001);
    vec3 tint = mix(uSecondary, uColor, fresh);
    float halo = dot(bloom, vec3(0.2126, 0.7152, 0.0722));
    float density = 1.0 - exp(-((energy * 1.1 + gas * 0.8) * uIntensity + halo * 0.25));
    float tone = dot(tint, vec3(0.2126, 0.7152, 0.0722));
    vec3 ink = tint * min(1.0, 0.5 / max(tone, 0.001)) * mix(0.95, 0.72, smoothstep(0.5, 3.0, energy));
    ink = mix(ink, vec3(1.0), clamp(heat * heat * 0.05 * uHotspot, 0.0, 0.45));
    density = clamp(density * grain, 0.0, 1.0) * edge;
    outColor = vec4(ink * density, density);
  } else {
    vec3 color = 1.0 - exp(-(light + bloom) * grain);
    color *= edge;
    outColor = vec4(color, max(color.r, max(color.g, color.b)));
  }
}`,Ae={low:{sim:96,dye:384},medium:{sim:128,dye:576},high:{sim:160,dye:768}},ot=20,rt=.75,Ue=5,J=(v,p,T)=>Math.min(T,Math.max(p,v)),Me=(v,p,T)=>{const m=v.createShader(p);return m?(v.shaderSource(m,T),v.compileShader(m),v.getShaderParameter(m,v.COMPILE_STATUS)?m:(v.deleteShader(m),null)):null},it=([v,p,T])=>{const m=Math.max(v,p,T),w=Math.min(v,p,T),b=m-w;let M=0;return b>0&&(m===v?M=(p-T)/b%6:m===p?M=(T-v)/b+2:M=(v-p)/b+4),[(M*60+360)%360,m>0?b/m:0,m]},nt=(v,p,T)=>{const m=(v%360+360)%360/60,w=T*p,b=w*(1-Math.abs(m%2-1)),M=T-w,[k,X,H]=m<1?[w,b,0]:m<2?[b,w,0]:m<3?[0,w,b]:m<4?[0,b,w]:m<5?[b,0,w]:[w,0,b];return[k+M,X+M,H+M]},ct=({color:v="#5f8bff",secondaryColor:p,intensity:T=1.3,trailWidth:m=3,linger:w=1.4,glow:b=1.2,hotspot:M=.8,followSpeed:k=.6,grain:X=0,clickBurst:H=!0,quality:Z="high",theme:ee="dark",blendMode:Pe,maxDevicePixelRatio:Le=2,enabled:Be=!0,children:te,className:oe="",style:Ce,...Ve})=>{const re=N.useRef(null),ie=N.useRef(null),V=N.useRef(null);V.current={color:String(v),secondaryColor:p?String(p):"",intensity:Math.max(0,T),trailWidth:J(m,.5,40),linger:J(w,.1,10),glow:Math.max(0,b),hotspot:Math.max(0,M),followSpeed:J(k,0,1),grain:Math.max(0,X),clickBurst:H,quality:Ae[Z]?Z:"high",theme:ee,maxDevicePixelRatio:Le,enabled:Be},N.useEffect(()=>{const P=re.current,y=ie.current,e=y?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!P||!y||!e||!e.getExtension("EXT_color_buffer_float"))return;const W=Me(e,e.VERTEX_SHADER,He);if(!W)return;const D=t=>{const i=Me(e,e.FRAGMENT_SHADER,t),o=e.createProgram();if(!i||!o)return null;if(e.attachShader(o,W),e.attachShader(o,i),e.bindAttribLocation(o,0,"aPosition"),e.linkProgram(o),e.deleteShader(i),!e.getProgramParameter(o,e.LINK_STATUS))return e.deleteProgram(o),null;const r={},a=e.getProgramParameter(o,e.ACTIVE_UNIFORMS);for(let u=0;u<a;u++){const l=e.getActiveUniform(o,u);l&&(r[l.name]=e.getUniformLocation(o,l.name))}return{program:o,uniforms:r}},ne={splat:D(We),advect:D(ze),maccormack:D(je),divergence:D(qe),scale:D(Ye),pressure:D(Ke),gradient:D(Qe),prefilter:D(Je),down:D(Ze),up:D(et),display:D(tt)};if(Object.values(ne).some(t=>!t))return;const R=ne,z=e.createVertexArray(),ae=e.createBuffer();e.bindVertexArray(z),e.bindBuffer(e.ARRAY_BUFFER,ae),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);const j=document.createElement("canvas");j.width=1,j.height=1;const L=j.getContext("2d",{willReadFrequently:!0}),_=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,n={width:1,height:1,ratio:1,colorKey:"",color:[.37,.55,1],secondary:[.25,.3,1],pointer:{x:0,y:0,inside:!1},emitter:{x:0,y:0,vx:0,vy:0,px:0,py:0},ready:!1,bursts:[],active:-1/0,time:0,allocated:"",targets:null};let I=0,B=0,q=!0,$=!0;const ue=(t,i)=>{if(!L||!t)return i;const o=/^[0-9a-f]{3,8}$/i.test(t)?`#${t}`:t;L.clearRect(0,0,1,1),L.fillStyle="#000000",L.fillStyle=o,L.fillRect(0,0,1,1);const[r,a,u]=L.getImageData(0,0,1,1).data;return[r/255,a/255,u/255]},Ie=t=>{const i=`${t.color}|${t.secondaryColor}`;if(i!==n.colorKey)if(n.colorKey=i,n.color=ue(t.color,[.37,.55,1]),t.secondaryColor)n.secondary=ue(t.secondaryColor,n.color);else{const[o,r,a]=it(n.color);n.secondary=nt(o+8,Math.min(1,r*1.1+.05),a)}},C=(t,i,o,r,a)=>{const u=e.createTexture();e.bindTexture(e.TEXTURE_2D,u),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,a),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,a),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.texImage2D(e.TEXTURE_2D,0,o,t,i,0,r,e.HALF_FLOAT,null);const l=e.createFramebuffer();return e.bindFramebuffer(e.FRAMEBUFFER,l),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,u,0),e.viewport(0,0,t,i),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),{texture:u,fbo:l,width:t,height:i,texel:[1/t,1/i]}},Y=(t,i,o,r,a)=>{let u=C(t,i,o,r,a),l=C(t,i,o,r,a);return{get read(){return u},get write(){return l},swap(){const d=u;u=l,l=d},targets(){return[u,l]}}},Oe=t=>{e.deleteTexture(t.texture),e.deleteFramebuffer(t.fbo)},ce=()=>{const t=n.targets;t&&([...t.velocity.targets(),...t.dye.targets(),...t.pressure.targets(),t.divergence,t.forward,t.back,...t.bloom].forEach(Oe),n.targets=null)},Ge=()=>{const t=n.targets;t&&(e.clearColor(0,0,0,0),[...t.velocity.targets(),...t.dye.targets(),...t.pressure.targets()].forEach(i=>{e.bindFramebuffer(e.FRAMEBUFFER,i.fbo),e.clear(e.COLOR_BUFFER_BIT)}))},le=()=>{const t=V.current,i=`${t.quality}|${n.width}|${n.height}|${y.width}|${y.height}`;if(i===n.allocated&&n.targets)return;ce(),n.allocated=i;const o=Ae[t.quality],r=n.width/n.height,a=g=>r>=1?[Math.round(g*r),g]:[g,Math.round(g/r)],[u,l]=a(o.sim);let[d,h]=a(o.dye);const s=Math.min(1,y.width/d,y.height/h);d=Math.max(2,Math.round(d*s)),h=Math.max(2,Math.round(h*s));const c=[];let x=d>>1,A=h>>1;for(let g=0;g<Ue;g++)c.push(C(Math.max(1,x),Math.max(1,A),e.RGBA16F,e.RGBA,e.LINEAR)),x>>=1,A>>=1;n.targets={velocity:Y(u,l,e.RG16F,e.RG,e.LINEAR),dye:Y(d,h,e.RGBA16F,e.RGBA,e.LINEAR),forward:C(d,h,e.RGBA16F,e.RGBA,e.LINEAR),back:C(d,h,e.RGBA16F,e.RGBA,e.LINEAR),pressure:Y(u,l,e.R16F,e.RED,e.NEAREST),divergence:C(u,l,e.R16F,e.RED,e.NEAREST),bloom:c}};let K=!1;const se=()=>{const t=V.current,i=Math.max(1,P.clientWidth),o=Math.max(1,P.clientHeight),r=Math.min(window.devicePixelRatio||1,Math.max(.5,t.maxDevicePixelRatio||2)),a=Math.max(1,Math.round(i*r)),u=Math.max(1,Math.round(o*r));(y.width!==a||y.height!==u)&&(y.width=a,y.height=u),n.width=i,n.height=o,n.ratio=r,le()},fe=()=>{K=!0,F()},E=t=>{t?(e.bindFramebuffer(e.FRAMEBUFFER,t.fbo),e.viewport(0,0,t.width,t.height)):(e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,y.width,y.height)),e.drawArrays(e.TRIANGLES,0,3)},S=(t,i)=>(e.useProgram(t.program),t.uniforms.uTexel&&e.uniform2f(t.uniforms.uTexel,i[0],i[1]),t.uniforms),f=(t,i)=>(e.activeTexture(e.TEXTURE0+t),e.bindTexture(e.TEXTURE_2D,i.texture),t),O=(t,i,o,r,a,u,l,d,h,s=u)=>{const c=S(R.splat,t.read.texel);e.uniform1i(c.uTarget,f(0,t.read)),e.uniform1f(c.uAspect,n.width/n.height),e.uniform2f(c.uA,i/n.width,1-o/n.height),e.uniform2f(c.uB,r/n.width,1-a/n.height),e.uniform1f(c.uRadius,u/n.height),e.uniform1f(c.uWide,s/n.height),e.uniform3f(c.uValue,l[0],l[1],l[2]),e.uniform1f(c.uMode,d),e.uniform1f(c.uStrength,h),E(t.write),t.swap()},de=(t,i)=>{const{velocity:o}=n.targets;return[t*o.read.width/n.width,-i*o.read.height/n.height]},me=t=>Math.max(t.trailWidth*.5,n.height/n.targets.dye.read.height*.9),$e=(t,i,o)=>{const{emitter:r,pointer:a}=n,{velocity:u,dye:l}=n.targets;if(r.px=r.x,r.py=r.y,_||t.followSpeed>=1)r.x=a.x,r.y=a.y;else{const x=10+t.followSpeed*50,A=Math.max(1,Math.ceil(i/.004)),g=i/A;for(let G=0;G<A;G++)r.vx+=(x*x*(a.x-r.x)-2*x*r.vx)*g,r.vy+=(x*x*(a.y-r.y)-2*x*r.vy)*g,r.x+=r.vx*g,r.y+=r.vy*g}const d=r.x-r.px,h=r.y-r.py;if(Math.hypot(d,h)<.05||!t.enabled)return;const c=me(t);if(!_){const x=de(d/Math.max(i,.001),h/Math.max(i,.001));O(u,r.px,r.py,r.x,r.y,c*4+18,[x[0],x[1],0],3,rt*.6)}O(l,r.px,r.py,r.x,r.y,c,[5.6,5.6,.7],2,1,c*5+6),n.active=o},Ne=(t,i,o,r)=>{const{velocity:a,dye:u}=n.targets,l=me(t),d=6,h=Math.random()*Math.PI*2;for(let s=0;s<d;s++){const c=h+s/d*Math.PI*2+(Math.random()-.5)*.5,x=Math.cos(c),A=Math.sin(c),g=20+Math.random()*14,G=i+x*3,Te=o+A*3,Se=i+x*g,we=o+A*g;if(!_){const De=de(Math.cos(c+.6)*760,Math.sin(c+.6)*760);O(a,G,Te,Se,we,18,[De[0],De[1],0],1,.9)}O(u,G,Te,Se,we,l*1.1,[2.4,2.4,.3],0,1,l*5+6)}O(u,i,o,i+.01,o,l*2.2,[1.8,1.8,.4],0,1,l*7+10),n.active=r},ke=(t,i)=>{const{velocity:o,dye:r,pressure:a,divergence:u}=n.targets;if(!_){let c=S(R.divergence,o.read.texel);e.uniform1i(c.uVelocity,f(0,o.read)),E(u),c=S(R.scale,a.read.texel),e.uniform1i(c.uSource,f(0,a.read)),e.uniform1f(c.uValue,.8),E(a.write),a.swap(),c=S(R.pressure,a.read.texel),e.uniform1i(c.uDivergence,f(1,u));for(let A=0;A<ot;A++)e.uniform1i(c.uPressure,f(0,a.read)),E(a.write),a.swap();c=S(R.gradient,o.read.texel),e.uniform1i(c.uPressure,f(0,a.read)),e.uniform1i(c.uVelocity,f(1,o.read)),E(o.write),o.swap(),c=S(R.advect,o.read.texel),e.uniform2f(c.uVelocityTexel,o.read.texel[0],o.read.texel[1]),e.uniform1i(c.uVelocity,f(0,o.read)),e.uniform1i(c.uSource,f(0,o.read)),e.uniform1f(c.uDt,i);const x=Math.exp(-i*1.2);e.uniform4f(c.uDecay,x,x,1,1),E(o.write),o.swap()}const l=[Math.exp(-i*4.6/(t.linger*.8)),Math.exp(-i*4.6/(t.linger*.2)),Math.exp(-i*4.6/(t.linger*1.2)),1],{forward:d,back:h}=n.targets;if(_){const c=S(R.advect,r.read.texel);e.uniform2f(c.uVelocityTexel,o.read.texel[0],o.read.texel[1]),e.uniform1i(c.uVelocity,f(0,o.read)),e.uniform1i(c.uSource,f(1,r.read)),e.uniform1f(c.uDt,0),e.uniform4f(c.uDecay,l[0],l[1],l[2],l[3]),E(r.write),r.swap();return}let s=S(R.advect,r.read.texel);e.uniform2f(s.uVelocityTexel,o.read.texel[0],o.read.texel[1]),e.uniform1i(s.uVelocity,f(0,o.read)),e.uniform1i(s.uSource,f(1,r.read)),e.uniform1f(s.uDt,i),e.uniform4f(s.uDecay,1,1,1,1),E(d),e.uniform1i(s.uSource,f(1,d)),e.uniform1f(s.uDt,-i),E(h),s=S(R.maccormack,r.read.texel),e.uniform2f(s.uVelocityTexel,o.read.texel[0],o.read.texel[1]),e.uniform2f(s.uSourceTexel,r.read.texel[0],r.read.texel[1]),e.uniform1i(s.uVelocity,f(0,o.read)),e.uniform1i(s.uSource,f(1,r.read)),e.uniform1i(s.uForward,f(2,d)),e.uniform1i(s.uBack,f(3,h)),e.uniform1f(s.uDt,i),e.uniform4f(s.uDecay,l[0],l[1],l[2],l[3]),E(r.write),r.swap()},ve=(t,i)=>{e.uniform3f(t.uColor,n.color[0],n.color[1],n.color[2]),e.uniform3f(t.uSecondary,n.secondary[0],n.secondary[1],n.secondary[2]),e.uniform1f(t.uIntensity,i.intensity),e.uniform1f(t.uHotspot,i.hotspot)},Xe=t=>{const{dye:i,bloom:o}=n.targets;if(t.glow>0){let a=S(R.prefilter,o[0].texel);e.uniform1i(a.uDye,f(0,i.read)),e.uniform2f(a.uDyeTexel,i.read.texel[0],i.read.texel[1]),ve(a,t),E(o[0]),a=S(R.down,o[0].texel);for(let u=1;u<o.length;u++)e.uniform1i(a.uSource,f(0,o[u-1])),e.uniform2f(a.uSourceTexel,o[u-1].texel[0],o[u-1].texel[1]),E(o[u]);e.enable(e.BLEND),e.blendFunc(e.ONE,e.ONE),a=S(R.up,o[0].texel);for(let u=o.length-1;u>0;u--)e.uniform1i(a.uSource,f(0,o[u])),e.uniform2f(a.uSourceTexel,o[u].texel[0],o[u].texel[1]),E(o[u-1]);e.disable(e.BLEND)}const r=S(R.display,[1/y.width,1/y.height]);e.uniform1i(r.uDye,f(0,i.read)),e.uniform1i(r.uBloom,f(1,o[0])),ve(r,t),e.uniform1f(r.uGlow,t.glow>0?t.glow*1.4/Ue:0),e.uniform1f(r.uGrain,t.grain),e.uniform1f(r.uTime,n.time),e.uniform1f(r.uLight,t.theme==="light"?1:0),E(null)},xe=()=>{e.bindFramebuffer(e.FRAMEBUFFER,null),e.viewport(0,0,y.width,y.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT)},he=t=>{if(I=0,K&&(K=!1,se()),!q||!$||document.hidden)return;const i=V.current,o=B?Math.min(1/30,(t-B)/1e3):1/60;B=t,n.time+=o;const r=Math.min(window.devicePixelRatio||1,Math.max(.5,i.maxDevicePixelRatio||2));for(Math.abs(r-n.ratio)>.01&&se(),le(),Ie(i),e.bindVertexArray(z),e.disable(e.BLEND),n.ready&&$e(i,o,t);n.bursts.length;){const[l,d]=n.bursts.shift();Ne(i,l,d,t)}ke(i,o),Xe(i);const a=t-n.active>i.linger*1200+900,u=Math.hypot(n.emitter.vx,n.emitter.vy)<1;if(a&&u){Ge(),xe(),B=0;return}I=requestAnimationFrame(he)},F=()=>{!I&&q&&$&&!document.hidden&&(I=requestAnimationFrame(he))},ye=t=>{const i=P.getBoundingClientRect(),o=t.clientX-i.left,r=t.clientY-i.top;if(!(o>=0&&r>=0&&o<=i.width&&r<=i.height)){n.pointer.inside&&(n.pointer.inside=!1,n.ready=!1,F());return}n.ready||(n.emitter.x=o,n.emitter.y=r,n.emitter.px=o,n.emitter.py=r,n.emitter.vx=0,n.emitter.vy=0,n.ready=!0),n.pointer.x=o,n.pointer.y=r,n.pointer.inside=!0,F()},ge=t=>{const i=V.current;if(!i.clickBurst||!i.enabled)return;const o=P.getBoundingClientRect(),r=t.clientX-o.left,a=t.clientY-o.top;r<0||a<0||r>o.width||a>o.height||(n.bursts.push([r,a]),F())},pe=()=>{n.pointer.inside=!1,n.ready=!1,F()},be=()=>{B=0,F()},Re=new ResizeObserver(()=>{fe(),F()});Re.observe(P);const Ee=new IntersectionObserver(t=>{$=t.some(i=>i.isIntersecting),$&&(B=0,F())});return Ee.observe(P),window.addEventListener("pointermove",ye,{passive:!0}),window.addEventListener("pointerdown",ge,{passive:!0}),document.documentElement.addEventListener("pointerleave",pe),document.addEventListener("visibilitychange",be),fe(),xe(),()=>{q=!1,cancelAnimationFrame(I),Re.disconnect(),Ee.disconnect(),window.removeEventListener("pointermove",ye),window.removeEventListener("pointerdown",ge),document.documentElement.removeEventListener("pointerleave",pe),document.removeEventListener("visibilitychange",be),ce(),Object.values(R).forEach(t=>e.deleteProgram(t.program)),e.deleteShader(W),e.deleteBuffer(ae),e.deleteVertexArray(z)}},[]);const _e=Pe??(ee==="light"?"normal":"screen");return Q.jsxs("div",{ref:re,className:`glow-cursor${oe?` ${oe}`:""}`,style:Ce,...Ve,children:[Q.jsx("canvas",{ref:ie,className:"glow-cursor__canvas",style:{mixBlendMode:_e},"aria-hidden":"true"}),te&&Q.jsx("div",{className:"glow-cursor__content",children:te})]})};export{ct as default};
