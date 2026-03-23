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




