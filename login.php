<?php
require __DIR__ . '/config/config.php';
require __DIR__ . '/classes/Database.php';
require __DIR__ . '/classes/User.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  try {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
      throw new RuntimeException('CSRF validation failed');
    }
    $user = User::authenticate($email, $password);
    if ($user) {
      $_SESSION['user_id'] = $user['id'];
      header('Location: ' . BASE_URL . '/profile.php');
      exit;
    } else {
      $errors[] = 'Invalid email or password';
    }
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
  <title>Login - Social Network</title>
  <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
  <div class="container">
    <form class="login-form" method="post">
      <h1>Login</h1>
      <?php if ($errors): ?>
      <div class="error"><?= htmlspecialchars(implode(', ', $errors)) ?></div>
      <?php endif; ?>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
      <label>Email Address
        <input type="email" name="email" placeholder="Enter your email" required>
      </label>
      <label>Password
        <input type="password" name="password" placeholder="Enter your password" required>
      </label>
      <button type="submit">Login</button>
      <p class="hint">Don't have an account? <a href="signup.php">Sign up</a></p>
    </form>
  </div>
</body>
</html>
