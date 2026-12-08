<?php
/** @var mysqli $konek */

$id_user = $_SESSION['user_id'];

$tikets_user = mysqli_query($konek, "
    SELECT 
        a.kode_tiket,
        a.status_checkin,
        a.waktu_checkin,
        t.nama_tiket,
        t.harga,
        e.nama_event,
        e.tanggal,
        e.jam_mulai,
        e.jam_selesai,
        v.nama_venue
    FROM attendee a
    JOIN order_detail od ON a.id_detail = od.id_detail
    JOIN tiket t ON od.id_tiket = t.id_tiket
    JOIN orders o ON od.id_order = o.id_order
    JOIN event e ON t.id_event = e.id_event
    JOIN venue v ON e.id_venue = v.id_venue
    WHERE o.id_user = $id_user
    ORDER BY o.tanggal_order DESC
");