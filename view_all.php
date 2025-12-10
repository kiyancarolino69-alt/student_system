<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$data = json_decode(file_get_contents("students.json"), true);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Students</title>
</head>
<body>

<h2>All Registered Students</h2>


<a href="dashboard.php">Back to Dashboard</a><br><br>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Name</th>
        <th>Course</th>
        <th>Year</th>
        <th>Contact</th>
    </tr>

    <?php 
    foreach ($data as $user => $info) { 
    ?>
    <tr>
        <td><?php echo $info['id']; ?></td>
        <td><?php echo $user; ?></td>
        <td><?php echo $info['name']; ?></td>
        <td><?php echo $info['course']; ?></td>
        <td><?php echo $info['year']; ?></td>
        <td><?php echo $info['contact']; ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
