<?php include 'Navbar.html'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shaheen Salon - Home</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{overflow-x:hidden;}

/* ===== Background ===== */
body {
    background: url('assets/images/slider1.jpg') no-repeat center center fixed;
    background-size: cover;
    min-height: 100vh;
    position: relative;
}

/* ===== Overlay ===== */
.overlay {
    position:absolute;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.55);
    z-index:0;
}

/* ===== Hero Section ===== */
.hero {
    position: relative;
    z-index:1;
    min-height:calc(100vh - 60px);
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    text-align:center;
    color:white;
    padding:0 20px;
    margin-top:60px;
}

.hero h1 {
    font-size:4rem;
    margin-bottom:20px;
    color: orange;
    text-shadow: 0 0 15px rgba(255,165,0,0.8), 0 0 30px rgba(255,165,0,0.6);
    animation: glowText 3s infinite alternate, slideIn 2s ease forwards;
}
.hero p {
    font-size:1.5rem;
    margin-bottom:30px;
    animation: fadeUp 2.5s ease forwards;
    opacity:0;
}

/* ===== Headings ===== */
.services h2, .barbers h2 {
    color: orange;
    text-align: center;
    font-size: 2.8rem;
    margin-bottom: 50px;
    position: relative;
    text-transform: uppercase;
    letter-spacing: 2px;
}
.services h2::after, .barbers h2::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 4px;
    background: orange;
    left: 50%;
    transform: translateX(-50%);
    bottom: -10px;
    border-radius: 2px;
}

/* ===== Cards Grid ===== */
.service-cards, .barber-cards {
    display:grid;
    grid-template-columns: repeat(3, 1fr);
    gap:30px;
    padding: 0 40px;
}

.card {
    background:white;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    padding:30px 20px;
    transition:0.4s ease;
    position: relative;
    overflow: hidden;
    opacity:0;
    transform:translateY(50px);
    text-align:center;
}

.card:hover {
    transform:translateY(-15px) scale(1.08);
    box-shadow:0 20px 50px rgba(255,165,0,0.7);
    background: linear-gradient(145deg, #fff, #fdf2e9);
}
.card i {
    font-size:50px;
    color:orange;
    margin-bottom:20px;
    transition:0.4s ease;
}
.card:hover i {
    transform: rotate(25deg) scale(1.3);
    color: orangered;
}
.card h3 {
    font-size:1.6rem;
    margin-bottom:15px;
    color:#333;
    font-weight:600;
}
.card p {
    font-size:1rem;
    color:#555;
    line-height:1.6;
}
.card img {
    width:100%; 
    height:200px; 
    object-fit:cover; 
    border-radius:15px; 
    margin-bottom:15px;
    transition: transform 0.6s ease;
}
.card:hover img {transform: scale(1.1);}

/* ===== Learn More Buttons ===== */
.learn-more {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 25px;
    background: linear-gradient(45deg, orange, darkorange);
    color: white;
    font-weight: 600;
    text-decoration: none;
    border-radius: 50px;
    transition: 0.4s ease;
    box-shadow: 0 5px 20px rgba(255,165,0,0.5);
}
.learn-more:hover {
    background: linear-gradient(45deg, darkorange, orangered);
    transform: scale(1.2) rotate(-3deg);
    box-shadow: 0 8px 25px rgba(255,69,0,0.6);
}

/* ===== Animations ===== */
@keyframes slideIn {from{opacity:0;transform:translateY(50px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeUp {to{opacity:1;transform:translateY(0);}}
@keyframes glowText {from{text-shadow:0 0 15px orange;}to{text-shadow:0 0 40px gold,0 0 70px orangered;}}

/* ===== Responsive ===== */
@media(max-width:1024px){
    .service-cards,.barber-cards{grid-template-columns: repeat(2,1fr);}
    .hero h1{font-size:3rem;}
    .hero p{font-size:1.3rem;}
}
@media(max-width:768px){
    .service-cards,.barber-cards{grid-template-columns:1fr;}
    .hero h1{font-size:2.5rem;}
    .hero p{font-size:1.1rem;}
    .card{padding:20px;}
}
@media(max-width:480px){
    .hero h1{font-size:2rem;}
    .hero p{font-size:1rem;}
    .service-cards,.barber-cards{gap:20px;padding:0 15px;}
    .learn-more{padding:8px 20px;font-size:0.9rem;}
}
</style>
</head>
<body>
<div class="overlay"></div>

<!-- ===== Hero Section ===== -->
<section class="hero" id="hero">
    <h1>Welcome to GlamTrack Salon</h1>
    <p>Book your premium appointment and enjoy the best grooming experience!</p>
</section>

<!-- ===== Services Section ===== -->
<section class="services" id="services">
    <h2>Our Services</h2>
    <div class="service-cards">
        <div class="card">
            <i class="fas fa-cut"></i>
            <h3>Haircut</h3>
            <p>Classic Haircut, Fade Cut, Trim, Layered Cut, Buzz Cut & more..</p>
            <a href="haircut.php#haircut" class="learn-more">Learn More</a>
        </div>
        <div class="card">
            <i class="fas fa-beard"></i>
            <h3>Beard Grooming</h3>
            <p>Beard Trim, Styling, Luxury Shave, Coloring, Spa & Grooming Packages.</p>
            <a href="beard.php#beard" class="learn-more">Learn More</a>
        </div>
        <div class="card">
            <i class="fas fa-spa"></i>
            <h3>Skin Care</h3>
            <p>Facial, Acne, Whitening, Gold Skin Care, Hydra Facial & Deep Clean.</p>
            <a href="skincare.php#skin" class="learn-more">Learn More</a>
        </div>
        <div class="card">
            <i class="fas fa-person-booth"></i>
            <h3>Body Massage</h3>
            <p>Swedish, Deep Tissue, Aromatherapy, Hot Stone, Sports, Thai & Full Body Relax.</p>
            <a href="massage.php#massage" class="learn-more">Learn More</a>
        </div>
        <div class="card">
            <i class="fas fa-palette"></i>
            <h3>Hair Coloring</h3>
            <p>Balayage, Gloss, Pastel Shades, Highlighting, Fashion Color & Ombre.</p>
            <a href="haircolor.php#coloring" class="learn-more">Learn More</a>
        </div>
        <div class="card">
            <i class="fas fa-water"></i>
            <h3>Hair Treatment</h3>
            <p>Keratin, Protein, Hair Spa, Hot Oil Massage, Anti-Dandruff & Moisture Lock.</p>
            <a href="hairtreatment.php#treatment" class="learn-more">Learn More</a>
        </div>
    </div>
</section>

<!-- ===== Barbers Section ===== -->
<section class="barbers" id="barbers" style="margin-top:80px;">
    <h2>Meet Special Barbers</h2>
    <div class="barber-cards">
        <div class="card"><h3>Ahmed Khan</h3><p>Haircuts Specialist.</p><a href="barber1.php" class="learn-more">Learn More</a></div>
        <div class="card"><h3>Muhammad Ali</h3><p>Specialist in beard trims & shaves.</p><a href="barber2.php" class="learn-more">Learn More</a></div>
        <div class="card"><h3>Usman Sheikh</h3><p>Hair Coloring Specialist.</p><a href="barber3.php" class="learn-more">Learn More</a></div>
        <div class="card"><h3>Hamza Farooq</h3><p>Skin Care Specialist.</p><a href="barber4.php" class="learn-more">Learn More</a></div>
        <div class="card"><h3>Bilal Ahmad</h3><p>Master in hair treatments & spa services.</p><a href="barber5.php" class="learn-more">Learn More</a></div>
        <div class="card"><h3>Omar Qureshi</h3><p>Body Massage Expert (12 Years Experience).</p><a href="barber6.php" class="learn-more">Learn More</a></div>
    </div>
</section>

<!-- ===== Scroll Animation ===== -->
<script>
const cards = document.querySelectorAll('.card');
window.addEventListener('scroll', () => {
    cards.forEach(card => {
        const top = card.getBoundingClientRect().top;
        const windowHeight = window.innerHeight;
        if(top < windowHeight - 100){
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
            card.style.transition = 'all 1s ease';
        }
    });
});
</script>

<br><br><br>
<?php include 'footer.html'; ?>
</body>
</html>