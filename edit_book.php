<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: books.php");
    exit();
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM books WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['error'] = "Book not found.";
    header("Location: books.php");
    exit();
}

$book = $result->fetch_assoc();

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

        $message = "Please complete all required fields.";
        $messageType = "danger";

    } else {

        $update = $conn->prepare("
            UPDATE books
            SET
                title=?,
                author=?,
                category=?,
                price=?,
                stock=?,
                description=?
            WHERE id=?
        ");

        $update->bind_param(
            "sssdisi",
            $title,
            $author,
            $category,
            $price,
            $stock,
            $description,
            $id
        );

        if ($update->execute()) {

            $_SESSION['success'] = "Book updated successfully.";

            header("Location: books.php");
            exit();

        } else {

            $message = "Failed to update book.";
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

<title>Edit Book</title>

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

<h3>Edit Book</h3>

</div>

<div class="card-body">

<?php if($message!=""){ ?>

<div class="alert alert-<?= $messageType ?>">

<?= $message ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Book Title</label>

<input
type="text"
name="title"
class="form-control"
value="<?= htmlspecialchars($book['title']); ?>"
required>

</div>

<div class="mb-3">

<label>Author</label>

<input
type="text"
name="author"
class="form-control"
value="<?= htmlspecialchars($book['author']); ?>"
required>

</div>

<div class="mb-3">

<label>Category</label>

<input
type="text"
name="category"
class="form-control"
value="<?= htmlspecialchars($book['category']); ?>"
required>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="<?= $book['price']; ?>"
required>

</div>

<div class="mb-3">

<label>Stock</label>

<input
type="number"
name="stock"
class="form-control"
value="<?= $book['stock']; ?>"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"><?= htmlspecialchars($book['description']); ?></textarea>

</div>

<button class="btn btn-warning">

Update Book

</button>

<a href="books.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>