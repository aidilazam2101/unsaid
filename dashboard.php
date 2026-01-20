<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - UNSAID</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:'Orbitron','Roboto',sans-serif;
  background:#0a0a15;
  color:#e6e6ff;
  overflow-x:hidden;
}

/* ===== ANIMATED BACKGROUND ===== */
body::before{
  content:'';
  position:fixed;
  inset:0;
  background:radial-gradient(circle at 20% 50%, rgba(255,0,255,.2) 0%, transparent 50%),
             radial-gradient(circle at 80% 80%, rgba(0,255,255,.2) 0%, transparent 50%);
  z-index:-2;
  animation:bgShift 20s ease-in-out infinite;
}

@keyframes bgShift{
  0%, 100%{transform:translate(0, 0);}
  50%{transform:translate(50px, -50px);}
}

body::after{
  content:"";
  position:fixed;
  inset:0;
  background:linear-gradient(180deg, rgba(10,10,20,.7) 0%, rgba(15,5,25,.8) 50%, rgba(10,10,20,.7) 100%);
  z-index:-1;
  backdrop-filter:blur(2px);
}

/* ===== SIDEBAR ===== */
.sidebar{
  position:fixed;
  left:0;
  top:0;
  width:280px;
  height:100vh;
  background:linear-gradient(180deg, rgba(12,12,30,.98) 0%, rgba(8,8,20,.98) 100%);
  border-right:3px solid rgba(255,0,255,.5);
  backdrop-filter:blur(25px);
  padding:30px 20px;
  box-shadow:0 0 60px rgba(255,0,255,.6), inset 0 0 40px rgba(0,255,255,.15);
  z-index:99;
  overflow-y:auto;
  transition:transform 0.3s ease;
}

.sidebar.mobile-hidden{
  transform:translateX(-100%);
}

.sidebar .brand{
  font-size:2.2rem;
  font-weight:900;
  letter-spacing:3px;
  background:linear-gradient(135deg,#ff00ff,#00ffff,#ff00ff);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  animation:glow 2s ease-in-out infinite, float 3s ease-in-out infinite;
  text-align:center;
}

@keyframes glow{
  0%,100%{filter:drop-shadow(0 0 10px #ff00ff);}
  50%{filter:drop-shadow(0 0 30px #00ffff);}
}

@keyframes float{
  0%, 100%{transform:translateY(0px);}
  50%{transform:translateY(-5px);}
}

.sidebar .menu{
  margin-top:50px;
}

.sidebar .menu a{
  display:flex;
  align-items:center;
  gap:15px;
  padding:16px 18px;
  margin-bottom:12px;
  border-radius:20px;
  color:#bffcff;
  text-decoration:none;
  font-weight:700;
  transition:.5s;
  cursor:pointer;
  position:relative;
  overflow:hidden;
  border:2px solid transparent;
}

.sidebar .menu a::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(90deg, transparent, rgba(255,0,255,.4), transparent);
  transform:translateX(-100%);
  transition:.6s;
}

.sidebar .menu a:hover::before{
  transform:translateX(100%);
}

.sidebar .menu a.active{
  background:linear-gradient(90deg, rgba(255,0,255,.5), rgba(0,255,255,.3));
  color:#fff;
  box-shadow:0 0 35px rgba(255,0,255,.8), inset 0 0 15px rgba(0,255,255,.3);
  transform:translateX(10px);
  border-color:#ff00ff;
}

.sidebar .menu a:hover{
  background:rgba(255,0,255,.2);
  transform:translateX(8px);
  box-shadow:0 0 20px rgba(255,0,255,.5);
  border-color:#00ffff;
}

.sidebar .menu a i{
  width:25px;
  text-align:center;
  font-size:1.2rem;
}

/* ===== MOBILE MENU TOGGLE ===== */
.menu-toggle{
  display:none;
  position:fixed;
  top:20px;
  left:20px;
  z-index:101;
  background:linear-gradient(135deg, rgba(255,0,255,.9), rgba(0,255,255,.7));
  border:none;
  width:50px;
  height:50px;
  border-radius:12px;
  color:#fff;
  font-size:1.5rem;
  cursor:pointer;
  box-shadow:0 0 30px rgba(255,0,255,.8);
  transition:transform 0.3s ease;
}

.menu-toggle:hover{
  transform:scale(1.1);
}

/* ===== MAIN CONTENT ===== */
.main{
  margin-left:280px;
  transition:margin-left 0.3s ease;
}

/* ===== NAVBAR ===== */
.navbar{
  background:linear-gradient(90deg, rgba(12,12,30,.99) 0%, rgba(15,5,25,.99) 100%);
  padding:22px 40px;
  box-shadow:0 0 80px rgba(255,0,255,.8), 0 0 120px rgba(0,255,255,.5);
  border-bottom:3px solid rgba(0,255,255,.6);
  position:sticky;
  top:0;
  z-index:100;
  backdrop-filter:blur(25px);
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
  gap:15px;
}

.navbar .logo{
  font-size:2rem;
  font-weight:900;
  background:linear-gradient(90deg,#ff00ff,#00ffff,#ff00ff);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  letter-spacing:3px;
  animation:glow 2s ease-in-out infinite;
}

.navbar-actions{
  display:flex;
  gap:18px;
  align-items:center;
  flex-wrap:wrap;
}

.admin-badge{
  padding:12px 30px;
  background:linear-gradient(135deg,#ffd700,#ffaa00,#ff00ff);
  color:#070710;
  border-radius:30px;
  font-weight:900;
  font-size:1.1rem;
  box-shadow:0 0 40px #ffd700, inset 0 0 20px rgba(255,255,255,.4);
  animation:pulse-badge 1.5s ease-in-out infinite;
  text-shadow:0 0 8px rgba(0,0,0,.6);
  letter-spacing:1px;
  white-space:nowrap;
}

@keyframes pulse-badge{
  0%, 100%{box-shadow:0 0 40px #ffd700, inset 0 0 20px rgba(255,255,255,.4);}
  50%{box-shadow:0 0 70px #ff00ff, inset 0 0 30px rgba(255,255,255,.6);}
}

/* ===== NAVIGATION BUTTONS ===== */
.nav-btn{
  padding:12px 26px;
  border:2.5px solid #00ffff;
  background:rgba(0,255,255,.15);
  color:#00ffff;
  border-radius:22px;
  cursor:pointer;
  font-weight:700;
  font-family:'Orbitron', sans-serif;
  font-size:.95rem;
  display:flex;
  align-items:center;
  gap:10px;
  transition:.5s;
  text-transform:uppercase;
  letter-spacing:2px;
  position:relative;
  overflow:hidden;
  white-space:nowrap;
}

.nav-btn::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
  transform:translateX(-100%);
  transition:.6s;
}

.nav-btn:hover::before{
  transform:translateX(100%);
}

.nav-btn:hover{
  background:rgba(0,255,255,.4);
  box-shadow:0 0 35px #00ffff;
  transform:translateY(-4px) scale(1.08);
  border-color:#00ffff;
}

.nav-logout{
  border-color:#ff6666;
  color:#ff6666;
  background:rgba(255,100,100,.15);
}

.nav-logout:hover{
  background:rgba(255,100,100,.4);
  box-shadow:0 0 35px #ff6666;
  border-color:#ff6666;
}

/* ===== CONTAINER ===== */
.container{
  max-width:1500px;
  margin:0 auto;
  padding:40px;
}

/* ===== REFRESH INDICATOR ===== */
.refresh-indicator{
  position:fixed;
  top:80px;
  right:40px;
  width:50px;
  height:50px;
  background:linear-gradient(135deg,#00ffff,#ff00ff);
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:1.5rem;
  box-shadow:0 0 25px #00ffff;
  animation:spin 2s linear infinite;
  z-index:50;
  opacity:0;
  transition:opacity 0.3s ease;
}

.refresh-indicator.active{
  opacity:1;
}

@keyframes spin{
  0%{transform:rotate(0deg);}
  100%{transform:rotate(360deg);}
}

.refresh-indicator.done{
  animation:pulse-refresh 0.5s ease;
}

@keyframes pulse-refresh{
  0%{transform:scale(1);}
  50%{transform:scale(1.2);}
  100%{transform:scale(1);}
}

/* ===== STATS GRID ===== */
.stats-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
  gap:28px;
  margin-bottom:50px;
}

.stat-card{
  background:linear-gradient(135deg, rgba(20,20,40,.85), rgba(10,10,25,.9));
  border-radius:28px;
  padding:35px;
  text-align:center;
  border:2.5px solid rgba(0,255,255,.5);
  box-shadow:0 0 60px rgba(255,0,255,.6), inset 0 0 25px rgba(0,255,255,.15);
  transition:.6s;
  position:relative;
  overflow:hidden;
  cursor:pointer;
}

.stat-card::before{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(45deg, transparent 30%, rgba(255,0,255,.25) 50%, transparent 70%);
  transform:translateX(-100%) translateY(-100%);
  transition:.7s;
}

.stat-card:hover::before{
  transform:translateX(100%) translateY(100%);
}

.stat-card:hover{
  transform:translateY(-18px) scale(1.08);
  box-shadow:0 0 100px rgba(255,0,255,1), 0 0 150px rgba(0,255,255,.8), inset 0 0 40px rgba(0,255,255,.4);
  border-color:#ff00ff;
}

.stat-icon{
  font-size:4rem;
  margin-bottom:18px;
  animation:bounce 2.5s ease-in-out infinite;
}

.stat-card:nth-child(1) .stat-icon{animation-delay:.1s;}
.stat-card:nth-child(2) .stat-icon{animation-delay:.25s;}
.stat-card:nth-child(3) .stat-icon{animation-delay:.4s;}
.stat-card:nth-child(4) .stat-icon{animation-delay:.55s;}

@keyframes bounce{
  0%, 100%{transform:translateY(0) scale(1);}
  50%{transform:translateY(-15px) scale(1.1);}
}

.stat-card h3{
  font-size:1rem;
  color:#00ffff;
  margin-bottom:12px;
  text-transform:uppercase;
  letter-spacing:2.5px;
  font-weight:800;
  text-shadow:0 0 10px rgba(0,255,255,.6);
}

.stat-value{
  font-size:3.5rem;
  background:linear-gradient(135deg,#00ffff,#ff00ff,#00ffff);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
  font-weight:900;
  text-shadow:0 0 25px rgba(255,0,255,.5);
  letter-spacing:2px;
}

/* ===== CARD ===== */
.card{
  background:linear-gradient(135deg, rgba(20,20,40,.9), rgba(10,10,25,.9));
  border-radius:32px;
  padding:45px;
  margin-bottom:45px;
  box-shadow:0 0 80px rgba(255,0,255,.7), inset 0 0 40px rgba(0,255,255,.2);
  border:2.5px solid rgba(255,0,255,.5);
  position:relative;
  overflow:hidden;
  animation:slideInUp .9s ease;
}

@keyframes slideInUp{
  from{opacity:0; transform:translateY(50px);}
  to{opacity:1; transform:translateY(0);}
}

.card::before{
  content:'';
  position:absolute;
  top:-50%;
  right:-50%;
  width:200%;
  height:200%;
  background:linear-gradient(135deg, rgba(255,0,255,.08), transparent);
  border-radius:50%;
  animation:rotate 25s linear infinite;
}

@keyframes rotate{
  0%{transform:rotate(0deg);}
  100%{transform:rotate(360deg);}
}

.card h3{
  font-size:2rem;
  background:linear-gradient(90deg,#ff00ff,#00ffff,#ff00ff);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
  margin-bottom:35px;
  font-weight:900;
  position:relative;
  z-index:1;
  letter-spacing:1px;
  text-shadow:0 0 20px rgba(255,0,255,.4);
}

/* ===== TABLE ===== */
.table-wrapper{
  overflow-x:auto;
  position:relative;
  z-index:1;
}

.table{
  width:100%;
  border-collapse:collapse;
  min-width:600px;
}

.table thead{
  background:linear-gradient(90deg, rgba(255,0,255,.4), rgba(0,255,255,.25));
  border:2.5px solid rgba(255,0,255,.6);
  border-radius:18px 18px 0 0;
}

.table th{
  padding:22px 18px;
  text-align:left;
  color:#00ffff;
  font-weight:900;
  text-transform:uppercase;
  letter-spacing:2px;
  font-size:.95rem;
  text-shadow:0 0 15px rgba(0,255,255,.8);
}

.table td{
  padding:20px 18px;
  border-bottom:1.5px solid rgba(0,255,255,.25);
  color:#dcdcff;
}

.table tbody tr{
  transition:.4s;
}

.table tbody tr:hover{
  background:linear-gradient(90deg, rgba(255,0,255,.2), rgba(0,255,255,.15));
  box-shadow:inset 0 0 20px rgba(255,0,255,.25);
}

/* ===== BUTTONS ===== */
.btn{
  padding:12px 26px;
  border:none;
  border-radius:18px;
  font-weight:700;
  cursor:pointer;
  transition:.4s;
  font-family:'Orbitron',sans-serif;
  font-size:.95rem;
  margin:0 6px;
  position:relative;
  overflow:hidden;
  text-transform:uppercase;
  letter-spacing:1.5px;
  white-space:nowrap;
}

.btn::before{
  content:'';
  position:absolute;
  inset:0;
  background:rgba(255,255,255,.25);
  transform:translateX(-100%);
  transition:.5s;
}

.btn:hover::before{
  transform:translateX(100%);
}

.btn:disabled{
  opacity:0.5;
  cursor:not-allowed;
}

.btn-approve{
  background:linear-gradient(135deg,#5ade6f,#35d75e);
  color:#070710;
  box-shadow:0 0 25px rgba(90,222,111,.7);
}

.btn-approve:hover:not(:disabled){
  transform:translateY(-4px) scale(1.08);
  box-shadow:0 0 50px rgba(90,222,111,1);
}

.btn-reject{
  background:linear-gradient(135deg,#ff5555,#dd0000);
  color:#fff;
  box-shadow:0 0 25px rgba(255,85,85,.7);
}

.btn-reject:hover:not(:disabled){
  transform:translateY(-4px) scale(1.08);
  box-shadow:0 0 50px rgba(255,85,85,1);
}

/* ===== USER INFO ===== */
.user-info-cell{
  display:flex;
  align-items:center;
  gap:18px;
}

.user-avatar{
  width:55px;
  height:55px;
  border-radius:14px;
  background:linear-gradient(135deg,#ff00ff,#00ffff);
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:900;
  color:#070710;
  font-size:1.4rem;
  box-shadow:0 0 20px rgba(255,0,255,.6);
  flex-shrink:0;
}

.user-details{
  display:flex;
  flex-direction:column;
}

.user-name{
  font-weight:900;
  color:#00ffff;
  font-size:1.1rem;
}

.user-role-badge{
  padding:8px 18px;
  border-radius:20px;
  font-weight:900;
  font-size:.9rem;
  text-transform:uppercase;
  letter-spacing:1.5px;
  box-shadow:0 0 20px rgba(255,0,255,.5);
  display:inline-block;
  white-space:nowrap;
}

.role-admin{
  background:linear-gradient(135deg,#ffd700,#ff00ff);
  color:#070710;
}

.role-user{
  background:linear-gradient(135deg,#00ffff,#0099ff);
  color:#070710;
}

/* ===== LOADING STATE ===== */
.loading{
  text-align:center;
  color:#888;
  padding:40px;
  font-size:1.1rem;
}

.loading::after{
  content:'';
  display:inline-block;
  width:20px;
  height:20px;
  margin-left:10px;
  border:3px solid rgba(255,0,255,.3);
  border-top-color:#ff00ff;
  border-radius:50%;
  animation:spin 1s linear infinite;
}

/* ===== EMPTY STATE ===== */
.empty-state{
  text-align:center;
  color:#888;
  padding:60px 40px;
  font-size:1.1rem;
}

.empty-state i{
  font-size:4rem;
  margin-bottom:20px;
  opacity:0.5;
}

/* ===== ACTIVITY ITEM ===== */
.activity-item{
  display:flex;
  align-items:center;
  gap:20px;
  padding:20px;
  margin-bottom:15px;
  background:rgba(255,0,255,.1);
  border-radius:15px;
  border-left:4px solid #00ffff;
  transition:all 0.3s ease;
}

.activity-item:hover{
  background:rgba(255,0,255,.2);
  transform:translateX(10px);
}

.activity-type{
  padding:8px 16px;
  background:linear-gradient(135deg, #ff00ff, #00ffff);
  color:#070710;
  border-radius:12px;
  font-weight:900;
  font-size:0.85rem;
  text-transform:uppercase;
  white-space:nowrap;
}

.activity-desc{
  flex:1;
  color:#dcdcff;
}

.activity-time{
  color:#888;
  font-size:0.9rem;
  white-space:nowrap;
}

/* ===== RESPONSIVE ===== */
@media(max-width:1200px){
  .stats-grid{grid-template-columns:repeat(2,1fr);}
}

@media(max-width:768px){
  .menu-toggle{display:block;}
  
  .sidebar{
    transform:translateX(-100%);
  }
  
  .sidebar.active{
    transform:translateX(0);
  }
  
  .main{
    margin-left:0;
  }
  
  .navbar{
    padding:15px 20px;
    margin-top:70px;
  }
  
  .navbar .logo{
    font-size:1.5rem;
  }
  
  .navbar-actions{
    width:100%;
    justify-content:center;
  }
  
  .admin-badge{
    font-size:0.9rem;
    padding:10px 20px;
  }
  
  .nav-btn{
    padding:10px 20px;
    font-size:0.85rem;
  }
  
  .container{
    padding:20px;
  }
  
  .card{
    padding:25px;
  }
  
  .card h3{
    font-size:1.5rem;
  }
  
  .stats-grid{
    grid-template-columns:1fr;
  }
  
  .stat-value{
    font-size:2.5rem;
  }
  
  .refresh-indicator{
    top:90px;
    right:20px;
    width:40px;
    height:40px;
    font-size:1.2rem;
  }
  
  .table th,
  .table td{
    padding:15px 12px;
    font-size:0.9rem;
  }
  
  .btn{
    padding:10px 20px;
    font-size:0.85rem;
    margin:3px;
  }
  
  .activity-item{
    flex-direction:column;
    align-items:flex-start;
    gap:10px;
  }
}

@media(max-width:480px){
  .stat-card{
    padding:25px;
  }
  
  .stat-icon{
    font-size:3rem;
  }
  
  .stat-value{
    font-size:2rem;
  }
  
  .user-avatar{
    width:45px;
    height:45px;
    font-size:1.2rem;
  }
  
  .user-name{
    font-size:1rem;
  }
}
</style>
</head>
<body>

<!-- MOBILE MENU TOGGLE -->
<button class="menu-toggle" onclick="toggleSidebar()" aria-label="Toggle Menu">
  <i class="fa-solid fa-bars"></i>
</button>

<!-- REFRESH INDICATOR -->
<div class="refresh-indicator" id="refreshIndicator">🔄</div>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
  <div class="brand">⚡ UNSAID</div>
  <div class="menu">
    <a class="active" onclick="showPage('dashboard')" role="button" tabindex="0">
      <i class="fa-solid fa-gauge"></i> Dashboard
    </a>
    <a onclick="showPage('users')" role="button" tabindex="0">
      <i class="fa-solid fa-user"></i> Users
    </a>
    <a onclick="showPage('confessions')" role="button" tabindex="0">
      <i class="fa-solid fa-comments"></i> Confessions
    </a>
    <a onclick="showPage('analytics')" role="button" tabindex="0">
      <i class="fa-solid fa-chart-line"></i> Analytics
    </a>
  </div>
</div>

<div class="main">
  <div class="navbar">
    <div class="logo">⚡ CONTROL CENTER</div>
    <div class="navbar-actions">
      <button class="nav-btn nav-home" onclick="goHome()">
        <i class="fa-solid fa-house"></i> Homepage
      </button>
      <button class="nav-btn nav-logout" onclick="logout()">
        <i class="fa-solid fa-sign-out-alt"></i> Logout
      </button>
      <div class="admin-badge">👑 ADMIN PANEL</div>
    </div>
  </div>

  <div class="container">

    <!-- ===== DASHBOARD PAGE ===== -->
    <div id="dashboard" class="page">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <h3>Total Users</h3>
          <div class="stat-value" id="total_users">0</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📝</div>
          <h3>Confessions</h3>
          <div class="stat-value" id="total_confessions">0</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">✅</div>
          <h3>Approved</h3>
          <div class="stat-value" id="approved_confessions">0</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">🆕</div>
          <h3>New (7d)</h3>
          <div class="stat-value" id="new_users_7d">0</div>
        </div>
      </div>

      <div class="card">
        <h3>📊 Top 5 Users (Most Posts)</h3>
        <canvas id="topChart" height="85"></canvas>
      </div>
    </div>

    <!-- ===== USERS PAGE ===== -->
    <div id="users" class="page" style="display:none;">
      <div class="card">
        <h3>👥 All Users Information</h3>
        <div class="table-wrapper">
          <div id="userList" class="loading">Loading users...</div>
        </div>
      </div>
    </div>

    <!-- ===== CONFESSIONS PAGE ===== -->
    <div id="confessions" class="page" style="display:none;">
      <div class="card">
        <h3>⏳ Pending Confessions</h3>
        <div class="table-wrapper">
          <div id="pendingList" class="loading">Loading confessions...</div>
        </div>
      </div>
    </div>

    <!-- ===== ANALYTICS PAGE ===== -->
    <div id="analytics" class="page" style="display:none;">
      <div class="card">
        <h3>🔥 Recent Activity</h3>
        <div id="recent-activity" class="loading">Loading activity...</div>
      </div>
    </div>

  </div>
</div>

<script>
// Global variables
let topChart;
let refreshInterval;

// Mobile sidebar toggle
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  sidebar.classList.toggle('active');
}

// Close sidebar on mobile when clicking menu item
function closeSidebarOnMobile() {
  if (window.innerWidth <= 768) {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.remove('active');
  }
}

// Show refresh indicator
function showRefreshIndicator() {
  const indicator = document.getElementById('refreshIndicator');
  indicator.classList.add('active');
}

// Hide refresh indicator
function hideRefreshIndicator() {
  const indicator = document.getElementById('refreshIndicator');
  indicator.classList.add('done');
  setTimeout(() => {
    indicator.classList.remove('active', 'done');
  }, 500);
}

// Auto refresh function
function autoRefresh() {
  showRefreshIndicator();
  
  const activePage = document.querySelector('.sidebar .menu a.active');
  if (activePage) {
    const pageText = activePage.textContent.trim();
    
    if (pageText.includes('Dashboard')) {
      fetchStats();
      loadChart();
    } else if (pageText.includes('Users')) {
      loadUsers();
    } else if (pageText.includes('Confessions')) {
      fetchPending();
    } else if (pageText.includes('Analytics')) {
      loadRecent();
    }
  }
  
  hideRefreshIndicator();
}

// Start auto refresh (every 60 seconds)
function startAutoRefresh() {
  if (refreshInterval) {
    clearInterval(refreshInterval);
  }
  refreshInterval = setInterval(autoRefresh, 60000);
}

// Page navigation
function showPage(page) {
  document.querySelectorAll('.page').forEach(p => p.style.display = 'none');
  document.querySelectorAll('.sidebar .menu a').forEach(a => a.classList.remove('active'));
  
  const pageElement = document.getElementById(page);
  if (pageElement) {
    pageElement.style.display = 'block';
  }
  
  const menuLink = document.querySelector(`.sidebar .menu a[onclick="showPage('${page}')"]`);
  if (menuLink) {
    menuLink.classList.add('active');
  }

  // Load data for the page
  if (page === 'dashboard') {
    fetchStats();
    loadChart();
  } else if (page === 'users') {
    loadUsers();
  } else if (page === 'confessions') {
    fetchPending();
  } else if (page === 'analytics') {
    loadRecent();
  }
  
  closeSidebarOnMobile();
}

// Navigation functions
function goHome() {
  window.location.href = 'home.php';
}

function logout() {
  if (confirm('Are you sure you want to logout?')) {
    window.location.href = 'logout.php';
  }
}

// Animate counter
function animateValue(id, start, end, duration) {
  const obj = document.getElementById(id);
  if (!obj) return;
  
  const range = end - start;
  const increment = end > start ? 1 : -1;
  const stepTime = Math.abs(Math.floor(duration / range)) || 10;
  let current = start;
  
  const timer = setInterval(() => {
    current += increment;
    obj.textContent = current;
    if (current === end) {
      clearInterval(timer);
    }
  }, stepTime);
}

// Fetch statistics
function fetchStats() {
  fetch('admin_api.php?action=stats')
    .then(res => {
      if (!res.ok) throw new Error('Failed to fetch stats');
      return res.json();
    })
    .then(data => {
      animateValue('total_users', 0, data.total_users || 0, 1500);
      animateValue('total_confessions', 0, data.total_confessions || 0, 1500);
      animateValue('approved_confessions', 0, data.approved_confessions || 0, 1500);
      animateValue('new_users_7d', 0, data.new_users_7d || 0, 1500);
    })
    .catch(error => {
      console.error('Error fetching stats:', error);
    });
}

// Fetch pending confessions
function fetchPending() {
  const container = document.getElementById('pendingList');
  container.innerHTML = '<div class="loading">Loading confessions...</div>';
  
  fetch('admin_api.php?action=confessions')
    .then(res => {
      if (!res.ok) throw new Error('Failed to fetch confessions');
      return res.json();
    })
    .then(data => {
      if (!data || data.length === 0) {
        container.innerHTML = `
          <div class="empty-state">
            <i class="fa-solid fa-check-circle"></i>
            <p>No pending confessions 🎉</p>
          </div>`;
        return;
      }
      
      let html = `
        <table class="table">
          <thead>
            <tr>
              <th>User</th>
              <th>Confession</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>`;
      
      data.forEach(c => {
        const confessionText = c.text ? c.text.substring(0, 100) : '';
        html += `
          <tr>
            <td><strong>${c.username || 'Anonymous'}</strong></td>
            <td>${confessionText}${confessionText.length >= 100 ? '...' : ''}</td>
            <td>
              <button class="btn btn-approve" onclick="updateConfession(${c.id}, 'approve')">
                ✅ Approve
              </button>
              <button class="btn btn-reject" onclick="updateConfession(${c.id}, 'reject')">
                ❌ Reject
              </button>
            </td>
          </tr>`;
      });
      
      html += '</tbody></table>';
      container.innerHTML = html;
    })
    .catch(error => {
      console.error('Error fetching confessions:', error);
      container.innerHTML = `
        <div class="empty-state">
          <i class="fa-solid fa-exclamation-triangle"></i>
          <p>Error loading confessions. Please try again.</p>
        </div>`;
    });
}

// Update confession status
function updateConfession(id, action) {
  const button = event.target;
  button.disabled = true;
  
  fetch(`admin_api.php?action=${action}&id=${id}`)
    .then(res => {
      if (!res.ok) throw new Error('Failed to update confession');
      return res.json();
    })
    .then(data => {
      alert(data.message || 'Action completed successfully');
      fetchPending();
      fetchStats();
      loadRecent();
      loadChart();
    })
    .catch(error => {
      console.error('Error updating confession:', error);
      alert('Failed to update confession. Please try again.');
      button.disabled = false;
    });
}

// Load recent activity
function loadRecent() {
  const container = document.getElementById('recent-activity');
  container.innerHTML = '<div class="loading">Loading activity...</div>';
  
  fetch('admin_api.php?action=recent')
    .then(res => {
      if (!res.ok) throw new Error('Failed to fetch activity');
      return res.json();
    })
    .then(data => {
      let html = '';
      
      if (data.activity && data.activity.length > 0) {
        data.activity.forEach(r => {
          const activityTime = r.time ? new Date(r.time).toLocaleString() : 'N/A';
          html += `
            <div class="activity-item">
              <span class="activity-type">${r.type || 'Activity'}</span>
              <span class="activity-desc">${r.description || 'No description'}</span>
              <span class="activity-time">${activityTime}</span>
            </div>`;
        });
      } else {
        html = `
          <div class="empty-state">
            <i class="fa-solid fa-history"></i>
            <p>No recent activity</p>
          </div>`;
      }
      
      container.innerHTML = html;
    })
    .catch(error => {
      console.error('Error loading activity:', error);
      container.innerHTML = `
        <div class="empty-state">
          <i class="fa-solid fa-exclamation-triangle"></i>
          <p>Error loading activity. Please try again.</p>
        </div>`;
    });
}

// Load chart
function loadChart() {
  fetch('admin_api.php?action=recent')
    .then(res => {
      if (!res.ok) throw new Error('Failed to fetch chart data');
      return res.json();
    })
    .then(data => {
      const top5 = data.top5 || [];
      const labels = top5.map(x => x.username || 'Unknown');
      const values = top5.map(x => x.posts || 0);

      if (topChart) {
        topChart.destroy();
      }

      const ctx = document.getElementById('topChart');
      if (!ctx) return;
      
      topChart = new Chart(ctx.getContext('2d'), {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Number of Posts',
            data: values,
            backgroundColor: [
              'rgba(255,0,255,0.9)',
              'rgba(0,255,255,0.9)',
              'rgba(255,100,255,0.9)',
              'rgba(100,255,255,0.9)',
              'rgba(255,0,255,0.7)'
            ],
            borderColor: ['#ff00ff', '#00ffff', '#ff64ff', '#64ffff', '#ff00ff'],
            borderWidth: 4,
            borderRadius: 18,
            hoverBackgroundColor: [
              'rgba(255,0,255,1)',
              'rgba(0,255,255,1)',
              'rgba(255,100,255,1)',
              'rgba(100,255,255,1)',
              'rgba(255,0,255,0.95)'
            ],
            borderSkipped: false
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: {
              labels: {
                color: '#00ffff',
                font: { family: 'Orbitron', size: 15, weight: 'bold' }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                color: '#00ffff',
                font: { family: 'Orbitron', weight: 'bold', size: 14 }
              },
              grid: { color: 'rgba(255,0,255,0.25)', lineWidth: 2.5 }
            },
            x: {
              ticks: {
                color: '#ff00ff',
                font: { family: 'Orbitron', weight: 'bold', size: 14 }
              },
              grid: { color: 'rgba(0,255,255,0.2)', lineWidth: 1.5 }
            }
          }
        }
      });
    })
    .catch(error => {
      console.error('Error loading chart:', error);
    });
}

// Load users
function loadUsers() {
  const container = document.getElementById('userList');
  container.innerHTML = '<div class="loading">Loading users...</div>';
  
  fetch('get_users.php')
    .then(res => {
      if (!res.ok) throw new Error('Failed to fetch users');
      return res.json();
    })
    .then(data => {
      if (!data || data.length === 0) {
        container.innerHTML = `
          <div class="empty-state">
            <i class="fa-solid fa-user-slash"></i>
            <p>No users found</p>
          </div>`;
        return;
      }
      
      let html = `
        <table class="table">
          <thead>
            <tr>
              <th>Username</th>
              <th>Role</th>
              <th>Joined</th>
            </tr>
          </thead>
          <tbody>`;
      
      data.forEach(u => {
        const initial = u.username ? u.username.charAt(0).toUpperCase() : 'U';
        const joinDate = u.created_at ? new Date(u.created_at).toLocaleDateString() : 'N/A';
        const roleClass = u.role === 'admin' ? 'role-admin' : 'role-user';
        const roleText = u.role === 'admin' ? '👑 ADMIN' : '👤 USER';
        
        html += `
          <tr>
            <td>
              <div class="user-info-cell">
                <div class="user-avatar">${initial}</div>
                <div class="user-details">
                  <div class="user-name">${u.username || 'Unknown'}</div>
                </div>
              </div>
            </td>
            <td>
              <span class="user-role-badge ${roleClass}">
                ${roleText}
              </span>
            </td>
            <td style="color:#bffcff;">${joinDate}</td>
          </tr>`;
      });
      
      html += '</tbody></table>';
      container.innerHTML = html;
    })
    .catch(error => {
      console.error('Error loading users:', error);
      container.innerHTML = `
        <div class="empty-state">
          <i class="fa-solid fa-exclamation-triangle"></i>
          <p>Error loading users. Please try again.</p>
        </div>`;
    });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
  showPage('dashboard');
  startAutoRefresh();
});

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
  if (refreshInterval) {
    clearInterval(refreshInterval);
  }
  if (topChart) {
    topChart.destroy();
  }
});
</script>

</body>
</html>