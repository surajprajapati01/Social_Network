<?php
class User {
  public static function create(array $data, ?array $file): int {
    // Validate server-side
    $name = trim($data['full_name'] ?? '');
    $email = filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $data['password'] ?? '';
    $age = isset($data['age']) ? (int)$data['age'] : null;

    if (!$name || !$email || strlen($password) < 6) {
      throw new RuntimeException('Invalid input');
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $profilePath = null;
    if ($file && ($file['error'] === UPLOAD_ERR_OK)) {
      $profilePath = self::saveImage($file, __DIR__ . '/../uploads/profile/');
      $profilePath = 'uploads/profile/' . basename($profilePath);
    }

    $pdo = Database::conn();
    $stmt = $pdo->prepare('INSERT INTO users(full_name,email,password_hash,age,profile_image) VALUES (?,?,?,?,?)');
    $stmt->execute([$name, $email, $hash, $age, $profilePath]);

    return (int)$pdo->lastInsertId();
  }

  public static function authenticate(string $email, string $password): ?array {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
      return $user;
    }
    return null;
  }

  public static function find(int $id): ?array {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
  }

  public static function updateProfile(int $id, string $name, ?int $age): void {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('UPDATE users SET full_name=?, age=? WHERE id=?');
    $stmt->execute([$name, $age, $id]);
  }

  public static function updateProfileImage(int $id, array $file): string {
    $path = self::saveImage($file, __DIR__ . '/../uploads/profile/');
    $rel = 'uploads/profile/' . basename($path);
    $pdo = Database::conn();
    $stmt = $pdo->prepare('UPDATE users SET profile_image=? WHERE id=?');
    $stmt->execute([$rel, $id]);
    return $rel;
  }

  private static function saveImage(array $file, string $dir): string {
    if ($file['size'] > MAX_PROFILE_SIZE) {
      throw new RuntimeException('File too large');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
      throw new RuntimeException('Invalid image type');
    }
    if (!is_dir($dir)) {
      mkdir($dir, 0777, true);
    }
    $ext = match ($mime) {
      'image/jpeg' => '.jpg',
      'image/png'  => '.png',
      'image/webp' => '.webp',
      default => '.img'
    };
    $new = bin2hex(random_bytes(8)) . $ext;
    $dest = rtrim($dir, '/') . '/' . $new;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
      throw new RuntimeException('Failed to move uploaded file');
    }
    return $dest;
  }
}
