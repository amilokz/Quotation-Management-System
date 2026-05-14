<?php
require '../config/database.php';
header('Cache-Control: no-cache, must-revalidate');

$id = $_GET['quotation_id'];

$stmt = $pdo->prepare("
    SELECT qi.*, i.name 
    FROM quotation_items qi
    JOIN items i ON qi.item_id = i.id
    WHERE qi.quotation_id = :id
");

$stmt->execute([':id' => $id]);
$items = $stmt->fetchAll();

if (count($items) > 0) {
    foreach($items as $i){
        echo "<tr>
            <td>{$i['name']}</td>
            <td>{$i['quantity']}</td>
            <td>{$i['price']}</td>
            <td>{$i['total']}</td>
            <td>
                <button onclick='deleteItem({$i['id']})' class='btn btn-danger btn-sm'>X</button>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>No items added yet</td></tr>";
}
exit;