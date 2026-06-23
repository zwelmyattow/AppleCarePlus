<?php
session_start();
require_once 'AppleCarePlusdb.php'; // $conn should be your PDO connection

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {
    if (!isset($_SESSION["id"])) {
        header("Location: login.php");
        exit;
    }

    $user_id = $_SESSION["id"];
    $accessory_id = (int) $_POST["accessory_id"];
    $quantity = 1; // Can be changed later
    $now = date("Y-m-d H:i:s");

    try {
        // Check if item already exists in the cart
        $check_sql = "SELECT id, quantity FROM cart_items WHERE user_id = :user_id AND accessory_id = :accessory_id";
        $stmt = $conn->prepare($check_sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':accessory_id' => $accessory_id
        ]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update existing cart item
            $new_quantity = $existing['quantity'] + $quantity;
            $update_sql = "UPDATE cart_items SET quantity = :quantity, updated_at = :updated_at WHERE id = :id";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->execute([
                ':quantity' => $new_quantity,
                ':updated_at' => $now,
                ':id' => $existing['id']
            ]);
        } else {
            // Insert new item into cart
            $insert_sql = "INSERT INTO cart_items (user_id, accessory_id, quantity, created_at, updated_at)
                           VALUES (:user_id, :accessory_id, :quantity, :created_at, :updated_at)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->execute([
                ':user_id' => $user_id,
                ':accessory_id' => $accessory_id,
                ':quantity' => $quantity,
                ':created_at' => $now,
                ':updated_at' => $now
            ]);
        }
        $redirect_to_checkout = isset($_POST["buy_now"]) && $_POST["buy_now"] === "1";
        if ($redirect_to_checkout) {
            header("Location: checkout_logged.php");
        } else {
            header("Location: accessories_logged.php#accessories-grid");
        }
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); // For debugging; remove or log in production
    }
}
