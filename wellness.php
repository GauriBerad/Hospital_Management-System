<?php
// Database connection
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from wellness table
$sql = "SELECT * FROM wellness_packages";  // ✅ use your actual table name
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Wellness Packages</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f9f4; padding: 20px; }
    .package-card {
      background: white;
      margin: 10px 0;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .package-card h3 { margin: 0; color: #004aad; }
    .package-card p { margin: 5px 0; }
  </style>
</head>
<body>
  <h1>Wellness Packages</h1>
  <?php
  if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
          echo "<div class='package-card'>";
          echo "<h3>" . $row["package_name"] . "</h3>";
          echo "<p><strong>Details:</strong> " . $row["description"] . "</p>";
          echo "<p><strong>Price:</strong> ₹" . $row["price"] . "</p>";
          echo "</div>";
      }
  } else {
      echo "<p>No wellness packages available.</p>";
  }
  $conn->close();
  ?>
</body>
</html>
