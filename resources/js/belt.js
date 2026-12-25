/*
 * A cloth jiu-jitsu belt, simulated as a flat ribbon swept along a curve.
 *
 * <div data-belt="knot|wave|coil"></div>
 *   knot  an overhand knot that pulls tight as the page scrolls
 *   wave  a loose belt twisting across the frame
 *   coil  a belt rolled up on the mat
 *
 * Drag to turn it. When the visitor picks another rank, the new dye runs
 * along the belt from one end to the other.
 */
import {
    BufferAttribute, BufferGeometry, CanvasTexture, Color, DirectionalLight,
    Group, HemisphereLight, Mesh, MeshPhysicalMaterial, PCFShadowMap, PerspectiveCamera,
    PlaneGeometry, RepeatWrapping, Scene, ShadowMaterial, Vector3, WebGLRenderer,
} from 'three';

const DYES = {
    white: { belt: '#f4f3ee', bar: '#111318' },
    blue: { belt: '#1746d1', bar: '#111318' },
    purple: { belt: '#6a25b8', bar: '#111318' },
    brown: { belt: '#6b3f22', bar: '#111318' },
    black: { belt: '#17181c', bar: '#c8141e' },
};

const SEGMENTS = 460;
const THICKNESS = 0.085;
const smooth = (x) => { const c = Math.min(1, Math.max(0, x)); return c * c * (3 - 2 * c); };
const lerp = (a, b, k) => a + (b - a) * k;

/* --------------------------------------------------------------------------
 * Curves: each writes a position into `p` and a width direction hint into `w`
 * ------------------------------------------------------------------------ */

// Heights at the knot's crossings, alternating over and under.
const KNOT_Z = [[-2.3, 0], [-1.93, -0.26], [-1.73, 0.26], [-0.518, -0.26], [0.518, 0.26], [1.73, -0.26], [1.93, 0.26], [2.3, 0]];

function knotHeight(t) {
    if (t <= KNOT_Z[0][0] || t >= KNOT_Z[KNOT_Z.length - 1][0]) return 0;
    let i = 0;
    while (KNOT_Z[i + 1][0] < t) i++;
    const [a, za] = KNOT_Z[i];
    const [b, zb] = KNOT_Z[i + 1];
    return lerp(za, zb, smooth((t - a) / (b - a)));
}

const TAIL = 5.4;

function knot(s, p, w, time, tight) {
    const size = 1 - 0.24 * tight;
    // 0-0.27 left tail, 0.27-0.73 the knot itself, 0.73-1 right tail
    const inKnot = (s - 0.27) / 0.46;
    if (inKnot >= 0 && inKnot <= 1) {
        const t = lerp(-2, 2, inKnot);
        p.set((t * t * t - 3 * t) * size, (4 * t * t - t ** 4) * size, knotHeight(t));
    } else {
        const side = inKnot < 0 ? -1 : 1;
        const d = (inKnot < 0 ? -inKnot : inKnot - 1) * 0.46 / 0.27;
        const length = TAIL + 1.6 * tight;
        const steps = 14;
        let x = 2 * size;
        let y = 0;
        for (let i = 0; i < steps; i++) {
            const k = ((i + 0.5) / steps) * d;
            const angle = lerp(-1.06, side < 0 ? -1.75 : -1.32, smooth(k * 1.3)) + Math.sin(time * 0.9 + k * 4 + side) * 0.09 * k;
            x += (Math.cos(angle) * length * d) / steps;
            y += (Math.sin(angle) * length * d) / steps;
        }
        p.set(x * side, y, side * knotHeight(2) * (1 - smooth(d * 2.5)) + Math.sin(time * 0.7 + d * 5 + side * 2) * 0.28 * d);
    }
    p.y -= 1.2;
    w.set(0, 0, 0); // stay flat to the viewer
    return 0;
}

function wave(s, p, w, time, tight) {
    const x = lerp(-10.5, 10.5, s);
    p.set(x, Math.sin(x * 0.42 + time * 0.35) * 1.15 + x * 0.1, Math.cos(x * 0.36 + time * 0.28) * 1.1);
    w.set(0, 0, 0);
    return Math.sin(s * Math.PI * 2.4 + time * 0.25) * 1.35 + tight * 1.6;
}

function coil(s, p, w, time, tight) {
    const turns = 6.5;
    const unroll = 0.62 - tight * 0.12;
    const pitch = 0.135;
    const end = turns * Math.PI * 2;
    const radius = (a) => 0.42 + (pitch * a) / (Math.PI * 2) * 1.35;
    if (s < unroll) {
        const a = Math.pow(s / unroll, 0.72) * end;
        p.set(Math.cos(a) * radius(a), Math.sin(a) * radius(a), 0);
    } else {
        const d = (s - unroll) / (1 - unroll);
        const r = radius(end);
        // turns = 6.5, so the roll ends at angle pi, heading down
        const run = d * 8.5;
        const bend = Math.min(run / 1.7, 1);
        const a = Math.PI + bend * (Math.PI / 2);
        p.set(Math.cos(a) * r, Math.sin(a) * r, 0);
        const past = Math.max(0, run - 1.7);
        p.x += past;
        p.y += Math.sin(past * 1.1 - time * 0.6) * 0.1 * Math.min(past, 1.5);
    }
    w.set(0, 0, 1);
    return 0;
}

const SHAPES = {
    knot: { curve: knot, width: 0.86, camera: [0, 0, 13.5], tilt: [-0.12, -0.32, -0.16] },
    wave: { curve: wave, width: 1.25, camera: [0, 0, 11], tilt: [0.1, 0, 0] },
    coil: { curve: coil, width: 1.15, camera: [0, 0, 11], tilt: [0.62, -0.62, 0.05] },
};

/* --------------------------------------------------------------------------
 * Cloth: rows of stitching over a fine twill
 * ------------------------------------------------------------------------ */
function weaveTexture() {
    const c = document.createElement('canvas');
    c.width = 64;
    c.height = 256;
    const g = c.getContext('2d');
    g.fillStyle = '#8c8c8c';
    g.fillRect(0, 0, 64, 256);
    g.strokeStyle = 'rgba(255,255,255,.22)';
    g.lineWidth = 2;
    for (let i = -256; i < 64; i += 8) {
        g.beginPath();
        g.moveTo(i, 256);
        g.lineTo(i + 256, 0);
        g.stroke();
    }
    for (let row = 0; row < 9; row++) {
        const y = 14 + row * 28.5;
        g.fillStyle = '#2a2a2a';
        g.fillRect(0, y - 3, 64, 6);
        g.fillStyle = '#e8e8e8';
        g.fillRect(4, y - 2, 24, 4);
        g.fillRect(36, y - 2, 24, 4);
    }
    const texture = new CanvasTexture(c);
    texture.wrapS = texture.wrapT = RepeatWrapping;
    texture.repeat.set(70, 1);
    texture.anisotropy = 8;
    return texture;
}

function beltMaterial(rank) {
    const uniforms = {
        uFrom: { value: new Color(DYES[rank].belt) },
        uTo: { value: new Color(DYES[rank].belt) },
        uBarFrom: { value: new Color(DYES[rank].bar) },
        uBarTo: { value: new Color(DYES[rank].bar) },
        uDye: { value: 1 },
    };
    const material = new MeshPhysicalMaterial({
        color: 0xffffff,
        roughness: 0.82,
        sheen: 0.5,
        sheenRoughness: 0.6,
        bumpMap: weaveTexture(),
        bumpScale: 1.6,
    });
    material.onBeforeCompile = (shader) => {
        Object.assign(shader.uniforms, uniforms);
        shader.vertexShader = shader.vertexShader
            .replace('#include <common>', '#include <common>\nvarying vec2 vBelt;')
            .replace('#include <begin_vertex>', '#include <begin_vertex>\nvBelt = uv;');
        shader.fragmentShader = shader.fragmentShader
            .replace('#include <common>', `#include <common>
                varying vec2 vBelt;
                uniform vec3 uFrom, uTo, uBarFrom, uBarTo;
                uniform float uDye;`)
            .replace('#include <color_fragment>', `#include <color_fragment>
                float seep = sin(vBelt.y * 21.0) * .008 + sin(vBelt.y * 47.0) * .005;
                float dyed = 1.0 - smoothstep(uDye * 1.08 - .03, uDye * 1.08, vBelt.x + seep);
                float bar = step(.905, vBelt.x) * step(vBelt.x, .965);
                vec3 cloth = mix(mix(uFrom, uTo, dyed), mix(uBarFrom, uBarTo, dyed), bar);
                float stitch = abs(fract(vBelt.y * 9.0) - .5);
                cloth *= .9 + .1 * smoothstep(.02, .12, stitch);
                diffuseColor.rgb *= cloth;`);
    };
    return { material, uniforms };
}

/* --------------------------------------------------------------------------
 * Ribbon geometry, rebuilt in place each frame
 * ------------------------------------------------------------------------ */
// Rounded flat cross-section: [across, depth, normal across, normal depth]
const SECTION = [
    [-0.46, 0.5, 0, 1], [0, 0.5, 0, 1], [0.46, 0.5, 0, 1],
    [0.5, 0.2, 1, 0.3], [0.5, -0.2, 1, -0.3],
    [0.46, -0.5, 0, -1], [0, -0.5, 0, -1], [-0.46, -0.5, 0, -1],
    [-0.5, -0.2, -1, -0.3], [-0.5, 0.2, -1, 0.3],
];

function ribbon(curve, width) {
    const ring = SECTION.length;
    const count = (SEGMENTS + 1) * ring;
    const position = new Float32Array(count * 3);
    const normal = new Float32Array(count * 3);
    const uv = new Float32Array(count * 2);
    const index = [];
    for (let i = 0; i <= SEGMENTS; i++) {
        for (let j = 0; j < ring; j++) {
            const v = i * ring + j;
            uv[v * 2] = i / SEGMENTS;
            uv[v * 2 + 1] = SECTION[j][0] + 0.5;
            if (i < SEGMENTS) {
                const n = i * ring + ((j + 1) % ring);
                index.push(v, n, v + ring, n, n + ring, v + ring);
            }
        }
    }
    const geometry = new BufferGeometry();
    geometry.setAttribute('position', new BufferAttribute(position, 3));
    geometry.setAttribute('normal', new BufferAttribute(normal, 3));
    geometry.setAttribute('uv', new BufferAttribute(uv, 2));
    geometry.setIndex(index);

    const points = Array.from({ length: SEGMENTS + 1 }, () => new Vector3());
    const hints = Array.from({ length: SEGMENTS + 1 }, () => new Vector3());
    const twists = new Float32Array(SEGMENTS + 1);
    const T = new Vector3();
    const W = new Vector3();
    const N = new Vector3();
    const Z = new Vector3(0, 0, 1);

    const update = (time, tight) => {
        for (let i = 0; i <= SEGMENTS; i++) twists[i] = curve(i / SEGMENTS, points[i], hints[i], time, tight);
        let k = 0;
        for (let i = 0; i <= SEGMENTS; i++) {
            T.subVectors(points[Math.min(i + 1, SEGMENTS)], points[Math.max(i - 1, 0)]).normalize();
            if (hints[i].lengthSq()) W.copy(hints[i]);
            else W.crossVectors(Z, T).normalize();
            if (twists[i]) W.applyAxisAngle(T, twists[i]);
            N.crossVectors(T, W).normalize();
            const c = points[i];
            for (let j = 0; j < ring; j++, k += 3) {
                const [a, d, na, nd] = SECTION[j];
                const aw = a * width;
                const dt = d * THICKNESS;
                position[k] = c.x + W.x * aw + N.x * dt;
                position[k + 1] = c.y + W.y * aw + N.y * dt;
                position[k + 2] = c.z + W.z * aw + N.z * dt;
                normal[k] = W.x * na + N.x * nd;
                normal[k + 1] = W.y * na + N.y * nd;
                normal[k + 2] = W.z * na + N.z * nd;
            }
        }
        geometry.attributes.position.needsUpdate = true;
        geometry.attributes.normal.needsUpdate = true;
    };
    return { geometry, update };
}

/* --------------------------------------------------------------------------
 * Stage
 * ------------------------------------------------------------------------ */
export function mountBelt(host, { rank, still }) {
    const shape = SHAPES[host.dataset.belt] ?? SHAPES.knot;
    const renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = PCFShadowMap;
    renderer.domElement.setAttribute('aria-hidden', 'true');
    host.append(renderer.domElement);

    const scene = new Scene();
    const camera = new PerspectiveCamera(36, 1, 0.1, 60);
    camera.position.set(...shape.camera);

    scene.add(new HemisphereLight(0xffffff, 0xc4cfea, 2.7));
    const key = new DirectionalLight(0xffffff, 3.3);
    key.position.set(-5, 7, 9);
    key.castShadow = true;
    key.shadow.mapSize.set(2048, 2048);
    Object.assign(key.shadow.camera, { left: -11, right: 11, top: 9, bottom: -9, near: 1, far: 30 });
    key.shadow.normalBias = 0.03;
    key.shadow.radius = 5;
    scene.add(key);

    const { geometry, update } = ribbon(shape.curve, shape.width);
    const { material, uniforms } = beltMaterial(rank);
    const belt = new Mesh(geometry, material);
    belt.castShadow = belt.receiveShadow = true;
    belt.frustumCulled = false;
    const rig = new Group();
    rig.add(belt);
    scene.add(rig);

    const floor = new Mesh(new PlaneGeometry(60, 60), new ShadowMaterial({ opacity: 0.24 }));
    floor.position.z = -2.4;
    floor.receiveShadow = true;
    scene.add(floor);

    /* Sizing: keep the belt whole on narrow screens */
    const resize = () => {
        const { clientWidth: w, clientHeight: h } = host;
        if (!w || !h) return;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.position.z = shape.camera[2] * Math.max(1, 0.86 / camera.aspect);
        camera.updateProjectionMatrix();
        if (still) draw(0);
    };

    /* Drag to turn, with a spring back to rest */
    const turn = { x: 0, y: 0, vx: 0, vy: 0, held: false };
    const look = { x: 0, y: 0 };
    let last = null;
    host.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        turn.held = true;
        last = [e.clientX, e.clientY];
        host.setPointerCapture(e.pointerId);
        host.classList.add('is-held');
    });
    host.addEventListener('pointermove', (e) => {
        if (!turn.held) return;
        turn.y += (e.clientX - last[0]) * 0.007;
        turn.x = Math.max(-1.1, Math.min(1.1, turn.x + (e.clientY - last[1]) * 0.005));
        last = [e.clientX, e.clientY];
        if (still) draw(0);
    });
    const release = () => {
        turn.held = false;
        host.classList.remove('is-held');
    };
    host.addEventListener('pointerup', release);
    host.addEventListener('pointercancel', release);
    window.addEventListener('pointermove', (e) => {
        look.x = e.clientX / window.innerWidth - 0.5;
        look.y = e.clientY / window.innerHeight - 0.5;
    }, { passive: true });

    /* Rank changes run dye down the belt */
    window.addEventListener('rankchange', (e) => {
        const dye = DYES[e.detail];
        if (!dye) return;
        uniforms.uFrom.value.copy(uniforms.uTo.value);
        uniforms.uBarFrom.value.copy(uniforms.uBarTo.value);
        uniforms.uTo.value.set(dye.belt);
        uniforms.uBarTo.value.set(dye.bar);
        uniforms.uDye.value = still ? 1 : 0;
        if (still) draw(0);
    });

    let tight = 0;
    let time = 0;
    function draw(dt) {
        time += dt;
        const box = host.getBoundingClientRect();
        const scrolled = Math.min(1, Math.max(0, -box.top / Math.max(box.height * 0.8, 1)));
        tight = still ? 0.35 : lerp(tight, 0.1 + scrolled * 0.9, Math.min(1, dt * 6));
        uniforms.uDye.value = Math.min(1, uniforms.uDye.value + dt / 1.5);

        if (!turn.held && dt) {
            turn.vx = (turn.vx - turn.x * 22 * dt) * Math.exp(-4.2 * dt);
            turn.vy = (turn.vy - turn.y * 22 * dt) * Math.exp(-4.2 * dt);
            turn.x += turn.vx * dt;
            turn.y += turn.vy * dt;
        }
        const [tx, ty, tz] = shape.tilt;
        rig.rotation.x = tx + turn.x + (still ? 0 : look.y * 0.22 + Math.sin(time * 0.5) * 0.03);
        rig.rotation.y = ty + turn.y + (still ? 0 : look.x * 0.38 + Math.sin(time * 0.38) * 0.06);
        rig.rotation.z = tz;
        update(time, tight);
        renderer.render(scene, camera);
    }

    new ResizeObserver(resize).observe(host);
    resize();
    draw(0);
    host.classList.add('is-ready');
    if (still) return;

    /* Only animate while on screen */
    let frame = 0;
    let before = 0;
    const loop = (now) => {
        draw(Math.min((now - before) / 1000, 0.05));
        before = now;
        frame = requestAnimationFrame(loop);
    };
    new IntersectionObserver(([entry]) => {
        cancelAnimationFrame(frame);
        if (entry.isIntersecting) {
            before = performance.now();
            frame = requestAnimationFrame(loop);
        }
    }).observe(host);
}
