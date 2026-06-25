document.addEventListener("DOMContentLoaded", function () {
    /* ==============================
       FILTER DESTINASI (PETA WISATA)
       ============================== */
    const destinasiForm = document.getElementById("destinasiForm");
    const destinasiSearch = document.getElementById("searchInput");
    const destinasiSelect = document.getElementById("destinasiSelect");
    const destinasiItems = document.querySelectorAll(".destination-item");

    if (destinasiForm && destinasiItems.length > 0) {
        destinasiForm.addEventListener("submit", function (e) {
            e.preventDefault();
            const search = destinasiSearch.value.trim().toLowerCase();
            const category = destinasiSelect.value.toLowerCase();

            destinasiItems.forEach((item) => {
                const name = item.querySelector("h5").textContent.toLowerCase();
                const itemCategory = item.dataset.category.toLowerCase();
                const matchSearch = name.includes(search);
                const matchCategory =
                    category === "all" || itemCategory === category;
                item.style.display = matchSearch && matchCategory ? "" : "none";
            });
        });

        const resetBtn = destinasiForm.querySelector('button[type="reset"]');
        if (resetBtn) {
            resetBtn.addEventListener("click", (e) => {
                e.preventDefault();
                destinasiSearch.value = "";
                destinasiSelect.value = "all";
                destinasiItems.forEach((item) => (item.style.display = ""));
            });
        }
    }

    /* ==============================
       SIDEBAR (GANTI TAB)
       ============================== */
    window.switchTab = function (event, tabId) {
        document
            .querySelectorAll("nav a")
            .forEach((link) => link.classList.remove("active-tab"));
        event.currentTarget.classList.add("active-tab");

        document.getElementById("current-tab").textContent =
            event.currentTarget.textContent.trim();

        document
            .querySelectorAll(".tab-content")
            .forEach((tab) => tab.classList.remove("active"));
        document.getElementById(tabId).classList.add("active");

        // Jalankan peta hanya jika fungsi tersedia
        if (tabId === "map" && typeof initMap === "function") {
            initMap();
        }
    };
});
