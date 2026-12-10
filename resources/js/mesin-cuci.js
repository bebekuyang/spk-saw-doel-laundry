import * as THREE from "three";
import { RoundedBoxGeometry } from "three/addons/geometries/RoundedBoxGeometry.js";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";

const TAU = Math.PI * 2;
const POSE_AWAL = -0.4; // sudut pandang awal (agak miring biar kelihatan 3D)
const PITCH_AWAL = 0; // kemiringan atas-bawah awal
const PITCH_MIN = -0.35; // batas geser ke bawah
const PITCH_MAX = 0.7; // batas geser ke atas

function bahan(warna, opsi = {}) {
    return new THREE.MeshStandardMaterial({
        color: warna,
        roughness: 0.42,
        metalness: 0.04,
        ...opsi,
    });
}

function teksturBayangan() {
    const c = document.createElement("canvas");
    c.width = c.height = 128;
    const g = c.getContext("2d");
    const gr = g.createRadialGradient(64, 64, 4, 64, 64, 62);
    gr.addColorStop(0, "rgba(31,45,74,.38)");
    gr.addColorStop(1, "rgba(31,45,74,0)");
    g.fillStyle = gr;
    g.fillRect(0, 0, 128, 128);
    return new THREE.CanvasTexture(c);
}

export function mulaiMesinCuci(host) {
    const wrap = host.parentElement;
    const calm = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const fallback = Array.from(host.childNodes);

    // ---------- renderer ----------
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: "low-power",
        });
    } catch (e) {
        return false; // WebGL tidak tersedia, SVG tetap dipakai
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.setClearColor(0x000000, 0);

    const canvas = renderer.domElement;
    canvas.style.cssText =
        "width:100%;height:100%;display:block;touch-action:pan-y;cursor:grab;outline:none;";
    canvas.setAttribute("role", "img");
    canvas.setAttribute("aria-label", "Mesin cuci 3D, geser untuk memutar");

    // ---------- scene, kamera, cahaya ----------
    const scene = new THREE.Scene();

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 0.55;
    pmrem.dispose();

    const camera = new THREE.PerspectiveCamera(30, 360 / 430, 0.1, 100);
    camera.position.set(0, 0.6, 14.5);
    camera.lookAt(0, 0, 0);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xffd9bf, 0.45));

    const cahayaUtama = new THREE.DirectionalLight(0xffffff, 1.7);
    cahayaUtama.position.set(4, 6, 8);
    scene.add(cahayaUtama);

    const cahayaTepi = new THREE.DirectionalLight(0xffc9a0, 0.9);
    cahayaTepi.position.set(-6, 2, -4);
    scene.add(cahayaTepi);

    // ---------- bayangan lantai ----------
    const bayangan = new THREE.Mesh(
        new THREE.PlaneGeometry(6.4, 5.2),
        new THREE.MeshBasicMaterial({
            map: teksturBayangan(),
            transparent: true,
            depthWrite: false,
        }),
    );
    bayangan.rotation.x = -Math.PI / 2;
    bayangan.position.y = -2.63;
    scene.add(bayangan);

    // ---------- mesin cuci ----------
    const mesin = new THREE.Group();
    scene.add(mesin);

    // badan
    mesin.add(
        new THREE.Mesh(
            new RoundedBoxGeometry(4, 4.8, 3.6, 5, 0.28),
            bahan(0xf26b1d),
        ),
    );

    // panel atas (lebih gelap)
    const panel = new THREE.Mesh(
        new RoundedBoxGeometry(4.04, 1.12, 3.64, 5, 0.28),
        bahan(0xcf5410),
    );
    panel.position.y = 1.86;
    mesin.add(panel);

    // kaki
    const bahanKaki = bahan(0xa94209, { roughness: 0.6 });
    [
        [-1.45, -1.05],
        [1.45, -1.05],
        [-1.45, 1.05],
        [1.45, 1.05],
    ].forEach(([x, z]) => {
        const kaki = new THREE.Mesh(
            new RoundedBoxGeometry(0.7, 0.28, 0.7, 2, 0.08),
            bahanKaki,
        );
        kaki.position.set(x, -2.52, z);
        mesin.add(kaki);
    });

    // dua tombol putar
    const geoTombol = new THREE.CylinderGeometry(0.28, 0.28, 0.2, 40);
    const bahanTombol = bahan(0xfff0e3, { roughness: 0.35 });
    const bahanTanda = bahan(0x1f2d4a);
    [
        [-1.45, 0],
        [-0.7, -0.87],
    ].forEach(([x, putar]) => {
        const g = new THREE.Group();
        g.position.set(x, 1.86, 1.92);
        g.rotation.z = putar;

        const silinder = new THREE.Mesh(geoTombol, bahanTombol);
        silinder.rotation.x = Math.PI / 2;
        g.add(silinder);

        const tanda = new THREE.Mesh(
            new THREE.BoxGeometry(0.07, 0.22, 0.04),
            bahanTanda,
        );
        tanda.position.set(0, 0.1, 0.11);
        g.add(tanda);

        mesin.add(g);
    });

    // layar kecil
    const layar = new THREE.Mesh(
        new RoundedBoxGeometry(1.5, 0.5, 0.12, 3, 0.06),
        bahan(0x1f2d4a, { roughness: 0.3 }),
    );
    layar.position.set(0.95, 1.86, 1.87);
    mesin.add(layar);

    const bahanTitik = bahan(0xffc93c, {
        emissive: 0xffc93c,
        emissiveIntensity: 0.6,
    });
    const titik = new THREE.Mesh(
        new THREE.SphereGeometry(0.07, 16, 12),
        bahanTitik,
    );
    titik.position.set(0.45, 1.86, 1.94);
    mesin.add(titik);

    const batang = new THREE.Mesh(
        new RoundedBoxGeometry(0.9, 0.1, 0.04, 2, 0.02),
        bahan(0xbfe0ff, { emissive: 0xbfe0ff, emissiveIntensity: 0.5 }),
    );
    batang.position.set(1.15, 1.86, 1.94);
    mesin.add(batang);

    // ---------- pintu bulat ----------
    const PUSAT_Y = -0.6;

    const cincinLuar = new THREE.Mesh(
        new THREE.TorusGeometry(1.38, 0.18, 24, 72),
        bahan(0xfff0e3, { roughness: 0.3 }),
    );
    cincinLuar.position.set(0, PUSAT_Y, 1.82);
    mesin.add(cincinLuar);

    const cincinDalam = new THREE.Mesh(
        new THREE.TorusGeometry(1.08, 0.12, 24, 72),
        bahan(0x1f2d4a, { roughness: 0.35 }),
    );
    cincinDalam.position.set(0, PUSAT_Y, 1.84);
    mesin.add(cincinDalam);

    const dasar = new THREE.Mesh(
        new THREE.CircleGeometry(1.0, 56),
        bahan(0xbfe0ff, { roughness: 0.5 }),
    );
    dasar.position.set(0, PUSAT_Y, 1.806);
    mesin.add(dasar);

    // isi drum (baju) yang berputar
    const isi = new THREE.Group();
    isi.position.set(0, PUSAT_Y, 0);
    mesin.add(isi);

    const daftarBaju = [
        { w: 0.7, h: 0.46, warna: 0xffffff, x: -0.35, y: 0.3, rot: 0.2 },
        { w: 0.74, h: 0.42, warna: 0xffc93c, x: 0.3, y: -0.35, rot: -0.3 },
        { w: 0.5, h: 0.4, warna: 0xf26b1d, x: -0.4, y: -0.4, rot: 0.5 },
        { w: 0.55, h: 0.44, warna: 0xffffff, x: 0.4, y: 0.35, rot: -0.1 },
    ];

    const baju = daftarBaju.map((b, i) => {
        const m = new THREE.Mesh(
            new RoundedBoxGeometry(b.w, b.h, 0.1, 3, 0.04),
            bahan(b.warna, { roughness: 0.8 }),
        );
        m.position.set(b.x, b.y, 1.93);
        m.rotation.z = b.rot;
        m.userData.fase = i * 1.7;
        isi.add(m);
        return m;
    });

    [
        [-0.05, 0.05, 0.1],
        [0.2, 0.0, 0.07],
        [-0.1, -0.1, 0.06],
    ].forEach(([x, y, r]) => {
        const bola = new THREE.Mesh(
            new THREE.SphereGeometry(r, 16, 12),
            bahan(0xffffff, { roughness: 0.4 }),
        );
        bola.position.set(x, y, 1.99);
        isi.add(bola);
    });

    // kaca cembung
    const kaca = new THREE.Mesh(
        new THREE.SphereGeometry(1.05, 48, 28),
        new THREE.MeshStandardMaterial({
            color: 0xdff0ff,
            transparent: true,
            opacity: 0.26,
            roughness: 0.05,
            metalness: 0,
            depthWrite: false,
        }),
    );
    kaca.scale.set(1, 1, 0.38);
    kaca.position.set(0, PUSAT_Y, 1.8);
    mesin.add(kaca);

    // kilau di kaca
    const kilau = new THREE.Mesh(
        new THREE.RingGeometry(0.78, 0.86, 40, 1, 1.9, 1.2),
        new THREE.MeshBasicMaterial({
            color: 0xffffff,
            transparent: true,
            opacity: 0.55,
            depthWrite: false,
        }),
    );
    kilau.position.set(0, PUSAT_Y, 2.05);
    mesin.add(kilau);

    // ---------- gelembung sabun ----------
    const geoGelembung = new THREE.SphereGeometry(1, 18, 14);
    const bahanGelembung = new THREE.MeshStandardMaterial({
        color: 0xffffff,
        transparent: true,
        opacity: 0.36,
        roughness: 0.08,
        depthWrite: false,
    });

    const gelembung = [];
    for (let i = 0; i < 14; i++) {
        const m = new THREE.Mesh(geoGelembung, bahanGelembung);
        const s = 0.06 + Math.random() * 0.12;
        m.scale.setScalar(s);
        m.position.set(
            (Math.random() - 0.5) * 6.4,
            -2.6 + Math.random() * 6,
            -2.5 + Math.random() * 5.5,
        );
        m.userData = {
            naik: 0.2 + Math.random() * 0.35,
            fase: Math.random() * TAU,
            goyang: 0.1 + Math.random() * 0.15,
            x0: m.position.x,
        };
        scene.add(m);
        gelembung.push(m);
    }

    // ---------- interaksi ----------
    let dragging = false;
    let lastX = 0;
    let lastY = 0;
    let rotY = POSE_AWAL;
    let velY = 0;
    let rotX = PITCH_AWAL;
    let velX = 0;
    let lepasAt = 0;
    let tiltY = 0;
    let tiltX = 0;
    let tgtY = 0;
    let tgtX = 0;

    canvas.addEventListener("pointerdown", (e) => {
        dragging = true;
        lastX = e.clientX;
        lastY = e.clientY;
        velY = 0;
        velX = 0;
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
        rotY += dx * 0.012;
        velY = dx * 0.012;

        // geser atas-bawah (di layar sentuh dilewati supaya halaman tetap bisa di-scroll)
        if (e.pointerType !== "touch") {
            rotX = Math.max(PITCH_MIN, Math.min(PITCH_MAX, rotX + dy * 0.01));
            velX = dy * 0.01;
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

    const ikutMouse = (e) => {
        if (calm) return;
        tgtY = (e.clientX / window.innerWidth - 0.5) * 0.7;
        tgtX = (e.clientY / window.innerHeight - 0.5) * 0.24;
    };
    window.addEventListener("pointermove", ikutMouse, { passive: true });

    // ---------- ukuran ----------
    function ukuran() {
        const w = host.clientWidth || 360;
        const h = host.clientHeight || 430;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }

    const pengamatUkuran = new ResizeObserver(ukuran);
    pengamatUkuran.observe(host);

    // ---------- hanya render saat terlihat ----------
    let terlihat = true;
    const pengamatLihat = new IntersectionObserver(
        (entri) => {
            terlihat = entri[0].isIntersecting;
        },
        { threshold: 0 },
    );
    pengamatLihat.observe(host);

    // ---------- animasi ----------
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

        // putaran mesin: inertia lalu kembali ke pose awal
        if (!dragging) {
            rotY += velY;
            velY *= 0.94;

            if (t - lepasAt > 2.2 && Math.abs(velY) < 0.002) {
                const target =
                    POSE_AWAL + Math.round((rotY - POSE_AWAL) / TAU) * TAU;
                rotY += (target - rotY) * Math.min(1, dt * 2.2);
            }

            // putaran atas-bawah: inertia lalu kembali ke posisi awal
            rotX = Math.max(PITCH_MIN, Math.min(PITCH_MAX, rotX + velX));
            velX *= 0.94;

            if (t - lepasAt > 2.2 && Math.abs(velX) < 0.002) {
                rotX += (PITCH_AWAL - rotX) * Math.min(1, dt * 2.2);
            }
        }

        const ayun = calm ? 0 : Math.sin(t * 0.7) * 0.14;
        tiltY += (tgtY - tiltY) * Math.min(1, dt * 4);
        tiltX += (tgtX - tiltX) * Math.min(1, dt * 4);

        mesin.rotation.y = rotY + ayun + tiltY;
        mesin.rotation.x = rotX + tiltX;

        // baju berputar searah jarum jam
        if (!calm) {
            isi.rotation.z -= dt * 0.45;
            baju.forEach((m) => {
                m.position.z =
                    1.93 + Math.sin(t * 1.4 + m.userData.fase) * 0.04;
            });

            bahanTitik.emissiveIntensity = 0.45 + Math.sin(t * 3) * 0.25;

            gelembung.forEach((m) => {
                const d = m.userData;
                m.position.y += d.naik * dt;
                m.position.x = d.x0 + Math.sin(t * 0.9 + d.fase) * d.goyang;
                if (m.position.y > 3.6) {
                    m.position.y = -2.6;
                }
            });
        }

        renderer.render(scene, camera);
    }

    // ---------- pasang ke halaman ----------
    host.replaceChildren(canvas);
    wrap.classList.add("is-3d");
    ukuran();
    frame();

    // kalau konteks WebGL hilang, kembali ke ilustrasi SVG
    canvas.addEventListener("webglcontextlost", (e) => {
        e.preventDefault();
        mati = true;
        cancelAnimationFrame(raf);
        host.replaceChildren(...fallback);
        wrap.classList.remove("is-3d");
    });

    window.addEventListener("pagehide", () => {
        mati = true;
        cancelAnimationFrame(raf);
        pengamatUkuran.disconnect();
        pengamatLihat.disconnect();
        window.removeEventListener("pointermove", ikutMouse);
        renderer.dispose();
    });

    return true;
}
