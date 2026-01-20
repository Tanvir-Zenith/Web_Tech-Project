<?php
require_once 'models/CategoryModel.php';

class CategoryController {
    private $categoryModel;

    public function __construct() {
        $this->categoryModel = new CategoryModel();
    }

    
    public function manageCategories() {
        if ($_SESSION['user']['role'] != 'admin') header("Location: ?controller=dashboard&action=index");
        $categories = $this->categoryModel->getAllCategories();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->categoryModel->addCategory($_POST['name']);
            header("Location: ?controller=category&action=manageCategories");
        }
        include 'views/manageCategories.php';
    }
}
?>