import{r as k,j as Oe}from"./react-DrkDv-GI.js";import"./helpers-CUz_VXi_.js";const pe=8,re=4,Xe=56,ze=2400,Tt=6,oe=2.4,We=1.6,N=64,St=16,He=["#a6f3fa","#ea6fe0","#6fd6f7","#d351b6","#5aaef0"],qe="ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789#$%&*+=<>?!",Ve='"Geist Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace',bt=`#version 300 es
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,Rt=`#version 300 es
precision highp float;
uniform sampler2D uAtlas;
uniform vec2 uRes;
uniform vec2 uAtlasGrid;
uniform float uCount;
uniform float uCell;
uniform mat3 uBasis;
uniform float uFocal;
uniform float uDepth;
uniform float uTime;
uniform float uGlyphTime;
uniform float uDensity;
uniform float uFlicker;
uniform float uBrightness;
uniform float uSeed;
uniform vec3 uColors[${pe}];
uniform float uColorCount;
uniform vec4 uHover;
uniform vec4 uClicks[${re}];
uniform float uIntro;
out vec4 outColor;

float h21(vec2 p) {
  vec3 q = fract(vec3(p.xyx) * vec3(0.1031, 0.1030, 0.0973));
  q += dot(q, q.yzx + 33.33);
  return fract((q.x + q.y) * q.z);
}

float h31(vec3 p) {
  p = fract(p * vec3(0.1031, 0.1030, 0.0973));
  p += dot(p, p.yxz + 33.33);
  return fract((p.x + p.y) * p.z);
}

vec3 pick(float h) {
  return uColors[int(min(floor(h * uColorCount), uColorCount - 1.0))];
}

float glyph(float id, vec2 local, float lod) {
  vec2 q = (floor(clamp(local, 0.0, 0.999) * 14.0) + 0.5) / 14.0;
  float index = min(floor(id * uCount), uCount - 1.0);
  float column = mod(index, uAtlasGrid.x);
  float row = floor(index / uAtlasGrid.x);
  vec2 uv = vec2((column + q.x) / uAtlasGrid.x, (row + 1.0 - q.y) / uAtlasGrid.y);
  return textureLod(uAtlas, uv, lod).a;
}

void main() {
  vec2 frag = gl_FragCoord.xy;
  vec2 p = (frag - 0.5 * uRes) / uRes.y;
  vec3 rd = normalize(vec3(p, -uFocal));
  vec3 U = uBasis[0];
  vec3 V = uBasis[1];
  vec3 N = uBasis[2];
  vec3 C = vec3(0.0, 0.0, -uFocal);
  float half_ = 0.5 * uDepth * uCell;
  float dn = dot(rd, N);
  float cn = dot(C, N);
  float tNear = 0.0;
  float tFar = 40.0 * uFocal;
  if (abs(dn) > 1e-5) {
    float ta = (cn - half_) / dn;
    float tb = (cn + half_) / dn;
    tNear = max(min(ta, tb), 0.0);
    tFar = max(ta, tb);
  } else if (abs(cn) > half_) {
    outColor = vec4(0.0, 0.0, 0.0, 1.0);
    return;
  }
  if (tFar <= tNear) {
    outColor = vec4(0.0, 0.0, 0.0, 1.0);
    return;
  }
  float stepLen = 0.5 * uCell;
  float count = min(ceil((tFar - tNear) / stepLen), ${Xe.toFixed(1)});
  vec3 right = normalize(cross(rd, vec3(0.0, 1.0, 0.0)));
  vec3 up = cross(right, rd);
  float jitter = fract(52.9829189 * fract(dot(frag, vec2(0.06711056, 0.00583715))));
  float t = tNear + stepLen * jitter;
  vec3 P0 = rd * t - C;
  vec3 L = vec3(dot(P0, U), dot(P0, V), dot(P0, N)) / uCell;
  vec3 dL = vec3(dot(rd, U), dot(rd, V), dot(rd, N)) * 0.5;
  float depthScale = uFocal * uRes.y * uCell / max(-rd.z, 0.05);
  vec3 flow = vec3(0.9 * sin(uTime * 0.05), uTime * 0.22, 0.6 * sin(uTime * 0.037));
  vec3 accum = vec3(0.0);

  for (int i = 0; i < ${Xe}; i++) {
    if (float(i) >= count) break;
    float tt = t + float(i) * stepLen;
    float layer = floor(L.z);
    vec3 Lp = L + vec3(h21(vec2(layer, 5.3) + uSeed), h21(vec2(layer, 8.1) + uSeed), 0.0) - flow;
    vec3 cell = floor(Lp);
    float appear = clamp((uIntro - abs(cell.x) * 0.012 - abs(cell.y) * 0.016 - h31(cell + uSeed + 19.0) * 0.7) / 0.35, 0.0, 1.0);
    if (appear > 0.0) {
      float cycle = uTime * (0.06 + 0.07 * h31(cell + uSeed + 2.7)) + h31(cell + uSeed + 4.9);
      float slot = floor(cycle);
      float phase = cycle - slot;
      vec3 id = cell + slot * 31.0;
      bool present = h31(id + uSeed + 13.7) < uDensity;
      float power = present ? (1.0 + 1.6 * h31(id + uSeed + 9.0)) * smoothstep(0.0, 0.2, phase) * (1.0 - smoothstep(0.7, 1.0, phase)) : 0.0;
      vec3 color = pick(h31(id + uSeed + 3.0));
      float rate = 4.0;
      if (uHover.w > 0.001) {
        vec2 hv = (cell.xy + 0.5 - uHover.xy) / uHover.z;
        float w = exp(-dot(hv, hv)) * uHover.w;
        if (present) {
          power *= 1.0 + 1.2 * w;
          rate += 10.0 * w;
        } else if (w > 0.02 && h31(cell + uSeed + 63.0) < w * 0.25) {
          present = true;
          power = 1.4 * w;
          rate = 12.0;
        }
      }
      for (int c = 0; c < ${re}; c++) {
        vec4 click = uClicks[c];
        if (click.w <= 0.0) continue;
        float reach = length(cell.xy + 0.5 - click.xy) - click.z * 16.0;
        float fade = 1.0 - click.z / ${We.toFixed(1)};
        float ring = exp(-reach * reach / 5.0) * fade * fade;
        if (ring < 0.03) continue;
        if (present) {
          power *= 1.0 + 2.5 * ring;
          color = mix(color, vec3(1.0), 0.4 * ring);
          rate = max(rate, 16.0);
        } else if (h31(cell + uSeed + float(c) * 5.1 + 71.0) < ring * 0.5) {
          present = true;
          power = 2.0 * ring;
          color = mix(color, vec3(1.0), 0.3);
          rate = 16.0;
        }
      }
      if (present && power > 0.001) {
        vec3 bob = 0.1 * sin(uTime * (0.4 + 0.5 * vec3(h31(id + 1.1), h31(id + 2.2), h31(id + 3.3))) + 6.2831 * vec3(h31(id + 4.4), h31(id + 5.5), h31(id + 6.6)));
        vec3 offset = (Lp - cell - 0.5 - bob) / 0.8;
        vec3 world = U * offset.x + V * offset.y + N * offset.z;
        vec2 local = vec2(dot(world, right), dot(world, up)) + 0.5;
        if (local.x > 0.0 && local.x < 1.0 && local.y > 0.0 && local.y < 1.0) {
          float pixels = depthScale / tt * 0.8;
          float lod = clamp(log2(64.0 / max(pixels, 1.0)), 2.0, 6.0);
          float seedHash = h31(id + uSeed + 11.0);
          float charId = h31(id * 1.31 + floor(uGlyphTime * rate + seedHash * 9.0) * 17.17 + uSeed);
          float ink = glyph(charId, local, lod);
          float cover = smoothstep(0.25, 0.45, ink) * ink;
          if (cover > 0.0) {
            float beat = floor(uTime * 3.5 + seedHash * 3.0);
            if (h31(id * 0.73 + beat * 9.13 + uSeed) > 1.0 - uFlicker) {
              power *= 5.5;
              color = mix(color, vec3(1.0), 0.4);
            }
            color = mix(color, pick(fract(seedHash + 0.37 + uTime * 0.05 + Lp.y * 0.012)), 0.25);
            float fog = exp(-tt / uCell * 0.0086);
            accum += color * cover * power * appear * fog * smoothstep(1.5, 4.0, pixels);
          }
        }
      }
    }
    L += dL;
  }

  outColor = vec4(accum * 0.3 * uBrightness, 1.0);
}`,wt=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform vec2 uTexel;
out vec4 outColor;
void main() {
  vec2 uv = gl_FragCoord.xy * 2.0 * uTexel;
  vec3 c = texture(uSource, uv + vec2(-0.5, -0.5) * uTexel).rgb;
  c += texture(uSource, uv + vec2(0.5, -0.5) * uTexel).rgb;
  c += texture(uSource, uv + vec2(-0.5, 0.5) * uTexel).rgb;
  c += texture(uSource, uv + vec2(0.5, 0.5) * uTexel).rgb;
  outColor = vec4(min(c * 0.25, vec3(2.0)), 1.0);
}`,Ct=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform vec2 uStep;
uniform vec2 uSize;
out vec4 outColor;
void main() {
  vec2 uv = gl_FragCoord.xy / uSize;
  vec3 c = texture(uSource, uv).rgb * 0.2270270;
  c += texture(uSource, uv + uStep * 1.3846154).rgb * 0.3162162;
  c += texture(uSource, uv - uStep * 1.3846154).rgb * 0.3162162;
  c += texture(uSource, uv + uStep * 3.2307692).rgb * 0.0702703;
  c += texture(uSource, uv - uStep * 3.2307692).rgb * 0.0702703;
  outColor = vec4(c, 1.0);
}`,Mt=`#version 300 es
precision highp float;
uniform sampler2D uSource;
uniform sampler2D uBase;
uniform vec2 uSize;
out vec4 outColor;
void main() {
  vec2 uv = gl_FragCoord.xy / uSize;
  outColor = vec4(texture(uBase, uv).rgb + texture(uSource, uv).rgb * 0.8, 1.0);
}`,At=`#version 300 es
precision highp float;
uniform sampler2D uScene;
uniform sampler2D uBloom;
uniform sampler2D uPrev;
uniform vec2 uRes;
uniform float uGlow;
uniform float uBlend;
out vec4 outColor;
void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  vec3 bloom = texture(uBloom, uv).rgb;
  vec3 current = texture(uScene, uv).rgb + bloom * uGlow;
  vec3 previous = texture(uPrev, uv).rgb;
  outColor = vec4(mix(previous, current, uBlend), 1.0);
}`,_t=`#version 300 es
precision highp float;
uniform sampler2D uScene;
uniform vec2 uRes;
uniform float uFade;
uniform float uAberration;
uniform float uLightMode;
uniform float uOpacity;
out vec4 outColor;

float feather(float x, float w) {
  if (w <= 0.0) return 1.0;
  float t = clamp(min(x, 1.0 - x) / w, 0.0, 1.0);
  return t * t * t * (t * (t * 6.0 - 15.0) + 10.0);
}

float mask(vec2 uv) {
  return feather(uv.x, uFade * 0.34) * feather(uv.y, uFade * 0.44);
}

vec3 lightAt(vec2 uv) {
  return texture(uScene, uv).rgb;
}

void main() {
  vec2 uv = gl_FragCoord.xy / uRes;
  float m = mask(uv);
  vec2 dir = (uv - 0.5) * vec2(uRes.x / uRes.y, 1.0);
  float edge = 1.0 - m;
  vec2 shift = dir * uAberration * (0.004 + 0.05 * edge * edge) / vec2(uRes.x / uRes.y, 1.0);
  vec2 ur = uv + shift;
  vec2 ub = uv - shift;
  vec3 c = vec3(lightAt(ur).r * mask(ur), lightAt(uv).g * m, lightAt(ub).b * mask(ub));
  float peak = max(max(c.r, c.g), c.b);
  if (peak <= 0.0005) {
    outColor = vec4(0.0);
    return;
  }
  float mapped = peak < 0.75 ? peak : 0.75 + 0.25 * (1.0 - exp(-(peak - 0.75) / 0.25));
  vec3 col = c * (mapped / peak);
  col = mix(col, vec3(mapped), smoothstep(0.9, 2.6, peak) * 0.55);
  float alpha;
  if (uLightMode > 0.5) {
    vec3 hue = c / peak;
    float lum = dot(hue, vec3(0.2126, 0.7152, 0.0722));
    hue = clamp(mix(vec3(lum), hue, 1.7), 0.0, 1.0);
    lum = dot(hue, vec3(0.2126, 0.7152, 0.0722));
    vec3 ink = clamp(hue * (0.46 / max(lum, 0.2)), 0.0, 1.0);
    float lift = max(peak - 0.14, 0.0) / 0.86;
    alpha = (1.0 - exp(-3.2 * lift)) * 0.95;
    col = ink * alpha;
  } else {
    alpha = max(max(col.r, col.g), col.b);
  }
  outColor = vec4(col, alpha) * uOpacity;
}`,Lt=["uAtlas","uRes","uAtlasGrid","uCount","uCell","uBasis","uFocal","uDepth","uTime","uGlyphTime","uDensity","uFlicker","uBrightness","uSeed","uColors","uColorCount","uHover","uClicks","uIntro"],ve={scene:{source:Rt,uniforms:Lt},down:{source:wt,uniforms:["uSource","uTexel"]},blur:{source:Ct,uniforms:["uSource","uStep","uSize"]},up:{source:Mt,uniforms:["uSource","uBase","uSize"]},accum:{source:At,uniforms:["uScene","uBloom","uPrev","uRes","uGlow","uBlend"]},composite:{source:_t,uniforms:["uScene","uRes","uFade","uAberration","uLightMode","uOpacity"]}},$=Object.keys(ve),b=(n,T,v)=>Math.min(v,Math.max(T,n)),E=(n,T)=>{const v=Number(n);return Number.isFinite(v)?v:T},$e=(n,T,v)=>{const l=n.createShader(T);return l?(n.shaderSource(l,v),n.compileShader(l),l):null},Ft=(n,T)=>{const v=$e(n,n.VERTEX_SHADER,bt),l=$e(n,n.FRAGMENT_SHADER,T),x=v&&l?n.createProgram():null;return!v||!l||!x?(v&&n.deleteShader(v),l&&n.deleteShader(l),null):(n.attachShader(x,v),n.attachShader(x,l),n.linkProgram(x),{program:x,vertex:v,fragment:l})},Pt=(n,T,v)=>{const{program:l,vertex:x,fragment:C}=T,A=n.getProgramParameter(l,n.LINK_STATUS);if(!A&&!n.isContextLost()){const M=[x,C].filter(w=>!n.getShaderParameter(w,n.COMPILE_STATUS));M.length?M.forEach(w=>console.error(n.getShaderInfoLog(w))):console.error(n.getProgramInfoLog(l))}if(n.deleteShader(x),n.deleteShader(C),!A)return n.deleteProgram(l),null;const R={};for(const M of v)R[M]=n.getUniformLocation(l,M);return{program:l,uniforms:R}},Ke=(n,T,v)=>{const l=[...new Set([...T].filter(w=>w.trim()))];l.length||l.push("#");const x=Math.min(St,l.length),C=Math.ceil(l.length/x),A=document.createElement("canvas");A.width=N*x,A.height=N*C;const R=A.getContext("2d");R&&(R.font=`500 ${Math.round(N*.74)}px ${v}`,R.textAlign="center",R.textBaseline="middle",R.fillStyle="#fff",l.forEach((w,d)=>{const ne=d%x,ae=Math.floor(d/x);R.fillText(w,ne*N+N/2,ae*N+N/2+2)}));const M=n.createTexture();return n.bindTexture(n.TEXTURE_2D,M),n.pixelStorei(n.UNPACK_FLIP_Y_WEBGL,!1),n.pixelStorei(n.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!1),n.texImage2D(n.TEXTURE_2D,0,n.RGBA8,n.RGBA,n.UNSIGNED_BYTE,A),n.generateMipmap(n.TEXTURE_2D),n.texParameteri(n.TEXTURE_2D,n.TEXTURE_MIN_FILTER,n.LINEAR_MIPMAP_LINEAR),n.texParameteri(n.TEXTURE_2D,n.TEXTURE_MAG_FILTER,n.LINEAR),n.texParameteri(n.TEXTURE_2D,n.TEXTURE_WRAP_S,n.CLAMP_TO_EDGE),n.texParameteri(n.TEXTURE_2D,n.TEXTURE_WRAP_T,n.CLAMP_TO_EDGE),{texture:M,count:l.length,grid:[x,C]}},je=(n,T,v)=>{const l=n*Math.PI/180,x=T*Math.PI/180,C=v*Math.PI/180,A=d=>[d[0]*Math.cos(C)-d[1]*Math.sin(C),d[0]*Math.sin(C)+d[1]*Math.cos(C),d[2]],R=d=>[d[0],d[1]*Math.cos(l)+d[2]*Math.sin(l),-d[1]*Math.sin(l)+d[2]*Math.cos(l)],M=d=>[d[0]*Math.cos(x)+d[2]*Math.sin(x),d[1],-d[0]*Math.sin(x)+d[2]*Math.cos(x)],w=d=>M(R(A(d)));return[w([1,0,0]),w([0,1,0]),w([0,0,1])]},It=({colors:n=He,characters:T=qe,fontFamily:v=Ve,cellSize:l=16,depth:x=12,tilt:C=25,turn:A=0,rotation:R=0,perspective:M=60,sway:w=.5,speed:d=.15,density:ne=.1,trails:ae=.25,glow:Ye=.75,flicker:Je=.5,scramble:Qe=.5,brightness:Ze=1,fade:et=.75,aberration:tt=.5,variation:ot=0,opacity:rt=1,intro:nt=!0,mouseInteraction:at=!0,burstOnClick:it=!0,lightMode:ct=!1,paused:st=!1,dpr:ut,className:xe="",...lt})=>{const ge=k.useRef(null),Ee=k.useRef(null),K=k.useRef(null),j=k.useRef(0),[ft,mt]=k.useState(0),ye={colors:(Array.isArray(n)&&n.length?n:He).slice(0,pe).map(String),characters:String(T||qe),fontFamily:v||Ve,cellSize:b(E(l,16),6,80),depth:b(Math.round(E(x,12)),1,32),tilt:b(E(C,25),-80,80),turn:b(E(A,0),-80,80),rotation:E(R,0),perspective:b(E(M,60),10,120),sway:b(E(w,.5),0,2),speed:Math.max(0,E(d,.15)),density:b(E(ne,.1),0,1),trails:b(E(ae,.25),0,1),glow:b(E(Ye,.75),0,3),flicker:b(E(Je,.5),0,1),scramble:b(E(Qe,.5),0,4),brightness:Math.max(0,E(Ze,1)),fade:b(E(et,.75),0,1),aberration:b(E(tt,.5),0,2),variation:E(ot,0),opacity:b(E(rt,1),0,1),intro:nt,mouseInteraction:at,burstOnClick:it,lightMode:ct,paused:st,dpr:ut},F=k.useRef(ye);return F.current=ye,k.useEffect(()=>{K.current?.()}),k.useEffect(()=>{const B=ge.current,y=Ee.current;if(!B||!y)return;cancelAnimationFrame(j.current),j.current=0;const e=y.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1,powerPreference:"default"});if(!e)return;const W=e.getExtension("KHR_parallel_shader_compile"),Te=!!e.getExtension("EXT_color_buffer_float"),D={},ie={};let G=!1;for(const o of $){const r=Ft(e,ve[o].source);r?D[o]=r:G=!0}const Se=()=>{for(const o of $){const r=D[o];if(!r)continue;delete D[o];const a=Pt(e,r,ve[o].uniforms);a?ie[o]=a:G=!0}return!G};W||Se();const be=e.createVertexArray(),ce=document.createElement("canvas");ce.width=1,ce.height=1;const O=ce.getContext("2d",{willReadFrequently:!0}),Y=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,se=new Float32Array(pe*3),X=new Float32Array(re*4),t={time:0,glyphTime:0,clock:0,intro:F.current.intro&&!Y&&!F.current.paused?0:oe,width:1,height:1,ratio:1,paletteKey:"",colorCount:1,atlas:null,atlasKey:"",targets:null,flip:0,fresh:!0,pointer:{x:0,y:0,inside:!1},hover:{x:0,y:0,vx:0,vy:0,presence:0,placed:!1},lean:{x:0,y:0,vx:0,vy:0},angles:{tilt:0,turn:0},clicks:[]};let P=0,z=0,J=!0,Q=!0,Z=!1;const ht=o=>{if(!O||!o)return[1,1,1];const r=/^[0-9a-f]{3,8}$/i.test(o)?`#${o}`:o;O.clearRect(0,0,1,1),O.fillStyle="#000000",O.fillStyle=r,O.fillRect(0,0,1,1);const[a,i,f]=O.getImageData(0,0,1,1).data;return[a/255,i/255,f/255]},dt=o=>{const r=o.colors.join("|");r!==t.paletteKey&&(t.paletteKey=r,se.fill(0),o.colors.forEach((a,i)=>se.set(ht(a),i*3)),t.colorCount=o.colors.length)},pt=o=>{const r=`${o.fontFamily}|${o.characters}`;r===t.atlasKey&&t.atlas||(t.atlasKey=r,t.atlas&&e.deleteTexture(t.atlas.texture),t.atlas=Ke(e,o.characters,o.fontFamily),document.fonts?.load?.(`500 64px ${o.fontFamily}`,o.characters).then(()=>{!Q||t.atlasKey!==r||e.isContextLost()||(t.atlas&&e.deleteTexture(t.atlas.texture),t.atlas=Ke(e,o.characters,o.fontFamily),K.current?.())},()=>{}))},V=(o,r)=>{const a=e.createTexture();e.bindTexture(e.TEXTURE_2D,a),e.texImage2D(e.TEXTURE_2D,0,Te?e.RGBA16F:e.RGBA8,o,r,0,e.RGBA,Te?e.HALF_FLOAT:e.UNSIGNED_BYTE,null),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE);const i=e.createFramebuffer();return e.bindFramebuffer(e.FRAMEBUFFER,i),e.framebufferTexture2D(e.FRAMEBUFFER,e.COLOR_ATTACHMENT0,e.TEXTURE_2D,a,0),e.clearColor(0,0,0,1),e.clear(e.COLOR_BUFFER_BIT),e.bindFramebuffer(e.FRAMEBUFFER,null),{texture:a,framebuffer:i,width:o,height:r}},ee=o=>{e.deleteTexture(o.texture),e.deleteFramebuffer(o.framebuffer)},Re=()=>{t.targets&&(ee(t.targets.scene),t.targets.trail.forEach(ee),t.targets.levels.forEach(o=>{ee(o.a),ee(o.b)}),t.targets=null)},vt=()=>{const o=y.width,r=y.height;if(t.targets&&t.targets.width===o&&t.targets.height===r)return;Re();const a=Math.min(1,1.5/Math.max(t.ratio,1)),i=Math.max(1,Math.round(o*a)),f=Math.max(1,Math.round(r*a)),c=[];let u=i,s=f;for(let p=0;p<Tt;p++)u=Math.max(1,Math.round(u/2)),s=Math.max(1,Math.round(s/2)),c.push({a:V(u,s),b:V(u,s)});t.targets={width:o,height:r,scene:V(i,f),trail:[V(o,r),V(o,r)],levels:c},t.flip=0,t.fresh=!0},we=()=>{const o=F.current,r=t.clock;t.angles.tilt=o.tilt+o.sway*4*Math.sin(r*.17+1.1)+t.lean.y,t.angles.turn=o.turn+o.sway*9*Math.sin(r*.11)+t.lean.x},Ce=(o,r)=>{const a=F.current,i=1/Math.tan(a.perspective*Math.PI/180/2),[f,c,u]=je(t.angles.tilt,t.angles.turn,a.rotation),s=[(o-t.width/2)/t.height,(t.height/2-r)/t.height,-i],p=s[0]*u[0]+s[1]*u[1]+s[2]*u[2];if(p>-1e-5)return null;const _=-i*u[2]/p,g=[s[0]*_,s[1]*_,s[2]*_+i],m=a.cellSize/t.height;return{x:(g[0]*f[0]+g[1]*f[1]+g[2]*f[2])/m,y:(g[0]*c[0]+g[1]*c[1]+g[2]*c[2])/m}},U=(o,r,a,i)=>{e.bindFramebuffer(e.FRAMEBUFFER,r?r.framebuffer:null),e.viewport(0,0,a,i),e.useProgram(o.program),e.drawArrays(e.TRIANGLES,0,3)},L=(o,r)=>{e.activeTexture(e.TEXTURE0+o),e.bindTexture(e.TEXTURE_2D,r)},ue=o=>{const{scene:r,down:a,blur:i,up:f,accum:c,composite:u}=ie;if(!r||!a||!i||!f||!c||!u||G||Z)return;const s=F.current;if(dt(s),pt(s),vt(),!t.atlas||!t.targets)return;const p=t.targets,_=y.width,g=y.height;e.disable(e.BLEND),e.bindVertexArray(be),we();const m=r.uniforms;e.useProgram(r.program),L(0,t.atlas.texture),e.uniform1i(m.uAtlas,0),e.uniform2f(m.uRes,p.scene.width,p.scene.height),e.uniform2f(m.uAtlasGrid,t.atlas.grid[0],t.atlas.grid[1]),e.uniform1f(m.uCount,t.atlas.count);const me=s.cellSize/t.height;e.uniform1f(m.uCell,me);const[he,de,gt]=je(t.angles.tilt,t.angles.turn,s.rotation);e.uniformMatrix3fv(m.uBasis,!1,[...he,...de,...gt]),e.uniform1f(m.uFocal,1/Math.tan(s.perspective*Math.PI/180/2)),e.uniform1f(m.uDepth,s.depth),e.uniform1f(m.uTime,t.time),e.uniform1f(m.uGlyphTime,t.glyphTime),e.uniform1f(m.uDensity,s.density),e.uniform1f(m.uFlicker,s.flicker*.07),e.uniform1f(m.uBrightness,s.brightness),e.uniform1f(m.uSeed,s.variation%1e3*13.37),e.uniform3fv(m.uColors,se),e.uniform1f(m.uColorCount,t.colorCount),e.uniform4f(m.uHover,t.hover.x,t.hover.y,5.5,t.hover.presence),X.fill(0),t.clicks.forEach((h,S)=>{X[S*4]=h.x,X[S*4+1]=h.y,X[S*4+2]=t.clock-h.start,X[S*4+3]=1}),e.uniform4fv(m.uClicks,X),e.uniform1f(m.uIntro,t.intro),U(r,p.scene,p.scene.width,p.scene.height);let te=p.scene;p.levels.forEach(h=>{e.useProgram(a.program),L(0,te.texture),e.uniform1i(a.uniforms.uSource,0),e.uniform2f(a.uniforms.uTexel,1/te.width,1/te.height),U(a,h.a,h.a.width,h.a.height),e.useProgram(i.program),e.uniform1i(i.uniforms.uSource,0),e.uniform2f(i.uniforms.uSize,h.a.width,h.a.height),L(0,h.a.texture),e.uniform2f(i.uniforms.uStep,1/h.a.width,0),U(i,h.b,h.a.width,h.a.height),L(0,h.b.texture),e.uniform2f(i.uniforms.uStep,0,1/h.a.height),U(i,h.a,h.a.width,h.a.height),te=h.a});for(let h=p.levels.length-2;h>=0;h--){const S=p.levels[h];e.useProgram(f.program),L(0,p.levels[h+1].a.texture),L(1,S.a.texture),e.uniform1i(f.uniforms.uSource,0),e.uniform1i(f.uniforms.uBase,1),e.uniform2f(f.uniforms.uSize,S.b.width,S.b.height),U(f,S.b,S.b.width,S.b.height);const yt=S.a;S.a=S.b,S.b=yt}const Et=p.trail[t.flip],Be=p.trail[1-t.flip],H=c.uniforms;e.useProgram(c.program),L(0,p.scene.texture),L(1,p.levels[0].a.texture),L(2,Et.texture),e.uniform1i(H.uScene,0),e.uniform1i(H.uBloom,1),e.uniform1i(H.uPrev,2),e.uniform2f(H.uRes,_,g),e.uniform1f(H.uGlow,s.glow*(s.lightMode?.25:1.8));const Ge=s.trails*.15;e.uniform1f(H.uBlend,t.fresh||Ge<=.001?1:1-Math.exp(-Math.max(o,1/240)/Ge)),U(c,Be,_,g),t.flip=1-t.flip,t.fresh=!1;const q=u.uniforms;e.useProgram(u.program),L(0,Be.texture),e.uniform1i(q.uScene,0),e.uniform2f(q.uRes,_,g),e.uniform1f(q.uFade,s.fade),e.uniform1f(q.uAberration,s.aberration),e.uniform1f(q.uLightMode,s.lightMode?1:0),e.uniform1f(q.uOpacity,s.opacity),U(u,null,_,g),e.bindVertexArray(null)},Me=()=>{const o=F.current,r=Math.max(1,B.clientWidth),a=Math.max(1,B.clientHeight),i=Math.min(o.dpr||window.devicePixelRatio||1,2),f=Math.max(r,a)*i,c=f>ze?i*ze/f:i,u=Math.max(1,Math.round(r*c)),s=Math.max(1,Math.round(a*c));(y.width!==u||y.height!==s)&&(y.width=u,y.height=s),t.width=r,t.height=a,t.ratio=s/a,t.fresh=!0,ue(0)},le=()=>$.filter(o=>D[o]),Ae=()=>$.some(o=>{const r=D[o];return!!(r&&W&&!e.getProgramParameter(r.program,W.COMPLETION_STATUS_KHR))}),xt=()=>G?!1:le().length?!W||Ae()?!1:Se():!0,fe=o=>{if(P=0,!Q||!J||document.hidden||Z)return;if(!xt()){!G&&le().length&&(P=requestAnimationFrame(fe));return}const r=F.current,a=z?Math.min(.05,(o-z)/1e3):0;z=o;const i=!r.paused&&!Y;i?(t.clock+=a,t.intro+=a,t.time+=a*r.speed,t.glyphTime+=a*r.scramble,t.clicks=t.clicks.filter(de=>t.clock-de.start<We)):t.intro<oe&&(t.intro=oe);const{pointer:f,hover:c,lean:u}=t,s=r.mouseInteraction&&f.inside&&!Y,p=s?(f.x/t.width*2-1)*5:0,_=s?(f.y/t.height*2-1)*3:0;a>0&&(u.vx+=(40*(p-u.x)-12*u.vx)*a,u.vy+=(40*(_-u.y)-12*u.vy)*a,u.x+=u.vx*a,u.y+=u.vy*a),we();const g=s?Ce(f.x,f.y):null;g&&(c.placed||(c.x=g.x,c.y=g.y,c.vx=0,c.vy=0,c.placed=!0),a>0&&(c.vx+=(90*(g.x-c.x)-18*c.vx)*a,c.vy+=(90*(g.y-c.y)-18*c.vy)*a,c.x+=c.vx*a,c.y+=c.vy*a));const m=g?1:0;c.presence+=(m-c.presence)*(1-Math.exp(-a/(m>c.presence?.25:.6))),!g&&c.presence<.001&&(c.placed=!1),ue(a);const me=i&&(r.speed>0||r.scramble>0||r.sway>0||t.clicks.length>0),he=Math.abs(m-c.presence)>.002||t.intro<oe||Math.hypot(u.vx,u.vy)>.01||Math.hypot(p-u.x,_-u.y)>.01;me||he?P=requestAnimationFrame(fe):z=0},I=()=>{!P&&Q&&J&&!document.hidden&&!Z&&(P=requestAnimationFrame(fe))},_e=o=>{const r=B.getBoundingClientRect(),a=o.clientX-r.left,i=o.clientY-r.top;return{x:a,y:i,inside:a>=0&&i>=0&&a<=r.width&&i<=r.height}},Le=o=>{const r=_e(o);t.pointer.x=r.x,t.pointer.y=r.y,t.pointer.inside=r.inside,I()},Fe=o=>{const r=F.current;if(!r.mouseInteraction||!r.burstOnClick||o.button!==0||Y||r.paused||o.target instanceof Element&&o.target.closest('a, button, input, textarea, select, label, [role="button"]'))return;const a=_e(o);if(!a.inside)return;const i=Ce(a.x,a.y);if(i){for(t.clicks.push({x:i.x,y:i.y,start:t.clock});t.clicks.length>re;)t.clicks.shift();I()}},Pe=()=>{t.pointer.inside=!1,I()},ke=()=>{z=0,I()},De=o=>{o.preventDefault(),Z=!0,cancelAnimationFrame(P),P=0},Ue=()=>mt(o=>o+1),Ie=new ResizeObserver(Me);Ie.observe(B);const Ne=new IntersectionObserver(o=>{J=o.some(r=>r.isIntersecting),J&&(z=0,I())});return Ne.observe(B),window.addEventListener("pointermove",Le,{passive:!0}),window.addEventListener("pointerdown",Fe),document.documentElement.addEventListener("pointerleave",Pe),document.addEventListener("visibilitychange",ke),y.addEventListener("webglcontextlost",De),y.addEventListener("webglcontextrestored",Ue),Me(),I(),K.current=()=>{P||ue(0),I()},()=>{if(Q=!1,cancelAnimationFrame(P),K.current=null,Ie.disconnect(),Ne.disconnect(),window.removeEventListener("pointermove",Le),window.removeEventListener("pointerdown",Fe),document.documentElement.removeEventListener("pointerleave",Pe),document.removeEventListener("visibilitychange",ke),y.removeEventListener("webglcontextlost",De),y.removeEventListener("webglcontextrestored",Ue),!e.isContextLost()){e.deleteVertexArray(be),Re(),t.atlas&&e.deleteTexture(t.atlas.texture),$.forEach(a=>{const i=ie[a];i&&e.deleteProgram(i.program)});const r=()=>{const a=le();if(!(!a.length||e.isContextLost())){if(Ae()){requestAnimationFrame(r);return}a.forEach(i=>{const f=D[i];f&&(e.deleteShader(f.vertex),e.deleteShader(f.fragment),e.deleteProgram(f.program),delete D[i])})}};r()}const o=()=>{j.current=0,!y.isConnected&&!e.isContextLost()&&e.getExtension("WEBGL_lose_context")?.loseContext()};y.isConnected?j.current=requestAnimationFrame(o):o()}},[ft]),Oe.jsx("div",{ref:ge,className:`neon-glyphs-container${xe?` ${xe}`:""}`,...lt,children:Oe.jsx("canvas",{ref:Ee,className:"neon-glyphs-canvas","aria-hidden":"true"})})};export{It as default};
