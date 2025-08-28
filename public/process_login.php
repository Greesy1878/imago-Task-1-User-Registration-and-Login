<?php
session_start();
require_once __DIR__ . '/../src/db.php';

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Invalid CSRF token");
}

$identifier = trim($_POST['identifier'] ?? '');
$password   = $_POST['password'] ?? '';

if ($identifier === '' || $password === '') {
    $_SESSION['login_error'] = "Username/Email dan password wajib diisi";
    header("Location: form_login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id, username, email, password 
                       FROM users 
                       WHERE username = :username OR email = :email");
$stmt->execute(['username' => $identifier, 'email' => $identifier]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = [
        'username' => $user['username'],
        'email'    => $user['email']
    ];
    session_regenerate_id(true);

    header("Location: dashboard.php");
    exit;
} else {
    $_SESSION['login_error'] = "Username/Email atau password salah";
    header("Location: form_login.php");
    exit;
}
