<?php
$dsn = 'mysql:host=localhost;dbname=online_store;charset=utf8';
$pdo = new PDO($dsn, 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$stmt = $pdo->query('SHOW CREATE TABLE orders');
$row = $stmt->fetch(PDO::FETCH_ASSOC);
echo $row['Create Table'];
