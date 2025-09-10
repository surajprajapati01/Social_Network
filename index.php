<?php
require __DIR__ . '/config/config.php';
if (!empty($_SESSION['user_id'])) {
header('Location: ' . BASE_URL . '/profile.php');
exit;
}
header('Location: ' . BASE_URL . '/login.php');