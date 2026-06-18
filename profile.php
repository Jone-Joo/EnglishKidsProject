<?php 
include 'includes/db.php'; 
include 'includes/functions.php'; 
// هنا نفترض أن المستخدم مسجل دخول، لو مش مسجل نرجعه للوجن
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); }
$uid = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $uid"));
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="overlay">
    <div class="card" style="background:#fff9c4;">
        <h1>بطل LingoStar: <?php echo $user['full_name']; ?> 🏆</h1>
        <div style="font-size:2rem;">رصيد نجومك: ⭐ <?php echo $user['stars_count']; ?></div>
        <br>
        <a href="levels.php" class="btn-main">اذهب للدروس 🎮</a>
    </div>
</div>