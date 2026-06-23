<?php
session_start();
require_once 'AppleCarePlusdb.php';  // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to fetch user by username
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify the password with the hashed one in the database
    if ($user && password_verify($password, $user['password'])) {
        // Set session variable after successful login
        $_SESSION['id'] = $user['id'];  // Store user ID in session

        // Redirect to the profile page
        header("Location: profile.php");
        exit();  // End script after redirection
    } else {
        echo "Invalid credentials.";
    }
}
?>
