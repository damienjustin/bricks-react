/* empty css                 */import{r as f,j as e}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const z="VAULT TRANSMISSION",H=`Connection established with Hyperiux Vault,
Decrypting premium component signatures,
Motion presets verified and ready to ship,
Welcome in. Build something that glows.`,O=300;function v(t,n){if(/^#[0-9a-f]{6}$/i.test(t)){const o=Number.parseInt(t.slice(1,3),16),a=Number.parseInt(t.slice(3,5),16),g=Number.parseInt(t.slice(5,7),16);return`rgba(${o}, ${a}, ${g}, ${n})`}return t}function _(t){const n=t.match(/\s+|\S+/g)??[];let o=0;return n.map(a=>{const g=o;return o+=Array.from(a).length,{text:a,isSpace:/^\s/.test(a),start:g}})}function F({eyebrow:t=z,text:n=H,textColor:o="#d8d8d8",glowColor:a="#ffffff",backgroundColor:g="#0b0d0e",fontSize:y=2.2,letterSpacing:b=.08,lineHeight:T=1.55,glowIntensity:h=.7,characterStagger:$=.045,revealDuration:j=.5,lineGap:p=.15,className:E=""}){const M=v(a,Math.min(.48,h*.48)),A=v(a,Math.min(.9,h*.9)),S=v(o,.4),w=Math.max($,.01),x=Math.max(j,.1),D=f.useMemo(()=>_(t),[t]),u=f.useMemo(()=>n.split(`
`).map(_),[n]),L=f.useMemo(()=>u.reduce((r,s)=>{const i=s.reduce((m,c)=>m+Array.from(c.text).length,0),l=Array.from({length:i},(m,c)=>r.elapsed+c*w),d=i>0?(i-1)*w+x:0;return{result:[...r.result,l],elapsed:r.elapsed+d+Math.max(p,0)}},{result:[],elapsed:0}).result,[u,w,x,p]),W=[t,n,a,h,$,j,p].join("|"),N=(r,s,i)=>r.map((l,d)=>l.isSpace?e.jsx("span",{children:l.text},`${s}-space-${d}`):e.jsx("span",{className:"glowing-text-word",children:Array.from(l.text).map((m,c)=>e.jsx("span",{"aria-hidden":"true",className:"glowing-text-char",style:{"--char-delay":`${i(l.start+c)}s`,"--char-duration":`${x}s`},children:m},`${s}-char-${d}-${c}`))},`${s}-word-${d}`));return e.jsxs("section",{className:`glowing-text-root relative flex min-h-screen w-full items-center overflow-hidden px-6 py-24 ${E}`,style:{"--glow-text":o,"--glow-text-dim-end":S,"--glow-soft":M,"--glow-hard":A,"--glow-settled-weight":O,backgroundColor:g},children:[e.jsxs("div",{className:"pointer-events-none absolute inset-0 opacity-70",children:[e.jsx("div",{className:"absolute inset-0 bg-[linear-gradient(115deg,transparent_0%,rgba(255,255,255,0.03)_28%,transparent_46%),linear-gradient(165deg,rgba(255,255,255,0.05)_0%,transparent_30%)]"}),e.jsx("div",{className:"absolute inset-0 bg-[repeating-linear-gradient(0deg,rgba(255,255,255,0.035)_0px,rgba(255,255,255,0.035)_1px,transparent_1px,transparent_5px)] opacity-20"})]}),e.jsxs("div",{className:"relative z-10 mx-auto w-full max-w-[92vw]",children:[e.jsx("div",{className:"glowing-text-eyebrow mb-8 font-mono uppercase","aria-label":t,style:{fontSize:`clamp(0.9rem, ${y*.52}vw, 2.1rem)`,letterSpacing:`${b+.28}em`},children:N(D,"eyebrow",r=>r*w)}),e.jsx("div",{className:"mb-9 h-px w-24 bg-[var(--glow-text)] opacity-60 shadow-[0_0_18px_var(--glow-soft)]"}),e.jsx("div",{className:"glowing-text-copy font-mono",style:{fontSize:`clamp(1.25rem, ${y}vw, 4.75rem)`,letterSpacing:`${b}em`,lineHeight:T},children:u.map((r,s)=>e.jsx("div",{className:"glowing-text-line",children:N(r,`line-${s}`,i=>L[s][i])},`line-${s}`))})]}),e.jsx("style",{children:`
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
      `})]},W)}export{F as default};
