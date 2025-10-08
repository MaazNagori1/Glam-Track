<?php

session_start();

if(!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])){
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "GlamTrack";

// connect
$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    http_response_code(500);
    die("Connection failed: " . $conn->connect_error);
}

header('Content-Type: text/html; charset=utf-8');


$rawInput = file_get_contents('php://input');
$ajaxHandled = false;
if($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($rawInput)) {
   
    $data = json_decode($rawInput, true);
    if(json_last_error() === JSON_ERROR_NONE && is_array($data)) {

        if(isset($data['action']) && $data['action'] === 'update_profile') {

            $name = trim($data['name'] ?? '');
            $phone = trim($data['phone'] ?? '');
            if($name === '') {
                echo json_encode(['success'=>false,'message'=>'Name required']);
                $conn->close(); exit;
            }
            $stmt = $conn->prepare("UPDATE users SET full_name=?, phone=? WHERE id=?");
            $stmt->bind_param("ssi", $name, $phone, $_SESSION['user_id']);
            $ok = $stmt->execute();
            $stmt->close();
            if($ok) {
                
                $_SESSION['user_name'] = $name;
                echo json_encode(['success'=>true]);
            } else echo json_encode(['success'=>false,'message'=>'DB update failed']);
            $conn->close(); exit;
        }

        if(isset($data['action']) && $data['action'] === 'change_password') {
            $old = $data['old_password'] ?? '';
            $new = $data['new_password'] ?? '';
            if($old === '' || $new === '') {
                echo json_encode(['success'=>false,'message'=>'Fill all fields']);
                $conn->close(); exit;
            }
            
            $stmt = $conn->prepare("SELECT password FROM users WHERE id=? LIMIT 1");
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $stmt->close();
            $hash = $row['password'] ?? '';
            if($hash === '' || !password_verify($old, $hash)) {
                echo json_encode(['success'=>false,'message'=>'Current password incorrect']);
                $conn->close(); exit;
            }
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $newHash, $_SESSION['user_id']);
            $ok = $stmt->execute();
            $stmt->close();
            echo json_encode(['success'=>$ok]);
            $conn->close(); exit;
        }

        if(isset($data['status']) && isset($data['id'])) {
            
            $id = intval($data['id']);
            $status = $data['status'] === 'canceled' ? 'canceled' : null;
            if($status) {
                $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE id=? AND user_email=?");
                $stmt->bind_param("sis", $status, $id, $_SESSION['user_email']);
                $ok = $stmt->execute();
                $stmt->close();

               
                $counts = [];
                $stmt = $conn->prepare("SELECT status, COUNT(*) AS cnt FROM appointments WHERE user_email=? GROUP BY status");
                $stmt->bind_param("s", $_SESSION['user_email']);
                $stmt->execute();
                $res = $stmt->get_result();
                while($r = $res->fetch_assoc()){
                    $counts[$r['status']] = $r['cnt'];
                }
                $stmt->close();
                $total = 0;
                foreach($counts as $c) $total += $c;
                echo json_encode(['success'=>$ok,'counts'=>$counts,'total'=>$total]);
                $conn->close(); exit;
            }
        }

        if(isset($data['action']) && $data['action'] === 'toggle_theme') {
           
            $_SESSION['theme'] = ($_SESSION['theme'] ?? 'light') === 'light' ? 'dark' : 'light';
            echo json_encode(['success'=>true,'theme'=>$_SESSION['theme']]);
            $conn->close(); exit;
        }

        
        echo json_encode(['success'=>false,'message'=>'Unknown action']);
        $conn->close(); exit;
    }
}


$userId = $_SESSION['user_id'];
$userEmail = $_SESSION['user_email'];

$stmt = $conn->prepare("SELECT id, full_name, email, phone FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();


$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM appointments WHERE user_email=?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$res = $stmt->get_result();
$totalRow = $res->fetch_assoc();
$totalAppointments = $totalRow['total'] ?? 0;
$stmt->close();

$counts = ['upcoming'=>0,'past'=>0,'canceled'=>0];
$now = new DateTime();
$stmt = $conn->prepare("SELECT appointment_date, appointment_time, status FROM appointments WHERE user_email=?");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$res = $stmt->get_result();
while($r = $res->fetch_assoc()) {
    if($r['status'] === 'canceled') $counts['canceled']++;
    else {
        $dt = new DateTime($r['appointment_date'].' '.$r['appointment_time']);
        if($dt < $now) $counts['past']++;
        else $counts['upcoming']++;
    }
}
$stmt->close();

// fetch appointments
$stmt = $conn->prepare("SELECT id, service_name, appointment_date, appointment_time, status, created_at FROM appointments WHERE user_email=? ORDER BY appointment_date DESC, appointment_time DESC");
$stmt->bind_param("s", $userEmail);
$stmt->execute();
$res = $stmt->get_result();
$appointments = [];
while($r = $res->fetch_assoc()){
    $appointments[] = $r;
}
$stmt->close();

$theme = $_SESSION['theme'] ?? 'light';

$conn->close();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>User Dashboard — GlamTrack</title>


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --orange:#e65100;
  --muted:#6b7280;
  --bg:#f6f7fb;
  --card:#ffffff;
  --accent:#ff8a00;
  --success:#16a34a;
  --danger:#c62828;
  --glass: rgba(255,255,255,0.6);
  --text:#111827;
}
*{box-sizing:border-box}
body{
  font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;
  margin:0;
  background: linear-gradient(180deg,#fbfbfd 0%, #f0f2f6 100%);
  color:var(--text);
  -webkit-font-smoothing:antialiased;
  min-height:100vh;
}
body.dark{
  --bg:#0b0f14;
  --card:#0f1720;
  --text:#e6eef8;
  --muted:#9aa3b2;
  background: linear-gradient(180deg,#06101a 0%, #07121a 100%);
}

.app { display:flex; min-height:100vh; }


.sidebar{
  width:260px;
  background: linear-gradient(180deg, #201a12 0%, #2b2219 100%);
  color:#fff;
  padding:28px 20px;
  position:fixed; left:0; top:0; bottom:0;
  display:flex; flex-direction:column; gap:18px;
}
.brand{ display:flex; align-items:center; gap:12px; margin-bottom:6px; }
.brand .logo{ width:48px; height:48px; border-radius:10px; background:linear-gradient(135deg,var(--accent),var(--orange)); display:flex; align-items:center; justify-content:center; font-weight:700; color:#fff; font-size:20px; }
.nav{ margin-top:6px; display:flex; flex-direction:column; gap:6px; }
.nav a{ color:rgba(255,255,255,0.9); text-decoration:none; padding:10px 12px; border-radius:8px; display:flex; gap:12px; align-items:center; transition:all .18s; }
.nav a.active, .nav a:hover{ background: rgba(255,255,255,0.06); transform:translateX(4px); }


.main{ margin-left:260px; padding:24px; flex:1; }


.topbar{ display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px; }
.search{ display:flex; align-items:center; gap:10px; background:var(--card); padding:8px 10px; border-radius:12px; box-shadow:0 8px 20px rgba(15,23,42,0.06); }
.search input{ border:0; outline:0; font-size:14px; width:360px; background:transparent; color:inherit; }
.icon-btn{ background:transparent; border:0; padding:8px; border-radius:8px; cursor:pointer; color:inherit; }


.h-hero{ display:flex; justify-content:space-between; align-items:flex-start; gap:20px; margin-bottom:16px; }
.h-hero h1{ margin:0; font-size:22px; }
.h-hero p{ margin:6px 0 0; color:var(--muted); }


.grid{ display:grid; grid-template-columns:420px 1fr; gap:18px; align-items:start; }


.card{ background:var(--card); padding:18px; border-radius:12px; box-shadow: 0 8px 30px rgba(15,23,42,0.06); color:inherit; }
.total-card .top{ display:flex; justify-content:space-between; align-items:center; }
.big-number{ font-size:44px; font-weight:700; color:var(--orange); }


.stats{ display:flex; gap:10px; margin-top:14px; }
.chip{ padding:10px 12px; border-radius:10px; background:linear-gradient(180deg, rgba(0,0,0,0.03), rgba(0,0,0,0.02)); display:flex; flex-direction:column; gap:6px; min-width:110px; text-align:center; }
.chip small{ color:var(--muted); font-size:12px; }
.chip span{ font-weight:700; font-size:20px; }


.table-wrap{ overflow:auto; }
.table{ width:100%; border-collapse:collapse; margin-top:8px; }
.table th, .table td{ padding:12px 10px; border-bottom:1px solid rgba(0,0,0,0.06); text-align:left; font-size:14px; color:inherit; }
.table th{ color:var(--muted); font-weight:600; }


.badge{ display:inline-block; padding:6px 10px; border-radius:999px; font-weight:600; font-size:13px; color:#fff; }
.badge.upcoming{ background:var(--orange); }
.badge.past{ background:#6b7280; }
.badge.canceled{ background:var(--danger); }


.profile-panel{ display:grid; grid-template-columns:120px 1fr; gap:14px; align-items:start; }
.avatar{ width:120px; height:120px; border-radius:12px; background:linear-gradient(135deg,var(--accent),var(--orange)); display:flex; align-items:center; justify-content:center; font-size:34px; color:#fff; font-weight:700; }


@media (max-width:980px){
  .grid{ grid-template-columns:1fr; }
  .sidebar{ display:none; }
  .main{ margin-left:0; padding:16px; }
  .search input{ width:150px; }
}


.back-btn{
  display:inline-flex; align-items:center; gap:8px; background:#007bff; color:white; padding:8px 12px; border-radius:8px; text-decoration:none; border:0; cursor:pointer; font-weight:600;
}
</style>
</head>
<body class="<?php echo ($theme === 'dark' ? 'dark' : ''); ?>">
<div class="app">

  <aside class="sidebar" aria-label="Sidebar">
    <div class="brand">
      <div class="logo">GT</div>
      <div>
        <h2 style="margin:0">GlamTrack</h2>
        <p class="small" style="margin:0.2rem 0 0; color:rgba(255,255,255,0.8);">Salon Booking</p>
      </div>
    </div>

    <nav class="nav" role="navigation" aria-label="Main menu">
      <a href="#" class="active"><i class="fa fa-house"></i> Dashboard</a>
      <a href="#profile" onclick="showTab('profile')"><i class="fa fa-user"></i> Profile</a>
      <a href="#appointments" onclick="showTab('appointments')"><i class="fa fa-calendar-check"></i> Appointments</a>
      <a href="#settings" onclick="showTab('settings')"><i class="fa fa-gear"></i> Settings</a>
      <a href="logout.php"><i class="fa fa-right-from-bracket"></i> Logout</a>
    </nav>

    <div class="small-cta" style="margin-top:auto;color:rgba(255,255,255,0.9);font-size:13px">
      <div style="margin-bottom:8px">Need help?</div>
      <a href="mailto:support@example.com" style="color:#fff;text-decoration:underline">Contact support</a>
    </div>
  </aside>


  <main class="main">

    <div class="topbar">
      <div style="display:flex;align-items:center;gap:12px">

        <button class="back-btn" onclick="window.location.href='home.php'">
          <i class="fa fa-arrow-left"></i> Back
        </button>

        <div class="search" style="margin-left:8px;">
          <i class="fa fa-magnifying-glass" style="color:#9aa3b2"></i>
          <input placeholder="Search appointments, services..." id="searchBox">
        </div>
      </div>

      <div class="top-actions">
        <button class="icon-btn" id="notifBtn" title="Notifications" onclick="toggleNotif()"><i class="fa fa-bell"></i></button>
        <button class="icon-btn" id="themeBtn" title="Toggle theme" onclick="toggleTheme()"><i class="fa fa-moon"></i></button>
        <div class="user-mini" title="<?php echo htmlspecialchars($user['full_name']); ?>">
          <div style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,var(--accent),var(--orange));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700">
            <?php echo strtoupper(substr($user['full_name'],0,1)); ?>
          </div>
        </div>
      </div>
    </div>

    <div class="h-hero">
      <div>
        <h1>Welcome back, <?php echo htmlspecialchars(explode(' ', $user['full_name'])[0]); ?> 👋</h1>
        <p style="color:var(--muted)">Here is a beautiful dashboard of your bookings and profile.</p>
      </div>
      <div style="display:flex;gap:10px;align-items:center">
        <button class="btn view" onclick="showTab('appointments')"><i class="fa fa-calendar-check"></i> View Appointments</button>
        <a href="appointment.php" class="btn" style="background:var(--orange);color:#fff;border-radius:8px;padding:8px 12px;text-decoration:none">+ Book New</a>
      </div>
    </div>


    <div class="grid">
    
      <div>
        <div class="card total-card" id="dashboard-tab">
          <div class="top">
            <div>
              <small style="color:var(--muted)">Total Appointments</small>
              <div class="big-number" id="total-appointments"><?php echo intval($totalAppointments); ?></div>
            </div>
            <div style="text-align:right">
              <small style="color:var(--muted)">Account</small>
              <div style="margin-top:6px;color:var(--muted);font-size:13px"><?php echo htmlspecialchars($user['email']); ?></div>
            </div>
          </div>

          <div class="stats">
            <div class="chip">
              <small>Upcoming</small>
              <span id="stat-upcoming"><?php echo intval($counts['upcoming']); ?></span>
            </div>
            <div class="chip">
              <small>Past</small>
              <span id="stat-past"><?php echo intval($counts['past']); ?></span>
            </div>
            <div class="chip">
              <small>Canceled</small>
              <span id="stat-canceled"><?php echo intval($counts['canceled']); ?></span>
            </div>
          </div>

          <div style="margin-top:12px">
            <canvas id="appointmentsChart" width="400" height="220"></canvas>
          </div>

          <div style="display:flex;gap:10px;margin-top:12px">
            <button class="btn view" onclick="showTab('profile')"><i class="fa fa-user"></i> Profile</button>
            <button class="btn" style="background:linear-gradient(90deg,var(--accent),var(--orange));color:#fff" onclick="showTab('appointments')"><i class="fa fa-calendar"></i> My Bookings</button>
          </div>
        </div>

      
        <div class="card" id="profile-tab" style="margin-top:14px; display:none;">
          <div class="profile-panel">
            <div class="avatar"><?php echo strtoupper(substr($user['full_name'],0,1)); ?></div>
            <div>
              <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
              <p style="color:var(--muted)"><?php echo htmlspecialchars($user['email']); ?></p>
              <p style="color:var(--muted)"><?php echo htmlspecialchars($user['phone']); ?></p>

              <div style="margin-top:12px">
                <label style="font-size:13px;color:var(--muted)">Full Name</label>
                <input id="pf-name" type="text" value="<?php echo htmlspecialchars($user['full_name']); ?>" style="padding:8px;border-radius:8px;border:1px solid #e6e9ef;width:100%;margin-top:6px">
                <label style="font-size:13px;color:var(--muted);margin-top:8px">Phone</label>
                <input id="pf-phone" type="text" value="<?php echo htmlspecialchars($user['phone']); ?>" style="padding:8px;border-radius:8px;border:1px solid #e6e9ef;width:100%;margin-top:6px">
                <div style="display:flex;gap:8px;margin-top:12px">
                  <button class="btn" onclick="updateProfile()">Save</button>
                  <button class="btn view" onclick="showTab('settings')">Change Password</button>
                </div>
                <div id="profile-msg" style="color:var(--muted);margin-top:8px"></div>
              </div>
            </div>
          </div>
        </div>


        <div class="card" id="settings-tab" style="margin-top:14px; display:none;">
          <h3>Settings</h3>
          <p style="color:var(--muted)">Change your password below.</p>
          <div style="margin-top:8px;display:flex;flex-direction:column;gap:10px">
            <input id="old-pass" type="password" placeholder="Current password" style="padding:10px;border-radius:8px;border:1px solid #e6e9ef;width:100%">
            <input id="new-pass" type="password" placeholder="New password" style="padding:10px;border-radius:8px;border:1px solid #e6e9ef;width:100%">
            <input id="new-pass2" type="password" placeholder="Confirm new password" style="padding:10px;border-radius:8px;border:1px solid #e6e9ef;width:100%">
            <div style="display:flex;gap:8px">
              <button class="btn" onclick="changePassword()">Update Password</button>
              <button class="btn view" onclick="showTab('profile')">Back to Profile</button>
            </div>
            <div id="pass-msg" style="color:var(--muted)"></div>
          </div>
        </div>
      </div>

      
      <div class="right-panel">
        <div class="card table-card" id="appointments-tab">
          <h3>All Appointments</h3>
          <div style="display:flex;gap:8px;margin-bottom:12px;align-items:center">
            <select id="filter" style="padding:8px;border-radius:8px;border:1px solid #e6e9ef">
              <option value="all">All</option>
              <option value="upcoming">Upcoming</option>
              <option value="past">Past</option>
              <option value="canceled">Canceled</option>
            </select>
            <input id="filter-date" type="date" style="padding:8px;border-radius:8px;border:1px solid #e6e9ef">
            <button class="btn view" onclick="applyFilters()">Apply</button>
          </div>

          <div class="table-wrap">
            <table class="table" id="appointments-table">
              <thead>
                <tr>
                  <th>Service</th>
                  <th>Date</th>
                  <th>Time</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $now = new DateTime();
                foreach($appointments as $app):
                    $date = $app['appointment_date'];
                    $time = $app['appointment_time'];
                    $dt = new DateTime($date.' '.$time);
                    $status = $app['status'];
                    if($status === 'canceled') $statusLabel = '<span class="badge canceled">Canceled</span>';
                    else $statusLabel = ($dt < $now) ? '<span class="badge past">Past</span>' : '<span class="badge upcoming">Upcoming</span>';
                    $rowStatus = ($status === 'canceled') ? 'canceled' : ($dt < $now ? 'past' : 'upcoming');
                ?>
                <tr data-status="<?php echo htmlspecialchars($rowStatus); ?>" id="row-<?php echo intval($app['id']); ?>">
                  <td><?php echo htmlspecialchars($app['service_name']); ?></td>
                  <td><?php echo htmlspecialchars($app['appointment_date']); ?></td>
                  <td><?php echo htmlspecialchars(date("h:i A", strtotime($app['appointment_time']))); ?></td>
                  <td id="status-<?php echo intval($app['id']); ?>"><?php echo $statusLabel; ?></td>
                  <td id="action-<?php echo intval($app['id']); ?>">
                    <?php if($status !== 'canceled' && $dt >= $now): ?>
                      <button class="btn cancel" onclick="cancelAppointment(<?php echo intval($app['id']); ?>)">Cancel</button>
                    <?php else: ?>
                      <span style="color:var(--muted);font-size:13px">—</span>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card">
          <h3>Activity</h3>
          <p style="color:var(--muted);margin-top:8px">Recent actions you took in the app appear here.</p>
          <ul style="margin-top:12px;list-style:none;padding:0">
            <li style="padding:10px 0;border-top:1px dashed rgba(0,0,0,0.06)">
              <strong>Logged in</strong> <div style="color:var(--muted);font-size:13px">Today</div>
            </li>
            <li style="padding:10px 0;border-top:1px dashed rgba(0,0,0,0.06)">
              <strong>Viewed Bookings</strong> <div style="color:var(--muted);font-size:13px">Today</div>
            </li>
          </ul>
        </div>
      </div>
    </div>

  </main>
</div>


<div id="notifPanel" style="position:fixed; right:20px; top:80px; width:320px; display:none; z-index:9999;">
  <div style="background:var(--card); border-radius:8px; box-shadow:0 12px 30px rgba(0,0,0,0.12); overflow:hidden;">
    <div style="padding:12px; border-bottom:1px solid rgba(0,0,0,0.06);">
      <strong>Notifications</strong>
    </div>
    <div style="max-height:260px; overflow:auto;">
      <div style="padding:12px; border-bottom:1px solid rgba(0,0,0,0.04)"><strong>Welcome back!</strong><div style="color:var(--muted);font-size:13px">We improved your dashboard</div></div>
      <div style="padding:12px; border-bottom:1px solid rgba(0,0,0,0.04)"><strong>Booking tip</strong><div style="color:var(--muted);font-size:13px">You can filter appointments by date & status.</div></div>
    </div>
    <div style="padding:8px; text-align:right;">
      <button class="btn view" onclick="document.getElementById('notifPanel').style.display='none'">Close</button>
    </div>
  </div>
</div>

<script>

const counts = {
  upcoming: <?php echo intval($counts['upcoming']); ?>,
  past: <?php echo intval($counts['past']); ?>,
  canceled: <?php echo intval($counts['canceled']); ?>
};


const ctx = document.getElementById('appointmentsChart').getContext('2d');
const chart = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Upcoming','Past','Canceled'],
    datasets: [{
      data: [counts.upcoming, counts.past, counts.canceled],
      backgroundColor: ['#ff8a00','#6b7280','#c62828'],
      hoverOffset: 8
    }]
  },
  options: {
    plugins: { legend: { position: 'bottom' } },
    maintainAspectRatio: false,
  }
});

function updateChart(newCounts){
  chart.data.datasets[0].data = [newCounts.upcoming||0, newCounts.past||0, newCounts.canceled||0];
  chart.update();
}

function showTab(id){
  document.querySelectorAll('#profile-tab, #settings-tab, #appointments-tab, #dashboard-tab').forEach(el=>{
    el.style.display = 'none';
  });
  if(id === 'profile') document.getElementById('profile-tab').style.display = 'block';
  else if(id === 'settings') document.getElementById('settings-tab').style.display = 'block';
  else if(id === 'appointments') document.getElementById('appointments-tab').style.display = 'block';
  else document.getElementById('dashboard-tab').style.display = 'block';
  window.scrollTo({top:0,behavior:'smooth'});
}

function cancelAppointment(id){
  if(!confirm('Are you sure you want to cancel this appointment?')) return;
  fetch(location.pathname, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify({id: id, status: 'canceled'})
  }).then(r=>r.json()).then(data=>{
    if(data.success){
      const statusCell = document.getElementById('status-'+id);
      statusCell.innerHTML = '<span class="badge canceled">Canceled</span>';
      const actionCell = document.getElementById('action-'+id);
      actionCell.innerHTML = '<span style="color:var(--muted);font-size:13px">—</span>';

      document.getElementById('stat-upcoming').textContent = data.counts.upcoming || 0;
      document.getElementById('stat-past').textContent = data.counts.past || 0;
      document.getElementById('stat-canceled').textContent = data.counts.canceled || 0;
      document.getElementById('total-appointments').textContent = data.total || 0;
      updateChart({upcoming:data.counts.upcoming||0, past:data.counts.past||0, canceled:data.counts.canceled||0});
      showToast('Appointment canceled');
    } else {
      alert(data.message || 'Something went wrong');
    }
  }).catch(err=>{ console.error(err); alert('Network error'); });
}


function updateProfile(){
  const name = document.getElementById('pf-name').value.trim();
  const phone = document.getElementById('pf-phone').value.trim();
  if(!name) return alert('Name required');
  fetch(location.pathname, {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({action:'update_profile', name:name, phone:phone})
  }).then(r=>r.json()).then(data=>{
    if(data.success){
      document.getElementById('profile-msg').textContent = 'Profile updated.';
      setTimeout(()=>document.getElementById('profile-msg').textContent = '', 3000);
    } else {
      alert(data.message || 'Update failed');
    }
  });
}

function changePassword(){
  const oldp = document.getElementById('old-pass').value;
  const newp = document.getElementById('new-pass').value;
  const newp2 = document.getElementById('new-pass2').value;
  if(!oldp || !newp || !newp2) return alert('Fill all fields');
  if(newp !== newp2) return alert('Passwords do not match');
  fetch(location.pathname, {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({action:'change_password', old_password:oldp, new_password:newp})
  }).then(r=>r.json()).then(data=>{
    if(data.success){
      document.getElementById('pass-msg').textContent = 'Password updated.';
      setTimeout(()=>document.getElementById('pass-msg').textContent = '',3000);
      document.getElementById('old-pass').value='';document.getElementById('new-pass').value='';document.getElementById('new-pass2').value='';
    } else {
      alert(data.message || 'Failed to change password');
    }
  });
}


function applyFilters(){
  const f = document.getElementById('filter').value;
  const d = document.getElementById('filter-date').value;
  document.querySelectorAll('#appointments-table tbody tr').forEach(row=>{
    const status = row.dataset.status;
    const rowDate = row.children[1].textContent.trim();
    let show = true;
    if(f !== 'all' && status !== f) show = false;
    if(d && rowDate !== d) show = false;
    row.style.display = show ? 'table-row' : 'none';
  });
}

function showToast(msg){
  let t = document.getElementById('g-toast');
  if(!t){
    t = document.createElement('div'); t.id='g-toast';
    t.style.position='fixed'; t.style.right='20px'; t.style.bottom='20px';
    t.style.background='#111'; t.style.color='#fff'; t.style.padding='10px 14px';
    t.style.borderRadius='8px'; t.style.zIndex=9999; t.style.boxShadow='0 6px 20px rgba(0,0,0,0.2)';
    document.body.appendChild(t);
  }
  t.textContent = msg; t.style.opacity='1';
  setTimeout(()=>{ t.style.opacity='0'; }, 2400);
}

function toggleNotif(){
  const el = document.getElementById('notifPanel');
  el.style.display = (el.style.display === 'block' ? 'none' : 'block');
}

function toggleTheme(){
  fetch(location.pathname, {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({action:'toggle_theme'})
  }).then(r=>r.json()).then(data=>{
    if(data.success){
      document.body.classList.toggle('dark');
      showToast('Theme toggled');
    }
  });
}

/* live search */
document.getElementById('searchBox').addEventListener('input', function(){
  const q = this.value.toLowerCase();
  document.querySelectorAll('#appointments-table tbody tr').forEach(row=>{
    const txt = row.textContent.toLowerCase();
    row.style.display = txt.indexOf(q) === -1 ? 'none' : 'table-row';
  });
});
</script>
</body>
</html>