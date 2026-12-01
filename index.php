<?php
session_start();
require_once __DIR__ . '/model/db.php';

$page = $_GET['page'] ?? 'machine_detail';

if ($page === 'logout') {
    session_destroy();
    header('Location: index.php?page=login');
    exit;
}

if (!isset($_SESSION['user']) && $page !== 'login') {
    header('Location: index.php?page=login');
    exit;
}

if ($page === 'login') {
    include __DIR__ . '/controller/login.php';
    include __DIR__ . '/view/login.php';
    exit;
}

if ($page !== 'machine_detail') {
    http_response_code(404);
    $page = '404';
}

include __DIR__ . "/controller/$page.php";
include __DIR__ . '/view/layout/header.php';
include __DIR__ . "/view/$page.php";
include __DIR__ . '/view/layout/footer.php';