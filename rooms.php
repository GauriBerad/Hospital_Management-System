<?php
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT room_type, description, price_per_day FROM rooms";
$result = $conn->query($sql);

echo "<h2>Hospital Rooms</h2>";
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Room Type</th>
                <th>Description</th>
                <th>Price Per Day (₹)</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["room_type"]. "</td>
                <td>" . $row["description"]. "</td>
                <td>" . $row["price_per_day"]. "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No rooms available.";
}

$conn->close();
?>
