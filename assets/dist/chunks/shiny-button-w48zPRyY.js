/* empty css                 */import{r,j as i}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";const o="(prefers-reduced-motion: reduce)";function y(){return typeof window>"u"?!1:window.matchMedia?.(o)?.matches??!1}function w(t){if(typeof window>"u")return()=>{};const n=window.matchMedia(o);return n.addEventListener("change",t),()=>n.removeEventListener("change",t)}function z(){return!1}function k(){return r.useSyncExternalStore(w,y,z)}function j({label:t="Get Started",onClick:n,className:s="",fillColor:c="#000000",labelColor:d="#ffffff",accentColor:l="#ff5f00",accentSoftColor:p="#ff9253",sweepDuration:f=3,easeDuration:g=.8,arcWidth:u=5,cornerRadius:v=32,showSpeckle:m=!0,showSheen:$=!0,speckleOpacity:b=.4}){const h=k(),a=r.useId().replace(/[^a-zA-Z0-9]/g,""),e=`gleam-edge-${a}`,x=`
    @property --gradient-angle-${a} {
      syntax: "<angle>";
      initial-value: 0deg;
      inherits: false;
    }
    @property --gradient-angle-offset-${a} {
      syntax: "<angle>";
      initial-value: 0deg;
      inherits: false;
    }
    @property --gradient-percent-${a} {
      syntax: "<percentage>";
      initial-value: ${u}%;
      inherits: false;
    }
    @property --gradient-shine-${a} {
      syntax: "<color>";
      initial-value: white;
      inherits: false;
    }

    .${e} {
      --gleam-base: ${c};
      --gleam-inset: #1a1818;
      --gleam-label: ${d};
      --gleam-accent: ${l};
      --gleam-accent-soft: ${p};
      --animation: gradient-angle-${a} linear infinite;
      --duration: ${f}s;
      --shadow-size: 2px;
      --transition: ${g}s cubic-bezier(0.25, 1, 0.5, 1);

      isolation: isolate;
      width: fit-content;
      position: relative;
      overflow: hidden;
      cursor: pointer;
      outline-offset: 4px;
      padding: 1.25rem 2.5rem;
      font-size: 1.125rem;
      line-height: 1.2;
      font-weight: 500;
      border: 1px solid transparent;
      border-radius: ${v}px;
      color: var(--gleam-label);
      background:
        linear-gradient(var(--gleam-base), var(--gleam-base)) padding-box,
        conic-gradient(
          from calc(var(--gradient-angle-${a}) - var(--gradient-angle-offset-${a})),
          transparent,
          var(--gleam-accent) var(--gradient-percent-${a}),
          var(--gradient-shine-${a}) calc(var(--gradient-percent-${a}) * 2),
          var(--gleam-accent) calc(var(--gradient-percent-${a}) * 3),
          transparent calc(var(--gradient-percent-${a}) * 4)
        ) border-box;
      box-shadow: inset 0 0 0 1px var(--gleam-inset);
      transition: var(--transition);
      transition-property:
        --gradient-angle-offset-${a},
        --gradient-percent-${a},
        --gradient-shine-${a};
    }

    .${e}::before,
    .${e}::after,
    .${e} span::before {
      content: "";
      pointer-events: none;
      position: absolute;
      inset-inline-start: 50%;
      inset-block-start: 50%;
      translate: -50% -50%;
      z-index: -1;
    }

    .${e}:active {
      translate: 0 1px;
    }

    .${e}::before {
      --size: calc(100% - var(--shadow-size) * 3);
      --position: 2px;
      --space: calc(var(--position) * 2);
      width: var(--size);
      height: var(--size);
      background: radial-gradient(
        circle at var(--position) var(--position),
        white calc(var(--position) / 4),
        transparent 0
      ) padding-box;
      background-size: var(--space) var(--space);
      background-repeat: space;
      mask-image: conic-gradient(
        from calc(var(--gradient-angle-${a}) + 45deg),
        black,
        transparent 10% 90%,
        black
      );
      border-radius: inherit;
      opacity: ${m?b:0};
      z-index: -1;
    }

    .${e}::after {
      --animation: shimmer-${a} linear infinite;
      width: 100%;
      aspect-ratio: 1;
      background: linear-gradient(
        -50deg,
        transparent,
        var(--gleam-accent),
        transparent
      );
      mask-image: radial-gradient(circle at bottom, transparent 40%, black);
      opacity: ${$?.6:0};
    }

    .${e} span {
      z-index: 1;
    }

    .${e} span::before {
      --size: calc(100% + 1rem);
      width: var(--size);
      height: var(--size);
      box-shadow: inset 0 -1ex 2rem 4px var(--gleam-accent);
      opacity: 0;
      transition: opacity var(--transition);
      animation: calc(var(--duration) * 1.5) breathe-${a} linear infinite;
    }

    .${e},
    .${e}::before,
    .${e}::after {
      animation:
        var(--animation) var(--duration),
        var(--animation) calc(var(--duration) / 0.4) reverse paused;
      animation-composition: add;
    }

    .${e}:is(:hover, :focus-visible) {
      --gradient-percent-${a}: 20%;
      --gradient-angle-offset-${a}: 95deg;
      --gradient-shine-${a}: var(--gleam-accent-soft);
    }

    .${e}:is(:hover, :focus-visible),
    .${e}:is(:hover, :focus-visible)::before,
    .${e}:is(:hover, :focus-visible)::after {
      animation-play-state: running;
    }

    .${e}:is(:hover, :focus-visible) span::before {
      opacity: 1;
    }

    @keyframes gradient-angle-${a} {
      to {
        --gradient-angle-${a}: 360deg;
      }
    }

    @keyframes shimmer-${a} {
      to {
        rotate: 360deg;
      }
    }

    @keyframes breathe-${a} {
      from,
      to {
        scale: 1;
      }
      50% {
        scale: 1.2;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .${e},
      .${e}::before,
      .${e}::after,
      .${e} span::before {
        animation: none !important;
      }

      .${e}:is(:hover, :focus-visible),
      .${e}:is(:hover, :focus-visible)::before,
      .${e}:is(:hover, :focus-visible)::after {
        animation-play-state: paused !important;
      }

      .${e}:is(:hover, :focus-visible) span::before {
        opacity: 0;
      }

      .${e} {
        transition: none;
      }
    }
  `;return i.jsxs(i.Fragment,{children:[i.jsx("style",{children:x}),i.jsx("button",{type:"button","data-rbb-part":"button",className:`${e} ${s}`,onClick:n,"aria-label":t,"data-reduced-motion":h?"true":void 0,children:i.jsx("span",{children:t})})]})}export{j as default};
