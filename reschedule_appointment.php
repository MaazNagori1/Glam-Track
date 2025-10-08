<?php
session_start();
if(!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])){
    header("Location: login.php"); exit();
}

if(!isset($_GET['id'])){
    die("Invalid request");
}

$appointmentId = intval($_GET['id']);
$userEmail = $_SESSION['user_email'];

$conn = new mysqli("localhost","root","","GlamTrack");
if($conn->connect_error) die("Connection failed: ".$conn->connect_error);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $newDate = $_POST['appointment_date'];
    $newTime = $_POST['appointment_time'];
    
    $stmt = $conn->prepare("UPDATE appointments SET appointment_date=?, appointment_time=?, status='rescheduled' WHERE id=? AND user_email=?");
    $stmt->bind_param("ssis",$newDate,$newTime,$appointmentId,$userEmail);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: user_dashboard.php");
    exit();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reschedule Appointment</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{font-family:Arial,sans-serif;padding:20px;}
form{max-width:400px;margin:auto;background:#fdf3e0;padding:20px;border-radius:10px;}
input, button{width:100%;padding:10px;margin:10px 0;}
button{background:green;color:white;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:darkgreen;}
</style>
</head>
<body>
<h2>Reschedule Appointment</h2>
<form method="POST">
    <label>New Date:</label>
    <input type="date" name="appointment_date" required>
    <label>New Time:</label>
    <input type="time" name="appointment_time" required>
    <button type="submit"><i class="fas fa-calendar-alt"></i> Reschedule</button>
</form>
</body>
</html>
