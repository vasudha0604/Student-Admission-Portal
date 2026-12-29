<?php
$host = "127.0.0.1";
$username = "root";
$password = "";
$database = "student_admission";

$conn = new mysqli($host, $username, $password, $database, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>