import{r as X,j as xt}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const Pt=512,W=2048,_t=2560*1600*2,Et=1<<18,Dt=1<<21,Ct=`#version 300 es
layout(location = 0) in vec2 a_position;
uniform vec2 u_resolution;
uniform float u_imageAspect;
uniform float u_scale;
uniform float u_rotation;
out vec2 v_imageUV;

void main() {
  gl_Position = vec4(a_position, 0.0, 1.0);
  vec2 uv = a_position * 0.5;
  float r = u_rotation * 3.14159265358979323846 / 180.0;
  mat2 turn = mat2(cos(r), sin(r), -sin(r), cos(r));
  vec2 imageBox;
  imageBox.x = min(u_resolution.x / u_imageAspect, u_resolution.y) * u_imageAspect;
  imageBox.y = imageBox.x / u_imageAspect;
  v_imageUV = uv * (u_resolution / imageBox) / u_scale;
  v_imageUV.x *= u_imageAspect;
  v_imageUV = turn * v_imageUV;
  v_imageUV.x /= u_imageAspect;
  v_imageUV += 0.5;
  v_imageUV.y = 1.0 - v_imageUV.y;
}`,Xt=`#version 300 es
precision highp float;

uniform sampler2D u_image;
uniform vec2 u_resolution;
uniform float u_time;
uniform vec4 u_colorBack;
uniform vec4 u_colorTint;
uniform float u_softness;
uniform float u_repetition;
uniform float u_shiftRed;
uniform float u_shiftBlue;
uniform float u_distortion;
uniform float u_contour;
uniform float u_angle;
uniform vec2 u_tilt;
uniform float u_reveal;
uniform float u_light;

in vec2 v_imageUV;

out vec4 fragColor;

#define PI 3.14159265358979323846

vec2 rotate(vec2 uv, float th) {
  return mat2(cos(th), sin(th), -sin(th), cos(th)) * uv;
}

vec3 permute(vec3 x) { return mod(((x * 34.0) + 1.0) * x, 289.0); }

float snoise(vec2 v) {
  const vec4 C = vec4(0.211324865405187, 0.366025403784439, -0.577350269189626, 0.024390243902439);
  vec2 i = floor(v + dot(v, C.yy));
  vec2 x0 = v - i + dot(i, C.xx);
  vec2 i1 = (x0.x > x0.y) ? vec2(1.0, 0.0) : vec2(0.0, 1.0);
  vec4 x12 = x0.xyxy + C.xxzz;
  x12.xy -= i1;
  i = mod(i, 289.0);
  vec3 p = permute(permute(i.y + vec3(0.0, i1.y, 1.0)) + i.x + vec3(0.0, i1.x, 1.0));
  vec3 m = max(0.5 - vec3(dot(x0, x0), dot(x12.xy, x12.xy), dot(x12.zw, x12.zw)), 0.0);
  m = m * m;
  m = m * m;
  vec3 x = 2.0 * fract(p * C.www) - 1.0;
  vec3 h = abs(x) - 0.5;
  vec3 ox = floor(x + 0.5);
  vec3 a0 = x - ox;
  m *= 1.79284291400159 - 0.85373472095314 * (a0 * a0 + h * h);
  vec3 g;
  g.x = a0.x * x0.x + h.x * x0.y;
  g.yz = a0.yz * x12.xz + h.yz * x12.yw;
  return 130.0 * dot(m, g);
}

float getColorChanges(float c1, float c2, float stripe, vec3 w, float blur, float bump, float tint) {
  float ch = mix(c2, c1, smoothstep(0.0, 2.0 * blur, stripe));
  float border = w[0];
  ch = mix(ch, c2, smoothstep(border, border + 2.0 * blur, stripe));
  bump = smoothstep(0.2, 0.8, bump);
  border = w[0] + 0.4 * (1.0 - bump) * w[1];
  ch = mix(ch, c1, smoothstep(border, border + 2.0 * blur, stripe));
  border = w[0] + 0.5 * (1.0 - bump) * w[1];
  ch = mix(ch, c2, smoothstep(border, border + 2.0 * blur, stripe));
  border = w[0] + w[1];
  ch = mix(ch, c1, smoothstep(border, border + 2.0 * blur, stripe));
  float gradientT = (stripe - w[0] - w[1]) / w[2];
  float gradient = mix(c1, c2, smoothstep(0.0, 1.0, gradientT));
  ch = mix(ch, gradient, smoothstep(border, border + 0.5 * blur, stripe));
  ch = mix(ch, 1.0 - min(1.0, (1.0 - ch) / max(tint, 0.0001)), u_colorTint.a);
  return ch;
}

float getImgFrame(vec2 uv, float th) {
  float frame = 1.0;
  frame *= smoothstep(0.0, th, uv.y);
  frame *= 1.0 - smoothstep(1.0 - th, 1.0, uv.y);
  frame *= smoothstep(0.0, th, uv.x);
  frame *= 1.0 - smoothstep(1.0 - th, 1.0, uv.x);
  return frame;
}

float blurEdge3x3(sampler2D tex, vec2 uv, vec2 dudx, vec2 dudy, float radius, float centerSample) {
  vec2 texel = 1.0 / vec2(textureSize(tex, 0));
  vec2 r = radius * texel;
  float sum = 4.0 * centerSample;
  sum += 2.0 * textureGrad(tex, uv + vec2(0.0, -r.y), dudx, dudy).r;
  sum += 2.0 * textureGrad(tex, uv + vec2(0.0, r.y), dudx, dudy).r;
  sum += 2.0 * textureGrad(tex, uv + vec2(-r.x, 0.0), dudx, dudy).r;
  sum += 2.0 * textureGrad(tex, uv + vec2(r.x, 0.0), dudx, dudy).r;
  sum += textureGrad(tex, uv + vec2(-r.x, -r.y), dudx, dudy).r;
  sum += textureGrad(tex, uv + vec2(r.x, -r.y), dudx, dudy).r;
  sum += textureGrad(tex, uv + vec2(-r.x, r.y), dudx, dudy).r;
  sum += textureGrad(tex, uv + vec2(r.x, r.y), dudx, dudy).r;
  return sum / 16.0;
}

void main() {
  const float firstFrameOffset = 2.8;
  float t = 0.3 * (u_time + firstFrameOffset);

  vec2 uv = v_imageUV;
  vec2 dudx = dFdx(v_imageUV);
  vec2 dudy = dFdy(v_imageUV);
  vec4 img = textureGrad(u_image, uv, dudx, dudy);

  float cycleWidth = u_repetition;

  vec2 rotatedUV = uv - vec2(0.5);
  float angle = (-u_angle + 70.0) * PI / 180.0;
  float cosA = cos(angle);
  float sinA = sin(angle);
  rotatedUV = vec2(rotatedUV.x * cosA - rotatedUV.y * sinA, rotatedUV.x * sinA + rotatedUV.y * cosA) + vec2(0.5);

  float edge = blurEdge3x3(u_image, uv, dudx, dudy, 6.0, img.r);
  edge = pow(edge, 1.6);
  edge *= smoothstep(0.0, 0.4, u_contour);

  float opacity = img.g * getImgFrame(v_imageUV, 0.0);
  float depth = img.r;

  float diagBLtoTR = rotatedUV.x - rotatedUV.y;
  float diagTLtoBR = rotatedUV.x + rotatedUV.y;

  vec3 color1 = mix(vec3(0.98, 0.98, 1.0), vec3(0.9, 0.9, 0.93), u_light);
  vec3 color2 = vec3(0.1, 0.1, 0.1 + 0.1 * smoothstep(0.7, 1.3, diagTLtoBR));

  vec2 gradUV = uv - 0.5 - u_tilt * vec2(0.18, -0.12);
  float dist = length(gradUV + vec2(0.0, 0.2 * diagBLtoTR));
  gradUV = rotate(gradUV, (0.25 - 0.2 * diagBLtoTR) * PI);
  float direction = gradUV.x;

  float bump = pow(1.8 * dist, 1.2);
  bump = 1.0 - bump;
  bump *= pow(uv.y, 0.3);

  float thinStrip1 = 0.12 / cycleWidth * (1.0 - 0.4 * bump);
  float thinStrip2 = 0.07 / cycleWidth * (1.0 + 0.4 * bump);
  float wideStrip = 1.0 - thinStrip1 - thinStrip2;

  float noise = snoise(uv - t);
  edge += (1.0 - edge) * u_distortion * noise;

  direction += diagBLtoTR;
  direction -= 2.0 * noise * diagBLtoTR * (smoothstep(0.0, 1.0, edge) * (1.0 - smoothstep(0.0, 1.0, edge)));
  direction *= mix(1.0, 1.0 - edge, smoothstep(0.5, 1.0, u_contour));
  direction -= 1.7 * edge * smoothstep(0.5, 1.0, u_contour);
  direction += 0.2 * pow(u_contour, 4.0) * (1.0 - smoothstep(0.0, 1.0, edge));

  bump *= clamp(pow(uv.y, 0.1), 0.3, 1.0);
  direction *= 0.1 + (1.1 - edge) * bump;
  direction *= 0.4 + 0.6 * (1.0 - smoothstep(0.5, 1.0, edge));
  direction += 0.18 * (smoothstep(0.1, 0.2, uv.y) * (1.0 - smoothstep(0.2, 0.4, uv.y)));
  direction += 0.03 * (smoothstep(0.1, 0.2, 1.0 - uv.y) * (1.0 - smoothstep(0.2, 0.4, 1.0 - uv.y)));
  direction *= 0.5 + 0.5 * pow(uv.y, 2.0);
  direction *= cycleWidth;
  direction -= t + dot(u_tilt, vec2(0.35, 0.2));

  float colorDispersion = clamp(1.0 - bump, 0.0, 1.0);
  float dispersionRed = colorDispersion;
  dispersionRed += 0.03 * bump * noise;
  dispersionRed += 5.0 * (smoothstep(-0.1, 0.2, uv.y) * (1.0 - smoothstep(0.1, 0.5, uv.y))) * (smoothstep(0.4, 0.6, bump) * (1.0 - smoothstep(0.4, 1.0, bump)));
  dispersionRed -= diagBLtoTR;

  float dispersionBlue = colorDispersion * 1.3;
  dispersionBlue += (smoothstep(0.0, 0.4, uv.y) * (1.0 - smoothstep(0.1, 0.8, uv.y))) * (smoothstep(0.4, 0.6, bump) * (1.0 - smoothstep(0.4, 0.8, bump)));
  dispersionBlue -= 0.2 * edge;

  dispersionRed *= u_shiftRed / 20.0;
  dispersionBlue *= u_shiftBlue / 20.0;

  float softness = 0.05 * u_softness;
  float blur = softness + 0.5 * smoothstep(1.0, 10.0, u_repetition) * smoothstep(0.0, 1.0, edge);
  float smallCanvas = 1.0 - smoothstep(100.0, 500.0, min(u_resolution.x, u_resolution.y));
  blur += smallCanvas * smoothstep(0.0, 1.0, edge);
  float rExtraBlur = softness * (0.05 + 0.1 * (u_shiftRed / 20.0) * bump);
  float gExtraBlur = softness * 0.05 / max(0.001, abs(1.0 - diagBLtoTR));

  vec3 w = vec3(thinStrip1 * cycleWidth, thinStrip2 * cycleWidth, wideStrip);
  w[1] -= 0.02 * smoothstep(0.0, 1.0, edge + bump);
  float stripeR = fract(direction + dispersionRed);
  float r = getColorChanges(color1.r, color2.r, stripeR, w, blur + fwidth(stripeR) + rExtraBlur, bump, u_colorTint.r);
  float stripeG = fract(direction);
  float g = getColorChanges(color1.g, color2.g, stripeG, w, blur + fwidth(stripeG) + gExtraBlur, bump, u_colorTint.g);
  float stripeB = fract(direction - dispersionBlue);
  float b = getColorChanges(color1.b, color2.b, stripeB, w, blur + fwidth(stripeB), bump, u_colorTint.b);

  vec3 sheen = mix(vec3(1.0), u_colorTint.rgb, 0.45 * u_colorTint.a);
  r *= sheen.r;
  g *= sheen.g;
  b *= sheen.b;

  float rim = smoothstep(0.78, 1.0, depth) * u_light;
  r *= 1.0 - rim * 0.62;
  g *= 1.0 - rim * 0.62;
  b *= 1.0 - rim * 0.58;

  float pour = u_reveal * 1.25 - 0.1;
  opacity *= smoothstep(1.0 - pour, 1.15 - pour, depth) * smoothstep(0.0, 0.25, u_reveal);

  vec3 color = vec3(r, g, b) * opacity;
  vec3 back = u_colorBack.rgb * u_colorBack.a;
  color += back * (1.0 - opacity);
  opacity += u_colorBack.a * (1.0 - opacity);
  color += 1.0 / 256.0 * (fract(sin(dot(0.014 * gl_FragCoord.xy, vec2(12.9898, 78.233))) * 43758.5453123) - 0.5);
  fragColor = vec4(color, opacity);
}`,R=(o,r,c)=>Math.min(c,Math.max(r,o)),bt=(()=>{let o=null;return(r,c)=>{if(typeof document>"u"||(o??(o=document.createElement("canvas").getContext("2d",{willReadFrequently:!0})),!o))return c;o.clearRect(0,0,1,1),o.fillStyle="rgba(0, 0, 0, 0)",o.fillStyle=String(r),o.fillRect(0,0,1,1);const[n,m,h,u]=o.getImageData(0,0,1,1).data;return[n/255,m/255,h/255,u/255]}})(),Lt=o=>new Promise((r,c)=>{const n=new Image;n.crossOrigin="anonymous",n.onload=()=>r(n),n.onerror=()=>c(new Error("MetallicPaint: failed to load the image")),n.src=o}),Vt=async o=>{if(/\.svg($|[?#])/i.test(o)||o.startsWith("data:image/svg+xml"))return!0;if(!o.startsWith("blob:"))return!1;try{return(await(await fetch(o)).blob()).type==="image/svg+xml"}catch{return!1}},Ft=async o=>{const[r,c]=await Promise.all([Lt(o),Vt(o)]);let n=r.naturalWidth||r.width||W,m=r.naturalHeight||r.height||W;const h=Math.max(n,m),u=c?W/h:R(1024/h,1,W/h);n=Math.max(1,Math.round(n*u)),m=Math.max(1,Math.round(m*u));const f=document.createElement("canvas");f.width=n,f.height=m;const g=f.getContext("2d",{willReadFrequently:!0});g.drawImage(r,0,0,n,m);const i=g.getImageData(0,0,n,m);let l=!0;for(let s=3;s<i.data.length;s+=4)if(i.data[s]<250){l=!1;break}if(l){for(let s=0;s<i.data.length;s+=4){const p=Math.min(i.data[s],i.data[s+1],i.data[s+2]);i.data[s+3]=Math.round(R((250-p)/30,0,1)*255)}g.putImageData(i,0,0)}return f},Gt=async(o,r,c)=>{const m=`${c} 320px ${r}`;try{await document.fonts?.load(m,o)}catch{return null}const h=document.createElement("canvas").getContext("2d");h.font=m;const u=h.measureText(o),f=u.actualBoundingBoxAscent||320*.8,g=u.actualBoundingBoxDescent||320*.2,i=u.actualBoundingBoxLeft||0,l=u.actualBoundingBoxRight||u.width,s=320*.12,p=document.createElement("canvas");p.width=Math.ceil(i+l+s*2),p.height=Math.ceil(f+g+s*2);const I=p.getContext("2d");return I.font=m,I.fillStyle="#000",I.textBaseline="alphabetic",I.fillText(o,s+i,s+f),p},D=()=>new Promise(o=>{const r=new MessageChannel;r.port1.onmessage=()=>{r.port1.close(),o()},r.port2.postMessage(0)}),Nt=(o,r,c)=>{const n=[];for(let i=0;i<c;i++)for(let l=0;l<r;l++){const s=i*r+l;if(!o[s])continue;l===0||i===0||l===r-1||i===c-1||!o[s-1]||!o[s+1]||!o[s-r]||!o[s+r]||!o[s-r-1]||!o[s-r+1]||!o[s+r-1]||!o[s+r+1]||n.push(s)}const m=new Float32Array(r*c),h=[],u=[];return n.forEach(i=>(i%r+Math.floor(i/r))%2===0?h.push(i):u.push(i)),{field:m,red:h,black:u,relax:i=>{for(let l=0;l<i.length;l++){const s=i[l],p=m[s+1]+m[s-1]+m[s-r]+m[s+r];m[s]=1.9*((.01+p)/4)-.9*m[s]}},peak:()=>{let i=0;return n.forEach(l=>{m[l]>i&&(i=m[l])}),i||1}}},Yt=async(o,r,c,n)=>{const{field:m,red:h,black:u,relax:f,peak:g}=Nt(o,r,c);if(await D(),!n())return null;const i=R(Math.floor(Dt/Math.max(1,h.length+u.length)),1,8);for(let l=0;l<40;l++)if(f(h),f(u),l%i===i-1&&l<39&&(await D(),!n()))return null;return{field:m,peak:g()}},Ot=(o,r,c)=>{const n=document.createElement("canvas");n.width=r,n.height=c;const m=n.getContext("2d",{willReadFrequently:!0});m.drawImage(o,0,0,r,c);const h=m.getImageData(0,0,r,c).data,u=new Uint8Array(r*c);for(let f=0;f<u.length;f++)u[f]=h[f*4+3]>0?1:0;return{small:n,smallCtx:m,mask:u}},qt=async({small:o,smallCtx:r,mask:c},{field:n,peak:m},h,u,f,g,i)=>{const l=r.createImageData(h,u);for(let b=0;b<c.length;b++){const T=b*4,F=c[b]?255*(1-n[b]/m):255;l.data[T]=F,l.data[T+1]=F,l.data[T+2]=F,l.data[T+3]=c[b]?255:0}r.putImageData(l,0,0);const s=document.createElement("canvas");s.width=f,s.height=g;const p=s.getContext("2d",{willReadFrequently:!0});if(p.imageSmoothingEnabled=!0,p.imageSmoothingQuality="high",f<=h||g<=u)return p.drawImage(o,0,0,h,u,0,0,f,g),p.getImageData(0,0,f,g);const I=p.createImageData(f,g),O=Math.max(1,Math.floor(Et/f));for(let b=0;b<g;b+=O){const T=Math.min(O,g-b);if(p.save(),p.beginPath(),p.rect(0,b,f,T),p.clip(),p.drawImage(o,0,0,h,u,0,0,f,g),p.restore(),I.data.set(p.getImageData(0,b,f,T).data,b*f*4),b+T<g&&(await D(),!i()))return null}return I},zt=async(o,r,c,n,m)=>{const h=r.getContext("2d",{willReadFrequently:!0}).getImageData(0,0,c,n).data,u=[c,n,-1,-1],f=Math.max(1,Math.floor(Et/c));for(let g=0,i=0;g<n;g++){if(g&&g%f===0&&(await D(),!m()))return null;for(let l=0;l<c;l++,i+=4){const s=h[i+3];s===0?(o.data[i]=255,o.data[i+1]=0):(o.data[i]=o.data[i+3]===0?0:o.data[i],o.data[i+1]=s,l<u[0]&&(u[0]=l),l>u[2]&&(u[2]=l),g<u[1]&&(u[1]=g),u[3]=g),o.data[i+2]=255,o.data[i+3]=255}}return u},kt=async(o,r)=>{if(await D(),!r())return null;const c=o.width,n=o.height,m=Pt/Math.min(c,n),h=Math.max(2,Math.round(c*m)),u=Math.max(2,Math.round(n*m)),f=Ot(o,h,u);if(await D(),!r())return null;const g=await Yt(f.mask,h,u,r);if(!g||(await D(),!r()))return null;const i=await qt(f,g,h,u,c,n,r);if(!i||(await D(),!r()))return null;const l=await zt(i,o,c,n,r);return l?{image:i,bounds:l}:null},yt=(o,r,c)=>{const n=o.createShader(r);return n?(o.shaderSource(n,c),o.compileShader(n),n):null};function $t({imageSrc:o,text:r,fontFamily:c="system-ui, sans-serif",fontWeight:n=800,color:m="#ffffff",backgroundColor:h="transparent",density:u=2,softness:f=.1,dispersion:g=.3,distortion:i=.07,edgeBend:l=.6,angle:s=70,speed:p=1,scale:I=.6,rotation:O=0,mouseTilt:b=.5,lightMode:T=!1,intro:F=!0,paused:Rt=!1,dpr:Tt,className:Mt="",style:At}){const Z=X.useRef(null),J=X.useRef(null),S=X.useRef(null),G=X.useRef(null);return G.current={tint:bt(m,[1,1,1,1]),back:bt(h,[0,0,0,0]),density:R(u,.5,12),softness:R(f,0,1),dispersion:R(g,-1,1),distortion:R(i,0,1),edgeBend:R(l,0,1),angle:s,speed:p,scale:Math.max(.05,I),rotation:O,mouseTilt:R(b,0,1.5),lightMode:T,intro:F,paused:Rt,dpr:Tt},X.useEffect(()=>{const y=Z.current,w=J.current;if(!y||!w)return;const t=w.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1});if(!t)return;const q=t.getExtension("KHR_parallel_shader_compile"),N=yt(t,t.VERTEX_SHADER,Ct),Y=yt(t,t.FRAGMENT_SHADER,Xt),E=t.createProgram();if(!N||!Y||!E){t.deleteShader(N),t.deleteShader(Y),t.deleteProgram(E);return}t.attachShader(E,N),t.attachShader(E,Y),t.linkProgram(E);const x={},tt=()=>{const a=t.getProgramParameter(E,t.LINK_STATUS);if(t.deleteShader(N),t.deleteShader(Y),!a)return!1;t.useProgram(E);const d=t.getProgramParameter(E,t.ACTIVE_UNIFORMS);for(let v=0;v<d;v++){const _=t.getActiveUniform(E,v);_&&(x[_.name]=t.getUniformLocation(E,_.name))}return t.uniform1i(x.u_image,0),!0};if(!q&&!tt()){t.deleteProgram(E);return}const H=t.createVertexArray(),et=t.createBuffer();t.bindVertexArray(H),t.bindBuffer(t.ARRAY_BUFFER,et),t.bufferData(t.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,1,1]),t.STATIC_DRAW),t.enableVertexAttribArray(0),t.vertexAttribPointer(0,2,t.FLOAT,!1,0,0);const $=t.createTexture();t.activeTexture(t.TEXTURE0),t.bindTexture(t.TEXTURE_2D,$),t.texImage2D(t.TEXTURE_2D,0,t.RGBA,1,1,0,t.RGBA,t.UNSIGNED_BYTE,new Uint8Array([255,0,255,255])),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_S,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_WRAP_T,t.CLAMP_TO_EDGE),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MAG_FILTER,t.LINEAR);const ot=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,e={raf:0,last:0,time:0,visible:!0,ready:!q,queued:void 0,pending:!1,hasImage:!1,imageAspect:1,imageWidth:1,imageHeight:1,bounds:null,width:0,height:0,revealStart:-1,reveal:G.current.intro&&!ot?0:1,tiltX:0,tiltY:0,velocityX:0,velocityY:0,targetX:0,targetY:0,alive:!0},j=()=>{const a=G.current,d=y.getBoundingClientRect(),v=a.dpr??Math.min(window.devicePixelRatio||1,2);let _=Math.max(v,2);const B=d.width*d.height*_*_;B>_t&&(_*=Math.sqrt(_t/B));const M=Math.max(1,Math.round(d.width*_)),A=Math.max(1,Math.round(d.height*_));M===e.width&&A===e.height||(e.width=M,e.height=A,w.width=M,w.height=A,t.viewport(0,0,M,A))},It=a=>{const d=e.bounds;if(!d||d[2]<d[0])return null;const v=e.imageAspect,_=Math.min(e.width/v,e.height)*a.scale,B=a.rotation*Math.PI/180,M=Math.cos(B),A=Math.sin(B);let V=1/0,P=-1/0,U=1/0,Q=-1/0;for(let k=0;k<4;k++){const Ut=(k&1?d[2]+1:d[0])/e.imageWidth,St=(k&2?d[3]+1:d[1])/e.imageHeight,gt=(Ut-.5)*v,ht=.5-St,pt=(M*gt+A*ht)*_+e.width/2,vt=(M*ht-A*gt)*_+e.height/2;V=Math.min(V,pt),P=Math.max(P,pt),U=Math.min(U,vt),Q=Math.max(Q,vt)}const z=8+2*_/e.imageHeight,mt=Math.max(0,Math.floor((V-z)/2)*2),ft=Math.max(0,Math.floor((U-z)/2)*2),wt=Math.min(e.width,Math.ceil((P+z)/2)*2),Bt=Math.min(e.height,Math.ceil((Q+z)/2)*2);return[mt,ft,Math.max(0,wt-mt),Math.max(0,Bt-ft)]},L=()=>{const a=G.current;if(!e.ready||e.pending||!e.hasImage){t.clearColor(0,0,0,0),t.clear(t.COLOR_BUFFER_BIT);return}t.useProgram(E),t.uniform2f(x.u_resolution,e.width,e.height),t.uniform1f(x.u_time,e.time),t.uniform1f(x.u_imageAspect,e.imageAspect),t.uniform1f(x.u_scale,a.scale),t.uniform1f(x.u_rotation,a.rotation),t.uniform4f(x.u_colorBack,a.back[0],a.back[1],a.back[2],a.back[3]),t.uniform4f(x.u_colorTint,a.tint[0],a.tint[1],a.tint[2],a.tint[3]),t.uniform1f(x.u_softness,a.softness),t.uniform1f(x.u_repetition,a.density),t.uniform1f(x.u_shiftRed,a.dispersion),t.uniform1f(x.u_shiftBlue,a.dispersion),t.uniform1f(x.u_distortion,a.distortion),t.uniform1f(x.u_contour,a.edgeBend),t.uniform1f(x.u_angle,a.angle),t.uniform2f(x.u_tilt,e.tiltX,e.tiltY),t.uniform1f(x.u_reveal,e.reveal),t.uniform1f(x.u_light,a.lightMode?1:0);const d=a.back[3]===1,v=d||a.back[3]===0?It(a):null;v&&d?t.clearColor(a.back[0],a.back[1],a.back[2],1):t.clearColor(0,0,0,0),t.clear(t.COLOR_BUFFER_BIT),!(v&&(v[2]===0||v[3]===0))&&(t.bindVertexArray(H),v?(t.enable(t.SCISSOR_TEST),t.scissor(v[0],v[1],v[2],v[3]),t.drawArrays(t.TRIANGLE_STRIP,0,4),t.disable(t.SCISSOR_TEST)):t.drawArrays(t.TRIANGLE_STRIP,0,4))},K=a=>{if(e.raf=0,!e.alive)return;const d=G.current,v=e.last?Math.min(.05,(a-e.last)/1e3):1/60;e.last=a;const _=!d.paused&&!ot&&d.speed!==0;_&&(e.time+=v*d.speed);let B=_;if(e.reveal<1&&!e.pending){e.revealStart<0&&(e.revealStart=a);const U=R((a-e.revealStart)/1600,0,1);e.reveal=1-(1-U)**3,_&&(e.time+=v*2.4*(1-U)**2),B=!0}const M=60,A=14,V=Math.max(1,Math.ceil(v/(1/240))),P=v/V;for(let U=0;U<V;U++)e.velocityX+=(M*(e.targetX*d.mouseTilt-e.tiltX)-A*e.velocityX)*P,e.velocityY+=(M*(e.targetY*d.mouseTilt-e.tiltY)-A*e.velocityY)*P,e.tiltX+=e.velocityX*P,e.tiltY+=e.velocityY*P;(Math.abs(e.targetX*d.mouseTilt-e.tiltX)>5e-4||Math.abs(e.targetY*d.mouseTilt-e.tiltY)>5e-4||Math.abs(e.velocityX)+Math.abs(e.velocityY)>5e-4)&&(B=!0),L(),B&&e.visible?e.raf=requestAnimationFrame(K):e.last=0},C=()=>{!e.raf&&e.alive&&e.visible&&(e.raf=requestAnimationFrame(K))},rt=()=>{e.alive=!1,cancelAnimationFrame(e.raf),st.disconnect(),ct.disconnect(),w.removeEventListener("webglcontextlost",ut),y.removeEventListener("pointermove",it),y.removeEventListener("pointerleave",nt),S.current===dt&&(S.current=null),t.deleteShader(N),t.deleteShader(Y),t.deleteTexture($),t.deleteBuffer(et),t.deleteVertexArray(H),t.deleteProgram(E)},at=a=>{if(e.raf=0,!!e.alive){if(q&&!t.getProgramParameter(E,q.COMPLETION_STATUS_KHR)){e.raf=requestAnimationFrame(at);return}if(!tt()){rt();return}e.ready=!0,e.queued!==void 0&&(lt(e.queued),e.queued=void 0),K(a)}},it=a=>{const d=y.getBoundingClientRect();e.targetX=R((a.clientX-d.left)/d.width*2-1,-1.2,1.2),e.targetY=R((a.clientY-d.top)/d.height*2-1,-1.2,1.2),C()},nt=()=>{e.targetX=0,e.targetY=0,C()},st=new ResizeObserver(()=>{j(),L()});st.observe(y);const ct=new IntersectionObserver(a=>{e.visible=a.some(d=>d.isIntersecting),e.visible&&C()});ct.observe(y);const ut=a=>{a.preventDefault(),e.alive=!1,cancelAnimationFrame(e.raf)};w.addEventListener("webglcontextlost",ut),y.addEventListener("pointermove",it),y.addEventListener("pointerleave",nt);const lt=a=>{if(e.pending=!1,t.bindTexture(t.TEXTURE_2D,$),a){const d=a.image;t.texImage2D(t.TEXTURE_2D,0,t.RGBA,t.RGBA,t.UNSIGNED_BYTE,d),t.generateMipmap(t.TEXTURE_2D),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR_MIPMAP_LINEAR),e.imageAspect=d.width/d.height,e.imageWidth=d.width,e.imageHeight=d.height,e.bounds=a.bounds,e.hasImage=!0}else t.texImage2D(t.TEXTURE_2D,0,t.RGBA,1,1,0,t.RGBA,t.UNSIGNED_BYTE,new Uint8Array([255,0,255,255])),t.texParameteri(t.TEXTURE_2D,t.TEXTURE_MIN_FILTER,t.LINEAR),e.imageAspect=1,e.bounds=null,e.hasImage=!1},dt={setPending:a=>{e.pending=a,a&&(e.queued=void 0),L()},setImage:a=>{if(!e.ready){e.queued=a;return}lt(a),L(),C()},wake:C,redraw:()=>{j(),L(),C()}};return S.current=dt,j(),L(),e.ready?C():e.raf=requestAnimationFrame(at),rt},[]),X.useEffect(()=>{let y=!0;const w=r?Gt(r,c,n):o?Ft(o):null;if(!w){S.current?.setImage(null);return}return S.current?.setPending(!0),w.then(t=>y&&t?kt(t,()=>y):null).then(t=>{y&&t&&S.current?.setImage(t)}).catch(()=>{y&&S.current?.setImage(null)}),()=>{y=!1}},[o,r,c,n]),X.useEffect(()=>{S.current?.redraw()}),xt.jsx("div",{ref:Z,className:`metallic-paint ${Mt}`.trim(),style:At,children:xt.jsx("canvas",{ref:J,className:"metallic-paint-canvas"})})}export{$t as default};
