<?php include 'navbar.html'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Barber Profile - Glam Track</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f8f8f8;
      color: #333;
    }

    .profile-section {
      text-align: center;
      padding: 100px 20px 50px;
    }

    .profile-section .barber-img {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      object-fit: cover;
      box-shadow: 0px 6px 15px rgba(0,0,0,0.2);
      border: 6px solid #fff;
      background: #fff;
      margin-bottom: 20px;
    }

    .barber-name {
      display: block;
      background: #FFD700;  /* yellow */
      color: #111;
      font-size: 28px;
      font-weight: bold;
      padding: 10px 30px;
      border-radius: 30px;
      margin: 0 auto 25px;
      width: fit-content;
      text-align: center;
    }

    .barber-details {
      max-width: 800px;
      margin: 0 auto;
      text-align: left;
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.1);
    }

    .barber-details h3 {
      color: orange;
      margin-bottom: 15px;
    }

    .barber-details p {
      line-height: 1.8;
      margin-bottom: 12px;
      font-size: 16px;
    }

    .book-btn {
      display: block;
      text-align: center;
      margin: 30px auto 0;
      padding: 12px 25px;
      background: orange;
      color: #fff;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      width: fit-content;
      transition: 0.3s;
    }

    .book-btn:hover {
      background: darkorange;
    }
  </style>
</head>
<body>

<section class="profile-section">
  <!-- Barber Picture -->
  <img src="assets/images/barber2.jpg" alt="Barber 2" class="barber-img">

  <!-- Barber Name -->
  <div class="barber-name">Muhammad Ali</div>

  <!-- Barber Details -->
  <div class="barber-details">
    <h3>Experience in Beard & Shave</h3>
    <p>Over 10 years of experience in beard grooming and shaving styles. Muhammad Ali provides every client with a professional and stylish look.</p>

    <h3>Specialties</h3>
    <p>- Beard Trim</p>
    <p>- Beard Styling</p>
    <p>- Luxury Shave</p>
    <p>- Beard Coloring</p>
    <p>- Beard Spa</p>
    <p>- Beard Oil Treatment</p>
    <p>- Beard Shaping</p>
    <p>- Mustache Trim</p>
    <p>- Beard Grooming Package</p>

    <h3>About</h3>
    <p>Muhammad Ali is a professional beard and shave expert. He performs every style with perfection and follows modern trends. Clients are always satisfied with his detailing and finishing.</p>

    <a href="appointment.php" class="book-btn">Book Appointment</a>
  </div>
</section>

<?php include 'footer.html'; ?>
</body>
</html>
