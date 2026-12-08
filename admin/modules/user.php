<?php
/** @var mysqli $konek */
/** @var string $action */
/** @var string|null $id */

$users = null;
$user_edit = null;
$error = null;

// HAPUS USER
if ($action === 'delete' && $id) {
    // Cek jangan hapus diri sendiri
    if ($id == $_SESSION['user_id']) {
        $_SESSION['toast'] = ['message' => 'Tidak bisa menghapus akun sendiri.', 'type' => 'danger'];
        header("Location: " . BASE . "/admin/?page=user");
        exit;
    }
    $stmt = mysqli_prepare($konek, "DELETE FROM users WHERE id_user = ? AND role IN ('admin','petugas')");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['toast'] = ['message' => 'User berhasil dihapus.', 'type' => 'success'];
    header("Location: " . BASE . "/admin/?page=user");
    exit;
}

// TAMBAH / EDIT USER (hanya admin & petugas, bukan user biasa)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $role = $_POST['role']; // admin / petugas
    $password = $_POST['password'] ?? '';
    $user_id = $_POST['user_id'] ?? null;

    // Validasi email unik (kecuali untuk edit user yang sama)
    $cek = mysqli_query($konek, "SELECT id_user FROM users WHERE email = '$email'");
    if ($user_id) {
        mysqli_query($konek, "SELECT id_user FROM users WHERE email = '$email' AND id_user != $user_id");
    }
    if (mysqli_num_rows($cek) > 0 && (!$user_id || ($user_id && mysqli_num_rows(mysqli_query($konek, "SELECT id_user FROM users WHERE email = '$email' AND id_user != $user_id")) > 0))) {
        $error = "Email sudah terdaftar!";
    } else {
        if ($user_id) {
            // EDIT
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($konek, "UPDATE users SET nama=?, email=?, password=?, role=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, "ssssi", $nama, $email, $hash, $role, $user_id);
            } else {
                $stmt = mysqli_prepare($konek, "UPDATE users SET nama=?, email=?, role=? WHERE id_user=?");
                mysqli_stmt_bind_param($stmt, "sssi", $nama, $email, $role, $user_id);
            }
            mysqli_stmt_execute($stmt);
            $_SESSION['toast'] = ['message' => 'User berhasil diupdate.', 'type' => 'success'];
        } else {
            // TAMBAH
            if (empty($password)) {
                $error = "Password wajib diisi untuk user baru.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = mysqli_prepare($konek, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hash, $role);
                mysqli_stmt_execute($stmt);
                $_SESSION['toast'] = ['message' => 'User baru berhasil ditambahkan.', 'type' => 'success'];
            }
        }
        if (!$error) {
            header("Location: " . BASE . "/admin/?page=user");
            exit;
        }
    }
}

// AMBIL DATA EDIT
if ($action === 'edit' && $id) {
    $stmt = mysqli_prepare($konek, "SELECT * FROM users WHERE id_user = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $user_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// AMBIL SEMUA USER (admin & petugas)
$users = mysqli_query($konek, "SELECT * FROM users WHERE role IN ('admin','petugas') ORDER BY id_user DESC");
?>