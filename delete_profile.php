<?php
session_start();

$data = json_decode(file_get_contents("students.json"), true);

$user = $_SESSION['username'];
unset($data[$user]);

file_put_contents("students.json", json_encode($data, JSON_PRETTY_PRINT));

session_destroy();

header("Location: login.php");
exit();
?>
