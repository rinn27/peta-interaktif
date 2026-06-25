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

/* ===== Dashboard ===== */
function initializeDashboardCharts() {
    // Weekly Visitor Chart
    new Chart(document.getElementById("weeklyVisitorChart"), {
        type: "line",
        data: {
            labels: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"],
            datasets: [
                {
                    label: "Jumlah Pengunjung",
                    data: [285, 312, 298, 345, 402, 567, 324],
                    borderColor: "#0d6efd",
                    backgroundColor: "rgba(13, 110, 253, 0.1)",
                    fill: true,
                    tension: 0.4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true },
                x: { grid: { display: false } },
            },
        },
    });

    // Destination Distribution Chart
    new Chart(document.getElementById("destinationChart"), {
        type: "doughnut",
        data: {
            labels: ["Gunung Bromo", "Tumpak Sewu", "Balekambang", "Lainnya"],
            datasets: [
                {
                    data: [38, 28, 18, 16],
                    backgroundColor: [
                        "#0d6efd", // primary
                        "#198754", // success
                        "#ffc107", // warning
                        "#6c757d", // secondary
                    ],
                    borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: "bottom" } },
        },
    });
}

// Initialize on load
document.addEventListener("DOMContentLoaded", function () {
    initializeDashboardCharts();

    // Update real-time data every minute
    setInterval(updateRealTimeData, 60000);

    // Simulate real-time visitor count
    function updateRealTimeData() {
        const visitorCount = Math.floor(Math.random() * 10) + 320;
        document.querySelector("#visitorCount").textContent = visitorCount;
    }
});

/* ===== Destinasi ===== */

// === Tab Switching ===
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

/* ===== JamOperasional ===== */
// Modal functions
function openEditScheduleModal() {
    document.getElementById("editScheduleModal").style.display = "flex";
}
function openBulkEditModal() {
    document.getElementById("bulkEditModal").style.display = "flex";
}
function closeScheduleModal() {
    document.getElementById("editScheduleModal").style.display = "none";
}
function closeBulkModal() {
    document.getElementById("bulkEditModal").style.display = "none";
}

// Day selector toggle
document.querySelectorAll(".day-selector").forEach((el) => {
    el.addEventListener("click", () => {
        el.classList.toggle("active");
    });
});

// Close modal when clicking outside content
document.querySelectorAll(".modal-overlay").forEach((overlay) => {
    overlay.addEventListener("click", (e) => {
        if (e.target === overlay) {
            if (overlay.id === "editScheduleModal") closeScheduleModal();
            if (overlay.id === "bulkEditModal") closeBulkModal();
        }
    });
});

// Simulate status update based on time (optional)
function updateCurrentStatus() {
    const now = new Date();
    const hour = now.getHours();
    document.querySelectorAll(".schedule-card").forEach((card) => {
        const badge = card.querySelector(".badge");
        if (!badge) return;
        if (hour >= 6 && hour < 18) {
            badge.className =
                "badge text-white status-open d-flex align-items-center gap-1 px-3 py-1 rounded-pill";
            badge.innerHTML = '<i class="fas fa-check-circle"></i> Buka';
        } else {
            badge.className =
                "badge text-white status-closed d-flex align-items-center gap-1 px-3 py-1 rounded-pill";
            badge.innerHTML = '<i class="fas fa-times-circle"></i> Tutup';
        }
    });
}
document.addEventListener("DOMContentLoaded", () => {
    updateCurrentStatus();
    setInterval(updateCurrentStatus, 60000);
});

/* ===== Pengunjung ===== */
// Initialize Charts
function initializeVistorCharts() {
    // Age Demographic Chart
    const ageCtx = document.getElementById("ageChart").getContext("2d");
    new Chart(ageCtx, {
        type: "bar",
        data: {
            labels: ["18-25", "26-35", "36-45", "46-55", "55+"],
            datasets: [
                {
                    label: "Jumlah Pengunjung",
                    data: [120, 85, 60, 40, 25],
                    backgroundColor: "#3b82f6",
                    borderRadius: 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: { beginAtZero: true },
            },
        },
    });
}

/* ===== Incomes ===== */
// Tab switching
function switchIncomeTab(tabName, event) {
    // Hide all tabs
    document.getElementById("transactionsTab").classList.add("d-none");
    document.getElementById("analysisTab").classList.add("d-none");
    document.getElementById("targetsTab").classList.add("d-none");

    // Remove active class from all tabs
    document.querySelectorAll(".incomes-tab").forEach((tab) => {
        tab.classList.remove("incomes-active");
    });

    // Show selected tab
    document.getElementById(tabName + "Tab").classList.remove("d-none");

    // Add active class to clicked tab
    event.currentTarget.classList.add("incomes-active");
}

// Modal functions
function openIncomeDetailModal() {
    const modal = document.getElementById("transactionDetailModal");
    modal.classList.add("incomes-show");
    modal.setAttribute("aria-hidden", "false");
}

function closeIncomeDetailModal() {
    const modal = document.getElementById("transactionDetailModal");
    modal.classList.remove("incomes-show");
    modal.setAttribute("aria-hidden", "true");
}

// Close modal when clicking outside modal content
document
    .getElementById("transactionDetailModal")
    .addEventListener("click", function (e) {
        if (e.target === this) {
            closeIncomeDetailModal();
        }
    });

// Initialize on load
document.addEventListener("DOMContentLoaded", function () {
    // Add click event to view buttons
    document.querySelectorAll("button:has(.fa-eye)").forEach((btn) => {
        btn.addEventListener("click", openIncomeDetailModal);
    });
});

/* ===== Pengaturan ===== */
