<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-middle py-3">
                <h5 class="mb-0 text-uppercase align-self-center">Role Matrix Registries</h5>
                <button class="btn btn-sm btn-light disabled" disabled>+ Add New Role</button>
            </div>
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Role Identifier (Slug)</th>
                            <th>Display Label</th>
                            <th>Active Users Headcount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roles as $role): ?>
                        <tr>
                            <td><code><?= esc($role['name']) ?></code></td>
                            <td><?= esc($role['label']) ?></td>
                            <td>
                                <span class="badge bg-info text-dark px-3"><?= $role['user_count'] ?> Active Users</span>
                            </td>
                            <td>
                                <?php if ($role['name'] === 'admin'): ?>
                                    <span class="text-muted small">System Locked</span>
                                <?php else: ?>
                                    <a href="<?= base_url('admin/roles/delete/' . $role['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Are you sure you want to delete this role?');">
                                        Delete
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>