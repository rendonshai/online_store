<?php
class CartController {
    private $cart;
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
        $this->cart = new Cart();
    }

    public function add(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $product_id = $_POST['product_id'];
            $quantity = $_POST['quantity'] ?? 1;
            $this->cart->add($product_id, $quantity);
        }
        header("Location: " . BASE_URL . "/");
        exit;
    }

    public function view(){
        $cart_items = $this->cart->getCart();
        $products = [];
        foreach($cart_items as $id => $qty){
            $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            if($product){
                $product['quantity'] = $qty;
                $products[] = $product;
            }
        }
        $total = $this->cart->getTotal($this->conn);
        include __DIR__ . '/../views/cart/cart.php';
    }

    public function remove(){
        if(isset($_GET['id'])){
            $this->cart->remove($_GET['id']);
        }
        header("Location: " . BASE_URL . "/cart");
        exit;
    }
}