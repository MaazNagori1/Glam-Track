<?php include 'navbar.html'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GlamTrack - About</title>
<style>
/* ===== General ===== */
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{overflow-x:hidden;background:#fff;color:#333;position:relative;}

/* ===== Particle Background ===== */
#particles-js{position:fixed;top:0;left:0;width:100%;height:100%;z-index:-1;}

/* ===== Animations ===== */
@keyframes glowText {
  0%,100%{text-shadow:0 0 15px orange,0 0 30px #ff9800;}
  50%{text-shadow:0 0 25px #ffb74d,0 0 45px orange;}
}
@keyframes growLine {from{width:40px;} to{width:100px;}}
@keyframes fadeInUp {from{opacity:0;transform:translateY(50px);} to{opacity:1;transform:translateY(0);}}
@keyframes bounce {0%,100%{transform:translateY(0);}50%{transform:translateY(-15px);}}
@keyframes float {0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);}}
@keyframes rotateGlow {0%{transform:rotate(-2deg);}50%{transform:rotate(2deg);}100%{transform:rotate(-2deg);}}
@keyframes shadowPulse {0%{box-shadow:0 0 15px rgba(255,165,0,0.3);}50%{box-shadow:0 0 40px rgba(255,165,0,0.5);}100%{box-shadow:0 0 15px rgba(255,165,0,0.3);}}

/* ===== About Section ===== */
.about-section{padding:80px 20px;}
.about-content{display:flex;flex-wrap:wrap;gap:40px;align-items:center;justify-content:center;opacity:0;transform:translateY(50px);transition:all 1s ease;}
.about-content.show{opacity:1;transform:translateY(0);animation:bounce 1s;}
.about-image{perspective:1200px;}
.about-image img{
  width:500px;max-width:100%;border-radius:20px;box-shadow:0 10px 25px rgba(0,0,0,0.15);
  transition:transform 0.6s ease,box-shadow 0.6s ease,filter 0.6s ease;
}
.about-image img:hover{
  transform: scale(1.12) rotateY(10deg) rotateX(5deg);
  box-shadow:0 20px 50px rgba(255,165,0,0.4);
  animation: float 3s infinite;
  filter:brightness(1.2);
}
.about-text{max-width:600px;}
.about-text h2{
  font-size:44px;color:orange;margin-bottom:20px;position:relative;
  animation:glowText 2s infinite alternate,rotateGlow 3s infinite alternate;
}
.about-text h2::after{
  content:"";position:absolute;width:60px;height:4px;background:orange;left:0;bottom:-10px;border-radius:2px;
  animation:growLine 2s infinite alternate,shadowPulse 2s infinite alternate;
}
.about-text p{font-size:16px;line-height:1.6;margin-bottom:15px;opacity:0;transform:translateY(30px);transition:1s ease;}
.about-text p.show{opacity:1;transform:translateY(0);}

/* ===== Mission & Vision ===== */
.mission-vision{display:flex;flex-wrap:wrap;justify-content:center;gap:50px;margin-top:50px;}
.mission,.vision{
  max-width:400px;background:#fff;padding:30px 25px;border-radius:20px;
  box-shadow:0 10px 25px rgba(0,0,0,0.1);text-align:center;
  transition:transform 0.6s ease,box-shadow 0.6s ease,opacity 1s ease;
  opacity:0;transform:translateY(50px);
}
.mission:hover,.vision:hover{
  transform:translateY(-15px) scale(1.08);
  box-shadow:0 25px 60px rgba(255,165,0,0.35);
  animation:float 3s infinite;
}
.mission.show,.vision.show{opacity:1;transform:translateY(0);animation:bounce 1s;}
.mission h2,.vision h2{color:orange;margin-bottom:15px;animation:glowText 2s infinite alternate,rotateGlow 2s infinite alternate;}
.mission p,.vision p{line-height:1.5;}

/* ===== Extra Animations ===== */
.about-text p:nth-child(2){animation:fadeInUp 2s ease forwards;animation-delay:0.3s;}
.mission p,.vision p{animation:fadeInUp 1.5s ease forwards;}
.about-image img{animation:float 4s ease-in-out infinite;}

/* ===== Responsive ===== */
@media(max-width:900px){
  .about-content{flex-direction:column;text-align:center;}
  .about-text,.about-image{max-width:100%;}
  .mission-vision{flex-direction:column;gap:30px;}
}
</style>
</head>
<body>

<!-- ===== Particles Background ===== -->
<div id="particles-js"></div>

<!-- ===== About Section ===== -->
<section class="about-section">
  <div class="container">
    <div class="about-content">
      <div class="about-image">
        <img src="assets/images/about.jpg" alt="Salon Image">
      </div>
      <div class="about-text">
        <h2>About GlamTrack</h2>
        <p>Welcome to GlamTrack! We provide exceptional haircuts, beard styling, facials, massage, hair color, and spa services. Every client receives a personalized, high-quality grooming experience.</p>
        <p>We are committed to using top-quality products and the latest techniques so you leave our salon looking and feeling your best.</p>
      </div>
    </div>

    <div class="mission-vision">
      <div class="mission">
        <h2>Our Mission</h2>
        <p>To provide exceptional grooming services using top-quality products and professional expertise, ensuring every client feels confident and revitalized.</p>
      </div>
      <div class="vision">
        <h2>Our Vision</h2>
        <p>To be the leading salon in providing innovative, luxurious, and personalized grooming experiences while maintaining a sustainable and professional environment.</p>
      </div>
    </div>
  </div>
</section>

<?php include 'footer.html'; ?>

<!-- ===== JS Animations & Particles ===== -->
<script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
<script>
// Scroll Animations
function scrollAnimations(){
  const content=document.querySelector('.about-content');
  const paragraphs=document.querySelectorAll('.about-text p');
  const mission=document.querySelector('.mission');
  const vision=document.querySelector('.vision');
  const windowHeight=window.innerHeight;

  if(content.getBoundingClientRect().top<windowHeight-100){
    content.classList.add('show');
    paragraphs.forEach((p,i)=>{setTimeout(()=>{p.classList.add('show');},i*400);});
  }
  if(mission.getBoundingClientRect().top<windowHeight-100){mission.classList.add('show');}
  if(vision.getBoundingClientRect().top<windowHeight-100){vision.classList.add('show');}
}
window.addEventListener('scroll',scrollAnimations);
window.addEventListener('load',scrollAnimations);

// ===== Particles Config =====
particlesJS("particles-js",{
  "particles":{
    "number":{"value":120,"density":{"enable":true,"value_area":800}},
    "color":{"value":"#FFA500"},
    "shape":{"type":"circle"},
    "opacity":{"value":0.7,"random":true},
    "size":{"value":4,"random":true},
    "line_linked":{"enable":true,"distance":180,"color":"#FFA500","opacity":0.4,"width":1},
    "move":{"enable":true,"speed":2.5,"direction":"none","random":true,"straight":false,"out_mode":"out"}
  },
  "interactivity":{
    "detect_on":"canvas",
    "events":{"onhover":{"enable":true,"mode":"repulse"},"onclick":{"enable":true,"mode":"push"}},
    "modes":{"repulse":{"distance":120},"push":{"particles_nb":5}}
  },
  "retina_detect":true
});
</script>
</body>
</html>