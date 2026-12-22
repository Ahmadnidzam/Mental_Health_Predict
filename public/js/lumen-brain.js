// Lumen — "otak" partikel 3D yang bernapas (Three.js).
// Pakai: import { mountBrain } from '/js/lumen-brain.js'; mountBrain(canvasEl, { density: 1 });
import * as THREE from 'three';

const SAGE = new THREE.Color('#4E8C6E');
const LAVENDER = new THREE.Color('#7B6FB0');
const DEEP = new THREE.Color('#2C5C47');

function rand(seed) { // PRNG deterministik agar bentuk selalu sama
    let s = seed >>> 0;
    return () => ((s = (s * 1664525 + 1013904223) >>> 0) / 4294967296);
}

function brainPoints(count, rnd) {
    const pos = new Float32Array(count * 3);
    const col = new Float32Array(count * 3);
    const seed = new Float32Array(count);
    const c = new THREE.Color();
    for (let i = 0; i < count; i++) {
        // arah acak pada bola
        const u = rnd() * 2 - 1, th = rnd() * Math.PI * 2;
        const s = Math.sqrt(1 - u * u);
        let x = s * Math.cos(th), y = u, z = s * Math.sin(th);
        // gyri: lipatan permukaan
        const fold = 0.07 * Math.sin(9 * x + 3 * z) * Math.cos(7 * y + 2 * z) + 0.04 * Math.sin(13 * z + y);
        const r = (0.82 + 0.18 * Math.pow(rnd(), 0.35)) * (1 + fold);
        x *= r * 1.08; y *= r * 0.86; z *= r * 1.32;
        if (y < -0.35) y = -0.35 + (y + 0.35) * 0.5;          // dasar sedikit rata
        x += Math.sign(x || 1) * 0.07;                           // celah antar-belahan
        pos.set([x, y, z], i * 3);
        const t = THREE.MathUtils.clamp((y + 0.9) / 1.8 * 0.7 + (z + 1.3) / 2.6 * 0.3, 0, 1);
        c.copy(SAGE).lerp(LAVENDER, t);
        if (rnd() < 0.08) c.lerp(DEEP, 0.6);
        col.set([c.r, c.g, c.b], i * 3);
        seed[i] = rnd();
    }
    return { pos, col, seed };
}

const pointVert = /* glsl */`
    uniform float uTime; uniform float uSize; uniform float uPixel;
    attribute vec3 color; attribute float aSeed;
    varying vec3 vColor; varying float vAlpha;
    void main() {
        float breathe = 1.0 + 0.025 * sin(uTime * 0.9);
        vec3 p = position * breathe;
        p += normalize(position) * 0.015 * sin(uTime * 1.6 + aSeed * 40.0);
        vec4 mv = modelViewMatrix * vec4(p, 1.0);
        gl_Position = projectionMatrix * mv;
        float tw = 0.65 + 0.35 * sin(uTime * 2.0 + aSeed * 60.0);
        gl_PointSize = uSize * uPixel * (0.6 + aSeed * 0.8) * tw / -mv.z;
        vColor = color; vAlpha = 0.55 + 0.45 * tw;
    }`;
const pointFrag = /* glsl */`
    varying vec3 vColor; varying float vAlpha;
    void main() {
        float d = length(gl_PointCoord - 0.5);
        if (d > 0.5) discard;
        float a = smoothstep(0.5, 0.0, d);
        gl_FragColor = vec4(vColor, a * vAlpha);
    }`;

// Sinyal yang bergerak di sepanjang sinapsis.
const pulseVert = /* glsl */`
    uniform float uTime; uniform float uPixel;
    attribute vec3 aStart; attribute vec3 aEnd; attribute float aOffset; attribute float aSpeed;
    varying float vFade;
    void main() {
        float t = fract(uTime * aSpeed + aOffset);
        float breathe = 1.0 + 0.025 * sin(uTime * 0.9);
        vec3 p = mix(aStart, aEnd, t) * breathe;
        vec4 mv = modelViewMatrix * vec4(p, 1.0);
        gl_Position = projectionMatrix * mv;
        vFade = sin(t * 3.14159);
        gl_PointSize = 9.0 * uPixel * vFade / -mv.z;
    }`;
const pulseFrag = /* glsl */`
    varying float vFade;
    void main() {
        float d = length(gl_PointCoord - 0.5);
        if (d > 0.5) discard;
        float core = smoothstep(0.5, 0.0, d);
        gl_FragColor = vec4(mix(vec3(0.48,0.43,0.69), vec3(1.0), core * 0.5), core * vFade);
    }`;

export function mountBrain(canvas, { density = 1, interactive = true, dark = false } = {}) {
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true, powerPreference: 'low-power' });
    } catch (e) {
        canvas.dataset.fallback = '1';
        return () => {};
    }
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    renderer.setPixelRatio(dpr);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 50);
    camera.position.set(0, 0.15, 6.2);

    const group = new THREE.Group();
    group.rotation.set(0.12, -0.6, 0.02);
    scene.add(group);

    const rnd = rand(7);
    const count = Math.round(5200 * density);
    const { pos, col, seed } = brainPoints(count, rnd);
    if (dark) { // latar gelap: cerahkan warna
        const c = new THREE.Color(), white = new THREE.Color('#ffffff');
        for (let i = 0; i < col.length; i += 3) {
            c.setRGB(col[i], col[i + 1], col[i + 2]).lerp(white, 0.35);
            col[i] = c.r; col[i + 1] = c.g; col[i + 2] = c.b;
        }
    }
    const blend = dark ? THREE.AdditiveBlending : THREE.NormalBlending;

    // Partikel otak
    const g = new THREE.BufferGeometry();
    g.setAttribute('position', new THREE.BufferAttribute(pos, 3));
    g.setAttribute('color', new THREE.BufferAttribute(col, 3));
    g.setAttribute('aSeed', new THREE.BufferAttribute(seed, 1));
    const uniforms = { uTime: { value: 0 }, uSize: { value: 26 }, uPixel: { value: dpr } };
    const pointsMat = new THREE.ShaderMaterial({
        uniforms, vertexShader: pointVert, fragmentShader: pointFrag,
        transparent: true, depthWrite: false, blending: blend,
    });
    group.add(new THREE.Points(g, pointsMat));

    // Sinapsis: hubungkan titik yang berdekatan
    const linePos = [], starts = [], ends = [];
    const sample = Math.min(count, 1600);
    for (let k = 0; k < 900; k++) {
        const a = Math.floor(rnd() * sample) * 3;
        let best = -1, bestD = 0.34;
        for (let tries = 0; tries < 40; tries++) {
            const b = Math.floor(rnd() * sample) * 3;
            if (b === a) continue;
            const d = Math.hypot(pos[a] - pos[b], pos[a + 1] - pos[b + 1], pos[a + 2] - pos[b + 2]);
            if (d < bestD && d > 0.08) { bestD = d; best = b; }
        }
        if (best < 0) continue;
        const A = [pos[a], pos[a + 1], pos[a + 2]], B = [pos[best], pos[best + 1], pos[best + 2]];
        linePos.push(...A, ...B); starts.push(A); ends.push(B);
    }
    const lg = new THREE.BufferGeometry();
    lg.setAttribute('position', new THREE.Float32BufferAttribute(linePos, 3));
    const lines = new THREE.LineSegments(lg, new THREE.LineBasicMaterial({
        color: dark ? new THREE.Color('#9FD1B6') : SAGE, transparent: true, opacity: dark ? 0.22 : 0.16, depthWrite: false, blending: blend,
    }));
    group.add(lines);

    // Pulsa sinyal
    const nPulse = Math.min(140, starts.length);
    const pg = new THREE.BufferGeometry();
    const aS = new Float32Array(nPulse * 3), aE = new Float32Array(nPulse * 3);
    const aO = new Float32Array(nPulse), aSp = new Float32Array(nPulse);
    for (let i = 0; i < nPulse; i++) {
        const j = Math.floor(rnd() * starts.length);
        aS.set(starts[j], i * 3); aE.set(ends[j], i * 3);
        aO[i] = rnd(); aSp[i] = 0.25 + rnd() * 0.5;
    }
    pg.setAttribute('position', new THREE.BufferAttribute(aS.slice(), 3)); // untuk bounding
    pg.setAttribute('aStart', new THREE.BufferAttribute(aS, 3));
    pg.setAttribute('aEnd', new THREE.BufferAttribute(aE, 3));
    pg.setAttribute('aOffset', new THREE.BufferAttribute(aO, 1));
    pg.setAttribute('aSpeed', new THREE.BufferAttribute(aSp, 1));
    group.add(new THREE.Points(pg, new THREE.ShaderMaterial({
        uniforms, vertexShader: pulseVert, fragmentShader: pulseFrag,
        transparent: true, depthWrite: false, blending: blend,
    })));

    // Cincin aura
    const rings = new THREE.Group();
    [1.85, 2.05].forEach((r, i) => {
        const curve = new THREE.EllipseCurve(0, 0, r, r * 0.92);
        const rg = new THREE.BufferGeometry().setFromPoints(curve.getPoints(160));
        const ring = new THREE.LineLoop(rg, new THREE.LineDashedMaterial({
            color: i ? LAVENDER : SAGE, transparent: true, opacity: 0.22, dashSize: 0.05, gapSize: 0.07,
        }));
        ring.computeLineDistances();
        ring.rotation.x = Math.PI / 2.35 + i * 0.25;
        ring.rotation.y = i * 0.4;
        rings.add(ring);
    });
    scene.add(rings);

    // Ukuran
    const resize = () => {
        const w = canvas.clientWidth, h = canvas.clientHeight;
        if (!w || !h) return;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    };
    const ro = new ResizeObserver(resize); ro.observe(canvas); resize();

    // Interaksi mouse (parallax halus)
    const target = { x: 0, y: 0 };
    const onMove = e => {
        const r = canvas.getBoundingClientRect();
        target.x = ((e.clientX - r.left) / r.width - 0.5) * 2;
        target.y = ((e.clientY - r.top) / r.height - 0.5) * 2;
    };
    if (interactive) window.addEventListener('pointermove', onMove, { passive: true });

    // Render hanya saat terlihat
    let visible = true, raf = 0, last = performance.now(), t = 0;
    const io = new IntersectionObserver(([en]) => { visible = en.isIntersecting; if (visible) loop(); });
    io.observe(canvas);

    function frame(now) {
        const dt = Math.min((now - last) / 1000, 0.05); last = now;
        if (!reduce) t += dt;
        uniforms.uTime.value = t;
        group.rotation.y += reduce ? 0 : dt * 0.12;
        group.rotation.x += ((0.12 + target.y * 0.18) - group.rotation.x) * 0.04;
        group.position.x += (target.x * 0.12 - group.position.x) * 0.04;
        rings.rotation.z = t * 0.05;
        rings.rotation.x = target.y * 0.08;
        renderer.render(scene, camera);
    }
    function loop() {
        cancelAnimationFrame(raf);
        const tick = now => { if (!visible) return; frame(now); raf = requestAnimationFrame(tick); };
        last = performance.now();
        raf = requestAnimationFrame(tick);
    }
    if (reduce) frame(performance.now()); else loop();
    canvas.classList.add('is-ready');

    return () => {
        cancelAnimationFrame(raf); io.disconnect(); ro.disconnect();
        window.removeEventListener('pointermove', onMove);
        renderer.dispose();
    };
}
