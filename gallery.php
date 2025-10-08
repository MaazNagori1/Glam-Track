<?php
include 'navbar.html'
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <br><br><br><br><br>
  <title>Gallery</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f8f8;
      margin: 0;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: orange; /* Heading color */
      margin-bottom: 30px;
    }
    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 50px;
      justify-content: center;
    }
    .card {
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      width: 300px;
      overflow: hidden;
      text-align: center;
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .card h3 {
      color: #f39c12;
      margin: 15px 0 10px 0;
      font-size: 1.2em;
    }
    .card p {
      color: #555;
      padding: 0 15px 15px 15px;
      font-size: 0.95em;
    }
    @media (max-width: 1000px) {
      .card {
        width: 45%;
      }
    }
    @media (max-width: 600px) {
      .card {
        width: 100%;
      }
    }
  </style>
</head>
<body>

<h1>Gallery</h1>

<div class="container">
    <div class="card">
      <img src="assets/images/G1.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G2.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G3.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G4.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G5.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G6.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G7.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G8.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G9.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G10.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G11.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G12.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G13.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G14.jpg">
    </div>

    <div class="card">
      <img src="assets/images/G15.jpg">
    </div>

     <div class="card">
      <img src="assets/images/G16.jpg">
    </div>

     <div class="card">
      <img src="assets/images/G17.jpg">
    </div>

     <div class="card">
      <img src="assets/images/G18.jpg">
    </div>
</div>
<br><br><br><br><br>
</body>
</html>

<?php include 'footer.html'; ?>