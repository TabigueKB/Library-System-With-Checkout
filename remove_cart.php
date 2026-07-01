<?php
session_start();
require_once "config/database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("DELETE FROM cart WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

header("Location: cart.php");

exit();
?>