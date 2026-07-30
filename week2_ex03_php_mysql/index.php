<?php
require_once "db_connect.php";

// $_REQUEST lets the search work whether its value arrives via GET or POST.
$department = trim($_REQUEST["department"] ?? "");
$message = trim($_GET["message"] ?? "");

if ($department !== "") {
    $searchTerm = "%" . $department . "%";
    $statement = $conn->prepare("SELECT id, name, email, department FROM employees WHERE department LIKE ? ORDER BY id DESC");
    $statement->bind_param("s", $searchTerm);
    $statement->execute();
    $result = $statement->get_result();
} else {
    $result = $conn->query("SELECT id, name, email, department FROM employees ORDER BY id DESC");
    $statement = null;
}

if (!$result) {
    die("Could not fetch employees: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>TechVibe Employee Management</title></head>
<body>
    <h1>TechVibe Employee Management</h1>
    <p><a href="create.php">Add New Employee</a> | <a href="read.php">View Read-Only List</a> | <a href="setup.php">Run Setup</a></p>
    <?php if ($message !== ""): ?><p style="color: green;"><?php echo htmlspecialchars($message); ?></p><?php endif; ?>

    <form method="get" action="index.php">
        <label>Search by department <input type="text" name="department" value="<?php echo htmlspecialchars($department); ?>"></label>
        <button type="submit">Search</button>
        <a href="index.php">Clear</a>
    </form>

    <h2>Employees</h2>
    <?php if ($result->num_rows === 0): ?>
        <p>No employees found. <a href="create.php">Add the first employee</a>.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Actions</th></tr>
            <?php while ($employee = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo (int) $employee["id"]; ?></td>
                    <td><?php echo htmlspecialchars($employee["name"]); ?></td>
                    <td><?php echo htmlspecialchars($employee["email"]); ?></td>
                    <td><?php echo htmlspecialchars($employee["department"]); ?></td>
                    <td>
                        <a href="update.php?id=<?php echo (int) $employee["id"]; ?>">Edit</a>
                        <a href="delete.php?id=<?php echo (int) $employee["id"]; ?>" onclick="return confirm('Delete this employee?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
    <?php if ($statement): $statement->close(); endif; ?>
</body>
</html>
