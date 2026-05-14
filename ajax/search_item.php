<?php

require '../config/database.php';

$barcode = $_POST['barcode'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM items WHERE barcode = :barcode");
$stmt->execute([':barcode' => $barcode]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($item);