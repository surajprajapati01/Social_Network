<?php
session_start();
require __DIR__ . '/config/config.php';
require __DIR__ . '/classes/Database.php';
require __DIR__ . '/classes/Post.php';

// ✅ CSRF validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        die('CSRF validation failed');
    }

    if (empty($_SESSION['user_id'])) {
        die('Not logged in');
    }

    $userId = (int) $_SESSION['user_id'];
    $description = trim($_POST['description'] ?? '');
    $file = $_FILES['image'] ?? null;

    try {
        // ✅ Static call (correct way)
        Post::create($userId, $description, $file);

        header("Location: profile.php");
        exit;
    } catch (Exception $e) {
        die("Error: " . $e->getMessage());
    }
}
