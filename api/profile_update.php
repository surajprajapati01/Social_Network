<?php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../classes/Database.php';
require __DIR__ . '/../classes/User.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success' => false, 'message' => 'Invalid request']);
  exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
  echo json_encode(['success' => false, 'message' => 'CSRF validation failed']);
  exit;
}

if (empty($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Not logged in']);
  exit;
}

$name = trim($_POST['name'] ?? '');
$age = isset($_POST['age']) ? (int)$_POST['age'] : null;

try {
  User::updateProfile($_SESSION['user_id'], $name, $age);
  echo json_encode(['success' => true, 'message' => 'Profile updated']);
} catch (Throwable $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
