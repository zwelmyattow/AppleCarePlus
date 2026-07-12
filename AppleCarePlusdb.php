<?php
$servername = "localhost";
$username = "root";
$password = "12345";
$dbname = "applecareplus";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully"; // Optional for testing
} 
catch (PDOException $e) {
    die("Fail to connect! " . $e->getMessage());
}
?>
