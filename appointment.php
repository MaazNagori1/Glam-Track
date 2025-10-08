<?php 
include 'Navbar.html'; 

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "GlamTrack";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

$message = "";

// Form submit handle
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName   = trim($_POST['full_name'] ?? '');
    $userEmail  = trim($_POST['user_email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $service    = trim($_POST['service'] ?? '');
    $date       = $_POST['appointment_date'] ?? '';
    $time       = $_POST['appointment_time'] ?? '';

    $currentDateTime = date("Y-m-d H:i");
    $appointmentDateTime = $date . " " . $time;
    $startTime = strtotime("10:00");
    $endTime   = strtotime("23:59"); 

    if(empty($fullName) || empty($userEmail) || empty($phone) || empty($service) || empty($date) || empty($time)){
        $message = "❌ All fields are required!";
    } elseif(strtotime($appointmentDateTime) < strtotime($currentDateTime)) {
        $message = "❌ You cannot book an appointment for past date or time!";
    } elseif(strtotime($time) < $startTime || strtotime($time) > $endTime) {
        $message = "❌ You can only book between 10:00 AM and 12:00 AM!";
    } else {
        // Check if slot already booked
        $stmtCheck = $conn->prepare("SELECT * FROM appointments WHERE appointment_date=? AND appointment_time=?");
        $stmtCheck->bind_param("ss", $date, $time);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();

        if($resultCheck->num_rows > 0){
            $message = "❌ This slot is already booked! Please choose another time.";
        } else {
            $stmt = $conn->prepare("INSERT INTO appointments 
                (full_name, user_email, phone, service_name, appointment_date, appointment_time) 
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            if(!$stmt){
                die("❌ Prepare failed: " . $conn->error);
            }

            $stmt->bind_param("ssssss", $fullName, $userEmail, $phone, $service, $date, $time);

            if ($stmt->execute()) {
                $message = "✅ Appointment booked successfully! Redirecting...";
                echo "<script>
                        setTimeout(() => {
                            window.location.href = 'user_dashboard.php';
                        }, 2000);
                      </script>";
            } else {
                $message = "❌ Execute failed: " . $stmt->error;
            }

            $stmt->close();
        }

        $stmtCheck->close();
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #ffffff;
    margin: 0;
    padding: 0;
    color: #333;
}
.container {
    max-width: 500px;
    margin: 50px auto;
    background: #ffffff; 
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}
h1 {
    text-align: center;
    color: #e65100;
    margin-bottom: 20px;
}
form {
    display: flex;
    flex-direction: column;
}
label {
    margin-top: 10px;
    font-weight: bold;
    color: #e65100;
}
input, select {
    padding: 10px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
    background: #fff;
    color: #333;
}
input:focus, select:focus {
    border-color: #e65100;
    box-shadow: 0 0 5px rgba(230,81,0,0.5);
}
button {
    margin-top: 20px;
    padding: 12px;
    background: #e65100;
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s ease;
}
button:hover {
    background: #bf360c;
}
.message {
    text-align: center;
    margin: 10px 0;
    font-size: 16px;
    font-weight: bold;
    padding: 10px;
    border-radius: 6px;
}
.success {
    background: #f0fdf4;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}
.error {
    background: #fdecea;
    color: #c62828;
    border: 1px solid #ef9a9a;
}
</style>
</head>
<body>

<div class="container">
    <h1>Book Your Appointment</h1>
    <?php if($message): ?>
        <p id="msgBox" class="message <?= strpos($message,'✅')!==false ? 'success':'error' ?>">
            <?php echo $message; ?>
        </p>
        <script>
            setTimeout(() => {
                let msg = document.getElementById('msgBox');
                if(msg){
                    msg.style.transition = "opacity 0.6s ease";
                    msg.style.opacity = "0";
                    setTimeout(()=> msg.remove(), 600);
                }
            }, 3000);
        </script>
    <?php endif; ?>

    <form method="POST">
        <label for="full_name">Full Name</label>
        <input type="text" name="full_name" placeholder="Enter your full name" required>

        <label for="user_email">Email</label>
        <input type="email" name="user_email" placeholder="Enter your email" required>

        <label for="phone">Phone</label>
        <input type="text" name="phone" placeholder="Enter your phone number" required>

           <label for="service">Select Service</label>
<select name="service" id="service" required>
    <option value="">-- Choose Service --</option>
<!-- Hair Cut -->
    <optgroup label="✂️ Hair Cut">
        <option value="Classic Haircut - Rs:700">Classic Haircut - Rs:700</option>
        <option value="Fade Haircut - Rs:900">Fade Haircut - Rs:900</option>
        <option value="Trim Haircut - Rs:800">Trim Haircut - Rs:800</option>
        <option value="Layered Cut - Rs:850">Layered Cut - Rs:850</option>
        <option value="Buzz Cut - Rs:600">Buzz Cut - Rs:600</option>
        <option value="Undercut - Rs:650">Undercut - Rs:650</option>
        <option value="Pompadour - Rs:1000">Pompadour - Rs:1000</option>
        <option value="Crew Cut - Rs:950">Crew Cut - Rs:950</option>
        <option value="Spiky Hair - Rs:900">Spiky Hair - Rs:900</option>
    </optgroup>

    <!-- Beard Services -->
    <optgroup label="🧔 Beard Services">
        <option value="Beard Trim - Rs:400">Beard Trim - Rs:400</option>
        <option value="Beard Styling - Rs:500">Beard Styling - Rs:500</option>
        <option value="Luxury Shave - Rs:600">Luxury Shave - Rs:600</option>
        <option value="Beard Coloring - Rs:900">Beard Coloring - Rs:900</option>
        <option value="Beard Spa - Rs:500">Beard Spa - Rs:500</option>
        <option value="Beard Oil Treatment - Rs:550">Beard Oil Treatment - Rs:550</option>
        <option value="Beard Shaping - Rs:450">Beard Shaping - Rs:450</option>
        <option value="Mustache Trim - Rs:400">Mustache Trim - Rs:400</option>
        <option value="Beard Grooming Package - Rs:1500">Beard Grooming Package - Rs:1500</option>
    </optgroup>

    <!-- Skin Care -->
    <optgroup label="💆 Skin Care">
        <option value="Facial - Rs:700">Facial - Rs:700</option>
        <option value="Acne - Rs:600">Acne - Rs:600</option>
        <option value="Whitening - Rs:1500">Whitening - Rs:1500</option>
        <option value="Gold Facial - Rs:900">Gold Facial - Rs:900</option>
        <option value="Hydra Facial - Rs:1700">Hydra Facial - Rs:1700</option>
        <option value="Skin Polish - Rs:1100">Skin Polish - Rs:1100</option>
        <option value="Deep Clean - Rs:800">Deep Clean - Rs:800</option>
        <option value="Foot Reflexology - Rs:1200">Foot Reflexology - Rs:1200</option>
        <option value="Antiaging - Rs:950">Antiaging - Rs:950</option>
    </optgroup>

    <!-- Body Massage -->
    <optgroup label="💪 Body Massage">
        <option value="Swedish Massage - Rs:2000">Swedish Massage - Rs:2000</option>
        <option value="Deep Tissue - Rs:4000">Deep Tissue - Rs:4000</option>
        <option value="Aromatherapy Massage - Rs:8000">Aromatherapy Massage - Rs:8000</option>
        <option value="Hot Stone Massage - Rs:2500">Hot Stone Massage - Rs:2500</option>
        <option value="Sports Massage - Rs:3500">Sports Massage - Rs:3500</option>
        <option value="Thai Massage - Rs:1000">Thai Massage - Rs:1000</option>
        <option value="Head & Shoulder Massage - Rs:800">Head & Shoulder Massage - Rs:800</option>
        <option value="Full Body Relax - Rs:15000">Full Body Relax - Rs:15000</option>
    </optgroup>

    <!-- Hair Coloring -->
    <optgroup label="🎨 Hair Coloring">
        <option value="Balayage - Rs:1200">Balayage - Rs:1200</option>
        <option value="Gloss Treatment - Rs:1000">Gloss Treatment - Rs:1000</option>
        <option value="Pastel Shades - Rs:2000">Pastel Shades - Rs:2000</option>
        <option value="Highlighting - Rs:1500">Highlighting - Rs:1500</option>
        <option value="Fashion Color - Rs:1100">Fashion Color - Rs:1100</option>
        <option value="Toning - Rs:1400">Toning - Rs:1400</option>
        <option value="Classic Coloring - Rs:2200">Classic Coloring - Rs:2200</option>
        <option value="Ombre - Rs:1600">Ombre - Rs:1600</option>
        <option value="Grey Coverage - Rs:1900">Grey Coverage - Rs:1900</option>
    </optgroup>

    <!-- Hair Treatment -->
    <optgroup label="💇 Hair Treatment">
        <option value="Keratin Treatment - Rs:3000">Keratin Treatment - Rs:3000</option>
        <option value="Protein Treatment - Rs:2500">Protein Treatment - Rs:2500</option>
        <option value="Hair Spa - Rs:1500">Hair Spa - Rs:1500</option>
        <option value="Hot Oil Massage - Rs:1200">Hot Oil Massage - Rs:1200</option>
        <option value="Anti-Dandruff - Rs:1800">Anti-Dandruff - Rs:1800</option>
        <option value="Scalp Detox - Rs:2200">Scalp Detox - Rs:2200</option>
        <option value="Hair Fall Control - Rs:2000">Hair Fall Control - Rs:2000</option>
        <option value="Color Protection - Rs:2400">Color Protection - Rs:2400</option>
        <option value="Moisture Lock - Rs:2100">Moisture Lock - Rs:2100</option>
    </optgroup>
   </select>

        <label for="appointment_date">Date</label>
        <input type="date" name="appointment_date" min="<?= date('Y-m-d'); ?>" required>

<label for="appointment_time">Select Time</label>
<select name="appointment_time" required>
    <option value="">-- Choose Time --</option>
    <?php
        // 10:00 AM se 11:30 PM tak har 30 minute ka slot
        $start = strtotime("10:00");
        $end   = strtotime("23:30");
        $slots = [];

        while ($start <= $end) {
            $slots[] = date("H:i", $start);
            $start = strtotime("+30 minutes", $start);
        }

        // Database connection for checking booked slots
        $connCheck = new mysqli($servername, $username, $password, $dbname);

        $selectedDate = $_POST['appointment_date'] ?? date("Y-m-d");

        foreach($slots as $slot){
            $slotTime = date("H:i:s", strtotime($slot));
            $disabled = "";

            // 10:00 AM ko hamesha disable
            if($slot === "10:00"){
                $disabled = "disabled";
            } else {
                // Check if this slot is already booked
                $stmtSlot = $connCheck->prepare("SELECT 1 FROM appointments WHERE appointment_date=? AND appointment_time=?");
                $stmtSlot->bind_param("ss", $selectedDate, $slotTime);
                $stmtSlot->execute();
                $resultSlot = $stmtSlot->get_result();
                if($resultSlot->num_rows > 0){
                    $disabled = "disabled"; // booked slot disable kar do
                }
                $stmtSlot->close();
            }

            $display = date("h:i A", strtotime($slot));
            echo "<option value='{$slotTime}' {$disabled}>{$display}" . ($disabled ? " (Booked)" : "") . "</option>";
        }

        $connCheck->close();
    ?>
</select>



        <button type="submit">Book Appointment</button>
    </form>
</div>

<?php include 'footer.html'; ?>
</body>
</html>
