<?php
include 'AppleCarePlusdb.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $orderId = $_POST['order_id'];

    try {
        // Begin transaction to ensure integrity
        $conn->beginTransaction();

        // First delete from order_details (child table)
        $stmtDetails = $conn->prepare("DELETE FROM order_details WHERE order_id = :order_id");
        $stmtDetails->execute([':order_id' => $orderId]);

        // Then delete from orders (parent table)
        $stmtOrder = $conn->prepare("DELETE FROM orders WHERE id = :order_id");
        $stmtOrder->execute([':order_id' => $orderId]);

        $conn->commit();

        // Set notification after successful deletion
        $_SESSION['notification'] = "Order deleted successfully!";
        header("Location: admin_order_table.php");
        exit;
    } catch (PDOException $e) {
        $conn->rollBack();
        echo "Error deleting order: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>