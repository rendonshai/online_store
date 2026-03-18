<?php
$dsn = 'mysql:host=localhost;dbname=online_store;charset=utf8';
$pdo = new PDO($dsn, 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$stmt = $pdo->query('SELECT id, name, email FROM users');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
if(empty($rows)){
    echo "(no users)\n";
    exit;
}
foreach($rows as $r){
    echo $r['id'] . ' - ' . $r['name'] . ' <' . $r['email'] . ">\n";
}
