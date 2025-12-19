<?php
// Database credentials
$host = "localhost:3307";
$user = "root";
$pass = "";
$dbname = "KiddoCredits";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
