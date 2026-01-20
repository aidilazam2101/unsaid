<?php
session_start();
include "db.php";

/* ===== REDIRECT JIKA SUDAH LOGIN ===== */
if(isset($_SESSION['user_id'])){
    header("Location: ".($_SESSION['role']=="admin" ? "dashboard.php" : "home.php"));
    exit;
}

/* ===== HANDLE LOGIN ===== */
if($_SERVER['REQUEST_METHOD']=="POST"){
    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $login_role = $_POST['login_role'] ?? 'user';

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $user = $result->fetch_assoc();

        if(!password_verify($password,$user['password'])){
            $error = "❌ Wrong password";
        }
        elseif($user['role'] !== $login_role){
            $error = "❌ This account is not registered as $login_role";
        }
        else{
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            header("Location: ".($user['role']=="admin" ? "dashboard.php" : "home.php"));
            exit;
        }
    }else{
        $error = "❌ Account not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login • UNSAID</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
  background:#070710;
  font-family:'Orbitron','Roboto',sans-serif;
  color:#e6e6ff;
  height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  position:relative;
}

/* ===== BACKGROUND IMAGE ===== */
body::before{
  content:'';
  position:absolute;
  inset:0;
  background:url('images/bg.login.jpg') center/cover no-repeat;
  z-index:-2;
}
body::after{
  content:'';
  position:absolute;
  inset:0;
  backdrop-filter:blur(3px);
  z-index:-1;
}

/* ===== CARD ===== */
.card{
  width:420px;
  padding:40px;
  border-radius:28px;
  background:rgba(20,20,35,.85);
  box-shadow:0 0 30px rgba(0,255,255,.3),
              0 0 30px rgba(255,0,255,.3);
  text-align:center;
}

/* ===== BRAND ===== */
.brand{
  font-size:2.4rem;
  font-weight:900;
  color:#00ffff;
  text-shadow:0 0 12px #00ffff,0 0 20px #ff00ff;
  margin-bottom:25px;
}

/* ===== ROLE SELECT ===== */
.role-select{
  display:flex;
  gap:15px;
  margin-bottom:20px;
}
.role-btn{
  flex:1;
  padding:12px;
  border-radius:18px;
  border:2px solid #00ffff;
  background:#05050c;
  color:#00ffff;
  font-weight:900;
  cursor:pointer;
  transition:.3s;
}
.role-btn.active{
  background:linear-gradient(90deg,#00ffff,#ff00ff);
  color:black;
  box-shadow:0 0 20px #ff00ff;
}

/* ===== INPUT ===== */
input{
  width:100%;
  padding:14px;
  margin-bottom:12px;
  border-radius:12px;
  border:none;
  background:#05050c;
  color:white;
  box-shadow:inset 0 0 8px #00ffff50;
}

/* ===== BUTTON ===== */
button{
  width:100%;
  padding:14px;
  border:none;
  border-radius:18px;
  font-weight:900;
  background:linear-gradient(90deg,#00ffff,#ff00ff);
  cursor:pointer;
}
button:hover{
  box-shadow:0 0 25px #ff00ff,0 0 25px #00ffff;
}

/* ===== REGISTER ===== */
.register{
  margin-top:18px;
  font-size:.85rem;
  color:#aaa;
}
.register a{
  color:#00ffff;
  text-decoration:none;
  font-weight:700;
}
.register a:hover{
  text-shadow:0 0 6px #00ffff;
}

/* ===== ERROR ===== */
.error{
  margin-top:15px;
  color:#ff7777;
}
</style>
</head>

<body>

<div class="card">
  <div class="brand">UNSAID</div>

  <form method="POST">
    <input type="hidden" name="login_role" id="login_role" value="user">

    <div class="role-select">
      <div class="role-btn active" onclick="setRole('user')">USER</div>
      <div class="role-btn" onclick="setRole('admin')">ADMIN</div>
    </div>

    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">LOGIN</button>
  </form>

  <div class="register">
    New user? <a href="register.php">Register here</a>
  </div>

  <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>
</div>

<script>
function setRole(role){
  document.getElementById("login_role").value = role;
  document.querySelectorAll(".role-btn").forEach(btn=>{
    btn.classList.remove("active");
  });
  event.target.classList.add("active");
}
</script>

</body>
</html>
