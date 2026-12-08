<?php
/** @var mysqli $konek */
/** @var string|null $id */

$event = null;
$tikets = null;

if ($id) {
    $stmt = mysqli_prepare($konek, "SELECT e.*, v.nama_venue FROM event e LEFT JOIN venue v ON e.id_venue = v.id_venue WHERE e.id_event = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($event) {
        $stmt = mysqli_prepare($konek, "SELECT * FROM tiket WHERE id_event = ? AND kuota > 0");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $tikets = mysqli_stmt_get_result($stmt);
    }
}

$event_has_started = false;
if ($event) {
    $event_has_started = is_event_started($event['tanggal'], $event['jam_mulai']);
}
?>