<?php
class Cart {
    public function __construct(){
        if(!isset($_SESSION['cart'])){
            $_SESSION['cart'] = [];
        }
    }

    public function add($product_id, $quantity = 1){
        if(isset($_SESSION['cart'][$product_id])){
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }

    public function getCart(){
        return $_SESSION['cart'];
    }

    public function remove($product_id){
        unset($_SESSION['cart'][$product_id]);
    }

    public function clear(){
        $_SESSION['cart'] = [];
    }

    public function getTotal($conn){
        $total = 0;
        foreach($_SESSION['cart'] as $id => $qty){
            $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            if($product){
                $total += $product['price'] * $qty;
            }
        }
        return $total;
    }
}