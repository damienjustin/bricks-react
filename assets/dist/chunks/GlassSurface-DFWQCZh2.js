import{r as p,j as E}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const W=1e20,it=`#version 300 es
in vec2 aPosition;
void main() {
  gl_Position = vec4(aPosition, 0.0, 1.0);
}`,ct=`#version 300 es
precision highp float;
uniform sampler2D uBackdrop;
uniform sampler2D uMap;
uniform vec2 uCanvas;
uniform vec2 uSize;
uniform vec2 uOrigin;
uniform vec2 uStep;
uniform vec3 uScale;
uniform ivec2 uChannel;
uniform float uSpread;
uniform float uLod;
uniform float uSaturation;
out vec4 outColor;

vec4 bend(vec2 p) {
  vec4 map = texture(uMap, clamp(p / uSize, 0.0, 1.0));
  vec2 shift = vec2(map[uChannel.x], map[uChannel.y]) - 0.5;
  vec2 base = uOrigin + p * uStep;
  vec4 red = textureLod(uBackdrop, base + shift * uScale.r * uStep, uLod);
  vec4 green = textureLod(uBackdrop, base + shift * uScale.g * uStep, uLod);
  vec4 blue = textureLod(uBackdrop, base + shift * uScale.b * uStep, uLod);
  return vec4(red.r, green.g, blue.b, (red.a + green.a + blue.a) / 3.0);
}

void main() {
  vec2 p = vec2(gl_FragCoord.x, uCanvas.y - gl_FragCoord.y) / uCanvas * uSize;
  vec4 color = vec4(0.0);
  if (uSpread < 0.05) {
    color = bend(p);
  } else {
    float total = 0.0;
    for (int j = -2; j <= 2; j++) {
      for (int i = -2; i <= 2; i++) {
        vec2 offset = vec2(float(i), float(j)) * uSpread * 0.8;
        float weight = exp(-dot(offset, offset) / (2.0 * uSpread * uSpread));
        color += bend(p + offset) * weight;
        total += weight;
      }
    }
    color /= total;
  }
  vec3 rgb = color.a > 0.0 ? color.rgb / color.a : vec3(0.0);
  float s = uSaturation;
  mat3 tone = mat3(
    0.213 + 0.787 * s, 0.213 - 0.213 * s, 0.213 - 0.213 * s,
    0.715 - 0.715 * s, 0.715 + 0.285 * s, 0.715 - 0.715 * s,
    0.072 - 0.072 * s, 0.072 - 0.072 * s, 0.072 + 0.928 * s
  );
  rgb = clamp(tone * rgb, 0.0, 1.0);
  outColor = vec4(rgb * color.a, color.a);
}`,Pe={R:0,G:1,B:2,A:3},lt=t=>{const n=(r,o)=>{const d=t.createShader(r);return d?(t.shaderSource(d,o),t.compileShader(d),t.getShaderParameter(d,t.COMPILE_STATUS)?d:(t.deleteShader(d),null)):null},a=n(t.VERTEX_SHADER,it),s=n(t.FRAGMENT_SHADER,ct),i=t.createProgram();return!a||!s||!i?null:(t.attachShader(i,a),t.attachShader(i,s),t.bindAttribLocation(i,0,"aPosition"),t.linkProgram(i),t.deleteShader(a),t.deleteShader(s),t.getProgramParameter(i,t.LINK_STATUS)?i:(t.deleteProgram(i),null))},ut=t=>{if(typeof window>"u"||!t)return null;const n=typeof t=="object"&&"current"in t?t.current:t;return n instanceof HTMLImageElement||n instanceof HTMLVideoElement||n instanceof HTMLCanvasElement?n:null},He=t=>t instanceof HTMLImageElement?[t.naturalWidth,t.naturalHeight]:t instanceof HTMLVideoElement?[t.videoWidth,t.videoHeight]:[t.width,t.height],Be=(t,n)=>{if(!t)return n/2;if(t.endsWith("%"))return parseFloat(t)/100*n;const a=parseFloat(t);return Number.isFinite(a)?a:n/2},ft=t=>{const n=t.getBoundingClientRect(),[a,s]=He(t),i=getComputedStyle(t),r=i.objectFit||"fill";if(!a||!s||r==="fill")return{x:n.left,y:n.top,width:n.width,height:n.height};const o=Math.min(n.width/a,n.height/s),d=Math.max(n.width/a,n.height/s),c=r==="cover"?d:r==="contain"?o:r==="none"?1:Math.min(1,o),l=a*c,w=s*c,[v,M]=(i.objectPosition||"50% 50%").split(" ");return{x:n.left+Be(v,n.width-l),y:n.top+Be(M??v,n.height-w),width:l,height:w}},Ue=(t,n,a,s,i)=>{let r=0;a[0]=0,s[0]=-W,s[1]=W;for(let o=1;o<i;o++){let d=(t[o]+o*o-(t[a[r]]+a[r]*a[r]))/(2*o-2*a[r]);for(;d<=s[r];)r--,d=(t[o]+o*o-(t[a[r]]+a[r]*a[r]))/(2*o-2*a[r]);r++,a[r]=o,s[r]=d,s[r+1]=W}r=0;for(let o=0;o<i;o++){for(;s[r+1]<o;)r++;n[o]=(o-a[r])*(o-a[r])+t[a[r]]}},ke=(t,n,a)=>{const s=Math.max(n,a),i=new Float64Array(s),r=new Float64Array(s),o=new Int32Array(s),d=new Float64Array(s+1);for(let c=0;c<n;c++){for(let l=0;l<a;l++)i[l]=t[l*n+c];Ue(i,r,o,d,a);for(let l=0;l<a;l++)t[l*n+c]=r[l]}for(let c=0;c<a;c++){for(let l=0;l<n;l++)i[l]=t[c*n+l];Ue(i,r,o,d,n);for(let l=0;l<n;l++)t[c*n+l]=r[l]}},je=(t,n,a,s,i,r)=>{const o=1/(2*r+1);let d=t[a]*(r+1);for(let c=1;c<=r;c++)d+=t[a+Math.min(c,i-1)*s];for(let c=0;c<i;c++)n[a+c*s]=d*o,d+=t[a+Math.min(c+r+1,i-1)*s]-t[a+Math.max(c-r,0)*s]},dt=(t,n,a,s)=>{const i=new Float32Array(n*a);for(let r=0;r<3;r++){for(let o=0;o<a;o++)je(t,i,o*n,1,n,s);for(let o=0;o<n;o++)je(i,t,o,n,a,s)}},ce=t=>1/(1+Math.exp(-1.702*t)),Xe=(t,n,a)=>{const s=document.createElement("canvas");s.width=t,s.height=n;const i=s.getContext("2d"),r=i.createImageData(t,n);return a(r.data),i.putImageData(r,0,0),s.toDataURL()},Ne=(t,n,a,s)=>Xe(n,a,i=>{i.fill(255);for(let r=0;r<n*a;r++)i[r*4+3]=255*(1-s(t[r]))}),ht=(t,n,a,s)=>{const i=t.naturalWidth||n,r=t.naturalHeight||a,o=Math.min(n/i,a/r),d={x:(n-i*o)/2,y:(a-r*o)/2,width:i*o,height:r*o},c=Math.max(2,Math.round(n*s)),l=Math.max(2,Math.round(a*s)),w=document.createElement("canvas");w.width=c,w.height=l;const v=w.getContext("2d",{willReadFrequently:!0});v.drawImage(t,d.x*s,d.y*s,d.width*s,d.height*s);const M=v.getImageData(0,0,c,l).data,b=new Float32Array(c*l),S=new Float32Array(c*l);for(let x=0;x<c*l;x++){const I=.5-M[x*4+3]/255;b[x]=I>=.5?W:Math.max(I,0)**2,S[x]=I<=-.5?W:Math.min(I,0)**2}ke(b,c,l),ke(S,c,l);const $=new Float32Array(c*l);for(let x=0;x<c*l;x++)$[x]=(Math.sqrt(S[x])-Math.sqrt(b[x]))/s;return{box:d,depth:$,w:c,h:l,ratio:s,line:Ne($,c,l,x=>ce(x-1)),glow:Ne($,c,l,x=>ce((x-4)/5))}},mt=(t,n,a,s,i)=>{const{depth:r,w:o,h:d,ratio:c}=t,l=n+a*2,w=new Float32Array(o*d);for(let v=0;v<o*d;v++)w[v]=Math.min(Math.max(r[v],-6),l);return dt(w,o,d,Math.max(1,Math.round(Math.max(1.5,a*.35)*c))),Xe(o,d,v=>{for(let M=0;M<d;M++)for(let b=0;b<o;b++){const S=M*o+b,$=w[S+(b<o-1?1:0)]-w[S-(b>0?1:0)],x=w[S+(M<d-1?o:0)]-w[S-(M>0?o:0)],I=s*ce((r[S]-n)/a),k=(1-I)*c*.25,P=I*(i-.5);v[S*4]=255*(.5+$*k+P),v[S*4+1]=255*(.5+x*k+P),v[S*4+2]=255*(.5+P),v[S*4+3]=255}})},xt=({children:t,width:n=200,height:a=80,borderRadius:s=20,borderWidth:i=.07,brightness:r=50,opacity:o=.93,blur:d=11,displace:c=0,backgroundOpacity:l=0,saturation:w=1,distortionScale:v=-180,redOffset:M=0,greenOffset:b=10,blueOffset:S=20,xChannel:$="R",yChannel:x="G",mixBlendMode:I="difference",refraction:k=!0,renderer:P="auto",backdrop:le,shape:R,className:We="",style:Oe={}})=>{const O=p.useId().replace(/:/g,"-"),Z=`glass-filter-${O}`,ue=`red-grad-${O}`,fe=`blue-grad-${O}`,de=`soft-${O}`,[he,Ve]=p.useState(!1),[qe,ze]=p.useState(!1),[Ye,ee]=p.useState(!1),[me,Ke]=p.useState(""),[V,ge]=p.useState({src:"",image:null}),[q,pe]=p.useState(null),F=p.useRef(null),xe=p.useRef(null),Ee=p.useRef(null),ve=p.useRef(null),Se=p.useRef(null),Re=p.useRef(null),te=p.useRef(null),we=p.useRef(""),j=p.useRef(""),ye=p.useRef(null),Te=p.useRef(null);Te.current={backdrop:le,displace:c,saturation:w,distortionScale:v,redOffset:M,greenOffset:b,blueOffset:S,xChannel:$,yChannel:x};const Je=()=>{const m=F.current?.getBoundingClientRect(),f=m?.width||400,e=m?.height||200,_=Math.min(f,e)*(i*.5),h=`
      <svg width="${f}" height="${e}" viewBox="0 0 ${f} ${e}" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="${ue}" x1="100%" y1="0%" x2="0%" y2="0%">
            <stop offset="0%" stop-color="#0000"/>
            <stop offset="100%" stop-color="red"/>
          </linearGradient>
          <linearGradient id="${fe}" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#0000"/>
            <stop offset="100%" stop-color="blue"/>
          </linearGradient>
          <filter id="${de}" filterUnits="userSpaceOnUse" x="0" y="0" width="${f}" height="${e}" color-interpolation-filters="sRGB">
            <feGaussianBlur stdDeviation="${d}" />
          </filter>
        </defs>
        <rect x="0" y="0" width="${f}" height="${e}" fill="black"></rect>
        <rect x="0" y="0" width="${f}" height="${e}" rx="${s}" fill="url(#${ue})" />
        <rect x="0" y="0" width="${f}" height="${e}" rx="${s}" fill="url(#${fe})" style="mix-blend-mode: ${I}" />
        <rect x="${_}" y="${_}" width="${f-_*2}" height="${e-_*2}" rx="${s}" fill="hsl(0 0% ${r}% / ${o})" filter="url(#${de})" />
      </svg>
    `;return`data:image/svg+xml,${encodeURIComponent(h)}`},Me=()=>{j.current=we.current||Je(),xe.current?.setAttribute("href",j.current)};p.useEffect(()=>{Me(),[{ref:Ee,offset:M},{ref:ve,offset:b},{ref:Se,offset:S}].forEach(({ref:m,offset:f})=>{m.current&&(m.current.setAttribute("scale",(v+f).toString()),m.current.setAttribute("xChannelSelector",$),m.current.setAttribute("yChannelSelector",x))}),Re.current?.setAttribute("stdDeviation",c.toString())},[me,n,a,s,i,r,o,d,c,v,M,b,S,$,x,I]),p.useEffect(()=>{if(!F.current)return;const m=new ResizeObserver(()=>{const f=F.current;f&&Ke(`${f.offsetWidth}x${f.offsetHeight}`)});return m.observe(F.current),()=>{m.disconnect()}},[]),p.useEffect(()=>{if(!R)return;let m=!0;const f=new Image;return f.crossOrigin="anonymous",f.decoding="async",f.onload=()=>m&&ge({src:R,image:f}),f.onerror=()=>m&&ge({src:R,image:null}),f.src=R,()=>{m=!1}},[R]);const z=R&&V.src===R?V.image:null;p.useEffect(()=>{const m=F.current,f=m?.offsetWidth||0,e=m?.offsetHeight||0;let _="",h=null;if(z&&f&&e){const B=Math.min(2,window.devicePixelRatio||1,Math.sqrt(4e5/(f*e)));h=te.current;try{(!h||h.image!==z||h.width!==f||h.height!==e||h.ratio!==B)&&(h={image:z,width:f,height:e,...ht(z,f,e,B)},te.current=h),_=mt(h,Math.min(f,e)*i*.5,Math.max(d,.5),o,r/100)}catch{h=null,te.current=null}}we.current=_,Me(),R&&h?pe({src:R,box:h.box,line:h.line,glow:h.glow}):R&&V.src===R&&pe({src:R,failed:!0})},[R,V,me,i,d,o,r]),p.useEffect(()=>{Ve(Qe()),ze(!0)},[]);const G=qe&&k&&!!le&&!Ye&&(P==="webgl"||P==="auto"&&!he),be=!G&&he&&k,Ae=!G&&!be;p.useEffect(()=>{if(!G)return;const m=ye.current,f=F.current,e=m?.getContext("webgl2",{alpha:!0,premultipliedAlpha:!0,antialias:!1,depth:!1,stencil:!1}),_=e?lt(e):null;if(!m||!f||!e||!_){ee(!0);return}const h={};["uBackdrop","uMap","uCanvas","uSize","uOrigin","uStep","uScale","uChannel","uSpread","uLod","uSaturation"].forEach(u=>{h[u]=e.getUniformLocation(_,u)});const B=e.createVertexArray(),Ie=e.createBuffer();e.bindVertexArray(B),e.bindBuffer(e.ARRAY_BUFFER,Ie),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW),e.enableVertexAttribArray(0),e.vertexAttribPointer(0,2,e.FLOAT,!1,0,0),e.pixelStorei(e.UNPACK_PREMULTIPLY_ALPHA_WEBGL,!0);const Le=()=>{const u=e.createTexture();return e.bindTexture(e.TEXTURE_2D,u),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_S,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_WRAP_T,e.CLAMP_TO_EDGE),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,e.LINEAR),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MAG_FILTER,e.LINEAR),u},ne=Le(),re=Le(),C=document.createElement("canvas"),ae=C.getContext("2d"),A={node:null,key:"",width:0,height:0,mipmapped:!1,ready:!1},U={url:"",ready:!1};let N=0,oe=!0,Y="";const tt=u=>{U.url=u;const g=new Image;g.onload=()=>{if(U.url!==u||!ae)return;const L=Math.min(2,window.devicePixelRatio||1);C.width=Math.max(1,Math.round(f.offsetWidth*L)),C.height=Math.max(1,Math.round(f.offsetHeight*L)),ae.clearRect(0,0,C.width,C.height),ae.drawImage(g,0,0,C.width,C.height),e.bindTexture(e.TEXTURE_2D,re),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,C),U.ready=!0,Y=""},g.src=u},nt=u=>{const g=u instanceof HTMLImageElement;e.bindTexture(e.TEXTURE_2D,ne),e.texImage2D(e.TEXTURE_2D,0,e.RGBA,e.RGBA,e.UNSIGNED_BYTE,u),g&&e.generateMipmap(e.TEXTURE_2D),e.texParameteri(e.TEXTURE_2D,e.TEXTURE_MIN_FILTER,g?e.LINEAR_MIPMAP_LINEAR:e.LINEAR),[A.width,A.height]=He(u),A.mipmapped=g,A.ready=!0},Ce=()=>{if(N=0,!oe||document.hidden)return;N=requestAnimationFrame(Ce);const u=Te.current;if(!u)return;j.current&&j.current!==U.url&&tt(j.current);const g=ut(u.backdrop);if(!g)return;let L="";if(g instanceof HTMLImageElement?L=g.complete&&g.naturalWidth?g.currentSrc||g.src:"":g instanceof HTMLVideoElement?L=g.readyState>=2?`${g.currentSrc}|${g.currentTime}`:"":L=`${g.width}x${g.height}|${performance.now()}`,L&&(g!==A.node||L!==A.key)){try{nt(g)}catch{ee(!0);return}A.node=g,A.key=L,Y=""}if(!A.ready||!U.ready)return;const J=f.offsetWidth,Q=f.offsetHeight;if(!J||!Q)return;const D=f.getBoundingClientRect(),T=ft(g);if(!T.width||!T.height)return;const se=Math.min(2,window.devicePixelRatio||1),H=Math.max(1,Math.round(J*se)),X=Math.max(1,Math.round(Q*se)),Ge=[D.left,D.top,D.width,D.height,T.x,T.y,T.width,T.height,H,X,A.key,U.url,u.displace,u.saturation,u.distortionScale,u.redOffset,u.greenOffset,u.blueOffset,u.xChannel,u.yChannel].join("|");if(Ge===Y)return;Y=Ge,(m.width!==H||m.height!==X)&&(m.width=H,m.height=X);const ie=D.width/J,rt=D.height/Q,at=A.width/T.width*(ie/se),ot=A.width/T.width*ie*Math.max(0,u.displace),st=A.mipmapped?Math.max(0,Math.log2(Math.max(at,ot*.5,1e-6))):0;e.viewport(0,0,H,X),e.useProgram(_),e.bindVertexArray(B),e.activeTexture(e.TEXTURE0),e.bindTexture(e.TEXTURE_2D,ne),e.uniform1i(h.uBackdrop,0),e.activeTexture(e.TEXTURE1),e.bindTexture(e.TEXTURE_2D,re),e.uniform1i(h.uMap,1),e.uniform2f(h.uCanvas,H,X),e.uniform2f(h.uSize,J,Q),e.uniform2f(h.uOrigin,(D.left-T.x)/T.width,(D.top-T.y)/T.height),e.uniform2f(h.uStep,ie/T.width,rt/T.height),e.uniform3f(h.uScale,u.distortionScale+u.redOffset,u.distortionScale+u.greenOffset,u.distortionScale+u.blueOffset),e.uniform2i(h.uChannel,Pe[u.xChannel]??0,Pe[u.yChannel]??1),e.uniform1f(h.uSpread,Math.max(0,u.displace)),e.uniform1f(h.uLod,st),e.uniform1f(h.uSaturation,u.saturation),e.drawArrays(e.TRIANGLES,0,3)},K=()=>{!N&&oe&&!document.hidden&&(N=requestAnimationFrame(Ce))},De=u=>{u.preventDefault(),ee(!0)},Fe=new IntersectionObserver(u=>{oe=u.some(g=>g.isIntersecting),K()});return Fe.observe(f),document.addEventListener("visibilitychange",K),m.addEventListener("webglcontextlost",De),K(),()=>{cancelAnimationFrame(N),Fe.disconnect(),document.removeEventListener("visibilitychange",K),m.removeEventListener("webglcontextlost",De),e.deleteTexture(ne),e.deleteTexture(re),e.deleteBuffer(Ie),e.deleteVertexArray(B),e.deleteProgram(_)}},[G]);const Qe=()=>{if(typeof window>"u"||typeof document>"u")return!1;const m=/Safari/.test(navigator.userAgent)&&!/Chrome/.test(navigator.userAgent),f=/Firefox/.test(navigator.userAgent);if(m||f)return!1;const e=document.createElement("div");return e.style.backdropFilter=`url(#${Z})`,e.style.backdropFilter!==""},y=R&&q?.src===R&&!q.failed?q:null,_e=y?`url("${y.src.replace(/"/g,"%22").replace(/[\n\r]+/g," ")}")`:"",$e=y?`${y.box.x}px ${y.box.y}px / ${y.box.width}px ${y.box.height}px no-repeat`:"",Ze=y?{borderRadius:0,boxShadow:"none",WebkitMask:`${_e} ${$e}`,mask:`${_e} ${$e}`}:R&&q?.src!==R?{opacity:0,transition:"none"}:{},et={...Oe,width:typeof n=="number"?`${n}px`:n,height:typeof a=="number"?`${a}px`:a,borderRadius:`${s}px`,"--glass-frost":l,"--glass-saturation":w,"--filter-id":`url(#${Z})`,...Ze};return E.jsxs("div",{ref:F,className:`glass-surface ${G?"glass-surface--webgl":be?"glass-surface--svg":"glass-surface--fallback"} ${We}`,style:et,children:[E.jsx("svg",{className:"glass-surface__filter",xmlns:"http://www.w3.org/2000/svg",children:E.jsx("defs",{children:E.jsxs("filter",{id:Z,colorInterpolationFilters:"sRGB",x:"0%",y:"0%",width:"100%",height:"100%",children:[E.jsx("feImage",{ref:xe,x:"0",y:"0",width:"100%",height:"100%",preserveAspectRatio:"none",result:"map"}),E.jsx("feDisplacementMap",{ref:Ee,in:"SourceGraphic",in2:"map",id:"redchannel",result:"dispRed"}),E.jsx("feColorMatrix",{in:"dispRed",type:"matrix",values:`1 0 0 0 0
                      0 0 0 0 0
                      0 0 0 0 0
                      0 0 0 1 0`,result:"red"}),E.jsx("feDisplacementMap",{ref:ve,in:"SourceGraphic",in2:"map",id:"greenchannel",result:"dispGreen"}),E.jsx("feColorMatrix",{in:"dispGreen",type:"matrix",values:`0 0 0 0 0
                      0 1 0 0 0
                      0 0 0 0 0
                      0 0 0 1 0`,result:"green"}),E.jsx("feDisplacementMap",{ref:Se,in:"SourceGraphic",in2:"map",id:"bluechannel",result:"dispBlue"}),E.jsx("feColorMatrix",{in:"dispBlue",type:"matrix",values:`0 0 0 0 0
                      0 0 0 0 0
                      0 0 1 0 0
                      0 0 0 1 0`,result:"blue"}),E.jsx("feBlend",{in:"red",in2:"green",mode:"screen",result:"rg"}),E.jsx("feBlend",{in:"rg",in2:"blue",mode:"screen",result:"output"}),E.jsx("feGaussianBlur",{ref:Re,in:"output",stdDeviation:"0.7"})]})})}),G&&E.jsx("canvas",{ref:ye,className:"glass-surface__canvas","aria-hidden":"true"}),G&&E.jsx("span",{className:"glass-surface__frame","aria-hidden":"true",style:y?{boxShadow:"none"}:void 0}),Ae&&E.jsx("span",{className:"glass-surface__sheen","aria-hidden":"true"}),Ae&&!y&&E.jsx("span",{className:"glass-surface__rim","aria-hidden":"true"}),y&&E.jsx("span",{className:"glass-surface__glow","aria-hidden":"true",style:{WebkitMaskImage:`url(${y.glow})`,maskImage:`url(${y.glow})`}}),y&&E.jsx("span",{className:"glass-surface__line","aria-hidden":"true",style:{WebkitMaskImage:`url(${y.line})`,maskImage:`url(${y.line})`}}),E.jsx("div",{className:"glass-surface__content",children:t})]})};export{xt as default};
