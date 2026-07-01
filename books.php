<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {

    $search = trim($_GET['search']);

    $stmt = $conn->prepare("
        SELECT *
        FROM books
        WHERE title LIKE ?
        OR author LIKE ?
        OR category LIKE ?
        ORDER BY id DESC
    ");

    $keyword = "%".$search."%";

    $stmt->bind_param("sss", $keyword, $keyword, $keyword);

    $stmt->execute();

    $result = $stmt->get_result();

} else {

    $result = $conn->query("
        SELECT *
        FROM books
        ORDER BY id DESC
    ");

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Books</title>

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

<a href="books.php" class="btn btn-primary btn-sm">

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

<h2>Books</h2>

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

<div class="d-flex justify-content-between mb-3">

<form method="GET" class="d-flex">

<input
type="text"
name="search"
class="form-control me-2"
placeholder="Search book..."
value="<?= htmlspecialchars($search); ?>">

<button class="btn btn-primary">

Search

</button>

</form>

<a href="add_book.php" class="btn btn-success">

+ Add Book

</a>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Title</th>

<th>Author</th>

<th>Category</th>

<th>Price</th>

<th>Stock</th>

<th width="150">Actions</th>

</tr>

</thead>

<tbody>

<?php

if($result->num_rows>0){

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['title']); ?></td>

<td><?= htmlspecialchars($row['author']); ?></td>

<td><?= htmlspecialchars($row['category']); ?></td>

<td>₱<?= number_format($row['price'],2); ?></td>

<td><?= $row['stock']; ?></td>

<td>

<a
href="edit_book.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="delete_book.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this book?')">

Delete

</a>

</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="7" class="text-center">

No books found.

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</div>

</body>

</html>