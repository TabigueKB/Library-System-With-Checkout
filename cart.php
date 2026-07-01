<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT
    cart.id,
    cart.quantity,
    books.title,
    books.price,
    books.stock
FROM cart
INNER JOIN books
ON cart.book_id = books.id
WHERE cart.user_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Shopping Cart</title>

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

<a href="orders.php" class="btn btn-warning">

My Orders

</a>

<a href="logout.php" class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2>My Cart</h2>

<?php if($result->num_rows==0){ ?>

<div class="alert alert-info">

Your cart is empty.

</div>

<a href="shop.php" class="btn btn-primary">

Browse Books

</a>

<?php }else{ ?>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>Book</th>

<th>Price</th>

<th>Quantity</th>

<th>Subtotal</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php

while($row=$result->fetch_assoc()){

$subtotal = $row['price'] * $row['quantity'];

$total += $subtotal;

?>

<tr>

<td><?= htmlspecialchars($row['title']) ?></td>

<td>₱<?= number_format($row['price'],2) ?></td>

<td><?= $row['quantity'] ?></td>

<td>₱<?= number_format($subtotal,2) ?></td>

<td>

<a
href="remove_cart.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Remove this book from cart?')">

Remove

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<div class="card">

<div class="card-body">

<h4>

Total:

<strong>

₱<?= number_format($total,2) ?>

</strong>

</h4>

<a
href="checkout.php"
class="btn btn-success">

Checkout

</a>

</div>

</div>

<?php } ?>

</div>

</body>

</html>