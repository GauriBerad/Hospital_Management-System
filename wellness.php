<<<<<<< HEAD
<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

// Fetch data from wellness table
$sql = "SELECT package_name, description, price FROM wellness_packages";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wellness Packages - Trio Hospital</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Top Navigation Bar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <div class="flex items-center space-x-3">
                <img class="h-10 w-auto object-contain" src="logo.png" alt="logo">
                <span class="font-bold text-lg text-blue-900">Hospital Management System</span>
            </div>
            <a href="index.html" class="flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800 transition">
                <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Wellness Packages</h1>
                <p class="text-sm text-gray-500">Explore preventive health checkups and holistic wellness care programs.</p>
            </div>
        </div>

        <?php if ($result && $result->num_rows > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-3 bg-pink-50 text-pink-600 rounded-lg">
                                    <i class="fa-solid fa-heart-circle-plus text-xl"></i>
                                </div>
                                <h3 class="font-bold text-lg text-gray-900"><?php echo htmlspecialchars($row["package_name"]); ?></h3>
                            </div>
                            <p class="text-gray-600 text-sm mb-4 leading-relaxed">
                                <?php echo htmlspecialchars($row["description"]); ?>
                            </p>
                        </div>
                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Package Price</span>
                            <span class="text-lg font-bold text-green-700">₹<?php echo number_format((float)$row["price"], 2); ?></span>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                <i class="fa-solid fa-notes-medical text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500 font-medium">No wellness packages available.</p>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>
<?php
$conn->close();
?>
=======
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
>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
