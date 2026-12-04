/* empty css                 */import{r as S,j as K}from"./react-CUuyZoC8.js";import"./helpers-CUz_VXi_.js";function he(){return S.useSyncExternalStore(a=>{if(typeof window>"u")return()=>{};const s=window.matchMedia("(prefers-reduced-motion: reduce)");return s.addEventListener("change",a),()=>s.removeEventListener("change",a)},()=>typeof window>"u"?!1:window.matchMedia?.("(prefers-reduced-motion: reduce)")?.matches??!1,()=>!1)}const T=48,ge=18,Re=34,Ee=1.2,pe=300,ve=80,Ae=.22,re=.45,Se=400,Te=8,be=.02,De=.55,Le=.9,xe=.95,we=.75,Fe=2.1,_e=1.5,Ie=.3,ye=2.1,Ue=.18,se=.01,Ce=.92,Me="#ffffff",Oe="#d1d1d1",Ne="#ffffff",He=!0,Pe=100,Ge=1100,Be=`#version 300 es
in vec2 aQuad;
void main() {
	gl_Position = vec4(aQuad, 0.0, 1.0);
}`,ke=`#version 300 es
precision highp float;

uniform vec2 uResolution;
uniform vec2 uTrail[${T}];
uniform float uPresence;
uniform vec3 uColorA;
uniform vec3 uColorB;
uniform vec3 uBackground;
uniform vec3 uDotColor;
uniform vec3 uActiveDotColor;
uniform float uSpacing;
uniform float uDotRadius;
uniform float uGlowRadius;
uniform float uHeadRadius;
uniform int uTrailNodes;
uniform float uRimInner;
uniform float uRimOuter;
uniform float uEdgeDesaturate;
uniform float uEdgeDesaturateSpan;
uniform float uTailTilt;

out vec4 outColor;

// Point to segment distance
float distanceToSegment(vec2 point, vec2 a, vec2 b) {
	vec2 ab = b - a;
	float lengthSquared = dot(ab, ab);
	float t = lengthSquared > 0.0001 ? clamp(dot(point - a, ab) / lengthSquared, 0.0, 1.0) : 0.0;
	return distance(point, a + ab * t);
}

// Rounded field union
float smoothMin(float a, float b, float softness) {
	float h = clamp(0.5 + 0.5 * (b - a) / softness, 0.0, 1.0);
	return mix(b, a, h) - softness * h * (1.0 - h);
}

void main() {
	vec2 fragment = gl_FragCoord.xy;

	// Ribbon distance field
	float ribbonField = 1e9;
	float tintHead = 0.0;
	float tintWeight = 0.0;

	int lastSegment = uTrailNodes - 1;
	for (int i = 0; i < ${T-1}; i++) {
		if (i >= lastSegment) break;
		float head = float(i) / float(lastSegment);
		float segment = distanceToSegment(fragment, uTrail[i], uTrail[i + 1]);

		// Fat head, thin tail
		float thickness = uHeadRadius * mix(0.32, 1.0, pow(1.0 - head, 1.1));
		ribbonField = min(ribbonField, segment - thickness);

		float strength = 1.0 - smoothstep(thickness, thickness + uHeadRadius * 0.9, segment);

		// Recency weighting
		float recency = ${be.toFixed(2)} + pow(1.0 - head, ${Te.toFixed(1)});
		float weight = strength * strength * recency / (segment * segment + ${Se.toFixed(1)});
		tintHead += head * weight;
		tintWeight += weight;
	}

	// Position along trail
	float blendedHead = tintWeight > 0.0 ? tintHead / tintWeight : 0.0;

	float headDistance = distance(fragment, uTrail[0]);
	float blobField = headDistance - uHeadRadius;
	float bloom = (1.0 - smoothstep(0.0, uGlowRadius, headDistance)) * uPresence;

	// Head + tail silhouette
	float bodyField = smoothMin(ribbonField, blobField, uHeadRadius * ${De.toFixed(2)});
	float bodyEdge = 1.0 - smoothstep(-uHeadRadius * ${Le.toFixed(2)}, uHeadRadius * ${xe.toFixed(2)}, bodyField);
	float body = pow(bodyEdge, ${we.toFixed(2)}) * uPresence;

	// Flat colour at blob
	float headLock = 1.0 - smoothstep(uHeadRadius * 0.10, uHeadRadius * 1.1, headDistance);
	float tilt = clamp((blendedHead - ${se.toFixed(2)}) / ${(Ce-se).toFixed(2)}, 0.0, 1.0);
	float gradient = tilt * uTailTilt * (1.0 - headLock);

	// Radial core-to-edge ramp
	float rim = smoothstep(-uHeadRadius * uRimInner, uHeadRadius * uRimOuter, bodyField);
	float blend = clamp(gradient + rim, 0.0, 1.0);

	float ink = clamp(body + pow(bloom, 2.0) * 0.8, 0.0, 1.0);

	// Edge fades to colorA
	float edgeFade = 1.0 - smoothstep(-uHeadRadius * uEdgeDesaturateSpan, uHeadRadius * uEdgeDesaturateSpan, bodyField);
	vec3 tint = mix(uColorA, uColorB, blend * mix(uEdgeDesaturate, 1.0, edgeFade));

	vec3 color = mix(uBackground, tint, ink);

	// Dots punched as holes
	vec2 cell = mod(fragment, uSpacing) - uSpacing * 0.5;
	float dotSize = uDotRadius * (1.0 + ink * 1.8);
	float dot = 1.0 - smoothstep(dotSize - 0.9, dotSize + 0.9, length(cell));

	vec3 dotColor = mix(uDotColor, uActiveDotColor, ink);

	color = mix(color, dotColor, dot);

	outColor = vec4(color, 1.0);
}`;function D(a){const s=a.replace("#",""),f=s.length===3?s.split("").map(p=>p+p).join(""):s,r=parseInt(f,16);return[(r>>16&255)/255,(r>>8&255)/255,(r&255)/255]}function ue(a,s,f){const r=a.createShader(s);return r?(a.shaderSource(r,f),a.compileShader(r),a.getShaderParameter(r,a.COMPILE_STATUS)?r:(a.deleteShader(r),null)):null}const qe=({colorA:a="#ff4fd8",colorB:s="#8b5cf6",backgroundColor:f=Me,dotColor:r=Oe,activeDotColor:p=Ne,dotSpacing:F=Re,dotRadius:_=Ee,glowRadius:I=pe,headRadius:y=ve,followSpeed:U=Ae,trailLength:C=ge,fadeOnIdle:M=He,idleDelay:O=Pe,idleFade:N=Ge,rimInner:H=Fe,rimOuter:P=_e,edgeDesaturate:G=Ie,edgeDesaturateSpan:B=ye,tailTilt:k=Ue,className:de="",children:ce})=>{const Q=S.useRef(null),V=S.useRef(null),L=S.useRef({colorA:a,colorB:s,backgroundColor:f,dotColor:r,activeDotColor:p,dotSpacing:F,dotRadius:_,glowRadius:I,headRadius:y,followSpeed:U,trailLength:C,fadeOnIdle:M,idleDelay:O,idleFade:N,rimInner:H,rimOuter:P,edgeDesaturate:G,edgeDesaturateSpan:B,tailTilt:k}),X=he();return S.useEffect(()=>{L.current={colorA:a,colorB:s,backgroundColor:f,dotColor:r,activeDotColor:p,dotSpacing:F,dotRadius:_,glowRadius:I,headRadius:y,followSpeed:U,trailLength:C,fadeOnIdle:M,idleDelay:O,idleFade:N,rimInner:H,rimOuter:P,edgeDesaturate:G,edgeDesaturateSpan:B,tailTilt:k}},[a,s,f,r,p,F,_,I,y,U,C,M,O,N,H,P,G,B,k]),S.useEffect(()=>{const m=V.current,v=Q.current;if(!m||!v)return;const e=m.getContext("webgl2",{antialias:!1,alpha:!1});if(!e)return;const x=ue(e,e.VERTEX_SHADER,Be),w=ue(e,e.FRAGMENT_SHADER,ke);if(!x||!w)return;const t=e.createProgram();if(!t)return;if(e.attachShader(t,x),e.attachShader(t,w),e.linkProgram(t),!e.getProgramParameter(t,e.LINK_STATUS)){e.deleteProgram(t);return}e.useProgram(t);const $=e.createBuffer();e.bindBuffer(e.ARRAY_BUFFER,$),e.bufferData(e.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),e.STATIC_DRAW);const J=e.getAttribLocation(t,"aQuad");e.enableVertexAttribArray(J),e.vertexAttribPointer(J,2,e.FLOAT,!1,0,0);const n={resolution:e.getUniformLocation(t,"uResolution"),trail:e.getUniformLocation(t,"uTrail"),presence:e.getUniformLocation(t,"uPresence"),colorA:e.getUniformLocation(t,"uColorA"),colorB:e.getUniformLocation(t,"uColorB"),background:e.getUniformLocation(t,"uBackground"),dotColor:e.getUniformLocation(t,"uDotColor"),activeDotColor:e.getUniformLocation(t,"uActiveDotColor"),spacing:e.getUniformLocation(t,"uSpacing"),dotRadius:e.getUniformLocation(t,"uDotRadius"),glowRadius:e.getUniformLocation(t,"uGlowRadius"),headRadius:e.getUniformLocation(t,"uHeadRadius"),trailNodes:e.getUniformLocation(t,"uTrailNodes"),rimInner:e.getUniformLocation(t,"uRimInner"),rimOuter:e.getUniformLocation(t,"uRimOuter"),edgeDesaturate:e.getUniformLocation(t,"uEdgeDesaturate"),edgeDesaturateSpan:e.getUniformLocation(t,"uEdgeDesaturateSpan"),tailTilt:e.getUniformLocation(t,"uTailTilt")},i=new Float32Array(T*2),h={x:0,y:0},g={x:0,y:0};let b=0,W=0,Z=!1,l=1,j=0,q=0,z=!1;const ee=()=>Math.max(2,Math.min(Math.round(L.current.trailLength),T)),te=()=>{const o=L.current;e.uniform3fv(n.colorA,D(o.colorA)),e.uniform3fv(n.colorB,D(o.colorB)),e.uniform3fv(n.background,D(o.backgroundColor)),e.uniform3fv(n.dotColor,D(o.dotColor)),e.uniform3fv(n.activeDotColor,D(o.activeDotColor)),e.uniform1f(n.spacing,o.dotSpacing*l),e.uniform1f(n.dotRadius,o.dotRadius*l),e.uniform1f(n.glowRadius,o.glowRadius*l),e.uniform1f(n.headRadius,o.headRadius*l),e.uniform1i(n.trailNodes,ee()),e.uniform1f(n.rimInner,o.rimInner),e.uniform1f(n.rimOuter,o.rimOuter),e.uniform1f(n.edgeDesaturate,o.edgeDesaturate),e.uniform1f(n.edgeDesaturateSpan,o.edgeDesaturateSpan),e.uniform1f(n.tailTilt,o.tailTilt)},oe=()=>{l=Math.min(window.devicePixelRatio||1,2);const{width:o,height:d}=v.getBoundingClientRect();m.width=Math.max(1,Math.round(o*l)),m.height=Math.max(1,Math.round(d*l)),e.viewport(0,0,m.width,m.height),e.uniform2f(n.resolution,m.width,m.height)},le=(o,d)=>{for(let c=0;c<T;c++)i[c*2]=o,i[c*2+1]=d;g.x=o,g.y=d,Z=!0},ne=o=>{const d=v.getBoundingClientRect(),c=(o.clientX-d.left)*l,E=(d.bottom-o.clientY)*l;(c!==h.x||E!==h.y)&&(q=performance.now()),h.x=c,h.y=E,z=!0,W=1,Z||le(h.x,h.y)},ie=()=>{z=!1,W=0},ae=()=>{j=requestAnimationFrame(ae);const o=L.current,d=Math.min(Math.max(o.followSpeed,.02),1);let c=0;if(o.fadeOnIdle&&z&&q>0){const u=performance.now()-q-Math.max(0,o.idleDelay),A=Math.max(1,o.idleFade),R=Math.min(Math.max(u/A,0),1);c=R*R*R*(R*(R*6-15)+10)}b+=(W-b)*.08,b=Math.min(b,1-c),g.x+=(h.x-g.x)*d,g.y+=(h.y-g.y)*d,i[0]=g.x,i[1]=g.y;const E=ee();for(let u=1;u<E;u++){const A=u*2,R=(u-1)*2;i[A]+=(i[R]-i[A])*re,i[A+1]+=(i[R+1]-i[A+1])*re}const fe=i[(E-1)*2],me=i[(E-1)*2+1];for(let u=E;u<T;u++)i[u*2]=fe,i[u*2+1]=me;e.uniform2fv(n.trail,i),e.uniform1f(n.presence,b),te(),e.drawArrays(e.TRIANGLES,0,3)},Y=new ResizeObserver(oe);return Y.observe(v),oe(),X?(e.uniform2fv(n.trail,i),e.uniform1f(n.presence,0),te(),e.drawArrays(e.TRIANGLES,0,3),()=>{Y.disconnect(),e.deleteProgram(t),e.deleteShader(x),e.deleteShader(w),e.deleteBuffer($)}):(window.addEventListener("pointermove",ne,{passive:!0}),v.addEventListener("pointerleave",ie),j=requestAnimationFrame(ae),()=>{cancelAnimationFrame(j),Y.disconnect(),window.removeEventListener("pointermove",ne),v.removeEventListener("pointerleave",ie),e.deleteProgram(t),e.deleteShader(x),e.deleteShader(w),e.deleteBuffer($)})},[X]),K.jsxs("div",{ref:Q,style:{backgroundColor:f},className:`relative h-screen w-full overflow-hidden ${de}`,children:[K.jsx("canvas",{ref:V,className:"absolute inset-0 h-full w-full"}),K.jsx("div",{className:"pointer-events-none relative z-10 h-full w-full",children:ce})]})};export{qe as default};
