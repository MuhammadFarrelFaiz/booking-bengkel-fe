<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '123');
define('DB_NAME', 'db_bengkel_booking');

define('BASE_URL', 'http://localhost:8080/');
define('API_BASE_URL', 'http://localhost:8000/api/');

define('JAM_BUKA', '08:00');
define('JAM_TUTUP', '17:00');

date_default_timezone_set('Asia/Jakarta');

$current_page = basename($_SERVER['PHP_SELF']);
