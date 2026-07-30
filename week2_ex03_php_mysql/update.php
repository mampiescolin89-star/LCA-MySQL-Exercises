<?php
require_once "db_connect.php";

$id = isset($_GET["id"]) ? filter_var($_GET["id"], FILTER_VALIDATE_INT) : false;
if (!$id) {
    die("A valid employee ID is required.");
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");

    if ($name === "" || $email === "" || $department === "") {
        $error = "Please complete name, email, and department.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $statement = $conn->prepare("UPDATE employees SET name = ?, email = ?, department = ? WHERE id = ?");
        $statement->bind_param("sssi", $name, $email, $department, $id);
        if ($statement->execute()) {
            header("Location: index.php?message=Employee+updated+successfully");
            exit;
        }
        $error = $statement->errno === 1062 ? "That email address is already in use." : "Could not update employee.";
        $statement->close();
    }
}

$statement = $conn->prepare("SELECT name, email, department FROM employees WHERE id = ?");
$statement->bind_param("i", $id);
$statement->execute();
$employee = $statement->get_result()->fetch_assoc();
$statement->close();

if (!$employee) {
    die("Employee not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Employee</title></head>
<body>
    <h1>Edit Employee</h1>
    <?php if ($error !== ""): ?><p style="color: #b00020;"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="post" action="update.php?id=<?php echo $id; ?>">
        <p><label>Name<br><input type="text" name="name" value="<?php echo htmlspecialchars($employee["name"]); ?>" required></label></p>
        <p><label>Email<br><input type="email" name="email" value="<?php echo htmlspecialchars($employee["email"]); ?>" required></label></p>
        <p><label>Department<br><input type="text" name="department" value="<?php echo htmlspecialchars($employee["department"]); ?>" required></label></p>
        <p><button type="submit">Update Employee</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
