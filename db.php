<?php
$servername = "localhost"; 
$username = "gauri"; 
$password = "GvB27092001#@"; 
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}
?>
