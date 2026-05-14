<?php

require '../config/database.php';
header('Content-Type: application/json');


$id = $_POST['id'];

$stmt = $pdo->prepare("DELETE FROM quotation_items WHERE id = :id");
$stmt->execute([':id'=>$id]);

echo "deleted";