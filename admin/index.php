<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require  __DIR__ . '/../config/konek.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: " . BASE . "/../login.php");
    exit;
}

$page   = $_GET['page'] ?? 'dash_a';
$action = $_GET['action'] ?? 'list';
$id     = $_GET['id'] ?? null;

$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);

$module = __DIR__ . "/modules/{$page}.php";
if (file_exists($module)) {
    require $module;
} 

require __DIR__ . '/views/_layout.php';

