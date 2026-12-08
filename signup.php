<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require 'config/konek.php';

if (isset($_SESSION['user_id'])) {
    header("Location: " . BASE . "/user/");
    exit;
}

$error  = '';
$sukses = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama']);
    $email   = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirm  = $_POST['konfirm_password'];

    if (empty($nama) || empty($email) || empty($password)) {
        $error = "Semua field wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $konfirm) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        $stmt = mysqli_prepare($konek, "SELECT id_user FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($konek, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'user')");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hash);
            mysqli_stmt_execute($stmt);
            $sukses = "Registrasi berhasil! Silakan login.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Event Tiket</title>
    <link rel="icon" type="image/svg+xml" href="<?= BASE ?>/assets/images/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE ?>/assets/images/favicon.png">
    <link rel="shortcut icon" href="<?= BASE ?>/assets/images/favicon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/auth.css">
</head>
<body>
<div class="container-fluid p-0 h-100">
    <div class="row g-0 h-100">

        <!-- KIRI: Form -->
        <div class="col-md-6 col-12 split-right">
            <div class="form-wrapper">

                <div class="brand">
                    <i class="bi bi-ticket-perforated-fill"></i>
                    <a href="<?= BASE ?>/" class="nav-link">Ibento</a>
                </div>

                <h3>Buat Akun Baru</h3>
                <p class="subtitle">Daftar gratis dan mulai pesan tiket favoritmu</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>
                <?php if ($sukses): ?>
                    <div class="alert alert-success">
                        <?= $sukses ?> <a href="<?= BASE ?>/login.php" style="text-decoration: none;">Login sekarang</a>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Nama kamu"
                               value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="nama@email.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="konfirm_password" class="form-control"
                               placeholder="Ulangi password" required>
                    </div>
                    <button type="submit" class="btn-auth">Daftar Sekarang</button>
                </form>

                <div class="auth-footer">
                    Sudah punya akun? <a href="<?= BASE ?>/login.php">Masuk di sini</a>
                </div>

            </div>
        </div>

        <!-- KANAN: Foto --> 
        <div class="col-lg-6 d-none d-lg-block split-left">
            <div class="split-left-content">
                <h2>Ribuan Event<br>Menunggumu</h2>
                <p>Konser, festival, seminar, dan banyak lagi.<br>Semua ada di sini.</p>
            </div>
        </div>

    </div>
</div>
</body>
</html>