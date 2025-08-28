<?php
session_start();
require_once __DIR__ . '/../src/db.php';

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Invalid CSRF token");
}

$username   = trim($_POST['username'] ?? '');
$email      = trim($_POST['email'] ?? '');
$password   = $_POST['password'] ?? '';
$confirmPwd = $_POST['confirm_password'] ?? '';

$errors = [];

if ($username === '') {
    $errors[] = "Username wajib diisi";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email tidak valid";
}
if (strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter";
}
if ($password !== $confirmPwd) {
    $errors[] = "Konfirmasi password tidak cocok";
}

if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $stmt->execute(['username' => $username, 'email' => $email]);
    if ($stmt->fetch()) {
        $errors[] = "Username atau Email sudah terdaftar";
    }
}

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: form_register.php");
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
$stmt->execute([
    'username' => $username,
    'email'    => $email,
    'password' => $hashedPassword,
]);

unset($_SESSION['csrf_token']);

header("Location: ../views/success.php");
exit;
