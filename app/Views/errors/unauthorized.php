<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>403 - Access Forbidden</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="container text-center">
        <div class="card shadow border-0 mx-auto" style="max-width: 500px;">
            <div class="card-body p-5">
                <h1 class="display-1 text-danger fw-bold">403</h1>
                <h3 class="mb-3 text-dark fw-semibold">Unauthorized Access Route</h3>
                <p class="text-muted">You lack the security roles required to view this module page asset.</p>
                
                <div class="alert alert-secondary py-2 border-0 my-4">
                    Your Authenticated Active Role: 
                    <strong class="text-uppercase text-danger"><?= esc(session('user')['role'] ?? 'Guest') ?></strong>
                </div>

                <?php 
                    $role = session('user')['role'] ?? '';
                    $backUrl = match($role) {
                        'admin', 'teacher' => base_url('dashboard'),
                        'student'          => base_url('student/dashboard'),
                        default            => base_url('login')
                    };
                ?>
                <a href="<?= $backUrl ?>" class="btn btn-primary shadow-sm px-4">
                    Return to Safe Dashboard Hub
                </a>
            </div>
        </div>
    </div>
</body>
</html>