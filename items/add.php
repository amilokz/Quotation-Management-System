<?php

require '../includes/auth_check.php';
require '../config/database.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $category = $_POST['category'];
    $cost_price = $_POST['cost_price'];
    $sale_price = $_POST['sale_price'];
    $gst_percent = $_POST['gst_percent'];
    $barcode = $_POST['barcode'];

    $sql = "INSERT INTO items
    (name,category,cost_price,sale_price,gst_percent,barcode)
    VALUES
    (:name,:category,:cost_price,:sale_price,:gst_percent,:barcode)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':category' => $category,
        ':cost_price' => $cost_price,
        ':sale_price' => $sale_price,
        ':gst_percent' => $gst_percent,
        ':barcode' => $barcode
    ]);

    header("Location:index.php");
    exit;
}

include '../includes/header.php';
?>

<div class="d-flex">

<?php include '../includes/sidebar.php'; ?>

<div class="container-fluid p-4">

<div class="card">

<div class="card-body">

<h3 class="mb-4">Add Item</h3>

<form method="POST">

<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
    <label>Category</label>
    <input type="text" name="category" class="form-control">
</div>

<div class="mb-3">
    <label>Cost Price</label>
    <input type="number" step="0.01" name="cost_price" class="form-control">
</div>

<div class="mb-3">
    <label>Sale Price</label>
    <input type="number" step="0.01" name="sale_price" class="form-control">
</div>

<div class="mb-3">
    <label>GST %</label>
    <input type="number" step="0.01" name="gst_percent" class="form-control">
</div>

<div class="mb-3">
    <label>Barcode</label>
    <input type="text" name="barcode" class="form-control">
</div>

<button type="submit" name="submit" class="btn btn-success">
    Save Item
</button>

</form>

</div>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>