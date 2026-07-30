<?php
// XAMPP MySQL connection details. MySQL runs on port 3307 for this exercise.
$host = "localhost";
$username = "root";
$password = "";
$dbname = "techvibe";
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
