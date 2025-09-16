<?php
$host = 'localhost';
$user = 'root';
$password = ''; // Change as per your setup
$dbname = 'trust';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>