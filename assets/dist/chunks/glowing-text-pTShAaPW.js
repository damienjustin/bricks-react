/* empty css                 */import{r as f,j as t}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const O="VAULT TRANSMISSION",R=`Connection established with Hyperiux Vault,
Decrypting premium component signatures,
Motion presets verified and ready to ship,
Welcome in. Build something that glows.`,U=300;function b(e,n){if(/^#[0-9a-f]{6}$/i.test(e)){const o=Number.parseInt(e.slice(1,3),16),a=Number.parseInt(e.slice(3,5),16),d=Number.parseInt(e.slice(5,7),16);return`rgba(${o}, ${a}, ${d}, ${n})`}return e}function N(e){const n=e.match(/\s+|\S+/g)??[];let o=0;return n.map(a=>{const d=o;return o+=Array.from(a).length,{text:a,isSpace:/^\s/.test(a),start:d}})}function k({eyebrow:e=O,text:n=R,textColor:o="#d8d8d8",glowColor:a="#ffffff",backgroundColor:d="#0b0d0e",fontSize:v=2.2,letterSpacing:y=.08,lineHeight:E=1.55,glowIntensity:m=.7,characterStagger:$=.045,revealDuration:_=.5,lineGap:h=.15,className:M=""}){const A=b(a,Math.min(.48,m*.48)),S=b(a,Math.min(.9,m*.9)),D=b(o,.4),p=Math.max($,.01),x=Math.max(_,.1),L=f.useMemo(()=>N(e),[e]),u=f.useMemo(()=>n.split(`
`).map(N),[n]),W=f.useMemo(()=>u.reduce((r,s)=>{const i=s.reduce((w,c)=>w+Array.from(c.text).length,0),l=Array.from({length:i},(w,c)=>r.elapsed+c*p),g=i>0?(i-1)*p+x:0;return{result:[...r.result,l],elapsed:r.elapsed+g+Math.max(h,0)}},{result:[],elapsed:0}).result,[u,p,x,h]),H=[e,n,a,m,$,_,h].join("|"),j=(r,s,i)=>r.map((l,g)=>l.isSpace?t.jsx("span",{children:l.text},`${s}-space-${g}`):t.jsx("span",{className:"glowing-text-word",children:Array.from(l.text).map((w,c)=>t.jsx("span",{"aria-hidden":"true",className:"glowing-text-char",style:{"--char-delay":`${i(l.start+c)}s`,"--char-duration":`${x}s`},children:w},`${s}-char-${g}-${c}`))},`${s}-word-${g}`));return t.jsxs("section",{className:`glowing-text-root relative flex min-h-screen w-full items-center overflow-hidden px-6 py-24 ${M}`,style:{"--glow-text":o,"--glow-text-dim-end":D,"--glow-soft":A,"--glow-hard":S,"--glow-settled-weight":U,backgroundColor:d},children:[t.jsxs("div",{className:"pointer-events-none absolute inset-0 opacity-70",children:[t.jsx("div",{className:"absolute inset-0 bg-[linear-gradient(115deg,transparent_0%,rgba(255,255,255,0.03)_28%,transparent_46%),linear-gradient(165deg,rgba(255,255,255,0.05)_0%,transparent_30%)]"}),t.jsx("div",{className:"absolute inset-0 bg-[repeating-linear-gradient(0deg,rgba(255,255,255,0.035)_0px,rgba(255,255,255,0.035)_1px,transparent_1px,transparent_5px)] opacity-20"})]}),t.jsxs("div",{className:"relative z-10 mx-auto w-full max-w-[92vw]",children:[t.jsx("div",{"data-rbb-part":"eyebrow","data-rbb-fs":!0,className:"glowing-text-eyebrow mb-8 font-mono uppercase","aria-label":e,style:{"--rbb-fs":T(`clamp(0.9rem, ${v*.52}vw, 2.1rem)`),letterSpacing:`${y+.28}em`},children:j(L,"eyebrow",r=>r*p)}),t.jsx("div",{"data-rbb-part":"divider",className:"mb-9 h-px w-24 bg-[var(--glow-text)] opacity-60 shadow-[0_0_18px_var(--glow-soft)]"}),t.jsx("div",{"data-rbb-part":"copy","data-rbb-fs":!0,className:"glowing-text-copy font-mono",style:{"--rbb-fs":T(`clamp(1.25rem, ${v}vw, 4.75rem)`),letterSpacing:`${y}em`,lineHeight:E},children:u.map((r,s)=>t.jsx("div",{className:"glowing-text-line",children:j(r,`line-${s}`,i=>W[s][i])},`line-${s}`))})]}),t.jsx("style",{children:`
        .glowing-text-root {
          color: var(--glow-text);
        }

        .glowing-text-word {
          display: inline-block;
          white-space: nowrap;
        }

        .glowing-text-char {
          display: inline-block;
          color: var(--glow-text);
          opacity: 0;
          font-weight: var(--glow-settled-weight);
          text-shadow: none;
          animation: glowing-char-reveal var(--char-duration) ease-out var(--char-delay) forwards;
        }

        @keyframes glowing-char-reveal {
          0% {
            color: var(--glow-text);
            opacity: 0;
            font-weight: var(--glow-settled-weight);
            text-shadow: none;
          }

          55% {
            color: var(--glow-text);
            opacity: 1;
            font-weight: var(--glow-settled-weight);
            text-shadow:
              0 0 7px var(--glow-hard),
              0 0 18px var(--glow-hard),
              0 0 34px var(--glow-hard);
          }

          80% {
            font-weight: var(--glow-settled-weight);
          }

          100% {
            color: var(--glow-text-dim-end);
            opacity: 0.72;
            font-weight: var(--glow-settled-weight);
            text-shadow: none;
          }
        }

        @media (prefers-reduced-motion: reduce) {
          .glowing-text-char {
            color: var(--glow-text-dim-end);
            font-weight: var(--glow-settled-weight);
            text-shadow: none;
            animation: glowing-char-fade-in 0.4s ease-out forwards;
          }
        }

        @keyframes glowing-char-fade-in {
          from {
            opacity: 0;
          }

          to {
            opacity: 0.72;
          }
        }
      `})]},H)}const T=e=>typeof e=="number"?e+"px":e;export{k as default};
