<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$data = json_decode(file_get_contents("students.json"), true);
$user = $_SESSION['username'];
$info = $data[$user];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>
<body>

<h2>Welcome <?php echo $info['name']; ?>!</h2>

<p><b>Student ID:</b> <?php echo $info['id']; ?></p>
<p><b>Course:</b> <?php echo $info['course']; ?></p>
<p><b>Year:</b> <?php echo $info['year']; ?></p>
<p><b>Contact:</b> <?php echo $info['contact']; ?></p>

<br>
<a href="edit_profile.php">Edit Profile</a><br>
<a href="delete_profile.php">Delete Account</a><br>
<a href="view_all.php">View All Students</a><br>
<a href="logout.php">Logout</a>

</body>
</html>
