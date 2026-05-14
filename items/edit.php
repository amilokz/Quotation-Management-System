<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id");
$stmt->execute([':id'=>$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['update'])){

    $sql = "UPDATE items SET
    name=:name,
    category=:category,
    cost_price=:cost_price,
    sale_price=:sale_price,
    gst_percent=:gst_percent,
    barcode=:barcode
    WHERE id=:id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name'=>$_POST['name'],
        ':category'=>$_POST['category'],
        ':cost_price'=>$_POST['cost_price'],
        ':sale_price'=>$_POST['sale_price'],
        ':gst_percent'=>$_POST['gst_percent'],
        ':barcode'=>$_POST['barcode'],
        ':id'=>$id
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

<h3>Edit Item</h3>

<form method="POST">

<input type="text" name="name" value="<?= $item['name'] ?>" class="form-control mb-2">

<input type="text" name="category" value="<?= $item['category'] ?>" class="form-control mb-2">

<input type="number" name="cost_price" value="<?= $item['cost_price'] ?>" class="form-control mb-2">

<input type="number" name="sale_price" value="<?= $item['sale_price'] ?>" class="form-control mb-2">

<input type="number" name="gst_percent" value="<?= $item['gst_percent'] ?>" class="form-control mb-2">

<input type="text" name="barcode" value="<?= $item['barcode'] ?>" class="form-control mb-2">

<button name="update" class="btn btn-primary">Update</button>

</form>

</div>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>