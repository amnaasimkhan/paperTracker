<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    public function register($username, $password) {
        if($this->userModel->register($username, $password)) {
            $_SESSION['success'] = "Registration successful! Please login.";
            return true;
        } else {
            $_SESSION['error'] = "Registration failed. Username may already exist.";
            return false;
        }
    }

    public function login($username, $password) {
        $user = $this->userModel->login($username, $password);
        if($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            return $user;
        } else {
            $_SESSION['error'] = "Invalid username or password.";
            return false;
        }
    }

    public function logout() {
        session_destroy();
        return true;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}
?>