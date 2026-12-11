import * as THREE from "three";
import { RoundedBoxGeometry } from "three/addons/geometries/RoundedBoxGeometry.js";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";

const YAW_AWAL = 0; // 0 = menghadap lurus ke depan
const PITCH_AWAL = 0; // sudut kamera awal: 0 = lurus, 0.2 = sedikit dari atas
const PITCH_MIN = -0.15; // batas geser ke bawah
const PITCH_MAX = 0.9; // batas geser ke atas
const PUSAT_Y = 2.0;
const MARGIN_KIRI = 1.0; // ruang kosong di kiri untuk angka skala
const YAW_MAKS = 1.1;
const TINGGI_MAKS = 4;
const JARAK_BATANG = 1.1;

function potong(teks, maks) {
    return teks.length > maks ? teks.slice(0, maks - 1) + "…" : teks;
}

function spriteTeks(
    teks,
    {
        ukuran = 60,
        warna = "#1F2D4A",
        tebal = true,
        skalaX = 1.5,
        kontur = false,
    } = {},
) {
    const lebar = 512;
    const tinggi = 128;
    const c = document.createElement("canvas");
    c.width = lebar;
    c.height = tinggi;

    const g = c.getContext("2d");
    g.font = `${tebal ? "700" : "500"} ${ukuran}px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.textAlign = "center";
    g.textBaseline = "middle";
    if (kontur) {
        g.lineJoin = "round";
        g.lineWidth = 14;
        g.strokeStyle = "rgba(255,255,255,0.95)";
        g.strokeText(teks, lebar / 2, tinggi / 2);
    }
    g.fillStyle = warna;
    g.fillText(teks, lebar / 2, tinggi / 2);

    const tekstur = new THREE.CanvasTexture(c);
    tekstur.colorSpace = THREE.SRGBColorSpace;
    tekstur.anisotropy = 4;

    const bahan = new THREE.SpriteMaterial({
        map: tekstur,
        transparent: true,
        depthWrite: false,
    });

    const sprite = new THREE.Sprite(bahan);
    sprite.scale.set(skalaX, (skalaX * tinggi) / lebar, 1);
    return sprite;
}

function teksturDinding(lebarDunia, tinggiDunia, axisMin, axisMax, marginKiri) {
    const cw = 1024;
    const ch = Math.round((cw * tinggiDunia) / lebarDunia);
    const c = document.createElement("canvas");
    c.width = cw;
    c.height = ch;

    const g = c.getContext("2d");
    g.clearRect(0, 0, cw, ch);

    const mk = marginKiri / lebarDunia;
    const langkah = 0.05;
    const jumlah = Math.round((axisMax - axisMin) / langkah);

    g.font = `600 ${Math.round(cw * 0.026)}px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.textAlign = "right";
    g.textBaseline = "middle";

    for (let i = 0; i <= jumlah; i++) {
        const nilai = axisMin + i * langkah;
        const frac = (nilai - axisMin) / (axisMax - axisMin);
        const y = ch - ((frac * TINGGI_MAKS) / tinggiDunia) * ch;

        g.strokeStyle = "rgba(31,45,74,0.10)";
        g.lineWidth = 2;
        g.beginPath();
        g.moveTo(cw * mk, y);
        g.lineTo(cw, y);
        g.stroke();

        g.fillStyle = "#94a3b8";
        g.fillText(nilai.toFixed(2), cw * (mk - 0.012), y);
    }

    const tekstur = new THREE.CanvasTexture(c);
    tekstur.colorSpace = THREE.SRGBColorSpace;
    tekstur.anisotropy = 4;
    return tekstur;
}

export function mulaiGrafik3d(host) {
    let data;
    try {
        data = JSON.parse(host.dataset.hasil || "[]");
    } catch (e) {
        return false;
    }
    if (!Array.isArray(data) || data.length === 0) return false;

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
    canvas.setAttribute("aria-label", "Grafik batang 3D nilai SAW karyawan");

    // ---------- skala ----------
    const n = data.length;
    const nilaiMin = Math.min(...data.map((d) => Number(d.nilai)));
    const axisMin =
        nilaiMin >= 0.8
            ? 0.8
            : Math.max(0, Math.floor((nilaiMin - 0.01) * 20) / 20);
    const axisMax = 1;
    const lebarRak = n * JARAK_BATANG + 0.8;
    const tinggiDinding = TINGGI_MAKS + 0.4;

    const info = document.getElementById("grafik-3d-info");
    if (info) {
        info.textContent =
            "Skala dimulai dari " +
            axisMin.toFixed(2).replace(".", ",") +
            " (bukan dari nol) supaya selisih antar karyawan terlihat jelas. Geser untuk memutar.";
    }

    // ---------- scene ----------
    const scene = new THREE.Scene();

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 0.5;
    pmrem.dispose();

    const camera = new THREE.PerspectiveCamera(30, 2, 0.1, 100);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xffd9bf, 0.5));
    const cahaya = new THREE.DirectionalLight(0xffffff, 1.6);
    cahaya.position.set(4, 8, 7);
    scene.add(cahaya);

    const rak = new THREE.Group();
    rak.position.x = MARGIN_KIRI / 2; // supaya grafik + angka skala tetap di tengah
    scene.add(rak);

    // lantai
    const lantai = new THREE.Mesh(
        new THREE.BoxGeometry(lebarRak, 0.14, 2.4),
        new THREE.MeshStandardMaterial({ color: 0xffe6d2, roughness: 0.7 }),
    );
    lantai.position.y = -0.07;
    rak.add(lantai);

    // dinding belakang dengan garis skala
    const lebarDinding = lebarRak + MARGIN_KIRI;
    const dinding = new THREE.Mesh(
        new THREE.PlaneGeometry(lebarDinding, tinggiDinding),
        new THREE.MeshBasicMaterial({
            map: teksturDinding(
                lebarDinding,
                tinggiDinding,
                axisMin,
                axisMax,
                MARGIN_KIRI,
            ),
            transparent: true,
            depthWrite: false,
        }),
    );
    dinding.position.set(-MARGIN_KIRI / 2, tinggiDinding / 2, -1.2);
    rak.add(dinding);

    // ---------- batang ----------
    const batang = data.map((d, i) => {
        const nilai = Number(d.nilai);
        const frac = (nilai - axisMin) / (axisMax - axisMin);
        const tinggi = Math.min(
            TINGGI_MAKS,
            Math.max(0.12, frac * TINGGI_MAKS),
        );
        const x = (i - (n - 1) / 2) * JARAK_BATANG;
        const warna = i === 0 ? 0xffc93c : 0xf26b1d;

        const geo = new RoundedBoxGeometry(0.76, tinggi, 0.76, 4, 0.08);
        geo.translate(0, tinggi / 2, 0);

        const bahan = new THREE.MeshStandardMaterial({
            color: warna,
            roughness: 0.4,
            metalness: 0.05,
            emissive: warna,
            emissiveIntensity: 0,
        });

        const mesh = new THREE.Mesh(geo, bahan);
        mesh.position.x = x;
        mesh.scale.y = calm ? 1 : 0.001;
        mesh.userData.idx = i;
        rak.add(mesh);

        const label = spriteTeks(potong(String(d.nama), 11), {
            ukuran: 56,
            warna: "#1F2D4A",
            skalaX: 1.5,
        });
        label.position.set(x, -0.55, 0.9); // di bawah lantai, tidak menimpa batang
        rak.add(label);

        const angka = spriteTeks(nilai.toFixed(4), {
            ukuran: 66,
            warna: i === 0 ? "#B45309" : "#CF5410",
            skalaX: 1.3,
            kontur: true,
        });
        angka.position.set(x, tinggi + 0.38, 0);
        angka.material.opacity = calm ? 1 : 0;
        rak.add(angka);

        return { mesh, angka, tinggi, nilai, nama: String(d.nama), bahan };
    });

    // ---------- tooltip ----------
    if (getComputedStyle(host).position === "static")
        host.style.position = "relative";

    const tooltip = document.createElement("div");
    tooltip.style.cssText =
        "position:absolute;pointer-events:none;display:none;z-index:5;background:#1F2D4A;color:#fff;" +
        "font:600 12px 'Plus Jakarta Sans',system-ui,sans-serif;padding:6px 10px;border-radius:8px;white-space:nowrap;" +
        "box-shadow:0 6px 16px rgba(31,45,74,.25);";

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
        const butuhLebar =
            ((lebarRak + MARGIN_KIRI) * 1.12) / (2 * t * camera.aspect);
        const butuhTinggi = 6.4 / (2 * t);
        const jarak = Math.max(butuhLebar, butuhTinggi, 7);

        jarakKamera = jarak;
        posisiKamera();
    }

    function ukuran() {
        const w = host.clientWidth || 600;
        const h = host.clientHeight || 320;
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

    // ---------- interaksi ----------
    let t = 0;
    let dragging = false;
    let lastX = 0;
    let lastY = 0;
    let yaw = YAW_AWAL;
    let velYaw = 0;
    let lepasAt = 0;
    let hoverIdx = -1;

    const raycaster = new THREE.Raycaster();
    const ndc = new THREE.Vector2();

    function setHover(idx) {
        if (idx === hoverIdx) return;
        if (hoverIdx >= 0) batang[hoverIdx].bahan.emissiveIntensity = 0;
        hoverIdx = idx;
        if (idx >= 0) batang[idx].bahan.emissiveIntensity = 0.28;
        canvas.style.cursor = dragging
            ? "grabbing"
            : idx >= 0
              ? "pointer"
              : "grab";
    }

    function cekHover(e) {
        const rect = canvas.getBoundingClientRect();
        ndc.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        ndc.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        raycaster.setFromCamera(ndc, camera);

        const kena = raycaster.intersectObjects(
            batang.map((b) => b.mesh),
            false,
        );

        if (kena.length > 0) {
            const idx = kena[0].object.userData.idx;
            const b = batang[idx];
            setHover(idx);

            const hostRect = host.getBoundingClientRect();
            tooltip.textContent =
                "#" + (idx + 1) + "  " + b.nama + "  " + b.nilai.toFixed(4);
            tooltip.style.left = e.clientX - hostRect.left + 14 + "px";
            tooltip.style.top = e.clientY - hostRect.top - 12 + "px";
            tooltip.style.display = "block";
        } else {
            setHover(-1);
            tooltip.style.display = "none";
        }
    }

    canvas.addEventListener("pointerdown", (e) => {
        dragging = true;
        lastX = e.clientX;
        lastY = e.clientY;
        velYaw = 0;
        velPitch = 0;
        tooltip.style.display = "none";
        setHover(-1);
        canvas.style.cursor = "grabbing";
        try {
            canvas.setPointerCapture(e.pointerId);
        } catch (_) {}
    });

    canvas.addEventListener("pointermove", (e) => {
        if (dragging) {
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
        } else {
            cekHover(e);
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
    canvas.addEventListener("pointerleave", () => {
        if (dragging) return;
        setHover(-1);
        tooltip.style.display = "none";
    });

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

        if (!calm) {
            batang.forEach((b, i) => {
                const p = Math.min(1, Math.max(0, (t - 0.15 - i * 0.09) / 0.8));
                const e = 1 - Math.pow(1 - p, 3);

                b.mesh.scale.y = Math.max(0.001, e);
                b.angka.position.y = b.tinggi * e + 0.38;
                b.angka.material.opacity = e;
            });
        }

        renderer.render(scene, camera);
    }

    // ---------- pasang ----------
    host.replaceChildren(canvas, tooltip);
    ukuran();
    frame();

    canvas.addEventListener("webglcontextlost", (e) => {
        e.preventDefault();
        mati = true;
        cancelAnimationFrame(raf);
        host.replaceChildren(...fallback);
        window.dispatchEvent(new Event("grafik3d-gagal"));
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
