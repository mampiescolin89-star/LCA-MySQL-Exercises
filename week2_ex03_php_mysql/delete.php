<?php
require_once "db_connect.php";

$id = isset($_GET["id"]) ? filter_var($_GET["id"], FILTER_VALIDATE_INT) : false;
if (!$id) {
    die("A valid employee ID is required.");
}

$statement = $conn->prepare("DELETE FROM employees WHERE id = ?");
$statement->bind_param("i", $id);

if ($statement->execute()) {
    $message = $statement->affected_rows > 0 ? "Employee deleted successfully" : "Employee was not found";
    header("Location: index.php?message=" . urlencode($message));
    exit;
}

die("Could not delete employee.");
?>
