<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/classes/Database.php';
require __DIR__ . '/classes/User.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
      throw new RuntimeException('CSRF validation failed');
    }
    $id = User::create($_POST, $_FILES['profile_image'] ?? null);
    $_SESSION['user_id'] = $id;
    header('Location: ' . BASE_URL . '/profile.php');
    exit; 
  } catch (Throwable $e) {
    $errors[] = $e->getMessage();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Join Social Network</title>
  <link rel="stylesheet" href="assets/css/signup.css">
</head>
<body>
  <div class="container">
    <form class="signup-form" method="post" enctype="multipart/form-data">
      <h1>Join Social Network</h1>
      <div class="avatar">
        <img src="assets/img/default.png" alt="Profile Picture">
        <label for="profile_image" class="upload-btn">Upload Profile Pic</label>
        <input type="file" name="profile_image" id="profile_image" accept="image/*">
      </div>
      <label>Full Name
        <input type="text" name="full_name" placeholder="John Doe" required>
      </label>
      <label>Date of Birth
        <input type="date" name="dob" required>
      </label>
      <label>Email Address
        <input type="email" name="email" required>
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <label>Re-Password
        <input type="password" name="password_confirm" required>
      </label>
      <p class="hint">Use A-Z, a-z, 0-9, !@$%^&* in password</p>
      <button type="submit">Sign Up</button>
    </form>
  </div>
</body>
</html>
