<?php
/** @var mysqli $konek */
/** @var string $action */
/** @var string|null $id */

$event_edit = null;
$venues     = null;

// Pagination
$limit = 10;
$current_page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($current_page - 1) * $limit;
$current_search = $_GET['search'] ?? '';

// HAPUS EVENT
if ($action === 'delete' && $id) {
    // Cek apakah event memiliki tiket yang sudah terjual (terkait order_detail)
    $check = mysqli_query($konek, "
        SELECT COUNT(od.id_detail) as total_terjual
        FROM tiket t
        JOIN order_detail od ON t.id_tiket = od.id_tiket
        WHERE t.id_event = $id
    ");
    $row = mysqli_fetch_assoc($check);
    if ($row && $row['total_terjual'] > 0) {
        $_SESSION['toast'] = [
            'message' => 'Event tidak dapat dihapus karena sudah ada tiket yang terjual. Data ini diperlukan untuk laporan dan riwayat user.',
            'type'    => 'warning'
        ];
        header("Location: " . BASE . "/admin/?page=event");
        exit;
    }

    // Jika tidak ada tiket terjual, hapus tiket-tiket event terlebih dahulu
    mysqli_query($konek, "DELETE FROM tiket WHERE id_event = $id");

    // Hapus file poster
    $res = mysqli_query($konek, "SELECT poster_event FROM event WHERE id_event = $id");
    $row = mysqli_fetch_assoc($res);
    if ($row && $row['poster_event'] && file_exists($_SERVER['DOCUMENT_ROOT'] . BASE . '/uploads/' . $row['poster_event'])) {
        unlink($_SERVER['DOCUMENT_ROOT'] . BASE . '/uploads/' . $row['poster_event']);
    }

    // Hapus event
    $stmt = mysqli_prepare($konek, "DELETE FROM event WHERE id_event = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $_SESSION['toast'] = ['message' => 'Event berhasil dihapus.', 'type' => 'success'];
    header("Location: " . BASE . "/admin/?page=event");
    exit;
}

// TAMBAH / EDIT EVENT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_event  = trim($_POST['nama_event']);
    $deskripsi   = trim($_POST['deskripsi']);
    $tanggal     = $_POST['tanggal'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $id_venue    = (int) $_POST['id_venue'];
    $poster      = null;

    // Validasi tanggal tidak boleh kurang dari hari ini
    if (strtotime($tanggal) < strtotime(date('Y-m-d'))) {
        $_SESSION['toast'] = ['message' => 'Tanggal event tidak boleh kurang dari hari ini.', 'type' => 'danger'];
        header("Location: " . BASE . "/admin/?page=event");
        exit;
    }

    // Upload poster
    if (!empty($_FILES['poster_event']['name'])) {
        $ext    = pathinfo($_FILES['poster_event']['name'], PATHINFO_EXTENSION);
        $poster = uniqid('poster_') . '.' . $ext;
        move_uploaded_file($_FILES['poster_event']['tmp_name'], __DIR__ . '/../../uploads/' . $poster);
    }

    if ($id) {
        // Edit: jika tidak upload poster baru, pakai yang lama
        if (!$poster) {
            $res    = mysqli_query($konek, "SELECT poster_event FROM event WHERE id_event = $id");
            $poster = mysqli_fetch_assoc($res)['poster_event'];
        }
        $stmt = mysqli_prepare($konek, "UPDATE event SET nama_event=?, deskripsi=?, tanggal=?, jam_mulai=?, jam_selesai=?, poster_event=?, id_venue=? WHERE id_event=?");
        mysqli_stmt_bind_param($stmt, "ssssssii", $nama_event, $deskripsi, $tanggal, $jam_mulai, $jam_selesai, $poster, $id_venue, $id);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => 'Event berhasil diperbarui.', 'type' => 'success'];
    } else {
        // Tambah
        $stmt = mysqli_prepare($konek, "INSERT INTO event (nama_event, deskripsi, tanggal, jam_mulai, jam_selesai, poster_event, id_venue) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssssi", $nama_event, $deskripsi, $tanggal, $jam_mulai, $jam_selesai, $poster, $id_venue);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => 'Event berhasil ditambahkan.', 'type' => 'success'];
    }
    header("Location: " . BASE . "/admin/?page=event");
    exit;
}

// AMBIL DATA EDIT
if ($action === 'edit' && $id) {
    $stmt = mysqli_prepare($konek, "SELECT * FROM event WHERE id_event = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $event_edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// AMBIL SEMUA DATA DENGAN PAGINATION
$total_query = mysqli_query($konek, "SELECT COUNT(*) as total FROM event");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_pages = ceil($total_data / $limit);

$events = mysqli_query($konek, "
    SELECT e.*, v.nama_venue 
    FROM event e
    LEFT JOIN venue v ON e.id_venue = v.id_venue
    ORDER BY e.tanggal DESC
    LIMIT $limit OFFSET $offset
");

// AMBIL LIST VENUE UNTUK DROPDOWN
$venues = mysqli_query($konek, "SELECT * FROM venue ORDER BY nama_venue");
?>