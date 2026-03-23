<?php
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name, age, gender, phone, address, room_no FROM patients";
$result = $conn->query($sql);

echo "<h2>Patients List</h2>";
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Address</th>
            </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
    <td>" . $row["name"]. "</td>
    <td>" . $row["age"]. "</td>
    <td>" . $row["gender"]. "</td>
    <td>" . $row["phone"]. "</td>
    <td>" . $row["address"]. "</td>
    <td>" . ($row["room_no"] ? $row["room_no"] : 'Not Assigned') . "</td>
</tr>";
    }
    echo "</table>";
} else {
    echo "No patients found.";
}

$conn->close();
?>
