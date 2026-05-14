<?php
require '../config/database.php';
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

$id = $_GET['quotation_id'];

$stmt = $pdo->prepare("
    SELECT 
        COALESCE(SUM(qi.total), 0) as subtotal,
        COALESCE(SUM(qi.total * i.gst_percent / 100), 0) as gst_total,
        COALESCE(SUM(qi.total + (qi.total * i.gst_percent / 100)), 0) as grand_total
    FROM quotation_items qi
    JOIN items i ON qi.item_id = i.id
    WHERE qi.quotation_id = :id
");

$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($data);
exit;