<?php
session_start();
require 'AppleCarePlusdb.php';

// Correct session variable check
if (!isset($_SESSION['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: HomePage.php");
    exit();
}

// Use the correct session key
$user_id = $_SESSION['id'];

$cart_id = filter_var($_POST['cart_id'], FILTER_VALIDATE_INT);
$quantity = filter_var($_POST['quantity'], FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 100]
]);

if (!$cart_id || !$quantity) {
    $_SESSION['error'] = "Invalid request";
    header("Location: cart_admin.php");
    exit();
}

try {
    // Verify the cart item belongs to the user and stock is available
    $stmt = $conn->prepare("
        UPDATE cart_items c
        JOIN accessories a ON c.accessory_id = a.id
        SET c.quantity = :quantity
        WHERE c.id = :cart_id AND c.user_id = :user_id
        AND a.stock_quantity >= :quantity
    ");
    
    $stmt->execute([
        ':quantity' => $quantity,
        ':cart_id' => $cart_id,
        ':user_id' => $user_id
    ]);
    
    if ($stmt->rowCount() === 0) {
        throw new Exception("Failed to update cart. Item may be out of stock or not belong to this user.");
    }
    
    $_SESSION['success'] = "Cart updated successfully";
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
}

header("Location: cart_admin.php");
exit();