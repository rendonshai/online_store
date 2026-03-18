<?php
class Order {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function create($user_id, $total, $cart_items){
        // Insert order
        $stmt = $this->conn->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$user_id, $total]);
        $order_id = $this->conn->lastInsertId();

        // Insert order items
        foreach($cart_items as $product_id => $quantity){
            // Get current price
            $stmt = $this->conn->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $price = $product['price'];

            $stmt = $this->conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->execute([$order_id, $product_id, $quantity, $price]);
        }

        return $order_id;
    }
}