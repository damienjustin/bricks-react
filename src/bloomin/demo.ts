/** Built-in demo picture of the Bloomin image elements (shown until an image is chosen). */
const landscape = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 1000" preserveAspectRatio="xMidYMid slice">
<defs><linearGradient id="s" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFB38A"/><stop offset=".55" stop-color="#FF7A6B"/><stop offset="1" stop-color="#7A4BD6"/></linearGradient>
<linearGradient id="h1" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#4C2A85"/><stop offset="1" stop-color="#2A1650"/></linearGradient>
<linearGradient id="h2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2E1B5C"/><stop offset="1" stop-color="#140B2E"/></linearGradient></defs>
<rect width="1600" height="1000" fill="url(#s)"/><circle cx="1080" cy="430" r="150" fill="#FFE29A"/>
<path d="M0 640 280 470 520 600 820 400 1120 610 1380 480 1600 580V1000H0Z" fill="url(#h1)"/>
<path d="M0 780 340 640 640 760 960 620 1300 780 1600 690V1000H0Z" fill="url(#h2)"/>
<path d="M0 900 400 820 800 900 1200 830 1600 910V1000H0Z" fill="#0B0620"/></svg>`;

export const DEMO_IMAGE = `data:image/svg+xml;charset=utf-8,${encodeURIComponent(landscape)}`;
