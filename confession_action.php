<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role']!="admin"){
    exit("❌ Access denied");
}

$action = $_GET['action'] ?? '';

if($action=="load"){
    $sql = "SELECT c.*, u.username FROM confessions c JOIN users u ON c.user_id=u.id WHERE status='pending' ORDER BY created_at DESC";
    $result = $conn->query($sql);
    if($result->num_rows>0){
        while($row=$result->fetch_assoc()){
            echo '<div class="card">';
            echo '<p><span class="status">['.$row['category'].']</span> '.$row['text'].'</p>';
            echo '<p>By: '.$row['username'].' | '.$row['created_at'].'</p>';
            echo '<button onclick="actionConfession('.$row['id'].',\'approve\')">✅ Approve</button>';
            echo '<button onclick="actionConfession('.$row['id'].',\'delete\')">❌ Delete</button>';
            echo '</div>';
        }
    } else {
        echo '<p>No pending confessions.</p>';
    }
    exit;
}

if($action=="approve" || $action=="delete"){
    $id = intval($_GET['id']);
    $status = $action=="approve" ? "approved" : "deleted";
    $stmt = $conn->prepare("UPDATE confessions SET status=? WHERE id=?");
    $stmt->bind_param("si",$status,$id);
    if($stmt->execute()) echo "✅ Confession $status!";
    else echo "❌ Failed to update.";
    exit;
}
?>
