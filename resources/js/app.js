import "./bootstrap";

import "bootstrap";

// 1️⃣ Import Leaflet
import L from "leaflet";
import "leaflet/dist/leaflet.css";

// 2️⃣ Buat global sebelum import Routing Machine
window.L = L;

// 3️⃣ Routing Machine
import "leaflet-routing-machine";
import "leaflet-routing-machine/dist/leaflet-routing-machine.css";

// 4️⃣ Fix icon hilang (karena Vite tidak otomatis resolve path image)
import markerIcon2x from "leaflet/dist/images/marker-icon-2x.png";
import markerIcon from "leaflet/dist/images/marker-icon.png";
import markerShadow from "leaflet/dist/images/marker-shadow.png";

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});
