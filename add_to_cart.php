<?php

session_start();
require_once "config/database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user_id'];

$book = (int)$_GET['id'];

$check = $conn->prepare("
SELECT *
FROM cart
WHERE user_id=?
AND book_id=?
");

$check->bind_param("ii",$user,$book);

$check->execute();

$result = $check->get_result();

if($result->num_rows>0){

$conn->query("
UPDATE cart
SET quantity=quantity+1
WHERE user_id=$user
AND book_id=$book
");

}else{

$stmt=$conn->prepare("
INSERT INTO cart(user_id,book_id,quantity)
VALUES(?,?,1)
");

$stmt->bind_param("ii",$user,$book);

$stmt->execute();

}

header("Location: cart.php");

exit();

?>