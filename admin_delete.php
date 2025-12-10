<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: admin_login.php");
    exit;
}

$data = json_decode(file_get_contents("students.json"), true);

$id = $_GET["id"];

foreach ($data as $index => $student) {
    if ($student["id"] == $id) {
        unset($data[$index]);
        break;
    }
}

file_put_contents("students.json", json_encode(array_values($data), JSON_PRETTY_PRINT));

header("Location: view_all.php");
exit;
?>
