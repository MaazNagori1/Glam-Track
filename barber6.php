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
  <img src="assets/images/barber6.jpg" alt="Barber 6" class="barber-img">

  <!-- Barber Name -->
  <div class="barber-name">Omar Qureshi</div>

  <!-- Barber Details -->
  <div class="barber-details">
    <h3>Body Massage Specialist</h3>
    <p>With over 12 years of professional experience, Omar Qureshi is a highly skilled body massage expert who provides complete relaxation and stress relief through advanced massage techniques.</p>

    <h3>Specialties</h3>
    <p>- Full Body Massage</p>
    <p>- Deep Tissue Massage</p>
    <p>- Relaxation Therapy</p>
    <p>- Stress Relief Massage</p>
    <p>- Head, Neck & Shoulder Massage</p>
    <p>- Foot & Reflexology Massage</p>
    <p>- Aromatherapy Massage</p>

    <h3>About</h3>
    <p>Omar Qureshi focuses on personalized body massage therapies designed to rejuvenate the body and mind. His clients trust his expertise for ultimate comfort, healing, and relaxation.</p>

    <a href="appointment.php" class="book-btn">Book Appointment</a>
  </div>
</section>

<?php include 'footer.html'; ?>
</body>
</html>
