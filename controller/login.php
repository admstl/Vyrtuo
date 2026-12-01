<?php
if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$page_title = 'VYRTUO - Connexion';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $account = getUserByUsername($pdo, $username);

    if ($account && password_verify($password, $account['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'       => $account['id'],
            'username' => $account['username'],
            'role'     => $account['role_id'],
        ];
        header('Location: index.php');
        exit;
    }

    $error = 'Identifiant ou mot de passe incorrect.';
}