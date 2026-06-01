<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#">SMS Portal</a>
            <div class="ms-auto">
                <span class="navbar-text me-3 text-white">Logged in as: <strong><?= esc($user['name']) ?></strong></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="card-title mb-0 text-center text-uppercase tracking-wide">Student Profile Information</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="text-center mb-4">
                            <?php if (!empty($user['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])): ?>
                                <img src="<?= base_url('uploads/profiles/' . $user['profile_image']) ?>" class="rounded-circle img-thumbnail shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" alt="Profile Picture">
                            <?php else: ?>
                                <div class="mx-auto bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 150px; height: 150px; font-size: 4rem; font-weight: bold;">
                                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            
                            <h3 class="mt-3 mb-0 text-dark fw-bold"><?= esc($user['name']) ?></h3>
                            <p class="text-muted"><?= esc($user['email']) ?></p>
                        </div>

                        <hr class="text-muted my-4">

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted d-block small text-uppercase">Student Identification ID</label>
                                <span class="fw-semibold text-dark fs-5"><?= esc($user['student_id']) ?></span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block small text-uppercase">Course Program</label>
                                <span class="fw-semibold text-dark fs-5"><?= esc($user['course']) ?></span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block small text-uppercase">Year Level</label>
                                <span class="fw-semibold text-dark fs-5"><?= esc($user['year_level']) ?></span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block small text-uppercase">Class Section</label>
                                <span class="fw-semibold text-dark fs-5"><?= esc($user['section']) ?></span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block small text-uppercase">Contact Phone Number</label>
                                <span class="fw-semibold text-dark fs-5"><?= esc($user['phone']) ?></span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block small text-uppercase">Home Base Address Location</label>
                                <span class="fw-semibold text-dark fs-5"><?= esc($user['address']) ?></span>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <a href="<?= base_url('profile/edit') ?>" class="btn btn-primary px-5 py-2 shadow-sm fw-semibold">Edit Profile Information</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>