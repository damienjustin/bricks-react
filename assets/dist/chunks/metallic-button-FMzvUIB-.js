/* empty css                 */import{r as n,j as c}from"./react-CUuyZoC8.js";import{S as te}from"./sparkles-CwQP0hhI.js";import"./helpers-CUz_VXi_.js";import"./createLucideIcon-CH-Wu1m4.js";const oe=`#version 300 es
precision mediump float;

layout(location = 0) in vec4 a_position;

uniform vec2 u_resolution;
uniform float u_pixelRatio;
uniform float u_originX;
uniform float u_originY;
uniform float u_worldWidth;
uniform float u_worldHeight;
uniform float u_fit;
uniform float u_scale;
uniform float u_rotation;
uniform float u_offsetX;
uniform float u_offsetY;

out vec2 v_objectUV;
out vec2 v_responsiveUV;
out vec2 v_responsiveBoxGivenSize;

vec3 getBoxSize(float boxRatio, vec2 givenBoxSize) {
  vec2 box = vec2(0.);
  box.x = boxRatio * min(givenBoxSize.x / boxRatio, givenBoxSize.y);
  float noFitBoxWidth = box.x;
  if (u_fit == 1.) {
    box.x = boxRatio * min(u_resolution.x / boxRatio, u_resolution.y);
  } else if (u_fit == 2.) {
    box.x = boxRatio * max(u_resolution.x / boxRatio, u_resolution.y);
  }
  box.y = box.x / boxRatio;
  return vec3(box, noFitBoxWidth);
}

void main() {
  gl_Position = a_position;

  vec2 uv = gl_Position.xy * .5;
  vec2 boxOrigin = vec2(.5 - u_originX, u_originY - .5);
  vec2 givenBoxSize = vec2(u_worldWidth, u_worldHeight);
  givenBoxSize = max(givenBoxSize, vec2(1.)) * u_pixelRatio;
  float r = u_rotation * 3.14159265358979323846 / 180.;
  mat2 graphicRotation = mat2(cos(r), sin(r), -sin(r), cos(r));
  vec2 graphicOffset = vec2(-u_offsetX, u_offsetY);

  float fixedRatio = 1.;
  vec2 fixedRatioBoxGivenSize = vec2(
  (u_worldWidth == 0.) ? u_resolution.x : givenBoxSize.x,
  (u_worldHeight == 0.) ? u_resolution.y : givenBoxSize.y
  );

  vec2 objectBoxSize = getBoxSize(fixedRatio, fixedRatioBoxGivenSize).xy;
  vec2 objectWorldScale = u_resolution.xy / objectBoxSize;

  v_objectUV = uv;
  v_objectUV *= objectWorldScale;
  v_objectUV += boxOrigin * (objectWorldScale - 1.);
  v_objectUV += graphicOffset;
  v_objectUV /= u_scale;
  v_objectUV = graphicRotation * v_objectUV;

  v_responsiveBoxGivenSize = vec2(
  (u_worldWidth == 0.) ? u_resolution.x : givenBoxSize.x,
  (u_worldHeight == 0.) ? u_resolution.y : givenBoxSize.y
  );
  float responsiveRatio = v_responsiveBoxGivenSize.x / v_responsiveBoxGivenSize.y;
  vec2 responsiveBoxSize = getBoxSize(responsiveRatio, v_responsiveBoxGivenSize).xy;
  vec2 responsiveBoxScale = u_resolution.xy / responsiveBoxSize;

  v_responsiveUV = uv;
  v_responsiveUV *= responsiveBoxScale;
  v_responsiveUV += boxOrigin * (responsiveBoxScale - 1.);
  v_responsiveUV += graphicOffset;
  v_responsiveUV /= u_scale;
  v_responsiveUV.x *= responsiveRatio;
  v_responsiveUV = graphicRotation * v_responsiveUV;
  v_responsiveUV.x /= responsiveRatio;
}`,ie=`#version 300 es
precision mediump float;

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

in vec2 v_objectUV;
in vec2 v_responsiveUV;
in vec2 v_responsiveBoxGivenSize;

out vec4 fragColor;

#define TWO_PI 6.28318530718
#define PI 3.14159265358979323846

vec2 rotate(vec2 uv, float th) {
  return mat2(cos(th), sin(th), -sin(th), cos(th)) * uv;
}

vec3 permute(vec3 x) { return mod(((x * 34.0) + 1.0) * x, 289.0); }
float snoise(vec2 v) {
  const vec4 C = vec4(0.211324865405187, 0.366025403784439,
    -0.577350269189626, 0.024390243902439);
  vec2 i = floor(v + dot(v, C.yy));
  vec2 x0 = v - i + dot(i, C.xx);
  vec2 i1;
  i1 = (x0.x > x0.y) ? vec2(1.0, 0.0) : vec2(0.0, 1.0);
  vec4 x12 = x0.xyxy + C.xxzz;
  x12.xy -= i1;
  i = mod(i, 289.0);
  vec3 p = permute(permute(i.y + vec3(0.0, i1.y, 1.0))
    + i.x + vec3(0.0, i1.x, 1.0));
  vec3 m = max(0.5 - vec3(dot(x0, x0), dot(x12.xy, x12.xy),
      dot(x12.zw, x12.zw)), 0.0);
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

float getColorChanges(float c1, float c2, float stripe_p, vec3 w, float blur, float bump, float tint) {
  float ch = mix(c2, c1, smoothstep(.0, 2. * blur, stripe_p));

  float border = w[0];
  ch = mix(ch, c2, smoothstep(border, border + 2. * blur, stripe_p));

  border = w[0] + .4 * (1. - bump) * w[1];
  ch = mix(ch, c1, smoothstep(border, border + 2. * blur, stripe_p));

  border = w[0] + .5 * (1. - bump) * w[1];
  ch = mix(ch, c2, smoothstep(border, border + 2. * blur, stripe_p));

  border = w[0] + w[1];
  ch = mix(ch, c1, smoothstep(border, border + 2. * blur, stripe_p));

  float gradient_t = (stripe_p - w[0] - w[1]) / w[2];
  float gradient = mix(c1, c2, smoothstep(0., 1., gradient_t));
  ch = mix(ch, gradient, smoothstep(border, border + .5 * blur, stripe_p));

  ch = mix(ch, 1. - min(1., (1. - ch) / max(tint, 0.0001)), u_colorTint.a);
  return ch;
}

void main() {
  const float firstFrameOffset = 2.8;
  float t = .3 * (u_time + firstFrameOffset);

  vec2 uv = v_objectUV + .5;
  uv.y = 1. - uv.y;

  float cycleWidth = u_repetition;
  float edge = 0.;

  vec2 rotatedUV = uv - vec2(.5);
  float angle = (-u_angle + 70.) * PI / 180.;
  float cosA = cos(angle);
  float sinA = sin(angle);
  rotatedUV = vec2(
  rotatedUV.x * cosA - rotatedUV.y * sinA,
  rotatedUV.x * sinA + rotatedUV.y * cosA
  ) + vec2(.5);

  vec2 shapeUV = uv - .5;
  shapeUV *= .67;
  edge = pow(clamp(3. * length(shapeUV), 0., 1.), 18.);

  edge = mix(smoothstep(.9 - 2. * fwidth(edge), .9, edge), edge, smoothstep(0.0, 0.4, u_contour));

  float opacity = 1. - smoothstep(.9 - 2. * fwidth(edge), .9, edge);
  edge = 1.2 * edge;

  float diagBLtoTR = rotatedUV.x - rotatedUV.y;
  float diagTLtoBR = rotatedUV.x + rotatedUV.y;

  vec3 color = vec3(0.);
  vec3 color1 = vec3(.98, 0.98, 1.);
  vec3 color2 = vec3(.1, .1, .1 + .1 * smoothstep(.7, 1.3, diagTLtoBR));

  vec2 grad_uv = uv - .5;

  float dist = length(grad_uv + vec2(0., .2 * diagBLtoTR));
  grad_uv = rotate(grad_uv, (.25 - .2 * diagBLtoTR) * PI);
  float direction = grad_uv.x;

  float bump = pow(1.8 * dist, 1.2);
  bump = 1. - bump;
  bump *= pow(uv.y, .3);

  float thin_strip_1_ratio = .12 / cycleWidth * (1. - .4 * bump);
  float thin_strip_2_ratio = .07 / cycleWidth * (1. + .4 * bump);
  float wide_strip_ratio = (1. - thin_strip_1_ratio - thin_strip_2_ratio);

  float thin_strip_1_width = cycleWidth * thin_strip_1_ratio;
  float thin_strip_2_width = cycleWidth * thin_strip_2_ratio;

  float noise = snoise(uv - t);

  edge += (1. - edge) * u_distortion * noise;

  direction += diagBLtoTR;
  float contour = 0.;
  direction -= 2. * noise * diagBLtoTR * (smoothstep(0., 1., edge) * (1.0 - smoothstep(0., 1., edge)));
  direction *= mix(1., 1. - edge, smoothstep(.5, 1., u_contour));
  direction -= 1.7 * edge * smoothstep(.5, 1., u_contour);
  direction += .2 * pow(u_contour, 4.) * (1.0 - smoothstep(0., 1., edge));

  bump *= clamp(pow(uv.y, .1), .3, 1.);
  direction *= (.1 + (1.1 - edge) * bump);

  direction *= (.4 + .6 * (1.0 - smoothstep(.5, 1., edge)));
  direction += .18 * (smoothstep(.1, .2, uv.y) * (1.0 - smoothstep(.2, .4, uv.y)));
  direction += .03 * (smoothstep(.1, .2, 1. - uv.y) * (1.0 - smoothstep(.2, .4, 1. - uv.y)));

  direction *= (.5 + .5 * pow(uv.y, 2.));
  direction *= cycleWidth;
  direction -= t;

  float colorDispersion = (1. - bump);
  colorDispersion = clamp(colorDispersion, 0., 1.);
  float dispersionRed = colorDispersion;
  dispersionRed += .03 * bump * noise;
  dispersionRed += 5. * (smoothstep(-.1, .2, uv.y) * (1.0 - smoothstep(.1, .5, uv.y))) * (smoothstep(.4, .6, bump) * (1.0 - smoothstep(.4, 1., bump)));
  dispersionRed -= diagBLtoTR;

  float dispersionBlue = colorDispersion;
  dispersionBlue *= 1.3;
  dispersionBlue += (smoothstep(0., .4, uv.y) * (1.0 - smoothstep(.1, .8, uv.y))) * (smoothstep(.4, .6, bump) * (1.0 - smoothstep(.4, .8, bump)));
  dispersionBlue -= .2 * edge;

  dispersionRed *= (u_shiftRed / 20.);
  dispersionBlue *= (u_shiftBlue / 20.);

  float blur = u_softness / 15. + .3 * contour;

  vec3 w = vec3(thin_strip_1_width, thin_strip_2_width, wide_strip_ratio);
  w[1] -= .02 * smoothstep(.0, 1., edge + bump);
  float stripe_r = fract(direction + dispersionRed);
  float r = getColorChanges(color1.r, color2.r, stripe_r, w, blur + fwidth(stripe_r), bump, u_colorTint.r);
  float stripe_g = fract(direction);
  float g = getColorChanges(color1.g, color2.g, stripe_g, w, blur + fwidth(stripe_g), bump, u_colorTint.g);
  float stripe_b = fract(direction - dispersionBlue);
  float b = getColorChanges(color1.b, color2.b, stripe_b, w, blur + fwidth(stripe_b), bump, u_colorTint.b);

  color = vec3(r, g, b);
  color *= opacity;

  vec3 bgColor = u_colorBack.rgb * u_colorBack.a;
  color = color + bgColor * (1. - opacity);
  opacity = opacity + u_colorBack.a * (1. - opacity);

  color += 1. / 256. * (fract(sin(dot(.014 * gl_FragCoord.xy, vec2(12.9898, 78.233))) * 43758.5453123) - .5);

  fragColor = vec4(color, opacity);
}`,re=2,se=1920*1080*4;function $(s){const e=[1,1,1,1];if(typeof s!="string")return e;let o=s.trim().replace("#","");if(o.length===3&&(o=o.split("").map(t=>t+t).join("")),o.length===6&&(o+="ff"),o.length!==8)return e;const i=Number.parseInt(o,16);return Number.isNaN(i)?e:[(i>>24&255)/255,(i>>16&255)/255,(i>>8&255)/255,(i&255)/255]}function D(s,e,o){const i=s.createShader(e);return i?(s.shaderSource(i,o),s.compileShader(i),s.getShaderParameter(i,s.COMPILE_STATUS)?i:(console.error("Shader compile error:",s.getShaderInfoLog(i)),s.deleteShader(i),null)):null}class ne{constructor(e,o,i){this.gl=null,this.program=null,this.locations={},this.rafId=null,this.lastRenderTime=0,this.currentFrame=0,this.renderScale=1,this.resolutionChanged=!0,this.resizeObserver=null,this.intersectionObserver=null,this.isInViewport=!0,this.disposed=!1,this.handleResize=()=>{const u=this.gl;if(!u||this.disposed)return;const r=this.parent.clientWidth,f=this.parent.clientHeight;if(r===0||f===0)return;const y=Math.max(1,window.devicePixelRatio),x=Math.max(y,re);let d=Math.round(r)*x,B=Math.round(f)*x;const T=Math.sqrt(se)/Math.sqrt(d*B),I=Math.min(1,T),g=Math.round(d*I),b=Math.round(B*I);this.canvas.width===g&&this.canvas.height===b||(this.canvas.width=g,this.canvas.height=b,this.renderScale=g/Math.round(r),this.resolutionChanged=!0,u.viewport(0,0,g,b),this.renderFrame(performance.now()))},this.renderFrame=u=>{const r=this.gl;if(!r||!this.program||this.disposed)return;const f=u-this.lastRenderTime;this.lastRenderTime=u,this.speed!==0&&this.isInViewport&&(this.currentFrame+=f*this.speed),r.clearColor(0,0,0,0),r.clear(r.COLOR_BUFFER_BIT),r.useProgram(this.program),r.uniform1f(this.locations.u_time??null,this.currentFrame*.001),this.resolutionChanged&&(r.uniform2f(this.locations.u_resolution??null,this.canvas.width,this.canvas.height),r.uniform1f(this.locations.u_pixelRatio??null,this.renderScale),this.resolutionChanged=!1),this.pushUniforms(),r.drawArrays(r.TRIANGLES,0,6),this.speed!==0&&this.isInViewport?this.requestRender():this.rafId=null},this.requestRender=()=>{this.rafId!==null&&cancelAnimationFrame(this.rafId),this.rafId=requestAnimationFrame(this.renderFrame)},this.parent=e,this.uniforms=o,this.speed=i,this.canvas=document.createElement("canvas"),e.prepend(this.canvas);const t=this.canvas.getContext("webgl2",{antialias:!0,premultipliedAlpha:!0,alpha:!0});if(!t)return;const S=D(t,t.VERTEX_SHADER,oe),h=D(t,t.FRAGMENT_SHADER,ie);if(!S||!h)return;const a=t.createProgram();if(!a)return;if(t.attachShader(a,S),t.attachShader(a,h),t.linkProgram(a),t.deleteShader(S),t.deleteShader(h),!t.getProgramParameter(a,t.LINK_STATUS)){console.error("Program link error:",t.getProgramInfoLog(a)),t.deleteProgram(a);return}this.gl=t,this.program=a;const w=t.createBuffer();t.bindBuffer(t.ARRAY_BUFFER,w),t.bufferData(t.ARRAY_BUFFER,new Float32Array([-1,-1,1,-1,-1,1,-1,1,1,-1,1,1]),t.STATIC_DRAW);const v=t.getAttribLocation(a,"a_position");t.enableVertexAttribArray(v),t.vertexAttribPointer(v,2,t.FLOAT,!1,0,0),t.enable(t.BLEND),t.blendFunc(t.ONE,t.ONE_MINUS_SRC_ALPHA),this.cacheLocations(),this.setupObservers(),this.handleResize(),this.renderFrame(performance.now()),i!==0&&this.requestRender()}cacheLocations(){const e=this.gl,o=this.program;if(!e||!o)return;const i=["u_time","u_resolution","u_pixelRatio","u_colorBack","u_colorTint","u_softness","u_repetition","u_shiftRed","u_shiftBlue","u_distortion","u_contour","u_angle","u_originX","u_originY","u_worldWidth","u_worldHeight","u_fit","u_scale","u_rotation","u_offsetX","u_offsetY"];for(const t of i)this.locations[t]=e.getUniformLocation(o,t)}setupObservers(){this.resizeObserver=new ResizeObserver(()=>this.handleResize()),this.resizeObserver.observe(this.parent),typeof IntersectionObserver<"u"&&(this.intersectionObserver=new IntersectionObserver(([e])=>{this.isInViewport=e?.isIntersecting??!0,this.isInViewport&&this.speed!==0&&this.requestRender()}),this.intersectionObserver.observe(this.parent))}pushUniforms(){const e=this.gl;if(!e)return;const o=this.uniforms;e.uniform4fv(this.locations.u_colorBack??null,$(o.colorBack)),e.uniform4fv(this.locations.u_colorTint??null,$(o.colorTint)),e.uniform1f(this.locations.u_repetition??null,o.repetition),e.uniform1f(this.locations.u_softness??null,o.softness),e.uniform1f(this.locations.u_angle??null,o.angle),e.uniform1f(this.locations.u_distortion??null,o.distortion),e.uniform1f(this.locations.u_shiftRed??null,o.shiftRed),e.uniform1f(this.locations.u_shiftBlue??null,o.shiftBlue),e.uniform1f(this.locations.u_contour??null,0),e.uniform1f(this.locations.u_scale??null,o.scale),e.uniform1f(this.locations.u_fit??null,1),e.uniform1f(this.locations.u_rotation??null,0),e.uniform1f(this.locations.u_offsetX??null,.1),e.uniform1f(this.locations.u_offsetY??null,-.1),e.uniform1f(this.locations.u_originX??null,.5),e.uniform1f(this.locations.u_originY??null,.5),e.uniform1f(this.locations.u_worldWidth??null,0),e.uniform1f(this.locations.u_worldHeight??null,0)}setSpeed(e){if(this.speed=e,e===0){this.rafId!==null&&cancelAnimationFrame(this.rafId),this.rafId=null,this.renderFrame(performance.now());return}this.rafId===null&&(this.lastRenderTime=performance.now(),this.requestRender())}setUniforms(e){this.uniforms={...this.uniforms,...e},this.rafId===null&&this.renderFrame(performance.now())}dispose(){this.disposed=!0,this.rafId!==null&&cancelAnimationFrame(this.rafId),this.rafId=null,this.resizeObserver?.disconnect(),this.resizeObserver=null,this.intersectionObserver?.disconnect(),this.intersectionObserver=null,this.gl&&this.program&&this.gl.deleteProgram(this.program),this.gl=null,this.program=null,this.canvas.remove()}}const k="(prefers-reduced-motion: reduce)";function ae(){return typeof window>"u"?!1:window.matchMedia?.(k)?.matches??!1}function ce(s){if(typeof window>"u")return()=>{};const e=window.matchMedia(k);return e.addEventListener("change",s),()=>e.removeEventListener("change",s)}function le(){return!1}function ue(){return n.useSyncExternalStore(ce,ae,le)}const U="transition-all duration-800 ease-[cubic-bezier(0.34,1.56,0.64,1)]",H="transition-[box-shadow] duration-150 ease-[cubic-bezier(0.4,0,0.2,1)]",fe="shadow-[0px_0px_0px_1px_rgba(0,0,0,0.5),0px_1px_2px_0px_rgba(0,0,0,0.3)]",de="shadow-[0px_0px_0px_1px_rgba(0,0,0,0.4),0px_12px_6px_0px_rgba(0,0,0,0.05),0px_8px_5px_0px_rgba(0,0,0,0.1),0px_4px_4px_0px_rgba(0,0,0,0.15),0px_1px_2px_0px_rgba(0,0,0,0.2)]",pe="shadow-[0px_0px_0px_1px_rgba(0,0,0,0.3),0px_36px_14px_0px_rgba(0,0,0,0.02),0px_20px_12px_0px_rgba(0,0,0,0.08),0px_9px_9px_0px_rgba(0,0,0,0.12),0px_2px_5px_0px_rgba(0,0,0,0.15)]",he="shadow-[inset_0px_2px_4px_rgba(0,0,0,0.4),inset_0px_1px_2px_rgba(0,0,0,0.3)]";function be({label:s="Get Started",onClick:e,viewMode:o="text",labelColor:i="#666666",icon:t,className:S="",baseColor:h="#000000",sheenColor:a="#ffffff",bandCount:w=4,edgeBlur:v=.5,flowAngle:u=45,zoom:r=8,warp:f=0,redFringe:y=.3,blueFringe:x=.3,idleSpeed:d=.6,hoverSpeed:B=1,clickSpeed:T=2.4}){const[I,g]=n.useState(!1),[b,V]=n.useState(!1),[X,j]=n.useState([]),A=n.useRef(null),l=n.useRef(null),z=n.useRef(null),G=n.useRef(0),E=n.useRef(!1),_=ue(),L=n.useRef({colorBack:h,colorTint:a,repetition:w,softness:v,angle:u,scale:r,distortion:f,shiftRed:y,shiftBlue:x}),N=n.useRef(d),P=n.useRef(_);n.useEffect(()=>{L.current={colorBack:h,colorTint:a,repetition:w,softness:v,angle:u,scale:r,distortion:f,shiftRed:y,shiftBlue:x},N.current=d,P.current=_});const M=o==="icon",R=M?"h-11.5 w-11.5":"h-11.5 w-35.5",Y=M?"h-10.5 w-10.5":"h-10.5 w-34.5",C=b?"translate-y-px scale-[0.98]":"translate-y-0 scale-100",F=n.useCallback(()=>{l.current?.setUniforms({colorBack:h,colorTint:a,repetition:w,softness:v,angle:u,scale:r,distortion:f,shiftRed:y,shiftBlue:x})},[h,w,x,v,u,y,a,f,r]);n.useEffect(()=>{const p="metallic-button-keyframes";if(!document.getElementById(p)){const m=document.createElement("style");m.id=p,m.textContent=`
        .metallic-button-canvas canvas {
          width: 100% !important;
          height: 100% !important;
          display: block !important;
          position: absolute !important;
          top: 0 !important;
          left: 0 !important;
          border-radius: 100px !important;
        }
        @keyframes metallic-button-ripple {
          0% {
            transform: translate(-50%, -50%) scale(0);
            opacity: 0.6;
          }
          100% {
            transform: translate(-50%, -50%) scale(4);
            opacity: 0;
          }
        }
      `,document.head.appendChild(m)}if(A.current)return l.current=new ne(A.current,L.current,P.current?0:N.current),()=>{l.current?.dispose(),l.current=null}},[]),n.useEffect(()=>{F()},[F]),n.useEffect(()=>{if(_){l.current?.setSpeed(0);return}E.current||l.current?.setSpeed(d)},[d,_]);const q=()=>{g(!0),E.current=!0,_||l.current?.setSpeed(B)},Q=()=>{g(!1),E.current=!1,V(!1),_||l.current?.setSpeed(d)},K=p=>{if(l.current&&!_&&(l.current.setSpeed(T),setTimeout(()=>{l.current?.setSpeed(E.current?B:d)},300)),z.current&&!_){const m=z.current.getBoundingClientRect(),J=m.width/z.current.offsetWidth||1,Z=m.height/z.current.offsetHeight||1,W={x:(p.clientX-m.left)/J,y:(p.clientY-m.top)/Z,id:G.current++};j(O=>[...O,W]),setTimeout(()=>{j(O=>O.filter(ee=>ee.id!==W.id))},600)}e?.()};return c.jsx("div",{className:`relative inline-block ${S}`,children:c.jsx("div",{className:"perspective-origin-[50%_50%] perspective-[1000px]",children:c.jsxs("div",{className:`relative transform-3d ${R}`,children:[c.jsx("div",{className:`pointer-events-none absolute top-0 left-0 z-30 flex translate-z-5 items-center justify-center gap-1.5 transform-3d ${R}`,children:M?t?c.jsx("span",{className:`inline-flex size-4 items-center justify-center drop-shadow-[0px_1px_2px_rgba(0,0,0,0.5)] [&_svg]:size-full ${U}`,style:{color:i},children:t}):c.jsx(te,{className:`size-4 text-[#666666] drop-shadow-[0px_1px_2px_rgba(0,0,0,0.5)] ${U}`,style:{color:i}}):c.jsx("span",{"data-rbb-part":"label","data-rbb-c":!0,className:`text-sm font-normal whitespace-nowrap text-[#666666] [text-shadow:0px_1px_2px_rgba(0,0,0,0.5)] ${U}`,style:{"--rbb-c":i},children:s})}),c.jsx("div",{className:`absolute top-0 left-0 z-20 translate-z-2.5 transform-3d ${R} ${C} ${U}`,children:c.jsx("div",{className:`m-0.5 rounded-full bg-[linear-gradient(180deg,#202020_0%,#000000_100%)] ${Y} ${H} ${b?he:"shadow-none"}`})}),c.jsx("div",{className:`absolute top-0 left-0 z-10 translate-z-0 transform-3d ${R} ${C} ${U}`,children:c.jsx("div",{className:`rounded-full bg-transparent ${R} ${H} ${b?fe:I?de:pe}`,children:c.jsx("div",{ref:A,className:`metallic-button-canvas relative overflow-hidden rounded-full ${R}`})})}),c.jsx("button",{ref:z,type:"button",onClick:K,onMouseEnter:q,onMouseLeave:Q,onMouseDown:()=>V(!0),onMouseUp:()=>V(!1),"aria-label":s,className:`absolute top-0 left-0 z-40 translate-z-6.25 cursor-pointer overflow-hidden rounded-full border-none bg-transparent outline-none transform-3d ${R}`,children:X.map(p=>c.jsx("span",{className:"pointer-events-none absolute size-5 rounded-full bg-[radial-gradient(circle,rgba(255,255,255,0.4)_0%,rgba(255,255,255,0)_70%)] animate-[metallic-button-ripple_0.6s_ease-out]",style:{left:`${p.x}px`,top:`${p.y}px`}},p.id))})]})})})}export{be as default};
