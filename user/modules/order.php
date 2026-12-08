<?php
/** @var mysqli $konek */
/** @var string $action */
/** @var string|null $id */
/** @var string|null $id_order */

$tikets      = null;
$event       = null;
$orders      = null;
$order_error = null;

// ── HALAMAN BELI ─────────────────────────────────
if ($action === 'beli' && $id) {
    // ambil data event
    $stmt = mysqli_prepare($konek, "SELECT e.*, v.nama_venue FROM event e LEFT JOIN venue v ON e.id_venue = v.id_venue WHERE e.id_event = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // cek apakah event memiliki tiket aktif
    $stmt_tiket = mysqli_prepare($konek, "SELECT COUNT(*) as total FROM tiket WHERE id_event = ? AND kuota > 0");
    mysqli_stmt_bind_param($stmt_tiket, "i", $id);
    mysqli_stmt_execute($stmt_tiket);
    $total_tiket = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_tiket))['total'];
    if ($total_tiket == 0) {
        $_SESSION['toast'] = ['message' => 'Event ini belum memiliki tiket yang tersedia.', 'type' => 'danger'];
        header("Location: " . BASE . "/user/?page=event");
        exit;
    }

    if ($event && strtotime($event['tanggal']) < strtotime(date('Y-m-d'))) {
        header("Location: " . BASE . "/user/?page=event&error=expired");
        exit;
    }

    // ambil tiket event ini
    $stmt = mysqli_prepare($konek, "SELECT * FROM tiket WHERE id_event = ? AND kuota > 0");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $tikets = mysqli_stmt_get_result($stmt);
}

// ── PROSES ORDER ─────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'checkout') {
    $id_event     = (int) $_POST['id_event'];
    $kode_voucher = trim($_POST['kode_voucher'] ?? '');
    $tiket_ids    = $_POST['tiket_id'] ?? [];
    $qtys         = $_POST['qty'] ?? [];

    // Validasi event sudah lewat
    $stmt = mysqli_prepare($konek, "SELECT tanggal FROM event WHERE id_event = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_event);
    mysqli_stmt_execute($stmt);
    $event_check = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($event_check && strtotime($event_check['tanggal']) < strtotime(date('Y-m-d'))) {
        $order_error = "Event sudah lewat, tidak dapat memesan tiket.";
    } else {
        $ada_order = false;
        foreach ($qtys as $qty) {
            if ((int)$qty > 0) { $ada_order = true; break; }
        }

        if (!$ada_order) {
            $order_error = "Pilih minimal 1 tiket!";
        } else {
            $total = 0;
            $detail_list = [];

            foreach ($tiket_ids as $i => $id_tiket) {
                $qty = (int) $qtys[$i];
                if ($qty <= 0) continue;

                $stmt = mysqli_prepare($konek, "SELECT * FROM tiket WHERE id_tiket = ?");
                mysqli_stmt_bind_param($stmt, "i", $id_tiket);
                mysqli_stmt_execute($stmt);
                $tiket = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

                if ($qty > $tiket['kuota']) {
                    $order_error = "Kuota tiket '{$tiket['nama_tiket']}' tidak cukup!";
                    break;
                }

                $subtotal      = $tiket['harga'] * $qty;
                $total        += $subtotal;
                $detail_list[] = [
                    'id_tiket' => $id_tiket,
                    'qty'      => $qty,
                    'subtotal' => $subtotal,
                    'harga'    => $tiket['harga'],
                    'nama'     => $tiket['nama_tiket']
                ];
            }

            if (!$order_error) {
                $id_voucher = null;
                if ($kode_voucher !== '') {
                    $stmt = mysqli_prepare($konek, "SELECT * FROM voucher WHERE kode_voucher = ? AND status = 'aktif' AND kuota > 0");
                    mysqli_stmt_bind_param($stmt, "s", $kode_voucher);
                    mysqli_stmt_execute($stmt);
                    $voucher = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

                    if ($voucher) {
                        $total     -= $voucher['potongan'];
                        $total      = max(0, $total);
                        $id_voucher = $voucher['id_voucher'];
                    } else {
                        $order_error = "Kode voucher tidak valid atau sudah habis!";
                    }
                }
            }

            if (!$order_error) {
                $id_user = $_SESSION['user_id'];
                $stmt = mysqli_prepare($konek, "INSERT INTO orders (id_user, tanggal_order, total, status, id_voucher) VALUES (?, NOW(), ?, 'pending', ?)");
                mysqli_stmt_bind_param($stmt, "iii", $id_user, $total, $id_voucher);
                mysqli_stmt_execute($stmt);
                $id_order = mysqli_insert_id($konek);

                foreach ($detail_list as $d) {
                    $stmt = mysqli_prepare($konek, "INSERT INTO order_detail (id_order, id_tiket, qty, subtotal) VALUES (?, ?, ?, ?)");
                    mysqli_stmt_bind_param($stmt, "iiii", $id_order, $d['id_tiket'], $d['qty'], $d['subtotal']);
                    mysqli_stmt_execute($stmt);
                    $id_detail = mysqli_insert_id($konek);

                    $stmt = mysqli_prepare($konek, "UPDATE tiket SET kuota = kuota - ? WHERE id_tiket = ?");
                    mysqli_stmt_bind_param($stmt, "ii", $d['qty'], $d['id_tiket']);
                    mysqli_stmt_execute($stmt);

                    for ($q = 0; $q < $d['qty']; $q++) {
                        $kode_tiket = strtoupper(uniqid('TIK-'));
                        $stmt = mysqli_prepare($konek, "INSERT INTO attendee (id_detail, kode_tiket, status_checkin) VALUES (?, ?, 'belum')");
                        mysqli_stmt_bind_param($stmt, "is", $id_detail, $kode_tiket);
                        mysqli_stmt_execute($stmt);
                    }
                }

                if ($id_voucher) {
                    mysqli_query($konek, "UPDATE voucher SET kuota = kuota - 1 WHERE id_voucher = $id_voucher");
                }

                $_SESSION['toast'] = [
                    'message' => 'Pesanan berhasil! Kode tiket telah dibuat.',
                    'type' => 'success'
                ];
                header("Location: " . BASE . "/user/?page=order&action=sukses&id=$id_order");
                exit;
            }
        }
    }

    // jika error, reload data event & tiket
    if ($order_error) {
        $stmt = mysqli_prepare($konek, "SELECT e.*, v.nama_venue FROM event e LEFT JOIN venue v ON e.id_venue = v.id_venue WHERE e.id_event = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_event);
        mysqli_stmt_execute($stmt);
        $event = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        $stmt = mysqli_prepare($konek, "SELECT * FROM tiket WHERE id_event = ? AND kuota > 0");
        mysqli_stmt_bind_param($stmt, "i", $id_event);
        mysqli_stmt_execute($stmt);
        $tikets = mysqli_stmt_get_result($stmt);
    }
}

// ── RIWAYAT ORDER ────────────────────────────────
if ($action === 'list') {
    $id_user = $_SESSION['user_id'];
    $orders  = mysqli_query($konek, "
        SELECT o.*, COUNT(od.id_detail) as total_tiket, v.kode_voucher
        FROM orders o
        LEFT JOIN order_detail od ON o.id_order = od.id_order
        LEFT JOIN voucher v ON o.id_voucher = v.id_voucher
        WHERE o.id_user = $id_user
        GROUP BY o.id_order
        ORDER BY o.tanggal_order DESC
    ");
}

// ── DETAIL ORDER SUKSES ──────────────────────────
$order_sukses = null;
if ($action === 'sukses') {
    if (!$id) {
        header("Location: " . BASE . "/user/?page=order");
        exit;
    }
    $stmt = mysqli_prepare($konek, "SELECT * FROM orders WHERE id_order = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $order_sukses = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$order_sukses) {
        header("Location: " . BASE . "/user/?page=order");
        exit;
    }
}
?>