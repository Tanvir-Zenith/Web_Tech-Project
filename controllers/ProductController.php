<?php
require_once 'models/ProductModel.php';
require_once 'models/CategoryModel.php';

class ProductController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    //(add/edit/delete)
    public function manageProducts() {
        if ($_SESSION['user']['role'] != 'seller') header("Location: ?controller=dashboard&action=index");
        $products = $this->productModel->getProductsBySeller($_SESSION['user']['id']);
        $categories = $this->categoryModel->getAllCategories();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['add'])) {
                $imagePath = '';
                if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $imagePath = 'assets/uploads/' . basename($_FILES['image']['name']);
                    move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
                }
                $this->productModel->addProduct($_SESSION['user']['id'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $imagePath, $_POST['categoryId']);
            } elseif (isset($_POST['edit'])) {
                $this->productModel->updateProduct($_POST['id'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['stock'], $_POST['categoryId']);
            } elseif (isset($_POST['delete'])) {
                $this->productModel->deleteProduct($_POST['id']);
            }
            header("Location: ?controller=product&action=manageProducts");
        }
        include 'views/manageProducts.php';
    }
}
?>