import{r as D,j as ne}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const Be=1.4,qe={lines:0,dashed:1,dots:2,crosses:3},Se={linear:o=>o,smooth:o=>o*o*(3-2*o),sharp:o=>o*o*o},He=`#version 300 es
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`,Ke=`#version 300 es
precision highp float;
precision highp int;

uniform vec2 uResolution;
uniform vec2 uOffset;
uniform float uCellSize;
uniform sampler2D uState;
uniform ivec2 uCells;
uniform vec3 uColor;
uniform vec3 uGridColor;
uniform float uLineWidth;
uniform float uMaxOpacity;
uniform float uFillOpacity;
uniform float uGridOpacity;
uniform float uCellRadius;
uniform float uCellGap;
uniform int uGridStyle;
uniform vec2 uMouse;
uniform float uRadius;
uniform float uSpotlight;
uniform float uPresence;
uniform float uEdgeFade;
uniform float uReveal;

out vec4 outColor;

float level(vec2 cell) {
  if (cell.x < 0.0 || cell.y < 0.0 || cell.x >= float(uCells.x) || cell.y >= float(uCells.y)) return 0.0;
  float v = texelFetch(uState, ivec2(cell), 0).r;
  return v * v * (3.0 - 2.0 * v);
}

float line(float d, float width) {
  float w = max(width, 1.0);
  return clamp(w * 0.5 + 0.5 - d, 0.0, 1.0) * (width / w);
}

float roundBox(vec2 p, vec2 b, float r) {
  vec2 q = abs(p) - b + r;
  return length(max(q, 0.0)) + min(max(q.x, q.y), 0.0) - r;
}

void main() {
  vec2 pos = vec2(gl_FragCoord.x, uResolution.y - gl_FragCoord.y);
  vec2 g = (pos - uOffset) / uCellSize;
  vec2 cell = floor(g);
  vec2 f = g - cell;
  vec2 edge = min(f, 1.0 - f) * uCellSize;

  float vx = line(edge.x, uLineWidth);
  float vy = line(edge.y, uLineWidth);
  if (uGridStyle == 1) {
    float dash = uCellSize / 6.0;
    vx *= step(0.5, fract((pos.y - uOffset.y) / dash + 0.25));
    vy *= step(0.5, fract((pos.x - uOffset.x) / dash + 0.25));
  } else if (uGridStyle == 2) {
    float r = max(uLineWidth * 1.25, 1.2);
    float d = length(edge);
    vx = clamp(r + 0.5 - d, 0.0, 1.0);
    vy = 0.0;
  } else if (uGridStyle == 3) {
    float arm = uCellSize * 0.1 + uLineWidth;
    vx *= step(edge.y, arm);
    vy *= step(edge.x, arm);
  }
  float mark = max(vx, vy);

  vec2 toMouse = pos - uMouse;
  float spot = exp(-dot(toMouse, toMouse) / max(uRadius * uRadius, 1.0) * 1.6) * uSpotlight * uPresence;

  vec2 center = uResolution * 0.5;
  float reach = length(center);
  float shown = smoothstep(uReveal * (reach + uCellSize * 2.0), uReveal * (reach + uCellSize * 2.0) - uCellSize * 2.0, length(pos - center));
  shown = uReveal >= 1.0 ? 1.0 : shown;

  float fade = 1.0;
  if (uEdgeFade > 0.0) {
    vec2 norm = pos / uResolution;
    vec2 a = clamp(norm / uEdgeFade, 0.0, 1.0);
    vec2 b = clamp((1.0 - norm) / uEdgeFade, 0.0, 1.0);
    vec2 sa = a * a * a * (a * (a * 6.0 - 15.0) + 10.0);
    vec2 sb = b * b * b * (b * (b * 6.0 - 15.0) + 10.0);
    fade = sa.x * sa.y * sb.x * sb.y;
  }

  float own = level(cell);
  float gridAlpha = mark * min(uGridOpacity + spot * 0.45, 1.0) * fade * shown;
  float litAlpha = 0.0;
  float fillAlpha = 0.0;

  if (uCellGap <= 0.0 && uCellRadius <= 0.0) {
    vec2 side = step(0.5, f) * 2.0 - 1.0;
    float nx = level(cell + vec2(side.x, 0.0));
    float ny = level(cell + vec2(0.0, side.y));
    float nc = level(cell + side);
    float ex = max(own, nx);
    float ey = max(own, ny);
    float joint = max(max(ex, ey), nc);
    float lit;
    if (uGridStyle == 2) lit = vx * joint;
    else if (uGridStyle == 3) lit = max(vx * (edge.y < uLineWidth ? joint : ex), vy * (edge.x < uLineWidth ? joint : ey));
    else lit = max(vx * (edge.y < uLineWidth ? joint : ex), vy * (edge.x < uLineWidth ? joint : ey));
    litAlpha = lit * uMaxOpacity;
    fillAlpha = own * uFillOpacity;
  } else if (own > 0.0) {
    vec2 local = (f - 0.5) * uCellSize;
    float halfSize = uCellSize * 0.5 - max(uCellGap, 0.0);
    float radius = min(uCellRadius, halfSize);
    float sd = roundBox(local, vec2(halfSize), radius);
    float inside = clamp(0.5 - sd, 0.0, 1.0);
    float border = line(abs(sd + uLineWidth * 0.5), uLineWidth) * inside;
    litAlpha = border * own * uMaxOpacity;
    fillAlpha = inside * own * uFillOpacity;
  }
  litAlpha *= fade;
  fillAlpha *= fade;

  float cellAlpha = clamp(max(litAlpha, fillAlpha), 0.0, 1.0);
  float alpha = cellAlpha + gridAlpha * (1.0 - cellAlpha);
  vec3 premul = uColor * cellAlpha + uGridColor * gridAlpha * (1.0 - cellAlpha);
  outColor = vec4(premul, alpha);
}`,C=(o,h,m)=>Math.min(m,Math.max(h,o)),Re=(o,h,m)=>{const r=o.createShader(h);return r?(o.shaderSource(r,m),o.compileShader(r),o.getShaderParameter(r,o.COMPILE_STATUS)?r:(o.deleteShader(r),null)):null},$e=o=>{const h=Re(o,o.VERTEX_SHADER,He),m=Re(o,o.FRAGMENT_SHADER,Ke),r=o.createProgram();if(!h||!m||!r)return null;if(o.attachShader(r,h),o.attachShader(r,m),o.linkProgram(r),o.deleteShader(h),o.deleteShader(m),!o.getProgramParameter(r,o.LINK_STATUS))return o.deleteProgram(r),null;const k={},Q=o.getProgramParameter(r,o.ACTIVE_UNIFORMS);for(let X=0;X<Q;X++){const U=o.getActiveUniform(r,X);U&&(k[U.name]=o.getUniformLocation(r,U.name))}return{program:r,uniforms:k}},J=new Map,Je=o=>{let h=String(o||"#ffffff").replace("#","").trim();(h.length===3||h.length===4)&&(h=h.slice(0,3).split("").map(r=>r+r).join(""));const m=parseInt(h.slice(0,6),16);return Number.isNaN(m)?[1,1,1]:[(m>>16&255)/255,(m>>8&255)/255,(m&255)/255]},Te=o=>{const h=String(o),m=J.get(h);if(m)return m;const r=Je(o);return J.size>64&&J.clear(),J.set(h,r),r},et=({cellSize:o=60,color:h,gridColor:m,radius:r=140,falloff:k="smooth",highlight:Q="area",holdTime:X=400,fadeDuration:U=800,lineWidth:Ae=1,maxOpacity:Ce=1,fillOpacity:be=.06,gridOpacity:_e=.08,gridStyle:Fe="lines",cellRadius:Le=0,cellGap:Oe=0,spotlight:ze=.6,clickPulse:Ge=!0,pulseSpeed:Pe=600,ambient:De=0,edgeFade:Xe=.2,intro:Ue=!0,lightMode:Ne=!1,dpr:Ie,children:ae,className:le="",style:We})=>{const re=D.useRef(null),se=D.useRef(null),Z=D.useRef(null),ce=Ne?"#18181b":"#ffffff",fe={cellSize:Math.max(8,o),color:h||ce,gridColor:m||ce,radius:Math.max(1,r),falloff:k,highlight:Q,holdTime:Math.max(0,X),fadeDuration:Math.max(16,U),lineWidth:Math.max(.25,Ae),maxOpacity:C(Ce,0,1),fillOpacity:C(be,0,1),gridOpacity:C(_e,0,1),gridStyle:qe[Fe]??0,cellRadius:Math.max(0,Le),cellGap:Math.max(0,Oe),spotlight:C(ze,0,1),clickPulse:Ge,pulseSpeed:Math.max(1,Pe),ambient:C(De,0,1),edgeFade:C(Xe,0,.5),intro:Ue,dpr:Ie},S=D.useRef(fe);return S.current=fe,D.useEffect(()=>{const z=re.current,w=se.current,e=w?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!z||!w||!e)return;const j=$e(e);if(!j)return;const f=j.uniforms,ue=e.createVertexArray(),V=e.createTexture();e.bindTexture(e.TEXTURE_2D,V),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.NEAREST),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.NEAREST),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.pixelStorei(e.UNPACK_ALIGNMENT,1);const B=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,d={width:1,height:1,ratio:1,cellSize:0},l={cols:0,rows:0,offX:0,offY:0},g={x:0,y:0,inside:!1},y={x:0,y:0},b=[];let x=new Float32Array(0),R=new Float32Array(0),G=new Float32Array(0),ee=new Float32Array(0),q=new Uint8Array(0),N=0,I=0,_=S.current.intro&&!B?0:1,W=0,H=0,K=!0,F=!0;const te=()=>{const i=S.current;d.width=Math.max(1,z.clientWidth),d.height=Math.max(1,z.clientHeight),d.ratio=Math.min(i.dpr||window.devicePixelRatio||1,2),w.width=Math.max(1,Math.round(d.width*d.ratio)),w.height=Math.max(1,Math.round(d.height*d.ratio));const t=i.cellSize,a=Math.ceil(d.width/t)+1,n=Math.ceil(d.height/t)+1,s=a!==l.cols||n!==l.rows||t!==d.cellSize;l.cols=a,l.rows=n,l.offX=(d.width-a*t)/2,l.offY=(d.height-n*t)/2,d.cellSize=t,s&&(x=new Float32Array(a*n),R=new Float32Array(a*n),G=new Float32Array(a*n),ee=new Float32Array(a*n).fill(-1e9),q=new Uint8Array(a*n),e.bindTexture(e.TEXTURE_2D,V),e.texImage2D(e.TEXTURE_2D,0,e.R8,a,n,0,e.RED,e.UNSIGNED_BYTE,q)),F=!0},oe=(i,t)=>{t>G[i]&&(G[i]=t),ee[i]=I},Ye=(i,t)=>{const a=S.current,n=a.cellSize;if(a.highlight==="cell"){const u=Math.floor((i-l.offX)/n),p=Math.floor((t-l.offY)/n);u>=0&&p>=0&&u<l.cols&&p<l.rows&&oe(p*l.cols+u,1);return}const s=a.radius,T=Se[a.falloff]??Se.linear,v=Math.max(0,Math.floor((i-s-l.offX)/n)),E=Math.min(l.cols-1,Math.floor((i+s-l.offX)/n)),A=Math.max(0,Math.floor((t-s-l.offY)/n)),c=Math.min(l.rows-1,Math.floor((t+s-l.offY)/n));for(let u=A;u<=c;u++)for(let p=v;p<=E;p++){const P=l.offX+p*n+n/2,ie=l.offY+u*n+n/2,L=Math.hypot(P-i,ie-t);if(L>s)continue;const O=T(1-L/s);O>0&&oe(u*l.cols+p,O)}},ke=i=>{const t=i.cellSize,a=t*.6,n=t*1.4,s=Math.hypot(d.width,d.height);R.fill(0);for(let T=b.length-1;T>=0;T--){const v=b[T],E=(I-v.t0)*i.pulseSpeed;if(E-n*2>s){b.splice(T,1);continue}if(E<0)continue;const A=v.strength*Math.pow(Math.max(0,1-E/(s+n)),.6),c=E+a*2,u=Math.max(0,Math.floor((v.x-c-l.offX)/t)),p=Math.min(l.cols-1,Math.floor((v.x+c-l.offX)/t)),P=Math.max(0,Math.floor((v.y-c-l.offY)/t)),ie=Math.min(l.rows-1,Math.floor((v.y+c-l.offY)/t));for(let L=P;L<=ie;L++)for(let O=u;O<=p;O++){const je=l.offX+O*t+t/2,Ve=l.offY+L*t+t/2,Y=Math.hypot(je-v.x,Ve-v.y)-E;if(Y>a*2||Y<-n*2)continue;const we=Y>0?Y/a:Y/n,Me=A*Math.exp(-we*we),Ee=L*l.cols+O;Me>R[Ee]&&(R[Ee]=Me)}}F=!0},$=()=>{const i=S.current,t=d.ratio;if(e.viewport(0,0,w.width,w.height),e.clearColor(0,0,0,0),e.clear(e.COLOR_BUFFER_BIT),e.useProgram(j.program),e.bindVertexArray(ue),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,V),F){for(let s=0;s<x.length;s++)q[s]=Math.round(C(Math.max(x[s],R[s]),0,1)*255);e.texSubImage2D(e.TEXTURE_2D,0,0,0,l.cols,l.rows,e.RED,e.UNSIGNED_BYTE,q),F=!1}const a=i.lineWidth*t,n=Math.round(a)%2===1?.5:0;e.uniform1i(f.uState,0),e.uniform2f(f.uResolution,w.width,w.height),e.uniform2f(f.uOffset,Math.round(l.offX*t)+n,Math.round(l.offY*t)+n),e.uniform1f(f.uCellSize,i.cellSize*t),e.uniform2i(f.uCells,l.cols,l.rows),e.uniform3fv(f.uColor,Te(i.color)),e.uniform3fv(f.uGridColor,Te(i.gridColor)),e.uniform1f(f.uLineWidth,a),e.uniform1f(f.uMaxOpacity,i.maxOpacity),e.uniform1f(f.uFillOpacity,i.fillOpacity),e.uniform1f(f.uGridOpacity,i.gridOpacity),e.uniform1f(f.uCellRadius,i.cellRadius*t),e.uniform1f(f.uCellGap,i.cellGap*t),e.uniform1i(f.uGridStyle,i.gridStyle),e.uniform2f(f.uMouse,y.x*t,y.y*t),e.uniform1f(f.uRadius,i.radius*t),e.uniform1f(f.uSpotlight,i.spotlight),e.uniform1f(f.uPresence,N),e.uniform1f(f.uEdgeFade,i.edgeFade),e.uniform1f(f.uReveal,_>=1?1:1-Math.pow(1-_,2.2)),e.drawArrays(e.TRIANGLES,0,3),e.bindVertexArray(null)},de=i=>{if(W=0,!K||document.hidden)return;const t=S.current,a=H?C((i-H)/1e3,0,1/20):1/60;H=i,I+=a,_<1&&(_=Math.min(1,_+a/Be));const n=1-Math.exp(-a/.07);y.x+=(g.x-y.x)*n,y.y+=(g.y-y.y)*n;const s=g.inside?1:0;if(N+=(s-N)*(1-Math.exp(-a/.25)),t.ambient>0&&!B&&x.length){const c=t.ambient*a*x.length*.04;let u=Math.floor(c)+(Math.random()<c%1?1:0);for(;u-- >0;)oe(Math.floor(Math.random()*x.length),.25+Math.random()*.45)}b.length?ke(t):R.length&&R.some(c=>c>0)&&(R.fill(0),F=!0);const T=t.holdTime/1e3,v=a/(t.fadeDuration/1e3),E=1-Math.exp(-a/.045);let A=b.length>0||_<1||Math.abs(N-s)>.002;for(let c=0;c<x.length;c++){let u=G[c];if(u<=0&&x[c]<=0)continue;I-ee[c]>T&&(u=Math.max(0,u-v)),G[c]=u;const p=x[c],P=u>p?p+(u-p)*E:u;x[c]=P<.002?0:P,x[c]!==p&&(F=!0),(x[c]>0||G[c]>0)&&(A=!0)}Math.abs(y.x-g.x)+Math.abs(y.y-g.y)>.05&&N>.002&&(A=!0),t.ambient>0&&!B&&(A=!0),$(),A&&(W=requestAnimationFrame(de))};function M(){!W&&K&&!document.hidden&&(H=0,W=requestAnimationFrame(de))}const he=i=>{const t=z.getBoundingClientRect(),a=i.clientX-t.left,n=i.clientY-t.top;return{x:a,y:n,inside:a>=0&&n>=0&&a<=t.width&&n<=t.height}},me=i=>{const{x:t,y:a,inside:n}=he(i),s=g.inside;if(g.inside=n,!n){s&&M();return}g.x=t,g.y=a,s||(y.x=t,y.y=a),Ye(t,a),M()},pe=i=>{const t=S.current,{x:a,y:n,inside:s}=he(i);!s||!t.clickPulse||B||(b.push({x:a,y:n,t0:I,strength:1}),M())},xe=()=>{g.inside=!1,M()},ve=()=>M(),ge=new ResizeObserver(()=>{te(),$(),M()});ge.observe(z);const ye=new IntersectionObserver(i=>{K=i.some(t=>t.isIntersecting),K&&M()});return ye.observe(z),window.addEventListener("pointermove",me,{passive:!0}),window.addEventListener("pointerdown",pe,{passive:!0}),document.documentElement.addEventListener("pointerleave",xe),document.addEventListener("visibilitychange",ve),te(),_<1&&b.push({x:d.width/2,y:d.height/2,t0:.15,strength:.6}),$(),M(),Z.current=()=>{S.current.cellSize!==d.cellSize&&te(),F=!0,$(),M()},()=>{cancelAnimationFrame(W),Z.current=null,ge.disconnect(),ye.disconnect(),window.removeEventListener("pointermove",me),window.removeEventListener("pointerdown",pe),document.documentElement.removeEventListener("pointerleave",xe),document.removeEventListener("visibilitychange",ve),e.deleteTexture(V),e.deleteVertexArray(ue),e.deleteProgram(j.program),w.isConnected||e.getExtension("WEBGL_lose_context")?.loseContext()}},[]),D.useEffect(()=>{Z.current?.()}),ne.jsxs("div",{ref:re,className:`cursor-grid${le?` ${le}`:""}`,style:We,children:[ne.jsx("canvas",{ref:se,className:"cursor-grid__canvas","aria-hidden":"true"}),ae?ne.jsx("div",{className:"cursor-grid__content",children:ae}):null]})};export{et as default};
