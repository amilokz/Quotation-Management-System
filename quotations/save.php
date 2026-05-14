<?php

require '../includes/auth_check.php';
require '../config/database.php';

if(isset($_POST)){

    $quotation_no = "QT-" . time();

    $sql = "INSERT INTO quotations
    (quotation_no,customer_id,quotation_date,validity_date,notes)
    VALUES
    (:quotation_no,:customer_id,:quotation_date,:validity_date,:notes)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':quotation_no' => $quotation_no,
        ':customer_id' => $_POST['customer_id'],
        ':quotation_date' => $_POST['quotation_date'],
        ':validity_date' => $_POST['validity_date'],
        ':notes' => $_POST['notes']
    ]);

    $quotation_id = $pdo->lastInsertId();

    header("Location:view.php?id=".$quotation_id);
    exit;
}