<?= $this->extend('layout/admin') ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>#map { height: 320px; border-radius: 10px; z-index: 1; }</style>

<?= $this->section('content') ?>

<h2 class="mb-4"><i class="bi bi-pencil-square"></i> Edit Tempat Kuliner (Admin)</h2>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form action="/admin/places/update/<?= $place['id'] ?>" method="POST">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">🏪 Nama Toko / Warung *</label>
                    <input type="text" name="name" class="form-control" value="<?= old('name', $place['name']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">🏷️ Kategori *</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= old('category_id', $place['category_id']) == $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">📍 Alamat Lengkap *</label>
                <textarea name="address" id="addressInput" class="form-control" rows="2" required><?= old('address', $place['address']) ?></textarea>
                <div class="d-flex align-items-center gap-2 mt-2">
                    <button type="button" id="geocodeBtn" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-crosshair me-1"></i> Cari Koordinat Otomatis
                    </button>
                    <small id="geocodeStatus" class="text-muted"></small>
                </div>
            </div>

            <div class="mb-3" id="map"></div>

            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label small">Kecamatan</label>
                    <input type="text" name="kecamatan" id="kecamatanInput" class="form-control form-control-sm" value="<?= old('kecamatan', $place['kecamatan'] ?? '') ?>" readonly>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small">Kota</label>
                    <input type="text" name="kota" id="kotaInput" class="form-control form-control-sm" value="<?= old('kota', $place['kota'] ?? '') ?>" readonly>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small">Provinsi</label>
                    <input type="text" name="provinsi" id="provinsiInput" class="form-control form-control-sm" value="<?= old('provinsi', $place['provinsi'] ?? '') ?>" readonly>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label small">Kode Pos</label>
                    <input type="text" name="kode_pos" id="kodePosInput" class="form-control form-control-sm" value="<?= old('kode_pos', $place['kode_pos'] ?? '') ?>" readonly>
                </div>
                <input type="hidden" name="negara" id="negaraInput" value="<?= old('negara', $place['negara'] ?? 'Indonesia') ?>">
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">📞 Nomor Telepon</label>
                    <input type="text" name="phone" class="form-control" value="<?= old('phone', $place['phone']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">⏰ Jam Buka</label>
                    <input type="text" name="opening_hours" class="form-control" value="<?= old('opening_hours', $place['opening_hours']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">💰 Rentang Harga</label>
                    <input type="text" name="price_range" class="form-control" value="<?= old('price_range', $place['price_range']) ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Latitude</label>
                    <input type="text" name="latitude" id="latInput" class="form-control font-monospace" value="<?= old('latitude', $place['latitude']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Longitude</label>
                    <input type="text" name="longitude" id="lngInput" class="form-control font-monospace" value="<?= old('longitude', $place['longitude']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Status Publikasi</label>
                    <select name="status" class="form-select fw-bold">
                        <option value="pending" <?= $place['status'] === 'pending' ? 'selected' : '' ?>>Pending (Moderasi)</option>
                        <option value="approved" <?= $place['status'] === 'approved' ? 'selected' : '' ?>>Approved (Tayang)</option>
                        <option value="rejected" <?= $place['status'] === 'rejected' ? 'selected' : '' ?>>Rejected (Ditolak)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">📝 Deskripsi</label>
                <textarea name="description" class="form-control" rows="4"><?= old('description', $place['description']) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Tags</label>
                <div class="border rounded p-3 bg-light">
                    <?php foreach ($tags as $tag): ?>
                        <div class="form-check form-check-inline">
                            <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" class="form-check-input" id="tag_<?= $tag['id'] ?>"
                                <?= in_array($tag['id'], $selectedTags) ? 'checked' : '' ?>>
                            <label for="tag_<?= $tag['id'] ?>" class="form-check-label small"><?= esc($tag['name']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success px-4"><i class="bi bi-save me-2"></i>Update Data</button>
                <a href="/admin/places" class="btn btn-light border px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="<?= base_url('assets/js/place-geocode.js') ?>"></script>
<script>
    initPlaceLocationPicker({
        mapId: 'map',
        lat: parseFloat(document.getElementById('latInput').value) || -7.0520,
        lng: parseFloat(document.getElementById('lngInput').value) || 110.4371,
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
</script>

<?= $this->endSection() ?>
