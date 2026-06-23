<?php
session_start();
require_once 'AppleCarePlusdb.php'; // PDO connection: $conn

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {

        // Check login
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
        $quantity = 1; // Adjust if quantity control is used
        $now = date("Y-m-d H:i:s");
        $color = isset($_POST['color']) ? trim($_POST['color']) : null;

        // Prepare SQL based on color availability
        $check_sql = "SELECT id, quantity FROM cart_items 
                      WHERE user_id = :user_id AND accessory_id = :accessory_id";
        $params = [
            ':user_id' => $user_id,
            ':accessory_id' => $accessory_id
        ];

        if ($color !== null) {
            $check_sql .= " AND color = :color";
            $params[':color'] = $color;
        }

        // Check if item already in cart
        $stmt = $conn->prepare($check_sql);
        $stmt->execute($params);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update quantity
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
            $insert_sql = "INSERT INTO cart_items (user_id, accessory_id, quantity, created_at, updated_at" .
                ($color !== null ? ", color" : "") .
                ") VALUES (:user_id, :accessory_id, :quantity, :created_at, :updated_at" .
                ($color !== null ? ", :color" : "") . ")";
            $params = [
                ':user_id' => $user_id,
                ':accessory_id' => $accessory_id,
                ':quantity' => $quantity,
                ':created_at' => $now,
                ':updated_at' => $now
            ];
            if ($color !== null) {
                $params[':color'] = $color;
            }

            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->execute($params);
        }

        $_SESSION['success_message'] = "Product added to Bag successfully!";
        header("Location: accessories_admin.php#accessories-grid");
        exit();
    } else {
        header("Location: accessories_admin.php");
        exit();
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
