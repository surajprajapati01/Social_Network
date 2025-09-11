<?php
class Database {
    private static ?\PDO $conn = null;

    public function __construct() {
        if (self::$conn === null) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            try {
                self::$conn = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
    }

    // ✅ Static method for Post.php
    public static function conn(): PDO {
        if (self::$conn === null) {
            new self();
        }
        return self::$conn;
    }

    // ✅ For compatibility with User.php
    public function getConnection(): PDO {
        return self::conn();
    }
}
