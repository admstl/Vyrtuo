<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/model/db.php';

$page = $_GET['page'] ?? 'machine_detail';

if ($page === 'logout') {
    include __DIR__ . '/controller/logout.php';
    exit;
}

if (!isset($_SESSION['user']) && $page !== 'login') {
    header('Location: index.php?page=login');
    exit;
}

if ($page === 'login') {
    include __DIR__ . '/controller/login.php';
    include __DIR__ . '/view/layout/header.php';
    include __DIR__ . '/view/login_view.php';
    include __DIR__ . '/view/layout/footer.php';
    exit;
}

$user = $_SESSION['user'];

if ($page !== 'machine_detail') {
    http_response_code(404);
    include __DIR__ . '/controller/404.php';
    include __DIR__ . '/view/layout/header.php';
    include __DIR__ . '/view/404_view.php';
    include __DIR__ . '/view/layout/footer.php';
    exit;
}

include __DIR__ . '/controller/machine_detail.php';
include __DIR__ . '/view/layout/header.php';
include __DIR__ . '/view/machine_detail_view.php';
include __DIR__ . '/view/layout/footer.php';