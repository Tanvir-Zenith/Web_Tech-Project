<?php
require_once 'models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $result = $this->userModel->login($_POST['username'], $_POST['password']);
            if (is_array($result)) {
                $_SESSION['user'] = $result;
                header("Location: ?controller=dashboard&action=index");
            } else {
                echo "<p class='error'>$result</p>";  // Error message
            }
        }
        include 'views/login.php';  // Load view
    }

    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $result = $this->userModel->register($_POST['username'], $_POST['password'], $_POST['email'], $_POST['role']);
            if ($result === true) {
                header("Location: ?controller=auth&action=login");
            } else {
                echo "<p class='error'>$result</p>";
            }
        }
        include 'views/register.php';  // Load view
    }

   
    public function logout() {
        session_destroy();
        header("Location: ?controller=auth&action=login");
    }
}
?>