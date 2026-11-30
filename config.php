<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default Laragon password is blank
$dbname = "lab_borrowing";

// Create connection using MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>