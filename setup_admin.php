<?php
session_start();
include "db.php";

// Password baru untuk admin
$new_password = "Admin@123";

// Hash password baru
$hash = password_hash($new_password, PASSWORD_DEFAULT);

// Nama admin
$admin_username = "admin";

// Cek admin dah wujud atau belum
$stmt = $conn->prepare("SELECT id FROM users WHERE username=?");
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0){
    // Update password admin
    $stmt = $conn->prepare("UPDATE users SET password=? , role='admin' WHERE username=?");
    $stmt->bind_param("ss", $hash, $admin_username);
    $stmt->execute();
    echo "✅ Admin password updated! Username: admin | Password: Admin@123";
}else{
    // Buat admin baru
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?,?,?)");
    $role = "admin";
    $stmt->bind_param("sss", $admin_username, $hash, $role);
    $stmt->execute();
    echo "✅ Admin account created! Username: admin | Password: Admin@123";
}
?>
