<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require __DIR__ . '/../config/konek.php';
require __DIR__ . '/../config/function.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'user') {
    header("Location: " . BASE . "/login.php");
    exit;
}

$page   = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'list';
$id     = $_GET['id'] ?? null;

// Variabel untuk pagination & filter (DIPINDAHKAN KE SINI)
$search   = $_GET['search'] ?? '';
$page_num = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$filter   = $_GET['filter'] ?? 'upcoming';

$module = __DIR__ . "/modules/{$page}.php";
if (file_exists($module)) {
    require $module;
}

// Toast diambil dari session
$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);

require __DIR__ . "/views/_layout.php";
?>