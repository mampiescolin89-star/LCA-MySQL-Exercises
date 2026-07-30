<?php
require_once "db_connect.php";

$result = $conn->query("SELECT id, name, email, department, created_at FROM employees ORDER BY id DESC");
if (!$result) {
    die("Could not fetch employees: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>All Employees</title></head>
<body>
    <h1>All Employees</h1>
    <p><a href="index.php">Back to Employee Management</a></p>
    <?php if ($result->num_rows === 0): ?>
        <p>No employee records found.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Created</th></tr>
            <?php while ($employee = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int) $employee["id"]; ?></td>
                    <td><?php echo htmlspecialchars($employee["name"]); ?></td>
                    <td><?php echo htmlspecialchars($employee["email"]); ?></td>
                    <td><?php echo htmlspecialchars($employee["department"]); ?></td>
                    <td><?php echo htmlspecialchars($employee["created_at"]); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</body>
</html>
