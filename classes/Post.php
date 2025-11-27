<?php
class Post {

  // ✅ Create a new post
  public static function create(int $userId, string $description, ?array $file): void {
    if (empty($description) && (!$file || $file['error'] !== UPLOAD_ERR_OK)) {
      throw new RuntimeException('Post cannot be empty');
    }

    $imagePath = null;
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
      $imagePath = self::saveImage($file, __DIR__ . '/../uploads/posts/');
      // ✅ Save only relative path like "uploads/posts/filename.jpg"
      $imagePath = 'uploads/posts/' . basename($imagePath);
    }

    $pdo = Database::conn();
    $stmt = $pdo->prepare('INSERT INTO posts(user_id, description, image_path, created_at) VALUES(?,?,?,NOW())');
    $stmt->execute([$userId, $description, $imagePath]);
  }

  // ✅ Fetch all posts (for all users)
  public static function getAllPosts(): array {
    $pdo = Database::conn();
    $stmt = $pdo->query("
      SELECT p.*, u.full_name, u.profile_image
      FROM posts p
      JOIN users u ON p.user_id = u.id
      ORDER BY p.created_at DESC
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // ✅ Fetch posts by a specific user
  public static function getByUser(int $userId): array {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE user_id=? ORDER BY created_at DESC');
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  // ✅ Delete a post
  public static function delete(int $userId, int $postId): void {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('DELETE FROM posts WHERE id=? AND user_id=?');
    $stmt->execute([$postId, $userId]);
  }

  // ✅ Like / Dislike logic
  public static function react(int $userId, int $postId, int $reaction): void {
    $pdo = Database::conn();
    $stmt = $pdo->prepare('REPLACE INTO post_reactions (post_id, user_id, reaction) VALUES (?, ?, ?)');
    $stmt->execute([$postId, $userId, $reaction]);
  }

  // ✅ Get total likes/dislikes for a post
  public static function getReactions(int $postId): array {
    $pdo = Database::conn();
    $stmt = $pdo->prepare("
      SELECT 
        SUM(reaction = 1) AS likes, 
        SUM(reaction = -1) AS dislikes 
      FROM post_reactions 
      WHERE post_id = ?
    ");
    $stmt->execute([$postId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  // ✅ Save uploaded post image
  private static function saveImage(array $file, string $dir): string {
    if ($file['size'] > MAX_POST_IMG_SIZE) {
      throw new RuntimeException('Image too large');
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
      throw new RuntimeException('Failed to save image');
    }

    return $dest;
  }
}
