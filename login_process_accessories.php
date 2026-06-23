<?php
session_start();
include_once("AppleCarePlusdb.php");

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['role'] = $user['role']; // Ensure 'role' is a column in your users table

            if ($user['role'] === 'Admin') {
                echo "<script>alert('Login successful to AppleCare+ !'); window.location.href='accessories_admin.php';</script>";
            } else {
                echo "<script>alert('Login successful to AppleCare+ !'); window.location.href='accessories_logged.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid email or password.'); window.location.href='accessories.php';</script>";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
