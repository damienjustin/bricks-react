/* empty css                 */import{r as d,j as r}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const W=["Opening the vault handshake...","Verifying encrypted component keys.","Loading protected motion presets.","Vault access granted. Hyperiux assets are ready."];function C(o){return o==="center"?"items-center text-center":o==="right"?"items-end text-right":"items-start text-left"}function K({lines:o=W,variant:i="sequential",textColor:g="#d8d8d8",cursorColor:k="#f59e0b",backgroundColor:$="#121212",fontSize:M=2.4,fontWeight:j=500,lineHeight:X=1.55,charactersPerSecond:p=18,animationDuration:l=1,lineDelay:y=.5,holdDuration:m=1.4,blur:h=0,rotate:f=0,scale:u=1,perspective:x=800,typingDirection:s="left-to-right",cursorWidth:E=3,cursorStyle:L="bar",textAlign:N="left",maxWidth:q=80,showCursor:R=!0,className:A=""}){const[n,v]=d.useState(!1),c=d.useMemo(()=>o.map(t=>({text:t,chars:Math.max(Array.from(t).length,1)})),[o]),T=[i,p,l,y,m,h,f,u,x,s].join("-");d.useEffect(()=>{const t=window.matchMedia?.("(prefers-reduced-motion: reduce)");if(!t)return;v(t.matches);const e=a=>{v(a.matches)};return t.addEventListener?.("change",e),()=>{t.removeEventListener?.("change",e)}},[]);const z=d.useMemo(()=>c.reduce((t,e)=>{const a=Math.max(.35,e.chars/Math.max(p,1)*Math.max(l,.1));return{delays:[...t.delays,t.elapsed],elapsed:t.elapsed+a+Math.max(y,0)}},{delays:[],elapsed:0}).delays,[c,p,l,y]);return r.jsxs("section",{className:`typing-text-root relative flex min-h-screen w-full items-center justify-center overflow-hidden px-6 py-24 ${A}`,style:{backgroundColor:$,color:g},children:[r.jsx("div",{className:`relative z-10 flex w-full flex-col ${C(N)}`,style:{maxWidth:`${q}vw`,perspective:`${x}px`},"aria-label":c.map(t=>t.text).join(" "),children:c.map((t,e)=>{const a=Math.max(.35,t.chars/Math.max(p,1)*Math.max(l,.1)),O=i==="sequential"?z[e]:e*Math.max(y,0),S=Math.max(a*2+m,2.4),V={"--typing-target-width":`${t.chars}ch`,"--typing-steps":t.chars,"--typing-duration":`${a}s`,"--typing-delay":`${O}s`,"--typing-loop-duration":`${S}s`,"--typing-step":`${a/t.chars}s`,"--typing-char-animation":n?"none":i==="loop"?"typing-text-char-loop var(--typing-loop-duration) linear infinite forwards":"typing-text-char-in 1ms linear forwards","--typing-cursor-animation":n?"none":i==="loop"?"typing-text-cursor 820ms steps(1, end) var(--typing-delay) infinite both":"typing-text-cursor-finish var(--typing-duration) linear var(--typing-delay) both","--typing-cursor-color":k,"--typing-cursor-width":`${E}px`,"--typing-blur":`${h}px`,"--typing-rotate":`${f}deg`,"--typing-scale":u,color:g,fontSize:`clamp(1.2rem, ${M}vw, 5rem)`,fontWeight:j,lineHeight:X,direction:s==="right-to-left"?"rtl":"ltr",textAlign:s==="right-to-left"?"right":"left",transformOrigin:s==="right-to-left"?"right center":"left center",width:n?"auto":void 0,maxWidth:n?"100%":void 0,animation:n?"none":i==="loop"?"typing-text-loop var(--typing-loop-duration) steps(var(--typing-steps), end) var(--typing-delay) infinite both":"typing-text-write var(--typing-duration) steps(var(--typing-steps), end) var(--typing-delay) both"};return r.jsx("span",{"aria-hidden":"true","data-cursor-style":R&&!n?L:void 0,"data-typing-direction":s,"data-typing-variant":i,className:"typing-text-line mb-2 block max-w-full whitespace-nowrap font-mono will-change-[width,opacity]",style:V,children:r.jsx("span",{className:"typing-text-content block max-w-full overflow-hidden",children:Array.from(t.text).map((w,b)=>r.jsx("span",{className:"typing-text-char",style:{"--char-index":b},children:w},`${b}-${w}`))})},`${T}-${t.text}-${e}`)})}),r.jsx("style",{children:`
        .typing-text-root {
          isolation: isolate;
        }

        .typing-text-line {
          position: relative;
          width: 0;
          opacity: 0;
          transition:
            color 240ms ease,
            background-color 240ms ease;
        }

        .typing-text-line[data-cursor-style]::after,
        .typing-text-line[data-cursor-style] .typing-text-char::before {
          position: absolute;
          inset-block-start: 50%;
          width: var(--typing-cursor-width);
          height: 1em;
          background: var(--typing-cursor-color);
          opacity: 0;
          translate: 0 -50%;
          transform-origin: center;
          transition:
            background-color 240ms ease,
            border-color 240ms ease,
            border-radius 240ms ease,
            clip-path 240ms ease,
            height 240ms ease,
            opacity 180ms ease,
            transform 240ms ease,
            width 240ms ease;
        }

        .typing-text-line[data-cursor-style]::after {
          content: "";
          inset-inline-start: calc(100% + 0.16em);
          animation: var(--typing-cursor-animation);
        }

        .typing-text-line[data-typing-direction="right-to-left"]::after {
          inset-inline: auto calc(100% + 0.16em);
        }

        .typing-text-line[data-cursor-style="square"]::after,
        .typing-text-line[data-cursor-style="square"] .typing-text-char::before {
          width: 0.58em;
          height: 0.58em;
        }

        .typing-text-line[data-cursor-style="triangle"]::after,
        .typing-text-line[data-cursor-style="triangle"] .typing-text-char::before {
          width: 0.64em;
          height: 0.64em;
          clip-path: polygon(0 0, 100% 50%, 0 100%);
        }

        .typing-text-line[data-typing-direction="right-to-left"][data-cursor-style="triangle"]::after,
        .typing-text-line[data-typing-direction="right-to-left"][data-cursor-style="triangle"] .typing-text-char::before {
          transform: scaleX(-1);
        }

        .typing-text-line[data-cursor-style="dot"]::after,
        .typing-text-line[data-cursor-style="dot"] .typing-text-char::before {
          width: 0.38em;
          height: 0.38em;
          border-radius: 999px;
        }

        .typing-text-line[data-cursor-style="underscore"]::after,
        .typing-text-line[data-cursor-style="underscore"] .typing-text-char::before {
          inset-block-start: auto;
          inset-block-end: 0.16em;
          width: 0.72em;
          height: var(--typing-cursor-width);
          translate: 0 0;
        }

        @keyframes typing-text-write {
          0% {
            width: 0;
            opacity: 0;
            filter: blur(var(--typing-blur));
            transform: rotateX(var(--typing-rotate)) scale(var(--typing-scale));
          }

          1% {
            opacity: 1;
          }

          99.9% {
            opacity: 1;
          }

          100% {
            width: min(var(--typing-target-width), 100%);
            opacity: 1;
            filter: blur(0);
            transform: rotateX(0deg) scale(1);
          }
        }

        @keyframes typing-text-loop {
          0% {
            width: 0;
            opacity: 0;
            filter: blur(var(--typing-blur));
            transform: rotateX(var(--typing-rotate)) scale(var(--typing-scale));
          }

          6% {
            opacity: 1;
          }

          46%,
          72% {
            width: min(var(--typing-target-width), 100%);
            opacity: 1;
            filter: blur(0);
            transform: rotateX(0deg) scale(1);
          }

          100% {
            width: 0;
            opacity: 0;
            filter: blur(var(--typing-blur));
            transform: rotateX(var(--typing-rotate)) scale(var(--typing-scale));
          }
        }

        @keyframes typing-text-cursor {
          0%,
          45% {
            opacity: 1;
          }

          46%,
          100% {
            opacity: 0;
          }
        }

        @keyframes typing-text-cursor-finish {
          0%,
          99.8% {
            opacity: 1;
          }

          99.9%,
          100% {
            opacity: 0;
          }
        }

        /* Reduced motion: every line is fully written from the start - no
           typing, no fade, no caret (also covers first paint, before the
           JS matchMedia check drops the caret attribute). */
        @media (prefers-reduced-motion: reduce) {
          .typing-text-line {
            width: auto !important;
            max-width: 100%;
            opacity: 1 !important;
            filter: none !important;
            transform: none !important;
            animation: none !important;
          }

          .typing-text-line::after,
          .typing-text-line[data-cursor-style]::after,
          .typing-text-line[data-cursor-style] .typing-text-char::before {
            content: none !important;
            animation: none !important;
          }

          .typing-text-char {
            opacity: 1 !important;
            animation: none !important;
          }
        }

        @keyframes typing-text-char-in {
          from {
            opacity: 0;
          }

          to {
            opacity: 1;
          }
        }

        @keyframes typing-text-caret {
          0%,
          99.9% {
            opacity: 1;
          }

          100% {
            opacity: 0;
          }
        }

        @keyframes typing-text-char-loop {
          0%,
          62% {
            opacity: 1;
          }

          62.01%,
          100% {
            opacity: 0;
          }
        }

        @keyframes typing-text-settle {
          0% {
            opacity: 1;
            filter: blur(var(--typing-blur));
            transform: rotateX(var(--typing-rotate)) scale(var(--typing-scale));
          }

          100% {
            opacity: 1;
            filter: blur(0);
            transform: rotateX(0deg) scale(1);
          }
        }

        @media (max-width: 640px) {
          .typing-text-line {
            width: auto !important;
            max-width: 100%;
            white-space: normal !important;
            overflow-wrap: break-word;
            opacity: 1;
            animation: typing-text-settle var(--typing-duration) linear var(--typing-delay) both !important;
          }

          .typing-text-content {
            display: inline !important;
            overflow: visible !important;
          }

          .typing-text-char {
            position: relative;
            opacity: 0;
            animation: var(--typing-char-animation);
            animation-delay: calc(var(--typing-delay) + var(--char-index) * var(--typing-step));
          }

          .typing-text-line[data-cursor-style] .typing-text-char::before {
            content: "";
            inset-inline-start: auto;
            inset-inline-end: calc(100% + 0.16em);
            animation: typing-text-caret var(--typing-step) linear forwards;
            animation-delay: calc(var(--typing-delay) + (var(--char-index) - 1) * var(--typing-step));
          }

          .typing-text-line[data-cursor-style] .typing-text-char:first-child::before {
            animation-duration: var(--typing-delay);
            animation-delay: 0s;
          }

          .typing-text-line:not([data-typing-variant="loop"])[data-cursor-style]::after {
            content: none;
          }

          .typing-text-line[data-typing-variant="loop"][data-cursor-style]::after {
            position: static;
            display: inline-block;
            translate: none;
            margin-inline-start: 0.16em;
            vertical-align: -0.1em;
            animation-delay: calc(var(--typing-delay) + var(--typing-duration));
            animation-fill-mode: forwards;
          }
        }

        @media (max-width: 640px) and (prefers-reduced-motion: reduce) {
          .typing-text-line {
            opacity: 1 !important;
            animation: none !important;
          }

          .typing-text-char {
            opacity: 1 !important;
            animation: none !important;
          }

          .typing-text-line .typing-text-char::before,
          .typing-text-line[data-cursor-style] .typing-text-char::before,
          .typing-text-line[data-cursor-style]::after {
            content: none !important;
            animation: none !important;
          }
        }
      `})]})}export{K as default};
