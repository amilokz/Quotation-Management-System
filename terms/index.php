<?php

require '../includes/auth_check.php';
require '../config/database.php';

$terms = $pdo->query("SELECT * FROM terms_conditions ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="d-flex">

<?php include '../includes/sidebar.php'; ?>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between mb-3">
        <h3>Terms & Conditions</h3>
        <a href="add.php" class="btn btn-primary">Add Terms</a>
    </div>

    <table class="table table-bordered">

        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($terms as $t): ?>

            <tr>
                <td><?= $t['id'] ?></td>
            <td><?= htmlspecialchars($t['title']) ?></td>
<td><?= htmlspecialchars($t['description']) ?></td>

                <td>
                    <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?= $t['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this term?')">Delete</a>
                </td>
            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

</div>

<?php include '../includes/footer.php'; ?>