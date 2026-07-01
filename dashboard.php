<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Admin only
if ($_SESSION['role'] != "Admin") {
    header("Location: shop.php");
    exit();
}

// Counts
$books = $conn->query("SELECT COUNT(*) AS total FROM books");
$totalBooks = $books->fetch_assoc()['total'];

$users = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $users->fetch_assoc()['total'];

$orders = $conn->query("SELECT COUNT(*) AS total FROM orders");
$totalOrders = $orders->fetch_assoc()['total'];

$revenue = $conn->query("SELECT SUM(total_price) AS total FROM orders");
$totalRevenue = $revenue->fetch_assoc()['total'];

if ($totalRevenue == "") {
    $totalRevenue = 0;
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="dashboard.php">

📚 Library Admin

</a>

<div>

<a href="dashboard.php" class="btn btn-light btn-sm">

Dashboard

</a>

<a href="books.php" class="btn btn-light btn-sm">

Books

</a>

<a href="all_orders.php" class="btn btn-light btn-sm">

Orders

</a>

<a href="users.php" class="btn btn-light btn-sm">

Users

</a>

<a href="logout.php" class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2>

Welcome,

<?= htmlspecialchars($_SESSION['fullname']); ?>

</h2>

<p class="text-muted">

Administrator Panel

</p>

<hr>

<div class="row">

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Total Books</h6>

<h2><?= $totalBooks ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Total Users</h6>

<h2><?= $totalUsers ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Total Orders</h6>

<h2><?= $totalOrders ?></h2>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

<h6>Total Revenue</h6>

<h2>

₱<?= number_format($totalRevenue,2) ?>

</h2>

</div>

</div>

</div>

</div>

<hr>

<h4>Quick Actions</h4>

<div class="mt-3">

<a href="books.php" class="btn btn-primary">

Manage Books

</a>

<a href="add_book.php" class="btn btn-success">

Add New Book

</a>

<a href="all_orders.php" class="btn btn-warning">

View Orders

</a>

<a href="users.php" class="btn btn-secondary">

Manage Users

</a>

</div>

</div>

</body>

</html>