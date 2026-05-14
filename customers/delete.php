<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'] ?? null;

if(!$id){
    die("Invalid Request");
}

$sql = "DELETE FROM customers WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

header("Location: index.php");
exit;