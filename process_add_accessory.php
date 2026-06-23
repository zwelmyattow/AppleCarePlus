<?php
require_once('AppleCarePlusdb.php');

$name = $_POST['name'];
$description = $_POST['description'];
$category = $_POST['category'];
$price = (float)$_POST['price'];
$stock_quantity = (int)$_POST['stock_quantity'];

$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$image_name = $_FILES['image']['name'];
$image_tmp = $_FILES['image']['tmp_name'];
$image_path = $upload_dir . basename($image_name);

if (move_uploaded_file($image_tmp, $image_path)) {
    $sql = "INSERT INTO accessories (name, description, category, price, stock_quantity, image_url)
            VALUES (:name, :description, :category, :price, :stock_quantity, :image_url)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':stock_quantity', $stock_quantity);
    $stmt->bindParam(':image_url', $image_path);

    if ($stmt->execute()) {
        header("Location: add_product.php?success=1");
        exit();
    } else {
        header("Location: add_product.php?error=db");
        exit();
    }
} else {
    header("Location: add_product.php?error=upload");
    exit();
}
