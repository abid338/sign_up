<?php
$servername = "localhost";  // $_SERVER nahi!
$username = "root";
$password = "";
$database = "users";  // Tumhara database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>