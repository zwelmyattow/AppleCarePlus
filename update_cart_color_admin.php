<?php
session_start();
require 'AppleCarePlusdb.php'; // PDO connection: $pdo

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'], $_POST['color'])) {
    $cart_id = (int) $_POST['cart_id'];
    $color = strtolower(trim($_POST['color']));

    // Only allow white or black
    if (in_array($color, ['white', 'black'])) {
        $stmt = $pdo->prepare("UPDATE cart SET color = ? WHERE id = ?");
        $stmt->execute([$color, $cart_id]);
    }
}

header('Location: cart_admin.php');
exit;