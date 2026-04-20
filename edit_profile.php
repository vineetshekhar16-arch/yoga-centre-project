<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];

$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM users WHERE email='$email'")
);

if(isset($_POST['update'])){
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $aim = $_POST['aim'];

    mysqli_query($conn,
        "UPDATE users SET 
        age='$age',
        gender='$gender',
        height='$height',
        weight='$weight',
        aim='$aim'
        WHERE email='$email'"
    );

    $msg = "Profile updated!";
}
?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">
<div class="card p-4 col-md-6 mx-auto shadow">

<h4>Edit Profile</h4>

<?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

<form method="POST">

<label class="fw-semibold">Age</label>
<input type="number" name="age" value="<?php echo $user['age']; ?>" 
class="form-control mb-3" placeholder="Enter your age">

<label class="fw-semibold">Gender</label>
<select name="gender" class="form-control mb-3">
<option value="Male" <?php if($user['gender']=="Male") echo "selected"; ?>>Male</option>
<option value="Female" <?php if($user['gender']=="Female") echo "selected"; ?>>Female</option>
<option value="Other" <?php if($user['gender']=="Other") echo "selected"; ?>>Other</option>
</select>

<label class="fw-semibold">Height (cm)</label>
<input type="number" name="height" value="<?php echo $user['height']; ?>" 
class="form-control mb-3" placeholder="e.g. 170">

<label class="fw-semibold">Weight (kg)</label>
<input type="number" name="weight" value="<?php echo $user['weight']; ?>" 
class="form-control mb-3" placeholder="e.g. 65">

<label class="fw-semibold">Your Goal</label>
<select name="aim" class="form-control mb-4">
<option value="Weight Loss" <?php if($user['aim']=="Weight Loss") echo "selected"; ?>>Weight Loss</option>
<option value="Muscle Gain" <?php if($user['aim']=="Muscle Gain") echo "selected"; ?>>Muscle Gain</option>
<option value="Maintain Fitness" <?php if($user['aim']=="Maintain Fitness") echo "selected"; ?>>Maintain Fitness</option>
<option value="Flexibility" <?php if($user['aim']=="Flexibility") echo "selected"; ?>>Flexibility</option>
</select>

<button class="btn btn-success w-100 py-2 fw-semibold" name="update">
    Update Profile
</button>

</form>
</div>
</div>

<?php include("includes/footer.php"); ?>