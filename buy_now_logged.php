<?php
session_start();
require_once 'AppleCarePlusdb.php'; // PDO connection: $conn

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["buy_now"])) {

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

        $quantity = 1; // Adjust if you add quantity control

        $_SESSION['buy_now'] = [
            'accessory_id' => $accessory_id,
            'quantity' => $quantity
        ];

        header("Location: checkout_logged.php");
        exit();
    } else {
        // If accessed incorrectly
        header("Location: accessories_logged.php");
        exit();
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
