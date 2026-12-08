<?php
session_start();
session_unset();
session_destroy();
session_start();
$_SESSION['toast'] = [
    'message' => 'Kamu berhasil keluar dari akun.',
    'type'    => 'success'
];
header("Location: index.php");
exit;
