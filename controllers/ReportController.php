<?php
require_once 'models/UserModel.php';
require_once 'models/OrderModel.php';

class ReportController {
    private $userModel;
    private $orderModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->orderModel = new OrderModel();
    }

    // Admin: View reports
    public function viewReports() {
        if ($_SESSION['user']['role'] != 'admin') header("Location: ?controller=dashboard&action=index");
        $totalUsers = count($this->userModel->getAllUsers());
        $totalOrders = count($this->orderModel->getAllOrders());
        $totalRevenue = 0;  // Calculate from orders (add logic if needed)
        include 'views/viewReports.php';
    }

    // Seller: View sales summary
    public function viewSales() {
        if ($_SESSION['user']['role'] != 'seller') header("Location: ?controller=dashboard&action=index");
        $orders = $this->orderModel->getOrdersBySeller($_SESSION['user']['id']);
        $totalOrders = count($orders);
        $totalRevenue = 0;  // Calculate from orders
        include 'views/viewSales.php';
    }
}
?>