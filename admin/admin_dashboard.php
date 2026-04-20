<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// ANALYTICS
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM users"))['t'];
$activeUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM users WHERE status='active'"))['t'];
$totalQueries = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM queries"))['t'];
$totalVideos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM videos"))['t'];
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-5">

<h2 class="text-center fw-bold mb-4">⚙️ Admin Dashboard</h2>

<!-- ANALYTICS -->
<div class="row g-3 mb-4 text-center">

<div class="col-md-3">
<div class="card p-3 shadow">
👥 Users
<h4><?php echo $totalUsers; ?></h4>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 shadow">
✅ Active
<h4><?php echo $activeUsers; ?></h4>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 shadow">
💬 Queries
<h4><?php echo $totalQueries; ?></h4>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 shadow">
🎥 Videos
<h4><?php echo $totalVideos; ?></h4>
</div>
</div>

</div>

<!-- MAIN GRID -->
<div class="row g-4 justify-content-center">

<!-- ROW 1 -->
<div class="col-md-4">
<div class="card p-4 text-center shadow">
<h5>👥 User Management</h5>
<a href="view_users.php" class="btn btn-primary w-100">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center shadow">
<h5>📋 User Details</h5>
<a href="user_details.php" class="btn btn-info w-100">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center shadow">
<h5>🎥 Upload Video</h5>
<a href="add_video.php" class="btn btn-success w-100">Open</a>
</div>
</div>

<!-- ROW 2 -->
<div class="col-md-4">
<div class="card p-4 text-center shadow">
<h5>🥗 Upload Diet</h5>
<a href="upload_diet.php" class="btn btn-success w-100">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center shadow">
<h5>🚫 Block Users</h5>
<a href="block_users.php" class="btn btn-danger w-100">Open</a>
</div>
</div>

<div class="col-md-4">
<div class="card p-4 text-center shadow">
<h5>🎥 Zoom Sessions</h5>
<a href="zoom.php" class="btn btn-dark w-100">Open</a>
</div>
</div>

<!-- ROW 3 -->
<div class="col-md-4">
<div class="card p-4 text-center shadow">
<h5>💬 User Queries</h5>
<a href="queries.php" class="btn btn-warning w-100">Open</a>
</div>
</div>

</div>

</div>

<?php include("../includes/footer.php"); ?>