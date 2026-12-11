import * as THREE from "three";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";

const SUDUT_AWAL = 0.5; // dipakai kalau pengguna mematikan animasi
const KECEPATAN_PUTAR = 0.9; // radian per detik

function bahanEmas() {
    return new THREE.MeshStandardMaterial({
        color: 0xffd34d,
        roughness: 0.25,
        metalness: 0.85,
        side: THREE.DoubleSide,
    });
}

function buatPiala() {
    const piala = new THREE.Group();
    const emas = bahanEmas();

    const alas = new THREE.Mesh(
        new THREE.CylinderGeometry(0.38, 0.44, 0.12, 40),
        emas,
    );
    alas.position.y = 0.06;
    piala.add(alas);

    const batang = new THREE.Mesh(
        new THREE.CylinderGeometry(0.07, 0.11, 0.42, 24),
        emas,
    );
    batang.position.y = 0.33;
    piala.add(batang);

    const profil = [
        new THREE.Vector2(0.001, 0.52),
        new THREE.Vector2(0.14, 0.54),
        new THREE.Vector2(0.1, 0.7),
        new THREE.Vector2(0.32, 0.88),
        new THREE.Vector2(0.44, 1.22),
        new THREE.Vector2(0.41, 1.26),
        new THREE.Vector2(0.001, 1.02),
    ];
    piala.add(new THREE.Mesh(new THREE.LatheGeometry(profil, 40), emas));

    [-1, 1].forEach((sisi) => {
        const pegangan = new THREE.Mesh(
            new THREE.TorusGeometry(0.2, 0.04, 12, 28, Math.PI),
            emas,
        );
        pegangan.rotation.z = (sisi * -Math.PI) / 2;
        pegangan.position.set(sisi * 0.43, 1.0, 0);
        piala.add(pegangan);
    });

    return piala;
}

export function mulaiPiala3d(host) {
    const calm = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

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
    canvas.style.cssText = "width:100%;height:100%;display:block;";
    canvas.setAttribute("aria-hidden", "true");

    const scene = new THREE.Scene();

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 0.7;
    pmrem.dispose();

    const camera = new THREE.PerspectiveCamera(30, 1, 0.1, 50);
    camera.position.set(0, 1.05, 3.6);
    camera.lookAt(0, 0.68, 0);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xffd9bf, 0.6));
    const cahaya = new THREE.DirectionalLight(0xffffff, 1.6);
    cahaya.position.set(3, 6, 5);
    scene.add(cahaya);

    const piala = buatPiala();
    piala.rotation.y = SUDUT_AWAL;
    scene.add(piala);

    function ukuran() {
        const w = host.clientWidth || 112;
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

    const jam = new THREE.Clock();
    let t = 0;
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

        if (!calm) {
            piala.rotation.y = SUDUT_AWAL + t * KECEPATAN_PUTAR;
            piala.position.y = Math.sin(t * 2) * 0.03;
        }

        renderer.render(scene, camera);
    }

    host.replaceChildren(canvas);
    ukuran();
    frame();

    canvas.addEventListener("webglcontextlost", (e) => {
        e.preventDefault();
        mati = true;
        cancelAnimationFrame(raf);
        host.replaceChildren();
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
