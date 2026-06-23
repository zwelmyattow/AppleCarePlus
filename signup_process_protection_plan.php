<?php
session_start(); // Start the session

include_once("AppleCarePlusdb.php");

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // 🟡 Check if email already exists
        $checkStmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $checkStmt->execute([$email]);

        if ($checkStmt->rowCount() > 0) {
            // Email exists, show alert and stop
            echo "<script>alert('Email is already registered. Please log in or use another email.'); window.location.href='HomePage.php';</script>";
            exit();
        }

        // 🟢 If email is not found, continue with signup
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$fullname, $email, $hashedPassword, 'User']);

        // Get the user ID of the newly registered user
        $user_id = $conn->lastInsertId();

        // Store the user ID and other session details
        $_SESSION['id'] = $user_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['username'] = $fullname; // Store the username (or fullname) in the session

        // Auto login after signup
        echo "<script>alert('Signup successful to AppleCare+!'); window.location.href='protection_plan_logged.php';</script>";
        exit();
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
