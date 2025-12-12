let map,
    medanPolygon = null,
    markerLayer,
    markerSource;
const defaultLat = 3.545099;
const defaultLng = 98.64672;

function toggleMap() {
    const box = document.getElementById("mapContainer");
    box.style.display = box.style.display === "none" ? "block" : "none";

    setTimeout(() => {
        map.updateSize();
    }, 200);
}

// =======================
// REVERSE GEOCODING
// =======================
async function getAddress(lat, lon) {
    const res = await fetch(
        `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`
    );
    const json = await res.json();
    return json.display_name || "Alamat tidak ditemukan";
}

// =======================
// CHECK DALAM POLYGON
// =======================
function pointInPolygon(lat, lon) {
    if (!medanPolygon) return true; // sementara izinkan sampai polygon loaded
    const point = ol.proj.fromLonLat([lon, lat]);
    return medanPolygon.intersectsCoordinate(point);
}

document.addEventListener("DOMContentLoaded", () => {
    markerSource = new ol.source.Vector();
    markerLayer = new ol.layer.Vector({
        source: markerSource,
    });

    map = new ol.Map({
        target: "map",
        layers: [
            new ol.layer.Tile({
                source: new ol.source.OSM(),
            }),
            markerLayer,
        ],
        view: new ol.View({
            center: ol.proj.fromLonLat([defaultLng, defaultLat]),
            zoom: 13,
        }),
    });

    // =======================
    // LOAD GEOJSON BATAS MEDAN
    // =======================
    fetch("{{ asset('assets/js/medan.geojson') }}")
        .then((res) => res.json())
        .then((geojson) => {
            const vectorSource = new ol.source.Vector({
                features: new ol.format.GeoJSON().readFeatures(geojson, {
                    featureProjection: "EPSG:3857",
                }),
            });

            medanPolygon = vectorSource.getFeatures()[0].getGeometry();

            const vectorLayer = new ol.layer.Vector({
                source: vectorSource,
                style: new ol.style.Style({
                    stroke: new ol.style.Stroke({
                        color: "blue",
                        width: 2,
                    }),
                    fill: new ol.style.Fill({
                        color: "rgba(0,123,255,0.2)",
                    }),
                }),
            });

            map.addLayer(vectorLayer);
        });

    // =======================
    // DEFAULT MARKER
    // =======================
    const defaultMarker = new ol.Feature({
        geometry: new ol.geom.Point(
            ol.proj.fromLonLat([defaultLng, defaultLat])
        ),
    });

    defaultMarker.setStyle(
        new ol.style.Style({
            image: new ol.style.Icon({
                src: "https://cdn-icons-png.flaticon.com/512/684/684908.png",
                scale: 0.07,
            }),
        })
    );

    markerSource.addFeature(defaultMarker);

    // =======================
    // CLICK MAP
    // =======================
    map.on("click", async function (evt) {
        const [lon, lat] = ol.proj.toLonLat(evt.coordinate);

        if (!pointInPolygon(lat, lon)) {
            alert("Lokasi berada di luar Kota Medan!");
            return;
        }

        markerSource.clear();

        const newMarker = new ol.Feature({
            geometry: new ol.geom.Point(ol.proj.fromLonLat([lon, lat])),
        });

        newMarker.setStyle(
            new ol.style.Style({
                image: new ol.style.Icon({
                    src: "https://cdn-icons-png.flaticon.com/512/684/684908.png",
                    scale: 0.07,
                }),
            })
        );

        markerSource.addFeature(newMarker);

        const address = await getAddress(lat, lon);
        document.getElementById("delivery_address").value = address;
        document.getElementById("latitude").value = lat;
        document.getElementById("longitude").value = lon;

        // 🔥 Tambahkan ini
        window.calculateShipping();

        toggleMap();
    });
});

// =======================
// AUTOCOMPLETE SEARCH
// =======================
let typingTimer;
const input = document.getElementById("delivery_address");
const listBox = document.getElementById("autocomplete-list");

input.addEventListener("input", function () {
    const query = this.value.trim();
    clearTimeout(typingTimer);

    if (query.length < 3) {
        listBox.style.display = "none";
        return;
    }

    typingTimer = setTimeout(() => searchAddress(query), 400);
});

async function searchAddress(query) {
    const url = `https://nominatim.openstreetmap.org/search?format=json&q=${query}&addressdetails=1&limit=8&countrycodes=id`;

    const res = await fetch(url);
    const data = await res.json();

    listBox.innerHTML = "";
    if (data.length === 0) {
        listBox.style.display = "none";
        return;
    }

    listBox.style.display = "block";

    data.forEach((item) => {
        const fullAddr = item.display_name;
        const lat = parseFloat(item.lat);
        const lon = parseFloat(item.lon);

        if (medanPolygon && !pointInPolygon(lat, lon)) return;

        const div = document.createElement("button");
        div.className = "list-group-item list-group-item-action";
        div.textContent = fullAddr;

        div.onclick = () => {
            input.value = fullAddr;
            listBox.style.display = "none";
            moveMarker(lat, lon);
        };

        listBox.appendChild(div);
    });
}

// =======================
// Pindahkan marker setelah autocomplete
// =======================
function moveMarker(lat, lon) {
    markerSource.clear();

    const newMarker = new ol.Feature({
        geometry: new ol.geom.Point(ol.proj.fromLonLat([lon, lat])),
    });

    newMarker.setStyle(
        new ol.style.Style({
            image: new ol.style.Icon({
                src: "https://cdn-icons-png.flaticon.com/512/684/684908.png",
                scale: 0.07,
            }),
        })
    );

    markerSource.addFeature(newMarker);

    map.getView().animate({
        center: ol.proj.fromLonLat([lon, lat]),
        zoom: 16,
        duration: 500,
    });

    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lon;

    // 🔥 Tambahkan ini
    window.calculateShipping();
}

// untuk klaim voucher
document.getElementById("applyVoucher").addEventListener("click", function () {
    let code = document.getElementById("voucher").value.trim();
    if (code === "") {
        alert("Masukkan kode voucher terlebih dahulu");
        return;
    }

    fetch("/api/check-voucher?code=" + code)
        .then((res) => res.json())
        .then((data) => {
            document.getElementById("voucherMessage").classList.add("d-none");
            document.getElementById("voucherSuccess").classList.add("d-none");

            if (data.status === "error") {
                document.getElementById("voucherMessage").innerText =
                    data.message;
                document
                    .getElementById("voucherMessage")
                    .classList.remove("d-none");
                return;
            }

            // Voucher valid
            document.getElementById("voucher_hidden").value = code;
            document.getElementById("voucherSuccess").innerText =
                "Voucher berhasil digunakan! Diskon: Rp " + data.discount;
            document
                .getElementById("voucherSuccess")
                .classList.remove("d-none");

            // Update tampilan total harga
            document.getElementById("totalHarga").innerText =
                "Rp " + data.final_total;
        })
        .catch((err) => console.error(err));
});
