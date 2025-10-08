<?php
session_start();

$showFailed  = false;

// Admin Credentials
$adminEmail = "admin123@gmail.com";
$adminPassword = "admin123";

// Database Credentials
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname     = "GlamTrack";

// DB Connection
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);

    // ===== Admin Login Check =====
    if ($email === $adminEmail && $password === $adminPassword) {
        $_SESSION['admin_email'] = $email;
        $_SESSION['is_admin'] = true;
        header("Location: admin_dashboard.php");
        exit();
    }

    // ===== User Login Check =====
    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE LOWER(email) = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if ($password === $row['password']) { // Plain text
            $_SESSION['user_id']    = $row['id'];
            $_SESSION['user_name']  = $row['full_name'];
            $_SESSION['user_email'] = $email;
            header("Location: home.php");
            exit();
        } else {
            $showFailed = true;
        }
    } else {
        $showFailed = true;
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - GlamTrack</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{
  display:flex;
  height:100vh;
  overflow:hidden;
  background:linear-gradient(135deg,#ff6a00,#ff3c00,#e65100,#bf360c);
  background-size:400% 400%;
  animation:bgShift 12s ease infinite;
  font-family: Arial, sans-serif;
}
@keyframes bgShift{
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}
.left-side{
  flex:1;
  background:rgba(255,165,0,0.8);
  color:white;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:40px;
  text-align:center;
  font-size:26px;
  font-weight:bold;
}
.right-side{flex:1;display:flex;justify-content:center;align-items:center;}
.login-form{
  background:white;
  padding:30px;
  border-radius:20px;
  width:350px;
  box-shadow:0 10px 25px rgba(0,0,0,0.3);
  animation:fadeIn 1s ease;
}
@keyframes fadeIn { from{opacity:0;transform:translateY(20px);} to{opacity:1;transform:translateY(0);} }
.login-form h2{text-align:center;margin-bottom:20px;color:#e65100;}
.input-group{margin-bottom:15px;display:flex;align-items:center;gap:10px;}
.input-group i{color:#e65100;min-width:20px;}
.input-group input{
  flex:1;
  padding:12px;
  border:1px solid #ccc;
  border-radius:6px;
  font-size:14px;
  transition:0.3s;
}
.input-group input:focus{
  border-color:#e65100;
  box-shadow:0 0 6px rgba(230,81,0,0.4);
  outline:none;
}
.login-form button{
  width:100%;
  padding:12px;
  background:#e65100;
  border:none;
  border-radius:8px;
  color:white;
  font-size:16px;
  font-weight:bold;
  cursor:pointer;
  transition:0.3s ease;
}
.login-form button:hover{background:#bf360c;}
.login-link{margin-top:10px;text-align:center;font-size:14px;}
.login-link a{color:#e65100;text-decoration:none;}
.login-link a:hover{text-decoration:underline;}

/* Popup Styles */
.popup {
  position: fixed;top:0;left:0;width:100%;height:100%;
  background: rgba(0,0,0,0.7);display:flex;justify-content:center;align-items:center;z-index:9999;
}
.popup-box {
  background:white;padding:40px;border-radius:15px;text-align:center;animation:zoomIn 0.5s ease;
}
@keyframes zoomIn {from{transform:scale(0.7);opacity:0;} to{transform:scale(1);opacity:1;}}
.popup-box i {font-size:70px;margin-bottom:15px;}
.failed i{color:red;}
.failed h2{color:red;}
</style>
</head>
<body>
<div class="left-side">
  <p>Welcome Back! Please login to manage your account.</p>
</div>
<div class="right-side">
  <form class="login-form" method="POST">
    <h2>Login</h2>
    <div class="input-group"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="Email" required></div>
    <div class="input-group"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Password" required></div>
    <button type="submit">Login</button>
    <div class="login-link">Don't have an account? <a href="register.php">Signup</a></div>
  </form>
</div>

<!-- Failed Popup -->
<?php if ($showFailed): ?>
  <div class="popup">
    <div class="popup-box failed">
      <i class="fas fa-times-circle"></i>
      <h2>❌ Invalid Email or Password!</h2>
    </div>
  </div>
  <script>
    setTimeout(()=>{window.location.href="login.php";},1500);
  </script>
<?php endif; ?>
</body>
</html>