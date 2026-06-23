<?php
include('AppleCarePlusdb.php');

$id = $_POST['id'];
$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];
$stock_quantity = $_POST['stock_quantity'];

$image_url = null;

if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === 0) {
    $targetDir = "uploads/";
    $fileName = basename($_FILES["image_url"]["name"]);
    $targetFilePath = $targetDir . time() . "_" . $fileName;

    if (move_uploaded_file($_FILES["image_url"]["tmp_name"], $targetFilePath)) {
        $image_url = $targetFilePath;
    }
}

if ($image_url) {
    $sql = "UPDATE accessories SET name = ?, category = ?, price = ?, stock_quantity = ?, image_url = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $category, $price, $stock_quantity, $image_url, $id]);
} else {
    $sql = "UPDATE accessories SET name = ?, category = ?, price = ?, stock_quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $category, $price, $stock_quantity, $id]);
}

header("Location: accessories_table.php?success=true");
exit();
?>
