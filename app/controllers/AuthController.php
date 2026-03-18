<?php
class AuthController {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function showLogin(){
        $error = '';
        $base = BASE_URL;
        include __DIR__ . '/../views/auth/login.php';
    }

    public function showRegister(){
        $error = '';
        $base = BASE_URL;
        include __DIR__ . '/../views/auth/register.php';
    }

    public function login(){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE name = :username OR email = :username LIMIT 1");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: " . BASE_URL . "/");
            exit;
        } else {
            $error = "Invalid login credentials";
            include __DIR__ . '/../views/auth/login.php';
        }
    }

    public function register(){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE name = :username OR email = :email LIMIT 1");
        $stmt->execute(['username'=>$username, 'email'=>$email]);
        $exists = $stmt->fetch(PDO::FETCH_ASSOC);

        if($exists){
            $error = "Username or email already exists";
            include __DIR__ . '/../views/auth/register.php';
        } else {
            $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (:username, :email, :password)");
            $stmt->execute(['username'=>$username, 'email'=>$email, 'password'=>$password]);

            $_SESSION['user_id'] = $this->conn->lastInsertId();
            $_SESSION['username'] = $username;
            header("Location: " . BASE_URL . "/");
            exit;
        }
    }

    public function logout(){
        session_destroy();
        header("Location: " . BASE_URL . "/login");
        exit;
    }
}