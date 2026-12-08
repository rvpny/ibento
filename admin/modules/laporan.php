<?php
/** @var mysqli $konek */
/** @var string $action */

// filter tanggal
$tgl_dari  = $_GET['dari'] ?? date('Y-m-01');  // default awal bulan ini
$tgl_sampai = $_GET['sampai'] ?? date('Y-m-d'); // default hari ini

// TOTAL STATISTIK
$total_order     = mysqli_fetch_assoc(mysqli_query($konek, "SELECT COUNT(*) as total FROM orders"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($konek, "SELECT SUM(total) as total FROM orders WHERE status = 'paid'"))['total'] ?? 0;
$total_attendee  = mysqli_fetch_assoc(mysqli_query($konek, "SELECT COUNT(*) as total FROM attendee WHERE status_checkin = 'sudah'"))['total'];

// TRANSAKSI dengan filter tanggal
$stmt = mysqli_prepare($konek, "
    SELECT 
        o.id_order,
        o.tanggal_order,
        o.total,
        o.status,
        u.nama as nama_user,
        COUNT(od.id_detail) as total_tiket,
        v.kode_voucher
    FROM orders o
    JOIN users u ON o.id_user = u.id_user
    LEFT JOIN order_detail od ON o.id_order = od.id_order
    LEFT JOIN voucher v ON o.id_voucher = v.id_voucher
    WHERE DATE(o.tanggal_order) BETWEEN ? AND ?
    GROUP BY o.id_order
    ORDER BY o.tanggal_order DESC
");
mysqli_stmt_bind_param($stmt, "ss", $tgl_dari, $tgl_sampai);
mysqli_stmt_execute($stmt);
$transaksi = mysqli_stmt_get_result($stmt);

// UPDATE STATUS ORDER (hanya jika ada POST dengan update_status)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $id_order = (int) $_POST['id_order'];
    $status = $_POST['status'];
    
    // Validasi status hanya boleh pending, paid, cancel
    if (in_array($status, ['pending', 'paid', 'cancel'])) {
        $stmt = mysqli_prepare($konek, "UPDATE orders SET status = ? WHERE id_order = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id_order);
        mysqli_stmt_execute($stmt);
        $_SESSION['toast'] = ['message' => "Status order #$id_order diubah menjadi $status.", 'type' => 'success'];
    } else {
        $_SESSION['toast'] = ['message' => "Status tidak valid.", 'type' => 'danger'];
    }
    header("Location: " . BASE . "/admin/?page=laporan");
    exit;
}   

// TIKET TERJUAL PER EVENT
$tiket_terjual = mysqli_query($konek, "
    SELECT 
        e.nama_event,
        t.nama_tiket,
        SUM(od.qty) as total_terjual,
        SUM(od.subtotal) as total_pendapatan
    FROM order_detail od
    JOIN tiket t ON od.id_tiket = t.id_tiket
    JOIN event e ON t.id_event = e.id_event
    JOIN orders o ON od.id_order = o.id_order
    GROUP BY t.id_tiket
    ORDER BY total_terjual DESC
");