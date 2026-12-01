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

<<<<<<< HEAD
$user = $_SESSION['user'];


=======
if ($page === 'login') {
    include __DIR__ . '/controller/login.php';
    include __DIR__ . '/view/layout/header.php';
    include __DIR__ . '/view/login_view.php';
    include __DIR__ . '/view/layout/footer.php';
    exit;
}
>>>>>>> 4b2ae85df11c3fe0df79a2deaa0a81036ba12c61

if ($page !== 'machine_detail') {
    http_response_code(404);
    exit('404 - Page introuvable');
}

include __DIR__ . '/controller/machine_detail.php';
include __DIR__ . '/view/layout/header.php';
include __DIR__ . '/view/machine_detail_view.php';
include __DIR__ . '/view/layout/footer.php';