<?php
session_start();
require_once 'config/config.php';
require_once 'classes/User.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = htmlspecialchars($_POST['name']);
    $dob      = $_POST['dob'];
    $email    = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['password_confirm'];

    // Password confirm check
    if ($password !== $confirm) {
        die("❌ Passwords do not match!");
    }

    // Calculate age from DOB
    $age = date_diff(date_create($dob), date_create('today'))->y;

    // Hash password
    $password_hash = password_hash($password, PASSWORD_BCRYPT);

    // Handle file upload
    $profile_image = null;
   if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
    $filename = time() . "_" . basename($_FILES['profile_image']['name']);
    $target = __DIR__ . "/uploads/profile/" . $filename;  // save into uploads/profile/
    if (!is_dir(__DIR__ . "/uploads/profile/")) {
        mkdir(__DIR__ . "/uploads/profile/", 0777, true);
    }
    move_uploaded_file($_FILES['profile_image']['tmp_name'], $target);
} else {
    $filename = null;
}


    // Register user
    $user = new User();
    if ($user->register($name, $email, $password_hash, $age, $profile_image)) {
        echo "✅ Registration successful. <a href='login.php'>Login here</a>";
    } else {
        echo "❌ Registration failed.";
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
        <input type="text" name="name" placeholder="John Doe" required>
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
