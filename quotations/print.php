<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'];

// QUOTATION
$stmt = $pdo->prepare("
    SELECT q.*, c.name as customer_name, c.phone, c.address
    FROM quotations q
    JOIN customers c ON q.customer_id = c.id
    WHERE q.id = :id
");

$stmt->execute([':id'=>$id]);
$q = $stmt->fetch();

// ITEMS
$stmt2 = $pdo->prepare("
    SELECT qi.*, i.name
    FROM quotation_items qi
    JOIN items i ON qi.item_id = i.id
    WHERE qi.quotation_id = :id
");

$stmt2->execute([':id'=>$id]);
$items = $stmt2->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Quotation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            padding: 20px;
        }

        .invoice-box {
            max-width: 900px;
            margin: auto;
            padding: 20px;
            border: 1px solid #eee;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="invoice-box">

    <div class="d-flex justify-content-between">

        <h2>Quotation</h2>

        <button onclick="window.print()" class="btn btn-primary no-print">
            Print
        </button>

    </div>

    <hr>

    <h5>Quotation No: <?= $q['quotation_no'] ?></h5>
    <p><b>Customer:</b> <?= $q['customer_name'] ?></p>
    <p><b>Phone:</b> <?= $q['phone'] ?></p>
    <p><b>Address:</b> <?= $q['address'] ?></p>

    <hr>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($items as $i): ?>

            <tr>
                <td><?= $i['name'] ?></td>
                <td><?= $i['quantity'] ?></td>
                <td><?= $i['price'] ?></td>
                <td><?= $i['total'] ?></td>
            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <hr>

    <h4 class="text-end">
        Grand Total: PKR <?= number_format($q['grand_total'], 2) ?>
    </h4>

</div>

</body>
</html>