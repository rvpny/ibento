<?php
/** @var mysqli $konek */
/** @var string $action */
/** @var string|null $id */

$venue_edit = null;

// PAGINATION
$limit = 10;
$current_page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($current_page - 1) * $limit;
$current_search = $_GET['search'] ?? '';

// HAPUS VENUE
if ($action === 'delete' && $id) {
    // Cek apakah venue masih dipakai event
    $check = mysqli_query($konek, "SELECT COUNT(*) as total FROM event WHERE id_venue = $id");
    $row = mysqli_fetch_assoc($check);
    if ($row && $row['total'] > 0) {
        $_SESSION['toast'] = [
            'message' => 'Venue tidak dapat dihapus karena masih digunakan oleh event.',
            'type' => 'warning'
        ];
    } else {
        $stmt = mysqli_prepare($konek, "DELETE FROM venue WHERE id_venue = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => 'Venue berhasil dihapus.', 'type' => 'success'];
    }
    header("Location: " . BASE . "/admin/?page=venue");
    exit;
}

// TAMBAH / EDIT VENUE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $kapasitas = (int) $_POST['kapasitas'];
    $venue_id = $_POST['venue_id'] ?? null;

    if ($venue_id) {
        $stmt = mysqli_prepare($konek, "UPDATE venue SET nama_venue=?, alamat=?, kapasitas=? WHERE id_venue=?");
        mysqli_stmt_bind_param($stmt, "ssii", $nama, $alamat, $kapasitas, $venue_id);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => 'Venue berhasil diperbarui.', 'type' => 'success'];
    } else {
        $stmt = mysqli_prepare($konek, "INSERT INTO venue (nama_venue, alamat, kapasitas) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssi", $nama, $alamat, $kapasitas);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => 'Venue berhasil ditambahkan.', 'type' => 'success'];
    }
    header("Location: " . BASE . "/admin/?page=venue");
    exit;
}

// AMBIL DATA EDIT
if ($action === 'edit' && $id) {
    $stmt = mysqli_prepare($konek, "SELECT * FROM venue WHERE id_venue = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $venue_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// AMBIL SEMUA DATA DENGAN PAGINATION
$total_query = mysqli_query($konek, "SELECT COUNT(*) as total FROM venue");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

$venues = mysqli_query($konek, "SELECT * FROM venue ORDER BY id_venue DESC LIMIT $limit OFFSET $offset");
?>