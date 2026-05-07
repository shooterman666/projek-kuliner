<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Tempat - <?= esc($place['nama']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>
    <style>
        #map { height: 400px; width: 100%; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container mt-5 mb-5">
    <h2>Detail Tempat: <?= esc($place['nama']) ?></h2>
    <a href="<?= base_url('/kontributor') ?>" class="btn btn-secondary mb-3">Kembali</a>
    <div class="row">
        <div class="col-md-6">
            <?php if($place['foto']): ?>
                <img src="<?= base_url('uploads/'.$place['foto']) ?>" class="img-fluid rounded mb-3" alt="<?= esc($place['nama']) ?>">
            <?php else: ?>
                <div class="alert alert-info">Tidak ada foto.</div>
            <?php endif; ?>
            <p><strong>Alamat:</strong> <?= esc($place['alamat']) ?></p>
            <p><strong>Deskripsi:</strong><br><?= nl2br(esc($place['deskripsi'])) ?></p>
            <p><strong>Status:</strong> <span class="badge bg-<?= $place['status'] == 'approved' ? 'success' : ($place['status'] == 'rejected' ? 'danger' : 'warning') ?>"><?= esc($place['status']) ?></span></p>
        </div>
        <div class="col-md-6">
            <h4>Lokasi Peta</h4>
            <div id="map"></div>
        </div>
    </div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    var lat = <?= $place['lat'] ?>;
    var lng = <?= $place['lng'] ?>;
    var map = L.map('map').setView([lat, lng], 15);
    
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    
    L.marker([lat, lng]).addTo(map)
        .bindPopup("<b><?= esc($place['nama']) ?></b><br><?= esc($place['alamat']) ?>").openPopup();
</script>
</body>
</html>
