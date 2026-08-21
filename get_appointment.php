<<<<<<< HEAD
<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM appointments ORDER BY date DESC";
$result = $conn->query($sql);

echo "<h2>📅 All Appointments</h2>";
echo "<table border='1' cellpadding='8'>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Message</th>
        </tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['email']."</td>
                <td>".$row['phone']."</td>
                <td>".$row['date']."</td>
                <td>".$row['message']."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No appointments yet</td></tr>";
}

echo "</table>";
$conn->close();
?>

=======
<?php
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM appointments ORDER BY date DESC";
$result = $conn->query($sql);

echo "<h2>📅 All Appointments</h2>";
echo "<table border='1' cellpadding='8'>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Date</th>
          <th>Message</th>
        </tr>";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['email']."</td>
                <td>".$row['phone']."</td>
                <td>".$row['date']."</td>
                <td>".$row['message']."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No appointments yet</td></tr>";
}

echo "</table>";
$conn->close();
?>

>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
