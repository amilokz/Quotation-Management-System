<?php

require '../includes/auth_check.php';
require '../config/database.php';

     $sql = "SELECT q.*, c.name as customer_name
            FROM quotations q
         JOIN customers c ON q.customer_id = c.id
        ORDER BY q.id DESC";

    $quotations = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="d-flex">

    <?php include '../includes/sidebar.php'; ?>

    <div class="container-fluid p-4">

   <div class="d-flex justify-content-between mb-3">
        <h3>Quotations</h3>
    <a href="create.php" class="btn btn-primary">Create Quotation</a>
</div>

      <table class="table table-bordered table-striped">

<thead>
<tr>
    <th>ID</th>
    <th>Quotation No</th>
    <th>Customer</th>
    <th>Date</th>
    <th>Validity</th>
    <th>Total</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php foreach($quotations as $q): ?>

<tr>
    <td><?= $q['id'] ?></td>
    <td><?= $q['quotation_no'] ?></td>
    <td><?= $q['customer_name'] ?></td>
    <td><?= $q['quotation_date'] ?></td>
    <td><?= $q['validity_date'] ?></td>
    <td><?= $q['grand_total'] ?></td>

    <td>

        <a href="view.php?id=<?= $q['id'] ?>" class="btn btn-info btn-sm">
            View
        </a>

     <a href="print.php?id=<?= $q['id'] ?>" class="btn btn-dark btn-sm">
        Print
    </a>

    </td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

<?php include '../includes/footer.php'; ?>