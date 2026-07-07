<?= $this->extend('layout/user_layout') ?>

<?= $this->section('content') ?>

<!-- Leaflet CSS (Gratis & Stabil) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<style>
    .section-card { background: white; border-radius: 20px; padding: 2.5rem; margin-bottom: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
    .form-label { font-weight: 700; color: #475569; margin-bottom: 0.5rem; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
    .form-control, .form-select { border-radius: 12px; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; background-color: #f8fafc; }
    .form-control:focus { background-color: #fff; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
    .btn-navy { background-color: #0f172a; color: white; padding: 0.8rem 2rem; border-radius: 12px; font-weight: 600; border: none; transition: 0.3s; }
    .btn-navy:hover { background-color: #1e293b; color: white; transform: translateY(-2px); }
    #map { height: 400px; border-radius: 15px; border: 1px solid #e2e8f0; z-index: 1; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-800 text-dark mb-1">Daftarkan Tempat Kuliner</h1>
            <p class="text-muted mb-0">Solusi Peta Stabil: Menggunakan OpenStreetMap (Leaflet).</p>
        </div>
        <a href="/contributor/dashboard" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="<?= base_url('contributor/places/store') ?>" method="POST" enctype="multipart/form-data" id="addForm">
        <?= csrf_field() ?>
        
        <div class="row g-4">
            <!-- Kolom Kiri -->
            <div class="col-lg-7">
                <div class="section-card h-100">
                    <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-plus-circle me-2 text-primary"></i>Informasi Tempat</h4>
                    
                    <div class="mb-4">
                        <label class="form-label">Nama Warung / Resto <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Nasi Goreng Pak Man" value="<?= old('name') ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" id="addressInput" class="form-control" rows="2" placeholder="Jl. Sirojudin No. XX, Tembalang, Semarang" required><?= old('address') ?></textarea>
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <button type="button" id="geocodeBtn" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="fas fa-location-crosshairs me-1"></i> Cari Koordinat Otomatis
                            </button>
                            <small id="geocodeStatus" class="text-muted"></small>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Kecamatan</label>
                            <input type="text" name="kecamatan" id="kecamatanInput" class="form-control form-control-sm" value="<?= old('kecamatan') ?>" readonly>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Kota</label>
                            <input type="text" name="kota" id="kotaInput" class="form-control form-control-sm" value="<?= old('kota') ?>" readonly>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Provinsi</label>
                            <input type="text" name="provinsi" id="provinsiInput" class="form-control form-control-sm" value="<?= old('provinsi') ?>" readonly>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Kode Pos</label>
                            <input type="text" name="kode_pos" id="kodePosInput" class="form-control form-control-sm" value="<?= old('kode_pos') ?>" readonly>
                        </div>
                        <input type="hidden" name="negara" id="negaraInput" value="<?= old('negara', 'Indonesia') ?>">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Jam Operasional</label>
                            <input type="text" name="opening_hours" class="form-control" value="<?= old('opening_hours', '09:00 - 21:00') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rentang Harga</label>
                            <input type="text" name="price_range" class="form-control" value="<?= old('price_range', 'Rp 10.000 - Rp 50.000') ?>">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Deskripsi / Keunggulan</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Apa yang membuat tempat ini wajib dikunjungi?"><?= old('description') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="col-lg-5">
                <div class="section-card h-100">
                    <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-map-marked-alt me-2 text-danger"></i>Lokasi (Geser Pin)</h4>
                    
                    <div id="map" class="mb-4 shadow-sm"></div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="latitude" id="latInput" class="form-control font-monospace small" value="<?= old('latitude', '-7.0505') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" id="lngInput" class="form-control font-monospace small" value="<?= old('longitude', '110.4395') ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Upload Foto (Max 3) <span class="text-danger">*</span></label>
                        <input type="file" name="photos[]" id="photoInput" class="form-control" multiple accept="image/*" required>
                        <div id="filePreview" class="mt-3 d-flex gap-2 flex-wrap"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Fasilitas / Tags</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($tags as $tag): ?>
                                <div class="form-check border rounded-pill px-3 py-1 bg-light shadow-none transition-all hover-shadow">
                                    <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>">
                                    <label class="form-check-label small fw-600" for="tag_<?= $tag['id'] ?>">
                                        <?= esc($tag['name']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="pt-4 border-top">
                        <button type="submit" class="btn btn-navy w-100 py-3 fs-5 shadow-sm">
                            <i class="fas fa-paper-plane me-2"></i> Ajukan Tempat Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Leaflet JS (Gratis, Tanpa API Key) -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="<?= base_url('assets/js/place-geocode.js') ?>"></script>

<script>
    initPlaceLocationPicker({
        mapId: 'map',
        lat: parseFloat(document.getElementById('latInput').value) || -7.0505,
        lng: parseFloat(document.getElementById('lngInput').value) || 110.4395,
        latId: 'latInput',
        lngId: 'lngInput',
        addressId: 'addressInput',
        geocodeBtnId: 'geocodeBtn',
        statusId: 'geocodeStatus',
        kecamatanId: 'kecamatanInput',
        kotaId: 'kotaInput',
        provinsiId: 'provinsiInput',
        kodePosId: 'kodePosInput',
        negaraId: 'negaraInput',
    });

    // Photo Preview Logic
    document.getElementById('photoInput').addEventListener('change', function() {
        const preview = document.getElementById('filePreview');
        preview.innerHTML = '';
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail';
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'cover';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    });
</script>

<?= $this->endSection() ?>
