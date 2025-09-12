<?php
//session_start();
define('BASE_URL', 'http://localhost/social');
define('DB_HOST', 'localhost');
define('DB_NAME', 'social_network');
define('DB_USER', 'root');
define('DB_PASS', 'Root@123');
define('MAX_PROFILE_SIZE', 2 * 1024 * 1024); // 2MB
define('MAX_POST_IMG_SIZE', 3 * 1024 * 1024); // 3MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
