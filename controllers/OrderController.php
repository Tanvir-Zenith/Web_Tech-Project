<?php
require_once 'models/OrderModel.php';
require_once 'models/ProductModel.php';

class OrderController {
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->orderModel = new OrderModel();
        $this->productModel = new ProductModel();
    }

    
    public function placeOrder() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $product = $this->productModel->getProductById($_POST['productId']); 
            $result = $this->orderModel->placeOrder($_POST['productId'], $_POST['buyerName'], $_POST['buyerEmail'], $_POST['quantity'], $product['seller_id']);
            if ($result === true) {
                echo "Order placed!";
            } else {
                echo "<p class='error'>$result</p>";
            }
        }
        $products = $this->productModel->getAllProducts();  // Public product list
        include 'views/placeOrder.php';
    }

    
    public function manageOrders() {
        if ($_SESSION['user']['role'] != 'seller') header("Location: ?controller=dashboard&action=index");
        $orders = $this->orderModel->getOrdersBySeller($_SESSION['user']['id']);
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->orderModel->updateOrderStatus($_POST['orderId'], $_POST['status']);
            header("Location: ?controller=order&action=manageOrders");
        }
        include 'views/manageOrders.php';
    }
}
?>