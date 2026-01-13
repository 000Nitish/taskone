<?php
$host = "localhost";
$username = "root";  
$password = "";      
$dbname = "taksone";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    error_log("Connection failed: " . $conn->connect_error);
    die("Internal Server Error. Please try again later.");
}
?>