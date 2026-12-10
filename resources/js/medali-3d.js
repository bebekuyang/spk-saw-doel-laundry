import * as THREE from "three";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";

const TAU = Math.PI * 2;

const PALET = {
    1: { logam: 0xffd34d, kasar: 0.25, metal: 0.85, angka: "#7A4E00" },
    2: { logam: 0xd8dde6, kasar: 0.22, metal: 0.9, angka: "#4B5563" },
    3: { logam: 0xcd7f32, kasar: 0.3, metal: 0.85, angka: "#5C2E0A" },
    lain: { logam: 0xf26b1d, kasar: 0.4, metal: 0.35, angka: "#FFFFFF" },
};

function teksturAngka(angka, warna) {
    const c = document.createElement("canvas");
    c.width = c.height = 256;

    const g = c.getContext("2d");
    const teks = String(angka);
    const ukuran = teks.length >= 3 ? 96 : teks.length === 2 ? 130 : 170;

    g.font = `700 ${ukuran}px "Fredoka", "Plus Jakarta Sans", system-ui, sans-serif`;
    g.textAlign = "center";
    g.textBaseline = "middle";

    // kilau tipis supaya terkesan timbul
    g.fillStyle = "rgba(255,255,255,0.45)";
    g.fillText(teks, 125, 135);

    g.fillStyle = warna;
    g.fillText(teks, 128, 138);

    const tekstur = new THREE.CanvasTexture(c);
    tekstur.colorSpace = THREE.SRGBColorSpace;
    tekstur.anisotropy = 4;
    return tekstur;
}

export function mulaiMedali3d(host) {
    const rank = parseInt(host.dataset.ranking, 10);
    if (!Number.isFinite(rank) || rank < 1) return false;

    const fallback = Array.from(host.childNodes);
    const calm = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // ---------- renderer ----------
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: "low-power",
        });
    } catch (e) {
        return false;
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x000000, 0);

    const canvas = renderer.domElement;
    canvas.style.cssText =
        "width:100%;height:100%;display:block;touch-action:pan-y;cursor:grab;outline:none;";
    canvas.setAttribute("role", "img");
    canvas.setAttribute("aria-label", "Medali peringkat " + rank);

    // ---------- scene ----------
    const scene = new THREE.Scene();

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 1.0;
    pmrem.dispose();

    const camera = new THREE.PerspectiveCamera(28, 0.86, 0.1, 50);
    camera.position.set(0, 0.7, 8);
    camera.lookAt(0, 0.7, 0);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xffd9bf, 0.3));
    const cahaya = new THREE.DirectionalLight(0xffffff, 1.4);
    cahaya.position.set(3, 4, 6);
    scene.add(cahaya);

    // ---------- medali ----------
    const palet = PALET[rank] || PALET.lain;

    const logam = new THREE.MeshStandardMaterial({
        color: palet.logam,
        roughness: palet.kasar,
        metalness: palet.metal,
    });
    const logamGelap = new THREE.MeshStandardMaterial({
        color: new THREE.Color(palet.logam).multiplyScalar(0.78),
        roughness: palet.kasar + 0.1,
        metalness: palet.metal,
    });
    const bahanPita = new THREE.MeshStandardMaterial({
        color: 0xcf5410,
        roughness: 0.7,
        side: THREE.DoubleSide,
    });

    const medali = new THREE.Group();
    scene.add(medali);

    // cakram dan bingkai
    const cakram = new THREE.Mesh(
        new THREE.CylinderGeometry(1, 1, 0.16, 72),
        logam,
    );
    cakram.rotation.x = Math.PI / 2;
    medali.add(cakram);

    medali.add(
        new THREE.Mesh(new THREE.TorusGeometry(0.99, 0.07, 20, 72), logam),
    );

    [0.082, -0.082].forEach((z) => {
        const cincin = new THREE.Mesh(
            new THREE.TorusGeometry(0.8, 0.025, 14, 64),
            logamGelap,
        );
        cincin.position.z = z;
        medali.add(cincin);
    });

    // angka peringkat di kedua sisi
    const tekstur = teksturAngka(rank, palet.angka);
    const bahanAngka = new THREE.MeshStandardMaterial({
        map: tekstur,
        transparent: true,
        roughness: 0.5,
        metalness: 0.2,
        depthWrite: false,
    });

    const depan = new THREE.Mesh(
        new THREE.CircleGeometry(0.72, 48),
        bahanAngka,
    );
    depan.position.z = 0.084;
    medali.add(depan);

    const belakang = new THREE.Mesh(
        new THREE.CircleGeometry(0.72, 48),
        bahanAngka,
    );
    belakang.position.z = -0.084;
    belakang.rotation.y = Math.PI;
    medali.add(belakang);

    // cincin gantungan dan pita
    const gantungan = new THREE.Mesh(
        new THREE.TorusGeometry(0.13, 0.04, 14, 32),
        logam,
    );
    gantungan.position.set(0, 1.12, 0);
    medali.add(gantungan);

    const pita = (x, putar) => {
        const m = new THREE.Mesh(
            new THREE.BoxGeometry(0.4, 1.5, 0.03),
            bahanPita,
        );
        m.position.set(x, 1.72, -0.03);
        m.rotation.z = putar;
        return m;
    };
    medali.add(pita(-0.22, -0.3), pita(0.22, 0.3));

    // ---------- ukuran ----------
    function ukuran() {
        const w = host.clientWidth || 96;
        const h = host.clientHeight || 112;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }

    const pengamatUkuran = new ResizeObserver(ukuran);
    pengamatUkuran.observe(host);

    let terlihat = true;
    const pengamatLihat = new IntersectionObserver(
        (entri) => {
            terlihat = entri[0].isIntersecting;
        },
        { threshold: 0 },
    );
    pengamatLihat.observe(host);

    // ---------- interaksi ----------
    let t = 0;
    let dragging = false;
    let lastX = 0;
    let yawUser = 0;
    let velYaw = 0;
    let lepasAt = 0;

    canvas.addEventListener("pointerdown", (e) => {
        dragging = true;
        lastX = e.clientX;
        velYaw = 0;
        canvas.style.cursor = "grabbing";
        try {
            canvas.setPointerCapture(e.pointerId);
        } catch (_) {}
    });

    canvas.addEventListener("pointermove", (e) => {
        if (!dragging) return;
        const dx = e.clientX - lastX;
        lastX = e.clientX;
        yawUser += dx * 0.02;
        velYaw = dx * 0.02;
    });

    const lepas = () => {
        if (!dragging) return;
        dragging = false;
        lepasAt = t;
        canvas.style.cursor = "grab";
    };
    canvas.addEventListener("pointerup", lepas);
    canvas.addEventListener("pointercancel", lepas);
    canvas.addEventListener("lostpointercapture", lepas);

    // ---------- animasi ----------
    const jam = new THREE.Clock();
    let raf = 0;
    let mati = false;

    function frame() {
        raf = requestAnimationFrame(frame);
        if (mati || !terlihat || document.hidden) {
            jam.getDelta();
            return;
        }

        const dt = Math.min(jam.getDelta(), 0.05);
        t += dt;

        const masuk = calm ? 1 : 1 - Math.pow(1 - Math.min(1, t / 0.7), 3);
        medali.scale.setScalar(0.3 + 0.7 * masuk);

        if (!dragging) {
            yawUser += velYaw;
            velYaw *= 0.94;

            if (t - lepasAt > 1.5) {
                const target = Math.round(yawUser / TAU) * TAU;
                yawUser += (target - yawUser) * Math.min(1, dt * 2);
            }
        }

        const ayun = calm ? 0.35 : Math.sin(t * 0.9) * 0.75;
        medali.rotation.y = ayun + yawUser;
        medali.rotation.x = calm ? 0 : Math.sin(t * 0.7) * 0.05;
        medali.position.y = calm ? 0 : Math.sin(t * 1.3) * 0.05;

        renderer.render(scene, camera);
    }

    // ---------- pasang ----------
    host.replaceChildren(canvas);
    host.style.background = "transparent";
    ukuran();
    frame();

    canvas.addEventListener("webglcontextlost", (e) => {
        e.preventDefault();
        mati = true;
        cancelAnimationFrame(raf);
        host.replaceChildren(...fallback);
    });

    window.addEventListener("pagehide", () => {
        mati = true;
        cancelAnimationFrame(raf);
        pengamatUkuran.disconnect();
        pengamatLihat.disconnect();
        renderer.dispose();
    });

    return true;
}
