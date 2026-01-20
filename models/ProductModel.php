<?php
require_once __DIR__ . '/../config.php';

class ProductModel {
    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    public function addProduct($sellerId, $name, $description, $price, $stock, $image, $categoryId) {
        if (empty($name) || $price <= 0 || $stock < 0) {
            return "Invalid product data.";
        }
        $stmt = $this->pdo->prepare("INSERT INTO products (seller_id, name, description, price, stock, image, category_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$sellerId, $name, $description, $price, $stock, $image, $categoryId]);
        return true;
    }
    public function getProductsBySeller($sellerId) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE seller_id = ?");
        $stmt->execute([$sellerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateProduct($id, $name, $description, $price, $stock, $categoryId) {
        $stmt = $this->pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category_id = ? WHERE id = ?");
        $stmt->execute([$name, $description, $price, $stock, $categoryId, $id]);
    }

    public function deleteProduct($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
    public function getAllProducts() {
        $stmt = $this->pdo->query("SELECT * FROM products");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>