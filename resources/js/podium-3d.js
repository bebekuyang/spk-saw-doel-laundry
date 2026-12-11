import * as THREE from "three";
import { RoundedBoxGeometry } from "three/addons/geometries/RoundedBoxGeometry.js";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";

const YAW_AWAL = 0; // 0 = menghadap lurus ke depan
const PITCH_AWAL = 0.1; // sudut kamera awal: 0 = lurus, makin besar makin dari atas
const PITCH_MIN = -0.15; // batas geser ke bawah
const PITCH_MAX = 0.9; // batas geser ke atas
const PUSAT_Y = 1.85;
const YAW_MAKS = 1.0;
const TINGGI_HOST = 400;

const LEBAR_BLOK = 1.7;
const DALAM_BLOK = 1.5;

// urutan tampil di layar: juara 2 (kiri), juara 1 (tengah), juara 3 (kanan)
const SUSUNAN = [
    {
        rank: 2,
        idx: 1,
        x: -1.95,
        tinggi: 1.6,
        warna: 0xe3e9f2,
        logam: 0xdde3ec,
        delay: 0.15,
    },
    {
        rank: 1,
        idx: 0,
        x: 0,
        tinggi: 2.2,
        warna: 0xffc93c,
        logam: 0xffc93c,
        delay: 0.3,
    },
    {
        rank: 3,
        idx: 2,
        x: 1.95,
        tinggi: 1.1,
        warna: 0xeaa25f,
        logam: 0xcd7f32,
        delay: 0,
    },
];

function potong(teks, maks) {
    return teks.length > maks ? teks.slice(0, maks - 1) + "…" : teks;
}

// teks di muka depan balok: nomor ranking, nama, nilai
function teksturMuka(rank, nama, nilai, lebarDunia, tinggiDunia) {
    const cw = 512;
    const ch = Math.round((cw * tinggiDunia) / lebarDunia);
    const c = document.createElement("canvas");
    c.width = cw;
    c.height = ch;

    const g = c.getContext("2d");
    g.clearRect(0, 0, cw, ch);
    g.textAlign = "center";
    g.textBaseline = "middle";
    g.fillStyle = "#1F2D4A";

    g.globalAlpha = 0.9;
    g.font = `800 ${Math.round(ch * 0.4)}px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.fillText(String(rank), cw / 2, ch * 0.3);

    g.globalAlpha = 1;
    g.font = `700 ${Math.round(ch * 0.13)}px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.fillText(potong(nama, 12), cw / 2, ch * 0.64);

    g.globalAlpha = 0.8;
    g.font = `600 ${Math.round(ch * 0.115)}px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.fillText(nilai.toFixed(4), cw / 2, ch * 0.83);

    const tekstur = new THREE.CanvasTexture(c);
    tekstur.colorSpace = THREE.SRGBColorSpace;
    tekstur.anisotropy = 4;
    return tekstur;
}

function bahanLogam(warna) {
    return new THREE.MeshStandardMaterial({
        color: warna,
        roughness: 0.28,
        metalness: 0.85,
        side: THREE.DoubleSide,
    });
}

// piala emas untuk juara 1
function buatPiala(warna) {
    const piala = new THREE.Group();
    const emas = bahanLogam(warna);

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
    const mangkuk = new THREE.Mesh(new THREE.LatheGeometry(profil, 40), emas);
    piala.add(mangkuk);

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

// medali untuk juara 2 dan 3
function buatMedali(warna) {
    const medali = new THREE.Group();
    const logam = bahanLogam(warna);

    const koin = new THREE.Mesh(
        new THREE.CylinderGeometry(0.46, 0.46, 0.1, 56),
        logam,
    );
    koin.rotation.x = Math.PI / 2;
    medali.add(koin);

    const cincin = new THREE.Mesh(
        new THREE.TorusGeometry(0.34, 0.03, 12, 56),
        logam,
    );
    cincin.position.z = 0.055;
    medali.add(cincin);

    const cincinBelakang = cincin.clone();
    cincinBelakang.position.z = -0.055;
    medali.add(cincinBelakang);

    medali.position.y = 0.62;
    return medali;
}

export function mulaiPodium3d(host) {
    let data;
    try {
        data = JSON.parse(host.dataset.hasil || "[]");
    } catch (e) {
        return false;
    }
    if (!Array.isArray(data) || data.length < 3) return false;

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
    canvas.setAttribute(
        "aria-label",
        "Podium 3D tiga karyawan terbaik: " +
            data
                .slice(0, 3)
                .map((d, i) => "peringkat " + (i + 1) + " " + d.nama)
                .join(", "),
    );

    // ---------- scene ----------
    const scene = new THREE.Scene();

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 0.6;
    pmrem.dispose();

    const camera = new THREE.PerspectiveCamera(30, 2, 0.1, 100);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xffd9bf, 0.55));
    const cahaya = new THREE.DirectionalLight(0xffffff, 1.6);
    cahaya.position.set(4, 8, 7);
    scene.add(cahaya);

    const rak = new THREE.Group();
    scene.add(rak);

    // lantai
    const lantai = new THREE.Mesh(
        new THREE.BoxGeometry(7.4, 0.14, 2.7),
        new THREE.MeshStandardMaterial({ color: 0xffe6d2, roughness: 0.7 }),
    );
    lantai.position.y = -0.07;
    rak.add(lantai);

    // ---------- podium ----------
    const item = SUSUNAN.map((s) => {
        const d = data[s.idx];
        const nilai = Number(d.nilai);
        const grup = new THREE.Group();
        grup.position.x = s.x;
        grup.scale.y = calm ? 1 : 0.001;

        const geo = new RoundedBoxGeometry(
            LEBAR_BLOK,
            s.tinggi,
            DALAM_BLOK,
            4,
            0.06,
        );
        geo.translate(0, s.tinggi / 2, 0);
        const balok = new THREE.Mesh(
            geo,
            new THREE.MeshStandardMaterial({
                color: s.warna,
                roughness: 0.4,
                metalness: 0.05,
            }),
        );
        grup.add(balok);

        const pw = LEBAR_BLOK - 0.14;
        const ph = s.tinggi - 0.14;
        const muka = new THREE.Mesh(
            new THREE.PlaneGeometry(pw, ph),
            new THREE.MeshBasicMaterial({
                map: teksturMuka(s.rank, String(d.nama), nilai, pw, ph),
                transparent: true,
                depthWrite: false,
            }),
        );
        muka.position.set(0, s.tinggi / 2, DALAM_BLOK / 2 + 0.01);
        grup.add(muka);

        const hiasan = s.rank === 1 ? buatPiala(s.logam) : buatMedali(s.logam);
        const dasarY = s.tinggi + (s.rank === 1 ? 0.02 : 0.02);
        hiasan.position.y += dasarY;
        grup.add(hiasan);

        rak.add(grup);
        return { grup, hiasan, dasarY, delay: s.delay, rank: s.rank };
    });

    // ---------- ukuran dan kamera ----------
    let pitch = PITCH_AWAL;
    let velPitch = 0;
    let jarakKamera = 10;

    function posisiKamera() {
        camera.position.set(
            0,
            PUSAT_Y + jarakKamera * Math.sin(pitch),
            jarakKamera * Math.cos(pitch),
        );
        camera.lookAt(0, PUSAT_Y, 0);
    }

    function aturKamera() {
        const t = Math.tan(THREE.MathUtils.degToRad(camera.fov / 2));
        const butuhLebar = (7.4 * 1.15) / (2 * t * camera.aspect);
        const butuhTinggi = 4.9 / (2 * t);
        const jarak = Math.max(butuhLebar, butuhTinggi, 7);

        jarakKamera = jarak;
        posisiKamera();
    }

    function ukuran() {
        const w = host.clientWidth || 600;
        const h = host.clientHeight || TINGGI_HOST;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        aturKamera();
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

    // ---------- interaksi (geser untuk memutar) ----------
    let t = 0;
    let dragging = false;
    let lastX = 0;
    let lastY = 0;
    let yaw = YAW_AWAL;
    let velYaw = 0;
    let lepasAt = 0;

    canvas.addEventListener("pointerdown", (e) => {
        dragging = true;
        lastX = e.clientX;
        lastY = e.clientY;
        velYaw = 0;
        velPitch = 0;
        canvas.style.cursor = "grabbing";
        try {
            canvas.setPointerCapture(e.pointerId);
        } catch (_) {}
    });

    canvas.addEventListener("pointermove", (e) => {
        if (!dragging) return;
        const dx = e.clientX - lastX;
        const dy = e.clientY - lastY;
        lastX = e.clientX;
        lastY = e.clientY;
        yaw = Math.max(-YAW_MAKS, Math.min(YAW_MAKS, yaw + dx * 0.008));
        velYaw = dx * 0.008;

        // geser atas-bawah (di layar sentuh dilewati supaya halaman tetap bisa di-scroll)
        if (e.pointerType !== "touch") {
            pitch = Math.max(
                PITCH_MIN,
                Math.min(PITCH_MAX, pitch + dy * 0.006),
            );
            velPitch = dy * 0.006;
        }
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

        if (!dragging) {
            yaw = Math.max(-YAW_MAKS, Math.min(YAW_MAKS, yaw + velYaw));
            velYaw *= 0.92;

            if (t - lepasAt > 2.5 && Math.abs(velYaw) < 0.002) {
                yaw += (YAW_AWAL - yaw) * Math.min(1, dt * 1.8);
            }

            pitch = Math.max(PITCH_MIN, Math.min(PITCH_MAX, pitch + velPitch));
            velPitch *= 0.92;

            if (t - lepasAt > 2.5 && Math.abs(velPitch) < 0.002) {
                pitch += (PITCH_AWAL - pitch) * Math.min(1, dt * 1.8);
            }
        }
        rak.rotation.y = yaw;
        posisiKamera();

        item.forEach((it) => {
            if (!calm) {
                const p = Math.min(1, Math.max(0, (t - 0.15 - it.delay) / 0.8));
                const e = 1 - Math.pow(1 - p, 3);
                it.grup.scale.y = Math.max(0.001, e);

                it.hiasan.rotation.y = t * (it.rank === 1 ? 0.9 : 1.4);
                it.hiasan.position.y =
                    it.dasarY +
                    (it.rank === 1 ? 0 : 0.62) +
                    Math.sin(t * 2 + it.rank) * 0.04;
            }
        });

        renderer.render(scene, camera);
    }

    // ---------- pasang ----------
    host.style.height = TINGGI_HOST + "px";
    host.replaceChildren(canvas);
    ukuran();
    frame();

    canvas.addEventListener("webglcontextlost", (e) => {
        e.preventDefault();
        mati = true;
        cancelAnimationFrame(raf);
        host.style.height = "";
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
