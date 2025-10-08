<?php
$conn = new mysqli("localhost", "root", "", "GlamTrack");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Securely get ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die("❌ Invalid or missing User ID.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);

    $sql = "UPDATE users SET full_name='$name', email='$email', phone='$phone' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: user_management.php");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
if (!$user) {
    die("❌ User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <style>
    body { font-family: Arial; background: #f4f6f9; padding: 50px; }
    form {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        width: 400px;
        margin: auto;
        box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
    }
    input[type=text], input[type=email] {
        width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px;
    }
    button {
        background: #007bff; color: white; border: none; padding: 10px; border-radius: 5px;
    }
  </style>
</head>
<body>
  <form method="post">
    <h2>Edit User</h2>
    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
    <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
    <button type="submit">Update</button>
  </form>
</body>
</html>
