<?php
require '../config/database.php';

$quotation_id = $_POST['quotation_id'];
$item_id = $_POST['item_id'];
$qty = $_POST['qty'];
$price = $_POST['price'];

$total = $qty * $price;

$stmt = $pdo->prepare("
    INSERT INTO quotation_items 
    (quotation_id, item_id, quantity, price, total)
    VALUES (:q, :i, :qty, :price, :total)
");

$stmt->execute([
    ':q' => $quotation_id,
    ':i' => $item_id,
    ':qty' => $qty,
    ':price' => $price,
    ':total' => $total
]);

echo "success";