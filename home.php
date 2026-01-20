<?php
session_start();
include "db.php";
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? "Soul";

/* ===== CONFESSION COUNT ===== */
$q = mysqli_query($conn,"SELECT COUNT(*) AS total FROM confessions WHERE user_id='$user_id'");
$data = mysqli_fetch_assoc($q);
$total = $data['total'];

/* ===== TODAY'S CONFESSIONS ===== */
$today_q = mysqli_query($conn,"SELECT COUNT(*) AS today FROM confessions WHERE user_id='$user_id' AND DATE(created_at) = CURDATE()");
$today_data = mysqli_fetch_assoc($today_q);
$today_count = $today_data['today'];

/* ===== STREAK CALCULATION ===== */
$streak = 1;

/* ===== USER RANK + XP ===== */
if($total >= 30){
  $rank = "ECHO LEGEND";
  $rankColor = "linear-gradient(90deg,#ffd700,#ff00ff)";
  $rankIcon = "👑";
  $nextXP = 50;
}elseif($total >= 15){
  $rank = "VOID WALKER";
  $rankColor = "linear-gradient(90deg,#7f00ff,#00ffff)";
  $rankIcon = "🌌";
  $nextXP = 30;
}elseif($total >= 5){
  $rank = "NEON SOUL";
  $rankColor = "linear-gradient(90deg,#ff00ff,#00ffff)";
  $rankIcon = "⚡";
  $nextXP = 15;
}else{
  $rank = "SILENT SOUL";
  $rankColor = "linear-gradient(90deg,#444,#888)";
  $rankIcon = "🌙";
  $nextXP = 5;
}

$xpPercent = min(100, ($total / $nextXP) * 100);

/* ===== DAILY QUOTE ===== */
$quotes = [
  "Some words are meant to stay anonymous.",
  "Silence also has a voice.",
  "Unsaid words still matter.",
  "Your feelings are valid here.",
  "Every confession is a step towards healing.",
  "In anonymity, we find our truest voice."
];
$quote = $quotes[date("z") % count($quotes)];

/* ===== RECENT ACTIVITY ===== */
$recent_q = mysqli_query($conn,"SELECT category, DATE_FORMAT(created_at, '%d %b') as date FROM confessions WHERE user_id='$user_id' ORDER BY created_at DESC LIMIT 3");
$recent = [];
while($row = mysqli_fetch_assoc($recent_q)){
  $recent[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home - UNSAID</title>

<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:'Orbitron','Roboto',sans-serif;
  background:#070710;
  color:#e6e6ff;
  overflow-x:hidden;
  position:relative;
}

body::before{
  content:'';
  position:fixed;
  inset:0;
  background-image:url('images/home-bg.jpg');
  background-size:cover;
  background-position:center;
  background-attachment:fixed;
  opacity:0.15;
  z-index:-3;
}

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
.nav-left{display:flex;flex-direction:column;}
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
.date{font-size:.85rem;color:#00ffff;opacity:.9;}
.nav-center{display:flex;gap:34px;justify-content:center;}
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
}
.nav-right{display:flex;justify-content:flex-end;}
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

/* ===== MAIN CONTAINER ===== */
.main-container{
  max-width:1600px;
  margin:60px auto;
  padding:0 25px;
  display:grid;
  grid-template-columns:280px 1fr 280px;
  gap:30px;
  align-items:start;
}

/* ===== LEFT SECTION ===== */
.left-section{
  display:flex;
  flex-direction:column;
  gap:25px;
  animation:fadeInLeft 0.8s ease;
  position:sticky;
  top:100px;
  height:fit-content;
}

.features-card{
  padding:30px;
  background:rgba(20,20,35,.90);
  border-radius:28px;
  border:2px solid rgba(255,0,255,.3);
  box-shadow:0 0 40px rgba(255,0,255,.4);
  position:relative;
  overflow:hidden;
}

.features-card::before{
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

.features-card h3{
  font-size:1.3rem;
  color:#ff00ff;
  text-shadow:0 0 12px #ff00ff;
  margin-bottom:18px;
  position:relative;
  z-index:1;
}

.news-item{
  padding:18px;
  background:rgba(5,5,12,.7);
  border-radius:15px;
  border:1px solid rgba(0,255,255,.2);
  margin-bottom:12px;
  transition:.3s;
  position:relative;
  z-index:1;
}

.news-item:hover{
  transform:translateX(5px);
  border-color:#00ffff;
  background:rgba(0,255,255,.1);
}

.news-title{color:#00ffff;font-weight:700;font-size:1rem;margin-bottom:6px;}
.news-desc{color:#bffcff;font-size:.85rem;line-height:1.5;}
.news-date{font-size:.75rem;color:#888;margin-top:6px;}

/* ===== CENTER SECTION ===== */
.center-section{display:flex;flex-direction:column;gap:30px;animation:fadeInDown 0.8s ease;}

.card-welcome{
  padding:80px 60px;
  border-radius:35px;
  background:rgba(20,20,35,.90);
  border:2px solid rgba(255,0,255,.3);
  text-align:center;
  box-shadow:0 0 80px rgba(255,0,255,.6),0 0 140px rgba(0,255,255,.4);
  position:relative;
  overflow:visible;
  min-height:550px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

.card-welcome::before{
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

.rank-badge{
  position:absolute;
  top:-40px;
  left:50%;
  transform:translateX(-50%);
  padding:18px 60px;
  background:<?= $rankColor ?>;
  color:#070710;
  font-weight:900;
  letter-spacing:4px;
  border-radius:50px;
  box-shadow:0 0 60px #ff00ff,0 0 100px #00ffff;
  font-size:1.3rem;
  animation:float 3s ease-in-out infinite;
  z-index:100;
  border:3px solid rgba(255,255,255,.2);
}

.welcome-content{position:relative;z-index:1;}
.welcome-title{font-size:3rem;text-shadow:0 0 25px #ff00ff,0 0 50px #00ffff;margin-bottom:15px;animation:glow 2s ease-in-out infinite;}
.username{font-size:3rem;color:#00ffff;text-shadow:0 0 30px #00ffff;font-weight:900;letter-spacing:3px;margin-bottom:35px;}

.xp-wrap{margin:35px auto;max-width:550px;text-align:left;}
.xp-label{font-size:1rem;margin-bottom:10px;color:#bffcff;font-weight:700;display:flex;justify-content:space-between;}
.xp-bar{height:24px;background:rgba(10,10,21,.8);border-radius:25px;overflow:hidden;box-shadow:inset 0 0 15px rgba(0,0,0,.7);border:2px solid rgba(0,255,255,.3);}
.xp-fill{height:100%;width:<?= $xpPercent ?>%;background:<?= $rankColor ?>;box-shadow:0 0 25px #ff00ff;transition:width 1.5s ease;}

.quote{margin-top:30px;font-style:italic;color:#00ffff;opacity:.9;font-size:1.15rem;}

/* ===== QUICK STATS ===== */
.quick-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:30px;position:relative;z-index:1;}
.stat-box{
  padding:25px;
  background:rgba(5,5,12,.8);
  border-radius:22px;
  border:2px solid rgba(0,255,255,.2);
  text-align:center;
  transition:.3s;
}
.stat-box:hover{transform:translateY(-5px);box-shadow:0 0 30px rgba(255,0,255,.5);border-color:#ff00ff;}
.stat-icon{font-size:2.3rem;display:block;margin-bottom:10px;filter:drop-shadow(0 0 10px #00ffff);}
.stat-value{font-size:1.8rem;font-weight:900;color:#00ffff;text-shadow:0 0 12px #00ffff;}
.stat-label{font-size:.8rem;color:#bffcff;margin-top:5px;}

/* ===== NAVIGATION GRID ===== */
.nav-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:30px;position:relative;z-index:1;}
.nav-card{
  padding:25px;
  border-radius:25px;
  background:rgba(20,20,35,.85);
  border:2px solid rgba(255,0,255,.2);
  text-align:center;
  box-shadow:0 0 30px rgba(255,0,255,.3);
  cursor:pointer;
  transition:.4s;
  position:relative;
  overflow:hidden;
}
.nav-card::before{
  content:'';
  position:absolute;
  top:50%;
  left:50%;
  width:0;
  height:0;
  background:radial-gradient(circle, rgba(255,0,255,.3), transparent);
  transform:translate(-50%,-50%);
  transition:.5s;
  border-radius:50%;
}
.nav-card:hover::before{width:250px;height:250px;}
.nav-card:hover{transform:translateY(-8px) scale(1.05);box-shadow:0 0 50px #ff00ff,0 0 75px #00ffff;border-color:#ff00ff;}
.nav-card-icon{font-size:2.2rem;margin-bottom:8px;display:block;filter:drop-shadow(0 0 12px #ff00ff);transition:.3s;position:relative;z-index:1;}
.nav-card:hover .nav-card-icon{transform:scale(1.15);filter:drop-shadow(0 0 20px #00ffff);}
.nav-card-title{font-size:.95rem;font-weight:900;color:#00ffff;text-shadow:0 0 8px #00ffff;position:relative;z-index:1;}

/* ===== RIGHT SIDEBAR ===== */
.right-sidebar{
  display:flex;
  flex-direction:column;
  gap:25px;
  animation:fadeInRight 0.8s ease;
  position:sticky;
  top:100px;
  height:fit-content;
}

.sidebar-card{
  padding:30px;
  background:rgba(20,20,35,.90);
  border-radius:28px;
  border:2px solid rgba(255,0,255,.3);
  box-shadow:0 0 40px rgba(255,0,255,.4);
  position:relative;
  overflow:hidden;
}

.sidebar-card::before{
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

.sidebar-card h3{
  font-size:1.3rem;
  color:#ff00ff;
  text-shadow:0 0 12px #ff00ff;
  margin-bottom:18px;
  position:relative;
  z-index:1;
}

.streak-display{
  text-align:center;
  padding:25px;
  background:rgba(255,0,255,.1);
  border-radius:20px;
  border:2px solid rgba(255,0,255,.3);
  position:relative;
  z-index:1;
}
.streak-number{font-size:3.2rem;font-weight:900;color:#ffd700;text-shadow:0 0 20px #ffd700;margin-bottom:6px;}
.streak-label{font-size:1rem;color:#bffcff;}

.activity-list{display:flex;flex-direction:column;gap:10px;position:relative;z-index:1;}
.activity-item{
  padding:13px;
  background:rgba(5,5,12,.6);
  border-radius:12px;
  border:1px solid rgba(0,255,255,.2);
  display:flex;
  justify-content:space-between;
  align-items:center;
  transition:.3s;
}
.activity-item:hover{transform:translateX(5px);border-color:#00ffff;background:rgba(0,255,255,.1);}
.activity-category{color:#00ffff;font-weight:700;font-size:.95rem;}
.activity-date{font-size:.8rem;color:#888;}

.challenge{
  padding:18px;
  background:linear-gradient(135deg, rgba(255,0,255,.2), rgba(0,255,255,.2));
  border-radius:18px;
  border:2px solid rgba(255,0,255,.4);
  position:relative;
  z-index:1;
}
.challenge-title{font-size:1rem;color:#ffd700;font-weight:900;margin-bottom:8px;}
.challenge-desc{font-size:.85rem;color:#dcdcff;margin-bottom:12px;}
.challenge-btn{padding:10px 20px;background:linear-gradient(90deg,#ff00ff,#00ffff);border:none;border-radius:12px;color:#000;font-weight:900;cursor:pointer;width:100%;transition:.3s;}
.challenge-btn:hover{box-shadow:0 0 25px #ff00ff;transform:scale(1.05);}

/* ===== FOOTER ===== */
.footer-section{
  margin-top:80px;
  padding:40px;
  background:rgba(5,5,12,.95);
  border-radius:30px;
  border:2px solid rgba(255,0,255,.2);
  text-align:center;
  position:relative;
  z-index:1;
}
.footer-section h4{font-size:1.4rem;color:#ff00ff;text-shadow:0 0 10px #ff00ff;margin-bottom:12px;}
.copyright{font-size:1rem;color:#bffcff;line-height:1.8;margin-bottom:10px;}
.copyright strong{color:#00ffff;text-shadow:0 0 8px #00ffff;}
.footer-year{font-size:.9rem;color:#888;margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,0,255,.2);}

/* ===== ANIMATIONS ===== */
@keyframes fadeInDown{from{opacity:0;transform:translateY(-40px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeInLeft{from{opacity:0;transform:translateX(-40px);}to{opacity:1;transform:translateX(0);}}
@keyframes fadeInRight{from{opacity:0;transform:translateX(40px);}to{opacity:1;transform:translateX(0);}}
@keyframes shimmer{0%{transform:rotate(45deg) translate(-100%,-100%);}100%{transform:rotate(45deg) translate(100%,100%);}}
@keyframes float{0%,100%{transform:translateX(-50%) translateY(0);}50%{transform:translateX(-50%) translateY(-10px);}}
@keyframes glow{0%,100%{text-shadow:0 0 25px #ff00ff,0 0 50px #00ffff;}50%{text-shadow:0 0 35px #ff00ff,0 0 70px #00ffff;}}
@keyframes pulse{0%,100%{box-shadow:0 0 20px #ff00ff,inset 0 0 15px #00ffff;}50%{box-shadow:0 0 30px #ff00ff,inset 0 0 25px #00ffff;}}

/* ===== RESPONSIVE ===== */
@media(max-width:1200px){
  .main-container{grid-template-columns:1fr;}
  .left-sidebar, .right-sidebar{position:relative;top:0;}
  .nav-grid{grid-template-columns:repeat(3,1fr);}
}

@media(max-width:900px){
  .nav{grid-template-columns:1fr;text-align:center;gap:15px;}
  .nav-right{justify-content:center;}
  .card-welcome{padding:50px 25px;}
  .welcome-title, .username{font-size:2rem;}
  .quick-stats{grid-template-columns:1fr;}
  .nav-grid{grid-template-columns:repeat(2,1fr);}
}

@media(max-width:600px){
  .nav-grid{grid-template-columns:1fr;}
  .main-container{padding:0 15px 80px;}
}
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

<!-- MAIN CONTAINER -->
<div class="main-container">
  
  <!-- LEFT SIDEBAR -->
  <div class="left-section">
    <div class="features-card">
      <h3>📰 News & Features</h3>
      
      <div class="news-item">
        <div class="news-title">🎉 Achievements Live</div>
        <div class="news-desc">Unlock badges and earn exclusive rewards!</div>
        <div class="news-date">15 Jan 2026</div>
      </div>

      <div class="news-item">
        <div class="news-title">✨ Daily Challenges</div>
        <div class="news-desc">Complete daily quests for bonus XP!</div>
        <div class="news-date">10 Jan 2026</div>
      </div>

      <div class="news-item">
        <div class="news-title">🔥 Streak System</div>
        <div class="news-desc">Post daily for amazing rewards!</div>
        <div class="news-date">5 Jan 2026</div>
      </div>
    </div>
  </div>

  <!-- CENTER SECTION -->
  <div class="center-section">
    
    <!-- WELCOME HERO -->
    <div class="card-welcome">
      <div class="rank-badge"><?= $rankIcon ?> <?= $rank ?></div>

      <div class="welcome-content">
        <div class="welcome-title">Welcome back,</div>
        <div class="username"><?= strtoupper(htmlspecialchars(substr($username, 0, 15))) ?></div>

        <div class="xp-wrap">
          <div class="xp-label">
            <span>Level Progress</span>
            <span><?= $total ?> / <?= $nextXP ?> XP</span>
          </div>
          <div class="xp-bar">
            <div class="xp-fill"></div>
          </div>
        </div>

        <div class="quote">"<?= $quote ?>"</div>
      </div>
    </div>

    <!-- QUICK STATS -->
    <div class="quick-stats">
      <div class="stat-box">
        <span class="stat-icon">📝</span>
        <div class="stat-value"><?= $total ?></div>
        <div class="stat-label">Total Posts</div>
      </div>
      <div class="stat-box">
        <span class="stat-icon">⚡</span>
        <div class="stat-value"><?= $total * 10 ?></div>
        <div class="stat-label">XP Earned</div>
      </div>
      <div class="stat-box">
        <span class="stat-icon">🔥</span>
        <div class="stat-value"><?= $today_count ?></div>
        <div class="stat-label">Today</div>
      </div>
    </div>

    <!-- NAVIGATION GRID -->
    <div class="nav-grid">
      <div class="nav-card" onclick="goLink('index.php')">
        <span class="nav-card-icon">🔥</span>
        <div class="nav-card-title">Feed</div>
      </div>
      <div class="nav-card" onclick="goLink('submit.php')">
        <span class="nav-card-icon">💌</span>
        <div class="nav-card-title">Submit</div>
      </div>
      <div class="nav-card" onclick="goLink('profile.php')">
        <span class="nav-card-icon">👤</span>
        <div class="nav-card-title">Profile</div>
      </div>
      <div class="nav-card" onclick="goLink('achievement.php')">
        <span class="nav-card-icon">🏆</span>
        <div class="nav-card-title">Awards</div>
      </div>
      <div class="nav-card" onclick="goLink('help.php')">
        <span class="nav-card-icon">ℹ️</span>
        <div class="nav-card-title">Help</div>
      </div>
      <div class="nav-card" onclick="goLink('logout.php')">
        <span class="nav-card-icon">🚪</span>
        <div class="nav-card-title">Logout</div>
      </div>
    </div>

  </div>

  <!-- RIGHT SIDEBAR -->
  <div class="right-sidebar">
    
    <!-- STREAK -->
    <div class="sidebar-card">
      <h3>🔥 Streak</h3>
      <div class="streak-display">
        <div class="streak-number"><?= $streak ?></div>
        <div class="streak-label">Day Streak</div>
      </div>
    </div>

    <!-- ACTIVITY -->
    <div class="sidebar-card">
      <h3>📊 Recent Activity</h3>
      <div class="activity-list">
        <?php if(count($recent) > 0): ?>
          <?php foreach($recent as $item): ?>
            <div class="activity-item">
              <span class="activity-category"><?= htmlspecialchars(substr($item['category'], 0, 12)) ?></span>
              <span class="activity-date"><?= $item['date'] ?></span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div style="text-align:center;color:#888;padding:15px;font-size:.85rem;">
            No activity yet 💫
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- CHALLENGE -->
    <div class="sidebar-card">
      <h3>✨ Daily Quest</h3>
      <div class="challenge">
        <div class="challenge-title">Share Gratitude</div>
        <div class="challenge-desc">Post something positive today!</div>
        <button class="challenge-btn" onclick="goLink('submit.php')">Accept</button>
      </div>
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

<script>
// DATE
function updateDate(){
  const d=new Date();
  const days=["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
  document.getElementById("date").innerText=
    days[d.getDay()]+" • "+d.toLocaleDateString();
}
updateDate();

// CLOCK
function updateClock(){
  const n=new Date();
  document.getElementById("clock").innerText=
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
    p.x+=p.dx;p.y+=p.dy;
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

// NAVIGATION
function goLink(url){
  window.location.href = url;
}
</script>

</body>
</html>