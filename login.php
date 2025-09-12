<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'config/config.php';
require_once 'classes/User.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    $user = new User();
    $user_id = $user->login($email, $password);

    if ($user_id) {
        $_SESSION['user_id'] = $user_id;
        header("Location: profile.php");
        exit();
    } else {
        $error = "❌ Invalid email or password!";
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

      <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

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
