<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM terms_conditions WHERE id = :id");
$stmt->execute([':id' => $id]);

$term = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$term){
    die("Term not found");
}

if(isset($_POST['update'])){

    $title = $_POST['title'];
    $description = $_POST['description'];

    $sql = "UPDATE terms_conditions
            SET title = :title,
                description = :description
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':id' => $id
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

<h3>Edit Terms</h3>

<form method="POST">

<div class="mb-3">
    <label>Title</label>
    <input type="text" name="title"
           class="form-control"
           value="<?= htmlspecialchars($term['title']) ?>" required>
</div>

<div class="mb-3">
    <label>Description</label>
<textarea name="description" class="form-control"><?= htmlspecialchars($term['description']) ?></textarea>
</div>

<button name="update" class="btn btn-primary">
    Update
</button>

</form>

</div>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>