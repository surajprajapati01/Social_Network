<?php
session_start();
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../classes/Database.php';
require __DIR__ . '/../classes/Post.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $postId = (int) $_POST['post_id'];
    $reaction = (int) $_POST['reaction']; // 1 = like, -1 = dislike

    Post::react($userId, $postId, $reaction);
    $counts = Post::getReactions($postId);

    header('Content-Type: application/json');
    echo json_encode($counts);
}
