<?php
include 'AppleCarePlusdb.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = $_POST['order_id'];
    $status = $_POST['status'];

    $sql = "UPDATE orders SET status = :status WHERE id = :order_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':status' => $status, ':order_id' => $orderId]);

    $_SESSION['notification'] = "Order status updated successfully!";
    header("Location: admin_order_table.php");
    exit;
}
?>