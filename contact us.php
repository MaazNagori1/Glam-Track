<?php include 'navbar.html'; 
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Glam_Track";

// Create connection
$conn = new mysqli($servername, $username, $password, "glamtrack");


// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Initialize success message
$success_msg = "";

// Insert form data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact (name, email, phone, message) 
            VALUES ('$name', '$email', '$phone', '$message')";

    if ($conn->query($sql) === TRUE) {
        $success_msg = "✔ Message Sent Successfully!";
    } else {
        $success_msg = "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f2f2f2;
    }
    .container {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      max-width: 1100px;
      margin: 120px auto; 
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      position: relative;
    }
    .left {
      width: 45%;
    }
    .left h2 {
      margin-bottom: 20px;
      color: #333;
    }
    .left p {
      color: #555;
      line-height: 1.6;
    }
    .right {
      width: 50%;
    }
    form {
      display: flex;
      flex-direction: column;
    }
    form input, form textarea {
      margin-bottom: 15px;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 16px;
    }
    form button {
      background: #ed8c0dff;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }
    form button:hover {
      background: #dc5414ff;
    }

    /* ===== Success Message ===== */
    .success-msg {
      position: absolute;
      top: -50px;
      left: 50%;
      transform: translateX(-50%);
      background: #4BB543;
      color: white;
      padding: 15px 25px;
      border-radius: 50px;
      font-weight: bold;
      font-size: 18px;
      display: none;
      animation: slideDown 0.5s forwards;
    }

    @keyframes slideDown {
      from {top: -50px; opacity: 0;}
      to {top: -10px; opacity: 1;}
    }
  </style>
</head>
<body>

<div class="container">
   <!-- Left Side Contact Info -->
<div class="left">
  <h2>Contact Information</h2>
  
  <p><i class="fas fa-phone-alt" style="color: green; margin-right: 8px;"></i> 
    <b>Phone:</b> +92 322 2570706
  </p>

  <p><i class="fas fa-envelope" style="color: #0073e6; margin-right: 8px;"></i> 
    <b>Email:</b> GlamTrack@gmail.com
  </p>

  <p><i class="fas fa-map-marker-alt" style="color: red; margin-right: 8px;"></i> 
    <b>Address:</b> Karachi, Pakistan
  </p>

  <p><i class="fas fa-clock" style="color: orange; margin-right: 8px;"></i> 
    <b>Timing:</b> 10 AM - 02 AM
  </p>

  <p><i class="fas fa-cog" style="color: purple; margin-right: 8px;"></i> 
    <b>Days:</b> Mon - Sun
  </p>
</div>

<!-- Right Side -->
<div class="right">
    <h2>Contact Us</h2>

    <!-- Success Message -->
    <?php if($success_msg != ""): ?>
      <div class="success-msg" id="successMsg"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <input type="text" name="phone" placeholder="Your Phone" required>
      <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
</div>
</div>

<script>
  // Show success message and auto hide
  window.onload = function(){
    const msg = document.getElementById('successMsg');
    if(msg){
      msg.style.display = 'block';
      setTimeout(() => { msg.style.display = 'none'; }, 4000); // Hide after 4 seconds
    }
  }
</script>

</body>
</html>
<?php include 'footer.html'; ?>
