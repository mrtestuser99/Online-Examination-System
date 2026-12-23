<?php
$host = "localhost";
$dbname = "exam_system";
$username = "root";
$password = ""; // XAMPP ka default password aam taur par khaali hota hai

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>