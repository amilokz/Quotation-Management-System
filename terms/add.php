<?php

require '../includes/auth_check.php';
require '../config/database.php';

if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "INSERT INTO terms_conditions(title,description)
            VALUES(:title,:description)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':description' => $description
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

<h3>Add Terms</h3>

<form method="POST">

<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control"></textarea>
</div>

<button name="submit" class="btn btn-success">Save</button>

</form>

</div>
</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>