<?php
require_once __DIR__ . '/../config.php';

class OrderModel {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    
    public function placeOrder($productId, $buyerName, $buyerEmail, $quantity, $sellerId) {
        if (empty($buyerName) || !filter_var($buyerEmail, FILTER_VALIDATE_EMAIL) || $quantity <= 0) {
            return "Invalid order data.";
        }
        $stmt = $this->pdo->prepare("INSERT INTO orders (product_id, buyer_name, buyer_email, quantity, seller_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$productId, $buyerName, $buyerEmail, $quantity, $sellerId]);
        return true;
    }

   
    public function getOrdersBySeller($sellerId) {
        $stmt = $this->pdo->prepare("SELECT * FROM orders WHERE seller_id = ?");
        $stmt->execute([$sellerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function updateOrderStatus($id, $status) {
        $stmt = $this->pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }

    
    public function getAllOrders() {
        $stmt = $this->pdo->query("SELECT * FROM orders");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>