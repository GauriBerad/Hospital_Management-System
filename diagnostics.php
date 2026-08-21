<<<<<<< HEAD
<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

// fetch diagnostic services
$sql = "SELECT id, service_name, description, price FROM diagnostic_services";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostic Services - Trio Hospital</title>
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
                <h1 class="text-2xl font-bold text-gray-900">Available Diagnostic Services</h1>
                <p class="text-sm text-gray-500">Explore our laboratory and diagnostic testing services with standard pricing.</p>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">ID</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Service Name</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Price (₹)</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium text-gray-500">
                                        #<?php echo htmlspecialchars($row["id"]); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-microscope text-blue-500"></i>
                                            <?php echo htmlspecialchars($row["service_name"]); ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        <?php echo htmlspecialchars($row["description"]); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-700">
                                        ₹<?php echo number_format((float)$row["price"], 2); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-12 text-center">
                    <i class="fa-solid fa-flask-vial text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">No diagnostic services available.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>

<?php
$conn->close();
?>
=======
<?php
// database connection
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// fetch diagnostic services
$sql = "SELECT * FROM diagnostic_services";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Diagnostic Services</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 10px; text-align: left; border: 1px solid #ccc; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>
    <h2>Available Diagnostic Services</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Service Name</th>
            <th>Description</th>
            <th>Price (₹)</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>".$row["id"]."</td>
                        <td>".$row["service_name"]."</td>
                        <td>".$row["description"]."</td>
                        <td>".$row["price"]."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No diagnostic services available</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>
>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
