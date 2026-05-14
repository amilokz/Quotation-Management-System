<?php

require '../includes/auth_check.php';
require '../config/database.php';

$stmt = $pdo->query("SELECT * FROM items ORDER BY id DESC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="d-flex">

<?php include '../includes/sidebar.php'; ?>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Items</h3>
        <a href="add.php" class="btn btn-primary">Add Item</a>
    </div>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Cost Price</th>
                <th>Sale Price</th>
                <th>GST %</th>
                <th>Barcode</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($items as $item): ?>

            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= $item['name'] ?></td>
                <td><?= $item['category'] ?></td>
                <td><?= $item['cost_price'] ?></td>
                <td><?= $item['sale_price'] ?></td>
                <td><?= $item['gst_percent'] ?></td>
                <td><?= $item['barcode'] ?></td>

                <td>
                    <a href="edit.php?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?= $item['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete Item?')">Delete</a>
                </td>
            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

</div>

<?php include '../includes/footer.php'; ?>