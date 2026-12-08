<?php
$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'], true);

define('BASE', $isLocal ? '/Pak_ahmad/event_tiket' : '');

date_default_timezone_set('Asia/Jakarta');

if ($isLocal) {
    $konek = mysqli_connect("localhost", "root", "", "event_tiket");
} else {
    // Ganti sesuai data MySQL Databases di InfinityFree (edit langsung di htdocs/config/konek.php)
    $konek = mysqli_connect("sqlXXX.infinityfree.com", "if0_XXXXXXXX", "PASSWORD_HOSTING", "if0_XXXXXXXX_ibento");
}

if (!$konek) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
