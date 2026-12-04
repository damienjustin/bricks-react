/* empty css                 */import{r,j as d}from"./react-CUuyZoC8.js";import{m as D}from"./motion-v7UBHy0n.js";import{a as O}from"./fonts-BHsFqJRP.js";import"./helpers-CUz_VXi_.js";function T(i){return O("roboto-flex"),{className:"rbb-font-roboto-flex",style:{fontFamily:"'Roboto Flex', sans-serif"},variable:""}}const W=T();function H(i){r.useEffect(()=>{let o;const s=()=>{i(),o=requestAnimationFrame(s)};return o=requestAnimationFrame(s),()=>cancelAnimationFrame(o)},[i])}function Q(i){const o=r.useRef({x:0,y:0});return r.useEffect(()=>{const s=(a,l)=>{if(i?.current){const m=i.current.getBoundingClientRect();o.current={x:a-m.left,y:l-m.top}}else o.current={x:a,y:l}},c=a=>s(a.clientX,a.clientY),u=a=>{const l=a.touches[0];s(l.clientX,l.clientY)};return window.addEventListener("mousemove",c),window.addEventListener("touchmove",u),()=>{window.removeEventListener("mousemove",c),window.removeEventListener("touchmove",u)}},[i]),o}const G="Every letter keeps its own distance from the cursor. Drift across the paragraph and the nearest glyphs gain weight first, then the surrounding words settle back into place.",L=r.forwardRef((i,o)=>{const{label:s,fromFontVariationSettings:c,toFontVariationSettings:u,containerRef:a,radius:l=50,falloff:m="linear",className:w="",onClick:g,style:S,...x}=i,p=r.useRef([]),y=r.useRef([]),F=Q(a),$=r.useRef({x:0,y:0}),b=r.useRef({x:null,y:null}),R=r.useRef(!1),[V,z]=r.useState(!1);r.useEffect(()=>{const e=window.matchMedia("(prefers-reduced-motion: reduce)"),t=()=>{R.current=e.matches};return t(),e.addEventListener("change",t),()=>e.removeEventListener("change",t)},[]),r.useEffect(()=>{let e=!1;return document.fonts.ready.then(()=>{e||z(!0)}),()=>{e=!0}},[]),r.useEffect(()=>{V&&p.current.forEach(e=>{if(!e)return;const t=e.style.fontVariationSettings;e.style.fontVariationSettings=c;const h=e.getBoundingClientRect().width;e.style.fontVariationSettings=u;const n=e.getBoundingClientRect().width;e.style.fontVariationSettings=t,e.style.display="inline-block",e.style.textAlign="center",e.style.width=`${Math.max(h,n)}px`})},[c,u,s,V]);const C=r.useMemo(()=>{const e=n=>new Map(n.split(",").map(f=>f.trim()).map(f=>{const[v,E]=f.split(" ");return[v.replace(/['"]/g,""),parseFloat(E)]})),t=e(c),h=e(u);return Array.from(t.entries()).map(([n,f])=>({axis:n,fromValue:f,toValue:h.get(n)??f}))},[c,u]),A=(e,t,h,n)=>Math.sqrt((h-e)**2+(n-t)**2),k=e=>{const t=Math.min(Math.max(1-e/l,0),1);switch(m){case"exponential":return t**2;case"gaussian":return Math.exp(-((e/(l/2))**2)/2);case"linear":default:return t}};H(()=>{if(!a?.current)return;const e=F.current,t=$.current;if(R.current?(t.x=e.x,t.y=e.y):(t.x+=(e.x-t.x)*.18,t.y+=(e.y-t.y)*.18),b.current.x!==null&&Math.abs(t.x-b.current.x)<.01&&Math.abs(t.y-b.current.y)<.01)return;b.current={x:t.x,y:t.y};const h=a.current.getBoundingClientRect();p.current.forEach((n,f)=>{if(!n)return;const v=n.getBoundingClientRect(),E=v.left+v.width/2-h.left,Y=v.top+v.height/2-h.top,j=A(t.x,t.y,E,Y);if(j>=l){n.style.fontVariationSettings=c;return}const _=k(j),N=C.map(({axis:q,fromValue:P,toValue:I})=>{const X=P+(I-P)*_;return`'${q}' ${X}`}).join(", ");y.current[f]=N,n.style.fontVariationSettings=N})});const M=s.split(" ");let B=0;return d.jsxs("span",{ref:o,onClick:g,style:{display:"inline",...S},className:`${W.className} ${w}`,...x,children:[M.map((e,t)=>d.jsxs("span",{className:"hv-variable-word",children:[e.split("").map(h=>{const n=B++;return d.jsx(D.span,{ref:f=>{p.current[n]=f},className:"hv-variable-letter",style:{fontVariationSettings:y.current[n],fontStyle:u.includes("'slnt' -")?"italic":"normal"},"aria-hidden":"true",children:h},n)}),t<M.length-1&&d.jsx("span",{className:"hv-variable-space",children:" "})]},t)),d.jsx("span",{className:"sr-only",children:s})]})});L.displayName="VariableProximityLetters";function te({radius:i=100,falloff:o="linear",baseWeight:s=300,hoverWeight:c=800,backgroundColor:u="#080808",textColor:a="#ffffff",fontSize:l=55,lineHeight:m=1.18,width:w=80,italic:g=!1,className:S=""}){const x=r.useRef(null),p=`'wght' ${s}, 'slnt' 0`,y=`'wght' ${c}, 'slnt' ${g?-10:0}`,F={"--hv-variable-bg":u,"--hv-variable-color":a,"--hv-variable-font-size":`${l}px`,"--hv-variable-line-height":m,"--hv-variable-width":`${Math.min(100,Math.max(10,w))}%`};return d.jsxs("section",{className:`hv-variable-root relative flex min-h-screen w-full items-center justify-center overflow-hidden px-6 ${S}`,style:F,children:[d.jsx("div",{ref:x,className:"hv-variable-stage relative z-10 mx-auto text-center",children:d.jsx(L,{label:G,fromFontVariationSettings:p,toFontVariationSettings:y,containerRef:x,radius:i,falloff:o,className:"hv-variable-heading",style:{fontStyle:g?"italic":"normal"}})}),d.jsx("style",{children:`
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
