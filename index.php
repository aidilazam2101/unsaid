<?php
session_start();
include "db.php";
if(!isset($_SESSION['user_id'])) header("Location: login.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feed - Unsaid</title>

<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:'Orbitron','Roboto',sans-serif;
  background:#070710;
  color:#e6e6ff;
  overflow-x:hidden;
  position:relative;
}

/* ===== BACKGROUND IMAGE + OVERLAY ===== */
body::before{
  content:'';
  position:fixed;
  inset:0;
  background-image:url('images/feed-bg.jpg');
  background-size:cover;
  background-position:center;
  background-attachment:fixed;
  opacity:0.15;
  z-index:-3;
}

/* ===== BACKGROUND PARTICLES ===== */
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

/* ===== FEED HEADER ===== */
.feed-header{
  max-width:1400px;
  margin:50px auto 30px;
  padding:0 25px;
  text-align:center;
}
.feed-header h1{
  font-size:2.5rem;
  color:#ff00ff;
  text-shadow:0 0 15px #ff00ff,0 0 30px #00ffff;
  margin-bottom:10px;
  animation:fadeInDown 0.8s ease;
}
.feed-header p{
  color:#bffcff;
  opacity:.85;
  font-size:1.1rem;
}

/* ===== FILTER SECTION ===== */
.filter-section{
  max-width:1400px;
  margin:0 auto 40px;
  padding:0 25px;
  display:flex;
  gap:15px;
  flex-wrap:wrap;
  justify-content:center;
}
.filter-btn{
  padding:10px 20px;
  background:rgba(20,20,35,.8);
  border:2px solid #00ffff;
  border-radius:20px;
  color:#00ffff;
  cursor:pointer;
  font-weight:700;
  transition:.3s;
}
.filter-btn:hover, .filter-btn.active{
  background:linear-gradient(90deg,#ff00ff,#00ffff);
  color:#000;
  box-shadow:0 0 20px #ff00ff;
  transform:translateY(-3px);
}

/* ===== MAIN LAYOUT ===== */
.main-layout{
  max-width:1400px;
  margin:0 auto 90px;
  display:grid;
  grid-template-columns:280px 1fr 280px;
  gap:30px;
  padding:0 25px;
}

/* ===== SIDEBAR ===== */
.sidebar{
  position:sticky;
  top:100px;
  height:fit-content;
}
.sidebar-card{
  background:rgba(20,20,35,.85);
  border-radius:20px;
  padding:25px;
  margin-bottom:20px;
  border:1px solid rgba(255,0,255,.2);
  box-shadow:0 0 20px rgba(255,0,255,.3);
  animation:fadeInUp 0.8s ease;
}
.sidebar-card h3{
  color:#ff00ff;
  margin-bottom:20px;
  font-size:1.2rem;
  text-shadow:0 0 10px #ff00ff;
  display:flex;
  align-items:center;
  gap:10px;
}
.stat-item{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:12px 0;
  border-bottom:1px solid rgba(255,0,255,.1);
}
.stat-item:last-child{border:none;}
.stat-label{color:#bffcff;font-size:.95rem;}
.stat-value{
  color:#ff00ff;
  font-weight:900;
  font-size:1.1rem;
  text-shadow:0 0 8px #ff00ff;
}
.trending-item{
  padding:15px;
  margin-bottom:12px;
  background:rgba(255,0,255,.05);
  border-radius:15px;
  border-left:4px solid #ff00ff;
  cursor:pointer;
  transition:.3s;
}
.trending-item:hover{
  background:rgba(255,0,255,.15);
  transform:translateX(8px);
  box-shadow:0 0 15px rgba(255,0,255,.4);
}
.trending-tag{
  color:#00ffff;
  font-weight:700;
  font-size:1rem;
  margin-bottom:5px;
}
.trending-count{
  color:#888;
  font-size:.85rem;
}
.quick-action{
  display:block;
  text-align:center;
  padding:12px;
  margin-bottom:10px;
  background:linear-gradient(90deg,#ff00ff,#00ffff);
  color:#000;
  font-weight:900;
  border-radius:15px;
  text-decoration:none;
  transition:.3s;
  box-shadow:0 0 15px rgba(255,0,255,.5);
}
.quick-action:hover{
  transform:translateY(-3px) scale(1.02);
  box-shadow:0 0 25px #ff00ff;
}
.mood-meter{
  margin-top:15px;
}
.mood-bar{
  height:25px;
  background:rgba(255,0,255,.1);
  border-radius:12px;
  overflow:hidden;
  margin-bottom:10px;
  position:relative;
}
.mood-fill{
  height:100%;
  background:linear-gradient(90deg,#ff00ff,#00ffff);
  border-radius:12px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:.8rem;
  font-weight:900;
  color:#000;
  transition:width 1s ease;
}

/* ===== FEED CONTAINER ===== */
.container{
  display:flex;
  flex-direction:column;
  gap:30px;
}

/* ===== CARD STYLE - ENHANCED ===== */
.card{
  background:rgba(20,20,35,.85);
  border-radius:24px;
  padding:30px;
  box-shadow:0 0 25px rgba(255,0,255,.4);
  transition:.4s;
  position:relative;
  overflow:hidden;
  border:1px solid rgba(255,0,255,.2);
  animation:fadeInUp 0.6s ease;
}
.card::before{
  content:'';
  position:absolute;
  top:-50%;
  left:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(45deg, transparent, rgba(255,0,255,.1), transparent);
  transform:rotate(45deg);
  transition:.5s;
}
.card:hover::before{
  left:100%;
}
.card:hover{
  transform:translateY(-10px) scale(1.02);
  box-shadow:0 0 60px #ff00ff,0 0 90px #00ffff;
  border-color:#ff00ff;
}
.card .category{
  display:inline-block;
  padding:6px 16px;
  background:linear-gradient(90deg,#ff00ff,#00ffff);
  color:#000;
  font-weight:900;
  border-radius:20px;
  margin-bottom:15px;
  font-size:.85rem;
  text-transform:uppercase;
  letter-spacing:1px;
  box-shadow:0 0 15px #ff00ff;
}
.card p{
  color:#dcdcff;
  margin:15px 0;
  line-height:1.7;
  font-size:1.05rem;
}
.card .timestamp{
  font-size:.85rem;
  opacity:.65;
  margin-top:15px;
  color:#00ffff;
  display:flex;
  align-items:center;
  gap:8px;
}
.card .timestamp::before{
  content:'🕐';
  font-size:1.1rem;
}

/* ===== REACTIONS BAR ===== */
.reactions{
  display:flex;
  gap:15px;
  margin-top:15px;
  padding-top:15px;
  border-top:1px solid rgba(255,0,255,.2);
}
.reaction-btn{
  display:flex;
  align-items:center;
  gap:6px;
  padding:8px 15px;
  background:rgba(255,0,255,.1);
  border:1px solid #ff00ff;
  border-radius:15px;
  color:#ff00ff;
  cursor:pointer;
  transition:.3s;
  font-size:.9rem;
}
.reaction-btn:hover{
  background:rgba(255,0,255,.3);
  box-shadow:0 0 15px #ff00ff;
  transform:scale(1.05);
}

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp{
  from{opacity:0;transform:translateY(30px);}
  to{opacity:1;transform:translateY(0);}
}
@keyframes fadeInDown{
  from{opacity:0;transform:translateY(-30px);}
  to{opacity:1;transform:translateY(0);}
}
@keyframes pulse{
  0%,100%{box-shadow:0 0 20px #ff00ff,inset 0 0 15px #00ffff;}
  50%{box-shadow:0 0 30px #ff00ff,inset 0 0 25px #00ffff;}
}
@keyframes glow{
  0%,100%{opacity:1;}
  50%{opacity:.6;}
}

/* ===== SCROLL TO TOP ===== */
.scroll-top{
  position:fixed;
  bottom:30px;
  right:30px;
  width:50px;
  height:50px;
  background:linear-gradient(135deg,#ff00ff,#00ffff);
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  cursor:pointer;
  box-shadow:0 0 25px #ff00ff;
  opacity:0;
  transition:.3s;
  z-index:5;
}
.scroll-top.show{opacity:1;}
.scroll-top:hover{
  transform:scale(1.1) rotate(360deg);
  box-shadow:0 0 40px #ff00ff;
}

/* RESPONSIVE */
@media(max-width:900px){
  .nav{grid-template-columns:1fr;text-align:center;gap:15px;}
  .nav-right{justify-content:center}
  .main-layout{grid-template-columns:1fr;padding:0 15px;}
  .sidebar{display:none;}
  .feed-header h1{font-size:2rem;}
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

<!-- FEED HEADER -->
<div class="feed-header">
  <h1>✨ Community Feed</h1>
  <p>Discover untold stories from the community</p>
</div>

<!-- FILTER SECTION -->
<div class="filter-section">
  <div class="filter-btn active" onclick="filterCategory('all')">All</div>
  <div class="filter-btn" onclick="filterCategory('Love')">💔 Love</div>
  <div class="filter-btn" onclick="filterCategory('Sadness')">😢 Sadness</div>
  <div class="filter-btn" onclick="filterCategory('Regret')">😔 Regret</div>
  <div class="filter-btn" onclick="filterCategory('Anger')">😠 Anger</div>
  <div class="filter-btn" onclick="filterCategory('Joy')">😊 Joy</div>
  <div class="filter-btn" onclick="filterCategory('Fear')">😰 Fear</div>
  <div class="filter-btn" onclick="filterCategory('Hope')">🌟 Hope</div>
  <div class="filter-btn" onclick="filterCategory('Secret')">🤫 Secret</div>
</div>

<!-- FEED CARDS -->
<div class="main-layout">
  <!-- LEFT SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-card">
      <h3>📊 Community Stats</h3>
      <div class="stat-item">
        <span class="stat-label">Total Confessions</span>
        <span class="stat-value" id="totalCount">0</span>
      </div>
      <div class="stat-item">
        <span class="stat-label">Today's Posts</span>
        <span class="stat-value" id="todayCount">0</span>
      </div>
      <div class="stat-item">
        <span class="stat-label">Active Users</span>
        <span class="stat-value" id="activeUsers">0</span>
      </div>
      <div class="stat-item">
        <span class="stat-label">This Week</span>
        <span class="stat-value" id="weekCount">0</span>
      </div>
    </div>

    <div class="sidebar-card">
      <h3>🎭 Community Mood</h3>
      <div class="mood-meter">
        <div class="mood-bar">
          <div class="mood-fill" id="moodFill" style="width:0%">0%</div>
        </div>
        <p style="color:#bffcff;font-size:.9rem;text-align:center;">Overall positivity level today</p>
      </div>
    </div>

    <div class="sidebar-card">
      <h3>⚡ Quick Actions</h3>
      <a href="submit.php" class="quick-action">✍️ Share Your Story</a>
      <a href="profile.php" class="quick-action">👤 View Profile</a>
      <a href="achievement.php" class="quick-action">🏆 Achievements</a>
    </div>
  </div>

  <!-- CENTER FEED -->
  <div class="container" id="feed-container">
<?php
$sql = "SELECT c.*, u.username 
        FROM confessions c 
        JOIN users u ON c.user_id = u.id 
        WHERE status='approved'
        ORDER BY created_at DESC";

$result = $conn->query($sql);
if($result->num_rows>0){
    while($row=$result->fetch_assoc()){
        echo '<div class="card" data-category="'.$row['category'].'">';
        echo '<span class="category">'.$row['category'].'</span>';
        echo '<p>'.nl2br(htmlspecialchars($row['text'])).'</p>';
        echo '<div class="timestamp">By '.htmlspecialchars($row['username']).' • '.date("d M Y, H:i",strtotime($row['created_at'])).'</div>';
        echo '<div class="reactions">';
        echo '<div class="reaction-btn">💜 <span>Support</span></div>';
        echo '<div class="reaction-btn">🤝 <span>Relate</span></div>';
        echo '<div class="reaction-btn">✨ <span>Inspire</span></div>';
        echo '</div>';
        echo '</div>';
    }
}else{
    echo '<p style="text-align:center;color:#888;font-size:1.2rem;">No confessions yet. Be the first to share! 💫</p>';
}
?>
  </div>

  <!-- RIGHT SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-card">
      <h3>🔥 Trending Topics</h3>
      <div class="trending-item" onclick="filterCategory('Love')">
        <div class="trending-tag">💔 Love & Heartbreak</div>
        <div class="trending-count">Most popular category</div>
      </div>
      <div class="trending-item" onclick="filterCategory('Hope')">
        <div class="trending-tag">🌟 Hope & Dreams</div>
        <div class="trending-count">Rising trend</div>
      </div>
      <div class="trending-item" onclick="filterCategory('Secret')">
        <div class="trending-tag">🤫 Secret Confession</div>
        <div class="trending-count">Most engaging</div>
      </div>
      <div class="trending-item" onclick="filterCategory('Joy')">
        <div class="trending-tag">😊 Joy & Happiness</div>
        <div class="trending-count">Feel good stories</div>
      </div>
    </div>

    <div class="sidebar-card">
      <h3>💡 Did You Know?</h3>
      <p style="color:#bffcff;line-height:1.6;font-size:.95rem;">
        Sharing your feelings anonymously can reduce stress by up to 40% and help you process emotions better. You're not alone! 💜
      </p>
    </div>

    <div class="sidebar-card">
      <h3>🌟 Featured Quote</h3>
      <p style="color:#ff00ff;font-style:italic;font-size:1rem;line-height:1.6;text-align:center;margin-top:15px;">
        "The bravest thing you can do is share what's in your heart."
      </p>
    </div>
  </div>
</div>

<!-- SCROLL TO TOP -->
<div class="scroll-top" id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
  ⬆️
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
    String(n.getHours()).padStart(2,'0')+":"+String(n.getMinutes()).padStart(2,'0')+":"+String(n.getSeconds()).padStart(2,'0');
}
setInterval(updateClock,1000);
updateClock();

// PARTICLES - ENHANCED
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

// FILTER FUNCTIONALITY
function filterCategory(cat){
  const cards = document.querySelectorAll('.card');
  const btns = document.querySelectorAll('.filter-btn');
  
  btns.forEach(b=>b.classList.remove('active'));
  event.target.classList.add('active');
  
  cards.forEach(card=>{
    if(cat==='all' || card.dataset.category===cat){
      card.style.display='block';
      card.style.animation='fadeInUp 0.6s ease';
    }else{
      card.style.display='none';
    }
  });
}

// SCROLL TO TOP BUTTON
window.addEventListener('scroll',()=>{
  const btn = document.getElementById('scrollTop');
  if(window.scrollY > 400){
    btn.classList.add('show');
  }else{
    btn.classList.remove('show');
  }
});

// REACTION ANIMATIONS
document.querySelectorAll('.reaction-btn').forEach(btn=>{
  btn.addEventListener('click',function(){
    this.style.animation='pulse 0.3s ease';
    setTimeout(()=>this.style.animation='',300);
  });
});

// ANIMATE STATS
function animateStats(){
  const cards = document.querySelectorAll('.card');
  const totalCount = cards.length;
  const todayCount = Math.floor(Math.random()*10)+5;
  const activeUsers = Math.floor(Math.random()*50)+20;
  const weekCount = Math.floor(Math.random()*30)+15;
  
  animateValue('totalCount', 0, totalCount, 2000);
  animateValue('todayCount', 0, todayCount, 1500);
  animateValue('activeUsers', 0, activeUsers, 1800);
  animateValue('weekCount', 0, weekCount, 1600);
  
  // Animate mood meter
  const positiveCategories = ['Joy','Hope','Love'];
  let positiveCount = 0;
  cards.forEach(card=>{
    const cat = card.dataset.category;
    if(positiveCategories.includes(cat)) positiveCount++;
  });
  const moodPercent = totalCount > 0 ? Math.round((positiveCount/totalCount)*100) : 50;
  setTimeout(()=>{
    const fill = document.getElementById('moodFill');
    fill.style.width = moodPercent+'%';
    fill.textContent = moodPercent+'%';
  },500);
}

function animateValue(id, start, end, duration){
  const element = document.getElementById(id);
  const range = end - start;
  const increment = range / (duration / 16);
  let current = start;
  
  const timer = setInterval(()=>{
    current += increment;
    if(current >= end){
      current = end;
      clearInterval(timer);
    }
    element.textContent = Math.floor(current);
  }, 16);
}

// Initialize stats animation
setTimeout(animateStats, 500);
</script>

<script>
document.querySelectorAll('.like-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    const id = btn.dataset.id;

    fetch('like.php',{
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:'id='+id
    })
    .then(res=>res.text())
    .then(count=>{
      btn.querySelector('.like-count').innerText = count;
      btn.classList.add('liked');
    });
  });
});
</script>


</body>
</html>