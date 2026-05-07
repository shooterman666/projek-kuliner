<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-decoration-none text-danger"><i class="fa-solid fa-home"></i> Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($place['nama']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Kolom Kiri: Info Detail & Foto -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <img src="<?= base_url('uploads/' . ($place['foto'] ?? 'default.jpg')) ?>" class="card-img-top w-100" alt="<?= esc($place['nama']) ?>" style="height: 400px; object-fit: cover;" onerror="this.src='https://placehold.co/800x400/eeeeee/999999?text=No+Image'">
                
                <div class="card-body p-4">
                    <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill"><i class="fa-solid fa-tag me-1"></i> <?= esc($place['kategori_nama']) ?></span>
                    <h2 class="fw-bold mb-3"><?= esc($place['nama']) ?></h2>
                    
                    <p class="text-muted mb-4"><i class="fa-solid fa-location-dot text-danger me-2"></i> <?= esc($place['alamat']) ?></p>
                    
                    <h5 class="fw-bold border-bottom pb-2 mb-3">Deskripsi</h5>
                    <p style="line-height: 1.8; text-align: justify;"><?= nl2br(esc($place['deskripsi'])) ?></p>
                    
                    <div class="mt-4 pt-3 border-top text-muted small">
                        <i class="fa-solid fa-user-pen me-1"></i> Ditambahkan oleh: <strong><?= esc($place['kontributor_nama']) ?></strong> pada <?= date('d M Y', strtotime($place['created_at'])) ?>
                    </div>
                </div>
            </div>

            <!-- Form Tulis Ulasan -->
            <?php if (session()->get('id')): ?>
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fa-solid fa-pen-to-square text-danger me-2"></i>Tulis Ulasan Anda</h5>
                        <form action="<?= base_url('/tempat/review/' . $place['id']) ?>" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select" required>
                                    <option value="" disabled selected>Pilih Rating...</option>
                                    <option value="5">⭐⭐⭐⭐⭐ (5/5) - Luar Biasa</option>
                                    <option value="4">⭐⭐⭐⭐ (4/5) - Sangat Bagus</option>
                                    <option value="3">⭐⭐⭐ (3/5) - Cukup Bagus</option>
                                    <option value="2">⭐⭐ (2/5) - Kurang Memuaskan</option>
                                    <option value="1">⭐ (1/5) - Buruk</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Komentar</label>
                                <textarea name="review_text" class="form-control" rows="3" placeholder="Bagaimana pengalaman Anda di tempat ini?" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-paper-plane me-2"></i>Kirim Ulasan</button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info rounded-4 border-0 shadow-sm mb-4">
                    <i class="fa-solid fa-circle-info me-2"></i> Anda harus <a href="<?= base_url('/login') ?>" class="alert-link">login</a> untuk dapat memberikan ulasan.
                </div>
            <?php endif; ?>

            <!-- Ulasan (Reviews) -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h4 class="fw-bold mb-0"><i class="fa-regular fa-comments text-danger me-2"></i> Ulasan Pengunjung (<?= count($reviews) ?>)</h4>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($reviews)): ?>
                        <div class="text-center py-4 text-muted border rounded bg-light">
                            <i class="fa-regular fa-comment-dots fa-2x mb-2"></i>
                            <p class="mb-0">Belum ada ulasan untuk tempat ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($reviews as $rev): ?>
                                <div class="list-group-item px-0 py-3 border-bottom">
                                    <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: bold;">
                                                <?= strtoupper(substr($rev['user_nama'], 0, 1)) ?>
                                            </div>
                                            <h6 class="mb-0 fw-bold"><?= esc($rev['user_nama']) ?></h6>
                                        </div>
                                        <small class="text-muted"><?= date('d M Y, H:i', strtotime($rev['created_at'])) ?></small>
                                    </div>
                                    <div class="mb-2 ms-5 text-warning">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <?php if($i <= $rev['rating']): ?>
                                                <i class="fa-solid fa-star"></i>
                                            <?php else: ?>
                                                <i class="fa-regular fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                    <div class="p-3 bg-light rounded-3 ms-5 text-dark" style="position: relative;">
                                        <!-- Speech bubble pointer -->
                                        <div style="position: absolute; top: -10px; left: 20px; width: 0; height: 0; border-left: 10px solid transparent; border-right: 10px solid transparent; border-bottom: 10px solid #f8f9fa;"></div>
                                        <?= nl2br(esc($rev['review_text'])) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Leaflet Map -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-map-location text-danger me-2"></i> Lokasi Peta</h5>
                </div>
                <div class="card-body p-4">
                    <div id="map" class="rounded-3 shadow-sm border" style="height: 350px; width: 100%;"></div>
                    <div class="d-grid mt-3">
                        <a href="https://www.google.com/maps/search/?api=1&query=<?= $place['lat'] ?>,<?= $place['lng'] ?>" target="_blank" class="btn btn-outline-primary"><i class="fa-solid fa-diamond-turn-right me-2"></i>Buka di Google Maps</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var lat = <?= json_encode($place['lat'] ?? -6.2088) ?>;
    var lng = <?= json_encode($place['lng'] ?? 106.8456) ?>;
    var title = <?= json_encode($place['nama']) ?>;
    
    // Inisialisasi peta
    var map = L.map('map').setView([lat, lng], 15);
    
    // Tile layer OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Custom Icon Marker (Warna Merah untuk Kuliner)
    var customIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34],
        shadowSize: [41, 41]
    });

    // Tambahkan Marker
    var marker = L.marker([lat, lng], {icon: customIcon}).addTo(map);
    marker.bindPopup(`<b>${title}</b><br>Berada di sini.`).openPopup();
});
</script>
<?= $this->endSection() ?>
