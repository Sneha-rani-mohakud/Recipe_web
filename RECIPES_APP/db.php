<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "taste_of_home";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>