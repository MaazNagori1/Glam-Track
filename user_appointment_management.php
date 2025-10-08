<?php
// DB connection
$conn = new mysqli("localhost","root","","GlamTrack");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- CORRECTED QUERY ---
// If your appointments table stores the user's email (appointments.user_email)
// and your users table is named `users` with column `email`:
$sql = "
 SELECT a.id, a.service_name AS service, a.appointment_date, a.appointment_time, a.status,
        a.full_name AS appt_fullname, a.user_email,
        u.full_name AS user_full_name, u.email AS user_email_from_users, u.phone
 FROM appointments a
 LEFT JOIN `users` u ON a.user_email = u.email
 ORDER BY a.appointment_date DESC, a.appointment_time DESC
";

// If instead you use users_signup table for users, use this JOIN:
// $sql = " ... LEFT JOIN `users_signup` u ON a.user_email = u.email ... ";

// If your appointments table actually has user_id (NOT the case for you) use:
// $sql = " ... LEFT JOIN `users` u ON a.user_id = u.id ... ";

$appointments = $conn->query($sql);

// helpful error if query fails
if (!$appointments) {
    die("Query failed: " . $conn->error . "\nSQL: " . $sql);
}

// render results (simple table)
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>All Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h2 class="mb-4">All Appointments</h2>

    <?php if ($appointments->num_rows === 0): ?>
      <div class="alert alert-warning">No appointments found.</div>
    <?php else: ?>
      <table class="table table-striped table-bordered">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Appt Name</th>
            <th>Service</th>
            <th>User Email (appt)</th>
            <th>User Name (users table)</th>
            <th>Phone</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($r = $appointments->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['appt_fullname'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['service'] ?? $r['service_name'] ?? '') ?></td>
            <td><?= htmlspecialchars($r['user_email']) ?></td>
            <td><?= htmlspecialchars($r['user_full_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['phone'] ?? '-') ?></td>
            <td><?= htmlspecialchars($r['appointment_date']) ?></td>
            <td><?= htmlspecialchars($r['appointment_time']) ?></td>
            <td><?= htmlspecialchars(ucfirst($r['status'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</body>
</html>

<?php
$conn->close();
?>