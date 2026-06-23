<?php
session_start(); // Start the session

include_once("AppleCarePlusdb.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get raw POST data
        $name = $_POST["name"];
        $email = $_POST["email"];
        $gender = $_POST["gender"];
        $age = (int)$_POST["age"];
        $device = $_POST["device"];
        $message = $_POST["message"];

        // Prepare and execute insert statement
        $stmt = $conn->prepare("INSERT INTO contact_form (name, email, gender, age, device, message)
                                VALUES (:name, :email, :gender, :age, :device, :message)");

        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':gender' => $gender,
            ':age' => $age,
            ':device' => $device,
            ':message' => $message
        ]);

        echo "<script>alert('Message sent successfully!'); window.location.href='admin_contact_us.php';</script>";
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
