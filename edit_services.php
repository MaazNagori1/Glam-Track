<?php
$conn = new mysqli("localhost", "root", "", "GlamTrack");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = intval($_GET['id']);
$service = $conn->query("SELECT * FROM services WHERE id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $price = floatval($_POST['price']);
    $duration = intval($_POST['duration']);
    $status = isset($_POST['status']) ? 1 : 0;

    $sql = "UPDATE services SET name='$name', price='$price', duration='$duration', status='$status' WHERE id=$id";
    if ($conn->query($sql)) {
        // ✅ Redirect to services_management.php instead of services.php
        header("Location: services_management.php?msg=Service Updated Successfully");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Service</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
  <h2 class="mb-4">✏️ Edit Service</h2>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Service Name</label>
      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($service['name']) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Price (Rs)</label>
      <input type="number" step="0.01" name="price" class="form-control" value="<?= $service['price'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Duration (mins)</label>
      <input type="number" name="duration" class="form-control" value="<?= $service['duration'] ?>" required>
    </div>
    <div class="form-check mb-3">
      <input type="checkbox" name="status" class="form-check-input" <?= $service['status'] ? 'checked' : '' ?>>
      <label class="form-check-label">Available</label>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="services_management.php" class="btn btn-secondary">Back</a>
  </form>
</div>
</body>
</html>
