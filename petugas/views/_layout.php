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
    <title>Ibento - Petugas</title>
    <link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/images/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE ?>/assets/images/favicon.png">
    <link rel="shortcut icon" href="<?= BASE ?>/assets/images/favicon.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #6c3baa;
            --primary-dark: #5a2e95;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding-top: 70px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        /* Navbar */
        .navbar-petugas {
            background: rgba(20, 10, 40, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.7rem 0;
        }

        .navbar-petugas .navbar-brand {
            font-weight: 800;
            color: white;
            font-size: 1.3rem;
        }

        .navbar-petugas .navbar-brand i {
            color: var(--primary);
        }

        .navbar-petugas .nav-link {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            border-radius: 8px;
            transition: 0.2s;
            padding: 0.5rem 1rem;
        }

        .navbar-petugas .nav-link:hover,
        .navbar-petugas .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 8px;
            transition: 0.2s;
        }

        .btn-logout:hover {
            background: rgba(255, 80, 80, 0.3);
            border-color: rgba(255, 80, 80, 0.5);
            color: white;
        }

        /* Footer */
        .footer-petugas {
            background: #0f0a1e;
            color: white;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }

        .footer-sub {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            margin-top: 0.4rem;
        }

        /* Card & Table */
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .table th {
            background: #f8fafc;
            font-weight: 600;
            border-bottom-width: 1px;
        }

        .badge {
            font-weight: 500;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-petugas fixed-top">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE ?>/petugas/">
                <i class="bi bi-ticket-perforated-fill me-2"></i> Ibento Petugas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#petugasNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="petugasNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'checkin' ? 'active' : '' ?>" href="<?= BASE ?>/petugas/?page=checkin">
                            <i class="bi bi-check-circle me-1"></i> Check-in
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'attendee' ? 'active' : '' ?>" href="<?= BASE ?>/petugas/?page=attendee">
                            <i class="bi bi-people me-1"></i> Attendee
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-white-50">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_nama'] ?? 'Petugas') ?>
                    </span>
                    <a href="<?= BASE ?>/logout.php" class="btn btn-logout btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php
        $viewFile = __DIR__ . "/{$page}.php";
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo '<div class="alert alert-warning">Halaman tidak ditemukan.</div>';
        }
        ?>
    </main>

    <footer class="footer-petugas">
        <div class="container text-center">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start">
                    <div class="brand-logo" style="color:white; font-size:1rem;">
                        <i class="bi bi-ticket-perforated-fill"></i> Ibento
                    </div>
                    <p class="footer-sub mb-0">Platform tiket event terpercaya.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="footer-sub mb-0">&copy; <?= date('Y') ?> Ibento. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
        <?php if ($toast && isset($toast['message'])): ?>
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