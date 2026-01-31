<?php
session_start();
require_once __DIR__ . '/../config.php';

// Destroy all session data
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: ' . BASE_URL . 'auth/login.php');
exit;
