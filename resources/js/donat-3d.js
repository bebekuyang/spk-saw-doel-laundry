import * as THREE from "three";
import { RoomEnvironment } from "three/addons/environments/RoomEnvironment.js";

const TAU = Math.PI * 2;

const PITCH_AWAL = 0.75; // sudut kamera awal (radian), 0 = sejajar, 1.57 = tepat dari atas
const PITCH_MIN = 0.1; // batas geser ke bawah
const PITCH_MAX = 1.45; // batas geser ke atas
const KECEPATAN_PUTAR = 0.18; // putaran otomatis (radian per detik)
const TINGGI_HOST = 340;

const R_LUAR = 2.0;
const R_DALAM = 1.1;
const TEBAL = 0.7;
const CELAH = 0.025; // jarak antar irisan (radian)
const LEDAKAN = 0.14; // irisan bergeser keluar saat di-hover

function teksturBayangan() {
    const c = document.createElement("canvas");
    c.width = c.height = 128;
    const g = c.getContext("2d");
    const gr = g.createRadialGradient(64, 64, 6, 64, 64, 62);
    gr.addColorStop(0, "rgba(31,45,74,.30)");
    gr.addColorStop(1, "rgba(31,45,74,0)");
    g.fillStyle = gr;
    g.fillRect(0, 0, 128, 128);
    return new THREE.CanvasTexture(c);
}

// teks persen di atas irisan (putih dengan garis tepi gelap supaya jelas di warna apa pun)
function spritePersen(teks) {
    const lebar = 256;
    const tinggi = 128;
    const c = document.createElement("canvas");
    c.width = lebar;
    c.height = tinggi;

    const g = c.getContext("2d");
    g.font = `800 70px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.textAlign = "center";
    g.textBaseline = "middle";
    g.lineJoin = "round";
    g.lineWidth = 14;
    g.strokeStyle = "rgba(31,45,74,0.9)";
    g.strokeText(teks, lebar / 2, tinggi / 2);
    g.fillStyle = "#ffffff";
    g.fillText(teks, lebar / 2, tinggi / 2);

    const tekstur = new THREE.CanvasTexture(c);
    tekstur.colorSpace = THREE.SRGBColorSpace;
    tekstur.anisotropy = 4;

    const sprite = new THREE.Sprite(
        new THREE.SpriteMaterial({
            map: tekstur,
            transparent: true,
            depthWrite: false,
        }),
    );
    sprite.scale.set(0.95, 0.475, 1);
    return sprite;
}

// teks di tengah donat: total bobot
function spriteTotal(total) {
    const lebar = 512;
    const tinggi = 256;
    const c = document.createElement("canvas");
    c.width = lebar;
    c.height = tinggi;

    const g = c.getContext("2d");
    g.textAlign = "center";
    g.textBaseline = "middle";

    g.fillStyle = total === 100 ? "#1F2D4A" : "#dc2626";
    g.font = `800 120px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.fillText(total + "%", lebar / 2, tinggi * 0.4);

    g.fillStyle = "#64748b";
    g.font = `600 44px "Plus Jakarta Sans", system-ui, sans-serif`;
    g.fillText("Total bobot", lebar / 2, tinggi * 0.74);

    const tekstur = new THREE.CanvasTexture(c);
    tekstur.colorSpace = THREE.SRGBColorSpace;
    tekstur.anisotropy = 4;

    const sprite = new THREE.Sprite(
        new THREE.SpriteMaterial({
            map: tekstur,
            transparent: true,
            depthWrite: false,
        }),
    );
    sprite.scale.set(1.7, 0.85, 1);
    return sprite;
}

function bentukIrisan(a0, a1, penuh) {
    const shape = new THREE.Shape();

    if (penuh) {
        shape.absarc(0, 0, R_LUAR, 0, TAU, false);
        const lubang = new THREE.Path();
        lubang.absarc(0, 0, R_DALAM, 0, TAU, true);
        shape.holes.push(lubang);
        return shape;
    }

    shape.moveTo(R_LUAR * Math.cos(a0), R_LUAR * Math.sin(a0));
    shape.absarc(0, 0, R_LUAR, a0, a1, false);
    shape.lineTo(R_DALAM * Math.cos(a1), R_DALAM * Math.sin(a1));
    shape.absarc(0, 0, R_DALAM, a1, a0, true);
    shape.closePath();
    return shape;
}

export function mulaiDonat3d(host) {
    let data;
    try {
        data = JSON.parse(host.dataset.hasil || "[]");
    } catch (e) {
        return false;
    }
    if (!Array.isArray(data) || data.length === 0) return false;

    const total = data.reduce((jml, d) => jml + (Number(d.bobot) || 0), 0);
    if (total <= 0) return false;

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
        "Donat 3D komposisi bobot kriteria: " +
            data.map((d) => d.nama + " " + d.bobot + "%").join(", "),
    );

    // ---------- scene ----------
    const scene = new THREE.Scene();

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
    scene.environmentIntensity = 0.55;
    pmrem.dispose();

    const camera = new THREE.PerspectiveCamera(30, 2, 0.1, 100);

    scene.add(new THREE.HemisphereLight(0xffffff, 0xffd9bf, 0.55));
    const cahaya = new THREE.DirectionalLight(0xffffff, 1.6);
    cahaya.position.set(4, 8, 6);
    scene.add(cahaya);

    // bayangan lembut di bawah donat
    const bayangan = new THREE.Mesh(
        new THREE.PlaneGeometry(6.6, 6.6),
        new THREE.MeshBasicMaterial({
            map: teksturBayangan(),
            transparent: true,
            depthWrite: false,
        }),
    );
    bayangan.rotation.x = -Math.PI / 2;
    bayangan.position.y = -0.12;
    scene.add(bayangan);

    // putar = sumbu putar horizontal, donat = cincin yang direbahkan
    const putar = new THREE.Group();
    scene.add(putar);

    const donat = new THREE.Group();
    donat.rotation.x = -Math.PI / 2; // bidang XY jadi mendatar, tebal mengarah ke atas
    putar.add(donat);

    // ---------- irisan ----------
    let sudut = Math.PI / 2; // mulai dari jam 12, searah jarum jam
    const irisan = [];

    data.forEach((d, i) => {
        const bobot = Number(d.bobot) || 0;
        if (bobot <= 0) return;

        const frac = bobot / total;
        const sapuan = frac * TAU;
        const awal = sudut;
        const akhir = sudut - sapuan;
        sudut = akhir;

        const celah = Math.min(CELAH, sapuan * 0.2);
        const a1 = awal - celah;
        const a0 = akhir + celah;
        const penuh = frac >= 0.999;

        const geo = new THREE.ExtrudeGeometry(bentukIrisan(a0, a1, penuh), {
            depth: TEBAL,
            bevelEnabled: true,
            bevelThickness: 0.05,
            bevelSize: 0.04,
            bevelSegments: 3,
            curveSegments: Math.max(8, Math.ceil(frac * 64)),
        });

        const warna = new THREE.Color(d.warna || "#f26b1d");
        const bahan = new THREE.MeshStandardMaterial({
            color: warna,
            roughness: 0.4,
            metalness: 0.05,
            emissive: warna,
            emissiveIntensity: 0,
        });

        const mesh = new THREE.Mesh(geo, bahan);
        mesh.scale.z = calm ? 1 : 0.001;
        mesh.userData.idx = irisan.length;
        donat.add(mesh);

        const tengah = (awal + akhir) / 2;
        const arah = penuh
            ? new THREE.Vector2(0, 0)
            : new THREE.Vector2(Math.cos(tengah), Math.sin(tengah));

        let label = null;
        const posLabel = new THREE.Vector3(
            ((R_LUAR + R_DALAM) / 2) * Math.cos(tengah),
            ((R_LUAR + R_DALAM) / 2) * Math.sin(tengah),
            TEBAL + 0.3,
        );
        if (frac >= 0.04) {
            label = spritePersen(bobot + "%");
            label.position.copy(posLabel);
            label.material.opacity = calm ? 1 : 0;
            donat.add(label);
        }

        irisan.push({
            mesh,
            bahan,
            label,
            posLabel,
            arah,
            pop: 0,
            delay: i * 0.1,
            data: d,
        });
    });

    if (irisan.length === 0) {
        renderer.dispose();
        return false;
    }

    // total bobot di tengah
    const pusat = spriteTotal(Math.round(total));
    pusat.position.set(0, 0, 0.45);
    donat.add(pusat);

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
            0.2 + jarakKamera * Math.sin(pitch),
            jarakKamera * Math.cos(pitch),
        );
        camera.lookAt(0, 0.2, 0);
    }

    function aturKamera() {
        const t = Math.tan(THREE.MathUtils.degToRad(camera.fov / 2));
        const tMin = Math.min(t, t * camera.aspect);
        jarakKamera = Math.max(2.5 / tMin, 6);
        posisiKamera();
    }

    function ukuran() {
        const w = host.clientWidth || 500;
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

    // ---------- interaksi ----------
    let t = 0;
    let dragging = false;
    let lastX = 0;
    let lastY = 0;
    let yaw = 0;
    let velYaw = 0;
    let lepasAt = 0;
    let hoverIdx = -1;

    const raycaster = new THREE.Raycaster();
    const ndc = new THREE.Vector2();

    function setHover(idx) {
        if (idx === hoverIdx) return;
        if (hoverIdx >= 0) irisan[hoverIdx].bahan.emissiveIntensity = 0;
        hoverIdx = idx;
        if (idx >= 0) irisan[idx].bahan.emissiveIntensity = 0.25;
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
            irisan.map((s) => s.mesh),
            false,
        );

        if (kena.length > 0) {
            const idx = kena[0].object.userData.idx;
            const d = irisan[idx].data;
            setHover(idx);

            const hostRect = host.getBoundingClientRect();
            tooltip.textContent =
                (d.kode ? d.kode + "  " : "") +
                d.nama +
                "  " +
                d.bobot +
                "%" +
                (d.atribut ? "  (" + d.atribut + ")" : "");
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
            yaw += dx * 0.01;
            velYaw = dx * 0.01;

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
            yaw += velYaw;
            velYaw *= 0.93;

            // putar pelan otomatis, berhenti saat kursor ada di atas irisan
            if (!calm && hoverIdx < 0 && t - lepasAt > 1.5) {
                yaw += KECEPATAN_PUTAR * dt;
            }

            pitch = Math.max(PITCH_MIN, Math.min(PITCH_MAX, pitch + velPitch));
            velPitch *= 0.92;

            if (t - lepasAt > 2.5 && Math.abs(velPitch) < 0.002) {
                pitch += (PITCH_AWAL - pitch) * Math.min(1, dt * 1.8);
            }
        }
        putar.rotation.y = yaw;
        posisiKamera();

        irisan.forEach((s, i) => {
            // irisan bergeser keluar saat di-hover
            const target = i === hoverIdx ? 1 : 0;
            s.pop += (target - s.pop) * Math.min(1, dt * 10);
            const gx = s.arah.x * LEDAKAN * s.pop;
            const gy = s.arah.y * LEDAKAN * s.pop;
            s.mesh.position.set(gx, gy, 0);
            if (s.label) {
                s.label.position.set(
                    s.posLabel.x + gx,
                    s.posLabel.y + gy,
                    s.posLabel.z,
                );
            }

            if (!calm) {
                const p = Math.min(1, Math.max(0, (t - 0.1 - s.delay) / 0.8));
                const e = 1 - Math.pow(1 - p, 3);
                s.mesh.scale.z = Math.max(0.001, e);
                if (s.label) s.label.material.opacity = e;
            }
        });

        renderer.render(scene, camera);
    }

    // ---------- pasang ----------
    host.style.height = TINGGI_HOST + "px";
    host.replaceChildren(canvas, tooltip);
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
