<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if ($_POST["username"] == "admin" && $_POST["password"] == "admin123") {
        $_SESSION["admin"] = "yes";
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo "Wrong admin credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>

<h2>Admin Login</h2>

<form method="POST">
    Username:<br>
    <input type="text" name="username"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
