<?php
session_start();
require_once "config/database.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$result = $conn->query("
SELECT *
FROM books
WHERE stock > 0
ORDER BY title ASC
");
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Book Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand">

📚 Library Book Store

</a>

<div>

<a href="cart.php" class="btn btn-success">

Cart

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

<h2>Available Books</h2>

<div class="row">

<?php

while($book=$result->fetch_assoc()){

?>

<div class="col-md-4 mb-4">

<div class="card">

<div class="card-body">

<h5>

<?= htmlspecialchars($book['title']); ?>

</h5>

<p>

Author:
<?= htmlspecialchars($book['author']); ?>

</p>

<p>

Category:
<?= htmlspecialchars($book['category']); ?>

</p>

<p>

Price:
<strong>

₱<?= number_format($book['price'],2); ?>

</strong>

</p>

<p>

Stock:

<?= $book['stock']; ?>

</p>

<a
href="add_to_cart.php?id=<?= $book['id']; ?>"
class="btn btn-primary">

Buy Book

</a>

</div>

</div>

</div>

<?php

}

?>

</div>

</div>

</body>

</html>