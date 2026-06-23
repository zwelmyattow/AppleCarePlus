<?php
session_start();
require 'AppleCarePlusdb.php';

if (!isset($_SESSION['id'])) {
    header("Location: accessories_logged.php");
    exit();
}

$user_id = $_SESSION['id'];

try {
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    header("Location: cart_logged.php"); // redirect to cart page after deletion
    exit();
} catch (PDOException $e) {
    echo "Error deleting cart items: " . $e->getMessage();
}
?>
