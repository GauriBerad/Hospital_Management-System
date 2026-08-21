<<<<<<< HEAD
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost"; 
$username = "gauri"; 
$password = "GvB27092001#@"; 
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

// Only accept POST from the form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $date = $_POST['date'] ?? '';
    $message = $_POST['message'] ?? '';

    // Prepared statement
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, date, message) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("sssss", $name, $email, $phone, $date, $message);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Appointment booked successfully!');
                window.location.href = 'index.html';
              </script>";
        $stmt->close();
        $conn->close();
        exit();
    } else {
        echo "<div style='font-family: sans-serif; padding: 20px; color: red;'>Execute failed: " . htmlspecialchars($stmt->error) . "</div>";
    }

    $stmt->close();
} else {
    // If someone opens this file directly in browser, send them to the form
    header("Location: appointment_form.html");
    exit();
}

$conn->close();
?>
=======
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

// IMPORTANT: make sure this file starts with "<?php" at column 1 (no characters before it)
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Only accept POST from the form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $date = $_POST['date'] ?? '';
    $message = $_POST['message'] ?? '';

    // Prepared statement
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, date, message) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        echo "Prepare failed: " . htmlspecialchars($conn->error);
        exit;
    }

    $stmt->bind_param("sssss", $name, $email, $phone, $date, $message);

    if ($stmt->execute()) {
        echo "<script>
                alert('✅ Appointment booked successfully!');
                window.location.href = 'index.html';
              </script>";
        $stmt->close();
        $conn->close();
        exit();
    } else {
        echo "Execute failed: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
} else {
    // If someone opens this file directly in browser, send them to the form
    header("Location: appointment_form.html");
    exit();
}

$conn->close();
?>
>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
