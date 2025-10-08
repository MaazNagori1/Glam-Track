<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "GlamTrack");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Add New Service ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_service'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $price = floatval($_POST['price']);
    $duration = intval($_POST['duration']);
    $status = isset($_POST['status']) ? 1 : 0;

    $sql = "INSERT INTO services (name, price, duration, status) VALUES ('$name', '$price', '$duration', '$status')";
    if ($conn->query($sql)) {
        header("Location: services_management.php?msg=Service Added");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

// --- Delete Service ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM services WHERE id=$id");
    header("Location: services_management.php?msg=Service Deleted");
    exit;
}

// --- Toggle Service Status ---
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn->query("UPDATE services SET status = NOT status WHERE id=$id");
    header("Location: services_management.php?msg=Status Updated");
    exit;
}

// Fetch all services
$result = $conn->query("SELECT * FROM services ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Services Management</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2 class="mb-4">💇 Services Management</h2>

  <!-- Success Message -->
  <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
  <?php endif; ?>

  <!-- Add Service Form -->
  <div class="card mb-4">
    <div class="card-header bg-primary text-white">➕ Add New Service</div>
    <div class="card-body">
      <form method="POST">
        <div class="row g-3">
          <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Service Name" required>
          </div>
          <div class="col-md-2">
            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
          </div>
          <div class="col-md-2">
            <input type="number" name="duration" class="form-control" placeholder="Duration (mins)" required>
          </div>
          <div class="col-md-2 d-flex align-items-center">
            <input type="checkbox" name="status" class="form-check-input me-2" checked> Available
          </div>
          <div class="col-md-2">
            <button type="submit" name="add_service" class="btn btn-success w-100">Add</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Services Table -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price (Rs)</th>
        <th>Duration (mins)</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= $row['price'] ?></td>
        <td><?= $row['duration'] ?></td>
        <td>
          <?php if ($row['status']): ?>
            <span class="badge bg-success">Enabled</span>
          <?php else: ?>
            <span class="badge bg-secondary">Disabled</span>
          <?php endif; ?>
        </td>
        <td>
          <!-- ✅ Edit -->
          <a href="edit_services.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>

          <!-- ✅ Delete -->
          <a href="services_management.php?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this service?')">Delete</a>

          <!-- ✅ Toggle -->
          <a href="services_management.php?toggle=<?= $row['id'] ?>" class="btn btn-sm btn-info">Toggle</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
