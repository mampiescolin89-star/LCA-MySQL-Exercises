<?php
// Run this page once before using the employee management system.
$host = "localhost";
$username = "root";
$password = "";
$dbname = "techvibe";
$port = 3307;

$serverConnection = new mysqli($host, $username, $password, null, $port);
if ($serverConnection->connect_error) {
    die("Server connection failed: " . $serverConnection->connect_error);
}

if (!$serverConnection->query("CREATE DATABASE IF NOT EXISTS `$dbname`")) {
    die("Could not create database: " . $serverConnection->error);
}
$serverConnection->close();

require_once "db_connect.php";

$tableSql = "CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($tableSql)) {
    die("Could not create employees table: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>TechVibe Setup</title></head>
<body>
    <h1>TechVibe Employee Management Setup</h1>
    <p>The <strong>techvibe</strong> database and <strong>employees</strong> table are ready.</p>
    <p><a href="index.php">Open the employee management system</a></p>
</body>
</html>
