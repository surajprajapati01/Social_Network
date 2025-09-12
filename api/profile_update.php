<?php
session_start();
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../classes/Database.php';
require __DIR__ . '/../classes/User.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success' => false, 'message' => 'Invalid request']);
  exit;
}

if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
  echo json_encode(['success' => false, 'message' => 'CSRF validation failed']);
  exit;
}

if (empty($_SESSION['user_id'])) {
  echo json_encode(['success' => false, 'message' => 'Not logged in']);
  exit;
}

$userClass = new User();
$userId = $_SESSION['user_id'];

// ✅ Collect inputs safely
$name = isset($_POST['name']) ? trim($_POST['name']) : null;
$age  = isset($_POST['age']) && $_POST['age'] !== '' ? (int)$_POST['age'] : null;
$profile_image = null;

// ✅ Handle profile picture upload
if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
    $filename = time() . "_" . basename($_FILES['profile_image']['name']);
    $target = __DIR__ . '/../uploads/profile/' . $filename;

    if (!is_dir(dirname($target))) {
        mkdir(dirname($target), 0777, true);
    }

    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
        $profile_image = $filename;
    }
}

try {
    // ✅ Update name & age if they are not null
    if ($name !== null && $age !== null) {
        $userClass->updateProfile($userId, $name, $age);
    }

    // ✅ Update profile pic if uploaded
    if ($profile_image) {
        $userClass->updateProfileImage($userId, $profile_image);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Profile updated successfully',
        'profile_image' => $profile_image ? 'uploads/profile/' . $profile_image : null
    ]);

} catch (Throwable $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
