<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
</head>
<body>

<br><a href="view_all.php">View All Students</a>


<h2>Admin Dashboard</h2>

<p><a href="view_all.php">View All Students</a></p>
<p><a href="logout.php">Logout</a></p>

</body>
</html>
