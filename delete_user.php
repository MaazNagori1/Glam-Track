<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "GlamTrack");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Securely get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("❌ Invalid or missing User ID.");
}

// Check if user exists
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
if (!$user) {
    die("❌ User not found.");
}

// Agar confirm button dabaya gaya hai to delete karein
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "DELETE FROM users WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: user_management.php?msg=deleted");
        exit;
    } else {
        echo "❌ Error deleting user: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete User</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f5f6fa;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.2);
    text-align: center;
}
h2 { color: #e74c3c; }
button {
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    margin: 10px;
    cursor: pointer;
    font-size: 14px;
}
.delete-btn { background: #e74c3c; color: white; }
.cancel-btn { background: #3498db; color: white; text-decoration: none; padding: 8px 16px; border-radius: 6px; }
.delete-btn:hover { background: #c0392b; }
.cancel-btn:hover { background: #2980b9; }
</style>
</head>
<body>
<div class="container">
    <h2>Are you sure you want to delete this user?</h2>
    <p><strong><?php echo $user['full_name']; ?></strong> (<?php echo $user['email']; ?>)</p>
    
    <form method="post">
        <button type="submit" class="delete-btn">Yes, Delete</button>
        <a href="user_management.php" class="cancel-btn">Cancel</a>
    </form>
</div>
</body>
</html>
