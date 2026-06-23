<?php
session_start();
require_once 'AppleCarePlusdb.php'; // your PDO connection

// Check if user is logged in
if (!isset($_SESSION["id"])) {
    header("Location: accessories_admin.php");
    exit();
}

$user_id = $_SESSION["id"];  // Use consistent session key for user ID

$cart = $_SESSION["cart"] ?? [];

// Debug: Uncomment the following lines to check cart contents
/*
echo '<pre>';
print_r($cart);
echo '</pre>';
exit();
*/

if (empty($cart)) {
    echo "<p>Your cart is empty.</p>";
    exit();
}

// Sanitize and validate inputs from form
$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$location = trim($_POST['location'] ?? '');
$payment_method = trim($_POST['payment_method'] ?? '');

// Basic validation
if (!$full_name || !$email || !$phone || !$address || !$location || !$payment_method) {
    echo "<p>Please fill in all required fields.</p>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<p>Invalid email address.</p>";
    exit();
}

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

try {
    // Fetch accessory details from DB
    $stmt = $conn->prepare("SELECT * FROM accessories WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$items) {
        throw new Exception("No items found in the database for the given cart.");
    }

    // Calculate total price
    $total_price = 0;
    foreach ($items as $item) {
        $qty = $cart[$item['id']];
        $total_price += $item['price'] * $qty;
    }

    // Begin transaction
    $conn->beginTransaction();

    // Insert order with additional user info
    $orderInsert = $conn->prepare("
        INSERT INTO orders 
        (user_id, total_price, order_date, full_name, email, phone, address, location, payment_method)
        VALUES (?, ?, NOW(), ?, ?, ?, ?, ?, ?)
    ");

    if (!$orderInsert->execute([
        $user_id,
        $total_price,
        $full_name,
        $email,
        $phone,
        $address,
        $location,
        $payment_method
    ])) {
        var_dump($orderInsert->errorInfo());
        throw new Exception("Failed to insert order.");
    }

    $order_id = $conn->lastInsertId();

    // Insert order details
    $detailInsert = $conn->prepare("INSERT INTO order_details (order_id, accessory_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($items as $item) {
        $qty = $cart[$item['id']];
        if (!$detailInsert->execute([$order_id, $item['id'], $qty, $item['price']])) {
            var_dump($detailInsert->errorInfo());
            throw new Exception("Failed to insert order details.");
        }
    }

    // Commit transaction
    $conn->commit();

    // Clear cart session
    unset($_SESSION["cart"]);

    // Redirect to receipt page with the order_id
    header("Location: receipt_admin.php?order_id=" . $order_id);
    exit();
} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "<p>Error during checkout: " . htmlspecialchars($e->getMessage()) . "</p>";
}
