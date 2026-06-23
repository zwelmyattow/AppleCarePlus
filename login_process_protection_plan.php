<?php
session_start();
include_once("AppleCarePlusdb.php");

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'];

        // Prepare the SQL query to fetch the user by email
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Regenerate session ID to avoid session fixation attacks
            session_regenerate_id(true);
            
            $_SESSION['id'] = $user['id']; // Store the user ID in the session
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Role-based redirection
            if ($user['role'] === 'Admin') {
                echo "<script>alert('Login successful to AppleCare+!'); window.location.href='protection_plan_admin.php';</script>";
            } else {
                echo "<script>alert('Login successful to AppleCare+'); window.location.href='protection_plan_logged.php';</script>";
            }
        } else {
            echo "<script>alert('Invalid email or password.'); window.location.href='protection_plan.php';</script>";
        }
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
