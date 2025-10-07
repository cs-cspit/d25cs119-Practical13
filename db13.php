<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "secure_login";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Database Connection Failed: " . $conn->connect_error);

$conn->query("CREATE TABLE IF NOT EXISTS users13 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS events13 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    event_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
?>
