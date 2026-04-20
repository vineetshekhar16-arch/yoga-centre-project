<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$email = $_GET['email'];

// USER
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE email='$email'")
);

// DIET HISTORY
$diets = mysqli_query($conn,
"SELECT * FROM diet WHERE user_email='$email' ORDER BY id DESC");

// QUERIES
$queries = mysqli_query($conn,
"SELECT * FROM queries WHERE user_email='$email' ORDER BY id DESC");

// WATER
$water = mysqli_query($conn,
"SELECT * FROM water WHERE user_email='$email' ORDER BY id DESC");

// VIDEOS
$videos = mysqli_query($conn,
"SELECT * FROM videos 
 WHERE user_email='$email' 
    OR plan='{$user['plan']}'");
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-5">

<h2 class="fw-bold mb-4">👤 User Profile</h2>

<!-- USER INFO -->
<div class="card p-4 shadow mb-4">

<div class="d-flex justify-content-between">
<h4><?php echo $user['name']; ?></h4>

<span class="badge 
<?php echo ($user['status']=='active') ? 'bg-success' : 'bg-danger'; ?>">
<?php echo ucfirst($user['status']); ?>
</span>
</div>

<hr>

<div class="row">

<div class="col-md-3"><b>Email:</b><br><?php echo $user['email']; ?></div>
<div class="col-md-2"><b>Age:</b><br><?php echo $user['age']; ?></div>
<div class="col-md-2"><b>Gender:</b><br><?php echo $user['gender']; ?></div>
<div class="col-md-2"><b>Height:</b><br><?php echo $user['height']; ?> cm</div>
<div class="col-md-2"><b>Weight:</b><br><?php echo $user['weight']; ?> kg</div>
<div class="col-md-1"><b>Plan:</b><br><?php echo $user['plan']; ?></div>

</div>

</div>

<!-- DIET -->
<div class="card p-4 shadow mb-4">
<h5>🥗 Diet History</h5>

<?php while($d = mysqli_fetch_assoc($diets)){ ?>
<div class="border-bottom mb-2 pb-2">
<?php echo $d['diet_text']; ?>
</div>
<?php } ?>

</div>

<!-- QUERIES -->
<div class="card p-4 shadow mb-4">
<h5>💬 Queries</h5>

<?php while($q = mysqli_fetch_assoc($queries)){ ?>
<div class="border-bottom mb-2 pb-2">

<p><b>Q:</b> <?php echo $q['message']; ?></p>

<p>
Status:
<span class="badge 
<?php echo ($q['status']=='resolved') ? 'bg-success' : 'bg-warning text-dark'; ?>">
<?php echo $q['status']; ?>
</span>
</p>

<?php if($q['reply']){ ?>
<p class="text-success"><b>Reply:</b> <?php echo $q['reply']; ?></p>
<?php } ?>

</div>
<?php } ?>

</div>

<!-- WATER -->
<div class="card p-4 shadow mb-4">
<h5>💧 Water History</h5>

<?php while($w = mysqli_fetch_assoc($water)){ ?>
<div class="border-bottom mb-2 pb-2">
<?php echo $w['glasses']; ?> glasses
</div>
<?php } ?>

</div>

<!-- VIDEOS -->
<div class="card p-4 shadow mb-4">
<h5>🎥 Videos Assigned</h5>

<div class="row">
<?php while($v = mysqli_fetch_assoc($videos)){ ?>
<div class="col-md-4 mb-3">

<div class="card p-2 shadow-sm">
<h6 class="text-center"><?php echo $v['title']; ?></h6>

<iframe width="100%" height="180"
src="<?php echo $v['video_url']; ?>"
frameborder="0" allowfullscreen></iframe>

</div>

</div>
<?php } ?>
</div>

</div>

<div class="text-center">
<a href="user_details.php" class="btn btn-secondary">
⬅ Back
</a>
</div>

</div>

<?php include("../includes/footer.php"); ?>