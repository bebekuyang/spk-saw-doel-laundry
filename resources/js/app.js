import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

// Mesin cuci 3D di halaman depan (dimuat hanya kalau elemennya ada)
const mesin3d = document.getElementById("mesin-3d");

if (mesin3d) {
    import("./mesin-cuci.js")
        .then((modul) => modul.mulaiMesinCuci(mesin3d))
        .catch(() => {});
}
