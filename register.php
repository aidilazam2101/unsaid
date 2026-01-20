<?php
session_start();
include "db.php";

// Kalau dah login, redirect
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "❌ All fields are required";
    } else {

        // Check username / email
        $check = $conn->prepare(
            "SELECT id FROM users WHERE username = ? OR email = ?"
        );
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "❌ Username or Email already exists";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $avatar = "default.png";
            $role   = "user";

            // Insert user
            $stmt = $conn->prepare(
                "INSERT INTO users (username, email, password, avatar, role)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->bind_param(
                "sssss",
                $username,
                $email,
                $hashedPassword,
                $avatar,
                $role
            );

            if ($stmt->execute()) {

                // ❌ TIADA AUTO LOGIN
                echo "<script>
                    alert('✅ Registration successful. Please login.');
                    window.location='login.php';
                </script>";
                exit;

            } else {
                $error = "❌ Registration failed. Try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - UNSAID</title>

<style>
*{box-sizing:border-box;}
body{
    background:#0a0a0f;
    font-family:'Orbitron','Roboto',sans-serif;
    color:#e0e0ff;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
form{
    background:#11111a;
    padding:35px;
    border-radius:22px;
    width:360px;
    text-align:center;
    box-shadow:0 0 35px #ff00ff;
}
h2{margin-bottom:25px;}
input{
    width:100%;
    margin:12px 0;
    padding:12px;
    border-radius:14px;
    border:1px solid #00ffff;
    background:#0a0a0f;
    color:white;
}
button{
    width:100%;
    padding:12px;
    margin-top:18px;
    border:none;
    border-radius:14px;
    background:linear-gradient(90deg,#00ffff,#ff00ff);
    color:black;
    font-weight:900;
    cursor:pointer;
}
button:hover{
    box-shadow:0 0 20px #00ffff,0 0 35px #ff00ff;
    transform:translateY(-2px);
}
.error{
    background:rgba(255,0,0,.15);
    color:#ff6666;
    padding:10px;
    border-radius:12px;
    margin-bottom:15px;
}
a{
    color:#00ffff;
    text-decoration:none;
}
a:hover{text-decoration:underline;}
</style>
</head>

<body>

<form method="POST" autocomplete="off">
    <h2>📝 Register</h2>

    <?php if(!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <input type="text" name="username" placeholder="Username" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="password" name="password" placeholder="Password" required>

    <button type="submit">REGISTER</button>

    <p style="margin-top:18px;">
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</form>

</body>
</html>
