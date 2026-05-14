<?php

require '../includes/auth_check.php';
require '../config/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM items WHERE id = :id");

$stmt->execute([':id'=>$id]);

header("Location:index.php");
exit;