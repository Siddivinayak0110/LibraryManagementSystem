<?php
$host = "localhost";
$user = "root";
$password = "Siddhivinayak@0110";  // your MySQL password here
$dbname = "library_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
