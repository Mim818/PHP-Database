<?php
session_start();

// Only logged-in users can see this page
if (!isset($_SESSION["name"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>

    <h1>Welcome, <?php echo htmlspecialchars($_SESSION["name"]); ?>!</h1>
    <p><a href="logout.php">Logout</a></p>

</body>
</html>
