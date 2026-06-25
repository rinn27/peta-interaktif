@extends('layouts.frontend')

@section('content')

    <div class="map-wrapper">

        {{-- SEARCH --}}
        <div class="map-search">
            <input type="text" id="mapSearchInput" placeholder="Cari destinasi wisata...">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>

        {{-- MAP --}}
        <div id="map"></div>

    </div>

@endsection

@push('scripts')

    <style>
        .map-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 7rem;
            position: relative;
        }

        #map {
            width: 75%;
            height: 550px;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
        }

        /* SEARCH */
        .map-search {
            position: absolute;
            top: 15px;
            z-index: 1000;
            width: 320px;
        }

        .map-search input {
            width: 100%;
            padding: 12px 42px 12px 15px;
            border: none;
            outline: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            font-size: 14px;
        }

        .map-search i {
            position: absolute;
            top: 23px;
            right: 15px;
            color: #666;
        }

        /* FULLSCREEN */
        .leaflet-control-custom {
            background: white;
            border-radius: 6px;
            cursor: pointer;
            height: 34px;
            width: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(0, 0, 0, 0.2);
            font-size: 18px;
        }

        .leaflet-control-custom:hover {
            background: #f3f4f6;
        }

        /* POPUP */
        .popup-modern .leaflet-popup-content-wrapper {
            border-radius: 16px;
            padding: 0;
            overflow: hidden;
            animation: fadeInUp .25s ease;
        }

        @keyframes fadeInUp {

            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

        .popup-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .popup-content {
            padding: 12px;
        }

        .popup-content h5 {
            margin: 6px 0;
            font-size: 16px;
            font-weight: 600;
        }

        .popup-content p {
            font-size: 13px;
            color: #444;
        }

        .popup-info {
            font-size: 12px;
            margin-top: 8px;
            border-top: 1px solid #eee;
            padding-top: 6px;
        }

        /* BADGE */
        .badge-category {
            display: inline-block;
            padding: 4px 9px;
            font-size: 11px;
            border-radius: 999px;
            color: white;
            margin-bottom: 6px;
        }

        .badge-alam {
            background: #10b981;
        }

        .badge-budaya {
            background: #f59e0b;
        }

        .badge-bahari {
            background: #0ea5e9;
        }

        .badge-kuliner {
            background: #ef4444;
        }

        .badge-default {
            background: #6b7280;
        }

        /* BUTTON */
        .btn-go {
            width: 100%;
            margin-top: 10px;
            padding: 9px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg,
                    #3b82f6,
                    #2563eb);
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        /* =========================
            RESPONSIVE MOBILE 480px
        ========================= */
        @media (max-width: 480px) {

            .map-wrapper {
                margin-top: 5.5rem;
                padding: 0 8px;
            }

            #map {
                width: 100%;
                height: 85vh;
                border-radius: 12px;
            }

            .map-search {
                width: 88%;
                top: 12px;
            }

            .map-search input {
                font-size: 13px;
                padding: 10px 40px 10px 12px;
            }

            .map-search i {
                top: 20px;
                right: 14px;
            }

            .popup-img {
                height: 120px;
            }

            .popup-content {
                padding: 10px;
            }

            .popup-content h5 {
                font-size: 14px;
            }

            .popup-content p {
                font-size: 12px;
            }

            .popup-info {
                font-size: 11px;
            }

            .btn-go {
                font-size: 12px;
                padding: 8px;
            }

            /* layer control */
            .leaflet-control-layers {
                font-size: 11px;
                max-width: 170px;
                margin-top: 55px;
                overflow: auto;
            }

            /* tombol fullscreen */
            .leaflet-control-custom {
                width: 32px;
                height: 32px;
                font-size: 16px;
                margin-top: 55px;
            }

            /* =========================
                       POSISI CONTROL LEAFLET
                    ========================= */

            /* zoom + fullscreen */
            .leaflet-top.leaflet-left {
                margin-top: 80px;
            }

            /* layer control kanan */
            .leaflet-top.leaflet-right {
                margin-top: 80px;
            }

            /* jarak antar tombol */
            .leaflet-control-zoom,
            .leaflet-control-custom,
            .leaflet-control-layers {
                margin-top: 6px !important;
            }

        }

        /* =========================
           RESPONSIVE TABLET 576px
        ========================= */
        @media (min-width: 481px) and (max-width: 576px) {

            .map-wrapper {
                margin-top: 6rem;
                padding: 0 12px;
            }

            #map {
                width: 100%;
                height: 80vh;
                border-radius: 14px;
            }

            .map-search {
                width: 85%;
                top: 15px;
            }

            .map-search input {
                font-size: 14px;
                padding: 11px 42px 11px 14px;
            }

            .map-search i {
                top: 13px;
                right: 14px;
            }

            /* posisi control leaflet */
            .leaflet-top.leaflet-left,
            .leaflet-top.leaflet-right {
                margin-top: 75px;
            }

            /* layer control */
            .leaflet-control-layers {
                font-size: 12px;
                max-width: 190px;
            }

            /* fullscreen */
            .leaflet-control-custom {
                width: 34px;
                height: 34px;
                font-size: 17px;
            }

            /* popup */
            .popup-img {
                height: 130px;
            }

            .popup-content h5 {
                font-size: 15px;
            }

            .popup-content p {
                font-size: 13px;
            }

            .btn-go {
                font-size: 13px;
                padding: 8px;
            }

        }

        /* =========================
           RESPONSIVE TABLET 768px
        ========================= */
        @media (min-width: 577px) and (max-width: 768px) {

            .map-wrapper {
                margin-top: 6.5rem;
                padding: 0 20px;
            }

            #map {
                width: 100%;
                height: 78vh;
                border-radius: 16px;
            }

            .map-search {
                width: 360px;
                top: 18px;
            }

            .map-search input {
                font-size: 14px;
            }

            .map-search i {
                top: 13px;
            }

            /* posisi control */
            .leaflet-top.leaflet-left,
            .leaflet-top.leaflet-right {
                margin-top: 70px;
            }

            /* layer */
            .leaflet-control-layers {
                font-size: 12px;
                max-width: 200px;
            }

            /* fullscreen */
            .leaflet-control-custom {
                width: 35px;
                height: 35px;
                font-size: 17px;
            }

            /* popup */
            .popup-img {
                height: 140px;
            }

            .popup-content h5 {
                font-size: 15px;
            }

            .popup-content p {
                font-size: 13px;
            }

        }
    </style>

    <script>
        document.addEventListener("DOMContentLoaded", () => {

            // =========================
            // MAP
            // =========================
            const map = L.map('map')
                .setView([1.44059, 125.12824], 13);

            // =========================
            // BASEMAP
            // =========================
            const osm = L.tileLayer(
                'https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }
            ).addTo(map);

            const satellite = L.tileLayer(
                'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'
            );

            // =========================
            // FULLSCREEN BUTTON
            // =========================
            const fullscreenBtn = L.control({
                position: 'topleft'
            });

            fullscreenBtn.onAdd = function (map) {

                const div = L.DomUtil.create(
                    'div',
                    'leaflet-control-custom'
                );

                div.innerHTML =
                    '<i class="fa-solid fa-expand"></i>';

                div.title = "Fullscreen";

                div.onclick = function () {

                    if (!document.fullscreenElement) {

                        map._container.requestFullscreen();

                    } else {

                        document.exitFullscreen();

                    }

                };

                return div;
            };

            fullscreenBtn.addTo(map);

            // =========================
            // DATA
            // =========================
            const destinations = @json($destinations);

            const categoryLayers = {};

            const allMarkers = [];

            // =========================
            // ICONS
            // =========================
            const icons = {

                bahari: L.icon({
                    iconUrl: "{{ asset('img/icon/bahari.png') }}",
                    iconSize: [40, 40],
                    iconAnchor: [20, 40]
                }),

                alam: L.icon({
                    iconUrl: "{{ asset('img/icon/alam.png') }}",
                    iconSize: [40, 40],
                    iconAnchor: [20, 40]
                }),

                budaya: L.icon({
                    iconUrl: "{{ asset('img/icon/budaya.png') }}",
                    iconSize: [40, 40],
                    iconAnchor: [20, 40]
                }),

                kuliner: L.icon({
                    iconUrl: "{{ asset('img/icon/kuliner.png') }}",
                    iconSize: [40, 40],
                    iconAnchor: [20, 40]
                }),

                default: L.icon({
                    iconUrl: "{{ asset('img/icon/default.png') }}",
                    iconSize: [40, 40],
                    iconAnchor: [20, 40]
                })

            };

            // =========================
            // LOOP DESTINATION
            // =========================
            destinations.forEach(dest => {

                if (!dest.latitude || !dest.longitude)
                    return;

                let category =
                    (dest.category || 'lainnya')
                        .toLowerCase();

                let iconType =
                    icons[category] || icons.default;

                if (!categoryLayers[category]) {

                    categoryLayers[category] =
                        L.layerGroup();

                }

                let image =
                    dest.image_url ||
                    '/img/default.jpg';

                let marker = L.marker(
                    [dest.latitude, dest.longitude], {
                    icon: iconType
                }
                )
                    .bindPopup(
                        createPopup(dest, image), {
                        maxWidth: 300,
                        className: 'popup-modern'
                    }
                    );

                marker.destinationData = dest;

                allMarkers.push(marker);

                marker.addTo(categoryLayers[category]);

            });

            // =========================
            // OVERLAY CATEGORY
            // =========================
            const overlayMaps = {};

            Object.keys(categoryLayers).forEach(cat => {

                let label =
                    cat.charAt(0).toUpperCase() +
                    cat.slice(1);

                overlayMaps[`📍 ${label}`] =
                    categoryLayers[cat];

                categoryLayers[cat].addTo(map);

            });

            // =========================
            // LAYER CONTROL
            // =========================
            L.control.layers(

                {
                    "🗺️ Peta Standar": osm,
                    "🌎 Peta Satelit": satellite
                },

                overlayMaps,

                {
                    collapsed: false
                }

            ).addTo(map);

            // =========================
            // SEARCH
            // =========================
            document.getElementById(
                'mapSearchInput'
            ).addEventListener('keyup', function () {

                const keyword =
                    this.value.toLowerCase().trim();

                if (keyword.length < 2)
                    return;

                let found = false;

                allMarkers.forEach(marker => {

                    if (
                        marker.destinationData.name
                            .toLowerCase()
                            .includes(keyword) &&
                        !found
                    ) {

                        map.flyTo(
                            marker.getLatLng(),
                            16
                        );

                        marker.openPopup();

                        found = true;
                    }

                });

            });

            // =========================
            // GPS USER
            // =========================
            if (navigator.geolocation) {

                navigator.geolocation.getCurrentPosition(

                    function (position) {

                        let userLat =
                            position.coords.latitude;

                        let userLng =
                            position.coords.longitude;

                        // USER ICON
                        let userIcon = L.icon({

                            iconUrl: 'https://cdn-icons-png.flaticon.com/512/64/64113.png',

                            iconSize: [35, 35],

                            iconAnchor: [17, 35]

                        });

                        // =========================
                        // HAVERSINE
                        // =========================
                        let nearest = destinations

                            .filter(d =>
                                d.latitude &&
                                d.longitude
                            )

                            .map(d => {

                                let distance =
                                    haversine(
                                        userLat,
                                        userLng,
                                        d.latitude,
                                        d.longitude
                                    );

                                let estimatedTime =
                                    Math.ceil((distance / 40) * 60);

                                return {
                                    ...d,
                                    distance,
                                    estimatedTime
                                };

                            })

                            .sort(
                                (a, b) =>
                                    a.distance - b.distance
                            )

                            .slice(0, 3);

                        // =========================
                        // POPUP USER
                        // =========================
                        let userPopup = `

                                                <div style="font-family:sans-serif">

                                                    <h6>📍 Lokasi Saya</h6>

                                                    <small>
                                                        Rekomendasi wisata terdekat:
                                                    </small>

                                                    ${nearest.map(d => `

                                                        <div style="
                                                            display:flex;
                                                            gap:8px;
                                                            margin-top:8px;
                                                            border-bottom:1px solid #eee;
                                                            padding-bottom:6px;
                                                        ">

                                                            <img
                                                                src="${d.image_url}"
                                                                style="
                                                                    width:55px;
                                                                    height:45px;
                                                                    object-fit:cover;
                                                                    border-radius:6px;
                                                                "
                                                            >

                                                            <div>

                                                                <strong style="
                                                                    font-size:13px;
                                                                ">
                                                                    ${d.name}
                                                                </strong>

                                                                <br>

                                                                <span style="
                                                                    font-size:11px;
                                                                    color:#666;
                                                                ">
                                                                    📏
                                                                    ${d.distance.toFixed(2)} km
                                                                </span>

                                                                <br>

                                                                <span style="
                                                                    font-size:11px;
                                                                    color:#666;
                                                                ">
                                                                    ⏱️ ${d.estimatedTime} menit

                                                                <br>

                                                                <button
                                                                    onclick="getRoute('${d.id}')"
                                                                    style="
                                                                        margin-top:4px;
                                                                        border:none;
                                                                        background:#3b82f6;
                                                                        color:white;
                                                                        padding:3px 8px;
                                                                        border-radius:5px;
                                                                        font-size:11px;
                                                                        cursor:pointer;
                                                                    "
                                                                >
                                                                    Go
                                                                </button>

                                                            </div>

                                                        </div>

                                                    `).join('')}

                                                </div>
                                            `;

                        // =========================
                        // MARKER USER
                        // =========================
                        L.marker(
                            [userLat, userLng], {
                            icon: userIcon
                        }
                        )
                            .addTo(map)
                            .bindPopup(userPopup)
                            .openPopup();

                        // =========================
                        // CIRCLE GPS
                        // =========================
                        L.circle([userLat, userLng], {

                            radius: position.coords.accuracy,

                            color: '#3b82f6',

                            fillColor: '#3b82f6',

                            fillOpacity: 0.2

                        }).addTo(map);

                    },

                    function (error) {

                        console.log(error);

                        alert(
                            "Tidak dapat mengambil lokasi Anda."
                        );

                    }

                );

            }

        });

        // =========================
        // POPUP DESTINATION
        // =========================
        function createPopup(dest, image) {

            return `

                                    <div>

                                        <img
                                            src="${image}"
                                            class="popup-img"
                                        >

                                        <div class="popup-content">

                                            <span class="
                                                badge-category
                                                ${getCategoryClass(dest.category)}
                                            ">
                                                ${getCategoryIcon(dest.category)}
                                                ${dest.category}
                                            </span>

                                            <h5>${dest.name}</h5>

                                            <p>
                                                ${dest.description
                    ? dest.description
                        .substring(0, 80)
                    + '...'
                    : '-'
                }
                                            </p>

                                            <div class="popup-info">

                                                <div>
                                                    📍
                                                    ${dest.kelurahan }
                                                </div>

                                                <div>
                                                    🕒
                                                    ${dest.opening_hours}
                                                </div>

                                                <div>
                                                    💰
                                                    ${dest.price ?? 'Gratis'}
                                                </div>

                                            </div>

                                            <button
                                                onclick="getRoute('${dest.id}')"
                                                class="btn-go"
                                            >
                                                🚀 Go ke Lokasi
                                            </button>

                                        </div>

                                    </div>

                                `;
        }

        // =========================
        // CATEGORY CLASS
        // =========================
        function getCategoryClass(category) {

            return 'badge-' + (
                category ?
                    category.toLowerCase() :
                    'default'
            );

        }

        // =========================
        // CATEGORY ICON
        // =========================
        function getCategoryIcon(category) {

            switch (
            (category || '').toLowerCase()
            ) {

                case 'alam':
                    return '🌿';

                case 'budaya':
                    return '🏛️';

                case 'bahari':
                    return '🌊';

                case 'kuliner':
                    return '🍜';

                default:
                    return '📍';

            }

        }

        // =========================
        // HAVERSINE FORMULA
        // =========================
        function haversine(
            lat1,
            lon1,
            lat2,
            lon2
        ) {

            const R = 6371;

            const dLat =
                (lat2 - lat1) * Math.PI / 180;

            const dLon =
                (lon2 - lon1) * Math.PI / 180;

            const a =

                Math.sin(dLat / 2) *
                Math.sin(dLat / 2) +

                Math.cos(lat1 * Math.PI / 180) *

                Math.cos(lat2 * Math.PI / 180) *

                Math.sin(dLon / 2) *

                Math.sin(dLon / 2);

            const c =

                2 * Math.atan2(
                    Math.sqrt(a),
                    Math.sqrt(1 - a)
                );

            return R * c;

        }

        // =========================
        // ROUTE
        // =========================
        function getRoute(id) {

            window.location.href =
                `/rute/${id}`;

        }
    </script>

@endpush