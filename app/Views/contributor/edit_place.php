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
            <h1 class="fw-800 text-dark mb-1">Edit Tempat Kuliner</h1>
            <p class="text-muted mb-0">Solusi Peta Stabil: Menggunakan OpenStreetMap (Leaflet).</p>
        </div>
        <a href="/contributor/dashboard" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Foto saat ini (form hapus terpisah, di luar form edit utama) -->
    <div class="section-card">
        <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-images me-2 text-primary"></i>Foto Saat Ini</h4>
        <?php if (empty($photos)): ?>
            <p class="text-muted small mb-0">Belum ada foto. Tambahkan lewat form di bawah.</p>
        <?php else: ?>
            <div class="d-flex flex-wrap gap-3">
                <?php foreach ($photos as $photo): ?>
                    <div class="position-relative">
                        <img src="<?= base_url('uploads/places/' . $photo['filename']) ?>" alt="Foto tempat"
                             class="rounded-3 shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
                        <?php if ($photo['is_primary']): ?>
                            <span class="badge bg-primary position-absolute top-0 start-0 m-2">Utama</span>
                        <?php endif; ?>
                        <form action="<?= base_url('contributor/places/photos/delete/' . $photo['id']) ?>" method="POST"
                              class="position-absolute top-0 end-0 m-1" onsubmit="return confirm('Hapus foto ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-danger rounded-circle" title="Hapus foto">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- FORM ACTION ARAHKAN KE UPDATE (POST) -->
    <form action="<?= base_url('contributor/places/update/' . $place['id']) ?>" method="POST" enctype="multipart/form-data" id="editForm">
        <?= csrf_field() ?>
        
        <div class="row g-4">
            <!-- Kolom Kiri: Data Text -->
            <div class="col-lg-7">
                <div class="section-card h-100">
                    <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Utama</h4>
                    
                    <div class="mb-4">
                        <label class="form-label">Nama Tempat <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= old('name', $place['name']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id', $place['category_id']) == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="address" id="addressInput" class="form-control" rows="2" placeholder="Jl. Sirojudin No. XX, Tembalang, Semarang" required><?= old('address', $place['address']) ?></textarea>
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
                            <input type="text" name="kecamatan" id="kecamatanInput" class="form-control form-control-sm" value="<?= old('kecamatan', $place['kecamatan'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Kota</label>
                            <input type="text" name="kota" id="kotaInput" class="form-control form-control-sm" value="<?= old('kota', $place['kota'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Provinsi</label>
                            <input type="text" name="provinsi" id="provinsiInput" class="form-control form-control-sm" value="<?= old('provinsi', $place['provinsi'] ?? '') ?>" readonly>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label small">Kode Pos</label>
                            <input type="text" name="kode_pos" id="kodePosInput" class="form-control form-control-sm" value="<?= old('kode_pos', $place['kode_pos'] ?? '') ?>" readonly>
                        </div>
                        <input type="hidden" name="negara" id="negaraInput" value="<?= old('negara', $place['negara'] ?? 'Indonesia') ?>">
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Jam Operasional</label>
                            <input type="text" name="opening_hours" class="form-control" value="<?= old('opening_hours', $place['opening_hours']) ?>" placeholder="Misal: 09:00 - 21:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rentang Harga</label>
                            <input type="text" name="price_range" class="form-control" value="<?= old('price_range', $place['price_range']) ?>" placeholder="Misal: Rp 15k - 50k">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Ceritakan keunikan menu atau suasana di sini..."><?= old('description', $place['description']) ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Peta & Koordinat -->
            <div class="col-lg-5">
                <div class="section-card h-100">
                    <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-map-marked-alt me-2 text-danger"></i>Lokasi Presisi (Geser Pin)</h4>
                    
                    <!-- Container Peta -->
                    <div id="map" class="mb-4 shadow-sm"></div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label">Latitude <span class="text-danger">*</span></label>
                            <input type="text" name="latitude" id="latInput" class="form-control font-monospace small" value="<?= old('latitude', $place['latitude']) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Longitude <span class="text-danger">*</span></label>
                            <input type="text" name="longitude" id="lngInput" class="form-control font-monospace small" value="<?= old('longitude', $place['longitude']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Tambah Foto Baru</label>
                        <input type="file" name="photos[]" id="photoInput" class="form-control" multiple accept="image/*">
                        <small class="text-muted d-block mt-1">Opsional. Foto baru akan ditambahkan, foto lama tidak terhapus (hapus lewat tombol &times; di atas).</small>
                        <div id="filePreview" class="mt-3 d-flex gap-2 flex-wrap"></div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Fasilitas (Tags)</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($tags as $tag): ?>
                                <div class="form-check border rounded-pill px-3 py-1 bg-light shadow-none transition-all hover-shadow">
                                    <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>" <?= in_array($tag['id'], $selectedTags) ? 'checked' : '' ?>>
                                    <label class="form-check-label small fw-600" for="tag_<?= $tag['id'] ?>">
                                        <?= esc($tag['name']) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="pt-4 border-top">
                        <button type="submit" class="btn btn-navy w-100 mb-3 py-3 fs-5 shadow-sm">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                        <a href="/contributor/dashboard" class="btn btn-light w-100 py-2 text-muted text-decoration-none text-center d-block rounded-3">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Leaflet JS (Gratis & Bebas Error API Key) -->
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

    document.getElementById('photoInput').addEventListener('change', function () {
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
            };
            reader.readAsDataURL(file);
        });
    });
</script>

<?= $this->endSection() ?>
