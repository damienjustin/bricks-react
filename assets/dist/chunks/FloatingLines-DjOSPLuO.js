import{r as D,j as Te}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const F=24,ct=8,$=3,ft=1.8,q=["top","middle","bottom"],ut={top:{x:10,y:.5,rotate:-.4},middle:{x:5,y:0,rotate:.2},bottom:{x:2,y:-.7,rotate:-1}},dt={top:{offset:1,step:.2,light:.2,flip:1,depth:1,drift:.6},middle:{offset:2,step:.15,light:1,flip:0,depth:0,drift:1},bottom:{offset:1.5,step:.2,light:.32,flip:0,depth:.6,drift:1.4}},mt=`#version 300 es
in vec2 aPosition;
void main() {
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,ht=`#version 300 es
precision highp float;
precision highp int;
uniform vec2 uResolution;
uniform float uRatio;
uniform vec4 uWave[3];
uniform vec4 uShape[3];
uniform vec4 uParallax[3];
uniform int uCount[3];
uniform vec4 uLine[${F*3}];
uniform vec3 uLineColor[${F*3}];
uniform vec2 uMouseWarp[3];
uniform float uHaloReach;
uniform float uWidth;
uniform float uGlow;
uniform float uBrightness;
uniform float uFocus;
uniform float uEdgeFade;
uniform vec4 uMouse;
uniform float uBendRadius;
uniform float uBendStrength;
uniform vec4 uClicks[${$}];
uniform float uLight;
uniform float uOpaque;
uniform vec3 uBackground;
uniform float uOpacity;
uniform float uStyle;
uniform float uSpacing;
out vec4 outColor;

vec3 toSrgb(vec3 c) {
  return pow(max(c, 0.0), vec3(1.0 / 2.2));
}

vec3 inkOf(vec3 color) {
  float luma = dot(color, vec3(0.2126, 0.7152, 0.0722));
  return color * min(1.0, 0.16 / max(luma, 0.001));
}

vec2 warp(vec2 p, float rotate, float flip) {
  float angle = rotate * log(length(p) + 1.0);
  vec2 r = p * mat2(cos(angle), sin(angle), -sin(angle), cos(angle));
  if (flip > 0.5) r.x = -r.x;
  return r;
}

void main() {
  vec2 screen = (2.0 * gl_FragCoord.xy - uResolution) / uResolution.y;
  screen.y = -screen.y;
  for (int k = 0; k < ${$}; k++) {
    vec4 click = uClicks[k];
    if (click.w == 0.0) continue;
    float age = click.z;
    float turn = 1.9 * smoothstep(0.0, 0.23, age) * exp(-max(age - 0.23, 0.0) * 1.1) * click.w;
    float spread = 0.3 * (1.0 + age * 0.55);
    vec2 offset = screen - click.xy;
    float angle = turn * exp(-dot(offset, offset) / (spread * spread));
    screen = click.xy + mat2(cos(angle), sin(angle), -sin(angle), cos(angle)) * offset;
  }
  vec3 light = vec3(0.0);
  vec3 bloom = vec3(0.0);
  vec3 inkColor = vec3(0.0);
  float inkAlpha = 0.0;
  float aa = 0.75 * uRatio;
  float invSigma = 1.0 / max(uBendRadius * uBendRadius, 1e-4);
  float tight = 1.0 / (2.6 * uRatio);
  float wide = 1.0 / (11.0 * uRatio);

  for (int w = 0; w < 3; w++) {
    int count = uCount[w];
    if (count <= 0) continue;
    vec4 wave = uWave[w];
    vec4 shape = uShape[w];
    vec2 r = warp(screen + uParallax[w].xy, wave.z, shape.w);
    vec2 rm = uMouseWarp[w];
    float blur = uFocus * uParallax[w].z;
    float width = uWidth * (1.0 + blur * 2.5);
    float soft = aa * (1.0 + blur * 7.0);
    float energy = (uWidth + aa) / (width + soft) * shape.z;
    float cut = uHaloReach + width * 2.0 + soft;
    float sx = sin(r.x);
    float cx = cos(r.x);
    float along = r.x - rm.x;
    float pull = uMouse.z * exp(-along * along * invSigma);
    float level = r.y + wave.y;
    int first = w * ${F};

    for (int i = 0; i < ${F}; i++) {
      if (i >= count) break;
      vec4 line = uLine[first + i];
      float y = (sx * line.x + cx * line.y) * line.z;
      float near = 0.0;
      if (pull > 0.002) {
        float across = (y - wave.y) - rm.y;
        near = exp(-across * across * invSigma) * pull;
        float push = uBendStrength * near;
        y += across * (uBendStrength < 0.0 ? min(-push, 2.5) : -min(push, 0.9));
      }
      float m = level - y;
      float slope = length(vec2(dFdx(m), dFdy(m)));
      float d = abs(m) / max(slope, 1e-5);
      if (d < cut) {
        float gap = d;
        float size = width;
        if (uStyle > 0.5) {
          float period = uSpacing / (uResolution.y * 0.5);
          float cell = (fract((r.x + line.w) / period + float(i) * 0.37) - 0.5) * uSpacing;
          float span = uStyle > 1.5 ? max(uSpacing * 0.32 - width, 0.0) : 0.0;
          gap = length(vec2(max(abs(cell) - span, 0.0), d));
          size = uStyle > 1.5 ? width : width * 1.6;
        }
        float core = smoothstep(size + soft, size - soft, gap);
        float fall = 1.0 - d / cut;
        float halo = (exp(-gap * tight) * 0.3 + exp(-d * wide) * 0.02 * fall * fall) * uGlow;
        vec3 color = uLineColor[first + i];
        float lift = 1.0 + near * 0.8;
        light += color * core * energy * lift;
        bloom += color * halo * shape.z * lift;
        float a = clamp(clamp(core * energy * 1.15 + halo * shape.z * 0.12, 0.0, 1.0) * lift, 0.0, 1.0);
        inkColor = inkOf(color) * a + inkColor * (1.0 - a);
        inkAlpha = a + inkAlpha * (1.0 - a);
      }
    }
  }

  float edge = 1.0;
  if (uEdgeFade > 0.0) {
    float u = gl_FragCoord.x / uResolution.x;
    float fade = uEdgeFade * 0.45;
    float left = smoothstep(0.0, fade, u);
    float right = smoothstep(0.0, fade, 1.0 - u);
    edge = left * left * (3.0 - 2.0 * left) * right * right * (3.0 - 2.0 * right);
  }

  if (uLight > 0.5) {
    float alpha = inkAlpha * edge * uOpacity;
    vec3 ink = toSrgb(inkColor / max(inkAlpha, 1e-4));
    if (uOpaque > 0.5) {
      outColor = vec4(mix(uBackground, ink, alpha), 1.0);
    } else {
      outColor = vec4(ink * alpha, alpha);
    }
    return;
  }

  vec3 capped = 0.28 * (1.0 - exp(-bloom / 0.28));
  vec3 glow = toSrgb(1.0 - exp(-(light + capped) * uBrightness * 1.2)) * edge * uOpacity;
  if (uOpaque > 0.5) {
    outColor = vec4(uBackground + glow * (1.0 - uBackground), 1.0);
  } else {
    outColor = vec4(glow, max(glow.r, max(glow.g, glow.b)));
  }
}`,P=(n,i,s)=>Math.min(s,Math.max(i,n)),pt=(n,i,s,l)=>{const w=s*Math.log(Math.hypot(n,i)+1),R=Math.cos(w),z=Math.sin(w),V=n*R+i*z;return[l>.5?-V:V,i*R-n*z]},De=(n,i,s)=>{const l=n.createShader(i);return l?(n.shaderSource(l,s),n.compileShader(l),l):null},gt=n=>{const i=De(n,n.VERTEX_SHADER,mt),s=De(n,n.FRAGMENT_SHADER,ht),l=n.createProgram();return!i||!s||!l?null:(n.attachShader(l,i),n.attachShader(l,s),n.bindAttribLocation(l,0,"aPosition"),n.linkProgram(l),n.deleteShader(i),n.deleteShader(s),l)},We=(n,i)=>{if(!n.getProgramParameter(i,n.LINK_STATUS))return n.deleteProgram(i),null;const s={},l=n.getProgramParameter(i,n.ACTIVE_UNIFORMS);for(let w=0;w<l;w++){const R=n.getActiveUniform(i,w);R&&(s[R.name.replace("[0]","")]=n.getUniformLocation(i,R.name))}return{program:i,uniforms:s}},ze=(n,i,s)=>{if(i&&n.getProgramParameter(s,i.COMPLETION_STATUS_KHR)===!1){requestAnimationFrame(()=>ze(n,i,s));return}n.deleteProgram(s)},Ie=(n,i,s,l)=>{if(typeof n=="number")return n;if(!Array.isArray(n)||n.length===0)return l;const w=i.indexOf(s);return n[w]??n[n.length-1]??l},yt=({linesGradient:n=["#e945f5","#ffffff"],enabledWaves:i=["top","middle","bottom"],lineCount:s=10,lineDistance:l=6,topWavePosition:w,middleWavePosition:R,bottomWavePosition:z,animationSpeed:V=1,amplitude:Ve=1,lineWidth:Ne=1,lineStyle:te="solid",glow:He=1,brightness:Ue=1,depthOfField:qe=.5,edgeFade:$e=0,interactive:Xe=!0,bendRadius:Ge=5,bendStrength:Ke=-.5,mouseDamping:je=.05,parallax:Ye=!0,parallaxStrength:Je=.2,clickSwirl:Qe=!0,intro:Ze=!0,mixBlendMode:et="screen",backgroundColor:oe,lightMode:ne=!1,opacity:tt=1,dpr:ot,className:ie="",style:nt,...it})=>{const ae=D.useRef(null),re=D.useRef(null),X=D.useRef(null),G=Array.isArray(i)?i.filter(m=>q.includes(m)):q,se={stops:Array.isArray(n)&&n.length?n.slice(0,ct):["#ffffff"],waves:q.map(m=>{const h=G.includes(m),e={...ut[m],...m==="top"?w:m==="middle"?R:z};return{count:h?P(Math.round(Ie(s,G,m,10)),0,F):0,distance:Ie(l,G,m,6)*.01,position:e}}),animationSpeed:Math.max(0,V),amplitude:Math.max(0,Ve),lineWidth:Math.max(.1,Ne),style:te==="dashed"?2:te==="dotted"?1:0,glow:Math.max(0,He),brightness:Math.max(0,Ue),depthOfField:P(qe,0,1),edgeFade:P($e,0,1),interactive:Xe,bendRadius:Math.max(.1,Ge),bendStrength:Ke,mouseDamping:P(je,0,1),parallax:Ye,parallaxStrength:Math.max(0,Je),clickSwirl:Qe,intro:Ze,backgroundColor:oe,lightMode:ne,opacity:P(tt,0,1),dpr:ot},E=D.useRef(se);return E.current=se,D.useEffect(()=>{const m=ae.current,h=re.current,e=h?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1});if(!m||!h||!e)return;const W=e.getExtension("KHR_parallel_shader_compile");let y=gt(e),A=y&&!W?We(e,y):null;if(!y||!W&&!A)return;A&&(y=null);const le=e.createBuffer(),K=e.createVertexArray();e.bindVertexArray(K),e.bindBuffer(e.ARRAY_BUFFER,le),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0);let b;const ce=new Map,fe=(o,t)=>{if(!o)return t;const r=String(o),f=ce.get(r);if(f)return f;let d=t;const u=/^#([0-9a-f]{3}|[0-9a-f]{6})$/i.exec(r);if(u){const g=u[1].length===3?u[1].replace(/./g,x=>x+x):u[1],M=parseInt(g,16);d=[(M>>16)/255,(M>>8&255)/255,(M&255)/255]}else if(b===void 0&&(b=document.createElement("canvas").getContext("2d",{willReadFrequently:!0})),b){b.clearRect(0,0,1,1),b.fillStyle="#000000",b.fillStyle=r,b.fillRect(0,0,1,1);const[g,M,x]=b.getImageData(0,0,1,1).data;d=[g/255,M/255,x/255]}return ce.set(r,d),d},O=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,a={x:0,y:0,nx:0,ny:0,vx:0,inside:!1},c={x:0,y:0,influence:0,px:0,py:0},k=[],ue=new Float32Array(12),de=new Float32Array(12),me=new Float32Array(12),he=new Int32Array(3),pe=new Float32Array(F*3*4),ge=new Float32Array(F*3*3),xe=new Float32Array(6),j=new Float32Array($*4);let Y=0,L=E.current.intro&&!O?0:1,C=0,I=0,N=!0;const J=()=>{if(!A)return;const o=A.uniforms,t=E.current,r=h.width,f=h.height,d=L*L*(3-2*L),u=r/Math.max(1,m.clientWidth),g=t.stops.map(p=>fe(p,[1,1,1]).map(v=>Math.pow(v,2.2))),M=(2*c.x-r)/f,x=-(2*c.y-f)/f;t.waves.forEach((p,v)=>{const S=dt[q[v]],{x:be,y:at,rotate:ke}=p.position,Fe=c.px*S.drift,Le=-c.py*S.drift;ue.set([be,at,ke,0],v*4),de.set([S.offset,S.step,S.light,S.flip],v*4),me.set([Fe,Le,S.depth,0],v*4),xe.set(pt(M+Fe,x+Le,ke,S.flip),v*2),he[v]=p.count;for(let B=0;B<p.count;B++){const Ce=S.offset+S.step*B,Pe=p.distance*B+be,Oe=Pe+Ce+Y*.1,rt=Math.sin(Ce+Y*.2)*.3*t.amplitude*d,_e=v*F+B;pe.set([Math.cos(Oe),Math.sin(Oe),rt,Pe],_e*4);const Be=(p.count>1?B/(p.count-1):0)*Math.max(g.length-1,0),U=Math.min(Math.floor(Be),Math.max(g.length-2,0)),st=Math.min(U+1,g.length-1),ee=P(Be-U,0,1),lt=ee*ee*(3-2*ee);for(let T=0;T<3;T++)ge[_e*3+T]=g[U][T]+(g[st][T]-g[U][T])*lt}}),j.fill(0),k.forEach((p,v)=>j.set([p.x,p.y,p.age,p.spin],v*4)),e.viewport(0,0,r,f),e.useProgram(A.program),e.bindVertexArray(K),e.uniform2f(o.uResolution,r,f),e.uniform1f(o.uRatio,u),e.uniform4fv(o.uWave,ue),e.uniform4fv(o.uShape,de),e.uniform4fv(o.uParallax,me),e.uniform1iv(o.uCount,he),e.uniform4fv(o.uLine,pe),e.uniform3fv(o.uLineColor,ge),e.uniform2fv(o.uMouseWarp,xe),e.uniform1f(o.uHaloReach,11*u*Math.log(160*t.glow+1)),e.uniform1f(o.uWidth,t.lineWidth*.5*u),e.uniform1f(o.uGlow,t.glow),e.uniform1f(o.uBrightness,t.brightness*d),e.uniform1f(o.uFocus,t.depthOfField),e.uniform1f(o.uEdgeFade,t.edgeFade),e.uniform4f(o.uMouse,c.x,c.y,c.influence,0),e.uniform1f(o.uBendRadius,t.bendRadius*.09),e.uniform1f(o.uBendStrength,t.bendStrength*2.5),e.uniform4fv(o.uClicks,j),e.uniform1f(o.uLight,t.lightMode?1:0),e.uniform1f(o.uOpaque,t.backgroundColor?1:0),e.uniform3fv(o.uBackground,fe(t.backgroundColor,t.lightMode?[1,1,1]:[0,0,0])),e.uniform1f(o.uOpacity,t.opacity*d),e.uniform1f(o.uStyle,t.style),e.uniform1f(o.uSpacing,(t.style===2?22:9)*u),e.drawArrays(e.TRIANGLES,0,3)},Q=o=>{if(C=0,!N||document.hidden)return;if(!A){if(!y||!W)return;if(!e.getProgramParameter(y,W.COMPLETION_STATUS_KHR)){C=requestAnimationFrame(Q);return}if(A=We(e,y),y=null,!A)return}const t=E.current,r=I?P((o-I)/1e3,5e-4,.05):1/60;I=o;const f=O?0:1;Y+=r*t.animationSpeed*f,t.intro&&!O&&L<1?L=Math.min(1,L+r/ft):(!t.intro||O)&&(L=1);const d=1-Math.pow(1-t.mouseDamping,r*60),u=t.interactive&&a.inside&&!O;u&&(c.x+=(a.x-c.x)*d,c.y+=(a.y-c.y)*d),c.influence+=((u?1:0)-c.influence)*d;const g=t.parallax&&u?a.nx*t.parallaxStrength:0,M=t.parallax&&u?a.ny*t.parallaxStrength:0;c.px+=(g-c.px)*d,c.py+=(M-c.py)*d;for(let x=k.length-1;x>=0;x--)k[x].age+=r,k[x].age>4&&k.splice(x,1);J(),C=requestAnimationFrame(Q)},_=()=>{!C&&N&&!document.hidden&&(C=requestAnimationFrame(Q))},Z=()=>{const o=E.current,t=Math.max(1,m.clientWidth),r=Math.max(1,m.clientHeight),f=Math.min(o.dpr||window.devicePixelRatio||1,2);h.width=Math.max(1,Math.round(t*f)),h.height=Math.max(1,Math.round(r*f)),J(),_()},ve=o=>{const t=m.getBoundingClientRect(),r=o.clientX-t.left,f=o.clientY-t.top,d=h.width/Math.max(1,t.width);a.inside=r>=0&&f>=0&&r<=t.width&&f<=t.height;const u=r*d;Math.abs(u-a.x)>.5&&(a.vx=u-a.x),a.x=u,a.y=(t.height-f)*d,a.nx=r/Math.max(1,t.width)-.5,a.ny=.5-f/Math.max(1,t.height)},we=o=>{const t=a.inside;ve(o),a.inside&&!t&&c.influence<.05&&(c.x=a.x,c.y=a.y),_()},ye=o=>{if(ve(o),!a.inside||!E.current.clickSwirl||O)return;const t=(2*a.x-h.width)/h.height,r=-(2*a.y-h.height)/h.height;k.unshift({x:t,y:r,age:0,spin:a.vx<0?-1:1}),k.length>$&&k.pop(),_()},H=o=>{o.pointerType!=="mouse"&&(a.inside=!1)},Ae=()=>{a.inside=!1},Se=()=>{I=0,_()},Me=new ResizeObserver(Z);Me.observe(m);const Re=new IntersectionObserver(o=>{N=o.some(t=>t.isIntersecting),N&&(I=0,_())});Re.observe(m),window.addEventListener("pointermove",we,{passive:!0}),window.addEventListener("pointerdown",ye,{passive:!0}),window.addEventListener("pointerup",H,{passive:!0}),window.addEventListener("pointercancel",H,{passive:!0}),document.documentElement.addEventListener("pointerleave",Ae),document.addEventListener("visibilitychange",Se),Z();let Ee=E.current.dpr;return X.current=()=>{const o=E.current;if(o.dpr!==Ee){Ee=o.dpr,Z();return}C||J(),_()},()=>{cancelAnimationFrame(C),X.current=null,Me.disconnect(),Re.disconnect(),window.removeEventListener("pointermove",we),window.removeEventListener("pointerdown",ye),window.removeEventListener("pointerup",H),window.removeEventListener("pointercancel",H),document.documentElement.removeEventListener("pointerleave",Ae),document.removeEventListener("visibilitychange",Se),A&&e.deleteProgram(A.program),e.deleteBuffer(le),e.deleteVertexArray(K),h.isConnected?y&&ze(e,W,y):e.getExtension("WEBGL_lose_context")?.loseContext()}},[]),D.useEffect(()=>{X.current?.()}),Te.jsx("div",{ref:ae,className:`floating-lines-container${ie?` ${ie}`:""}`,style:{...nt,mixBlendMode:ne||oe?"normal":et},...it,children:Te.jsx("canvas",{ref:re,className:"floating-lines-canvas","aria-hidden":"true"})})};export{yt as default};
