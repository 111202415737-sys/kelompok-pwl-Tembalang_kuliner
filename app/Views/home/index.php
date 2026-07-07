<?= $this->extend('layout/user_layout') ?>

<?= $this->section('content') ?>

<style>
    /* Dashboard Filter Navy */
    .hero-section {
        background:
            linear-gradient(180deg, rgba(17,24,39,0.75) 0%, rgba(17,24,39,0.88) 100%),
            url('<?= base_url('assets/img/hero-bg.png') ?>') center / cover no-repeat;
        padding: 5rem 0 7rem;
        color: white;
        text-align: center;
        margin-bottom: -4rem;
    }
    .hero-section h1,
    .hero-section p { text-shadow: 0 2px 12px rgba(0,0,0,0.4); }
    
    .filter-pills-container {
        background: #fff;
        border-radius: 25px;
        padding: 1.5rem;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        position: relative;
        z-index: 10;
        margin-bottom: 4rem;
    }
    
    .cat-item {
        text-decoration: none;
        color: #4b5563;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: 0.3s;
        padding: 1rem;
        border-radius: 20px;
    }
    .cat-item:hover { background: #f0f4ff; color: #4f46e5; transform: translateY(-5px); }
    .cat-icon {
        width: 60px; height: 60px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: 10px;
    }
    .cat-item:hover .cat-icon { background: #4f46e5; color: white; }

    /* Visual Grid */
    .visual-card {
        border-radius: 25px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        transition: 0.4s;
        height: 100%;
        background: #fff;
    }
    .visual-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(0,0,0,0.1); }
    .card-img-box { height: 300px; position: relative; }
    .card-img-box img { width: 100%; height: 100%; object-fit: cover; }
    .card-overlay-name {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 2rem 1.5rem 1.5rem;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        color: white;
    }
    .card-overlay-name h5 { font-weight: 800; margin: 0; font-size: 1.25rem; }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="display-4 fw-800 mb-3">Tembalang Kuliner</h1>
        <p class="lead opacity-75">Katalog Visual Tempat Makan Terpercaya di Sekitar Kampus</p>
    </div>
</div>

<div class="container">
    <!-- Filter Bar -->
    <div class="filter-pills-container">
        <div class="row g-4 justify-content-center text-center">
            <div class="col-4 col-md-2">
                <a href="/browse" class="cat-item">
                    <div class="cat-icon"><i class="fas fa-th-large"></i></div>
                    <span class="small fw-bold">Semua</span>
                </a>
            </div>
            <?php 
                $icons = ['makanan' => 'fa-utensils', 'minuman' => 'fa-glass-cheers', 'kafe' => 'fa-coffee', 'snack' => 'fa-cookie-bite'];
                foreach ($categories as $cat): 
                    $slug = strtolower($cat['name']);
                    $icon = 'fa-utensils';
                    foreach($icons as $k => $v) if(strpos($slug, $k) !== false) $icon = $v;
            ?>
                <div class="col-4 col-md-2">
                    <a href="/browse?category=<?= $cat['id'] ?>" class="cat-item">
                        <div class="cat-icon"><i class="fas <?= $icon ?>"></i></div>
                        <span class="small fw-bold"><?= esc($cat['name']) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Visual Grid -->
    <div class="row g-4 mb-5">
        <?php foreach ($featuredPlaces as $place): ?>
            <div class="col-6 col-lg-3">
                <?php 
                    $isLoggedIn = session()->has('user_id');
                    $targetUrl = $isLoggedIn ? base_url('detail/' . $place['slug']) : base_url('login');
                ?>
                <a href="<?= $targetUrl ?>" class="text-decoration-none" <?= !$isLoggedIn ? 'onclick="return confirm(\'Ingin melihat detail lengkap? Login yuk!\')"' : '' ?>>
                    <div class="visual-card">
                        <div class="card-img-box">
                            <img src="<?= $place['primary_photo'] ? base_url('uploads/places/' . $place['primary_photo']) : base_url('assets/img/default-place.jpg') ?>" alt="<?= esc($place['name']) ?>">
                            <div class="card-overlay-name">
                                <h5><?= esc($place['name']) ?></h5>
                                <span class="badge bg-primary rounded-pill small opacity-75 mt-1"><?= esc($place['category_name']) ?></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
