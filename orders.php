<?php
session_start();
require_once "config/database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user=$_SESSION['user_id'];

$stmt=$conn->prepare("
SELECT *
FROM orders
WHERE user_id=?
ORDER BY order_date DESC
");

$stmt->bind_param("i",$user);

$stmt->execute();

$result=$stmt->get_result();
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="shop.php">

📚 Library Book Store

</a>

<div>

<a href="shop.php" class="btn btn-light">

Books

</a>

<a href="cart.php" class="btn btn-success">

Cart

</a>

<a href="logout.php" class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2>My Orders</h2>

<?php

if(isset($_SESSION['success'])){

?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php

unset($_SESSION['success']);

}

if(isset($_SESSION['error'])){

?>

<div class="alert alert-danger">

<?= $_SESSION['error']; ?>

</div>

<?php

unset($_SESSION['error']);

}

?>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>Order ID</th>

<th>Total</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td>#<?= $row['id']; ?></td>

<td>

₱<?= number_format($row['total_price'],2); ?>

</td>

<td>

<?= $row['order_date']; ?>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="3" class="text-center">

No orders found.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</body>

</html>