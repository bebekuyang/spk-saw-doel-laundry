import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// Mesin cuci 3D di halaman depan dan halaman login
// (dimuat hanya kalau elemennya ada dan sedang tampil)
const mesin3d = document.getElementById("mesin-3d");

if (mesin3d && mesin3d.offsetParent !== null) {
    import("./mesin-cuci.js")
        .then((modul) => {
            const berhasil = modul.mulaiMesinCuci(mesin3d);
            if (!berhasil) {
                console.warn(
                    "Mesin 3D tidak jalan: WebGL tidak tersedia, pakai ilustrasi SVG.",
                );
            }
        })
        .catch((error) => {
            console.error("Mesin 3D gagal dimuat:", error);
        });
}

// Grafik batang 3D di dashboard admin (dimuat hanya kalau elemennya ada)
const grafik3d = document.getElementById("grafik-3d");

if (grafik3d) {
    import("./grafik-3d.js")
        .then((modul) => {
            if (!modul.mulaiGrafik3d(grafik3d)) {
                console.warn("Grafik 3D tidak jalan, pakai grafik 2D.");
                window.dispatchEvent(new Event("grafik3d-gagal"));
            }
        })
        .catch((error) => {
            console.error("Grafik 3D gagal dimuat:", error);
            window.dispatchEvent(new Event("grafik3d-gagal"));
        });
}

// Podium 3D di halaman ranking (dimuat hanya kalau elemennya ada)
const podium3d = document.getElementById("podium-3d");

if (podium3d) {
    import("./podium-3d.js")
        .then((modul) => {
            if (!modul.mulaiPodium3d(podium3d)) {
                console.warn("Podium 3D tidak jalan, pakai kartu biasa.");
            }
        })
        .catch((error) => {
            console.error("Podium 3D gagal dimuat:", error);
        });
}

// Piala 3D di kartu "Karyawan Terbaik" dashboard (dimuat hanya kalau elemennya ada)
const piala3d = document.getElementById("piala-3d");

if (piala3d) {
    import("./piala-3d.js")
        .then((modul) => {
            if (!modul.mulaiPiala3d(piala3d)) {
                console.warn("Piala 3D tidak jalan: WebGL tidak tersedia.");
            }
        })
        .catch((error) => {
            console.error("Piala 3D gagal dimuat:", error);
        });
}

// Medali 3D di kartu "Ranking Anda" dashboard karyawan
const medali3d = document.getElementById("medali-3d");

if (medali3d) {
    import("./medali-3d.js")
        .then((modul) => {
            if (!modul.mulaiMedali3d(medali3d)) {
                console.warn("Medali 3D tidak jalan, pakai ikon biasa.");
            }
        })
        .catch((error) => {
            console.error("Medali 3D gagal dimuat:", error);
        });
}
