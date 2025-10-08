<?php
session_start();
if(!isset($_SESSION['admin_email'])){
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost","root","","GlamTrack");
if($conn->connect_error){ die("Connection failed: " . $conn->connect_error); }

// Stats
$appointmentCount = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc()['total'];
$userCount = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$serviceCount = $conn->query("SELECT COUNT(*) as total FROM services")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - GlamTrack</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* Layout */
body{margin:0;font-family:'Segoe UI',sans-serif;display:flex;}

/* Sidebar */
.sidebar{
    width:250px;
    background:#1e1e2d;
    color:#fff;
    height:100vh;
    position:fixed;
    box-shadow:2px 0 8px rgba(0,0,0,0.4);
}
.sidebar h2{
    padding:20px;
    text-align:center;
    margin:0;
    background:#151521;
    font-size:22px;
    letter-spacing:1px;
}
.sidebar ul{list-style:none;padding:0;margin:0;}
.sidebar ul li{border-bottom:1px solid #2a2a40;}
.sidebar ul li a{
    color:#ddd;
    padding:15px 20px;
    display:block;
    text-decoration:none;
    transition:0.3s;
}
.sidebar ul li a:hover{
    background:#2f2f45;
    color:#fff;
}

/* Content */
.content{
    margin-left:250px;
    padding:20px;
    width:100%;
    background:#f5f6fa;
}

/* Header */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:#fff;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    margin-bottom:30px;
}
.header h1{margin:0;font-size:24px;color:#333;}
.logout-btn{
    background:#e74c3c;
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}
.logout-btn:hover{background:#c0392b;}

/* Chart Section */
.chart-box{
    background:#fff;
    padding:20px;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(0,0,0,0.1);
    margin-bottom:30px;
}

/* Cards */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}
.card{
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 12px rgba(0,0,0,0.1);
    text-align:center;
    transition:0.3s;
}
.card:hover{transform:translateY(-5px);}
.card h3{margin:0;color:#333;font-size:20px;}
.card p{font-size:28px;font-weight:bold;margin:10px 0;color:#3498db;}
.card i{font-size:40px;margin-bottom:10px;color:#3498db;}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li><a href="user_appointment_management.php"><i class="fas fa-calendar"></i> Appointment Management</a></li>
        <li><a href="user_management.php"><i class="fas fa-users"></i> User Management</a></li>
        <li><a href="services_management.php"><i class="fas fa-cogs"></i> Service Management</a></li>
    </ul>
</div>

<!-- Content -->
<div class="content">

    <!-- Header -->
    <div class="header">
        <h1>Welcome, Admin</h1>
        <form method="post" action="logout.php">
            <button type="submit" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </div>

    <!-- Chart -->
    <div class="chart-box">
        <canvas id="statsChart" height="100"></canvas>
        <script>
        const ctx = document.getElementById('statsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Appointments', 'Users', 'Services'],
                datasets: [{
                    label: 'Total Count',
                    data: [<?php echo $appointmentCount; ?>, <?php echo $userCount; ?>, <?php echo $serviceCount; ?>],
                    backgroundColor: ['#3498db','#2ecc71','#f39c12']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                }
            }
        });
        </script>
    </div>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <i class="fas fa-calendar"></i>
            <h3>Total Appointments</h3>
            <p><?php echo $appointmentCount; ?></p>
        </div>
        <div class="card">
            <i class="fas fa-users"></i>
            <h3>Total Users</h3>
            <p><?php echo $userCount; ?></p>
        </div>
        <div class="card">
            <i class="fas fa-cogs"></i>
            <h3>Total Services</h3>
            <p><?php echo $serviceCount; ?></p>
        </div>
    </div>

</div>
</body>
</html>