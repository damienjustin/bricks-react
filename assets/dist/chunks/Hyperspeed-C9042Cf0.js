import{r as ne,j as Vt}from"./react-F6ly4Gw8.js";import{W as Nt,L as it,S as lt,P as kt,aI as ut,g as M,M as re,b9 as Gt,ba as Ht,bb as Yt,w as L,a7 as jt,E as Me,a9 as $t,aJ as Kt,aE as qt,U as Jt,O as Qt,e as Zt,n as st,at as ea,h as Te,bc as ta,bd as aa,be as oa,bf as ct,bg as T,bh as na,aS as ra,bi as dt}from"./three-Cu1tD-SU.js";import"./helpers-CUz_VXi_.js";const H=400,O=160,Y=80,j=1500,K=8,vt=["straight","gentle","winding","hills","racing","deep"],ft={dark:{background:"transparent",road:"#08080a",lines:"#25252d",tail:["#d856bf","#6750a2","#c247ac"],head:["#03b3c3","#0e5ea5","#324555"],poles:["#03b3c3"],dust:"#ffffff"},light:{background:"transparent",road:"#efeff2",lines:"#d0d0d7",tail:["#d856bf","#6750a2","#c247ac"],head:["#03b3c3","#0e5ea5","#324555"],poles:["#03b3c3"],dust:"#18181b"}},ce=`
  uniform float uTime;
  uniform float uCurvature;
  uniform vec4 uCurveA;
  uniform float uCurveB;
  uniform float uFogNear;
  uniform float uFogFar;
  uniform float uPixel;
  #define PI 3.14159265358979
  float nsin(float v) { return sin(v) * 0.5 + 0.5; }
  vec3 gentle(float p) {
    return vec3(
      cos(p * PI * 5.0 + uTime) * 25.0 - cos(0.02 * PI * 5.0 + uTime) * 25.0,
      sin(p * PI * 2.0 + PI * 0.5 + uTime) * 15.0 - sin(0.02 * PI * 2.0 + PI * 0.5 + uTime) * 15.0,
      0.0
    );
  }
  float windX(float p) { return cos(PI * p * 4.0 + uTime) * 25.0 + pow(cos(PI * p * 8.0 + uTime * 2.0), 2.0) * 5.0; }
  float windY(float p) { return -nsin(PI * p * 8.0 + uTime) * 10.0 - pow(nsin(PI * p + uTime / 8.0), 5.0) * 10.0; }
  vec3 winding(float p) { return vec3(windX(p) - windX(0.0125), windY(p) - windY(0.0125), 0.0); }
  vec3 hills(float p) {
    return vec3(
      cos(p * PI * 3.0 + uTime) * 30.0 - cos(0.02 * PI * 3.0 + uTime) * 30.0,
      nsin(p * PI * 6.0 + uTime) * 30.0 - nsin(0.02 * PI * 6.0 + uTime) * 30.0,
      nsin(p * PI * 10.0 + uTime) * 20.0 - nsin(0.02 * PI * 10.0 + uTime) * 20.0
    );
  }
  vec3 racing(float p) {
    return vec3(
      sin(p * PI * 2.0 + uTime) * 35.0 - sin(0.0125 * PI * 2.0 + uTime) * 35.0,
      sin(p * PI * 3.0 + uTime) * 10.0 - sin(0.0125 * PI * 3.0 + uTime) * 10.0,
      0.0
    );
  }
  float deepX(float p) { return sin(p * PI * 4.0 + uTime) * 10.0; }
  float deepY(float p) { return pow(abs(p * 10.0), 2.0) + sin(p * PI * 8.0 + uTime) * 20.0; }
  vec3 deep(float p) { return vec3(deepX(p) - deepX(0.02), deepY(p) - deepY(0.02), 0.0); }
  vec3 bend(float p) {
    vec3 d = gentle(p) * uCurveA.x + winding(p) * uCurveA.y + hills(p) * uCurveA.z + racing(p) * uCurveA.w + deep(p) * uCurveB;
    return d * uCurvature;
  }
`,ia=`
  ${ce}
  attribute vec4 aSeedA;
  attribute vec4 aSeedB;
  attribute float aPair;
  attribute float aTone;
  uniform float uTravel;
  uniform float uRoadX;
  uniform float uRoadWidth;
  uniform float uLanes;
  uniform float uDirection;
  uniform vec2 uSpeedRange;
  uniform float uTrail;
  uniform float uStretch;
  uniform float uSize;
  uniform float uRadiusScale;
  uniform float uMirror;
  uniform vec3 uColors[${K}];
  uniform float uColorCount;
  varying vec2 vUv;
  varying vec3 vNormal;
  varying vec3 vView;
  varying vec3 vColor;
  varying float vFog;
  varying float vAbove;
  varying float vThin;
  void main() {
    float laneWidth = uRoadWidth / uLanes;
    float lane = min(floor(aSeedA.x * uLanes), uLanes - 1.0);
    float laneX = (lane + 0.5) * laneWidth - uRoadWidth * 0.5 + (aSeedA.y - 0.5) * 0.5 * laneWidth;
    float carWidth = mix(0.3, 0.5, aSeedA.z) * laneWidth;
    float radius = mix(0.05, 0.14, aSeedA.w) * uSize;
    float len = mix(0.03, 0.2, aSeedB.x) * uTravel * uTrail * (1.0 + uStretch);
    float speed = mix(uSpeedRange.x, uSpeedRange.y, aSeedB.y) * uDirection;
    vec3 center = vec3(
      uRoadX + laneX + aPair * carWidth,
      aSeedB.w * 0.8 + radius * 1.3,
      position.z * len + len - mod(uTime * speed + aSeedB.z * uTravel, uTravel)
    );
    vAbove = center.y;
    center.y = mix(center.y, -center.y * 1.8, uMirror);
    center += bend(abs(center.z / uTravel));
    float depth = max(0.1, -(modelViewMatrix * vec4(center, 1.0)).z);
    float wanted = radius * uRadiusScale;
    float shown = max(wanted, depth * uPixel * 0.75);
    vThin = wanted / shown;
    vec3 p = center + vec3(position.x * shown, position.y * shown * mix(1.0, 2.2, uMirror), 0.0);
    vec4 mv = modelViewMatrix * vec4(p, 1.0);
    gl_Position = projectionMatrix * mv;
    vec3 n = normal;
    n.y *= 1.0 - 2.0 * uMirror;
    vNormal = normalize(normalMatrix * n);
    vView = -mv.xyz;
    vUv = uv;
    vColor = uColors[int(min(floor(aTone * uColorCount), uColorCount - 1.0))];
    vFog = smoothstep(uFogNear, uFogFar, -mv.z);
  }
`,la=`
  uniform vec2 uFade;
  uniform float uIntensity;
  uniform float uSharp;
  uniform float uCore;
  uniform float uMirror;
  varying vec2 vUv;
  varying vec3 vNormal;
  varying vec3 vView;
  varying vec3 vColor;
  varying float vFog;
  varying float vAbove;
  varying float vThin;
  void main() {
    float facing = abs(dot(normalize(vNormal), normalize(vView)));
    float alpha = pow(facing, uSharp) * smoothstep(uFade.x, uFade.y, vUv.x) * uIntensity * vThin * (1.0 - vFog);
    alpha *= mix(1.0, exp(-vAbove * 0.9), uMirror);
    if (alpha < 0.003) discard;
    gl_FragColor = vec4(mix(vColor, vec3(1.0), pow(facing, 12.0) * uCore), min(alpha, 1.0));
  }
`,ua=`
  ${ce}
  attribute vec4 aSeed;
  attribute float aIndex;
  attribute float aSide;
  uniform float uTravel;
  uniform float uCount;
  uniform float uEdge;
  uniform float uHeight;
  uniform float uRadiusScale;
  uniform float uMirror;
  uniform vec3 uColors[${K}];
  uniform float uColorCount;
  varying vec3 vNormal;
  varying vec3 vView;
  varying vec3 vColor;
  varying float vFog;
  varying float vAbove;
  varying float vHeight;
  varying float vThin;
  void main() {
    vHeight = position.y + 0.5;
    float width = mix(0.08, 0.22, aSeed.y);
    float height = mix(1.3, 1.9, aSeed.z) * uHeight;
    float spacing = uTravel / max(uCount, 1.0);
    vec3 center = vec3(
      aSide * uEdge,
      vHeight * height,
      -uTravel + mod(uTime * 120.0 + (aIndex + aSeed.x * 0.6) * spacing, uTravel)
    );
    vAbove = center.y;
    center.y = mix(center.y, -center.y * 1.6, uMirror);
    center += bend(abs(center.z / uTravel));
    float depth = max(0.1, -(modelViewMatrix * vec4(center, 1.0)).z);
    float wanted = width * uRadiusScale;
    float shown = max(wanted, depth * uPixel * 0.75);
    vThin = wanted / shown;
    vec3 p = center + vec3(position.x * shown, 0.0, position.z * shown);
    vec4 mv = modelViewMatrix * vec4(p, 1.0);
    gl_Position = projectionMatrix * mv;
    vNormal = normalize(normalMatrix * normal);
    vView = -mv.xyz;
    vColor = uColors[int(min(floor(aSeed.w * uColorCount), uColorCount - 1.0))];
    vFog = smoothstep(uFogNear, uFogFar, -mv.z);
  }
`,sa=`
  uniform float uIntensity;
  uniform float uSharp;
  uniform float uCore;
  uniform float uMirror;
  varying vec3 vNormal;
  varying vec3 vView;
  varying vec3 vColor;
  varying float vFog;
  varying float vAbove;
  varying float vHeight;
  varying float vThin;
  void main() {
    float facing = abs(dot(normalize(vNormal), normalize(vView)));
    float ends = smoothstep(0.0, 0.08, vHeight) * smoothstep(1.0, 0.9, vHeight);
    float alpha = pow(facing, uSharp) * ends * uIntensity * vThin * (1.0 - vFog);
    alpha *= mix(1.0, exp(-vAbove * 0.6), uMirror);
    if (alpha < 0.003) discard;
    gl_FragColor = vec4(mix(vColor, vec3(1.0), pow(facing, 12.0) * uCore), min(alpha, 1.0));
  }
`,ca=`
  ${ce}
  attribute vec4 aSeed;
  attribute float aEnd;
  uniform float uTravel;
  uniform float uStretch;
  uniform float uSpread;
  varying float vAlpha;
  void main() {
    float x = (aSeed.x - 0.5) * uSpread;
    float y = mix(1.0, 42.0, aSeed.y * aSeed.y);
    float speed = mix(140.0, 260.0, aSeed.w);
    float z = -uTravel + mod(uTime * speed + aSeed.z * uTravel, uTravel);
    float len = (0.6 + uStretch * 7.0) * mix(0.6, 1.4, aSeed.w);
    vec3 p = vec3(x, y, z + aEnd * len);
    p += bend(abs(p.z / uTravel));
    vec4 mv = modelViewMatrix * vec4(p, 1.0);
    gl_Position = projectionMatrix * mv;
    vAlpha = aEnd * (1.0 - smoothstep(uFogNear, uFogFar, -mv.z));
  }
`,da=`
  uniform vec3 uColor;
  uniform float uIntensity;
  varying float vAlpha;
  void main() {
    gl_FragColor = vec4(uColor, vAlpha * uIntensity);
  }
`,va=`
  ${ce}
  uniform float uTravel;
  uniform float uWidth;
  varying vec2 vRoad;
  varying float vFog;
  void main() {
    vec3 p = position;
    p.x *= uWidth;
    vRoad = vec2(p.x, p.z);
    p += bend(abs(p.z / uTravel));
    vec4 mv = modelViewMatrix * vec4(p, 1.0);
    gl_Position = projectionMatrix * mv;
    vFog = smoothstep(uFogNear, uFogFar, -mv.z);
  }
`,fa=`
  uniform float uTime;
  uniform vec3 uRoadColor;
  uniform vec3 uLineColor;
  uniform vec3 uBackground;
  uniform float uRoadWidth;
  uniform float uMedian;
  uniform float uLanes;
  uniform float uTransparent;
  uniform float uOpacity;
  varying vec2 vRoad;
  varying float vFog;
  float stripe(float d, float w) {
    float aa = fwidth(d) * 1.2;
    return 1.0 - smoothstep(w - aa, w + aa, d);
  }
  void main() {
    float rx = abs(vRoad.x) - uMedian * 0.5;
    vec3 color = rx < 0.0 ? mix(uRoadColor, uLineColor, 0.12) : uRoadColor;
    if (rx >= 0.0) {
      float laneWidth = uRoadWidth / uLanes;
      float shoulder = max(stripe(abs(rx - 0.3), 0.07), stripe(abs(rx - (uRoadWidth - 0.3)), 0.07));
      float nearest = floor(rx / laneWidth + 0.5);
      float inner = step(0.5, nearest) * step(nearest, uLanes - 0.5);
      float dash = step(0.5, fract((vRoad.y - uTime * 120.0) / 14.0));
      float marks = max(shoulder, stripe(abs(rx - nearest * laneWidth), 0.06) * inner * dash);
      color = mix(color, uLineColor, marks);
    }
    float alpha = mix(1.0, 1.0 - vFog, uTransparent) * uOpacity;
    gl_FragColor = vec4(mix(color, uBackground, vFog * (1.0 - uTransparent)), alpha);
  }
`,ma=`
  varying vec2 vUv;
  void main() {
    vUv = uv;
    gl_Position = vec4(position.xy, 0.0, 1.0);
  }
`,ha=`
  uniform sampler2D uTexture;
  uniform vec2 uTexel;
  varying vec2 vUv;
  vec4 tap(vec2 offset) {
    return min(texture2D(uTexture, vUv + uTexel * offset), vec4(1.0));
  }
  void main() {
    vec4 sum = tap(vec2(0.0)) * 4.0 + tap(vec2(-1.0, -1.0)) + tap(vec2(1.0, -1.0)) + tap(vec2(-1.0, 1.0)) + tap(vec2(1.0, 1.0));
    gl_FragColor = sum * 0.125;
  }
`,ht=`
  uniform sampler2D uTexture;
  uniform vec2 uTexel;
  varying vec2 vUv;
  vec4 tent() {
    vec4 sum = texture2D(uTexture, vUv + uTexel * vec2(-1.0, 0.0));
    sum += texture2D(uTexture, vUv + uTexel * vec2(1.0, 0.0));
    sum += texture2D(uTexture, vUv + uTexel * vec2(0.0, -1.0));
    sum += texture2D(uTexture, vUv + uTexel * vec2(0.0, 1.0));
    sum += texture2D(uTexture, vUv + uTexel * vec2(-0.5, -0.5)) * 2.0;
    sum += texture2D(uTexture, vUv + uTexel * vec2(0.5, -0.5)) * 2.0;
    sum += texture2D(uTexture, vUv + uTexel * vec2(-0.5, 0.5)) * 2.0;
    sum += texture2D(uTexture, vUv + uTexel * vec2(0.5, 0.5)) * 2.0;
    return sum / 12.0;
  }
`,pa=`
  ${ht}
  void main() {
    gl_FragColor = tent();
  }
`,ga=`
  ${ht}
  uniform float uStrength;
  uniform float uCeiling;
  uniform float uLight;
  void main() {
    vec4 color = tent() * uStrength;
    float peak = max(uLight > 0.5 ? color.a : max(color.r, max(color.g, color.b)), 0.0001);
    color *= uCeiling * (1.0 - exp(-peak / uCeiling)) / peak;
    gl_FragColor = uLight > 0.5 ? color : vec4(color.rgb, 0.0);
  }
`;let D=null;const $=n=>{if(D=D??document.createElement("canvas").getContext("2d"),!D)return[1,1,1];D.fillStyle="#000000",D.fillStyle=n;const a=String(D.fillStyle);if(a.startsWith("#")){const d=parseInt(a.slice(1,7),16);return[(d>>16&255)/255,(d>>8&255)/255,(d&255)/255]}const u=a.match(/[\d.]+/g)?.map(Number)??[0,0,0];return[u[0]/255,u[1]/255,u[2]/255]},Se=(n,a,u)=>{const d=u.length?u:["#ffffff"];for(let v=0;v<K;v++)n.value[v].fromArray($(d[v%d.length]));a.value=Math.min(d.length,K)},mt=n=>{const a=new ta;return a.setIndex(n.index),Object.entries(n.attributes).forEach(([u,d])=>a.setAttribute(u,d)),a},U=n=>Math.sin(n)*.5+.5,ie=(n,a)=>Math.cos(Math.PI*n*4+a)*25+Math.cos(Math.PI*n*8+a*2)**2*5,le=(n,a)=>-U(Math.PI*n*8+a)*10-U(Math.PI*n+a/8)**5*10,ue=(n,a)=>Math.sin(n*Math.PI*4+a)*10,se=(n,a)=>Math.abs(n*10)**2+Math.sin(n*Math.PI*8+a)*20,xa=(n,a)=>{const{PI:u,cos:d,sin:v}=Math;return[[d(n*u*5+a)*25-d(.02*u*5+a)*25,v(n*u*2+u*.5+a)*15-v(.02*u*2+u*.5+a)*15,0],[ie(n,a)-ie(.0125,a),le(n,a)-le(.0125,a),0],[d(n*u*3+a)*30-d(.02*u*3+a)*30,U(n*u*6+a)*30-U(.02*u*6+a)*30,U(n*u*10+a)*20-U(.02*u*10+a)*20],[v(n*u*2+a)*35-v(.0125*u*2+a)*35,v(n*u*3+a)*10-v(.0125*u*3+a)*10,0],[ue(n,a)-ue(.02,a),se(n,a)-se(.02,a),0]]},wa=(n,a)=>{const[d,,v,q]=xa(.025,n);return[[d[0]*a*2,d[1]*a*.4,-3],[(ie(.025,n)-ie(.025+.007,n))*a*-2,(le(.025,n)-le(.025+.007,n))*a*-5,-10],[v[0]*a*2,v[1]*a*2,v[2]*a*2-5],[q[0]*a,q[1]*a,-5],[(ue(.025,n)-ue(.025+.01,n))*a*-2,(se(.025,n)-se(.025+.01,n))*a*-4,-10]]},Ma=({curve:n="winding",curvature:a=1,speed:u=1,boost:d=3,fov:v=90,boostFov:q=130,lanes:pt=3,roadWidth:gt=10,medianWidth:xt=2,density:wt=40,trailLength:yt=1,lightSize:Ct=1,poles:bt=20,poleHeight:Mt=1,dust:Tt=100,glow:St=.6,reflections:At=.5,steer:Rt=.35,tailColors:Ae,headColors:Re,poleColors:Ee,roadColor:Et,roadOpacity:Ft=.1,lineColor:Pt,background:It,theme:Fe="dark",interactive:Lt=!0,boosting:Wt=!1,onBoostStart:Pe,onBoostEnd:Ie,className:Le="",style:zt})=>{const We=ne.useRef(null),S=ft[Fe]??ft.dark,ze={light:Fe==="light",curve:vt.includes(n)?n:"winding",curvature:Math.max(0,a),speed:Math.max(0,u),boost:Math.max(1,d),fov:Math.min(170,Math.max(20,v)),boostFov:Math.min(170,Math.max(20,q)),lanes:Math.max(1,Math.round(pt)),roadWidth:Math.max(1,gt),medianWidth:Math.max(0,xt),density:Math.min(O,Math.max(0,Math.round(wt))),trailLength:Math.max(.05,yt),lightSize:Math.max(.1,Ct),poles:Math.min(Y,Math.max(0,Math.round(bt))),poleHeight:Math.max(.1,Mt),dust:Math.min(j,Math.max(0,Math.round(Tt))),glow:Math.max(0,St),reflections:Math.max(0,At),steer:Math.max(0,Rt),tailColors:Ae?.length?Ae:S.tail,headColors:Re?.length?Re:S.head,poleColors:Ee?.length?Ee:S.poles,roadColor:Et??S.road,roadOpacity:Math.min(1,Math.max(0,Ft)),lineColor:Pt??S.lines,background:It??S.background,dustColor:S.dust,interactive:Lt,boosting:Wt},W=ne.useRef(ze);W.current=ze;const de=ne.useRef({onBoostStart:Pe,onBoostEnd:Ie});return de.current={onBoostStart:Pe,onBoostEnd:Ie},ne.useEffect(()=>{const m=We.current;if(!m)return;const Xe=window.matchMedia?.("(prefers-reduced-motion: reduce)").matches??!1,s=new Nt({antialias:!0,alpha:!0,powerPreference:"high-performance"});s.outputColorSpace=it,s.autoClear=!1,s.setPixelRatio(Math.min(window.devicePixelRatio||1,2)),m.appendChild(s.domElement);const z=new lt,p=new kt(W.current.fov,1,.1,1e4);p.position.set(0,8,-5);const g={uTime:{value:0},uCurvature:{value:1},uCurveA:{value:new ea},uCurveB:{value:0},uFogNear:{value:H*.22},uFogFar:{value:H*.95},uTravel:{value:H},uStretch:{value:0},uPixel:{value:.001}},x=[],J=[],Q=(t,e,r,c={})=>{const h=new st({vertexShader:t,fragmentShader:e,uniforms:{...g,...r},transparent:!0,depthWrite:!1,...c});return x.push(h),h},_e=()=>({value:Array.from({length:K},()=>new M(1,1,1))}),Z=new ut(1,H,1,220);Z.rotateX(-Math.PI/2),Z.translate(0,0,-H/2),x.push(Z);const w={uWidth:{value:1},uRoadColor:{value:new M},uLineColor:{value:new M},uBackground:{value:new M},uRoadWidth:{value:10},uMedian:{value:2},uLanes:{value:3},uTransparent:{value:0},uOpacity:{value:1}},ee=Q(va,fa,w,{transparent:!0,depthWrite:!0}),te=new re(Z,ee);te.frustumCulled=!1,te.renderOrder=0,te.layers.enable(1),z.add(te);const Be=new Gt(new Ht(new M(0,0,0),new M(0,0,-1)),24,1,7,!1);x.push(Be);const Oe=(t,e,r)=>{const c=mt(Be),h=new Float32Array(O*2*4),f=new Float32Array(O*2*4),P=new Float32Array(O*2),N=new Float32Array(O*2);for(let b=0;b<O;b++){const B=[Math.random(),Math.random(),Math.random(),Math.random()],I=[Math.random(),Math.random(),Math.random(),Math.random()*Math.random()],G=Math.random();for(let i=0;i<2;i++){const l=b*2+i;h.set(B,l*4),f.set(I,l*4),P[l]=i?.5:-.5,N[l]=G}}c.setAttribute("aSeedA",new L(h,4)),c.setAttribute("aSeedB",new L(f,4)),c.setAttribute("aPair",new L(P,1)),c.setAttribute("aTone",new L(N,1)),c.instanceCount=0,x.push(c);const k={uRoadX:{value:0},uRoadWidth:{value:10},uLanes:{value:3},uDirection:{value:t},uSpeedRange:{value:new Te(...r)},uTrail:{value:1},uSize:{value:1},uColors:_e(),uColorCount:{value:1},uFade:{value:new Te(...e)}},oe=(b,B,I,G)=>{const i=Q(ia,la,{...k,uRadiusScale:{value:b},uSharp:{value:B},uMirror:{value:I},uIntensity:{value:1},uCore:{value:0}},{depthTest:!I});J.push(i);const l=new re(c,i);return l.frustumCulled=!1,l.renderOrder=G,I||l.layers.enable(1),z.add(l),i};return{geometry:c,uniforms:k,reflection:oe(2.1,1.2,1,1),core:oe(1,.85,0,3)}},ve=Oe(1,[0,.6],[60,80]),fe=Oe(-1,[1,.4],[120,160]),De=new Yt(1,1,1,8,1,!0);x.push(De);const A=mt(De),Ue=new Float32Array(Y*2*4),Ve=new Float32Array(Y*2),Ne=new Float32Array(Y*2);for(let t=0;t<Y;t++)for(let e=0;e<2;e++){const r=t*2+e;Ue.set([Math.random(),Math.random(),Math.random(),Math.random()],r*4),Ve[r]=t+(e?.5:0),Ne[r]=e?1:-1}A.setAttribute("aSeed",new L(Ue,4)),A.setAttribute("aIndex",new L(Ve,1)),A.setAttribute("aSide",new L(Ne,1)),A.instanceCount=0,x.push(A);const X={uCount:{value:20},uEdge:{value:11},uHeight:{value:1},uColors:_e(),uColorCount:{value:1}},ke=(t,e,r,c)=>{const h=Q(ua,sa,{...X,uRadiusScale:{value:t},uSharp:{value:e},uMirror:{value:r},uIntensity:{value:1},uCore:{value:0}},{depthTest:!r});J.push(h);const f=new re(A,h);return f.frustumCulled=!1,f.renderOrder=c,r||f.layers.enable(1),z.add(f),h},me={reflection:ke(2.4,1.2,1,1),core:ke(1,.8,0,3)},R=new jt,he=new Float32Array(j*2*4),Ge=new Float32Array(j*2);for(let t=0;t<j;t++){const e=[Math.random(),Math.random(),Math.random(),Math.random()];he.set(e,t*8),he.set(e,t*8+4),Ge[t*2+1]=1}R.setAttribute("position",new Me(new Float32Array(j*2*3),3)),R.setAttribute("aSeed",new Me(he,4)),R.setAttribute("aEnd",new Me(Ge,1)),R.setDrawRange(0,0),x.push(R);const ae={uSpread:{value:140},uColor:{value:new M(1,1,1)},uIntensity:{value:.5}},He=Q(ca,da,ae);J.push(He);const pe=new $t(R,He);pe.frustumCulled=!1,pe.renderOrder=4,z.add(pe);const Xt=s.extensions.has("EXT_color_buffer_float")||s.extensions.has("EXT_color_buffer_half_float"),y=Array.from({length:5},(t,e)=>{const r=new Kt(1,1,{type:Xt?qt:Jt,depthBuffer:e===0});return x.push(r),r}),Ye=new lt,_t=new Qt(-1,1,1,-1,0,1),je=new ut(2,2);x.push(je);const ge=new re(je);ge.frustumCulled=!1,Ye.add(ge);const xe=(t,e)=>{const r=new st({vertexShader:ma,fragmentShader:t,uniforms:{uTexture:{value:null},uTexel:{value:new Te},uStrength:{value:1},uCeiling:{value:1},uLight:{value:0}},depthTest:!1,depthWrite:!1,...e});return x.push(r),r},Bt=xe(ha,{blending:ra}),Ot=xe(pa,{blending:dt,blendSrc:T,blendDst:T,blendSrcAlpha:T,blendDstAlpha:T}),E=xe(ga,{blending:dt,blendSrc:T}),we=(t,e,r)=>{ge.material=t,t.uniforms.uTexture.value=e.texture,t.uniforms.uTexel.value.set(1/e.width,1/e.height),s.setRenderTarget(r),s.render(Ye,_t)},$e=new Zt;let Ke=0;const o={boost:0,held:!1,fov:W.current.fov,fovVelocity:0,steerX:0,steerY:0,pointerX:0,pointerY:0,weights:[0,0,0,0,0],visible:!0},C={tail:"",head:"",poles:"",surface:"",light:null},F=new M;let V=0,ye=performance.now(),Ce=!0;const Dt=t=>{const e=t.tailColors.join();e!==C.tail&&(C.tail=e,Se(ve.uniforms.uColors,ve.uniforms.uColorCount,t.tailColors));const r=t.headColors.join();r!==C.head&&(C.head=r,Se(fe.uniforms.uColors,fe.uniforms.uColorCount,t.headColors));const c=t.poleColors.join();c!==C.poles&&(C.poles=c,Se(X.uColors,X.uColorCount,t.poleColors));const h=[t.roadColor,t.lineColor,t.background,t.dustColor].join();if(h!==C.surface){C.surface=h,w.uRoadColor.value.fromArray($(t.roadColor)),w.uLineColor.value.fromArray($(t.lineColor)),ae.uColor.value.fromArray($(t.dustColor));const f=t.background==="transparent",P=f?[0,0,0]:$(t.background);w.uBackground.value.fromArray(P),w.uTransparent.value=f?1:0,$e.setRGB(...P,it),Ke=f?0:1}C.light!==t.light&&(C.light=t.light,J.forEach(f=>{f.blending=t.light?aa:oa,f.needsUpdate=!0}),E.blendDst=t.light?ct:T,E.blendSrcAlpha=t.light?T:na,E.blendDstAlpha=t.light?ct:T,E.uniforms.uLight.value=t.light?1:0)};let be=!1;const Ut=()=>{const t=Math.max(1,m.clientWidth),e=Math.max(1,m.clientHeight);s.setSize(t,e,!1),y.forEach((r,c)=>r.setSize(Math.max(1,Math.round(t/2**(c+1))),Math.max(1,Math.round(e/2**(c+1))))),p.aspect=t/e,p.updateProjectionMatrix()},qe=()=>{be=!0,Qe()},Je=t=>{if(V=0,be&&(be=!1,Ut()),!Ce)return;const e=W.current,r=Math.min(.05,Math.max(.001,(t-ye)/1e3));ye=t,Dt(e);const c=o.held&&e.interactive||e.boosting?1:0;o.boost+=(c-o.boost)*(1-Math.exp(-r/(c>o.boost?.28:.85)));const h=e.speed*(Xe?.3:1)*(1+(e.boost-1)*o.boost);g.uTime.value+=r*h,g.uStretch.value=o.boost*1.1,g.uCurvature.value=e.curvature;const f=vt.indexOf(e.curve)-1,P=1-Math.exp(-r/.6);o.weights=o.weights.map((i,l)=>i+((l===f?1:0)-i)*P),g.uCurveA.value.set(o.weights[0],o.weights[1],o.weights[2],o.weights[3]),g.uCurveB.value=o.weights[4];const N=e.roadWidth/2+e.medianWidth/2,k=.45+.55*e.roadOpacity;[ve,fe].forEach((i,l)=>{i.geometry.instanceCount=e.density*2,i.uniforms.uRoadX.value=l?N:-N,i.uniforms.uRoadWidth.value=e.roadWidth,i.uniforms.uLanes.value=e.lanes,i.uniforms.uTrail.value=e.trailLength,i.uniforms.uSize.value=e.lightSize,i.core.uniforms.uIntensity.value=e.light?.95:1+.35*o.boost,i.core.uniforms.uCore.value=e.light?0:.75,i.reflection.uniforms.uIntensity.value=e.reflections*(e.light?.22:.42)*k}),A.instanceCount=e.poles*2,X.uCount.value=Math.max(1,e.poles),X.uEdge.value=e.roadWidth+e.medianWidth/2+.8,X.uHeight.value=e.poleHeight,me.core.uniforms.uIntensity.value=e.light?.9:1,me.core.uniforms.uCore.value=e.light?0:.6,me.reflection.uniforms.uIntensity.value=e.reflections*(e.light?.2:.38)*k,R.setDrawRange(0,e.dust*2),ae.uIntensity.value=(e.light?.35:.45)*(1+o.boost),ae.uSpread.value=(e.roadWidth*2+e.medianWidth)*5,w.uWidth.value=e.roadWidth*2+e.medianWidth+3,w.uRoadWidth.value=e.roadWidth,w.uMedian.value=e.medianWidth,w.uLanes.value=e.lanes,w.uOpacity.value=e.roadOpacity,ee.depthWrite=e.roadOpacity>.5;const oe=Xe?e.fov:e.fov+(e.boostFov-e.fov)*o.boost;o.fovVelocity+=((oe-o.fov)*90-o.fovVelocity*13)*r,o.fov+=o.fovVelocity*r,p.fov=o.fov,g.uPixel.value=2*Math.tan(o.fov*Math.PI/360)/Math.max(1,s.domElement.height);const b=1-Math.exp(-r/.35),B=e.interactive?e.steer:0;o.steerX+=(o.pointerX*B-o.steerX)*b,o.steerY+=(o.pointerY*B-o.steerY)*b,p.position.set(o.steerX*e.roadWidth*.45,8-o.steerY*2.5,-5);const I=wa(g.uTime.value,e.curvature),G=1-o.weights.reduce((i,l)=>i+l,0);if(F.set(0,0,-10*G),I.forEach((i,l)=>{F.x+=i[0]*o.weights[l],F.y+=i[1]*o.weights[l],F.z+=i[2]*o.weights[l]}),F.x+=o.steerX*2.5,F.add(p.position),p.lookAt(F),p.updateProjectionMatrix(),s.setRenderTarget(null),s.setClearColor($e,Ke),s.clear(),s.render(z,p),e.glow>0){const i=g.uPixel.value;g.uPixel.value=i*(s.domElement.height/y[0].height),p.layers.set(1),ee.colorWrite=!1,s.setRenderTarget(y[0]),s.setClearColor(0,0),s.clear(),s.render(z,p),ee.colorWrite=!0,p.layers.set(0),g.uPixel.value=i;for(let l=1;l<y.length;l++)we(Bt,y[l-1],y[l]);for(let l=y.length-1;l>1;l--)we(Ot,y[l],y[l-1]);E.uniforms.uStrength.value=e.glow*(e.light?.5:1.4),E.uniforms.uCeiling.value=e.glow*(e.light?.3:.5),we(E,y[1],null)}o.visible&&(V=requestAnimationFrame(Je))},Qe=()=>{V||!Ce||!o.visible||(ye=performance.now(),V=requestAnimationFrame(Je))},Ze=t=>{o.held!==t&&(o.held=t,W.current.interactive&&(t?de.current.onBoostStart?.():de.current.onBoostEnd?.()))},et=t=>{t.button!==0&&t.pointerType==="mouse"||Ze(!0)},_=()=>Ze(!1),tt=t=>{const e=m.getBoundingClientRect();o.pointerX=(t.clientX-e.left)/e.width*2-1,o.pointerY=(t.clientY-e.top)/e.height*2-1},at=()=>{o.pointerX=0,o.pointerY=0},ot=t=>{W.current.interactive&&t.preventDefault()},nt=new ResizeObserver(qe);nt.observe(m);const rt=new IntersectionObserver(t=>{o.visible=t.some(e=>e.isIntersecting),o.visible&&Qe()});return rt.observe(m),m.addEventListener("pointerdown",et),m.addEventListener("pointermove",tt),m.addEventListener("pointerleave",at),m.addEventListener("contextmenu",ot),window.addEventListener("pointerup",_),window.addEventListener("pointercancel",_),window.addEventListener("blur",_),qe(),()=>{Ce=!1,cancelAnimationFrame(V),nt.disconnect(),rt.disconnect(),m.removeEventListener("pointerdown",et),m.removeEventListener("pointermove",tt),m.removeEventListener("pointerleave",at),m.removeEventListener("contextmenu",ot),window.removeEventListener("pointerup",_),window.removeEventListener("pointercancel",_),window.removeEventListener("blur",_),x.forEach(t=>t.dispose()),s.dispose(),s.domElement.remove()}},[]),Vt.jsx("div",{ref:We,className:`hyperspeed${Le?` ${Le}`:""}`,style:zt})};export{Ma as default};
