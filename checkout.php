<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$conn->begin_transaction();

try {

    // Get cart items
    $stmt = $conn->prepare("
        SELECT
            cart.book_id,
            cart.quantity,
            books.price,
            books.stock
        FROM cart
        INNER JOIN books
        ON cart.book_id = books.id
        WHERE cart.user_id=?
    ");

    $stmt->bind_param("i",$user_id);
    $stmt->execute();

    $cart = $stmt->get_result();

    if($cart->num_rows==0){
        throw new Exception("Cart is empty.");
    }

    $total = 0;
    $items = [];

    while($row=$cart->fetch_assoc()){

        if($row['quantity']>$row['stock']){
            throw new Exception("Insufficient stock.");
        }

        $subtotal = $row['quantity'] * $row['price'];

        $total += $subtotal;

        $items[] = $row;

    }

    // Create Order
    $order = $conn->prepare("
        INSERT INTO orders(user_id,total_price)
        VALUES(?,?)
    ");

    $order->bind_param("id",$user_id,$total);

    $order->execute();

    $order_id = $conn->insert_id;

    // Save Order Items
    foreach($items as $item){

        $insert = $conn->prepare("
            INSERT INTO order_items
            (order_id,book_id,quantity,price)
            VALUES(?,?,?,?)
        ");

        $insert->bind_param(
            "iiid",
            $order_id,
            $item['book_id'],
            $item['quantity'],
            $item['price']
        );

        $insert->execute();

        // Update Stock
        $update = $conn->prepare("
            UPDATE books
            SET stock = stock - ?
            WHERE id = ?
        ");

        $update->bind_param(
            "ii",
            $item['quantity'],
            $item['book_id']
        );

        $update->execute();

    }

    // Clear Cart
    $clear = $conn->prepare("
        DELETE FROM cart
        WHERE user_id=?
    ");

    $clear->bind_param("i",$user_id);

    $clear->execute();

    $conn->commit();

    $_SESSION['success']="Purchase completed successfully.";

    header("Location: orders.php");

    exit();

}catch(Exception $e){

    $conn->rollback();

    $_SESSION['error']=$e->getMessage();

    header("Location: cart.php");

    exit();

}
?>