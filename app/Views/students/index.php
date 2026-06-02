<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0 text-uppercase tracking-wider">Registered Student Directory Console</h5>
            </div>
            <div class="card-body p-4">
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Course & Section</th>
                                <th>Phone</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($students)): ?>
                                <?php foreach ($students as $stu): ?>
                                <tr>
                                    <td><code class="text-dark fw-bold"><?= esc($stu['student_id']) ?></code></td>
                                    <td><strong><?= esc($stu['name']) ?></strong></td>
                                    <td><?= esc($stu['email']) ?></td>
                                    <td><?= esc($stu['course']) ?> - <?= esc($stu['section']) ?></td>
                                    <td><?= esc($stu['phone']) ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('students/show/' . $stu['id']) ?>" class="btn btn-sm btn-outline-success px-3">
                                            View File Card
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No student records found inside the database map workspace.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>