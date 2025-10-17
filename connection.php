<?php
$servername = "localhost";  // default sa XAMPP
$username = "root";         // default username sa XAMPP
$password = "";             // default password sa XAMPP
$database = "attendance";  // palitan ng pangalan ng database mo

// Gumawa ng connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>