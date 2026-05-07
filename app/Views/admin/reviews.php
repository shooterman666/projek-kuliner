<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-comments me-2 text-primary"></i>Moderasi Review</h2>
        <a href="<?= base_url('/admin') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Dashboard</a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <?php if (empty($reviews)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-regular fa-comment-dots fa-3x mb-3"></i>
                    <h5>Belum ada ulasan yang masuk.</h5>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Pengguna</th>
                                <th>Tempat Kuliner</th>
                                <th>Rating</th>
                                <th style="width: 40%;">Komentar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reviews as $rev): ?>
                                <tr>
                                    <td class="text-muted small"><?= date('d M Y, H:i', strtotime($rev['created_at'])) ?></td>
                                    <td class="fw-bold"><?= esc($rev['user_nama']) ?></td>
                                    <td><a href="<?= base_url('/tempat/'.$rev['place_id']) ?>" target="_blank" class="text-decoration-none"><?= esc($rev['place_nama']) ?></a></td>
                                    <td class="text-warning">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <?php if($i <= $rev['rating']): ?>
                                                <i class="fa-solid fa-star"></i>
                                            <?php else: ?>
                                                <i class="fa-regular fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </td>
                                    <td><div style="max-height: 80px; overflow-y: auto;" class="small"><?= nl2br(esc($rev['review_text'])) ?></div></td>
                                    <td class="text-center">
                                        <button onclick="confirmActionPost('<?= base_url('/admin/reviews/delete/'.$rev['id']) ?>', 'Hapus Ulasan', 'Apakah Anda yakin ingin menghapus ulasan ini secara permanen?')" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Hapus</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// SweetAlert Confirm Action for POST requests (Delete)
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
            // Create a form dynamically to send a POST request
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
