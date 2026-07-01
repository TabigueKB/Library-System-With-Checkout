<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "Invalid request.";
    header("Location: books.php");
    exit();
}

$id = (int)$_GET['id'];

// Check if the book exists
$check = $conn->prepare("SELECT id FROM books WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    $_SESSION['error'] = "Book not found.";
    header("Location: books.php");
    exit();
}

// Delete the book
$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Book deleted successfully.";
} else {
    $_SESSION['error'] = "Failed to delete book.";
}

header("Location: books.php");
exit();
?>