<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require 'config/konek.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') header("Location: " . BASE . "/admin/");
    elseif ($_SESSION['user_role'] === 'petugas') header("Location: " . BASE . "/petugas/");
    else header("Location: " . BASE . "/user/");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($konek, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id_user'];
        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['toast']     = [
            'message' => 'Berhasil masuk! Selamat datang, ' . $user['nama'] . '.',
            'type'    => 'success'
        ];

        if ($user['role'] === 'admin') header("Location: " . BASE . "/admin/");
        elseif ($user['role'] === 'petugas') header("Location: " . BASE . "/petugas/");
        else header("Location: " . BASE . "/user/");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Event Tiket</title>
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

        <!-- KIRI: Foto -->
        <div class="col-lg-6 d-none d-lg-block split-left">
            <div class="split-left-content">
                <h2>Temukan Event<br>Terbaik Untukmu</h2>
                <p>Pesan tiket konser, seminar, festival,<br>dan ratusan event seru lainnya.</p>
            </div>
        </div>

        <!-- KANAN: Form -->
        <div class="col-lg-6 col-12 split-right">
            <div class="form-wrapper">

                <div class="brand">
                    <i class="bi bi-ticket-perforated-fill"></i>
                    <a href="<?= BASE ?>/" class="nav-link">Ibento</a>
                </div>

                <h3>Selamat Datang</h3>
                <p class="subtitle">Masuk ke akun kamu untuk melanjutkan</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="nama@email.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn-auth">Masuk</button>
                </form>

                <div class="auth-footer">
                    Belum punya akun? <a href="<?= BASE ?>/signup.php">Daftar sekarang</a>
                </div>

            </div>
        </div>

    </div>
</div>
</body>
</html>