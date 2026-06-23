<?php
session_start();
$lang = $_SESSION['lang'] ?? 'en';
$lang_data = include "lang/{$lang}.php";
require_once 'AppleCarePlusdb.php'; // PDO connection: $conn

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && (isset($_POST["add_to_cart"]) || isset($_POST["buy_now"]))) {

        // Check if user is logged in
        if (!isset($_SESSION["id"])) {
            header("Location: HomePage.php");
            exit;
        }

        // Validate accessory_id
        $accessory_id = filter_input(INPUT_POST, 'accessory_id', FILTER_VALIDATE_INT);
        if (!$accessory_id) {
            throw new Exception("Invalid accessory ID.");
        }

        $user_id = $_SESSION["id"];
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
        if (!$quantity || $quantity < 1) {
            $quantity = 1; // Fallback to 1 if missing or invalid
        }
        $now = date("Y-m-d H:i:s");

        if (isset($_POST["add_to_cart"])) {
            // Check if accessory already in cart for this user
            $check_sql = "SELECT id, quantity FROM cart_items WHERE user_id = :user_id AND accessory_id = :accessory_id";
            $stmt = $conn->prepare($check_sql);
            $stmt->execute([
                ':user_id' => $user_id,
                ':accessory_id' => $accessory_id
            ]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($existing) {
                // Update existing quantity
                $new_quantity = $existing['quantity'] + $quantity;
                $update_sql = "UPDATE cart_items SET quantity = :quantity, updated_at = :updated_at WHERE id = :id";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->execute([
                    ':quantity' => $new_quantity,
                    ':updated_at' => $now,
                    ':id' => $existing['id']
                ]);
            } else {
                // Insert new cart item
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

            $_SESSION['success_message'] = $lang_data['product_added'];
            header("Location: accessories_logged.php#accessories-grid");
            exit();
        }

        if (isset($_POST["buy"])) {
            $_SESSION['buy'] = [
                'accessory_id' => $accessory_id,
                'quantity' => $quantity
            ];
            header("Location: checkout_logged.php");
            exit();
        }
    }
} catch (PDOException $e) {
    // For development only — log errors in production
    echo "Database error: " . $e->getMessage();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
