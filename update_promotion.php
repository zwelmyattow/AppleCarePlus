<?php
include('AppleCarePlusdb.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accessory_id = $_POST['accessory_id'] ?? null;
    $is_promoted = isset($_POST['is_promoted']) ? 1 : 0;
    $discount_percent = intval($_POST['discount_percent'] ?? 0);

    // Validate discount percent
    if ($discount_percent < 0) $discount_percent = 0;
    if ($discount_percent > 100) $discount_percent = 100;

    // If not promoted, discount should be zero
    if ($is_promoted === 0) {
        $discount_percent = 0;
    }

    // Update query
    $stmt = $conn->prepare("UPDATE accessories SET is_promoted = ?, discount_percent = ? WHERE id = ?");
    $stmt->execute([$is_promoted, $discount_percent, $accessory_id]);

    header("Location: product_table.php");
    exit();
}
?>
