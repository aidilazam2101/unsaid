<?php
session_start();
include "db.php";

if(!isset($_SESSION['role']) || $_SESSION['role']!='admin') {
  exit(json_encode(['error'=>'Unauthorized']));
}

$action = $_GET['action'] ?? '';

if($action === 'stats'){
  $total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'] ?? 0;
  $total_confessions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM confessions"))['c'] ?? 0;
  $pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM confessions WHERE status='pending'"))['c'] ?? 0;
  $approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM confessions WHERE status='approved'"))['c'] ?? 0;
  $new_users_7d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"))['c'] ?? 0;
  
  echo json_encode([
    'total_users' => (int)$total_users,
    'total_confessions' => (int)$total_confessions,
    'pending_confessions' => (int)$pending,
    'approved_confessions' => (int)$approved,
    'new_users_7d' => (int)$new_users_7d
  ]);
}

elseif($action === 'confessions'){
  $query = "
    SELECT c.id, c.text, c.status, c.created_at, u.username
    FROM confessions c
    JOIN users u ON c.user_id = u.id
    WHERE c.status='pending'
    ORDER BY c.created_at DESC
  ";
  
  $result = mysqli_query($conn, $query);
  
  if(!$result){
    echo json_encode(['error' => 'Query failed: ' . mysqli_error($conn)]);
    exit;
  }
  
  $data = [];
  while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
  }
  echo json_encode($data);
}

elseif($action === 'users'){
  $query = "
    SELECT u.id, u.username, u.email, u.role, u.created_at,
    (SELECT COUNT(*) FROM confessions WHERE user_id=u.id) as confession_count
    FROM users u
    ORDER BY u.created_at DESC
  ";
  
  $result = mysqli_query($conn, $query);
  
  if(!$result){
    echo json_encode(['error' => 'Query failed: ' . mysqli_error($conn)]);
    exit;
  }
  
  $data = [];
  while($row = mysqli_fetch_assoc($result)){
    $row['confession_count'] = (int)($row['confession_count'] ?? 0);
    $data[] = $row;
  }
  
  header('Content-Type: application/json');
  echo json_encode($data);
}

elseif($action === 'approve'){
  $id = intval($_GET['id'] ?? 0);
  if($id > 0){
    mysqli_query($conn, "UPDATE confessions SET status='approved' WHERE id=$id");
    echo json_encode(['success'=>true, 'message'=>'✅ Approved!']);
  } else {
    echo json_encode(['success'=>false, 'message'=>'Invalid ID']);
  }
}

elseif($action === 'reject'){
  $id = intval($_GET['id'] ?? 0);
  if($id > 0){
    mysqli_query($conn, "DELETE FROM confessions WHERE id=$id");
    echo json_encode(['success'=>true, 'message'=>'❌ Rejected!']);
  } else {
    echo json_encode(['success'=>false, 'message'=>'Invalid ID']);
  }
}

elseif($action === 'recent'){
  $activity = [];
  $result = mysqli_query($conn, "
    SELECT 'New User' as type, CONCAT('User ', u.username, ' joined') as description, u.created_at as time
    FROM users u
    WHERE u.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
    ORDER BY u.created_at DESC
    LIMIT 10
  ");
  
  if($result){
    while($row = mysqli_fetch_assoc($result)){
      $activity[] = $row;
    }
  }
  
  $top5_result = mysqli_query($conn, "
    SELECT u.username, COUNT(*) as posts
    FROM confessions c
    JOIN users u ON c.user_id = u.id
    WHERE c.status='approved'
    GROUP BY c.user_id
    ORDER BY posts DESC
    LIMIT 5
  ");
  
  $top5 = [];
  if($top5_result){
    while($row = mysqli_fetch_assoc($top5_result)){
      $row['posts'] = (int)$row['posts'];
      $top5[] = $row;
    }
  }
  
  header('Content-Type: application/json');
  echo json_encode(['activity' => $activity, 'top5' => $top5]);
}
?>