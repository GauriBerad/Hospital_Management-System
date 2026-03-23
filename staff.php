<?php
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name, designation, department, contact FROM staff";
$result = $conn->query($sql);

echo "<h2>Our Staff</h2>";
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Name</th>
                <th>Designation</th>
                <th>Department</th>
                <th>Contact</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["name"]. "</td>
                <td>" . $row["designation"]. "</td>
                <td>" . $row["department"]. "</td>
                <td>" . $row["contact"]. "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No staff data found.";
}

$conn->close();
?>
