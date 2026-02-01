<?php
session_start();
require_once __DIR__ . '/../config.php';

$_SESSION = array();

if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

session_destroy();

header('Location: ' . BASE_URL . 'auth/login.php');
exit;
