<?php 
$role = session('user')['role'] ?? 'student'; 
// Contextual color mappings configuration 
$navbarTheme = match($role) {
    'admin'   => 'bg-danger',   // Red theme
    'teacher' => 'bg-success',  // Green theme
    'student' => 'bg-primary',  // Blue theme
    default   => 'bg-dark'
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SMS Application Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark <?= $navbarTheme ?> shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold tracking-wide" href="#">SMS PORTAL</a>
            
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <?php if ($role === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= base_url('admin/users') ?>">Manage Users</a></li>
                        <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= base_url('admin/roles') ?>">System Roles</a></li>
                    <?php elseif ($role === 'teacher'): ?>
                        <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= base_url('dashboard') ?>">Teacher Panel</a></li>
                        <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= base_url('students') ?>">Student List</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link text-white fw-semibold" href="<?= base_url('profile') ?>">My Profile Space</a></li>
                    <?php endif; ?>
                </ul>
                
                <div class="ms-auto d-flex align-items-center">
                    <span class="badge bg-white text-dark text-uppercase me-3 px-3 py-2 fs-6 shadow-sm font-monospace">
                         <?= esc($role) ?>
                    </span>
                    <span class="navbar-text me-3 text-white d-none d-md-inline">Welcome, <strong><?= esc(session('user')['name']) ?></strong></span>
                    <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light px-3 fw-bold shadow-sm">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <?= $this->renderSection('content') ?>
    </div>

</body>
</html>