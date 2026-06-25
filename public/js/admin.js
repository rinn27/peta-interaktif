/* ===== Sidebar ===== */
document.addEventListener("DOMContentLoaded", function () {
    const links = document.querySelectorAll(".sidebar nav a");
    const currentUrl = window.location.href;

    links.forEach((link) => {
        if (currentUrl.startsWith(link.href)) {
            link.classList.add("active");
        }
    });

    const sidebar = document.querySelector(".sidebar");
    const toggleBtn = document.getElementById("toggleSidebar");

    // Buka/tutup sidebar via tombol
    toggleBtn.addEventListener("click", (e) => {
        e.stopPropagation(); // jangan trigger close saat klik tombol
        sidebar.classList.toggle("active");
    });

    // Tutup sidebar kalau klik di luar sidebar
    document.addEventListener("click", (e) => {
        if (
            sidebar.classList.contains("active") &&
            !sidebar.contains(e.target) &&
            e.target !== toggleBtn
        ) {
            sidebar.classList.remove("active");
        }
    });
});

/* ===== Foto Profil Preview  ===== */
function previewProfileImage(event) {
    const input = event.target;
    const preview = document.getElementById("previewImage");

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

/* ===== Dashboard ===== */
document.addEventListener("DOMContentLoaded", () => {
    // Chart Kunjungan
    if (document.getElementById("visitsChart")) {
        new Chart(document.getElementById("visitsChart"), {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
                datasets: [
                    {
                        label: "Jumlah Pengunjung",
                        data: [1500, 2100, 1800, 2500, 2300, 3000],
                        borderColor: "#3B82F6",
                        backgroundColor: "rgba(59,130,246,0.1)",
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
            },
        });
    }

    // Chart Destinasi
    if (document.getElementById("topDestinationsChart")) {
        new Chart(document.getElementById("topDestinationsChart"), {
            type: "bar",
            data: {
                labels: [
                    "Pantai Kuta",
                    "Pura Besakih",
                    "Candi Borobudur",
                    "Raja Ampat",
                    "Danau Toba",
                ],
                datasets: [
                    {
                        label: "Jumlah pengunjung",
                        data: [3200, 2800, 2500, 2100, 1800],
                        backgroundColor: [
                            "#3B82F6",
                            "#10B981",
                            "#F59E0B",
                            "#8B5CF6",
                            "#EF4444",
                        ],
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
            },
        });
    }
});

/* ===== Manajemen User ===== */
function switchUserTab(tabId) {
    // Semua tab di-nonaktifkan
    document
        .querySelectorAll(".user-tab")
        .forEach((tab) => tab.classList.remove("active"));
    document.getElementById("userTab").classList.add("d-none");
    document.getElementById("ownerTab").classList.add("d-none");

    // Aktifkan tab yang dipilih
    if (tabId === "userTab") {
        document.getElementById("tabUser").classList.add("active");
        document.getElementById("userTab").classList.remove("d-none");
    } else {
        document.getElementById("tabOwner").classList.add("active");
        document.getElementById("ownerTab").classList.remove("d-none");
    }
}

/* ===== Destinations ===== */
// Tab Switching
function switchDestinationTab(tabName) {
    const tabs = document.querySelectorAll(".destinasi-tab-button");
    const addBtn = document.getElementById("addDestinationBtn");

    tabs.forEach((tab) => tab.classList.remove("active"));

    if (tabName === "list") {
        tabs[0].classList.add("active");
        document.getElementById("listView").classList.remove("d-none");
        document.getElementById("mapView").classList.add("d-none");

        // tampilkan tombol tambah
        if (addBtn) addBtn.classList.remove("d-none");
    } else {
        tabs[1].classList.add("active");
        document.getElementById("listView").classList.add("d-none");
        document.getElementById("mapView").classList.remove("d-none");

        // sembunyikan tombol tambah
        if (addBtn) addBtn.classList.add("d-none");

        setTimeout(() => {
            if (window.mainMap) {
                window.mainMap.invalidateSize();
            }
        }, 300);
    }
}

// Init legend saat halaman load
document.addEventListener("DOMContentLoaded", function () {
    window.mainMap = L.map("map").setView([1.44059, 125.12824], 13);

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "&copy; OpenStreetMap kontributor",
    }).addTo(mainMap);

    const icons = {
        Bahari: L.icon({
            iconUrl: "/img/icon/bahari.png",
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -35],
        }),
        Alam: L.icon({
            iconUrl: "/img/icon/alam.png",
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -35],
        }),
        Budaya: L.icon({
            iconUrl: "/img/icon/budaya.png",
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -35],
        }),
        Default: L.icon({
            iconUrl: "/img/icon/default.png",
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -35],
        }),
    };

    var destinations = window.destinations || [];

    destinations.forEach(function (dest) {
        if (dest.latitude && dest.longitude) {
            const selectedIcon = icons[dest.category];

            L.marker([dest.latitude, dest.longitude], {
                icon: selectedIcon,
            }).addTo(mainMap).bindPopup(`
                <div style="min-width:200px; text-align:center">
                    <h5>${dest.name}</h5>
                    <img src="${dest.image_url}" alt="${dest.name}" 
                        style="width:100%;max-height:120px;object-fit:cover;border-radius:6px;margin-bottom:8px;">
                    <p style="font-size:14px;">${
                        dest.description
                            ? dest.description
                            : "Tidak ada deskripsi"
                    }</p>                    
                </div>
            `);
        }
    });

    const mapElement = document.getElementById("addMap");
    if (!mapElement) return;

    const bitungCenter = [1.44059, 125.12824];
    const addMap = L.map("addMap").setView(bitungCenter, 13);

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "© OpenStreetMap contributors",
    }).addTo(addMap);

    let marker = null;
    const latInput = document.getElementById("latitude");
    const lngInput = document.getElementById("longitude");

    // Klik untuk menambah marker
    addMap.on("click", function (e) {
        const lat = e.latlng.lat.toFixed(6);
        const lng = e.latlng.lng.toFixed(6);

        if (!marker) {
            marker = L.marker([lat, lng], { draggable: true }).addTo(addMap);
            marker.on("dragend", function () {
                const pos = marker.getLatLng();
                latInput.value = pos.lat.toFixed(6);
                lngInput.value = pos.lng.toFixed(6);
            });
        } else {
            marker.setLatLng([lat, lng]);
        }

        latInput.value = lat;
        lngInput.value = lng;
    });

    // Update marker saat input diubah manual
    function updateMarkerPosition() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            if (!marker) {
                marker = L.marker([lat, lng], { draggable: true }).addTo(
                    addMap,
                );
                marker.on("dragend", function () {
                    const pos = marker.getLatLng();
                    latInput.value = pos.lat.toFixed(6);
                    lngInput.value = pos.lng.toFixed(6);
                });
            } else {
                marker.setLatLng([lat, lng]);
            }
            addMap.setView([lat, lng], 13);
        }
    }

    latInput.addEventListener("change", updateMarkerPosition);
    lngInput.addEventListener("change", updateMarkerPosition);

    // Perbaiki tampilan saat modal dibuka
    const addModal = document.getElementById("addDestinationModal");
    addModal.addEventListener("shown.bs.modal", function () {
        setTimeout(() => addMap.invalidateSize(), 300);
    });
});

/* ===== Laporan ===== */
// Chart Pengguna Aktif Bulanan
const activeUsersCtx = document
    .getElementById("activeUsersChart")
    .getContext("2d");
new Chart(activeUsersCtx, {
    type: "line",
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul"],
        datasets: [
            {
                label: "Pengguna Baru",
                data: [120, 150, 180, 200, 170, 220, 250],
                borderColor: "#4e73df",
                backgroundColor: "transparent",
                tension: 0.3,
            },
            {
                label: "Pengguna Aktif",
                data: [850, 920, 1050, 980, 1100, 1250],
                borderColor: "#10B981",
                backgroundColor: "transparent",
                tension: 0.3,
            },
        ],
    },
    options: {
        responsive: true,
        plugins: { legend: { display: true } },
    },
});

// Chart Kunjungan Destinasi
const destVisitsCtx = document
    .getElementById("destinationVisitsChart")
    .getContext("2d");
new Chart(destVisitsCtx, {
    type: "doughnut",
    data: {
        labels: ["Pantai", "Gunung", "Danau", "Taman", "Museum"],
        datasets: [
            {
                label: "Jumlah Kunjungan",
                data: [320, 210, 150, 400, 180],
                backgroundColor: [
                    "rgba(75, 192, 192, 0.7)",
                    "rgba(255, 99, 132, 0.7)",
                    "rgba(255, 206, 86, 0.7)",
                    "rgba(54, 162, 235, 0.7)",
                    "rgba(153, 102, 255, 0.7)",
                ],
            },
        ],
    },
    options: {
        responsive: true,
    },
});
