<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0 mb-4">
            <div class="card-header bg-dark text-white py-3">
                <h5 class="mb-0 text-uppercase tracking-wider">
                    Authorized Management Portal Hub
                </h5>
            </div>
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <?php if (!empty($user['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])): ?>
                            <img src="<?= base_url('uploads/profiles/' . $user['profile_image']) ?>" class="rounded-circle img-thumbnail shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                        <?php else: ?>
                            <div class="mx-auto bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 150px; height: 150px; font-size: 4rem; font-weight: bold;">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <h2 class="fw-bold text-dark mb-1">Welcome back, <?= esc($user['name']) ?>!</h2>
                        <p class="text-muted mb-3 font-monospace">Account Node: <?= esc($user['email']) ?></p>
                        
                        <div class="alert alert-light border border-secondary-subtle d-inline-block py-2 px-3 mb-0 shadow-sm">
                            Security Authority Workspace Privilege Matrix: 
                            <span class="badge bg-dark text-uppercase ms-1 px-3 py-2 font-monospace"><?= esc(session('user')['role']) ?></span>
                        </div>
                    </div>
                </div>

                <hr class="my-5 text-muted">

                <h4 class="fw-semibold text-secondary mb-4">Quick Operational Administrative Links</h4>
                <div class="row g-3">
                    <?php if (session('user')['role'] === 'admin'): ?>
                        <div class="col-md-6">
                            <div class="p-4 bg-danger-subtle rounded-3 border border-danger-subtle shadow-sm h-100">
                                <h5 class="fw-bold text-danger">User Matrix Access Map</h5>
                                <p class="text-muted small mb-3">Adjust user classifications, re-assign authority scopes, and update system profiles.</p>
                                <a href="<?= base_url('admin/users') ?>" class="btn btn-sm btn-danger px-3 fw-medium shadow-sm">Open User Manager →</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 bg-dark-subtle rounded-3 border border-secondary-subtle shadow-sm h-100">
                                <h5 class="fw-bold text-dark">System Authorization Blueprints</h5>
                                <p class="text-muted small mb-3">Establish structural core role blueprints and audit live connected headcount metrics.</p>
                                <a href="<?= base_url('admin/roles') ?>" class="btn btn-sm btn-dark px-3 fw-medium shadow-sm">Manage Role Matrix →</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="col-md-12">
                            <div class="p-4 bg-success-subtle rounded-3 border border-success-subtle shadow-sm">
                                <h5 class="fw-bold text-success">Student Directory Logs</h5>
                                <p class="text-muted small mb-3">Audit structural academic listings, look up information sheets, and configure programmatic profiles.</p>
                                <button class="btn btn-sm btn-success px-4 fw-medium shadow-sm" disabled>Open Student Directory (Exam Module)</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>