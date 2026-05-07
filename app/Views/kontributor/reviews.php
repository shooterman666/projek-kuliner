<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-comments me-2 text-primary"></i>Ulasan Saya</h2>
        <a href="<?= base_url('/kontributor') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <?php if (empty($reviews)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-regular fa-comment-dots fa-3x mb-3"></i>
                    <h5>Anda belum pernah memberikan ulasan.</h5>
                    <p>Temukan tempat kuliner menarik dan bagikan pengalaman Anda!</p>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php 
                    $now = new \DateTime();
                    foreach($reviews as $rev): 
                        $createdAt = new \DateTime($rev['created_at']);
                        $diff = $now->diff($createdAt);
                        $canEdit = ($diff->days == 0 && $diff->h < 24);
                    ?>
                        <div class="list-group-item px-0 py-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1"><a href="<?= base_url('/tempat/'.$rev['place_id']) ?>" target="_blank" class="text-decoration-none text-dark"><?= esc($rev['place_nama']) ?></a></h6>
                                    <small class="text-muted"><?= date('d M Y, H:i', strtotime($rev['created_at'])) ?></small>
                                </div>
                                <?php if($canEdit): ?>
                                    <span class="badge bg-success"><i class="fa-solid fa-clock me-1"></i> Dapat diubah (< 24 Jam)</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><i class="fa-solid fa-lock me-1"></i> Terkunci</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-2 text-warning">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <?php if($i <= $rev['rating']): ?>
                                        <i class="fa-solid fa-star"></i>
                                    <?php else: ?>
                                        <i class="fa-regular fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>
                            
                            <p class="mb-3"><?= nl2br(esc($rev['review_text'])) ?></p>
                            
                            <?php if($canEdit): ?>
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('/kontributor/reviews/edit/'.$rev['id']) ?>" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-edit me-1"></i> Edit</a>
                                    <button onclick="confirmActionPost('<?= base_url('/kontributor/reviews/delete/'.$rev['id']) ?>', 'Hapus Ulasan', 'Apakah Anda yakin ingin menghapus ulasan ini?')" class="btn btn-outline-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Hapus</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function confirmActionPost(url, titleText, textMsg) {
    Swal.fire({
        title: titleText,
        text: textMsg,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
<?= $this->endSection() ?>
