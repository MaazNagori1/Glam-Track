<?php
// offers.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Men's Salon - Offers</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: #f9f9f9;
    }

    /* Navbar */
    nav {
      width: 100%;
      position: fixed;
      top: 0;
      left: 0px;
      background: transparent;
      padding: 15px 50px;
      display: flex;
      justify-content: flex-end;
      z-index: 1000;
    }

    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      gap: 30px;
      padding-right: 80px;
    }

    nav ul li a {
      position: relative;
      text-decoration: none;
      color: orange;
      font-size: 18px;
      font-weight: bold;
      transition: color 0.3s ease;
    }

    nav ul li a:hover {
      color: darkorange;
    }

    nav ul li a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -5px;
      width: 0;
      height: 2px;
      background-color: darkorange;
      transition: width 0.3s ease;
    }

    nav ul li a:hover::after {
      width: 100%;
    }

    nav ul li a.active {
      color: darkorange;
    }
    nav ul li a.active::after {
      width: 100%;
    }

    /* Offers Section */
    .offers-section {
      padding: 120px 20px 50px;
      text-align: center;
    }

    .offers-section h1 {
      font-size: 36px;
      margin-bottom: 40px;
      color: orange;
    }

    .offers-container {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      justify-content: center;
    }

    .offer-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .offer-card:hover {
      transform: translateY(-8px);
      box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.15);
    }

    .offer-card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 15px;
    }

    .offer-card h2 {
      font-size: 22px;
      margin: 10px 0;
      color: #333;
    }

    .price {
      font-size: 18px;
      margin: 10px 0;
      color: #555;
    }

    .price del {
      color: red;
      margin-right: 10px;
    }

    .price span {
      font-weight: bold;
      color: green;
    }

    .off {
      color: orange;
      font-weight: bold;
    }

    .book-btn {
      display: inline-block;
      margin-top: auto;
      padding: 10px 20px;
      background: orange;
      color: #fff;
      font-size: 16px;
      border-radius: 8px;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .book-btn:hover {
      background: darkorange;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav>
    <ul>
      <li><a href="home.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="offers.php" class="active">Offers</a></li>
      <li><a href="gallery.php">Gallery</a></li>
      <li><a href="appointment.php">Appointment</a></li>
      <li><a href="contact.php">Contact Us</a></li>
    </ul>
  </nav>

  <!-- Offers Section -->
  <section class="offers-section">
    <h1>Our Special Offers</h1>
    <div class="offers-container">

      <div class="offer-card">
        <img src="assets/images/Pompadour.jpg" alt="Haircut">
        <h2>Pompadour Haircut</h2>
        <p class="price"><del>PKR 1000</del> PKR 700 <br><span class="off">30% OFF</span></p>
        <a href="appointment.php" class="book-btn">Book Now</a>
      </div>

      <div class="offer-card">
        <img src="assets/images/Beard Spa.jpg" alt="Beard Styling">
        <h2>Beard Spa</h2>
        <p class="price"><del>PKR 500</del> PKR 400 <br><span class="off">20% OFF</span></p>
        <a href="appointment.php" class="book-btn">Book Now</a>
      </div>

      <div class="offer-card">
        <img src="assets/images/Whitening.jpg" alt="Whitening Facial">
        <h2>Whitening Facial</h2>
        <p class="price"><del>PKR 1500</del> PKR 1400 <br><span class="off">30% OFF</span></p>
        <a href="appointment.php" class="book-btn">Book Now</a>
      </div>

      <div class="offer-card">
        <img src="assets/images/Full Body Relax.jpg" alt="Massage">
        <h2>Full Body Relax Massage</h2>
        <p class="price"><del>PKR 15000</del> PKR 10800 <br><span class="off">28% OFF</span></p>
        <a href="appointment.php" class="book-btn">Book Now</a>
      </div>

      <div class="offer-card">
        <img src="assets/images/Ombre.jpg" alt="Hair Color">
        <h2>Ombre Hair Color</h2>
        <p class="price"><del>PKR 1600</del> PKR 1120 <br><span class="off">30% OFF</span></p>
        <a href="appointment.php" class="book-btn">Book Now</a>
      </div>

      <div class="offer-card">
        <img src="assets/images/Hair Spa.jpg" alt="Manicure">
        <h2>Hair Spa</h2>
        <p class="price"><del>PKR 1200</del> PKR 1775 <br><span class="off">29% OFF</span></p>
        <a href="appointment.php" class="book-btn">Book Now</a>
      </div>

    </div>
  </section>
</body>
</html>
