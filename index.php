<?php
session_start();
require_once __DIR__ . '/model/db.php';

$pages_autorisees = ['machine_detail', 'login', 'logout'];

$page = $_GET['page'] ?? 'machine_detail';

if (!isset($_SESSION['user'])) {
    $page = 'login';
} elseif ($page === 'login' || !in_array($page, $pages_autorisees, true)) {
    $page = 'machine_detail';
}

$user = $_SESSION['user'] ?? null;

include "controller/$page.php";
include "view/layout/header.php";
include "view/$page.php";
include "view/layout/footer.php";