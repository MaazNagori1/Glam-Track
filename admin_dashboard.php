<?php
// admin_dashboard.php
session_start();

// ---------- CONFIG ----------
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'GlamTrack';
// ----------------------------

if (!isset($_SESSION['admin_email'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset('utf8mb4');

/**
 * Helper: resolve a service name for an appointment row.
 * tries appointment.service_name -> appointment.service_id -> lookup services table -> fallback 'Service'
 */
function resolveServiceName($conn, $apptRow) {
    if (!empty($apptRow['service_name'])) {
        return $apptRow['service_name'];
    }
    if (!empty($apptRow['service_id']) && intval($apptRow['service_id']) > 0) {
        $sid = intval($apptRow['service_id']);
        $stmt = $conn->prepare("SELECT name FROM services WHERE id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $sid);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res->fetch_assoc();
            $stmt->close();
            if ($row && isset($row['name'])) return $row['name'];
        }
    }
    return 'Service';
}

/* ---------- AJAX JSON endpoint ---------- */
$raw = file_get_contents('php://input');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($raw)) {
    header('Content-Type: application/json; charset=utf-8');
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        echo json_encode(['success' => false, 'message' => 'Invalid JSON payload']);
        exit;
    }

    // --- Add Service ---
    if (isset($data['action']) && $data['action'] === 'addService') {
        $name = trim($data['name'] ?? '');
        $price = floatval($data['price'] ?? 0);
        $duration = intval($data['duration'] ?? 0);
        $status = intval($data['status'] ?? 1);

        if ($name === '' || $price <= 0 || $duration <= 0) {
            echo json_encode(['success' => false, 'message' => 'Please provide valid name, price and duration.']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO services (name, price, duration, status, created_at) VALUES (?, ?, ?, ?, NOW())");
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param("sdii", $name, $price, $duration, $status);
        $ok = $stmt->execute();
        $insert_id = $stmt->insert_id;
        $stmt->close();

        echo json_encode(['success' => (bool)$ok, 'id' => $insert_id]);
        exit;
    }

    // --- Edit Service ---
    if (isset($data['action']) && $data['action'] === 'editService') {
        $id = intval($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');
        $price = floatval($data['price'] ?? 0);
        $duration = intval($data['duration'] ?? 0);
        $status = intval($data['status'] ?? 1);

        if ($id <= 0 || $name === '' || $price <= 0 || $duration <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid input.']);
            exit;
        }

        $stmt = $conn->prepare("UPDATE services SET name = ?, price = ?, duration = ?, status = ? WHERE id = ?");
        if (!$stmt) { echo json_encode(['success'=>false,'message'=>'Prepare failed: '.$conn->error]); exit; }
        $stmt->bind_param("siiii", $name, $price, $duration, $status, $id);
        $ok = $stmt->execute();
        $stmt->close();

        echo json_encode(['success' => (bool)$ok]);
        exit;
    }

    // --- Delete Service ---
    if (isset($data['action']) && $data['action'] === 'deleteService') {
        $id = intval($data['id'] ?? 0);
        if ($id <= 0) { echo json_encode(['success'=>false,'message'=>'Invalid id']); exit; }
        $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
        if (!$stmt) { echo json_encode(['success'=>false,'message'=>'Prepare failed: '.$conn->error]); exit; }
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        echo json_encode(['success' => (bool)$ok]);
        exit;
    }

    // --- Change Appointment Status ---
    if (isset($data['action']) && $data['action'] === 'changeAppointmentStatus') {
        $id = intval($data['id'] ?? 0);
        $status = trim($data['status'] ?? 'canceled');
        if ($id <= 0) { echo json_encode(['success'=>false,'message'=>'Invalid id']); exit; }
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        if (!$stmt) { echo json_encode(['success'=>false,'message'=>'Prepare failed: '.$conn->error]); exit; }
        $stmt->bind_param("si", $status, $id);
        $ok = $stmt->execute();
        $stmt->close();
        echo json_encode(['success' => (bool)$ok]);
        exit;
    }

    // --- Refresh Stats ---
    if (isset($data['action']) && $data['action'] === 'refreshStats') {
        $stats = ['appointments' => 0, 'users' => 0, 'services' => 0];
        $r = $conn->query("SELECT COUNT(*) AS total FROM appointments"); if ($r) $stats['appointments'] = intval($r->fetch_assoc()['total'] ?? 0);
        $r = $conn->query("SELECT COUNT(*) AS total FROM users"); if ($r) $stats['users'] = intval($r->fetch_assoc()['total'] ?? 0);
        $r = $conn->query("SELECT COUNT(*) AS total FROM services"); if ($r) $stats['services'] = intval($r->fetch_assoc()['total'] ?? 0);
        echo json_encode(['success' => true, 'stats' => $stats]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unknown action']);
    exit;
}

/* ---------- Fetch UI data ---------- */
// counts
$appointmentCount = 0; $userCount = 0; $serviceCount = 0;
$r = $conn->query("SELECT COUNT(*) AS total FROM appointments"); if ($r) $appointmentCount = intval($r->fetch_assoc()['total'] ?? 0);
$r = $conn->query("SELECT COUNT(*) AS total FROM users"); if ($r) $userCount = intval($r->fetch_assoc()['total'] ?? 0);
$r = $conn->query("SELECT COUNT(*) AS total FROM services"); if ($r) $serviceCount = intval($r->fetch_assoc()['total'] ?? 0);

// breakdown
$breakdown = ['upcoming'=>0,'past'=>0,'canceled'=>0];
$now = new DateTime();
$res = $conn->query("SELECT appointment_date, appointment_time, status FROM appointments");
if ($res) {
    while ($rr = $res->fetch_assoc()) {
        $status = $rr['status'] ?? '';
        if ($status === 'canceled') { $breakdown['canceled']++; continue; }
        $dstr = trim(($rr['appointment_date'] ?? '') . ' ' . ($rr['appointment_time'] ?? ''));
        if ($dstr === '') { $breakdown['past']++; continue; }
        $dt = DateTime::createFromFormat('Y-m-d H:i:s', $dstr) ?: DateTime::createFromFormat('Y-m-d H:i', $dstr) ?: new DateTime($dstr);
        if ($dt < $now) $breakdown['past']++; else $breakdown['upcoming']++;
    }
}

// recent lists
$recentAppointments = $conn->query("SELECT * FROM appointments ORDER BY id DESC LIMIT 8");
$recentUsers = $conn->query("SELECT id, full_name, email, created_at FROM users ORDER BY id DESC LIMIT 8");
$services = $conn->query("SELECT id, name, price, duration, status, created_at FROM services ORDER BY id DESC LIMIT 12");

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Dashboard — GlamTrack</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* simple modern dashboard styles */
:root{ --bg:#f5f7fb; --panel:#fff; --muted:#6b7280; --accent:#ff8a00; --danger:#e63946; --shadow:0 8px 30px rgba(16,24,40,0.06); --rounded:12px; --text:#111827 }
*{box-sizing:border-box}
body{margin:0;font-family:Inter,system-ui,Roboto,Arial;background:var(--bg);color:var(--text);-webkit-font-smoothing:antialiased}
.app{display:flex;min-height:100vh}
/* sidebar */
.sidebar{width:250px;background:linear-gradient(180deg,#0f1724,#071126);color:#fff;padding:24px;position:fixed;left:0;top:0;bottom:0}
.logo{display:flex;align-items:center;gap:12px;margin-bottom:18px}
.logo .mark{width:44px;height:44px;background:linear-gradient(135deg,var(--accent),#e65100);border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:700}
.logo h2{font-size:18px;margin:0}
.sidebar nav{margin-top:8px}
.nav-item{display:flex;align-items:center;gap:12px;padding:10px;border-radius:10px;color:rgba(255,255,255,0.9);text-decoration:none;margin-bottom:6px}
.nav-item:hover,.nav-item.active{background:rgba(255,255,255,0.04);transform:translateX(6px)}
.small-note{margin-top:auto;color:rgba(255,255,255,0.75);font-size:13px}

/* main */
.main{margin-left:250px;flex:1;padding:24px}

/* header */
.header{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px}
.header .left{display:flex;gap:12px;align-items:center}
.header .title{font-size:20px;font-weight:700}
.header .controls{display:flex;gap:8px;align-items:center}

/* grid */
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.card{background:var(--panel);padding:18px;border-radius:var(--rounded);box-shadow:var(--shadow)}
.card h4{margin:0;font-size:13px;color:var(--muted)}
.card .value{font-size:28px;font-weight:700;margin-top:8px}

/* rows & panels */
.row{display:flex;gap:18px;margin-top:18px}
.panel{background:var(--panel);border-radius:var(--rounded);padding:16px;box-shadow:var(--shadow);flex:1}

/* table */
.table{width:100%;border-collapse:collapse;margin-top:12px}
.table th,.table td{padding:10px;border-bottom:1px solid #eef2f7;text-align:left}
.table th{font-size:13px;color:var(--muted)}
.table tr:hover td{background:linear-gradient(90deg, rgba(240,246,255,0.6), rgba(255,255,255,0.6))}

/* forms & small */
.input,textarea,select{width:100%;padding:8px;border-radius:8px;border:1px solid #e6e9ef}
.actions{display:flex;gap:10px;flex-wrap:wrap}
.btn{background:var(--accent);color:#fff;padding:9px 12px;border-radius:8px;border:0;cursor:pointer;font-weight:600}
.btn.ghost{background:transparent;color:var(--text);border:1px solid #e6e9ef}
.btn.danger{background:var(--danger)}
.modal{position:fixed;left:0;top:0;right:0;bottom:0;display:none;align-items:center;justify-content:center;background:rgba(2,6,23,0.45);z-index:9999}
.modal .inner{background:var(--panel);padding:18px;border-radius:10px;width:100%;max-width:720px;box-shadow:var(--shadow)}
.modal.show{display:flex}
.badge{padding:6px 9px;border-radius:999px;color:#fff;font-weight:700;font-size:12px}
.badge.up{background:var(--accent)}.badge.past{background:#6b7280}.badge.canc{background:var(--danger)}
.footer-note{margin-top:18px;color:var(--muted);font-size:13px}
@media (max-width:1100px){ .grid{grid-template-columns:repeat(2,1fr)} .row{flex-direction:column} }
@media (max-width:640px){ .grid{grid-template-columns:1fr} .sidebar{display:none} .main{margin-left:0;padding:12px} }
</style>
</head>
<body>
<div class="app">
  <!-- SIDEBAR -->
  <aside class="sidebar" aria-label="Sidebar">
    <div class="logo">
      <div class="mark">GT</div>
      <div>
        <h2>GlamTrack Admin</h2>
        <div class="small">Dashboard & Management</div>
      </div>
    </div>

    <nav>
      <a class="nav-item active" href="#"><i class="fa fa-chart-line"></i> Overview</a>
      <a class="nav-item" href="#appointments" onclick="scrollToSection('appointments')"><i class="fa fa-calendar"></i> Appointments</a>
      <a class="nav-item" href="#users" onclick="scrollToSection('users')"><i class="fa fa-users"></i> Users</a>
      <a class="nav-item" href="#services" onclick="scrollToSection('services')"><i class="fa fa-cogs"></i> Services</a>
      <a class="nav-item" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </nav>

    <div class="small-note">
      Quick shortcuts: Manage bookings, users, services.<br>
      Signed in as: <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main">
    <header class="header">
      <div class="left">
        <div class="title">Admin Dashboard</div>
        <div class="small" style="margin-left:12px">Overview of users, bookings and services</div>
      </div>
      <div class="controls">
        <button class="btn ghost" onclick="refreshStats()">Refresh</button>
        <button class="btn" onclick="openModal('serviceModal')"><i class="fa fa-plus"></i> Add Service</button>
      </div>
    </header>

    <!-- top metrics -->
    <section class="grid">
      <div class="card">
        <h4>Total Appointments</h4>
        <div class="value" id="metricAppointments"><?php echo intval($appointmentCount); ?></div>
        <div class="small">All bookings in the system</div>
      </div>
      <div class="card">
        <h4>Total Users</h4>
        <div class="value" id="metricUsers"><?php echo intval($userCount); ?></div>
        <div class="small">Registered customers</div>
      </div>
      <div class="card">
        <h4>Total Services</h4>
        <div class="value" id="metricServices"><?php echo intval($serviceCount); ?></div>
        <div class="small">Active offerings</div>
      </div>
      <div class="card">
        <h4>Upcoming</h4>
        <div class="value" id="metricUpcoming"><?php echo intval($breakdown['upcoming']); ?></div>
        <div class="small">Future appointments</div>
      </div>
    </section>

    <!-- charts -->
    <section class="row" style="margin-top:18px">
      <div class="panel" style="flex:2">
        <h3 style="margin:0 0 12px 0">Activity — Last 30 days</h3>
        <canvas id="activityChart" height="120"></canvas>
        <div class="footer-note">This chart shows bookings over last 30 days (mocked in frontend).</div>
      </div>

      <div class="panel" style="flex:1">
        <h3 style="margin:0 0 12px 0">Status Breakdown</h3>
        <canvas id="breakdownChart" height="180"></canvas>
        <div style="display:flex;gap:10px;margin-top:12px;align-items:center">
          <div class="kv"><span class="badge up">Upcoming</span><span class="small" id="upVal"><?php echo intval($breakdown['upcoming']); ?></span></div>
          <div class="kv"><span class="badge past">Past</span><span class="small" id="paVal"><?php echo intval($breakdown['past']); ?></span></div>
          <div class="kv"><span class="badge canc">Canceled</span><span class="small" id="caVal"><?php echo intval($breakdown['canceled']); ?></span></div>
        </div>
      </div>
    </section>

    <!-- recent tables -->
    <section id="appointments" style="margin-top:22px">
      <div class="panel">
        <h3>Recent Appointments</h3>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <div><input id="searchAppointments" placeholder="Search appointments..." class="input" style="width:260px"></div>
          <div class="actions">
            <button class="btn ghost" onclick="exportTable('appointments')"><i class="fa fa-file-csv"></i> Export CSV</button>
            <button class="btn" onclick="openModal('appointmentBulkModal')">Bulk Action</button>
          </div>
        </div>
        <table class="table" id="appointmentsTable">
          <thead><tr><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            <?php
            if ($recentAppointments) {
                while ($a = $recentAppointments->fetch_assoc()):
                    $rowStatus = $a['status'] ?? '';
                    $serviceName = htmlspecialchars(resolveServiceName($conn, $a));
                    $apptDate = htmlspecialchars($a['appointment_date'] ?? '');
                    $apptTime = htmlspecialchars($a['appointment_time'] ?? '');
                    $aid = intval($a['id'] ?? 0);
            ?>
            <tr id="ap-<?php echo $aid; ?>">
              <td><?php echo $serviceName; ?></td>
              <td><?php echo $apptDate; ?></td>
              <td><?php echo $apptTime; ?></td>
              <td id="ap-status-<?php echo $aid; ?>">
                <?php if ($rowStatus === 'canceled'): ?>
                  <span class="badge canc">Canceled</span>
                <?php else:
                    $dstr = trim(($a['appointment_date'] ?? '') . ' ' . ($a['appointment_time'] ?? ''));
                    $dt = $dstr ? (DateTime::createFromFormat('Y-m-d H:i:s', $dstr) ?: DateTime::createFromFormat('Y-m-d H:i', $dstr) ?: new DateTime($dstr)) : new DateTime();
                    echo ($dt < $now) ? '<span class="badge past">Past</span>' : '<span class="badge up">Upcoming</span>';
                endif; ?>
              </td>
              <td>
                <button class="btn ghost" onclick="viewAppointment(<?php echo $aid; ?>)">View</button>
                <?php if (($a['status'] ?? '') !== 'canceled'): ?>
                  <button class="btn danger" onclick="changeAppStatus(<?php echo $aid; ?>,'canceled')">Cancel</button>
                <?php endif; ?>
              </td>
            </tr>
            <?php
                endwhile;
            }
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <section id="users" style="margin-top:22px">
      <div class="panel">
        <h3>Recent Users</h3>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <input id="searchUsers" placeholder="Search users..." class="input" style="width:260px">
          <div>
            <button class="btn ghost" onclick="exportTable('users')"><i class="fa fa-file-csv"></i> Export CSV</button>
            <button class="btn" onclick="openModal('inviteModal')"><i class="fa fa-envelope"></i> Invite</button>
          </div>
        </div>
        <table class="table" id="usersTable">
          <thead><tr><th>Name</th><th>Email</th><th>Joined</th><th>Action</th></tr></thead>
          <tbody>
            <?php
            if ($recentUsers) {
                while ($u = $recentUsers->fetch_assoc()):
                    $uid = intval($u['id'] ?? 0);
            ?>
            <tr id="u-<?php echo $uid; ?>">
              <td><?php echo htmlspecialchars($u['full_name']); ?></td>
              <td><?php echo htmlspecialchars($u['email']); ?></td>
              <td><?php echo htmlspecialchars($u['created_at']); ?></td>
              <td>
                <button class="btn ghost" onclick="viewUser(<?php echo $uid; ?>)">View</button>
                <button class="btn danger" onclick="deleteUser(<?php echo $uid; ?>)">Delete</button>
              </td>
            </tr>
            <?php
                endwhile;
            }
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <section id="services" style="margin-top:22px">
      <div class="panel">
        <h3>Services</h3>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
          <input id="searchServices" placeholder="Search services..." class="input" style="width:260px">
          <div>
            <button class="btn ghost" onclick="openModal('serviceModal')"><i class="fa fa-plus"></i> New Service</button>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px">
          <?php
          if ($services) {
              while ($s = $services->fetch_assoc()):
                  $sid = intval($s['id'] ?? 0);
          ?>
            <div class="card" style="background:linear-gradient(180deg,#fff,#fcfcff);text-align:left">
              <div style="display:flex;justify-content:space-between;align-items:center">
                <h4 style="margin:0"><?php echo htmlspecialchars($s['name']); ?></h4>
                <div style="font-weight:700">Rs <?php echo number_format(floatval($s['price'] ?? 0),2); ?></div>
              </div>
              <div style="margin-top:8px;color:var(--muted);font-size:13px">
                Duration: <?php echo intval($s['duration']); ?> mins &middot;
                <?php echo (intval($s['status']) === 1) ? '<span style="color:var(--accent)">Active</span>' : '<span style="color:#999">Inactive</span>'; ?>
              </div>
              <div style="margin-top:10px;display:flex;gap:8px">
                <button class="btn ghost" onclick="editService(<?php echo $sid; ?>)">Edit</button>
                <button class="btn danger" onclick="deleteService(<?php echo $sid; ?>)">Delete</button>
              </div>
            </div>
          <?php
              endwhile;
          }
          ?>
        </div>

      </div>
    </section>

    <div style="height:36px"></div>
    <div style="text-align:center;color:var(--muted)">GlamTrack Admin • Built with ❤️</div>
  </main>
</div>

<!-- Modals -->
<div id="serviceModal" class="modal" aria-hidden="true">
  <div class="inner">
    <h3 id="serviceModalTitle">Add Service</h3>
    <div style="margin-top:12px">
      <div style="display:flex;gap:10px">
        <input id="svcName" class="input" placeholder="Service name">
        <input id="svcPrice" class="input" placeholder="Price" type="number" step="0.01">
      </div>
      <div style="display:flex;gap:10px;margin-top:8px">
        <input id="svcDuration" class="input" placeholder="Duration (minutes)" type="number">
        <select id="svcStatus" class="input"><option value="1">Active</option><option value="0">Inactive</option></select>
      </div>
      <div style="margin-top:12px;display:flex;gap:8px;justify-content:flex-end">
        <button class="btn ghost" onclick="closeModal('serviceModal')">Cancel</button>
        <button class="btn" onclick="submitService()">Save Service</button>
      </div>
    </div>
  </div>
</div>

<div id="appointmentBulkModal" class="modal" aria-hidden="true">
  <div class="inner">
    <h3>Bulk Appointment Action</h3>
    <p class="small">This area is a placeholder for bulk operations (CSV import/export, bulk status updates).</p>
    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
      <button class="btn ghost" onclick="closeModal('appointmentBulkModal')">Close</button>
    </div>
  </div>
</div>

<div id="inviteModal" class="modal" aria-hidden="true">
  <div class="inner">
    <h3>Invite User</h3>
    <div style="margin-top:12px">
      <input id="inviteEmail" class="input" placeholder="Email address">
      <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
        <button class="btn ghost" onclick="closeModal('inviteModal')">Cancel</button>
        <button class="btn" onclick="inviteUser()">Send Invite</button>
      </div>
    </div>
  </div>
</div>

<script>
// helpers
function $(q){ return document.querySelector(q) }
function $all(q){ return document.querySelectorAll(q) }

function openModal(id){
  const el = document.getElementById(id);
  if(!el) return;
  el.classList.add('show');
  el.setAttribute('aria-hidden','false');
}
function closeModal(id){
  const el = document.getElementById(id);
  if(!el) return;
  el.classList.remove('show');
  el.setAttribute('aria-hidden','true');
}
function scrollToSection(id){
  const el = document.getElementById(id);
  if(el) el.scrollIntoView({behavior:'smooth', block:'start'});
}

// fetch wrapper
async function postJSON(payload){
  const res = await fetch(location.href, {
    method: 'POST',
    headers: {'Content-Type':'application/json'},
    body: JSON.stringify(payload)
  });
  return res.json();
}

// Change appointment status
async function changeAppStatus(id, status){
  if(!confirm('Confirm change status?')) return;
  const res = await postJSON({action:'changeAppointmentStatus', id, status});
  if(res.success){
    const statusCell = document.getElementById('ap-status-'+id);
    if(statusCell){
      if(status === 'canceled') statusCell.innerHTML = '<span class="badge canc">Canceled</span>';
      else statusCell.innerHTML = `<span class="badge up">${status}</span>`;
    }
    showToast('Appointment updated');
    refreshStats();
  } else alert(res.message || 'Failed');
}

// View placeholders
function viewUser(id){ alert('Open user detail: ' + id) }
function viewAppointment(id){ alert('Open appointment detail: ' + id) }

// Delete user (confirm + fake)
async function deleteUser(id){
  if(!confirm('Delete user permanently?')) return;
  const res = await postJSON({action:'deleteUser', id});
  if(res.success){
    const row = document.getElementById('u-' + id);
    if(row) row.remove();
    showToast('User deleted');
    refreshStats();
  } else alert(res.message || 'Failed to delete');
}

// Service CRUD
let editingServiceId = null;

function editService(id){
  // fetch service details quickly by reading the DOM card text (simple) OR implement a fetch endpoint.
  editingServiceId = id;
  document.getElementById('serviceModalTitle').innerText = 'Edit Service';
  // for simplicity we attempt to find the card and read values:
  const card = document.querySelector(`div.card button[onclick="editService(${id})"]`)?.closest('.card');
  if (card) {
    const name = card.querySelector('h4')?.innerText || '';
    const priceText = card.querySelector('div[style*="font-weight:700"]')?.innerText || '';
    const price = priceText.replace(/[^\d.]/g,'') || '';
    document.getElementById('svcName').value = name;
    document.getElementById('svcPrice').value = price;
    // duration and status not displayed in a structured DOM element; leave blank so admin can fill
    document.getElementById('svcDuration').value = '';
    document.getElementById('svcStatus').value = '1';
  } else {
    document.getElementById('svcName').value = '';
    document.getElementById('svcPrice').value = '';
    document.getElementById('svcDuration').value = '';
    document.getElementById('svcStatus').value = '1';
  }
  openModal('serviceModal');
}

async function submitService(){
  const name = document.getElementById('svcName').value.trim();
  const price = parseFloat(document.getElementById('svcPrice').value);
  const duration = parseInt(document.getElementById('svcDuration').value) || 0;
  const status = parseInt(document.getElementById('svcStatus').value) || 1;
  if(!name || !price || !duration){ alert('Name, price and duration are required'); return; }

  if(editingServiceId){
    const res = await postJSON({action:'editService', id: editingServiceId, name, price, duration, status});
    if(res.success){ showToast('Service updated'); closeModal('serviceModal'); editingServiceId=null; location.reload(); }
    else alert(res.message || 'Failed to update');
  } else {
    const res = await postJSON({action:'addService', name, price, duration, status});
    if(res.success){ showToast('Service added'); closeModal('serviceModal'); location.reload(); }
    else alert(res.message || 'Failed to add');
  }
}

async function deleteService(id){
  if(!confirm('Delete this service?')) return;
  const res = await postJSON({action:'deleteService', id});
  if(res.success){ showToast('Deleted service'); location.reload(); } else alert(res.message || 'Failed');
}

function inviteUser(){
  const email = document.getElementById('inviteEmail').value.trim();
  if(!email) return alert('Enter email');
  closeModal('inviteModal');
  showToast('Invite sent to ' + email);
}

async function refreshStats(){
  const res = await postJSON({action:'refreshStats'});
  if(res.success && res.stats){
    document.getElementById('metricAppointments').innerText = res.stats.appointments;
    document.getElementById('metricUsers').innerText = res.stats.users;
    document.getElementById('metricServices').innerText = res.stats.services;
  } else {
    showToast('Unable to refresh stats');
  }
}

function exportTable(name){
  let csv = '';
  if(name === 'appointments'){
    document.querySelectorAll('#appointmentsTable tr').forEach(row=>{
      const cols = Array.from(row.querySelectorAll('th,td')).map(c => '"' + c.innerText.replace(/"/g,'""') + '"');
      csv += cols.join(',') + '\n';
    });
  } else if(name === 'users'){
    document.querySelectorAll('#usersTable tr').forEach(row=>{
      const cols = Array.from(row.querySelectorAll('th,td')).map(c => '"' + c.innerText.replace(/"/g,'""') + '"');
      csv += cols.join(',') + '\n';
    });
  }
  const blob = new Blob([csv], {type: 'text/csv'});
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = name + '.csv';
  a.click();
  URL.revokeObjectURL(url);
}

function showToast(msg){
  let t = document.getElementById('gToast');
  if(!t){ t = document.createElement('div'); t.id='gToast'; t.style.position='fixed'; t.style.right='20px'; t.style.bottom='20px';
    t.style.background='#111'; t.style.color='#fff'; t.style.padding='10px 14px'; t.style.borderRadius='8px'; t.style.zIndex=99999; t.style.boxShadow='0 6px 20px rgba(0,0,0,0.2)';
    document.body.appendChild(t);
  }
  t.innerText = msg; t.style.opacity = '1';
  clearTimeout(t.timeout); t.timeout = setTimeout(()=> t.style.opacity = '0', 2600);
}

// quick search
$('#searchAppointments')?.addEventListener('input', function(){
  const q = this.value.toLowerCase();
  $all('#appointmentsTable tbody tr').forEach(row=>{
    row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
});
$('#searchUsers')?.addEventListener('input', function(){
  const q = this.value.toLowerCase();
  $all('#usersTable tbody tr').forEach(row=>{
    row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
});
$('#searchServices')?.addEventListener('input', function(){
  const q = this.value.toLowerCase();
  $all('section#services .card').forEach(card=>{
    card.style.display = card.innerText.toLowerCase().includes(q) ? '' : 'none';
  });
});

// charts - mocked activity based on totals
const ctxActivity = document.getElementById('activityChart').getContext('2d');
const ctxBreak = document.getElementById('breakdownChart').getContext('2d');

const labels = [];
const dataVals = [];
const totalAppointments = <?php echo intval($appointmentCount); ?>;
for(let i=29;i>=0;i--){
  const dt = new Date();
  dt.setDate(dt.getDate()-i);
  labels.push(dt.toLocaleDateString());
  dataVals.push(Math.max(0, Math.round((totalAppointments/30) + (Math.random()*6 - 3))));
}
new Chart(ctxActivity, {
  type: 'line',
  data: { labels, datasets: [{ label: 'Bookings', data: dataVals, fill: true, tension: 0.35, borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,0.08)', pointRadius: 2 }] },
  options: { responsive: true, plugins:{legend:{display:false}} }
});

new Chart(ctxBreak, {
  type: 'doughnut',
  data: {
    labels: ['Upcoming','Past','Canceled'],
    datasets: [{
      data: [<?php echo intval($breakdown['upcoming']); ?>, <?php echo intval($breakdown['past']); ?>, <?php echo intval($breakdown['canceled']); ?>],
      backgroundColor: ['#ff8a00','#6b7280','#e63946']
    }]
  },
  options: { responsive:true, plugins:{legend:{position:'bottom'}} }
});

// close modals on background click
document.querySelectorAll('.modal').forEach(m => {
  m.addEventListener('click', (e) => { if(e.target === m) closeModal(m.id); });
});
</script>
</body>
</html>
<?php $conn->close(); ?>
