<?php
/** @var mysqli $konek */
/** @var string $action */
/** @var string|null $id */

$tiket_edit = null;
$tikets     = null;
$events     = null;

// Pagination
$limit = 10;
$current_page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($current_page - 1) * $limit;
$current_search = $_GET['search'] ?? '';

// HAPUS TIKET (dengan cek foreign key ke order_detail)
if ($action === 'delete' && $id) {
    // Cek apakah tiket sudah dipesan (ada di order_detail)
    $check = mysqli_query($konek, "SELECT COUNT(*) as total FROM order_detail WHERE id_tiket = $id");
    $row = mysqli_fetch_assoc($check);
    if ($row && $row['total'] > 0) {
        $_SESSION['toast'] = [
            'message' => 'Tiket tidak dapat dihapus karena sudah ada yang dipesan oleh pengguna.',
            'type'    => 'warning'
        ];
        header("Location: " . BASE . "/admin/?page=tiket");
        exit;
    }
    
    // Hapus tiket
    $stmt = mysqli_prepare($konek, "DELETE FROM tiket WHERE id_tiket = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $_SESSION['toast'] = ['message' => 'Tiket berhasil dihapus.', 'type' => 'success'];
    header("Location: " . BASE . "/admin/?page=tiket");
    exit;
}

// TAMBAH / EDIT TIKET
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_tiket = trim($_POST['nama_tiket']);
    $harga      = (int) $_POST['harga'];
    $kuota      = (int) $_POST['kuota'];
    $id_event   = (int) $_POST['id_event'];
    $tiket_id   = $_POST['tiket_id'] ?? null;
    
    // Validasi
    if ($kuota < 0) {
        $_SESSION['toast'] = ['message' => 'Kuota tidak boleh negatif.', 'type' => 'danger'];
        header("Location: " . BASE . "/admin/?page=tiket");
        exit;
    }
    
    if ($tiket_id) {
        // Edit
        $stmt = mysqli_prepare($konek, "UPDATE tiket SET nama_tiket=?, harga=?, kuota=?, id_event=? WHERE id_tiket=?");
        mysqli_stmt_bind_param($stmt, "siiii", $nama_tiket, $harga, $kuota, $id_event, $tiket_id);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => 'Tiket berhasil diperbarui.', 'type' => 'success'];
    } else {
        // Tambah
        $stmt = mysqli_prepare($konek, "INSERT INTO tiket (nama_tiket, harga, kuota, id_event) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "siii", $nama_tiket, $harga, $kuota, $id_event);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => 'Tiket berhasil ditambahkan.', 'type' => 'success'];
    }
    header("Location: " . BASE . "/admin/?page=tiket");
    exit;
}

// AMBIL DATA EDIT
if ($action === 'edit' && $id) {
    $stmt = mysqli_prepare($konek, "SELECT * FROM tiket WHERE id_tiket = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $tiket_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// AMBIL SEMUA DATA DENGAN PAGINATION
$total_query = mysqli_query($konek, "SELECT COUNT(*) as total FROM tiket");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

$tikets = mysqli_query($konek, "
    SELECT t.*, e.nama_event
    FROM tiket t
    LEFT JOIN event e ON t.id_event = e.id_event
    ORDER BY t.id_tiket DESC
    LIMIT $limit OFFSET $offset
");

// AMBIL LIST EVENT UNTUK DROPDOWN
$events = mysqli_query($konek, "SELECT id_event, nama_event FROM event ORDER BY nama_event");
?>