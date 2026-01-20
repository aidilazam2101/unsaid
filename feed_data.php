<?php
// Dalam bahagian PHP yang display cards, update kepada:

$user_id = $_SESSION['user_id'];

$sql = "SELECT c.*, u.username,
        (SELECT COUNT(*) FROM confession_likes WHERE confession_id = c.id AND user_id = ?) as user_liked,
        (SELECT COUNT(*) FROM confession_views WHERE confession_id = c.id AND user_id = ?) as user_viewed
        FROM confessions c 
        JOIN users u ON c.user_id = u.id 
        WHERE status='approved'
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows>0){
    while($row=$result->fetch_assoc()){
        $confession_id = $row['id'];
        $likes = $row['likes'] ?? 0;
        $views = $row['views'] ?? 0;
        $user_liked = $row['user_liked'] > 0;
        $user_viewed = $row['user_viewed'] > 0;
        
        echo '<div class="card" data-category="'.$row['category'].'" data-id="'.$confession_id.'">';
        echo '<span class="category">'.$row['category'].'</span>';
        echo '<p>'.nl2br(htmlspecialchars($row['text'])).'</p>';
        echo '<div class="timestamp">By '.htmlspecialchars($row['username']).' • '.date("d M Y, H:i",strtotime($row['created_at'])).'</div>';
        
        echo '<div class="card-footer">';
        echo '<div class="card-stats">';
        echo '<div class="stat-box">💜 <span>'.$likes.'</span> Likes</div>';
        echo '<div class="stat-box">👁️ <span>'.$views.'</span> Views</div>';
        echo '</div>';
        
        echo '<div class="reactions">';
        
        // Like button - add 'liked' class if already liked and disabled attribute
        $likeClass = $user_liked ? 'like-btn liked' : 'like-btn';
        $likeDisabled = $user_liked ? 'disabled' : '';
        echo '<span class="'.$likeClass.'" data-id="'.$confession_id.'" onclick="likeClick(this)" '.$likeDisabled.'>💜 '.($user_liked ? 'Liked' : 'Like').'</span>';
        
        // View button - add 'viewed' class if already viewed and disabled attribute
        $viewClass = $user_viewed ? 'view-btn-custom viewed' : 'view-btn-custom';
        $viewDisabled = $user_viewed ? 'disabled' : '';
        echo '<span class="'.$viewClass.'" data-id="'.$confession_id.'" onclick="viewClick(this)" '.$viewDisabled.'>👁️ '.($user_viewed ? 'Viewed' : 'View').'</span>';
        
        echo '<span class="reaction-btn-custom" onclick="reactClick(this)">🤝 Relate</span>';
        echo '<span class="reaction-btn-custom" onclick="reactClick(this)">✨ Inspire</span>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
    }
}else{
    echo '<p style="text-align:center;color:#888;font-size:1.2rem;">No confessions yet. Be the first to share! 💫</p>';
}
?>