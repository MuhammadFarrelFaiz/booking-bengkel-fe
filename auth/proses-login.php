<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Email dan password harus diisi!';
    header('Location: login.php');
    exit;
}

try {

    $stmt = $pdo->prepare("SELECT * FROM tb_master_users WHERE email = ? AND status = 'aktif'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        $_SESSION['login_error'] = 'Email tidak ditemukan atau akun tidak aktif!';
        header('Location: login.php');
        exit;
    }

    if (!password_verify($password, $user['password'])) {
        $_SESSION['login_error'] = 'Password salah!';
        header('Location: login.php');
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    if ($user['role'] === 'admin') {
        header('Location: ' . BASE_URL . 'admin/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . 'customer/dashboard.php');
    }
    exit;

} catch (PDOException $e) {
    $_SESSION['login_error'] = 'Terjadi kesalahan sistem. Silakan coba lagi.';
    header('Location: login.php');
    exit;
}
