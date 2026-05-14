<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM customers WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$customer){
    die("Customer Not Found");
}

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $updateSql = "UPDATE customers
                  SET
                    name = :name,
                    email = :email,
                    phone = :phone,
                    address = :address
                  WHERE id = :id";

    $updateStmt = $pdo->prepare($updateSql);

    $updateStmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':address' => $address,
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

                <h3 class="mb-4">
                    Edit Customer
                </h3>

                <form method="POST">

                    <div class="mb-3">

                        <label>Name</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?php echo $customer['name']; ?>"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo $customer['email']; ?>"
                        >

                    </div>

                    <div class="mb-3">

                        <label>Phone</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control"
                            value="<?php echo $customer['phone']; ?>"
                        >

                    </div>

                    <div class="mb-3">

                        <label>Address</label>

                        <textarea
                            name="address"
                            class="form-control"
                        ><?php echo $customer['address']; ?></textarea>

                    </div>

                    <button
                        type="submit"
                        name="update"
                        class="btn btn-primary"
                    >
                        Update Customer
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>