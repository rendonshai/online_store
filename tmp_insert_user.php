<?php
$dsn = 'mysql:host=localhost;dbname=online_store;charset=utf8';
$pdo = new PDO($dsn, 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$name = 'Test User';
$email = 'test@example.com';
$pass = password_hash('password', PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $pass]);
echo "Inserted user id " . $pdo->lastInsertId() . "\n";
