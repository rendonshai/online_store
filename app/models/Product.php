<?php
class Product {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function getAllProducts(){
        $stmt = $this->conn->query("SELECT * FROM products");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}