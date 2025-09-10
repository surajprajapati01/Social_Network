<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/classes/Database.php';
require __DIR__ . '/classes/User.php';
require __DIR__ . '/classes/Post.php';

if (empty($_SESSION['user_id'])) {
  header('Location: ' . BASE_URL . '/login.php');
  exit;
}

$user = User::find($_SESSION['user_id']);
$posts = Post::getByUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Profile - <?= htmlspecialchars($user['full_name']) ?></title>
  <link rel="stylesheet" href="assets/css/profile.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="container">
  <h1>Welcome, <?= htmlspecialchars($user['full_name']) ?></h1>
  
  <div class="profile-section">
    <img src="<?= $user['profile_image'] ?: 'assets/img/default.png' ?>" alt="Profile" class="profile-pic" id="profilePic">
    <form id="profilePicForm" enctype="multipart/form-data">
      <input type="file" name="profile_image" id="profileImageInput" accept="image/*">
      <button type="submit">Change Picture</button>
    </form>
    <div>
      <label>Name:</label>
      <input type="text" id="name" value="<?= htmlspecialchars($user['full_name']) ?>">
      <label>Age:</label>
      <input type="number" id="age" value="<?= htmlspecialchars($user['age']) ?>">
      <button id="updateProfile">Update Profile</button>
    </div>
  </div>

  <h2>Your Posts</h2>
  <form id="postForm" enctype="multipart/form-data">
    <textarea name="description" placeholder="What's on your mind?"></textarea>
    <input type="file" name="image" accept="image/*">
    <button type="submit">Post</button>
  </form>
  <div id="posts">
    <?php foreach ($posts as $post): ?>
      <div class="post" data-id="<?= $post['id'] ?>">
        <img src="<?= htmlspecialchars($post['image_path']) ?>" class="post-img">
        <p><?= htmlspecialchars($post['description']) ?></p>
        <button class="like-btn">👍</button>
        <button class="dislike-btn">👎</button>
        <button class="delete-btn">Delete</button>
      </div>
    <?php endforeach; ?>
  </div>
  <a href="logout.php" class="logout">Logout</a>
</div>
<script src="assets/js/profile.js"></script>
</body>
</html>
