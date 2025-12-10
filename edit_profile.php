<?php
session_start();

$data = json_decode(file_get_contents("students.json"), true);
$user = $_SESSION['username'];
$info = $data[$user];
$message = "";

if (isset($_POST['save'])) {
    $data[$user]['name'] = $_POST['name'];
    $data[$user]['course'] = $_POST['course'];
    $data[$user]['year'] = $_POST['year'];
    $data[$user]['contact'] = $_POST['contact'];

    file_put_contents("students.json", json_encode($data, JSON_PRETTY_PRINT));
    $message = "Profile updated!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
</head>
<body>

<h2>Edit Profile</h2>

<p><?php echo $message; ?></p>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $info['name']; ?>"><br><br>
    Course: <input type="text" name="course" value="<?php echo $info['course']; ?>"><br><br>
    Year: <input type="text" name="year" value="<?php echo $info['year']; ?>"><br><br>
    Contact: <input type="text" name="contact" value="<?php echo $info['contact']; ?>"><br><br>
    <button name="save">Save</button>
</form>

<br>
<a href="dashboard.php">Back</a>

</body>
</html>
