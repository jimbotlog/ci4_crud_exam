<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="mb-3">
            <a href="<?= base_url('students') ?>" class="btn btn-sm btn-secondary shadow-sm">← Back to Student List</a>
        </div>

        <div class="card shadow border-0">
            <div class="card-header bg-success text-white py-3 text-center">
                <h5 class="mb-0 text-uppercase">Student Master File Record</h5>
            </div>
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <?php if (!empty($student['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $student['profile_image'])): ?>
                        <img src="<?= base_url('uploads/profiles/' . $student['profile_image']) ?>" class="rounded-circle img-thumbnail shadow-sm mb-2" style="width: 130px; height: 130px; object-fit: cover;">
                    <?php else: ?>
                        <div class="mx-auto bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-2" style="width: 130px; height: 130px; font-size: 3.5rem; font-weight: bold;">
                            <?= strtoupper(substr($student['name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <h3 class="fw-bold mb-0"><?= esc($student['name']) ?></h3>
                    <span class="text-muted small font-monospace"><?= esc($student['student_id']) ?></span>
                </div>

                <hr>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small fw-bold text-uppercase d-block">Email Address</label>
                        <span class="text-dark fs-5"><?= esc($student['email']) ?></span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small fw-bold text-uppercase d-block">Course Program</label>
                        <span class="text-dark fs-5"><?= esc($student['course']) ?></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small fw-bold text-uppercase d-block">Year Level</label>
                        <span class="text-dark fs-5"><?= esc($student['year_level']) ?></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small fw-bold text-uppercase d-block">Section</label>
                        <span class="text-dark fs-5"><?= esc($student['section']) ?></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-muted small fw-bold text-uppercase d-block">Contact Phone</label>
                        <span class="text-dark fs-5"><?= esc($student['phone']) ?></span>
                    </div>
                    <div class="col-md-12">
                        <label class="text-muted small fw-bold text-uppercase d-block">Home Base Address</label>
                        <span class="text-dark fs-5"><?= esc($student['address']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>