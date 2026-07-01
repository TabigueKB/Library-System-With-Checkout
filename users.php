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

$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Manage Users</title>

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

<a href="all_orders.php" class="btn btn-light btn-sm">Orders</a>

<a href="users.php" class="btn btn-primary btn-sm">Users</a>

<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2>Manage Users</h2>

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Full Name</th>

<th>Email</th>

<th>Role</th>

<th>Created At</th>

</tr>

</thead>

<tbody>

<?php while($row = $result->fetch_assoc()) { ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['fullname']); ?></td>

<td><?= htmlspecialchars($row['email']); ?></td>

<td><?= $row['role']; ?></td>

<td><?= $row['created_at']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>

</html>