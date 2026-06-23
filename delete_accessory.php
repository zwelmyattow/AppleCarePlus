<?php
include('AppleCarePlusdb.php');

// Check if the ID is provided in the URL
if (!isset($_GET['id'])) {
    die('Accessory ID not specified');
}

$accessory_id = $_GET['id'];

// Delete the accessory from the database
$sql = "DELETE FROM accessories WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $accessory_id, PDO::PARAM_INT);
$stmt->execute();

// Redirect to the product table after deletion
header("Location: product_table.php?success=true");
exit();
?>