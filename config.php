<?php
// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '123'); 
define('DB_NAME', 'db_bengkel_booking');

// Frontend Configuration
define('BASE_URL', 'http://localhost:8080/');
define('API_BASE_URL', 'http://localhost:8000/api/');

// Business Logic Constants
define('JAM_BUKA', '08:00');
define('JAM_TUTUP', '17:00');

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Determine current page for active menu
$current_page = basename($_SERVER['PHP_SELF']);
?>
