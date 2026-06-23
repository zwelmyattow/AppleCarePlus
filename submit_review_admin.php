<?php
session_start();
require 'AppleCarePlusdb.php'; // adjust path if needed

if (!isset($_SESSION['id'])) {
    header('Location: HomePage.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['id'];
    $accessory_id = $_POST['accessory_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);

    // Basic validation
    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        $stmt = $conn->prepare("INSERT INTO reviews (accessory_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$accessory_id, $user_id, $rating, $comment]);
    }

    header("Location: view_details_admin.php?id=" . $accessory_id);
    exit;
}
?>


