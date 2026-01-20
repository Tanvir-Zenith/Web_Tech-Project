<?php
class DashboardController {
    public function index() {
        if (!isset($_SESSION['user'])) header("Location: ?controller=auth&action=login");
        include 'views/dashboard.php';
    }
}
?>