<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'] ?? null;

if(!$id){
    die("Invalid Request");
}

$stmt = $pdo->prepare("DELETE FROM terms_conditions WHERE id = :id");

$stmt->execute([
    ':id' => $id
]);

header("Location: index.php");
exit;