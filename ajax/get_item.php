<?php
require '../config/database.php';
header('Content-Type: application/json');

$id = $_POST['id'];

$stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id");
$stmt->execute([':id' => $id]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item) {
    echo json_encode([
        'id' => $item['id'],
        'name' => $item['name'],
        'sale_price' => $item['sale_price'],
        'gst_percent' => $item['gst_percent'],
        'barcode' => $item['barcode']
    ]);
} else {
    echo json_encode(['error' => 'Item not found']);
}
exit;