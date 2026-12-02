const mapToggle = document.getElementById("map-toggle");
const mapContainer = document.getElementById("map-container");
const resultsLayout = document.getElementById("results-layout");

const locationButton = document.getElementById("location-button");
const locationStatus = document.getElementById("location-status");

const mapMessage = document.getElementById("map-message");
const coordinateDisplay = document.getElementById("coordinate-display");

let userPosition = null;
let userMarker = null;
let accuracyCircle = null;
let jobMarkers = [];

const map = L.map("career-map").setView([-2.5, 118], 5);

L.tileLayer(
    "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
    {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }
).addTo(map);

mapToggle.addEventListener("click", function () {
    mapContainer.classList.toggle("hidden");

    const hidden = mapContainer.classList.contains("hidden");

    mapToggle.textContent = hidden
        ? "Tampilkan Peta"
        : "Sembunyikan Peta";

    resultsLayout.classList.toggle("list-only", hidden);

    if (!hidden) {
        setTimeout(function () {
            map.invalidateSize();
        }, 150);
    }
});

function distanceKm(a, b) {
    const rad = value => value * Math.PI / 180;

    const dLat = rad(b.lat - a.lat);
    const dLng = rad(b.lng - a.lng);

    const h =
        Math.sin(dLat / 2) ** 2 +
        Math.cos(rad(a.lat)) *
        Math.cos(rad(b.lat)) *
        Math.sin(dLng / 2) ** 2;

    return 6371 * 2 * Math.atan2(
        Math.sqrt(h),
        Math.sqrt(1 - h)
    );
}

function clearJobMarkers() {
    jobMarkers.forEach(function (marker) {
        map.removeLayer(marker);
    });

    jobMarkers = [];
}

function showJobsNearUser() {
    if (!userPosition) {
        return;
    }

    const activeRadius = document.querySelector(
        ".distance-button.active"
    );

    const radius = activeRadius
        ? parseFloat(activeRadius.textContent)
        : 10;

    const list = document.querySelector(".job-list");

    const cards = Array.from(
        list.querySelectorAll(".job-item")
    );

    const results = [];

    let missingCoordinates = 0;

    clearJobMarkers();

    cards.forEach(function (card) {
        const lat = parseFloat(card.dataset.lat);
        const lng = parseFloat(card.dataset.lng);

        if (
            !Number.isFinite(lat) ||
            !Number.isFinite(lng)
        ) {
            card.style.display = "none";
            missingCoordinates++;
            return;
        }

        const distance = distanceKm(
            userPosition,
            {
                lat: lat,
                lng: lng
            }
        );

        card.dataset.distance = String(distance);

        const label = card.querySelector(".distance-result");

        if (label) {
            label.textContent =
                distance.toFixed(2) + " km dari lokasimu";
        }

        card.style.display = distance <= radius
            ? ""
            : "none";

        if (distance <= radius) {
            results.push({
                card: card,
                distance: distance,
                lat: lat,
                lng: lng
            });

            const marker = L.marker([lat, lng]).addTo(map);

            const title =
                card.querySelector("h3")?.textContent || "Lowongan";

            const company =
                card.querySelector(".job-detail p")?.textContent || "";

            marker.bindPopup(
                "<strong>" +
                escapeHtml(title) +
                "</strong><br>" +
                escapeHtml(company) +
                "<br>" +
                distance.toFixed(2) +
                " km"
            );

            jobMarkers.push(marker);
        }
    });

    results.sort(function (a, b) {
        return a.distance - b.distance;
    });

    results.forEach(function (item) {
        list.appendChild(item.card);
    });

    const countText = document.querySelector(".nearby-header p");

    if (countText) {
        countText.textContent =
            results.length +
            " lowongan ditemukan dalam radius " +
            radius +
            " km" +
            (
                missingCoordinates
                    ? " • " + missingCoordinates +
                      " lowongan belum memiliki koordinat"
                    : ""
            );
    }

    mapMessage.textContent = results.length
        ? results.length +
          " lowongan ditemukan. Pin perusahaan ditampilkan pada peta."
        : "Belum ada lowongan berkoordinat dalam radius " +
          radius +
          " km. Pastikan latitude dan longitude lowongan sudah diisi.";
}

function escapeHtml(value) {
    return String(value).replace(
        /[&<>"']/g,
        function (char) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            }[char];
        }
    );
}

locationButton.addEventListener("click", function () {
    if (!navigator.geolocation) {
        locationStatus.textContent =
            "Browser tidak mendukung fitur lokasi.";
        return;
    }

    if (!window.isSecureContext) {
        locationStatus.textContent =
            "Akses lokasi memerlukan HTTPS atau localhost. Buka melalui http://localhost/CareerMap/.";
        return;
    }

    locationButton.disabled = true;
    locationButton.textContent = "Meminta izin lokasi...";

    locationStatus.textContent =
        "Pilih Izinkan pada dialog browser jika diminta.";

    navigator.geolocation.getCurrentPosition(
        function (position) {
            userPosition = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            locationStatus.textContent =
                "Lokasi berhasil ditemukan.";

            coordinateDisplay.textContent =
                "Latitude: " +
                userPosition.lat.toFixed(6) +
                " | Longitude: " +
                userPosition.lng.toFixed(6) +
                " | Akurasi: ±" +
                Math.round(position.coords.accuracy) +
                " m";

            locationButton.disabled = false;
            locationButton.textContent = "Lokasi Ditemukan";

            if (userMarker) {
                map.removeLayer(userMarker);
            }

            if (accuracyCircle) {
                map.removeLayer(accuracyCircle);
            }

            userMarker = L.marker([
                userPosition.lat,
                userPosition.lng
            ])
                .addTo(map)
                .bindPopup("<strong>Lokasi kamu</strong>")
                .openPopup();

            accuracyCircle = L.circle(
                [
                    userPosition.lat,
                    userPosition.lng
                ],
                {
                    radius: position.coords.accuracy,
                    color: "#2878d0",
                    fillOpacity: 0.10
                }
            ).addTo(map);

            map.setView(
                [
                    userPosition.lat,
                    userPosition.lng
                ],
                13
            );

            showJobsNearUser();
        },

        function (error) {
            const messages = {
                1: "Izin lokasi ditolak. Klik ikon pengaturan di samping alamat website, buka Setelan situs, lalu ubah Lokasi menjadi Izinkan atau Tanyakan.",
                2: "Lokasi perangkat tidak tersedia. Periksa layanan lokasi Windows/perangkat.",
                3: "Permintaan lokasi terlalu lama. Tekan Coba Lagi."
            };

            locationStatus.textContent =
                messages[error.code] ||
                "Gagal mendapatkan lokasi perangkat.";

            locationButton.disabled = false;
            locationButton.textContent = "Coba Lagi";
        },

        {
            enableHighAccuracy: true,
            timeout: 20000,
            maximumAge: 0
        }
    );
});

document.querySelectorAll(".distance-button").forEach(
    function (link) {
        link.addEventListener("click", function (event) {
            if (!userPosition) {
                return;
            }

            event.preventDefault();

            document.querySelectorAll(".distance-button").forEach(
                function (item) {
                    item.classList.remove("active");
                }
            );

            this.classList.add("active");

            showJobsNearUser();
        });
    }
);