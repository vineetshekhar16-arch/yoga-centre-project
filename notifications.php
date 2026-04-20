<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];

$result = mysqli_query($conn,
"SELECT * FROM notifications 
 WHERE user_email='$email' 
 ORDER BY id DESC");

// mark as read
mysqli_query($conn,
"UPDATE notifications SET is_read=1 WHERE user_email='$email'");
?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">

<h3 class="mb-4">🔔 Notifications</h3>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<div class="card p-3 mb-2 shadow">

<p><?php echo $row['message']; ?></p>

<small class="text-muted">
<?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?>
</small>

</div>
<?php } ?>

<?php } else { ?>
<div class="alert alert-info">No notifications yet</div>
<?php } ?>

<a href="dashboard.php" class="btn btn-secondary mt-3">
⬅ Back to Dashboard
</a>

</div>

<?php include("includes/footer.php"); ?>