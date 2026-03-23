<?php
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT facility_name, description FROM facilities";
$result = $conn->query($sql);

echo "<h2>Hospital Facilities</h2>";
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Facility</th>
                <th>Description</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["facility_name"]. "</td>
                <td>" . $row["description"]. "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No facilities data found.";
}

$conn->close();
?>
