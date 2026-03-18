<?php

class User {
    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    // REGISTER USER
    public function register($name, $email, $password){

        // CHECK IF EMAIL ALREADY EXISTS
        $check = $this->conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            return false; // email already exists
        }

        // HASH PASSWORD
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // INSERT USER
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);

        return $stmt->execute();
    }

    // LOGIN USER
    public function login($email, $password){

        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        // VERIFY PASSWORD
        if($user && password_verify($password, $user['password'])){
            return $user;
        }

        return false;
    }

    // GET USER BY ID (OPTIONAL BUT USEFUL)
    public function getById($id){
        $stmt = $this->conn->prepare("SELECT id, name, email, created_at FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}