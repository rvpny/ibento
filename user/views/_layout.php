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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ibento</title>
    <link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/images/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE ?>/assets/images/favicon.png">
    <link rel="shortcut icon" href="<?= BASE ?>/assets/images/favicon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/user.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-user fixed-top">
        <div class="container">
            <a class="navbar-brand brand-logo" href="<?= BASE ?>/">
                <i class="bi bi-ticket-perforated-fill"></i> Ibento
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item">
                        <a href="<?= BASE ?>/user/?page=dashboard" class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE ?>/user/?page=event"
                            class="nav-link <?= $page === 'event' ? 'active' : '' ?>">Event</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'cart' ? 'active' : '' ?>" href="<?= BASE ?>/user/?page=cart">Keranjang
                            <?php if (!empty($_SESSION['cart'])): ?>
                                <span class="badge bg-danger rounded-pill"><?= count($_SESSION['cart']) ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE ?>/user/?page=order"
                            class="nav-link <?= $page === 'order' ? 'active' : '' ?>">Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= BASE ?>/user/?page=tiket"
                            class="nav-link <?= $page === 'tiket' ? 'active' : '' ?>">Tiket Saya</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span class="user-greeting">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($_SESSION['user_nama']) ?>
                    </span>
                    <a href="<?= BASE ?>/logout.php" class="btn btn-logout btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'expired'): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            Event sudah lewat, tidak dapat memesan tiket.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- KONTEN -->
    <div class="user-content">
        <div class="container py-4">
            <?php
            $view = __DIR__ . "/{$page}.php";
            if (file_exists($view)) {
                require $view;
            } else {
                echo "<div class='alert alert-warning'>Halaman tidak ditemukan.</div>";
            }
            ?>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer-user">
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
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar-user');
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });
    </script>
    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3000">
            <div class="toast-header">
                <i class="bi bi-bell-fill me-2"></i>
                <strong class="me-auto">Notifikasi</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body"></div>
        </div>
    </div>

    <script>
        // Tampilkan toast jika ada flash message
        <?php if ($toast): ?>
            const toastEl = document.getElementById('liveToast');
            const toastBody = toastEl.querySelector('.toast-body');
            toastBody.textContent = <?= json_encode($toast['message']) ?>;
            toastEl.classList.add('bg-<?= $toast['type'] === 'success' ? 'success' : 'danger' ?>', 'text-white');
            const toast = new bootstrap.Toast(toastEl, {
                autohide: true,
                delay: 3000
            });
            toast.show();
        <?php endif; ?>
    </script>
</body>

</html>