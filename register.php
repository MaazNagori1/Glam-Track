<?php
$servername   = "localhost";
$dbusername   = "root";
$dbpassword   = "";
$dbname       = "GlamTrack";

// Create connection
$conn = new mysqli($servername, $dbusername, $dbpassword, "GlamTrack");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$errorMsg   = "";
$showSuccess = false; // ✅ green tick ke liye flag

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $email       = strtolower(trim($_POST['email']));
    $phone       = trim($_POST['phone']);
    $userPassword  = $_POST['password'];
    $repassword    = $_POST['repassword'];

    // ✅ Validation
    if (empty($fullName) || empty($email) || empty($phone) || empty($userPassword) || empty($repassword)) {
        $errorMsg = "All fields are required!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Invalid email format!";
    } elseif ($userPassword !== $repassword) {
        $errorMsg = "Passwords do not match!";
    } else {
        // ✅ Plain password save
        $plainPassword = $userPassword;

        // ✅ Check duplicate email
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $errorMsg = "This email is already registered!";
        } else {
            // Insert new user with plain password
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fullName, $email, $phone, $plainPassword);

            if ($stmt->execute()) {
                $showSuccess = true; // ✅ show success popup with tick
            } else {
                $errorMsg = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Salon Signup</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body{
      display:flex;
      height:100vh;
      overflow:hidden;
      background:linear-gradient(135deg,#ff9a00,#ff6a00,#ff3c00,#ff0059,#7a00ff);
      background-size:500% 500%;
      animation:bgShift 12s ease infinite;
      position:relative;
    }
    @keyframes bgShift{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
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
    }
    .right-side{flex:1;display:flex;justify-content:center;align-items:center;}
    .signup-form{
      background:white;
      padding:30px;
      border-radius:20px;
      width:350px;
      box-shadow:0 10px 25px rgba(0,0,0,0.3);
    }
    .signup-form h2{text-align:center;margin-bottom:20px;color:orange;}
    .input-group{margin-bottom:15px;display:flex;align-items:center;gap:10px;}
    .input-group i{color:orange;min-width:20px;}
    .input-group input{
      flex:1;
      padding:12px;
      border:1px solid #ccc;
      border-radius:6px;
      font-size:14px;
    }
    .signup-form button{
      width:100%;
      padding:12px;
      background:orange; 
      border:none;
      border-radius:8px;
      color:white;
      font-size:16px;
      font-weight:bold;
      cursor:pointer;
      transition:0.3s ease;
    }
    .signup-form button:hover{background:darkorange;} 
    .message{padding:10px;margin-bottom:15px;border-radius:6px;font-size:14px;}
    .message.error{background:#ffebeb;color:#d40000;border:1px solid #d40000;}
    .success-popup {
      position: fixed;top:0;left:0;width:100%;height:100%;
      background: rgba(0,0,0,0.7);display:flex;justify-content:center;align-items:center;z-index:9999;
    }
    .success-box {
      background:white;padding:40px;border-radius:15px;text-align:center;
    }
    .success-box i {font-size:70px;color:green;margin-bottom:15px;}
    .success-box h2{color:green;margin-bottom:10px;}
  </style>
</head>
<body>
  <div class="left-side">
    <p>Welcome to Our Salon! Sign up now to book your appointment easily!</p>
  </div>
  <div class="right-side">
    <form class="signup-form" method="POST" action="">
      <h2>Signup</h2>
      <?php if (!empty($errorMsg)): ?>
          <div class="message error"><?php echo $errorMsg; ?></div>
      <?php endif; ?>
      <div class="input-group"><i class="fas fa-user"></i><input type="text" name="fullName" placeholder="Full Name" required></div>
      <div class="input-group"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="Email" required></div>
      <div class="input-group"><i class="fas fa-phone"></i><input type="tel" name="phone" placeholder="Phone Number" required></div>
      <div class="input-group"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Password" required></div>
      <div class="input-group"><i class="fas fa-lock"></i><input type="password" name="repassword" placeholder="Re-enter Password" required></div>
      <button type="submit">Signup</button>
      <div class="login-link">Already have an account? <a href="login.php">Login</a></div>
    </form>
  </div>
  <?php if ($showSuccess): ?>
    <div class="success-popup">
      <div class="success-box">
        <i class="fas fa-check-circle"></i>
        <h2>Signup Successful!</h2>
      </div>
    </div>
    <script>setTimeout(()=>{window.location.href="login.php";},3000);</script>
  <?php endif; ?>
</body>
</html>
