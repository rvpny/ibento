<?php
/** @var mysqli $konek */
/** @var string $action */
/** @var string|null $id */

$page_num = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$limit = 6;
$offset = ($page_num - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'upcoming'; // upcoming, past, today, all

$where = " WHERE 1=1 ";
$params = [];
$types = "";

// Filter tanggal
$today = date('Y-m-d');
if ($filter === 'upcoming') {
    $where .= " AND e.tanggal >= CURDATE() ";
} elseif ($filter === 'past') {
    $where .= " AND e.tanggal < CURDATE() ";
} elseif ($filter === 'today') {
    $where .= " AND e.tanggal = CURDATE() ";
}
// 'all' tidak tambah filter tanggal

// Search
if ($search !== '') {
    $where .= " AND (e.nama_event LIKE ? OR v.nama_venue LIKE ?) ";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

// Hitung total (tidak berubah)
$countQuery = "
    SELECT COUNT(DISTINCT e.id_event) as total
    FROM event e
    LEFT JOIN venue v ON e.id_venue = v.id_venue
    $where
";
$stmt = mysqli_prepare($konek, $countQuery);
if ($types) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$total_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data dengan subquery (HANYA SATU QUERY)
$query = "
    SELECT e.*, v.nama_venue,
        (SELECT COUNT(*) FROM tiket WHERE id_event = e.id_event AND kuota > 0) as total_tiket_tersedia
    FROM event e
    LEFT JOIN venue v ON e.id_venue = v.id_venue
    $where
    ORDER BY e.tanggal ASC
    LIMIT ? OFFSET ?
";
$stmt = mysqli_prepare($konek, $query);
$params[] = $limit;
$params[] = $offset;
$types .= "ii";
if ($types) mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$events = mysqli_stmt_get_result($stmt);

// Simpan nilai filter untuk ditampilkan di view
$current_filter = $filter;
$current_search = $search;
$current_page = $page_num;