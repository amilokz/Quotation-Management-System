<?php
require '../config/database.php';
header('Content-Type: text/plain');

$id = $_POST['quotation_id'];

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

$update = $pdo->prepare("
    UPDATE quotations 
    SET subtotal = :s, gst_total = :g, grand_total = :t
    WHERE id = :id
");

$update->execute([
    ':s' => $data['subtotal'],
    ':g' => $data['gst_total'],
    ':t' => $data['grand_total'],
    ':id' => $id
]);

echo "saved";
exit;