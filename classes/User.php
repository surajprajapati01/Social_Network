<?php
require_once 'Database.php';

class User {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();  // ✅ PDO connection
    }

    // Register a new user
    public function register($full_name, $email, $password_hash, $age, $profile_image) {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (full_name, email, password_hash, age, profile_image, created_at, updated_at) 
             VALUES (?, ?, ?, ?, ?, NOW(), NOW())"
        );
        return $stmt->execute([$full_name, $email, $password_hash, $age, $profile_image]);
    }

    // Login user
    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT id, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user['id']; // ✅ return user id if login successful
        }
        return false;
    }

    // Get user details by ID
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(); // ✅ associative array
    }

    // Update user profile
    public function updateProfile($id, $name, $age, $profile_pic = null) {
        if ($profile_pic) {
            $stmt = $this->conn->prepare("UPDATE users SET full_name = ?, age = ?, profile_image = ? WHERE id = ?");
            return $stmt->execute([$name, $age, $profile_pic, $id]);
        } else {
            $stmt = $this->conn->prepare("UPDATE users SET full_name = ?, age = ? WHERE id = ?");
            return $stmt->execute([$name, $age, $id]);
        }
    }
}
?>
