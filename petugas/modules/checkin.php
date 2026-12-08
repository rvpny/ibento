<?php

/** @var mysqli $konek */
/** @var string $action */

$checkin_result = null;
$checkin_error  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_tiket = trim($_POST['kode_tiket']);

    // Ambil semua data attendee + event + status order
    $stmt = mysqli_prepare($konek, "
        SELECT a.*, t.nama_tiket, e.nama_event, e.tanggal, e.jam_mulai, e.jam_selesai, o.status as order_status
        FROM attendee a
        JOIN order_detail od ON a.id_detail = od.id_detail
        JOIN tiket t ON od.id_tiket = t.id_tiket
        JOIN event e ON t.id_event = e.id_event
        JOIN orders o ON od.id_order = o.id_order
        WHERE a.kode_tiket = ?
    ");
    mysqli_stmt_bind_param($stmt, "s", $kode_tiket);
    mysqli_stmt_execute($stmt);
    $attendee = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$attendee) {
        $checkin_error = "Kode tiket tidak ditemukan!";
    } elseif ($attendee['order_status'] !== 'paid') {
        $checkin_error = "Tiket belum terbayar (status: " . ucfirst($attendee['order_status']) . "). Tidak dapat check-in.";
    } elseif ($attendee['status_checkin'] === 'sudah') {
        $checkin_error = "Tiket sudah digunakan pada " . date('d M Y H:i', strtotime($attendee['waktu_checkin']));
    } else {
        // Validasi tanggal event: hanya bisa check-in pada hari event berlangsung
        $today = date('Y-m-d');
        $event_date = $attendee['tanggal'];
        $event_start = strtotime($event_date . ' ' . $attendee['jam_mulai']);
        $event_end = strtotime($event_date . ' ' . $attendee['jam_selesai']);
        $now = time();

        if ($event_date != $today) {
            $checkin_error = "Check-in hanya dapat dilakukan pada hari event berlangsung, yaitu " . date('d M Y', strtotime($event_date)) . ".";
        } elseif ($now < $event_start) {
            $checkin_error = "Event belum dimulai. Check-in dapat dilakukan mulai pukul " . $attendee['jam_mulai'] . ".";
        } elseif ($now > $event_end) {
            $checkin_error = "Event sudah selesai, tidak dapat check-in.";
        } else {
            // Update status check-in
            $stmt = mysqli_prepare($konek, "UPDATE attendee SET status_checkin='sudah', waktu_checkin=NOW() WHERE kode_tiket=?");
            mysqli_stmt_bind_param($stmt, "s", $kode_tiket);
            mysqli_stmt_execute($stmt);

            $checkin_result = [
                'kode_tiket'    => $attendee['kode_tiket'],
                'nama_tiket'    => $attendee['nama_tiket'],
                'nama_event'    => $attendee['nama_event'],
                'tanggal'       => $attendee['tanggal'],
                'waktu_checkin' => date('Y-m-d H:i:s')
            ];
            $_SESSION['toast'] = ['message' => 'Check-in berhasil!', 'type' => 'success'];
        }
    }

    if ($checkin_error) {
        $_SESSION['toast'] = ['message' => $checkin_error, 'type' => 'danger'];
    }

    header("Location: " . BASE . "/petugas/?page=checkin");
    exit;
}
?>