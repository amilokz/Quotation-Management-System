<?php

session_start();

if(!isset($_SESSION['user_id'])){

    header("Location: /quotation-system/login.php");
    exit;
}