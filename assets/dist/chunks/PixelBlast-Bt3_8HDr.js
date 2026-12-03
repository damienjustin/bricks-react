import{r as L,j as Le}from"./react-F6ly4Gw8.js";import"./helpers-CUz_VXi_.js";const A=10,ht=1.8,vt={square:0,circle:1,triangle:2,diamond:3,cross:4,ring:5},xt={none:0,grow:1,reveal:2},me=(a,r)=>(Math.floor(a)/2+Math.floor(r)*Math.floor(r)*.75)%1,gt=(a,r)=>(me(a/4,r/4)*.25+me(a/2,r/2))*.25+me(a,r),Rt=Array.from({length:64},(a,r)=>gt(r%8,Math.floor(r/8)).toFixed(6)).join(", "),yt=-6,Et=10,Mt=`#version 300 es
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,Oe=`
const float RANGE_MIN = ${yt.toFixed(1)};
const float RANGE_MAX = ${Et.toFixed(1)};

vec2 pack16(float value) {
  float x = floor(clamp((value - RANGE_MIN) / (RANGE_MAX - RANGE_MIN), 0.0, 1.0) * 65535.0 + 0.5);
  float hi = floor(x / 256.0);
  return vec2(hi, x - hi * 256.0) / 255.0;
}

float unpack16(vec2 c) {
  float x = floor(c.x * 255.0 + 0.5) * 256.0 + floor(c.y * 255.0 + 0.5);
  return RANGE_MIN + x / 65535.0 * (RANGE_MAX - RANGE_MIN);
}
`,Tt=`#version 300 es
precision highp float;
precision highp int;

uniform vec2 uResolution;
uniform float uTime;
uniform float uPixelSize;
uniform float uScale;
uniform float uDensity;
uniform int uEnableRipples;
uniform float uRippleSpeed;
uniform float uRippleThickness;
uniform float uRippleIntensity;
uniform vec2 uClickPos[${A}];
uniform float uClickAge[${A}];
uniform ivec2 uOrigin;
uniform vec2 uDrift;
uniform int uHover;
uniform vec2 uMouse;
uniform float uMouseRadius;
uniform float uMousePresence;
uniform float uIntro;
uniform sampler2D uPrev;
uniform float uDecay;
uniform float uFresh;

out vec4 outCell;
${Oe}
float hash11(float n) { return fract(sin(n) * 43758.5453); }

float vnoise(vec3 p) {
  vec3 ip = floor(p);
  vec3 fp = fract(p);
  float n000 = hash11(dot(ip + vec3(0.0, 0.0, 0.0), vec3(1.0, 57.0, 113.0)));
  float n100 = hash11(dot(ip + vec3(1.0, 0.0, 0.0), vec3(1.0, 57.0, 113.0)));
  float n010 = hash11(dot(ip + vec3(0.0, 1.0, 0.0), vec3(1.0, 57.0, 113.0)));
  float n110 = hash11(dot(ip + vec3(1.0, 1.0, 0.0), vec3(1.0, 57.0, 113.0)));
  float n001 = hash11(dot(ip + vec3(0.0, 0.0, 1.0), vec3(1.0, 57.0, 113.0)));
  float n101 = hash11(dot(ip + vec3(1.0, 0.0, 1.0), vec3(1.0, 57.0, 113.0)));
  float n011 = hash11(dot(ip + vec3(0.0, 1.0, 1.0), vec3(1.0, 57.0, 113.0)));
  float n111 = hash11(dot(ip + vec3(1.0, 1.0, 1.0), vec3(1.0, 57.0, 113.0)));
  vec3 w = fp * fp * fp * (fp * (fp * 6.0 - 15.0) + 10.0);
  float x00 = mix(n000, n100, w.x);
  float x10 = mix(n010, n110, w.x);
  float x01 = mix(n001, n101, w.x);
  float x11 = mix(n011, n111, w.x);
  float y0 = mix(x00, x10, w.y);
  float y1 = mix(x01, x11, w.y);
  return mix(y0, y1, w.z) * 2.0 - 1.0;
}

float fbm2(vec2 uv, float t) {
  vec3 p = vec3(uv * uScale, t);
  float amp = 1.0;
  float freq = 1.0;
  float sum = 1.0;
  for (int i = 0; i < 5; ++i) {
    sum += amp * vnoise(p * freq);
    freq *= 1.25;
    amp *= 1.0;
  }
  return sum * 0.5 + 0.5;
}

void main() {
  ivec2 texel = ivec2(gl_FragCoord.xy);
  float aspectRatio = uResolution.x / uResolution.y;
  float cellPixelSize = 8.0 * uPixelSize;
  vec2 cellId = vec2(texel + uOrigin);
  vec2 cellCoord = cellId * cellPixelSize;
  vec2 uv = cellCoord / uResolution * vec2(aspectRatio, 1.0);

  float base = fbm2(uv + uDrift, uTime * 0.05);
  base = base * 0.5 - 0.65;
  float feed = base + (uDensity - 0.5) * 0.3;
  if (uEnableRipples == 1) {
    for (int i = 0; i < ${A}; ++i) {
      vec2 pos = uClickPos[i];
      if (pos.x < 0.0) continue;
      vec2 cuv = (((pos - uResolution * 0.5 - cellPixelSize * 0.5) / uResolution)) * vec2(aspectRatio, 1.0);
      float t = max(uClickAge[i], 0.0);
      float r = distance(uv, cuv);
      float waveR = uRippleSpeed * t;
      float ring = exp(-pow((r - waveR) / uRippleThickness, 2.0));
      float atten = exp(-1.0 * t) * exp(-10.0 * r);
      feed = max(feed, ring * atten * uRippleIntensity);
    }
  }

  if (uIntro < 1.0) {
    vec2 center = (-cellPixelSize * 0.5 / uResolution) * vec2(aspectRatio, 1.0);
    float reach = length(vec2(aspectRatio, 1.0)) * 0.5 + 0.2;
    float eased = 1.0 - pow(1.0 - uIntro, 2.4);
    float front = eased * reach;
    float r = distance(uv, center);
    float shown = smoothstep(front + 0.04, front - 0.06, r);
    float ring = exp(-pow((r - front) / 0.07, 2.0)) * (1.0 - uIntro);
    feed = mix(-1.0, feed, shown);
    feed = max(feed, ring * 1.4);
  }

  float brush = 0.0;
  if (uHover > 0) {
    vec2 d = (cellCoord + cellPixelSize * 0.5 + uResolution * 0.5 - uMouse) / max(uMouseRadius, 1.0);
    brush = exp(-dot(d, d)) * uMousePresence;
  }
  vec4 prev = texelFetch(uPrev, texel, 0) * (1.0 - uFresh);
  float trail = max(brush, max(prev.a * uDecay - 1.0 / 255.0, 0.0));
  if (uHover == 2) feed += trail * 0.9;

  outCell = vec4(pack16(feed), clamp((feed + 0.5) * 0.5, 0.0, 1.0), trail);
}`,wt=`#version 300 es
precision highp float;
precision highp int;

uniform vec3 uColor;
uniform vec3 uAccent;
uniform vec2 uResolution;
uniform float uTime;
uniform float uClock;
uniform float uPixelSize;
uniform float uPixelJitter;
uniform float uEdgeFade;
uniform int uShapeType;
uniform sampler2D uCells;
uniform ivec2 uOrigin;
uniform ivec2 uCellCount;
uniform float uSoftness;
uniform float uSmoothing;
uniform float uGlow;
uniform float uTwinkle;
uniform float uLightMode;
uniform float uTransparent;
uniform float uNoise;
uniform int uHover;
uniform mat3 uPlane;
uniform float uTilted;

out vec4 fragColor;
${Oe}
const float BAYER[64] = float[64](${Rt});

vec2 gDx;
vec2 gDy;

float aaFrom(vec2 grad) {
  return abs(dot(grad, gDx)) + abs(dot(grad, gDy));
}

float maskSquare(vec2 p, float cov, float soft) {
  if (soft <= 0.0) return cov;
  float side = 0.5 * sqrt(clamp(cov, 0.0, 1.0));
  vec2 c = p - 0.5;
  vec2 q = abs(c) - side;
  float d = max(q.x, q.y);
  vec2 grad = q.x > q.y ? vec2(sign(c.x), 0.0) : vec2(0.0, sign(c.y));
  float aa = max(aaFrom(grad), 1e-4);
  return 1.0 - smoothstep(-aa * 0.5, aa * 0.5, d);
}

float maskCircle(vec2 p, float cov) {
  float r = sqrt(cov) * 0.25;
  vec2 c = p - 0.5;
  float len = length(c);
  float d = len - r;
  float aa = 0.5 * aaFrom(c / max(len, 1e-5));
  return cov * (1.0 - smoothstep(-aa, aa, d * 2.0));
}

float maskTriangle(vec2 p, vec2 id, float cov) {
  bool flip = mod(id.x + id.y, 2.0) > 0.5;
  if (flip) p.x = 1.0 - p.x;
  float r = sqrt(cov);
  float d = p.y - r * (1.0 - p.x);
  float aa = max(aaFrom(vec2(flip ? -r : r, 1.0)), 1e-4);
  return cov * clamp(0.5 - d / aa, 0.0, 1.0);
}

float maskDiamond(vec2 p, float cov) {
  float r = sqrt(cov) * 0.564;
  return step(abs(p.x - 0.49) + abs(p.y - 0.49), r);
}

float maskCross(vec2 p, float cov) {
  float s = sqrt(clamp(cov, 0.0, 1.0));
  vec2 c = p - 0.5;
  vec2 q = abs(c);
  float arm = 0.42 * s;
  float bar = 0.13 * s + 0.02;
  float a1 = max(q.x - arm, q.y - bar);
  float a2 = max(q.x - bar, q.y - arm);
  float d = min(a1, a2);
  bool horizontal = a1 < a2 ? q.x - arm > q.y - bar : q.x - bar > q.y - arm;
  vec2 grad = horizontal ? vec2(sign(c.x), 0.0) : vec2(0.0, sign(c.y));
  float aa = max(aaFrom(grad), 1e-4);
  return 1.0 - smoothstep(-aa * 0.5, aa * 0.5, d);
}

float maskRing(vec2 p, float cov) {
  float s = sqrt(clamp(cov, 0.0, 1.0));
  vec2 c = p - 0.5;
  float len = length(c);
  float d = abs(len - 0.3 * s) - 0.09 * s;
  vec2 grad = sign(len - 0.3 * s) * c / max(len, 1e-5);
  float aa = max(aaFrom(grad), 1e-4);
  return 1.0 - smoothstep(-aa * 0.5, aa * 0.5, d);
}

float hash(vec2 p) {
  return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453);
}

void main() {
  float pixelSize = uPixelSize;
  vec2 screen = gl_FragCoord.xy;
  vec4 empty = uTransparent < 0.5 ? vec4(vec3(uLightMode > 0.5 ? 1.0 : 0.0), 1.0) : vec4(0.0);

  float lod = 0.0;
  float depthFade = 1.0;
  if (uTilted > 0.5) {
    vec3 plane = uPlane * vec3(screen.x, uResolution.y - screen.y, 1.0);
    screen = vec2(plane.x, uResolution.y * plane.z - plane.y) / max(plane.z, 1e-4);
    float footprint = length(fwidth(screen));
    lod = smoothstep(0.3, 0.85, footprint / pixelSize);
    depthFade = (1.0 - smoothstep(0.45, 1.0, footprint / (8.0 * pixelSize))) * step(0.0, plane.z);
  }

  vec2 fragCoord = screen - uResolution * 0.5;
  gDx = dFdx(fragCoord) / pixelSize;
  gDy = dFdy(fragCoord) / pixelSize;
  if (depthFade <= 0.0) {
    fragColor = empty;
    return;
  }

  float cellPixelSize = 8.0 * pixelSize;
  vec2 cellId = floor(fragCoord / cellPixelSize);
  ivec2 texel = clamp(ivec2(cellId) - uOrigin, ivec2(0), uCellCount - 1);
  vec2 smoothAt = (fragCoord / cellPixelSize - vec2(uOrigin)) / vec2(uCellCount);
  vec4 blended = texture(uCells, smoothAt);
  float smoothFeed = blended.b * 2.0 - 0.5;
  float feed = smoothFeed;
  float trail = uHover == 1 ? blended.a : 0.0;
  if (uSmoothing < 1.0) {
    vec4 cell = texelFetch(uCells, texel, 0);
    feed = mix(unpack16(cell.rg), smoothFeed, uSmoothing);
    if (uHover == 1) trail = mix(cell.a, blended.a, uSmoothing);
  }

  if (feed < -0.12 * uSoftness && smoothFeed < 0.2 && (lod <= 0.0 || smoothFeed <= 0.0)) {
    fragColor = empty;
    return;
  }

  vec2 pixelId = floor(fragCoord / pixelSize);
  vec2 pixelUV = fragCoord / pixelSize - pixelId;
  ivec2 cellBits = ivec2(mod(pixelId, 8.0));
  float bayer = BAYER[cellBits.y * 8 + cellBits.x] - 0.5;
  float margin = feed + bayer - 0.5;
  float bw = uSoftness > 0.0 ? smoothstep(-0.12 * uSoftness, 0.12 * uSoftness, margin) : step(0.0, margin);

  float h = uPixelJitter > 0.0 || uTwinkle > 0.0 ? fract(sin(dot(pixelId, vec2(127.1, 311.7))) * 43758.5453) : 0.5;
  float jitterScale = 1.0 + (h - 0.5) * uPixelJitter;
  float heat = max(trail, clamp((feed - 1.0) * 2.5, 0.0, 1.0) * min(uGlow * 2.0, 1.0));
  float coverage = bw * jitterScale * (1.0 + heat * 0.35);
  float M;
  float area;
  if (uShapeType == 1) {
    M = maskCircle(pixelUV, coverage);
    area = 0.196;
  } else if (uShapeType == 2) {
    M = maskTriangle(pixelUV, pixelId, coverage);
    area = 0.5;
  } else if (uShapeType == 3) {
    M = maskDiamond(pixelUV, coverage);
    area = 0.62;
  } else if (uShapeType == 4) {
    M = maskCross(pixelUV, coverage);
    area = 0.41;
  } else if (uShapeType == 5) {
    M = maskRing(pixelUV, coverage);
    area = 0.41;
  } else {
    M = maskSquare(pixelUV, coverage, uSoftness);
    area = 1.0;
  }
  if (lod > 0.0) {
    float average = clamp(smoothFeed, 0.0, 1.0) * area * (1.0 + heat * 0.35);
    M = mix(M, average, lod);
  }

  if (uTwinkle > 0.0) {
    float rate = 1.5 + 3.0 * fract(h * 7.31);
    float wave = 0.5 + 0.5 * sin(uClock * rate + h * 37.0);
    M *= 1.0 - uTwinkle * 0.55 * wave * wave;
  }

  float density = clamp(smoothFeed, 0.0, 1.0);
  float glow = 0.0;
  if (uGlow > 0.0) {
    float bloom = smoothstep(0.2, 1.0, density);
    glow = bloom * bloom * uGlow * (uLightMode > 0.5 ? 0.12 : 0.22) * depthFade;
  }

  float fade = depthFade;
  if (uEdgeFade > 0.0) {
    vec2 norm = gl_FragCoord.xy / uResolution;
    vec2 edgeA = clamp(norm / uEdgeFade, 0.0, 1.0);
    vec2 edgeB = clamp((1.0 - norm) / uEdgeFade, 0.0, 1.0);
    vec2 sa = edgeA * edgeA * edgeA * (edgeA * (edgeA * 6.0 - 15.0) + 10.0);
    vec2 sb = edgeB * edgeB * edgeB * (edgeB * (edgeB * 6.0 - 15.0) + 10.0);
    fade *= sa.x * sa.y * sb.x * sb.y;
  }
  M = clamp(M, 0.0, 1.0) * fade;
  glow *= fade;

  float hot = clamp(heat, 0.0, 1.0);
  float tone = smoothstep(0.3, 1.0, density) * 0.85;
  vec3 color = mix(uColor, uAccent, max(tone, hot));
  vec3 lit = uLightMode > 0.5 ? color * (1.0 - 0.35 * hot) : mix(color, vec3(1.0), 0.45 * hot);
  if (uNoise > 0.0) {
    float n = hash(floor(gl_FragCoord.xy) + floor(uTime * 60.0));
    lit = clamp(lit + (n - 0.5) * uNoise, 0.0, 1.0);
  }

  vec3 haze = uLightMode > 0.5 ? mix(color, vec3(1.0), 0.35) : color;
  float alpha = M + glow * (1.0 - M);
  vec3 premul = lit * M + haze * glow * (1.0 - M);
  if (uTransparent < 0.5) {
    vec3 paper = vec3(uLightMode > 0.5 ? 1.0 : 0.0);
    fragColor = vec4(premul + paper * (1.0 - alpha), 1.0);
    return;
  }
  fragColor = vec4(premul, alpha);
}`,k=(a,r,l)=>Math.min(l,Math.max(r,a)),Xe=(a,r,l)=>{const n=a.createShader(r);return n?(a.shaderSource(n,l),a.compileShader(n),a.getShaderParameter(n,a.COMPILE_STATUS)?n:(a.deleteShader(n),null)):null},Be=(a,r)=>{const l=Xe(a,a.VERTEX_SHADER,Mt),n=Xe(a,a.FRAGMENT_SHADER,r),c=a.createProgram();if(!l||!n||!c)return null;if(a.attachShader(c,l),a.attachShader(c,n),a.linkProgram(c),a.deleteShader(l),a.deleteShader(n),!a.getProgramParameter(c,a.LINK_STATUS))return a.deleteProgram(c),null;const R={},w=a.getProgramParameter(c,a.ACTIVE_UNIFORMS);for(let y=0;y<w;y++){const M=a.getActiveUniform(c,y);if(!M)continue;const b=M.name.replace(/\[0\]$/,"");R[b]=a.getUniformLocation(c,b)}return{program:c,uniforms:R}},Z=new Map,qe=a=>{const r=String(a),l=Z.get(r);if(l)return l;const n=bt(a);return Z.size>64&&Z.clear(),Z.set(r,n),n},bt=a=>{let r=String(a||"#ffffff").replace("#","").trim();(r.length===3||r.length===4)&&(r=r.slice(0,3).split("").map(n=>n+n).join(""));const l=parseInt(r.slice(0,6),16);return Number.isNaN(l)?[1,1,1]:[(l>>16&255)/255,(l>>8&255)/255,(l&255)/255]},St=()=>{if(typeof window<"u"&&window.crypto?.getRandomValues){const a=new Uint32Array(1);return window.crypto.getRandomValues(a),a[0]/4294967295}return Math.random()},At=a=>{const[r,l,n,c,R,w,y,M,b]=a,D=R*b-w*M,$=-(c*b-w*y),V=c*M-R*y,S=r*D+l*$+n*V||1;return[D/S,-(l*b-n*M)/S,(l*w-n*R)/S,$/S,(r*b-n*y)/S,-(r*w-n*c)/S,V/S,-(r*M-l*y)/S,(r*R-l*c)/S]},Ge=(a,r)=>{const l=new Array(9);for(let n=0;n<3;n++)for(let c=0;c<3;c++)l[n*3+c]=a[n*3]*r[c]+a[n*3+1]*r[3+c]+a[n*3+2]*r[6+c];return l},Ft=(a,r,l,n)=>{const c=a*Math.PI/180,R=r*Math.PI/180,w=Math.max(l,n)*1.25,y=l/2,M=n/2,b=[Math.cos(R),0,0,Math.sin(c)*Math.sin(R),Math.cos(c),0,Math.sin(R)*Math.cos(c)/w,-Math.sin(c)/w,1],D=Ge(Ge([1,0,y,0,1,M,0,0,1],b),[1,0,-y,0,1,-M,0,0,1]);return At(D)},kt=({variant:a="square",pixelSize:r=3,color:l="#B497CF",accentColor:n,className:c,style:R,patternScale:w=2,patternDensity:y=1,pixelSizeJitter:M=0,enableRipples:b=!0,rippleIntensityScale:D=1,rippleThickness:$=.1,rippleSpeed:V=.3,autoPauseOffscreen:S=!0,speed:$e=.5,transparent:Ve=!0,edgeFade:He=.5,noiseAmount:Ye=0,softness:je=.6,smoothing:Ke=1,glow:Je=.4,twinkle:We=.25,drift:Qe=.2,driftAngle:Ze=30,hoverEffect:et="reveal",hoverRadius:tt=140,autoRipple:ot=0,tiltX:at=0,tiltY:rt=0,intro:it=!0,variation:nt,lightMode:lt=!1,dpr:ct})=>{const de=L.useRef(null),pe=L.useRef(null),ee=L.useRef(null),he={variant:vt[a]??0,pixelSize:Math.max(.5,r),color:l,accentColor:n||l,patternScale:w,patternDensity:y,pixelSizeJitter:M,enableRipples:b,rippleIntensityScale:D,rippleThickness:Math.max(.001,$),rippleSpeed:V,autoPauseOffscreen:S,speed:$e,transparent:Ve,edgeFade:k(He,0,1),noiseAmount:Ye,softness:k(je,0,1),smoothing:k(Ke,0,1),glow:k(Je,0,2),twinkle:k(We,0,1),drift:Qe,driftAngle:Ze,hoverEffect:xt[et]??0,hoverRadius:Math.max(10,tt),autoRipple:Math.max(0,ot),tiltX:k(at,-70,70),tiltY:k(rt,-70,70),intro:it,variation:nt,lightMode:lt,dpr:ct},P=L.useRef(he);return P.current=he,L.useEffect(()=>{const N=de.current,m=pe.current,e=m?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!N||!m||!e)return;const H=Be(e,Tt),Y=Be(e,wt);if(!H||!Y)return;const p=H.uniforms,d=Y.uniforms,te=e.createVertexArray(),st=t=>{const o=e.createTexture();return e.bindTexture(e.TEXTURE_2D,o),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,t),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,t),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.texImage2D(e.TEXTURE_2D,0,e.RGBA8,1,1,0,e.RGBA,e.UNSIGNED_BYTE,null),o},X=[0,1].map(()=>{const t=st(e.LINEAR),o=e.createFramebuffer();return e.bindFramebuffer(e.FRAMEBUFFER,o),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,t,0),{texture:t,framebuffer:o}});e.bindFramebuffer(e.FRAMEBUFFER,null);const _=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,s={width:1,height:1,ratio:1,plane:null,tiltKey:""},g={x:0,y:0,w:1,h:1,key:""},F={x:0,y:0,inside:!1},T={x:0,y:0,ready:!1},z=new Float32Array(A*2).fill(-1),ve=new Float32Array(A),oe=new Float32Array(A);let B=0,q=0,ae=!0;const xe=P.current.variation,ft=typeof xe=="number"?xe*37:St()*1e3;let ge=0,j=0,K=0,Re=0,ye=0,U=P.current.intro&&!_?0:1,re=1.2,G=0,J=0,W=!0,Q=0;const Ee=t=>ft+ge*t.speed,Me=t=>{const i=8*(t.pixelSize*s.ratio),f=m.width,u=m.height;let x=-f/2,v=f/2,C=-u/2,E=u/2;if(s.plane){const fe=[[0,0],[f,0],[0,u],[f,u],[f/2,0],[f/2,u],[0,u/2],[f,u/2]];x=1/0,v=-1/0,C=1/0,E=-1/0;for(const[dt,pt]of fe){const[ue,Ue]=ie(dt,pt);ue<-1e5||(x=Math.min(x,ue-f/2),v=Math.max(v,ue-f/2),C=Math.min(C,Ue-u/2),E=Math.max(E,Ue-u/2))}Number.isFinite(x)||(x=-f/2,v=f/2,C=-u/2,E=u/2)}const h=i,ne=Math.floor((x-h)/i),ut=Math.floor((v+h)/i),le=Math.floor((C-h)/i),mt=Math.floor((E+h)/i),ce=Math.max(1,Math.min(2048,ut-ne+1)),se=Math.max(1,Math.min(2048,mt-le+1)),ze=`${ne}:${le}:${ce}:${se}`;if(ze!==g.key){g.key=ze,g.x=ne,g.y=le,g.w=ce,g.h=se;for(const fe of X)e.bindTexture(e.TEXTURE_2D,fe.texture),e.texImage2D(e.TEXTURE_2D,0,e.RGBA8,ce,se,0,e.RGBA,e.UNSIGNED_BYTE,null);ae=!0}},O=new Float32Array(A*2),Te=(t,o)=>{for(let v=0;v<A;v++){if(z[v*2]<0){O[v*2]=-1,O[v*2+1]=-1;continue}const[C,E]=ie(z[v*2],z[v*2+1]);O[v*2]=Math.max(C,0),O[v*2+1]=E}const[i,f]=ie(T.x,T.y),u=X[q],x=X[1-q];e.bindFramebuffer(e.FRAMEBUFFER,x.framebuffer),e.viewport(0,0,g.w,g.h),e.disable(e.BLEND),e.useProgram(H.program),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,u.texture),e.uniform1i(p.uPrev,0),e.uniform2f(p.uResolution,m.width,m.height),e.uniform1f(p.uTime,Ee(t)),e.uniform1f(p.uPixelSize,t.pixelSize*s.ratio),e.uniform1f(p.uScale,t.patternScale),e.uniform1f(p.uDensity,t.patternDensity),e.uniform1i(p.uEnableRipples,t.enableRipples?1:0),e.uniform1f(p.uRippleSpeed,t.rippleSpeed),e.uniform1f(p.uRippleThickness,t.rippleThickness),e.uniform1f(p.uRippleIntensity,t.rippleIntensityScale),e.uniform2fv(p.uClickPos,O),e.uniform1fv(p.uClickAge,oe),e.uniform2i(p.uOrigin,g.x,g.y),e.uniform2f(p.uDrift,Re,ye),e.uniform1i(p.uHover,t.hoverEffect),e.uniform2f(p.uMouse,i,f),e.uniform1f(p.uMouseRadius,t.hoverRadius*s.ratio),e.uniform1f(p.uMousePresence,K),e.uniform1f(p.uIntro,U),e.uniform1f(p.uDecay,o),e.uniform1f(p.uFresh,ae?1:0),e.bindVertexArray(te),e.drawArrays(e.TRIANGLES,0,3),e.bindFramebuffer(e.FRAMEBUFFER,null),q=1-q,ae=!1},we=()=>{const t=P.current;if(e.viewport(0,0,m.width,m.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(Y.program),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,X[q].texture),e.uniform1i(d.uCells,0),e.uniform3fv(d.uColor,qe(t.color)),e.uniform3fv(d.uAccent,qe(t.accentColor)),e.uniform2f(d.uResolution,m.width,m.height),e.uniform1f(d.uTime,Ee(t)),e.uniform1f(d.uClock,j),e.uniform1f(d.uPixelSize,t.pixelSize*s.ratio),e.uniform1f(d.uPixelJitter,t.pixelSizeJitter),e.uniform1f(d.uEdgeFade,t.edgeFade),e.uniform1i(d.uShapeType,t.variant),e.uniform2i(d.uOrigin,g.x,g.y),e.uniform2i(d.uCellCount,g.w,g.h),e.uniform1f(d.uSoftness,t.softness),e.uniform1f(d.uSmoothing,t.smoothing),e.uniform1f(d.uGlow,t.glow),e.uniform1f(d.uTwinkle,_?0:t.twinkle),e.uniform1f(d.uLightMode,t.lightMode?1:0),e.uniform1f(d.uTransparent,t.transparent?1:0),e.uniform1f(d.uNoise,t.noiseAmount),e.uniform1i(d.uHover,t.hoverEffect),e.uniform1f(d.uTilted,s.plane?1:0),s.plane){const o=s.plane;e.uniformMatrix3fv(d.uPlane,!1,[o[0],o[3],o[6],o[1],o[4],o[7],o[2],o[5],o[8]])}e.bindVertexArray(te),e.drawArrays(e.TRIANGLES,0,3),e.bindVertexArray(null)},ie=(t,o)=>{const i=s.plane;if(!i)return[t,o];const f=m.height,u=f-o,x=i[6]*t+i[7]*u+i[8];return x<=1e-4?[-1e6,-1e6]:[(i[0]*t+i[1]*u+i[2])/x,f-(i[3]*t+i[4]*u+i[5])/x]},be=t=>{s.plane=t.tiltX||t.tiltY?Ft(t.tiltX,t.tiltY,m.width,m.height):null,s.tiltKey=`${t.tiltX}:${t.tiltY}:${m.width}:${m.height}`},Se=()=>{const t=P.current;s.width=Math.max(1,N.clientWidth),s.height=Math.max(1,N.clientHeight),s.ratio=Math.min(t.dpr||window.devicePixelRatio||1,2),m.width=Math.max(1,Math.round(s.width*s.ratio)),m.height=Math.max(1,Math.round(s.height*s.ratio)),T.ready||(T.ready=!0,T.x=m.width/2,T.y=m.height/2),be(t),Me(t),Te(t,0),we(),I()},Ae=t=>{G=0;const o=P.current;if(!W&&o.autoPauseOffscreen||document.hidden)return;const i=J?k((t-J)/1e3,0,1/20):0;if(J=t,_||(ge+=i),j+=i,!_&&o.drift){const h=o.driftAngle*Math.PI/180;Re+=Math.cos(h)*o.drift*i*.05,ye+=Math.sin(h)*o.drift*i*.05}!_&&o.enableRipples&&o.autoRipple>0&&U>=1&&(re-=i,re<=0&&(re=o.autoRipple*(.7+Math.random()*.6),Pe((.15+Math.random()*.7)*s.width,(.15+Math.random()*.7)*s.height)));for(let h=0;h<A;h++)oe[h]=(j-ve[h])*.5;const f=F.x*s.ratio,u=(s.height-F.y)*s.ratio,x=1-Math.exp(-i/.08);F.inside&&(T.x+=(f-T.x)*x,T.y+=(u-T.y)*x),K+=((F.inside?1:0)-K)*(1-Math.exp(-i/.25)),`${o.tiltX}:${o.tiltY}:${m.width}:${m.height}`!==s.tiltKey&&be(o),Me(o);const C=o.hoverEffect?Math.exp(-i/.45):0;Te(o,C),we(),U<1&&(U=Math.min(1,U+i/ht));let E=!_&&(o.speed!==0||o.drift!==0||o.twinkle>0||o.autoRipple>0&&o.enableRipples);E=E||U<1||K>.001;for(let h=0;h<A;h++)E=E||z[h*2]>=0&&oe[h]<8;Q=E?0:Q+i,Q<1.5&&(G=requestAnimationFrame(Ae))};function I(){Q=0,!G&&(W||!P.current.autoPauseOffscreen)&&!document.hidden&&(J=0,G=requestAnimationFrame(Ae))}const Fe=t=>{const o=N.getBoundingClientRect(),i=t.clientX-o.left,f=t.clientY-o.top;return{x:i,y:f,inside:i>=0&&f>=0&&i<=o.width&&f<=o.height}},Ce=t=>{const{x:o,y:i,inside:f}=Fe(t),u=F.inside;F.inside=f,f&&(F.x=o,F.y=i,u||(T.x=o*s.ratio,T.y=(s.height-i)*s.ratio)),(f||u)&&I()};function Pe(t,o){z[B*2]=t*s.ratio,z[B*2+1]=(s.height-o)*s.ratio,ve[B]=j,B=(B+1)%A,I()}const ke=t=>{const o=P.current,{x:i,y:f,inside:u}=Fe(t);!u||_||!o.enableRipples||Pe(i,f)},_e=()=>{F.inside=!1,I()},Ie=()=>I(),De=new ResizeObserver(Se);De.observe(N);const Ne=new IntersectionObserver(t=>{W=t.some(o=>o.isIntersecting),W&&I()});return Ne.observe(N),window.addEventListener("pointermove",Ce,{passive:!0}),window.addEventListener("pointerdown",ke,{passive:!0}),document.documentElement.addEventListener("pointerleave",_e),document.addEventListener("visibilitychange",Ie),Se(),ee.current=I,()=>{cancelAnimationFrame(G),ee.current=null,De.disconnect(),Ne.disconnect(),window.removeEventListener("pointermove",Ce),window.removeEventListener("pointerdown",ke),document.documentElement.removeEventListener("pointerleave",_e),document.removeEventListener("visibilitychange",Ie);for(const t of X)e.deleteTexture(t.texture),e.deleteFramebuffer(t.framebuffer);e.deleteVertexArray(te),e.deleteProgram(H.program),e.deleteProgram(Y.program),m.isConnected||e.getExtension("WEBGL_lose_context")?.loseContext()}},[]),L.useEffect(()=>{ee.current?.()}),Le.jsx("div",{ref:de,className:`pixel-blast-container${c?` ${c}`:""}`,style:R,"aria-label":"PixelBlast interactive background",children:Le.jsx("canvas",{ref:pe,className:"pixel-blast-canvas","aria-hidden":"true"})})};export{kt as default};
