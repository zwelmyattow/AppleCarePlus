<?php
session_start();
require 'AppleCarePlusdb.php';

// Correct session key and method check
if (!isset($_SESSION['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: HomePage.php");
    exit();
}

$user_id = $_SESSION['id']; // Corrected session variable
$cart_id = filter_var($_POST['cart_id'], FILTER_VALIDATE_INT);

if (!$cart_id) {
    $_SESSION['error'] = "Invalid request";
    header("Location: cart_admin.php");
    exit();
}

try {
    $stmt = $conn->prepare("DELETE FROM cart_items 
                            WHERE id = :cart_id AND user_id = :user_id");
    $stmt->execute([
        ':cart_id' => $cart_id,
        ':user_id' => $user_id
    ]);

    $_SESSION['success'] = "Item removed from cart";
} catch (Exception $e) {
    $_SESSION['error'] = "Error removing item: " . $e->getMessage();
}

header("Location: cart_admin.php");
exit();
