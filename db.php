<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "food_ordering_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>