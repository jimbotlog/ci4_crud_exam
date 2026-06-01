<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">SMS Portal</a>
            <div class="ms-auto">
                <a href="<?= base_url('profile') ?>" class="btn btn-sm btn-outline-light">Back to Profile</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title mb-0 text-center text-uppercase">Modify Student Profile Information</h5>
                    </div>
                    <div class="card-body p-4">

                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert alert-danger pb-0">
                                <strong>Please fix the following validation errors:</strong>
                                <ul class="mt-2">
                                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('profile/update') ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>

                            <div class="text-center mb-4">
                                <?php if (!empty($user['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])): ?>
                                    <img src="<?= base_url('uploads/profiles/' . $user['profile_image']) ?>" class="rounded-circle img-thumbnail shadow-sm mb-2" style="width: 120px; height: 120px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="mx-auto bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm mb-2" style="width: 120px; height: 120px; font-size: 3rem; font-weight: bold;">
                                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                                <div class="col-md-6 mx-auto">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Upload New Profile Image (JPG/PNG)</label>
                                    <input type="file" name="profile_image" class="form-control form-control-sm">
                                </div>
                            </div>

                            <hr class="text-muted my-4">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-secondary">Student Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= esc(old('name', $user['name'])) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-secondary">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $user['email'])) ?>" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-secondary">Student Identification ID</label>
                                    <input type="text" name="student_id" class="form-control" value="<?= esc(old('student_id', $user['student_id'])) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-medium text-secondary">Course Program</label>
                                    <input type="text" name="course" class="form-control" value="<?= esc(old('course', $user['course'])) ?>" required>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-medium text-secondary">Year Level</label>
                                    <select name="year_level" class="form-select" required>
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <option value="<?= $i ?>" <?= old('year_level', $user['year_level']) == $i ? 'selected' : '' ?>><?= $i ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-medium text-secondary">Class Section</label>
                                    <input type="text" name="section" class="form-control" value="<?= esc(old('section', $user['section'])) ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-medium text-secondary">Contact Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="<?= esc(old('phone', $user['phone'])) ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-medium text-secondary">Home Base Address Location</label>
                                    <textarea name="address" class="form-control" rows="3" required><?= esc(old('address', $user['address'])) ?></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="<?= base_url('profile') ?>" class="btn btn-light px-4">Cancel</a>
                                <button type="submit" class="btn btn-primary px-5">Save Modifications</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>