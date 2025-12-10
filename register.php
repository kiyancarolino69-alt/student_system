<?php
session_start();

$dataFile = "students.json";

if (file_exists($dataFile)) {
    $data = json_decode(file_get_contents($dataFile), true);
} else {
    $data = [];
}

$message = "";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $contact = $_POST['contact'];
    $password = $_POST['password'];

    if (isset($data[$username])) {
        $message = "Username already exists.";
    } else {

        
        $id = rand(100000, 999999);

        $data[$username] = [
            "id" => $id,
            "name" => $name,
            "course" => $course,
            "year" => $year,
            "contact" => $contact,
            "password" => $password
        ];

        file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT));
        $message = "Registration successful!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>Register</h2>
<p><?php echo $message; ?></p>

<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Full Name: <input type="text" name="name" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    Year: <input type="text" name="year" required><br><br>
    Contact: <input type="text" name="contact" required><br><br>
    Password: <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>

<br>
<a href="login.php">Go to Login</a>

</body>
</html>
