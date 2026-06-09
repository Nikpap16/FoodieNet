<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "foodienet_db";

$conn = new mysqli($host, $user, $pass, $dbname);

// Έλεγχος σύνδεσης
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>