<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Tempat Kuliner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 mb-5">
    <h2>Submit Tempat Kuliner Baru</h2>
    <a href="<?= base_url('/kontributor') ?>" class="btn btn-secondary mb-3">Kembali</a>
    <div class="card">
        <div class="card-body">
            <form action="<?= base_url('/kontributor/submit') ?>" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label>Nama Tempat</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <?php foreach($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= esc($category['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Alamat</label>
                    <div class="input-group">
                        <input type="text" id="alamat" name="alamat" class="form-control" required>
                        <button class="btn btn-outline-secondary" type="button" id="btnCari">Cari Koordinat</button>
                    </div>
                    <small id="nomStatus" class="text-muted"></small>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Latitude</label>
                        <input type="text" id="lat" name="lat" class="form-control" readonly required>
                    </div>
                    <div class="col-md-6">
                        <label>Longitude</label>
                        <input type="text" id="lng" name="lng" class="form-control" readonly required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label>Tags</label><br>
                    <?php foreach($tags as $tag): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>">
                            <label class="form-check-label"><?= esc($tag['nama']) ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mb-3">
                    <label>Foto (Max Lebar 800px - Auto Resize)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit Tempat</button>
            </form>
        </div>
    </div>
</div>
<script>
document.getElementById('btnCari').addEventListener('click', function() {
    let alamat = document.getElementById('alamat').value;
    let statusEl = document.getElementById('nomStatus');
    if(alamat.trim() === '') {
        alert('Masukkan alamat terlebih dahulu!');
        return;
    }
    statusEl.innerHTML = "Mencari koordinat...";
    fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(alamat)}&format=json`)
        .then(response => response.json())
        .then(data => {
            if(data && data.length > 0) {
                document.getElementById('lat').value = data[0].lat;
                document.getElementById('lng').value = data[0].lon;
                statusEl.innerHTML = "<span class='text-success'>Koordinat ditemukan!</span>";
            } else {
                statusEl.innerHTML = "<span class='text-danger'>Koordinat tidak ditemukan. Coba alamat yang lebih spesifik.</span>";
            }
        })
        .catch(error => {
            console.error('Error:', error);
            statusEl.innerHTML = "<span class='text-danger'>Terjadi kesalahan saat mencari koordinat.</span>";
        });
});
</script>
</body>
</html>
