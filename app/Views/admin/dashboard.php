<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-gauge-high me-2 text-danger"></i>Dashboard Admin</h2>
        <span class="badge bg-danger p-2 fs-6">Halo, <?= esc(session()->get('nama')) ?>!</span>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-4 shadow" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-store fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase fw-bold mb-1 opacity-75">Total Tempat</h6>
                        <h2 class="fw-bold mb-0"><?= esc($total_places ?? 0) ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center me-4 shadow" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-comments fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase fw-bold mb-1 opacity-75">Total Review</h6>
                        <h2 class="fw-bold mb-0"><?= esc($total_reviews ?? 0) ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-warning text-dark h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-white text-warning rounded-circle d-flex align-items-center justify-content-center me-4 shadow" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-users fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-uppercase fw-bold mb-1 opacity-75">Total User</h6>
                        <h2 class="fw-bold mb-0"><?= esc($total_users ?? 0) ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Tabel Semua Tempat Kuliner -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-list text-warning me-2"></i>Semua Tempat Kuliner</h5>
                    <a href="<?= base_url('/admin/reviews') ?>" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-comments me-1"></i> Moderasi Review</a>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($places)): ?>
                        <div class="text-center py-4 text-muted border rounded bg-light">
                            <i class="fa-solid fa-check-circle fa-2x mb-2 text-success"></i>
                            <p class="mb-0">Semua tempat kuliner telah di-review.</p>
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
                                        <?php if($place['status'] == 'pending'): ?>
                                            <button onclick="confirmAction('<?= base_url('/admin/approve/'.$place['id']) ?>', 'Setujui Tempat', 'Apakah Anda yakin ingin menyetujui tempat kuliner ini?')" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i></button>
                                            <button onclick="confirmAction('<?= base_url('/admin/reject/'.$place['id']) ?>', 'Tolak Tempat', 'Tempat kuliner ini akan ditolak.')" class="btn btn-secondary btn-sm"><i class="fa-solid fa-xmark"></i></button>
                                        <?php endif; ?>
                                        <a href="<?= base_url('/admin/places/edit/'.$place['id']) ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-edit me-1"></i> Edit</a>
                                        <button onclick="confirmActionPost('<?= base_url('/admin/places/delete/'.$place['id']) ?>', 'Hapus Tempat', 'Apakah Anda yakin ingin menghapus tempat ini? Data tidak dapat dikembalikan.')" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash me-1"></i> Hapus</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// SweetAlert Confirm Action Function
function confirmAction(url, titleText, textMsg) {
    Swal.fire({
        title: titleText,
        text: textMsg,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Lanjutkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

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
