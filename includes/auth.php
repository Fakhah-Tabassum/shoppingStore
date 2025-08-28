<?php
session_start();
require_once 'config/database.php';

class Auth {
    private $db;
    private $users;
    
    public function __construct() {
        $this->db = new Database();
        $this->users = $this->db->getCollection('users');
    }
    
    public function register($name, $email, $password, $phone, $address) {
        // Check if user already exists
        $existingUser = $this->users->findOne(['email' => $email]);
        if ($existingUser) {
            return ['success' => false, 'message' => 'User already exists with this email'];
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Create user document
        $userData = [
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword,
            'phone' => $phone,
            'address' => $address,
            'role' => 'user',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'cart' => [],
            'orders' => []
        ];
        
        try {
            $result = $this->users->insertOne($userData);
            if ($result->getInsertedCount() > 0) {
                return ['success' => true, 'message' => 'Registration successful'];
            } else {
                return ['success' => false, 'message' => 'Registration failed'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    public function login($email, $password) {
        $user = $this->users->findOne(['email' => $email]);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        if (password_verify($password, $user->password)) {
            // Set session
            $_SESSION['user_id'] = (string)$user->_id;
            $_SESSION['user_name'] = $user->name;
            $_SESSION['user_email'] = $user->email;
            $_SESSION['user_role'] = $user->role;
            
            return ['success' => true, 'message' => 'Login successful', 'user' => $user];
        } else {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return $this->users->findOne(['_id' => new MongoDB\BSON\ObjectId($_SESSION['user_id'])]);
    }
    
    public function logout() {
        session_destroy();
        return ['success' => true, 'message' => 'Logout successful'];
    }
}
?>
