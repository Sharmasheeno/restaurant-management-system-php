<?php
// config/db.php
// Database Configuration
$host = 'localhost';
$user = 'root';
$pass = ''; // Update this if your local XAMPP/WAMP uses a password
$dbname = 'restaurant_db';

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
