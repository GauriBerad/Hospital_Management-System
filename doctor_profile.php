<?php
// This grabs the info from the URL after the '?'
$name = $_GET['name'] ?? 'Doctor Name';
$role = $_GET['role'] ?? 'Specialist';
$img = $_GET['img'] ?? 'doctor1.jpg';
$specialty = $_GET['specialty'] ?? 'General Medicine';
$exp = $_GET['exp'] ?? '10+ Years';
$about = $_GET['about'] ?? 'Professional Doctor.';
?>
<!-- Then use <?php echo htmlspecialchars($name); ?> inside your HTML to display them! -->