<?php
require_once "config.php";

$message = "";

// If the form was submitted, save the new user
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["name"]);
    $id       = trim($_POST["id"]);
    $password = $_POST["password"];

    if ($name === "" || $id === "" || $password === "") {
        $message = "All fields are required.";
    } else {
        // Check if this ID is already registered
        $stmt = $conn->prepare("SELECT id FROM users WHERE id_number = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        if ($exists) {
            $message = "This ID is already registered.";
        } else {
            // Never save the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, id_number, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $id, $hash);
            $stmt->execute();
            $stmt->close();
            $message = "Registration successful! You can log in now.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>

    <h1>Registration Form</h1>

    <?php if ($message): ?>
        <p><b><?php echo htmlspecialchars($message); ?></b></p>
    <?php endif; ?>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name"><br><br>

        <label>ID:</label><br>
        <input type="text" name="id"><br><br>

        <label>Password:</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="login.php">Login</a></p>

</body>
</html>
