<?php
session_start();
require 'AppleCarePlusdb.php';

if (!isset($_SESSION['id'])) {
    header('Location: HomePage.php');
    exit();
}

$user_id = $_SESSION['id'];
$device_type = trim($_POST['device_type']);
$service_center = trim($_POST['service_center']); // NEW
$issue_description = $_POST['issue_description'];
$preferred_date = $_POST['preferred_date'];
$preferred_time = $_POST['preferred_time'];

// Handle 'Other' option
if ($issue_description === 'Other') {
    $other_input = trim($_POST['other_issue']);
    if ($other_input !== '') {
        $issue_description = $other_input;
    } else {
        echo "⚠️ Please describe the issue in the 'Other' field.";
        exit();
    }
}

// Validate datetime
$datetime_str = $preferred_date . ' ' . $preferred_time;
$selected_datetime = strtotime($datetime_str);
$current_datetime = time();

if ($selected_datetime < $current_datetime) {
    echo "⚠️ Preferred date and time must be in the future.";
    exit();
}

$hour = (int)date('H', strtotime($preferred_time));
if ($hour < 9 || $hour >= 18) {
    echo "⚠️ Please choose a time between 09:00 and 18:00.";
    exit();
}

// Insert booking with service center
try {
    $stmt = $conn->prepare("INSERT INTO repairs (user_id, device_type, service_center, issue_description, preferred_date, preferred_time) 
                            VALUES (:user_id, :device_type, :service_center, :issue_description, :preferred_date, :preferred_time)");
    
    $stmt->execute([
        ':user_id' => $user_id,
        ':device_type' => $device_type,
        ':service_center' => $service_center, // NEW
        ':issue_description' => $issue_description,
        ':preferred_date' => $preferred_date,
        ':preferred_time' => $preferred_time
    ]);

    header("Location: book_repair_logged.php?success=1");
    exit();
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
