<<<<<<< HEAD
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
=======
<?php
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
