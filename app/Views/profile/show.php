<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-8">

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success shadow-sm mb-4"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="card-title mb-0 text-center text-uppercase">Student Information Card Dashboard</h5>
            </div>
            <div class="card-body p-5">
                
                <div class="text-center mb-4">
                    <?php if (!empty($user['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])): ?>
                        <img src="<?= base_url('uploads/profiles/' . $user['profile_image']) ?>" class="rounded-circle img-thumbnail shadow-sm mb-3" style="width: 140px; height: 140px; object-fit: cover;">
                    <?php else: ?>
                        <div class="mx-auto bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 140px; height: 140px; font-size: 3.5rem; font-weight: bold;">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <h3 class="fw-bold mb-1"><?= esc($user['name']) ?></h3>
                    <p class="text-muted tracking-wide font-monospace small mb-0"><?= esc($user['student_id']) ?></p>
                </div>

                <hr class="my-4 text-muted">

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="text-uppercase text-muted fw-bold small d-block">Email Address</label>
                        <span class="fs-5 text-dark"><?= esc($user['email']) ?></span>
                    </div>
                    <div class="col-md-6">
                        <label class="text-uppercase text-muted fw-bold small d-block">Course & Program</label>
                        <span class="fs-5 text-dark"><?= esc($user['course']) ?></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-uppercase text-muted fw-bold small d-block">Year Level</label>
                        <span class="fs-5 text-dark"><?= esc($user['year_level']) ?></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-uppercase text-muted fw-bold small d-block">Class Section</label>
                        <span class="fs-5 text-dark"><?= esc($user['section']) ?></span>
                    </div>
                    <div class="col-md-4">
                        <label class="text-uppercase text-muted fw-bold small d-block">Phone Contact</label>
                        <span class="fs-5 text-dark"><?= esc($user['phone']) ?></span>
                    </div>
                    <div class="col-md-12">
                        <label class="text-uppercase text-muted fw-bold small d-block">Home Address Location</label>
                        <span class="fs-5 text-dark"><?= esc($user['address']) ?></span>
                    </div>
                </div>

                <div class="text-end mt-5">
                    <a href="<?= base_url('profile/edit') ?>" class="btn btn-primary px-5 shadow-sm fw-medium">
                        Modify Dashboard Profile
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>