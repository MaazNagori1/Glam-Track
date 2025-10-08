<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "GlamTrack");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Delete user (if delete button pressed)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: user_management.php"); // refresh after delete
    exit;
}

// Fetch all users
$sql = "SELECT id, full_name, email, phone, created_at FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Management - Admin Dashboard</title>
  <style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }
    .container {
        width: 90%;
        margin: 30px auto;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    table, th, td {
        border: 1px solid #ddd;
    }
    th {
        background: #007bff;
        color: white;
        padding: 12px;
    }
    td {
        padding: 10px;
        text-align: center;
    }
    .btn {
        padding: 6px 12px;
        text-decoration: none;
        color: white;
        border-radius: 5px;
        margin: 2px;
    }
    .btn-edit {
        background: #28a745;
    }
    .btn-delete {
        background: #dc3545;
    }
    .btn:hover {
        opacity: 0.9;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>👤 User Management</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Registered At</th>
        <th>Actions</th>
      </tr>
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>
              <a class="btn btn-edit" href="edit_user.php?id=<?= $row['id'] ?>">Edit</a>
              <a class="btn btn-delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
          <tr><td colspan="6">No users found</td></tr>
      <?php endif; ?>
    </table>
  </div>
</body>
</html>
