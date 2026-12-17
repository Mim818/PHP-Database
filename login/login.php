<?php
session_start();
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id       = trim($_POST["id"]);
    $password = $_POST["password"];

    if ($id === "" || $password === "") {
        $message = "ID and password are both required.";
    } else {
        $stmt = $conn->prepare("SELECT name, password FROM users WHERE id_number = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $stmt->bind_result($name, $hash);
        $found = $stmt->fetch();
        $stmt->close();

        if ($found && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION["name"] = $name;
            header("Location: welcome.php");
            exit;
        }
        $message = "Wrong ID or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h1>Login Form</h1>

    <?php if ($message): ?>
        <p><b><?php echo htmlspecialchars($message); ?></b></p>
    <?php endif; ?>

    <form method="POST">
        <label>ID:</label><br>
        <input type="text" name="id"><br><br>

        <label>Password:</label><br>
        <input type="password" name="password"><br><br>

        <button type="submit">Login</button>
    </form>

    <p>New user? <a href="register.php">Register</a></p>

</body>
</html>
