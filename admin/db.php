<?php
// admin/db.php

$host = "localhost";
$user = "root";          // change if needed
$pass = "";              // change if needed
$dbname = "hcc_system"; // CHANGE THIS

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
