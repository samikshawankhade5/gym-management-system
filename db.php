<?php
$servername = "localhost";
$username = "root";
$password = "";  // leave empty by default in XAMPP
$database = "gymdb";  // your database name


// Create connection
$conn = new mysqli($servername, $username, $password, $database);


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Database connected successfully!";
?>


