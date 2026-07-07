<?= $this->extend('layout/main_layout') ?>

<?= $this->section('content') ?>

<style>
    /* Styling Filter Horizontal */
    .filter-bar {
        background: #fff;
        border-radius: 15px;
        padding: 1.25rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        margin-bottom: 2.5rem;
    }
    
    .filter-label {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    /* Styling Kartu Visual */
    .catalog-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
        background: #fff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
        height: 100%;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }
    
    .catalog-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
    }
    
    .catalog-img-wrapper {
        position: relative;
        height: 240px;
        overflow: hidden;
    }
    
    .catalog-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .catalog-card:hover .catalog-img {
        transform: scale(1.1);
    }
    
    .catalog-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        color: white;
    }
    
    .catalog-title {
        font-weight: 700;
        font-size: 1.15rem;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }
    
    .badge-category {
        background: var(--primary-color);
        color: white;
        border-radius: 50px;
        padding: 5px 15px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-bottom: 8px;
        display: inline-block;
    }

    .login-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(79, 70, 229, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        backdrop-filter: blur(2px);
    }
    
    .catalog-card:hover .login-overlay {
        opacity: 1;
    }
</style>

<!-- Header Halaman -->
<div class="container py-4">
    <div class="text-center mb-5">
        <h1 class="fw-bold display-5">Katalog Kuliner Tembalang</h1>
        <p class="text-muted">Temukan rasa yang pas untuk hari ini.</p>
    </div>

    <!-- Filter Bar Horizontal -->
    <div class="filter-bar">
        <form action="/browse" method="GET" class="row g-3 align-items-end" id="browseFilterForm">
            <div class="col-md-4 position-relative">
                <label class="filter-label">Cari Nama</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="searchInput" autocomplete="off" class="form-control bg-light border-0" placeholder="Ketik sesuatu..." value="<?= esc($keyword) ?>">
                </div>
                <div id="autocompleteList" class="list-group position-absolute w-100 shadow-sm" style="z-index: 20; top: 100%;"></div>
            </div>
            <div class="col-md-2">
                <label class="filter-label">Kategori</label>
                <select name="category" class="form-select bg-light border-0">
                    <option value="">Semua</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $selectedCategory == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="filter-label">Kecamatan</label>
                <select name="kecamatan" class="form-select bg-light border-0">
                    <option value="">Semua</option>
                    <?php foreach ($kecamatanList as $kec): ?>
                        <option value="<?= esc($kec) ?>" <?= $selectedKecamatan == $kec ? 'selected' : '' ?>><?= esc($kec) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="filter-label">Rating Min.</label>
                <select name="min_rating" class="form-select bg-light border-0">
                    <option value="">Semua</option>
                    <?php foreach ([4.5, 4, 3.5, 3] as $r): ?>
                        <option value="<?= $r ?>" <?= (float) $minRating === $r ? 'selected' : '' ?>>&ge; <?= $r ?> ⭐</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="filter-label">Harga</label>
                <select name="price" class="form-select bg-light border-0">
                    <option value="">Semua</option>
                    <option value="murah" <?= $price === 'murah' ? 'selected' : '' ?>>Murah (&lt; 20rb)</option>
                    <option value="sedang" <?= $price === 'sedang' ? 'selected' : '' ?>>Sedang (20-50rb)</option>
                    <option value="premium" <?= $price === 'premium' ? 'selected' : '' ?>>Premium (&gt; 50rb)</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="filter-label">Urutkan</label>
                <select name="sort" id="sortSelect" class="form-select bg-light border-0">
                    <option value="rating" <?= $sort == 'rating' ? 'selected' : '' ?>>Rating Tertinggi</option>
                    <option value="populer" <?= $sort == 'populer' ? 'selected' : '' ?>>Populer (Terbanyak Diulas)</option>
                    <option value="terdekat" <?= $sort == 'terdekat' ? 'selected' : '' ?>>Terdekat</option>
                    <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Terbaru</option>
                    <option value="name" <?= $sort == 'name' ? 'selected' : '' ?>>Nama (A-Z)</option>
                </select>
                <input type="hidden" name="lat" id="latField" value="<?= esc($_GET['lat'] ?? '') ?>">
                <input type="hidden" name="lng" id="lngField" value="<?= esc($_GET['lng'] ?? '') ?>">
            </div>
            <div class="col-md-3 d-flex align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="open_now" value="1" id="openNowCheck" <?= $openNow ? 'checked' : '' ?>>
                    <label class="form-check-label small fw-bold" for="openNowCheck">Buka Sekarang</label>
                </div>
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold shadow-sm py-2">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <!-- Grid Katalog Visual -->
    <div class="row g-4">
        <?php if (empty($places)): ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-search display-1 text-muted opacity-25"></i>
                <h4 class="mt-3 fw-bold text-muted">Tidak menemukan hasil yang cocok.</h4>
                <p class="text-muted">Coba gunakan filter atau kata kunci lain.</p>
            </div>
        <?php else: ?>
            <?php foreach ($places as $place): ?>
                <div class="col-6 col-lg-3">
                    <?php 
                        $isLoggedIn = session()->has('user_id');
                        $targetUrl = $isLoggedIn ? base_url('detail/' . $place['slug']) : base_url('login');
                    ?>
                    <a href="<?= $targetUrl ?>" class="catalog-card">
                        <div class="catalog-img-wrapper">
                            <img src="<?= $place['primary_photo'] ? base_url('uploads/places/' . $place['primary_photo']) : base_url('assets/img/default-place.jpg') ?>"
                                 class="catalog-img"
                                 alt="<?= esc($place['name']) ?>">
                            
                            <div class="catalog-overlay">
                                <span class="badge-category"><?= esc($place['category_name']) ?></span>
                                <h5 class="catalog-title"><?= esc($place['name']) ?></h5>
                            </div>

                            <?php if (!$isLoggedIn): ?>
                                <div class="login-overlay">
                                    <div class="bg-white text-primary rounded-circle p-3 shadow">
                                        <i class="bi bi-lock-fill fs-4"></i>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="mt-5 d-flex justify-content-center">
        <?= $pager->links() ?>
    </div>
</div>

<script>
    // Realtime search autocomplete
    (function () {
        const input = document.getElementById('searchInput');
        const list = document.getElementById('autocompleteList');
        let debounceTimer;

        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const q = input.value.trim();
            if (q.length < 2) {
                list.innerHTML = '';
                return;
            }
            debounceTimer = setTimeout(async function () {
                try {
                    const res = await fetch('/autocomplete?q=' + encodeURIComponent(q));
                    const items = await res.json();
                    list.innerHTML = items.map(function (item) {
                        return '<a href="/detail/' + item.slug + '" class="list-group-item list-group-item-action py-2 small">' + item.name + '</a>';
                    }).join('');
                } catch (e) {
                    list.innerHTML = '';
                }
            }, 300);
        });

        document.addEventListener('click', function (e) {
            if (!list.contains(e.target) && e.target !== input) {
                list.innerHTML = '';
            }
        });
    })();

    // "Terdekat" sort needs the user's location before submitting
    document.getElementById('browseFilterForm').addEventListener('submit', function (e) {
        const sort = document.getElementById('sortSelect').value;
        const latField = document.getElementById('latField');

        if (sort === 'terdekat' && !latField.value && navigator.geolocation) {
            e.preventDefault();
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    latField.value = pos.coords.latitude;
                    document.getElementById('lngField').value = pos.coords.longitude;
                    e.target.submit();
                },
                () => e.target.submit(), // location denied - submit anyway, falls back to rating sort
                { timeout: 5000 }
            );
        }
    });
</script>

<?php if (!session()->has('user_id')): ?>
    <script>
        // Custom message logic for restricted access
        document.querySelectorAll('.catalog-card').forEach(card => {
            card.addEventListener('click', function(e) {
                if (!confirm("Penasaran dengan lokasinya? Login yuk untuk lihat peta presisi dan daftar harga lengkap!")) {
                    e.preventDefault();
                }
            });
        });
    </script>
<?php endif; ?>

<?= $this->endSection() ?>
