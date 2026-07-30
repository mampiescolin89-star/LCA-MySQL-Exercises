<?php
require_once "db_connect.php";

$name = "";
$email = "";
$department = "";
$message = "";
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
        $statement = $conn->prepare("INSERT INTO employees (name, email, department) VALUES (?, ?, ?)");
        if (!$statement) {
            $error = "Could not prepare the employee record.";
        } else {
            $statement->bind_param("sss", $name, $email, $department);
            if ($statement->execute()) {
                header("Location: index.php?message=Employee+added+successfully");
                exit;
            }
            $error = $statement->errno === 1062 ? "That email address is already in use." : "Could not add employee.";
            $statement->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add Employee</title></head>
<body>
    <h1>Add New Employee</h1>
    <?php if ($error !== ""): ?><p style="color: #b00020;"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <p><label>Name<br><input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required></label></p>
        <p><label>Email<br><input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required></label></p>
        <p><label>Department<br><input type="text" name="department" value="<?php echo htmlspecialchars($department); ?>" required></label></p>
        <p><button type="submit">Save Employee</button> <a href="index.php">Cancel</a></p>
    </form>
</body>
</html>
