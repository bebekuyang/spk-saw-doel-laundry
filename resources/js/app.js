import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// Mesin cuci 3D di halaman depan (dimuat hanya kalau elemennya ada)
const mesin3d = document.getElementById("mesin-3d");

if (mesin3d) {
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
