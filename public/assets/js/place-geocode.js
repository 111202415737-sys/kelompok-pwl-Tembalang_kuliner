/**
 * Shared location-picker for the tempat-kuliner forms (contributor & admin,
 * create & edit). Draws a Leaflet map with a draggable marker and wires an
 * "auto-locate" button to /places/geocode (OpenStreetMap Nominatim), which
 * fills in lat/lng plus kecamatan/kota/provinsi/kode_pos/negara.
 *
 * @param {object} config
 * @param {string} config.mapId
 * @param {number} config.lat
 * @param {number} config.lng
 * @param {string} config.latId
 * @param {string} config.lngId
 * @param {string} [config.addressId]
 * @param {string} [config.geocodeBtnId]
 * @param {string} [config.statusId]
 * @param {string} [config.kecamatanId]
 * @param {string} [config.kotaId]
 * @param {string} [config.provinsiId]
 * @param {string} [config.kodePosId]
 * @param {string} [config.negaraId]
 */
function initPlaceLocationPicker(config) {
    const map = L.map(config.mapId).setView([config.lat, config.lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const marker = L.marker([config.lat, config.lng], { draggable: true }).addTo(map);

    const latInput = document.getElementById(config.latId);
    const lngInput = document.getElementById(config.lngId);

    function setPosition(lat, lng, recenter) {
        marker.setLatLng([lat, lng]);
        latInput.value = lat.toFixed(7);
        lngInput.value = lng.toFixed(7);
        if (recenter) {
            map.panTo([lat, lng]);
        }
    }

    marker.on('dragend', function () {
        const p = marker.getLatLng();
        latInput.value = p.lat.toFixed(7);
        lngInput.value = p.lng.toFixed(7);
    });

    map.on('click', function (e) {
        setPosition(e.latlng.lat, e.latlng.lng, false);
    });

    function syncFromInputs() {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        if (!isNaN(lat) && !isNaN(lng)) {
            marker.setLatLng([lat, lng]);
            map.panTo([lat, lng]);
        }
    }
    latInput.addEventListener('input', syncFromInputs);
    lngInput.addEventListener('input', syncFromInputs);

    const geocodeBtn = config.geocodeBtnId ? document.getElementById(config.geocodeBtnId) : null;
    const addressInput = config.addressId ? document.getElementById(config.addressId) : null;
    const statusEl = config.statusId ? document.getElementById(config.statusId) : null;

    if (geocodeBtn && addressInput) {
        geocodeBtn.addEventListener('click', async function () {
            const address = addressInput.value.trim();
            if (!address) {
                if (statusEl) statusEl.innerHTML = '<span class="text-danger">Isi alamat dahulu.</span>';
                return;
            }

            const originalLabel = geocodeBtn.innerHTML;
            geocodeBtn.disabled = true;
            geocodeBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mencari...';
            if (statusEl) statusEl.innerHTML = '';

            try {
                const res = await fetch('/places/geocode?address=' + encodeURIComponent(address));
                const data = await res.json();

                if (data.status === 'success') {
                    const lat = parseFloat(data.lat);
                    const lng = parseFloat(data.lon);
                    setPosition(lat, lng, true);
                    map.setView([lat, lng], 17);

                    ['kecamatan', 'kota', 'provinsi', 'kode_pos', 'negara'].forEach(function (key) {
                        const fieldId = config[key + 'Id'];
                        const el = fieldId ? document.getElementById(fieldId) : null;
                        if (el && data[key]) {
                            el.value = data[key];
                        }
                    });

                    if (statusEl) {
                        statusEl.innerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Ditemukan: '
                            + (data.display_name ?? (lat + ', ' + lng)) + '</span>';
                    }
                } else if (statusEl) {
                    statusEl.innerHTML = '<span class="text-danger">' + (data.message ?? 'Lokasi tidak ditemukan.') + '</span>';
                }
            } catch (e) {
                if (statusEl) statusEl.innerHTML = '<span class="text-danger">Gagal menghubungi layanan geocoding.</span>';
            } finally {
                geocodeBtn.disabled = false;
                geocodeBtn.innerHTML = originalLabel;
            }
        });
    }

    return { map: map, marker: marker, setPosition: setPosition };
}
