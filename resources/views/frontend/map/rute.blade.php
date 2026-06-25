@extends('layouts.frontend')

@section('content')

    <div class="maps">
        <a href="{{ route('frontend.map.index') }}" class="btn btn-outline-primary rounded-pill px-4">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Peta Wisata
        </a>
    </div>

    <div class="map-wrapper">
        <div id="map"></div>
    </div>

    @push('scripts')

        <style>
            .maps {
                margin-top: 7rem;
            }

            .map-wrapper {
                display: flex;
                justify-content: center;
                margin-top: 4rem;
            }

            #map {
                height: 500px;
                width: 75%;
                border-radius: 12px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
            }

            .popup-btn {
                padding: 10px 14px;
                font-size: 14px;
                font-weight: 600;
                border-radius: 6px;
                cursor: pointer;
                border: 2px solid #3b82f6;
                background: #3b82f6;
                color: #fff;
                transition: .3s;
            }

            .popup-btn:hover {
                background: transparent;
                color: #3b82f6;
            }

            .leaflet-control-custom {
                background: white;
                border-radius: 4px;
                cursor: pointer;
                height: 34px;
                width: 34px;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 2px solid rgba(0, 0, 0, .2);
                font-size: 18px;
            }

            .leaflet-control-custom:hover {
                background: #f3f4f6;
            }

            .popup-modern .leaflet-popup-content-wrapper {
                border-radius: 16px;
                padding: 0;
                overflow: hidden;
            }

            .popup-img {
                width: 100%;
                height: 140px;
                object-fit: cover;
            }

            .popup-content {
                padding: 12px;
            }

            .popup-content h5 {
                margin: 6px 0;
                font-size: 15px;
                font-weight: 600;
            }

            .popup-content p {
                font-size: 13px;
                color: #444;
            }

            .badge-category {
                display: inline-block;
                padding: 4px 8px;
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

            .badge-default {
                background: #6b7280;
            }
        </style>

        <script>
            document.addEventListener("DOMContentLoaded", function () {

                // =========================
                // MAP
                // =========================

                let map = L.map('map', {
                    zoomControl: true
                }).setView([1.44059, 125.12824], 13);

                L.tileLayer(
                    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                    {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }
                ).addTo(map);

                // =========================
                // ICON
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
                // FULLSCREEN BUTTON
                // =========================

                const fullscreenBtn = L.control({
                    position: 'topleft'
                });

                fullscreenBtn.onAdd = function () {

                    const div = L.DomUtil.create(
                        'div',
                        'leaflet-control-custom'
                    );

                    div.innerHTML =
                        '<i class="fa-solid fa-expand"></i>';

                    div.onclick = function () {

                        if (!document.fullscreenElement) {
                            map.getContainer().requestFullscreen();
                        } else {
                            document.exitFullscreen();
                        }

                    };

                    return div;
                };

                fullscreenBtn.addTo(map);

                // =========================
                // DATA DESTINASI
                // =========================

                const destination = {
                    id: "{{ $destination->id }}",
                    name: "{{ $destination->name }}",
                    latitude: {{ $destination->latitude }},
                    longitude: {{ $destination->longitude }},
                    category: "{{ $destination->category }}",
                    description: "{{ $destination->description }}",
                    image_url: "{{ asset($destination->image) }}"
                };

                // =========================
                // HELPER
                // =========================

                function getCategoryClass(category) {

                    switch (category.toLowerCase()) {

                        case 'alam':
                            return 'badge-alam';

                        case 'budaya':
                            return 'badge-budaya';

                        case 'bahari':
                            return 'badge-bahari';

                        default:
                            return 'badge-default';
                    }
                }

                function getCategoryIcon(category) {

                    switch (category.toLowerCase()) {

                        case 'alam':
                            return '🌿';

                        case 'budaya':
                            return '🏛️';

                        case 'bahari':
                            return '🌊';

                        default:
                            return '📍';
                    }
                }

                // =========================
                // GEOLOCATION
                // =========================

                if (navigator.geolocation) {

                    navigator.geolocation.getCurrentPosition(

                        function (position) {

                            const userLat =
                                position.coords.latitude;

                            const userLng =
                                position.coords.longitude;

                            const iconType =
                                icons[destination.category.toLowerCase()]
                                || icons.default;

                            // =========================
                            // USER MARKER
                            // =========================

                            let userMarker = L.marker([
                                userLat,
                                userLng
                            ])
                                .addTo(map)
                                .bindPopup(`
                                    <b>📍 Lokasi Saya</b><br>
                                    Sedang menghitung rute...
                                `)
                                .openPopup();

                            // =========================
                            // DESTINATION MARKER
                            // =========================

                            let destinationMarker = L.marker(
                                [
                                    destination.latitude,
                                    destination.longitude
                                ],
                                {
                                    icon: iconType
                                }
                            ).addTo(map);

                            destinationMarker.bindPopup(`
                                    <div class="popup-modern">

                                        <img
                                            src="${destination.image_url}"
                                            class="popup-img"
                                        >

                                        <div class="popup-content">

                                            <span class="badge-category ${getCategoryClass(destination.category)}">
                                                ${getCategoryIcon(destination.category)}
                                                ${destination.category}
                                            </span>

                                            <h5>
                                                ${destination.name}
                                            </h5>

                                            <p>
                                                ${destination.description ?? ''}
                                            </p>

                                            <div>
                                                📏 Menghitung jarak...
                                            </div>

                                            <div>
                                                ⏱️ Menghitung estimasi...
                                            </div>

                                        </div>

                                    </div>
                                `);

                            // =========================
                            // ROUTING
                            // =========================

                            let routingControl =
                                L.Routing.control({

                                    waypoints: [

                                        L.latLng(
                                            userLat,
                                            userLng
                                        ),

                                        L.latLng(
                                            destination.latitude,
                                            destination.longitude
                                        )

                                    ],

                                    routeWhileDragging: false,
                                    addWaypoints: false,
                                    draggableWaypoints: false,

                                    show: true,

                                    lineOptions: {
                                        styles: [{
                                            color: '#3b82f6',
                                            weight: 5
                                        }]
                                    },

                                    createMarker: function () {
                                        return null;
                                    }

                                }).addTo(map);

                            // =========================
                            // HASIL ROUTE
                            // =========================

                            routingControl.on(
                                'routesfound',
                                function (e) {

                                    let route =
                                        e.routes[0];

                                    let distance =
                                        (
                                            route.summary.totalDistance
                                            / 1000
                                        ).toFixed(2);

                                    let minutes =
                                        Math.round(
                                            route.summary.totalTime
                                            / 60
                                        );

                                    let hours =
                                        Math.floor(
                                            minutes / 60
                                        );

                                    let remainingMinutes =
                                        minutes % 60;

                                    let etaText;

                                    if (hours > 0) {

                                        etaText =
                                            remainingMinutes > 0
                                                ? `${hours} jam ${remainingMinutes} menit`
                                                : `${hours} jam`;

                                    } else {

                                        etaText =
                                            `${minutes} menit`;

                                    }

                                    // =====================
                                    // POPUP USER
                                    // =====================

                                    userMarker.setPopupContent(`
                                            <div>

                                                <h6>
                                                    📍 Lokasi Saya
                                                </h6>

                                                <hr>

                                                <div>
                                                    🎯 <b>Tujuan:</b><br>
                                                    ${destination.name}
                                                </div>

                                                <br>

                                                <div>
                                                    📏 <b>Jarak:</b>
                                                    ${distance} km
                                                </div>

                                                <div>
                                                    ⏱️ <b>Estimasi Tiba:</b>
                                                    ${etaText}
                                                </div>

                                            </div>
                                        `);

                                    // =====================
                                    // POPUP DESTINASI
                                    // =====================

                                    destinationMarker.setPopupContent(`
                                            <div class="popup-modern">

                                                <img
                                                    src="${destination.image_url}"
                                                    class="popup-img"
                                                >

                                                <div class="popup-content">

                                                    <span class="badge-category ${getCategoryClass(destination.category)}">
                                                        ${getCategoryIcon(destination.category)}
                                                        ${destination.category}
                                                    </span>

                                                    <h5>
                                                        ${destination.name}
                                                    </h5>

                                                    <hr>

                                                    <div>
                                                        📏 <b>Jarak:</b>
                                                        ${distance} km
                                                    </div>

                                                    <div>
                                                        ⏱️ <b>Estimasi:</b>
                                                        ${etaText}
                                                    </div>

                                                    <br>

                                                    <button
                                                        onclick="showDetail(${destination.id})"
                                                        class="popup-btn"
                                                    >
                                                        📍 Lihat Detail
                                                    </button>

                                                </div>

                                            </div>
                                        `);

                                }
                            );

                        },

                        function () {

                            alert(
                                "Tidak dapat mengambil lokasi Anda. Aktifkan GPS untuk melihat rute."
                            );

                        }

                    );

                } else {

                    alert(
                        "Browser Anda tidak mendukung geolokasi."
                    );

                }

            });

            function showDetail(id) {
                window.location.href = `/Peta/${id}`;
            }
        </script>

    @endpush
@endsection