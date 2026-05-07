<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Edit Ulasan</h2>
        <a href="<?= base_url('/kontributor/reviews') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="alert alert-info rounded-3 border-0 mb-4">
                        <i class="fa-solid fa-circle-info me-2"></i> Anda dapat mengedit ulasan ini karena masih berada dalam batas waktu 24 jam sejak ulasan dibuat.
                    </div>
                    
                    <form action="<?= base_url('/kontributor/reviews/update/'.$review['id']) ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="5" <?= $review['rating'] == 5 ? 'selected' : '' ?>>⭐⭐⭐⭐⭐ (5/5) - Luar Biasa</option>
                                <option value="4" <?= $review['rating'] == 4 ? 'selected' : '' ?>>⭐⭐⭐⭐ (4/5) - Sangat Bagus</option>
                                <option value="3" <?= $review['rating'] == 3 ? 'selected' : '' ?>>⭐⭐⭐ (3/5) - Cukup Bagus</option>
                                <option value="2" <?= $review['rating'] == 2 ? 'selected' : '' ?>>⭐⭐ (2/5) - Kurang Memuaskan</option>
                                <option value="1" <?= $review['rating'] == 1 ? 'selected' : '' ?>>⭐ (1/5) - Buruk</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Komentar</label>
                            <textarea name="review_text" class="form-control" rows="5" required><?= esc($review['review_text']) ?></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save me-2"></i>Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
