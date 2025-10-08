<?php
session_start();

// Check if admin is logged in
if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true){
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname     = "GlamTrack";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Handle reschedule form
if(isset($_POST['reschedule'])){
    $appt_id = $_POST['appt_id'];
    $new_date = $_POST['new_date'];
    $new_time = $_POST['new_time'];

    if(empty($new_date) || empty($new_time)){
        $message = "❌ Date and Time cannot be empty!";
    } else {
        $stmt = $conn->prepare("UPDATE appointments SET appointment_date=?, appointment_time=? WHERE id=?");
        $stmt->bind_param("ssi", $new_date, $new_time, $appt_id);
        if($stmt->execute()){
            $message = "✅ Appointment rescheduled successfully!";
        } else {
            $message = "❌ Failed to reschedule: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Fetch all upcoming appointments
$result = $conn->query("SELECT * FROM appointments WHERE status='upcoming' ORDER BY appointment_date ASC, appointment_time ASC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Reschedule - GlamTrack</title>
<style>
body{font-family: Arial,sans-serif; background:#f4f4f4; margin:0; padding:0;}
.container{max-width:900px; margin:50px auto; background:#fff; padding:25px; border-radius:12px; box-shadow:0 6px 18px rgba(0,0,0,0.1);}
h1{text-align:center; color:#e65100;}
table{width:100%; border-collapse:collapse; margin-top:20px;}
table, th, td{border:1px solid #ccc;}
th, td{padding:10px; text-align:center;}
th{background:#e65100; color:#fff;}
input[type=date], input[type=time]{padding:6px; border:1px solid #ccc; border-radius:4px;}
button{padding:6px 12px; border:none; background:#e65100; color:#fff; border-radius:6px; cursor:pointer; transition:0.3s;}
button:hover{background:#bf360c;}
.message{margin-top:15px; padding:10px; text-align:center; border-radius:6px;}
.success{background:#f0fdf4; color:#2e7d32; border:1px solid #a5d6a7;}
.error{background:#fdecea; color:#c62828; border:1px solid #ef9a9a;}
</style>
</head>
<body>
<div class="container">
    <h1>Admin - Reschedule Appointments</h1>

    <?php if($message): ?>
        <div class="message <?= strpos($message,'✅')!==false ? 'success':'error' ?>">
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Service</th>
            <th>Current Date</th>
            <th>Current Time</th>
            <th>New Date</th>
            <th>New Time</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <form method="POST">
                <td><?= $row['id']; ?><input type="hidden" name="appt_id" value="<?= $row['id']; ?>"></td>
                <td><?= $row['full_name']; ?></td>
                <td><?= $row['user_email']; ?></td>
                <td><?= $row['phone']; ?></td>
                <td><?= $row['service_name']; ?></td>
                <td><?= $row['appointment_date']; ?></td>
                <td><?= $row['appointment_time']; ?></td>
                <td><input type="date" name="new_date" min="<?= date('Y-m-d'); ?>" required></td>
                <td><input type="time" name="new_time" required></td>
                <td><button type="submit" name="reschedule">Reschedule</button></td>
            </form>
        </tr>
        <?php endwhile; ?>

    </table>
</div>
</body>
</html>
