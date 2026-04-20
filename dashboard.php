<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];

// USER DATA
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE email='$email'")
);

// BMI
$bmi = 0;
if(!empty($user['height']) && !empty($user['weight'])){
    $bmi = $user['weight'] / (($user['height']/100) * ($user['height']/100));
}

// WATER
if(isset($_POST['save_water'])){
    $water = intval($_POST['water']);
    mysqli_query($conn,
        "INSERT INTO water(user_email, glasses) VALUES('$email','$water')");
}

$water_data = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT SUM(glasses) as total FROM water WHERE user_email='$email'")
);

$total_water = $water_data['total'] ?? 0;
$percent = min(100, ($total_water / 8) * 100);

// AI DIET
function generateDiet($user, $bmi){
    $aim = strtolower($user['aim']);

    if($aim == "weight loss"){
        return "<ul>
        <li>🌅 Warm water + lemon</li>
        <li>🍎 Oats + fruits</li>
        <li>🥙 Salad + roti + dal</li>
        <li>🍵 Green tea</li>
        <li>🍲 Soup dinner</li>
        </ul>";
    }

    return "<p>Balanced diet recommended</p>";
}

// LATEST DIET
$diet = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM diet WHERE user_email='$email' ORDER BY id DESC LIMIT 1")
);

// DIET HISTORY
$dietHistory = mysqli_query($conn,
    "SELECT * FROM diet WHERE user_email='$email' ORDER BY id DESC LIMIT 5"
);

// USER-WISE VIDEOS
$plan = $user['plan'];

$videos = mysqli_query($conn,
"SELECT * FROM videos 
 WHERE plan='$plan'
    OR plan='Basic'
    OR user_email='$email'
 ORDER BY id DESC");

// USER QUERIES
$myQueries = mysqli_query($conn,
"SELECT * FROM queries WHERE user_email='$email' ORDER BY id DESC");

?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">

<h2 class="fw-bold mb-1">👋 Welcome, <?php echo $user['name']; ?></h2>
<p class="text-muted">Stay consistent with your fitness journey 💪</p>

<!-- PROFILE -->
<div class="card p-4 shadow mb-4">
<h5>👤 Your Profile</h5>

<div class="row text-center">
<div class="col-md-2"><strong>Age</strong><br><?php echo $user['age']; ?></div>
<div class="col-md-2"><strong>Gender</strong><br><?php echo $user['gender']; ?></div>
<div class="col-md-2"><strong>Height</strong><br><?php echo $user['height']; ?> cm</div>
<div class="col-md-2"><strong>Weight</strong><br><?php echo $user['weight']; ?> kg</div>
<div class="col-md-2"><strong>Goal</strong><br><?php echo $user['aim']; ?></div>
<div class="col-md-2"><strong>BMI</strong><br><?php echo round($bmi,1); ?></div>
</div>
</div>

<!-- STATS -->
<div class="row g-4">

<div class="col-md-4">
<div class="card p-3 shadow text-center">
<h5>💧 Water</h5>
<h2 class="text-primary"><?php echo $total_water; ?> / 8</h2>
<div class="progress">
<div class="progress-bar bg-info" style="width: <?php echo $percent; ?>%">
<?php echo round($percent); ?>%
</div>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 shadow text-center">
<h5>📦 Plan</h5>
<h2><?php echo $user['plan']; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 shadow text-center">
<h5>🔥 Consistency</h5>
<h2 class="text-danger"><?php echo round($percent); ?>%</h2>
</div>
</div>

</div>

<!-- DIET -->
<div class="row mt-4 g-4">

<div class="col-md-6">
<div class="card p-4 shadow">
<h5>🥗 Diet</h5>

<?php
if($diet && $diet['diet_text']){
    echo $diet['diet_text'];
} else {
    echo generateDiet($user, $bmi);
}
?>

<!-- HISTORY -->
<h6 class="mt-3">📜 Diet History</h6>

<?php while($d = mysqli_fetch_assoc($dietHistory)){ ?>
<div class="border-bottom mb-2 pb-2">
<small class="text-muted">
<?php echo date("d M Y", strtotime($d['created_at'])); ?>
</small>
<div><?php echo $d['diet_text']; ?></div>
</div>
<?php } ?>

</div>
</div>

<!-- WATER -->
<div class="col-md-6">
<div class="card p-4 shadow">
<h5>💧 Add Water</h5>

<form method="POST">
<input type="number" name="water" class="form-control mb-2" required>
<button class="btn btn-primary w-100" name="save_water">Save</button>
</form>

</div>
</div>

</div>

<!-- VIDEOS -->
<div class="mt-5">
<h4>🎥 Your Sessions</h4>

<div class="row">
<?php while($v = mysqli_fetch_assoc($videos)){ ?>
<div class="col-md-4 mb-3">
<div class="card p-2 shadow">

<h6 class="text-center"><?php echo $v['title']; ?></h6>

<iframe width="100%" height="200"
src="<?php echo $v['video_url']; ?>"
frameborder="0" allowfullscreen></iframe>

</div>
</div>
<?php } ?>
</div>
</div>

<!-- QUERY STATUS -->
<div class="mt-5">
<h4>📩 Your Queries</h4>

<?php while($q = mysqli_fetch_assoc($myQueries)){ ?>
<div class="card p-3 mb-2">

<p><strong>Q:</strong> <?php echo $q['message']; ?></p>

<p><strong>Status:</strong>
<?php if($q['status']=="resolved"){ ?>
<span class="badge bg-success">Resolved</span>
<?php } else { ?>
<span class="badge bg-warning text-dark">Pending</span>
<?php } ?>
</p>

<?php if($q['reply']){ ?>
<p class="text-success"><strong>Reply:</strong> <?php echo $q['reply']; ?></p>
<?php } ?>

</div>
<?php } ?>

</div>

<!-- ACTION BUTTONS -->
<div class="d-flex gap-2 justify-content-center mt-4">
<a href="edit_profile.php" class="btn btn-dark">✏️ Edit Profile</a>
<a href="change_password.php" class="btn btn-warning">🔐 Change Password</a>
</div>

<div class="text-center mt-3">
<a href="ask_query.php" class="btn btn-warning">💬 Ask a Question</a>
</div>

</div>

<?php include("includes/footer.php"); ?>