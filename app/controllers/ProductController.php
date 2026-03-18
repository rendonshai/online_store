<?php
class ProductController {
    private $productModel;

    public function __construct($conn){
        $this->productModel = new Product($conn);
    }

    public function index(){
        $products = $this->productModel->getAllProducts();
        $isLoggedIn = isset($_SESSION['user_id']);

        include __DIR__ . '/../views/products/index.php';
    }
}