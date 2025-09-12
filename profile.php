<?php
session_start();
// if (empty($_SESSION['csrf_token'])) {
//     $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
// }

require __DIR__ . '/config/config.php';
require __DIR__ . '/classes/Database.php';
require __DIR__ . '/classes/User.php';
require __DIR__ . '/classes/Post.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userClass = new User();
$user = $userClass->getUserById($_SESSION['user_id']);

$postClass = new Post();
$posts = $postClass->getByUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Profile - <?= htmlspecialchars($user['full_name']) ?></title>
  <link rel="stylesheet" href="assets/css/profile.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="layout">

<!-- Sidebar Profile -->
<aside class="sidebar">
  <?php 
    $profilePic = !empty($user['profile_image']) 
      ? 'uploads/profile/' . htmlspecialchars($user['profile_image']) 
      : 'assets/img/default.png';
  ?>
  <img src="<?= $profilePic ?>" class="avatar" id="profilePic">

  <form id="profilePicForm" enctype="multipart/form-data">
    <input type="file" name="profile_image" id="profileImageInput" accept="image/*" hidden>
    <label for="profileImageInput" class="btn">Change Photo</label>
  </form>

  <h2 id="nameField">
    <span><?= htmlspecialchars($user['full_name']) ?></span>
    <button class="edit-btn" data-field="name">✎</button>
  </h2>

  <p><?= htmlspecialchars($user['email']) ?></p>

  <p id="ageField">
    Age: <span><?= htmlspecialchars($user['age']) ?></span>
    <button class="edit-btn" data-field="age">✎</button>
  </p>

  <a href="logout.php" class="logout">Logout</a>
</aside>

  <!-- Main Content -->
  <main class="main">
    <!-- Add Post -->
   <form id="postForm" enctype="multipart/form-data" method="POST" action="create_post.php">
  <textarea name="description" placeholder="What's on your mind?" required></textarea>
  <input type="file" name="image" accept="image/*">
  <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
  <button type="submit" class="btn">Post</button>
</form>

<div id="posts">
  <?php foreach ($posts as $post): ?>
  <?php $reactions = Post::getReactions($post['id']); ?>
  <div class="card post" data-id="<?= $post['id'] ?>">
    <p><?= htmlspecialchars($post['description']) ?></p>
    <?php if ($post['image_path']): ?>
      <img src="uploads/posts/<?= htmlspecialchars($post['image_path']) ?>" class="post-img">
    <?php endif; ?>
    <div class="actions">
      <button class="like-btn" data-id="<?= $post['id'] ?>">
        👍 Like (<?= $reactions['likes'] ?? 0 ?>)
      </button>
      <button class="dislike-btn" data-id="<?= $post['id'] ?>">
        👎 Dislike (<?= $reactions['dislikes'] ?? 0 ?>)
      </button>
      <button class="delete-btn" data-id="<?= $post['id'] ?>">❌ Delete</button>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<script src="assets/js/profile.js"></script>
</body>
</html>
