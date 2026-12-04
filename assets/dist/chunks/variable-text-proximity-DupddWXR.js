/* empty css                 */import{r,j as d}from"./react-CUuyZoC8.js";import{m as O}from"./motion-v7UBHy0n.js";import{a as T}from"./fonts-BHsFqJRP.js";import"./helpers-CUz_VXi_.js";function W(i){return T("roboto-flex"),{className:"rbb-font-roboto-flex",style:{fontFamily:"'Roboto Flex', sans-serif"},variable:""}}const H=W();function Q(i){r.useEffect(()=>{let o;const s=()=>{i(),o=requestAnimationFrame(s)};return o=requestAnimationFrame(s),()=>cancelAnimationFrame(o)},[i])}function G(i){const o=r.useRef({x:0,y:0});return r.useEffect(()=>{const s=(a,l)=>{if(i?.current){const m=i.current.getBoundingClientRect();o.current={x:a-m.left,y:l-m.top}}else o.current={x:a,y:l}},c=a=>s(a.clientX,a.clientY),u=a=>{const l=a.touches[0];s(l.clientX,l.clientY)};return window.addEventListener("mousemove",c),window.addEventListener("touchmove",u),()=>{window.removeEventListener("mousemove",c),window.removeEventListener("touchmove",u)}},[i]),o}const $="Every letter keeps its own distance from the cursor. Drift across the paragraph and the nearest glyphs gain weight first, then the surrounding words settle back into place.",z=r.forwardRef((i,o)=>{const{label:s,fromFontVariationSettings:c,toFontVariationSettings:u,containerRef:a,radius:l=50,falloff:m="linear",className:b="",onClick:g,style:w,...S}=i,v=r.useRef([]),x=r.useRef([]),F=G(a),E=r.useRef({x:0,y:0}),y=r.useRef({x:null,y:null}),V=r.useRef(!1),[M,C]=r.useState(!1);r.useEffect(()=>{const e=window.matchMedia("(prefers-reduced-motion: reduce)"),t=()=>{V.current=e.matches};return t(),e.addEventListener("change",t),()=>e.removeEventListener("change",t)},[]),r.useEffect(()=>{let e=!1;return document.fonts.ready.then(()=>{e||C(!0)}),()=>{e=!0}},[]),r.useEffect(()=>{M&&v.current.forEach(e=>{if(!e)return;const t=e.style.fontVariationSettings;e.style.fontVariationSettings=c;const h=e.getBoundingClientRect().width;e.style.fontVariationSettings=u;const n=e.getBoundingClientRect().width;e.style.fontVariationSettings=t,e.style.display="inline-block",e.style.textAlign="center",e.style.width=`${Math.max(h,n)}px`})},[c,u,s,M]);const A=r.useMemo(()=>{const e=n=>new Map(n.split(",").map(f=>f.trim()).map(f=>{const[p,R]=f.split(" ");return[p.replace(/['"]/g,""),parseFloat(R)]})),t=e(c),h=e(u);return Array.from(t.entries()).map(([n,f])=>({axis:n,fromValue:f,toValue:h.get(n)??f}))},[c,u]),k=(e,t,h,n)=>Math.sqrt((h-e)**2+(n-t)**2),B=e=>{const t=Math.min(Math.max(1-e/l,0),1);switch(m){case"exponential":return t**2;case"gaussian":return Math.exp(-((e/(l/2))**2)/2);case"linear":default:return t}};Q(()=>{if(!a?.current)return;const e=F.current,t=E.current;if(V.current?(t.x=e.x,t.y=e.y):(t.x+=(e.x-t.x)*.18,t.y+=(e.y-t.y)*.18),y.current.x!==null&&Math.abs(t.x-y.current.x)<.01&&Math.abs(t.y-y.current.y)<.01)return;y.current={x:t.x,y:t.y};const h=a.current.getBoundingClientRect();v.current.forEach((n,f)=>{if(!n)return;const p=n.getBoundingClientRect(),R=p.left+p.width/2-h.left,_=p.top+p.height/2-h.top,N=k(t.x,t.y,R,_);if(N>=l){n.style.fontVariationSettings=c;return}const q=B(N),P=A.map(({axis:I,fromValue:L,toValue:X})=>{const D=L+(X-L)*q;return`'${I}' ${D}`}).join(", ");x.current[f]=P,n.style.fontVariationSettings=P})});const j=s.split(" ");let Y=0;return d.jsxs("span",{ref:o,onClick:g,style:{display:"inline",...w},className:`${H.className} ${b}`,...S,children:[j.map((e,t)=>d.jsxs("span",{className:"hv-variable-word",children:[e.split("").map(h=>{const n=Y++;return d.jsx(O.span,{ref:f=>{v.current[n]=f},className:"hv-variable-letter",style:{fontVariationSettings:x.current[n],fontStyle:u.includes("'slnt' -")?"italic":"normal"},"aria-hidden":"true",children:h},n)}),t<j.length-1&&d.jsx("span",{className:"hv-variable-space",children:" "})]},t)),d.jsx("span",{className:"sr-only",children:s})]})});z.displayName="VariableProximityLetters";function te({radius:i=100,falloff:o="linear",baseWeight:s=300,hoverWeight:c=800,backgroundColor:u="#080808",textColor:a="#ffffff",fontSize:l=55,lineHeight:m=1.18,width:b=80,italic:g=!1,className:w="",text:S=$}){const v=r.useRef(null),x=`'wght' ${s}, 'slnt' 0`,F=`'wght' ${c}, 'slnt' ${g?-10:0}`,E={"--hv-variable-bg":u,"--hv-variable-color":a,"--hv-variable-font-size":`${l}px`,"--hv-variable-line-height":m,"--hv-variable-width":`${Math.min(100,Math.max(10,b))}%`};return d.jsxs("section",{className:`hv-variable-root relative flex min-h-screen w-full items-center justify-center overflow-hidden px-6 ${w}`,style:E,children:[d.jsx("div",{ref:v,className:"hv-variable-stage relative z-10 mx-auto text-center",children:d.jsx(z,{label:S||$,fromFontVariationSettings:x,toFontVariationSettings:F,containerRef:v,radius:i,falloff:o,className:"hv-variable-heading",style:{fontStyle:g?"italic":"normal"}})}),d.jsx("style",{children:`
        .hv-variable-root {
          background-color: var(--hv-variable-bg);
         
          color: var(--hv-variable-color);
        }

        .hv-variable-stage {
          width: var(--hv-variable-width);
          max-width: calc(100vw - 2rem);
        }

        .hv-variable-heading {
          position: relative;
          z-index: 1;
          color: var(--hv-variable-color);
          font-size: var(--hv-variable-font-size);
          line-height: var(--hv-variable-line-height);
          letter-spacing: 0;
        }

        .hv-variable-word {
          display: inline-block;
          white-space: nowrap;
        }

        .hv-variable-letter,
        .hv-variable-space {
          display: inline-block;
        }

        @media (max-width: 900px) {
          .hv-variable-heading {
            font-size: min(var(--hv-variable-font-size), 38px);
          }
        }

        @media (max-width: 560px) {
          .hv-variable-heading {
            font-size: min(var(--hv-variable-font-size), 30px);
          }
        }
      `})]})}export{te as default};
