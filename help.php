<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'] ?? "Anonymous";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Help | UNSAID</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
  background:#070710;
  font-family:'Orbitron','Roboto',sans-serif;
  color:#e6e6ff;
  overflow-x:hidden;
  position:relative;
}

/* ===== BACKGROUND IMAGE + OVERLAY ===== */
body::before{
  content:'';
  position:fixed;
  inset:0;
  background-image:url('images/help-bg.jpg');
  background-size:cover;
  background-position:center;
  background-attachment:fixed;
  opacity:0.15;
  z-index:-3;
}

/* ===== PARTICLES ===== */
#particles{position:fixed;inset:0;z-index:-2;}
body::after{
  content:"";
  position:fixed;
  inset:0;
  background:linear-gradient(180deg, rgba(6,6,15,.85) 0%, rgba(10,5,20,.9) 50%, rgba(6,6,15,.85) 100%);
  z-index:-1;
  backdrop-filter:blur(2px);
}

/* ===== NAVBAR ===== */
.nav{
  display:grid;
  grid-template-columns:1fr auto 1fr;
  align-items:center;
  padding:18px 40px;
  background:rgba(12,12,25,.95);
  box-shadow:0 0 25px #ff00ff,0 0 35px #00ffff;
  position:sticky;
  top:0;
  z-index:10;
  backdrop-filter:blur(15px);
  border-bottom:2px solid rgba(255,0,255,.3);
}
.nav-left{
  display:flex;
  flex-direction:column;
}
.logo{
  font-size:1.9rem;
  font-weight:900;
  color:#ff00ff;
  text-shadow:0 0 10px #ff00ff,0 0 25px #00ffff;
  cursor:pointer;
  transition:.3s;
}
.logo:hover{
  text-shadow:0 0 20px #ff00ff,0 0 40px #00ffff;
  transform:scale(1.05);
}
.date{
  font-size:.85rem;
  color:#00ffff;
  opacity:.9;
}
.nav-center{
  display:flex;
  gap:34px;
  justify-content:center;
}
.nav-center a{
  position:relative;
  padding:8px 14px;
  color:#bffcff;
  text-decoration:none;
  font-weight:700;
  transition:.3s;
}
.nav-center a:hover{
  color:#ff00ff;
  text-shadow:0 0 6px #ff00ff,0 0 14px #00ffff;
  transform:translateY(-2px);
}
.nav-center a:hover::after{
  content:"";
  position:absolute;
  left:0;right:0;bottom:-6px;
  height:3px;
  background:linear-gradient(90deg,#ff00ff,#00ffff);
  box-shadow:0 0 12px #ff00ff;
  animation:glow 1.5s ease-in-out infinite;
}
.nav-right{
  display:flex;
  justify-content:flex-end;
}
.digital-clock{
  padding:10px 22px;
  font-weight:900;
  letter-spacing:3px;
  color:#ff00ff;
  border:2px solid #ff00ff;
  border-radius:8px;
  background:linear-gradient(180deg,#0c0c1f,#05050c);
  box-shadow:0 0 20px #ff00ff,inset 0 0 15px #00ffff;
  text-shadow:0 0 12px #ff00ff;
  animation:pulse 2s ease-in-out infinite;
}

/* ===== WRAPPER ===== */
.wrapper{
  padding:70px 20px;
  display:flex;
  justify-content:center;
}

/* ===== HELP CARD ===== */
.help-card{
  width:1100px;
  max-width:96vw;
  background:rgba(20,20,35,.90);
  border-radius:35px;
  padding:60px;
  box-shadow:0 0 60px rgba(255,0,255,.6),0 0 100px rgba(0,255,255,.4);
  border:2px solid rgba(255,0,255,.3);
  position:relative;
  overflow:hidden;
  animation:fadeInUp 0.8s ease;
}

.help-card::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,0,255,.08), transparent);
  transform:rotate(45deg);
  animation:shimmer 4s ease-in-out infinite;
}

/* ===== HEADER ===== */
.help-header{
  text-align:center;
  margin-bottom:50px;
  position:relative;
  z-index:1;
}

.help-header h1{
  font-size:3rem;
  color:#ff00ff;
  text-shadow:0 0 20px #ff00ff,0 0 40px #00ffff;
  margin-bottom:15px;
  animation:glow 2s ease-in-out infinite;
}

.help-header p.subtitle{
  font-size:1.15rem;
  color:#bffcff;
  opacity:.9;
}

/* ===== SECTION ===== */
.section{
  margin-bottom:45px;
  position:relative;
  z-index:1;
  padding:30px;
  background:rgba(5,5,12,.6);
  border-radius:25px;
  border:2px solid rgba(0,255,255,.2);
  transition:.4s;
}

.section:hover{
  transform:translateY(-5px);
  box-shadow:0 0 35px rgba(0,255,255,.4);
  border-color:#00ffff;
}

.section h3{
  font-size:1.8rem;
  color:#00ffff;
  text-shadow:0 0 12px #00ffff;
  margin-bottom:18px;
  display:flex;
  align-items:center;
  gap:12px;
}

.section p{
  line-height:1.9;
  font-size:1.1rem;
  color:#dcdcff;
  opacity:.95;
}

.section p b{
  color:#ff00ff;
  text-shadow:0 0 8px #ff00ff;
}

/* ===== FAQ SECTION ===== */
.faq-container{
  margin-top:25px;
  display:grid;
  gap:20px;
}

.faq{
  background:rgba(5,5,12,.8);
  padding:25px;
  border-radius:22px;
  border:2px solid rgba(255,0,255,.2);
  transition:.3s;
  cursor:pointer;
  position:relative;
  overflow:hidden;
}

.faq::before{
  content:'';
  position:absolute;
  top:50%;
  left:50%;
  width:0;
  height:0;
  background:radial-gradient(circle, rgba(255,0,255,.2), transparent);
  transform:translate(-50%,-50%);
  transition:.5s;
  border-radius:50%;
}

.faq:hover::before{
  width:300px;
  height:300px;
}

.faq:hover{
  transform:translateX(8px);
  box-shadow:0 0 30px rgba(255,0,255,.5);
  border-color:#ff00ff;
}

.faq h4{
  font-size:1.3rem;
  color:#00ffff;
  text-shadow:0 0 10px #00ffff;
  margin-bottom:10px;
  position:relative;
  z-index:1;
  display:flex;
  align-items:center;
  gap:10px;
}

.faq h4::before{
  content:'Q:';
  display:inline-block;
  padding:4px 12px;
  background:linear-gradient(90deg,#ff00ff,#00ffff);
  border-radius:8px;
  color:#000;
  font-size:.9rem;
  font-weight:900;
}

.faq p{
  font-size:1.05rem;
  color:#dcdcff;
  opacity:.9;
  position:relative;
  z-index:1;
  padding-left:40px;
}

/* ===== QUICK LINKS ===== */
.quick-links{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:20px;
  margin-top:40px;
  position:relative;
  z-index:1;
}

.quick-link{
  padding:20px;
  background:rgba(255,0,255,.1);
  border:2px solid rgba(255,0,255,.3);
  border-radius:20px;
  text-align:center;
  transition:.3s;
  cursor:pointer;
  text-decoration:none;
  color:#00ffff;
}

.quick-link:hover{
  transform:translateY(-5px) scale(1.05);
  box-shadow:0 0 30px #ff00ff;
  border-color:#ff00ff;
  background:rgba(255,0,255,.2);
}

.quick-link-icon{
  font-size:2.5rem;
  display:block;
  margin-bottom:10px;
  filter:drop-shadow(0 0 10px #00ffff);
}

.quick-link-text{
  font-weight:700;
  font-size:1.1rem;
}

/* ===== CONTACT SECTION ===== */
.contact-section{
  margin-top:50px;
  padding:35px;
  background:linear-gradient(135deg, rgba(255,0,255,.15) 0%, rgba(0,255,255,.08) 100%);
  border-radius:30px;
  border:2px solid rgba(255,0,255,.3);
  position:relative;
  z-index:1;
  overflow:hidden;
}

.contact-section::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,0,255,.08), transparent);
  transform:rotate(45deg);
  animation:shimmer 4s ease-in-out infinite;
}

.contact-section h3{
  font-size:1.8rem;
  color:#ff00ff;
  text-shadow:0 0 12px #ff00ff;
  margin-bottom:25px;
  text-align:center;
  position:relative;
  z-index:1;
}

.contact-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:25px;
  margin-bottom:30px;
  position:relative;
  z-index:1;
}

.contact-card{
  background:rgba(5,5,12,.85);
  padding:25px;
  border-radius:20px;
  border:2px solid rgba(0,255,255,.3);
  text-align:center;
  transition:.3s;
}

.contact-card:hover{
  transform:translateY(-8px);
  box-shadow:0 0 35px rgba(0,255,255,.5);
  border-color:#00ffff;
}

.contact-icon{
  font-size:2.8rem;
  margin-bottom:15px;
  display:block;
  filter:drop-shadow(0 0 12px #00ffff);
}

.contact-label{
  font-size:1.1rem;
  color:#00ffff;
  font-weight:900;
  margin-bottom:12px;
  text-shadow:0 0 8px #00ffff;
}

.contact-value{
  font-size:1rem;
  color:#dcdcff;
  margin-bottom:15px;
}

.whatsapp-btn{
  display:inline-block;
  padding:12px 24px;
  background:linear-gradient(90deg, #25D366, #0CB840);
  color:#fff;
  text-decoration:none;
  border-radius:15px;
  font-weight:900;
  transition:.3s;
  box-shadow:0 0 20px rgba(37, 211, 102, 0.5);
}

.whatsapp-btn:hover{
  transform:translateY(-3px) scale(1.05);
  box-shadow:0 0 30px rgba(37, 211, 102, 0.8);
}

/* ===== LOCATION SECTION ===== */
.location-section{
  margin-top:30px;
  padding:35px;
  background:rgba(5,5,12,.85);
  border-radius:30px;
  border:2px solid rgba(0,255,255,.3);
  position:relative;
  z-index:1;
}

.location-section h3{
  font-size:1.6rem;
  color:#00ffff;
  text-shadow:0 0 10px #00ffff;
  margin-bottom:20px;
  text-align:center;
}

.location-content{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:25px;
  align-items:center;
}

.location-info{
  color:#dcdcff;
}

.location-info h4{
  color:#ff00ff;
  text-shadow:0 0 8px #ff00ff;
  margin-bottom:12px;
  font-size:1.2rem;
}

.location-info p{
  line-height:1.8;
  margin-bottom:10px;
  font-size:1.05rem;
}

.location-info a{
  color:#00ffff;
  text-decoration:none;
  font-weight:700;
  transition:.3s;
}

.location-info a:hover{
  color:#ff00ff;
  text-shadow:0 0 8px #ff00ff;
}

.map-container{
  border-radius:20px;
  overflow:hidden;
  border:2px solid rgba(255,0,255,.3);
  box-shadow:0 0 20px rgba(255,0,255,.3);
}

.map-container iframe{
  width:100%;
  height:300px;
  border:none;
}

/* ===== FOOTER ===== */
.footer-section{
  margin-top:50px;
  padding:40px;
  background:rgba(5,5,12,.95);
  border-radius:30px;
  border:2px solid rgba(255,0,255,.2);
  text-align:center;
  position:relative;
  z-index:1;
}

.footer-section h4{
  font-size:1.5rem;
  color:#ff00ff;
  text-shadow:0 0 10px #ff00ff;
  margin-bottom:15px;
}

.copyright{
  font-size:1.1rem;
  color:#bffcff;
  line-height:1.8;
  margin-bottom:15px;
}

.copyright strong{
  color:#00ffff;
  text-shadow:0 0 8px #00ffff;
}

.footer-year{
  font-size:0.95rem;
  color:#888;
  margin-top:15px;
  padding-top:15px;
  border-top:1px solid rgba(255,0,255,.2);
}

/* ===== OWNER IMAGE ===== */
.owner-img{
  width:100%;
  max-width:220px;
  border-radius:20px;
  cursor:pointer;
  border:2px solid rgba(255,0,255,.4);
  box-shadow:0 0 20px rgba(255,0,255,.5);
  transition:.3s;
}

.owner-img:hover{
  transform:scale(1.05);
  box-shadow:0 0 35px rgba(255,0,255,.8);
}

/* ===== IMAGE MODAL ===== */
.image-modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.85);
  display:flex;
  align-items:center;
  justify-content:center;
  z-index:9999;
  animation:fadeInUp .4s ease;
}

.image-modal img{
  max-width:90%;
  max-height:90%;
  border-radius:25px;
  border:3px solid #ff00ff;
  box-shadow:0 0 60px #ff00ff,0 0 100px #00ffff;
}


/* ===== ANIMATIONS ===== */
@keyframes fadeInUp{
  from{opacity:0;transform:translateY(40px);}
  to{opacity:1;transform:translateY(0);}
}

@keyframes shimmer{
  0%{transform:rotate(45deg) translate(-100%,-100%);}
  100%{transform:rotate(45deg) translate(100%,100%);}
}

@keyframes glow{
  0%,100%{text-shadow:0 0 20px #ff00ff,0 0 40px #00ffff;}
  50%{text-shadow:0 0 30px #ff00ff,0 0 60px #00ffff;}
}

@keyframes pulse{
  0%,100%{box-shadow:0 0 20px #ff00ff,inset 0 0 15px #00ffff;}
  50%{box-shadow:0 0 30px #ff00ff,inset 0 0 25px #00ffff;}
}

/* ===== MOBILE ===== */
@media(max-width:900px){
  .nav{grid-template-columns:1fr;text-align:center;gap:15px;}
  .nav-right{justify-content:center;}
  .help-card{padding:40px 30px;}
  .help-header h1{font-size:2.2rem;}
  .section{padding:20px;}
  .section h3{font-size:1.5rem;}
  .quick-links{grid-template-columns:1fr;}
  .location-content{grid-template-columns:1fr;}
  .map-container iframe{height:250px;}
}

/* Add stagger animation */
.section:nth-child(1){animation:fadeInUp 0.6s ease;}
.section:nth-child(2){animation:fadeInUp 0.7s ease;}
.section:nth-child(3){animation:fadeInUp 0.8s ease;}
.section:nth-child(4){animation:fadeInUp 0.9s ease;}
</style>
</head>

<body>

<canvas id="particles"></canvas>

<!-- NAVBAR -->
<div class="nav">
  <div class="nav-left">
    <div class="logo" onclick="window.location.href='home.php'">UNSAID</div>
    <div class="date" id="date"></div>
  </div>

  <div class="nav-center">
    <a href="home.php">Home</a>
    <a href="index.php#feed">Feed</a>
    <a href="submit.php">Submit</a>
    <a href="profile.php">Profile</a>
    <a href="achievement.php">Achievement</a>
    <a href="help.php">Help</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="nav-right">
    <div class="digital-clock" id="clock">00:00:00</div>
  </div>
</div>

<!-- CONTENT -->
<div class="wrapper">
<div class="help-card">

<!-- HEADER -->
<div class="help-header">
  <h1>❓ Help Center</h1>
  <p class="subtitle">Everything you need to know about UNSAID</p>
</div>

<!-- SECTIONS -->
<div class="section">
  <h3>🧠 What is UNSAID?</h3>
  <p>
    UNSAID is a safe, anonymous space designed for you to express thoughts, feelings, and confessions that are hard to say out loud. Whether it's love, sadness, regret, or joy—every word you share here is a step toward healing. Your confessions help you release emotions, build your journey through achievements, and earn XP as you grow in the UNSAID universe.
  </p>
</div>

<div class="section">
  <h3>✍️ How to submit a confession?</h3>
  <p>
    It's simple! Click on the <b>Submit</b> page in the navbar above. Write your confession (up to 1000 characters), choose a category that fits your emotion (Love, Sadness, Regret, etc.), and hit the submit button. Your confession will be reviewed and then appear in the community feed for others to read anonymously. Every submission earns you 10 XP!
  </p>
</div>

<div class="section">
  <h3>🏆 Achievements & XP System</h3>
  <p>
    Every confession you submit earns you <b>10 XP</b>. As you accumulate XP, you'll unlock ranks and achievements! Start as a "First Whisper" and work your way up to "Neon Legend" by sharing 100+ confessions. Check your <b>Profile</b> and <b>Achievement</b> pages to track your progress, see which badges you've unlocked, and discover what's next on your journey.
  </p>
</div>

<div class="section">
  <h3>📌 Frequently Asked Questions</h3>

  <div class="faq-container">
    <div class="faq">
      <h4>Is my confession truly anonymous?</h4>
      <p>
        Yes! Your username is never shown to other users in the feed. While admins can see submissions for moderation purposes, your identity remains private to the community.
      </p>
    </div>

    <div class="faq">
      <h4>Can I edit or delete my confession?</h4>
      <p>
        Currently, editing or deleting confessions is not available. Once submitted, confessions are permanent. This feature may be added in future updates based on user feedback.
      </p>
    </div>

    <div class="faq">
      <h4>Why can't I see my achievements unlocking?</h4>
      <p>
        Achievements unlock automatically when you reach the required number of confessions. Make sure to check the Achievement page to see your progress bars. Some achievements may take time to appear—refresh the page if needed!
      </p>
    </div>

    <div class="faq">
      <h4>How long does it take for my confession to appear?</h4>
      <p>
        Confessions are reviewed by admins before appearing in the feed. This typically happens within 24 hours. Check back soon to see your confession live!
      </p>
    </div>

    <div class="faq">
      <h4>What categories can I choose from?</h4>
      <p>
        You can choose from: Love & Heartbreak, Sadness & Grief, Regret & Mistakes, Anger & Frustration, Joy & Happiness, Fear & Anxiety, Hope & Dreams, and Secret Confession.
      </p>
    </div>
  </div>
</div>

<!-- QUICK LINKS -->
<div class="quick-links">
  <a href="submit.php" class="quick-link">
    <span class="quick-link-icon">💌</span>
    <div class="quick-link-text">Submit Now</div>
  </a>
  <a href="profile.php" class="quick-link">
    <span class="quick-link-icon">👤</span>
    <div class="quick-link-text">My Profile</div>
  </a>
  <a href="achievement.php" class="quick-link">
    <span class="quick-link-icon">🏆</span>
    <div class="quick-link-text">Achievements</div>
  </a>
  <a href="index.php" class="quick-link">
    <span class="quick-link-icon">🔥</span>
    <div class="quick-link-text">View Feed</div>
  </a>
</div>

<!-- CONTACT SECTION -->
<div class="contact-section">
  <h3>📞 Contact & Support</h3>
  
  <div class="contact-grid">
    <div class="contact-card">
      <span class="contact-icon">💬</span>
      <div class="contact-label">WhatsApp Support</div>
      <div class="contact-value">Chat with our admin team</div>
      <a href="https://wa.me/60183656528?text=Hello%20UNSAID%20Admin,%20I%20need%20help!" class="whatsapp-btn" target="_blank">
        💬 Message on WhatsApp
      </a>
    </div>

    <div class="contact-card">
      <span class="contact-icon">📱</span>
      <div class="contact-label">Phone Number</div>
      <div class="contact-value">+6018-2342-847</div>
      <a href="tel:+60182342847" class="whatsapp-btn" style="background:linear-gradient(90deg, #ff00ff, #00ffff);box-shadow:0 0 20px rgba(255,0,255,.5);">
        📞 Call Us
      </a>
    </div>

    <div class="contact-card">
      <span class="contact-icon">⏰</span>
      <div class="contact-label">Support Hours</div>
      <div class="contact-value">Mon-Fri: 9AM-6PM<br>Sat: 10AM-4PM</div>
      <div style="color:#00ffff;font-weight:700;margin-top:10px;">Response within 2 hours</div>
    </div>
  </div>
</div>

<!-- SECURITY & OWNER SECTION -->
<div class="section">
  <h3>🔐 Security & Ownership</h3>

  <div class="contact-grid">

    <!-- VIDEO SECURITY CARD -->
<div class="contact-card">
  <span class="contact-icon">🎥</span>
  <div class="contact-label">Security Awareness Video</div>
  <div class="contact-value">
    This video represents our commitment to user safety & moderation.
  </div>

  <div style="
    border-radius:15px;
    overflow:hidden;
    border:2px solid rgba(255,0,255,.3);
    box-shadow:0 0 20px rgba(255,0,255,.4);
  ">
    <video 
      width="100%" 
      height="220"
      controls
      preload="none"
      poster="images/video-cover.jpg">
      
      <source src="video/video.mp4" type="video/mp4">
      Browser anda tidak menyokong video.
    </video>
  </div>
</div>

    <!-- OWNER IMAGE CARD -->
    <div class="contact-card owner-card">
      <span class="contact-icon">👑</span>
      <div class="contact-label">Founder / Owner</div>
      <div class="contact-value">
        Click image to view in full size
      </div>

      <img 
        src="images/owner.help.jpg" 
        alt="Owner Image"
        class="owner-img"
        onclick="openImage(this.src)"
      >
    </div>

  </div>
</div>


<!-- LOCATION SECTION -->
<div class="location-section">
  <h3>📍 Our Location</h3>
  
  <div class="location-content">
    <div class="location-info">
      <h4>UNSAID Headquarters</h4>
      <p>
        <strong>📌 Universiti Teknologi MARA (UiTM)<br>
        Kampus Segamat, Johor<br>
        82500 Segamat, Johor, Malaysia</strong>
      </p>
      <p>
        Built by students with passion at UiTM Segamat, UNSAID is a project dedicated to creating a safe space for people to share their untold stories.
      </p>
      <p>
        <a href="https://www.google.com/maps/search/UiTM+Segamat+Johor" target="_blank">📍 View on Google Maps</a>
      </p>
    </div>

    <div class="map-container">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.7485891337827!2d102.74850731530207!3d2.7269459970778886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cbefd9e59bae4d%3A0x4c6c14e6b8c8e0!2sUniversiti%20Teknologi%20MARA%20(UiTM)%20Segamat!5e0!3m2!1sen!2smy!4v1673000000000" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</div>

<!-- FOOTER SECTION -->
<div class="footer-section">
  <h4>© Copyright & Credits</h4>
  <div class="copyright">
    <strong>UNSAID - A Safe Space for Untold Stories</strong><br>
    Created & Developed at <strong>Universiti Teknologi MARA (UiTM) Segamat</strong><br>
    Designed with ❤️ for the community by dedicated students
  </div>
  <div class="copyright">
    UNSAID • A place for untold stories 🌌<br>
    Your voice matters. Your feelings are valid.
  </div>
  <div class="footer-year">
    © 2024-2025 UNSAID All Rights Reserved | UiTM Segamat Campus
  </div>
</div>

</div>
</div>

<script>
// DATE
function updateDate(){
  const d=new Date();
  const days=["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
  document.getElementById("date").innerText =
    days[d.getDay()]+" • "+d.toLocaleDateString();
}
updateDate();

// CLOCK
function updateClock(){
  const n=new Date();
  document.getElementById("clock").innerText =
    String(n.getHours()).padStart(2,'0')+":"+
    String(n.getMinutes()).padStart(2,'0')+":"+
    String(n.getSeconds()).padStart(2,'0');
}
setInterval(updateClock,1000);
updateClock();

// PARTICLES
const canvas=document.getElementById("particles");
const ctx=canvas.getContext("2d");
canvas.width=innerWidth;
canvas.height=innerHeight;
let particles=[];
for(let i=0;i<100;i++){
  particles.push({
    x:Math.random()*canvas.width,
    y:Math.random()*canvas.height,
    r:Math.random()*2.5+1,
    dx:(Math.random()-.5)*.5,
    dy:(Math.random()-.5)*.5,
    color:Math.random()>.5?'#ff00ff':'#00ffff'
  });
}
function draw(){
  ctx.clearRect(0,0,canvas.width,canvas.height);
  particles.forEach(p=>{
    p.x+=p.dx; p.y+=p.dy;
    if(p.x<0||p.x>canvas.width)p.dx*=-1;
    if(p.y<0||p.y>canvas.height)p.dy*=-1;
    ctx.fillStyle=p.color;
    ctx.globalAlpha=0.6;
    ctx.beginPath();
    ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
    ctx.fill();
  });
  requestAnimationFrame(draw);
}
draw();

window.addEventListener('resize',()=>{
  canvas.width=innerWidth;
  canvas.height=innerHeight;
});
// IMAGE MODAL
function openImage(src){
  const modal=document.createElement("div");
  modal.className="image-modal";
  modal.innerHTML=`<img src="${src}">`;
  modal.onclick=()=>modal.remove();
  document.body.appendChild(modal);
}

</script>


</body>
</html>