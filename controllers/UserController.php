<?php
require_once 'models/UserModel.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function editProfile() {
        if (!isset($_SESSION['user'])) header("Location: ?controller=auth&action=login");
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->userModel->updateProfile($_SESSION['user']['id'], $_POST['username'], $_POST['email']);
            $_SESSION['user']['username'] = $_POST['username'];
            $_SESSION['user']['email'] = $_POST['email'];
            echo "Profile updated!";
        }
        include 'views/editProfile.php';
    }

    public function changePassword() {
        if (!isset($_SESSION['user'])) header("Location: ?controller=auth&action=login");
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->userModel->changePassword($_SESSION['user']['id'], $_POST['newPassword']);
            echo "Password changed!";
        }
        include 'views/changePassword.php';
    }
    public function manageUsers() {
        if ($_SESSION['user']['role'] != 'admin') header("Location: ?controller=dashboard&action=index");
        $users = $this->userModel->getAllUsers();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->userModel->toggleStatus($_POST['userId'], $_POST['status']);
            header("Location: ?controller=user&action=manageUsers");
        }
        include 'views/manageUsers.php';
    }
}
?>