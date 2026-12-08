<?php
if (session_status() === PHP_SESSION_NONE) session_start();

/** @var mysqli $konek */

// Inisialisasi cart jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah ke keranjang dari detail event / halaman beli
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'add') {
    $id_event = $_POST['id_event'];
    $tiket_ids = $_POST['id_tiket'] ?? $_POST['tiket_id'] ?? [];
    $qtys = $_POST['qty'] ?? [];
    $fallbackUrl = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE . "/user/?page=event_detail&id=$id_event";

    // Validasi: minimal pilih 1 tiket dengan qty > 0
    $has_qty = false;
    foreach ($qtys as $qty) {
        if ((int)$qty > 0) {
            $has_qty = true;
            break;
        }
    }
    if (!$has_qty) {
        $_SESSION['toast'] = ['message' => 'Pilih minimal 1 tiket!', 'type' => 'danger'];
        header("Location: " . $fallbackUrl);
        exit;
    }
    // Cek apakah event sudah dimulai
    $stmt = mysqli_prepare($konek, "SELECT tanggal, jam_mulai FROM event WHERE id_event = ?");
    mysqli_stmt_bind_param($stmt, "i", $id_event);
    mysqli_stmt_execute($stmt);
    $event_time = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($event_time) {
        $event_datetime = $event_time['tanggal'] . ' ' . $event_time['jam_mulai'];
        if (strtotime($event_datetime) <= strtotime(date('Y-m-d H:i:s'))) {
            $_SESSION['toast'] = ['message' => 'Event sudah dimulai, tidak dapat memesan tiket.', 'type' => 'danger'];
            header("Location: " . BASE . "/user/?page=event_detail&id=$id_event");
            exit;
        }
    }

    // Proses tambah ke keranjang
    for ($i = 0; $i < count($tiket_ids); $i++) {
        $id_tiket = $tiket_ids[$i];
        $qty = (int)$qtys[$i];
        if ($qty > 0) {
            if (isset($_SESSION['cart'][$id_tiket])) {
                $_SESSION['cart'][$id_tiket]['qty'] += $qty;
            } else {
                // ambil data tiket + nama event
                $stmt = mysqli_prepare($konek, "SELECT t.*, e.nama_event FROM tiket t JOIN event e ON t.id_event = e.id_event WHERE t.id_tiket = ?");
                mysqli_stmt_bind_param($stmt, "i", $id_tiket);
                mysqli_stmt_execute($stmt);
                $tiket = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $_SESSION['cart'][$id_tiket] = [
                    'id_tiket'   => $id_tiket,
                    'nama_tiket' => $tiket['nama_tiket'],
                    'harga'      => $tiket['harga'],
                    'qty'        => $qty,
                    'nama_event' => $tiket['nama_event'],
                    'id_event'   => $id_event
                ];
            }
        }
    }
    $_SESSION['toast'] = ['message' => 'Tiket berhasil ditambahkan ke keranjang!', 'type' => 'success'];
    header("Location: " . BASE . "/user/?page=cart");
    exit;
}

// Hapus item dari cart
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    unset($_SESSION['cart'][$_GET['id']]);
    $_SESSION['toast'] = ['message' => 'Item dihapus dari keranjang.', 'type' => 'success'];
    header("Location: " . BASE . "/user/?page=cart");
    exit;
}

// Update quantity (dengan validasi stok)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $id_tiket => $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id_tiket]);
        } else {
            // cek stok maksimal dari database
            $stmt = mysqli_prepare($konek, "SELECT kuota FROM tiket WHERE id_tiket = ?");
            mysqli_stmt_bind_param($stmt, "i", $id_tiket);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $tiket = mysqli_fetch_assoc($result);
            $max_qty = $tiket['kuota'] ?? 0;
            if ($qty > $max_qty) {
                $_SESSION['toast'] = ['message' => 'Jumlah melebihi kuota tiket!', 'type' => 'danger'];
                header("Location: " . BASE . "/user/?page=cart");
                exit;
            }
            $_SESSION['cart'][$id_tiket]['qty'] = $qty;
        }
    }
    $_SESSION['toast'] = ['message' => 'Keranjang diperbarui.', 'type' => 'success'];
    header("Location: " . BASE . "/user/?page=cart");
    exit;
}

// Proses voucher
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_voucher'])) {
    $kode = trim($_POST['kode_voucher']);
    $stmt = mysqli_prepare($konek, "SELECT potongan FROM voucher WHERE kode_voucher = ? AND status = 'aktif' AND kuota > 0");
    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);
    $v = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($v) {
        $_SESSION['cart_voucher'] = ['kode' => $kode, 'potongan' => $v['potongan']];
        $_SESSION['toast'] = ['message' => 'Voucher berhasil diterapkan!', 'type' => 'success'];
    } else {
        $_SESSION['toast'] = ['message' => 'Voucher tidak valid atau sudah habis.', 'type' => 'danger'];
    }
    header("Location: " . BASE . "/user/?page=cart");
    exit;
}

// Hapus voucher
if (isset($_GET['remove_voucher'])) {
    unset($_SESSION['cart_voucher']);
    $_SESSION['toast'] = ['message' => 'Voucher dihapus.', 'type' => 'success'];
    header("Location: " . BASE . "/user/?page=cart");
    exit;
}

// Checkout (dengan validasi stok ulang)
if (isset($_POST['checkout'])) {
    if (empty($_SESSION['cart'])) {
        $_SESSION['toast'] = ['message' => 'Keranjang kosong.', 'type' => 'danger'];
        header("Location: " . BASE . "/user/?page=cart");
        exit;
    }

    // Validasi stok untuk setiap item
    foreach ($_SESSION['cart'] as $id_tiket => $item) {
        $stmt = mysqli_prepare($konek, "SELECT kuota FROM tiket WHERE id_tiket = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_tiket);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $tiket = mysqli_fetch_assoc($result);
        if (!$tiket || $item['qty'] > $tiket['kuota']) {
            $_SESSION['toast'] = ['message' => "Stok tiket {$item['nama_tiket']} tidak mencukupi!", 'type' => 'danger'];
            header("Location: " . BASE . "/user/?page=cart");
            exit;
        }
    }

    // Validasi event sudah dimulai untuk setiap item di keranjang
    foreach ($_SESSION['cart'] as $item) {
        $stmt = mysqli_prepare($konek, "SELECT tanggal, jam_mulai FROM event WHERE id_event = ?");
        mysqli_stmt_bind_param($stmt, "i", $item['id_event']);
        mysqli_stmt_execute($stmt);
        $event_time = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($event_time) {
            $event_datetime = $event_time['tanggal'] . ' ' . $event_time['jam_mulai'];
            if (strtotime($event_datetime) <= strtotime(date('Y-m-d H:i:s'))) {
                $_SESSION['toast'] = ['message' => "Event '{$item['nama_event']}' sudah dimulai, tidak bisa checkout.", 'type' => 'danger'];
                header("Location: " . BASE . "/user/?page=cart");
                exit;
            }
        }
    }

    $id_user = $_SESSION['user_id'];
    $total = 0;
    $detail_list = [];
    foreach ($_SESSION['cart'] as $item) {
        $subtotal = $item['harga'] * $item['qty'];
        $total += $subtotal;
        $detail_list[] = [
            'id_tiket' => $item['id_tiket'],
            'qty' => $item['qty'],
            'subtotal' => $subtotal,
            'harga' => $item['harga'],
            'nama' => $item['nama_tiket']
        ];
    }

    $id_voucher = null;
    if (isset($_SESSION['cart_voucher'])) {
        $kode = $_SESSION['cart_voucher']['kode'];
        $stmt = mysqli_prepare($konek, "SELECT id_voucher, potongan FROM voucher WHERE kode_voucher = ?");
        mysqli_stmt_bind_param($stmt, "s", $kode);
        mysqli_stmt_execute($stmt);
        $v = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($v) {
            $total -= $v['potongan'];
            $total = max(0, $total);
            $id_voucher = $v['id_voucher'];
        }
    }

    // Insert orders
    $stmt = mysqli_prepare($konek, "INSERT INTO orders (id_user, tanggal_order, total, status, id_voucher) VALUES (?, NOW(), ?, 'pending', ?)");
    mysqli_stmt_bind_param($stmt, "iii", $id_user, $total, $id_voucher);
    mysqli_stmt_execute($stmt);
    $id_order = mysqli_insert_id($konek);

    foreach ($detail_list as $d) {
        // Insert order_detail
        $stmt = mysqli_prepare($konek, "INSERT INTO order_detail (id_order, id_tiket, qty, subtotal) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiii", $id_order, $d['id_tiket'], $d['qty'], $d['subtotal']);
        mysqli_stmt_execute($stmt);
        $id_detail = mysqli_insert_id($konek);

        // Kurangi kuota tiket
        mysqli_query($konek, "UPDATE tiket SET kuota = kuota - {$d['qty']} WHERE id_tiket = {$d['id_tiket']}");

        // Generate attendee
        for ($q = 0; $q < $d['qty']; $q++) {
            $kode_tiket = strtoupper(uniqid('TIK-'));
            mysqli_query($konek, "INSERT INTO attendee (id_detail, kode_tiket, status_checkin) VALUES ($id_detail, '$kode_tiket', 'belum')");
        }
    }

    // Kurangi kuota voucher
    if ($id_voucher) {
        mysqli_query($konek, "UPDATE voucher SET kuota = kuota - 1 WHERE id_voucher = $id_voucher");
    }

    // Bersihkan session cart & voucher
    unset($_SESSION['cart']);
    unset($_SESSION['cart_voucher']);

    $_SESSION['toast'] = ['message' => 'Pesanan berhasil!', 'type' => 'success'];
    header("Location: " . BASE . "/user/?page=order&action=sukses&id=" . $id_order);
    exit;
}
