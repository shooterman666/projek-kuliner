<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-edit me-2 text-primary"></i>Edit Tempat Kuliner</h2>
        <a href="<?= base_url('/admin') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= base_url('/admin/places/update/'.$place['id']) ?>" method="POST" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Tempat</label>
                            <input type="text" name="nama" class="form-control" value="<?= esc($place['nama']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $place['category_id'] ? 'selected' : '' ?>><?= esc($cat['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?= esc($place['alamat']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" <?= $place['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= $place['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected" <?= $place['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="4" required><?= esc($place['deskripsi']) ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Latitude</label>
                                <input type="text" name="lat" class="form-control" value="<?= esc($place['lat']) ?>" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Longitude</label>
                                <input type="text" name="lng" class="form-control" value="<?= esc($place['lng']) ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Utama (Opsional)</label>
                            <?php if($place['foto']): ?>
                                <div class="mb-2">
                                    <img src="<?= base_url('uploads/'.$place['foto']) ?>" class="img-thumbnail" style="height: 100px; object-fit: cover;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top text-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-save me-2"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
