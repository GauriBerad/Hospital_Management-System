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

$sql = "SELECT name, age, gender, phone, address, room_no FROM patients";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients Directory - Trio Hospital</title>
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
                <h1 class="text-2xl font-bold text-gray-900">Patients Directory</h1>
                <p class="text-sm text-gray-500">View and manage registered patients currently in the system.</p>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Age</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Gender</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Address</th>
                                <th class="px-6 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Room No</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">
                                        <?php echo htmlspecialchars($row["name"]); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?php echo htmlspecialchars($row["age"]); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?php echo htmlspecialchars($row["gender"]); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        <?php echo htmlspecialchars($row["phone"]); ?>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">
                                        <?php echo htmlspecialchars($row["address"]); ?>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <?php if (!empty($row["room_no"])): ?>
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">
                                                Room <?php echo htmlspecialchars($row["room_no"]); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-gray-100 text-gray-600 rounded-full">
                                                Not Assigned
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-12 text-center">
                    <i class="fa-solid fa-bed-pulse text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 font-medium">No patients found in the database.</p>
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
>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
