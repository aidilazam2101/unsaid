<?php
session_start();
include "db.php";

// Query untuk ambil semua users (dengan email)
$sql = "SELECT id, username, email, role, created_at 
        FROM users 
        ORDER BY created_at DESC";

$result = $conn->query($sql);

$data = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($data);
?>
