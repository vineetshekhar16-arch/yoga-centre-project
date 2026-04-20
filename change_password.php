<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];

if(isset($_POST['change'])){
    $old = $_POST['old'];
    $new = $_POST['new'];

    $user = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT * FROM users WHERE email='$email'")
    );

    if(password_verify($old, $user['password'])){
        $hashed = password_hash($new, PASSWORD_DEFAULT);

        mysqli_query($conn,
            "UPDATE users SET password='$hashed' WHERE email='$email'"
        );

        $msg = "Password updated successfully!";
    } else {
        $error = "Wrong old password!";
    }
}
?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">

<div class="card shadow p-4 col-md-5 mx-auto">

    <h4 class="text-center fw-bold mb-4">
        🔐 Change Password
    </h4>

    <?php if(isset($msg)){ ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php } ?>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <label class="fw-semibold">Old Password</label>
        <input type="password" name="old" 
        class="form-control mb-3" placeholder="Enter old password" required>

        <label class="fw-semibold">New Password</label>
        <input type="password" name="new" 
        class="form-control mb-4" placeholder="Enter new password" required>

        <button class="btn btn-primary w-100 py-2 fw-semibold" name="change">
            Update Password
        </button>

    </form>

    <a href="dashboard.php" class="btn btn-secondary w-100 mt-3">
        ⬅ Back to Dashboard
    </a>

</div>

</div>

<?php include("includes/footer.php"); ?>