<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);
    $description = trim($_POST['description']);

    if (
        empty($title) ||
        empty($author) ||
        empty($category) ||
        $price === "" ||
        $stock === ""
    ) {

        $message = "Please fill in all required fields.";
        $messageType = "danger";

    } elseif (!is_numeric($price) || $price < 0) {

        $message = "Price must be a valid number.";
        $messageType = "danger";

    } elseif (!is_numeric($stock) || $stock < 0) {

        $message = "Stock must be a valid number.";
        $messageType = "danger";

    } else {

        $stmt = $conn->prepare("
            INSERT INTO books
            (title, author, category, price, stock, description)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssdis",
            $title,
            $author,
            $category,
            $price,
            $stock,
            $description
        );

        if ($stmt->execute()) {

            $_SESSION['success'] = "Book added successfully.";

            header("Location: books.php");
            exit();

        } else {

            $message = "Failed to add book.";
            $messageType = "danger";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Add Book</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="dashboard.php">

📚 Library System

</a>

<div>

<a href="dashboard.php" class="btn btn-light btn-sm">Dashboard</a>

<a href="books.php" class="btn btn-primary btn-sm">Books</a>

<a href="cart.php" class="btn btn-light btn-sm">Cart</a>

<a href="orders.php" class="btn btn-light btn-sm">Orders</a>

<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card">

<div class="card-header">

<h3>Add Book</h3>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert alert-<?= $messageType ?>">

<?= $message ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">Book Title</label>

<input
type="text"
name="title"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Author</label>

<input
type="text"
name="author"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Category</label>

<input
type="text"
name="category"
class="form-control"
placeholder="Programming, Fiction, Science..."
required>

</div>

<div class="mb-3">

<label class="form-label">Price (₱)</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Stock</label>

<input
type="number"
name="stock"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">Description</label>

<textarea
name="description"
class="form-control"
rows="4"></textarea>

</div>

<button
type="submit"
class="btn btn-success">

Save Book

</button>

<a
href="books.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>