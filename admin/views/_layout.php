<?php
/** @var string $page */
/** @var string $action */
/** @var string $id */
/** @var array|null $toast */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ibento - Admin</title>
    <link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/images/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE ?>/assets/images/favicon.png">
    <link rel="shortcut icon" href="<?= BASE ?>/assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
    <style>
        /* tambahan minor untuk memastikan navbar fixed-top tidak menutup konten */
        body {
            padding-top: 70px;
        }
        .user-greeting {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
        }
        .container {
            max-width: 1400px;
        }
        .main-content {
            min-height: calc(100vh - 200px);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-admin fixed-top">
    <div class="container">
        <a class="navbar-brand brand-logo" href="<?= BASE ?>/">
            <i class="bi bi-ticket-perforated-fill me-2"></i> Ibento Admin
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'dash_a' ? 'active' : '' ?>" href="<?= BASE ?>/admin/?page=dash_a">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'event' ? 'active' : '' ?>" href="<?= BASE ?>/admin/?page=event">
                        <i class="bi bi-calendar-event me-1"></i> Event
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'venue' ? 'active' : '' ?>" href="<?= BASE ?>/admin/?page=venue">
                        <i class="bi bi-geo-alt me-1"></i> Venue
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'tiket' ? 'active' : '' ?>" href="<?= BASE ?>/admin/?page=tiket">
                        <i class="bi bi-ticket me-1"></i> Tiket
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'voucher' ? 'active' : '' ?>" href="<?= BASE ?>/admin/?page=voucher">
                        <i class="bi bi-tag me-1"></i> Voucher
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $page === 'laporan' ? 'active' : '' ?>" href="<?= BASE ?>/admin/?page=laporan">
                        <i class="bi bi-bar-chart me-1"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
    <a class="nav-link <?= $page === 'user' ? 'active' : '' ?>" href="<?= BASE ?>/admin/?page=user">
        <i class="bi bi-people"></i> User
    </a>
</li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="user-greeting">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_nama'] ?? 'Admin') ?>
                </span>
                <a href="<?= BASE ?>/logout.php" class="btn btn-logout btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Konten Utama -->
<main class="main-content">
    <div class="container py-4">
        <!-- Toast Notification -->
        <?php if ($toast && isset($toast['message'])): ?>
            <div class="alert alert-<?= $toast['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show mb-4" role="alert">
                <?= htmlspecialchars($toast['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Halaman Dinamis -->
        <?php
        $viewFile = __DIR__ . "/{$page}.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
        }
        ?>
    </div>
</main>

<!-- Footer -->
<footer class="footer-admin">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="brand-logo">
                    <i class="bi bi-ticket-perforated-fill"></i> Ibento
                </div>
                <p class="footer-sub">Platform tiket event terpercaya.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="footer-sub mb-0">&copy; 2026 Ibento. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar-admin');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
</script>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="confirmDeleteMessage">Apakah Anda yakin ingin menghapus data ini?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteButton">Hapus</button>
            </div>
        </div>
    </div>
</div>

<script>
    let deleteUrl = '';
    function confirmDelete(url, message) {
        deleteUrl = url;
        document.getElementById('confirmDeleteMessage').innerText = message || 'Apakah Anda yakin ingin menghapus data ini?';
        const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
        modal.show();
    }
    document.getElementById('confirmDeleteButton').onclick = function() {
        if (deleteUrl) window.location.href = deleteUrl;
    };
</script>

</body>
</html>