<?php
/** @var mysqli $konek */
/** @var string $action */
/** @var string|null $id */

$voucher_edit = null;
$vouchers     = null;

// HAPUS
if ($action === 'delete' && $id) {
    $stmt = mysqli_prepare($konek, "DELETE FROM voucher WHERE id_voucher = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: " . BASE . "/admin/?page=voucher");
    exit;
}

// TAMBAH / EDIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_voucher = trim($_POST['kode_voucher']);
    $potongan     = (int) $_POST['potongan'];
    $kuota        = (int) $_POST['kuota'];
    $status       = $_POST['status'];

    if ($id) {
        $stmt = mysqli_prepare($konek, "UPDATE voucher SET kode_voucher=?, potongan=?, kuota=?, status=? WHERE id_voucher=?");
        mysqli_stmt_bind_param($stmt, "siisi", $kode_voucher, $potongan, $kuota, $status, $id);
    } else {
        $stmt = mysqli_prepare($konek, "INSERT INTO voucher (kode_voucher, potongan, kuota, status) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siis", $kode_voucher, $potongan, $kuota, $status);
    }
    mysqli_stmt_execute($stmt);
    header("Location: " . BASE . "/admin/?page=voucher");
    exit;
}

// AMBIL DATA EDIT
if ($action === 'edit' && $id) {
    $stmt = mysqli_prepare($konek, "SELECT * FROM voucher WHERE id_voucher = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $voucher_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// AMBIL SEMUA DATA
$vouchers = mysqli_query($konek, "SELECT * FROM voucher ORDER BY id_voucher DESC");