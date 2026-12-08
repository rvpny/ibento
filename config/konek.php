<?php
define('BASE', '/Pak_ahmad/event_tiket');

date_default_timezone_set('Asia/Jakarta');

$konek = mysqli_connect("localhost", "root", "", "event_tiket");

if (!$konek) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
