<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);

$konek = mysqli_connect("localhost", "root", "", "event_tiket");
define('BASE', '/Pak_ahmad/event_tiket');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'petugas') {
    header("Location: " . BASE . "/login.php");
    exit;
}

$page   = $_GET['page'] ?? 'checkin';
$action = $_GET['action'] ?? 'list';
$id     = $_GET['id'] ?? null;

$module = __DIR__ . "/modules/{$page}.php";
if (file_exists($module)) {
    require $module;
}

require __DIR__ . "/views/_layout.php";