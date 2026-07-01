<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != "Admin") {
    header("Location: shop.php");
    exit();
}

$sql = "
SELECT
orders.id,
users.fullname,
orders.total_price,
orders.order_date
FROM orders
INNER JOIN users
ON orders.user_id = users.id
ORDER BY orders.order_date DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>All Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="dashboard.php">

📚 Library Admin

</a>

<div>

<a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>

<a href="books.php" class="btn btn-light btn-sm">Books</a>

<a href="all_orders.php" class="btn btn-primary btn-sm">Orders</a>

<a href="users.php" class="btn btn-light btn-sm">Users</a>

<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2>Customer Orders</h2>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>Order ID</th>

<th>Customer</th>

<th>Total</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

?>

<tr>

<td>#<?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['fullname']); ?></td>

<td>₱<?= number_format($row['total_price'],2); ?></td>

<td><?= $row['order_date']; ?></td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="4" class="text-center">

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