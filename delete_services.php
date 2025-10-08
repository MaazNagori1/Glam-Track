<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "GlamTrack");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get service ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("❌ Invalid Service ID.");
}

// Fetch service info (for confirmation message)
$service = $conn->query("SELECT * FROM services WHERE id=$id")->fetch_assoc();
if (!$service) {
    die("❌ Service not found.");
}

// If confirmed deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_delete'])) {
    $conn->query("DELETE FROM services WHERE id=$id");
    header("Location: services.php?msg=Service Deleted");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Service</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2 class="mb-4 text-danger">⚠️ Delete Service</h2>
  <div class="alert alert-warning">
    Are you sure you want to delete the service:
    <strong><?= htmlspecialchars($service['name']) ?></strong> (ID: <?= $service['id'] ?>)?
  </div>
  
  <form method="POST">
    <button type="submit" name="confirm_delete" class="btn btn-danger">Yes, Delete</button>
    <a href="services.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>
