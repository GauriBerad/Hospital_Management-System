<<<<<<< HEAD
<?php
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "hospital_management_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . htmlspecialchars($conn->connect_error));
}

// Initialize message
$room_message = "";
$status_type = ""; 

// Handle form submission
if(isset($_POST['room_no'])) {
    $room_no = $conn->real_escape_string($_POST['room_no']);

    // Check if room exists
    $sql_room = "SELECT room_type, description FROM rooms WHERE room_no='$room_no'";
    $room_result = $conn->query($sql_room);

    if($room_result && $room_result->num_rows > 0) {
        // Check if patient is allocated to this room
        $sql_patient = "SELECT name, age, gender, phone FROM patients WHERE room_no='$room_no'";
        $patient_result = $conn->query($sql_patient);

        if($patient_result && $patient_result->num_rows > 0) {
            $row = $patient_result->fetch_assoc();
            $status_type = "occupied";
            $room_message = "
                <div style='border-left: 4px solid #dc2626; padding-left: 15px;'>
                    <p style='color: #dc2626; font-weight: bold; font-size: 1.1rem; margin-bottom: 8px;'><i class='fa-solid fa-user-lock'></i> Room Occupied</p>
                    <p style='margin-bottom: 5px;'><strong>Name:</strong> " . htmlspecialchars($row['name']) . "</p>
                    <p style='margin-bottom: 5px;'><strong>Age:</strong> " . htmlspecialchars($row['age']) . "</p>
                    <p style='margin-bottom: 5px;'><strong>Gender:</strong> " . htmlspecialchars($row['gender']) . "</p>
                    <p style='margin-bottom: 0;'><strong>Phone:</strong> " . htmlspecialchars($row['phone']) . "</p>
                </div>";
        } else {
            $status_type = "available";
            $room_message = "<p style='color: #16a34a; font-weight: bold; font-size: 1.1rem;'><i class='fa-solid fa-circle-check'></i> Room " . htmlspecialchars($room_no) . " is Available for allocation.</p>";
        }
    } else {
        $status_type = "error";
        $room_message = "<p style='color: #d97706; font-weight: bold; font-size: 1.1rem;'><i class='fa-solid fa-triangle-exclamation'></i> Room " . htmlspecialchars($room_no) . " does not exist.</p>";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Room Availability - Trio Hospital</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }
        .navbar-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #ffffff;
            padding: 10px 20px;
            border-bottom: 1px solid #e2e8f0;
        }
        .navbar-custom img {
            width: 200px;
        }
        .navbar-custom a {
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
            font-size: 1rem;
        }
        .navbar-custom a:hover {
            color: #1d4ed8;
        }
        .check-container {
            max-width: 500px;
            margin: 60px auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
            text-align: center;
        }
        .check-container h2 {
            color: #1e293b;
            font-size: 1.8rem;
            margin-bottom: 25px;
        }
        .search-form {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 25px;
        }
        .search-form input {
            flex: 1;
            padding: 12px 15px;
            font-size: 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            text-align: center;
        }
        .search-form input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .search-form button {
            background: #1e3a8a;
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .search-form button:hover {
            background: #1e40af;
        }
        .result-box {
            margin-top: 25px;
            padding: 20px;
            border-radius: 8px;
            text-align: left;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

    <!-- Navigation Bar matching index style -->
    <nav class="navbar-custom">
        <img src="logo.png" alt="logo">
        <a href="index.html"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>
    </nav>

    <!-- Main Container matching theme -->
    <div class="check-container">
        <h2>Check Room Availability</h2>
        
        <form method="POST" action="" class="search-form">
            <input type="number" name="room_no" placeholder="Enter Room Number" required>
            <button type="submit">Check</button>
        </form>

        <?php if($room_message != ""): ?>
            <div class="result-box">
                <?php echo $room_message; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
=======
<?php
$servername = "localhost";
$username = "";
$password = "";
$dbname = "hospital_management_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize message
$room_message = "";

// Handle form submission
if(isset($_POST['room_no'])) {
    $room_no = $conn->real_escape_string($_POST['room_no']);

    // Check if room exists
    $sql_room = "SELECT room_type, description FROM rooms WHERE room_no='$room_no'";
    $room_result = $conn->query($sql_room);

    if($room_result->num_rows > 0) {
        // Check if patient is allocated to this room
        $sql_patient = "SELECT name, age, gender, phone FROM patients WHERE room_no='$room_no'";
        $patient_result = $conn->query($sql_patient);

        if($patient_result->num_rows > 0) {
            $row = $patient_result->fetch_assoc();
            $room_message = "<b>Occupied</b> by patient:<br>
                             Name: " . $row['name'] . "<br>
                             Age: " . $row['age'] . "<br>
                             Gender: " . $row['gender'] . "<br>
                             Phone: " . $row['phone'];
        } else {
            $room_message = "<b>Available</b> for allocation.";
        }
    } else {
        $room_message = "Room $room_no does not exist.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Check Room</title>
<style>
/* Check Room Section */
.check-room {
    max-width: 500px;
    margin: 50px auto;
    background: #FFF6BF;  /* Matches specialties section */
    padding: 30px 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    text-align: center;
    font-family: 'Poppins', sans-serif;
}

.check-room h2 {
    font-size: 1.8rem;
    margin-bottom: 25px;
    color: #8b0000; /* Dark red */
}

.check-room form {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.check-room input[type="number"] {
    padding: 10px;
    font-size: 1rem;
    border-radius: 8px;
    border: 1px solid #ccc;
    width: 150px;
    text-align: center;
}

.check-room button {
    padding: 10px 20px;
    font-size: 1rem;
    border-radius: 8px;
    border: none;
    background: #8b0000;
    color: white;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s, transform 0.2s;
}

.check-room button:hover {
    background: #a52a2a;
    transform: translateY(-2px);
}

/* Room Result Message */
.room-result {
    margin-top: 20px;
    padding: 15px;
    border-radius: 10px;
    font-size: 1rem;
    text-align: left;
    background-color: #fff8e1;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.room-result b {
    font-weight: bold;
    color: #8b0000;
}
.room-result b:contains("Available") {
    color: green;
}
</style>
</head>
<body>

<div class="check-room">
    <h2>Check Room Availability</h2>
    <form method="POST" action="">
        <input type="number" name="room_no" placeholder="Enter Room Number" required>
        <button type="submit">Check Room</button>
    </form>

    <?php
    if($room_message != "") {
        echo "<div class='room-result'>$room_message</div>";
    }
    ?>
</div>

</body>
</html>




>>>>>>> 31f65aba9326af5182e534bb705216aafc93de0a
