<?php
/** @var mysqli $konek */

// ambil list event untuk filter
$list_event = mysqli_query($konek, "SELECT id_event, nama_event FROM event ORDER BY tanggal DESC");

$id_event_filter = $_GET['id_event'] ?? null;
$attendees       = null;

if ($id_event_filter) {
    $stmt = mysqli_prepare($konek, "
        SELECT 
            a.kode_tiket,
            a.status_checkin,
            a.waktu_checkin,
            t.nama_tiket,
            u.nama as nama_user
        FROM attendee a
        JOIN order_detail od ON a.id_detail = od.id_detail
        JOIN tiket t ON od.id_tiket = t.id_tiket
        JOIN orders o ON od.id_order = o.id_order
        JOIN users u ON o.id_user = u.id_user
        WHERE t.id_event = ?
        ORDER BY a.status_checkin ASC, a.id_attendee ASC
    ");
    mysqli_stmt_bind_param($stmt, "i", $id_event_filter);
    mysqli_stmt_execute($stmt);
    $attendees = mysqli_stmt_get_result($stmt);
}