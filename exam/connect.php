<?php
$servername = "localhost";
$username = "np03cy4a240020";
$password = "5HX6G5tF9AFcDH";
$dbname = "snacks";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>