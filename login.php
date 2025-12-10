<?php
session_start();

$dataFile = "students.json";
$data = json_decode(file_get_contents($dataFile), true);

$message = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($data[$username]) && $data[$username]["password"] == $password) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>Login</h2>
<p><?php echo $message; ?></p>

<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button name="login">Login</button>
</form>

<br>
<a href="register.php">Create an account</a>

</body>
</html>
