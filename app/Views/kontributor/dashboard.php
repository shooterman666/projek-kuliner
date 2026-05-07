<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-user-pen me-2 text-danger"></i>Kontribusiku</h2>
        <div>
            <a href="<?= base_url('/kontributor/submit') ?>" class="btn btn-primary me-2"><i class="fa-solid fa-plus me-1"></i> Submit Tempat</a>
            <a href="<?= base_url('/kontributor/reviews') ?>" class="btn btn-outline-primary"><i class="fa-solid fa-comments me-1"></i> Ulasan Saya</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-list text-warning me-2"></i>Daftar Tempat Kuliner yang Disubmit</h5>
        </div>
        <div class="card-body p-4">
            <?php if (empty($places)): ?>
                <div class="text-center py-4 text-muted border rounded bg-light">
                    <i class="fa-solid fa-store-slash fa-2x mb-2 text-secondary"></i>
                    <p class="mb-0">Anda belum mengirimkan tempat kuliner apa pun.</p>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach($places as $place): ?>
                        <div class="list-group-item px-0 py-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="fw-bold mb-0 text-truncate w-75"><?= esc($place['nama']) ?></h6>
                                <?php if($place['status'] == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif($place['status'] == 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted small mb-2 text-truncate"><i class="fa-solid fa-location-dot me-1"></i> <?= esc($place['alamat']) ?></p>
                            
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="<?= base_url('/tempat/'.$place['id']) ?>" class="btn btn-outline-info btn-sm"><i class="fa-solid fa-eye me-1"></i> Lihat</a>
                                <?php if($place['status'] == 'pending'): ?>
                                    <a href="<?= base_url('/kontributor/edit/'.$place['id']) ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-edit me-1"></i> Edit</a>
                                    <button onclick="confirmActionPost('<?= base_url('/kontributor/delete/'.$place['id']) ?>', 'Hapus Data', 'Yakin ingin menghapus tempat kuliner ini?')" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Hapus</button>
                                <?php endif; ?>
                            </div>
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
