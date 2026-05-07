<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="hero-section text-center d-flex align-items-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3"><i class="fa-solid fa-map-location-dot me-3"></i>Temukan Kuliner Favoritmu</h1>
        <p class="lead mb-4">Eksplorasi ribuan tempat makan, cafe, dan jajanan kaki lima terbaik di sekitarmu.</p>
        
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <form action="<?= base_url('/') ?>" method="GET" class="d-flex bg-white rounded-pill p-2 shadow-sm">
                    <input type="text" name="search" class="form-control border-0 rounded-pill ps-4" placeholder="Cari nama tempat atau alamat..." value="<?= esc($search ?? '') ?>" aria-label="Search">
                    <?php if (!empty($kategoriId)): ?>
                        <input type="hidden" name="kategori" value="<?= esc($kategoriId) ?>">
                    <?php endif; ?>
                    <button class="btn btn-danger rounded-pill px-4" type="submit"><i class="fa-solid fa-search"></i> Cari</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Filter Kategori & Grid Tempat -->
<div class="container mb-5">
    
    <!-- Filter Bar -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4 pb-3 border-bottom">
        <a href="<?= base_url('/') ?><?= !empty($search) ? '?search='.urlencode($search) : '' ?>" class="btn <?= empty($kategoriId) ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-4">
            Semua
        </a>
        <?php foreach ($categories as $cat): ?>
            <?php
            $queryArr = [];
            if (!empty($search)) $queryArr['search'] = $search;
            $queryArr['kategori'] = $cat['id'];
            $queryString = http_build_query($queryArr);
            $isActive = ($kategoriId == $cat['id']);
            ?>
            <a href="<?= base_url('/?' . $queryString) ?>" class="btn <?= $isActive ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill px-4">
                <?= esc($cat['nama']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Info Search -->
    <?php if (!empty($search)): ?>
        <p class="text-muted text-center mb-4">Menampilkan hasil pencarian untuk: <strong>"<?= esc($search) ?>"</strong></p>
    <?php endif; ?>

    <!-- Grid Tempat Kuliner -->
    <div class="row g-4">
        <?php if(empty($places)): ?>
            <div class="col-12 text-center py-5">
                <div class="text-muted">
                    <i class="fa-solid fa-face-frown fa-3x mb-3"></i>
                    <h4>Belum ada tempat kuliner yang ditemukan.</h4>
                    <p>Cobalah kata kunci lain atau pilih kategori yang berbeda.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($places as $p): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 shadow-sm border-0 bg-white rounded-3 overflow-hidden text-decoration-none">
                        <img src="<?= base_url('uploads/' . ($p['foto'] ?? 'default.jpg')) ?>" class="card-img-top" alt="<?= esc($p['nama']) ?>" onerror="this.src='https://placehold.co/600x400/eeeeee/999999?text=No+Image'">
                        <div class="card-body">
                            <span class="badge bg-warning text-dark mb-2"><i class="fa-solid fa-tag me-1"></i> <?= esc($p['kategori_nama']) ?></span>
                            <h5 class="card-title fw-bold text-dark text-truncate" title="<?= esc($p['nama']) ?>"><?= esc($p['nama']) ?></h5>
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="text-warning me-2">
                                    <?php for($i=1; $i<=5; $i++): ?>
                                        <?php if($i <= round($p['avg_rating'])): ?>
                                            <i class="fa-solid fa-star"></i>
                                        <?php else: ?>
                                            <i class="fa-regular fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-muted small">(<?= number_format($p['avg_rating'], 1) ?>)</span>
                            </div>
                            
                            <a href="<?= base_url('/tempat/' . $p['id']) ?>" class="btn btn-outline-danger w-100 stretched-link"><i class="fa-solid fa-eye me-1"></i> Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
