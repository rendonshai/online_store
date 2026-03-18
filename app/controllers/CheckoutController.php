<?php

class CheckoutController {
    private $cart;
    private $order;

    public function __construct($conn){
        $this->conn = $conn;
        $this->cart = new Cart();
        $this->order = new Order($conn);
    }

    public function process(){

        // ✅ REQUIRE LOGIN (ADDED)
        if(!isset($_SESSION['user_id'])){
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        // GET CART
        $cart_items = $this->cart->getCart();
        if(!$cart_items){
            die("Cart is empty");
        }

        // COMPUTE TOTAL
        $total = 0;
        foreach($cart_items as $id => $qty){
            $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            $total += $product['price'] * $qty;
        }

        // ✅ USE LOGGED-IN USER
        $user_id = $_SESSION['user_id'];
        $order_id = $this->order->create($user_id, $total, $cart_items);

        // PAYMONGO FORMAT
        $amount = $total * 100;

        $data = [
            "data" => [
                "attributes" => [
                    "line_items" => [[
                        "name" => "Order #$order_id",
                        "amount" => $amount,
                        "currency" => "PHP",
                        "quantity" => 1
                    ]],
                    "payment_method_types" => ["gcash","card"],
                    "success_url" => "http://localhost/online_store_mvc/orders/success/$order_id",
                    "cancel_url" => "http://localhost/online_store_mvc/orders/cancel/$order_id"
                ]
            ]
        ];

        // CURL REQUEST TO PAYMONGO
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.paymongo.com/v1/checkout_sessions");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, PAYMONGO_SECRET . ":");
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);

        if(curl_errno($ch)){
            die("Curl error: " . curl_error($ch));
        }

        $result = json_decode($response, true);

        if(isset($result['data']['attributes']['checkout_url'])){
            header("Location: " . $result['data']['attributes']['checkout_url']);
            exit;
        } else {
            echo "Payment initialization failed";
        }
    }
}