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
  echo json_encode(['success' => false, 'message' => 'CSRF token failed']);
  exit;
}

if (empty($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Not logged in']);
  exit;
}

if (empty($_FILES['profile_image'])) {
  echo json_encode(['success' => false, 'message' => 'No file uploaded']);
  exit;
}

try {
  $rel = User::updateProfileImage($_SESSION['user_id'], $_FILES['profile_image']);
  echo json_encode(['success' => true, 'image' => $rel]);
} catch (Throwable $e) {
  echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
