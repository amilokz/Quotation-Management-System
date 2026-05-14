<?php

require '../includes/auth_check.php';
require '../config/database.php';

$sql = "SELECT * FROM customers ORDER BY id DESC";

$stmt = $pdo->query($sql);

$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';

?>

<div class="d-flex">

    <?php include '../includes/sidebar.php'; ?>

    <div class="container-fluid p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3>Customers</h3>

            <a href="add.php" class="btn btn-primary">
                Add Customer
            </a>

        </div>

        <table class="table table-bordered table-striped">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach($customers as $customer): ?>

                    <tr>

                        <td><?php echo $customer['id']; ?></td>

                        <td><?php echo $customer['name']; ?></td>

                        <td><?php echo $customer['email']; ?></td>

                        <td><?php echo $customer['phone']; ?></td>

                        <td>

                            <a
                                href="edit.php?id=<?php echo $customer['id']; ?>"
                                class="btn btn-warning btn-sm"
                            >
                                Edit
                            </a>

                            <a
                                href="delete.php?id=<?php echo $customer['id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete Customer?')"
                            >
                                Delete
                            </a>
 
                            </td>

                            </tr>

                             <?php endforeach; ?>

                      </tbody>

                 </table>

    </div>

</div>

<?php include '../includes/footer.php'; ?>