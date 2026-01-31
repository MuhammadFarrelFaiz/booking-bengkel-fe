<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validate input
if (empty($nama) || empty($email) || empty($password)) {
    $_SESSION['error'] = 'Nama, email, dan password harus diisi!';
    header('Location: register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Format email tidak valid!';
    header('Location: register.php');
    exit;
}

if (strlen($password) < 6) {
    $_SESSION['error'] = 'Password minimal 6 karakter!';
    header('Location: register.php');
    exit;
}

if ($password !== $confirm_password) {
    $_SESSION['error'] = 'Konfirmasi password tidak cocok!';
    header('Location: register.php');
    exit;
}

try {
    // Check if email exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tb_master_users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['error'] = 'Email sudah terdaftar!';
        header('Location: register.php');
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $pdo->prepare("INSERT INTO tb_master_users (nama, email, password, no_hp, role, status) VALUES (?, ?, ?, ?, 'customer', 'aktif')");
    $stmt->execute([$nama, $email, $hashed_password, $no_hp]);
    
    $_SESSION['success'] = 'Registrasi berhasil! Silakan login.';
    header('Location: login.php');
    exit;
    
} catch (PDOException $e) {
    $_SESSION['error'] = 'Terjadi kesalahan sistem. Silakan coba lagi.';
    header('Location: register.php');
    exit;
}
