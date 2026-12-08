<?php
/** @var mysqli $konek */
/** @var int $id_user (dari session) */

$id_user = $_SESSION['user_id'];

// 1. Total pesanan (jumlah order)
$result = mysqli_query($konek, "SELECT COUNT(*) as total FROM orders WHERE id_user = $id_user");
$total_order = mysqli_fetch_assoc($result)['total'];

// 2. Total tiket yang dibeli (dari order_detail)
$result = mysqli_query($konek, "
    SELECT SUM(od.qty) as total_tiket 
    FROM order_detail od
    JOIN orders o ON od.id_order = o.id_order
    WHERE o.id_user = $id_user
");
$total_tiket = mysqli_fetch_assoc($result)['total_tiket'] ?? 0;

// 3. Event mendatang yang user sudah beli tiket (join event, tiket, order_detail, orders)
$upcoming_events = mysqli_query($konek, "
    SELECT DISTINCT e.id_event, e.nama_event, e.tanggal, e.jam_mulai, e.jam_selesai, e.poster_event, v.nama_venue
    FROM event e
    JOIN tiket t ON e.id_event = t.id_event
    JOIN order_detail od ON t.id_tiket = od.id_tiket
    JOIN orders o ON od.id_order = o.id_order
    JOIN venue v ON e.id_venue = v.id_venue
    WHERE o.id_user = $id_user AND e.tanggal >= CURDATE()
    ORDER BY e.tanggal ASC
    LIMIT 5
");

// 4. Riwayat 5 pesanan terakhir (dengan total tiket & total harga)
$recent_orders = mysqli_query($konek, "
    SELECT o.id_order, o.tanggal_order, o.total, o.status,
           COUNT(od.id_detail) as total_tiket
    FROM orders o
    LEFT JOIN order_detail od ON o.id_order = od.id_order
    WHERE o.id_user = $id_user
    GROUP BY o.id_order
    ORDER BY o.tanggal_order DESC
    LIMIT 5
");