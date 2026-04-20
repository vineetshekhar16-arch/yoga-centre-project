<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// users fetch
$users = mysqli_query($conn, "SELECT email FROM users");

if(isset($_POST['upload'])){
    $diet = mysqli_real_escape_string($conn, $_POST['diet']);
    $user_email = $_POST['user_email'];

    mysqli_query($conn,
        "INSERT INTO diet(diet_text, user_email)
         VALUES('$diet','$user_email')"
    );

    $msg = "Diet assigned successfully!";
}
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-5">
    <div class="card p-4 shadow col-md-6 mx-auto">

        <h4 class="mb-3">🥗 Upload Diet</h4>

        <?php if(isset($msg)){ ?>
            <div class="alert alert-success"><?php echo $msg; ?></div>
        <?php } ?>

        <form method="POST">

            <label>Select User</label>
            <select name="user_email" class="form-control mb-3" required>
                <option value="">Select user</option>
                <?php while($u = mysqli_fetch_assoc($users)){ ?>
                    <option value="<?php echo $u['email']; ?>">
                        <?php echo $u['email']; ?>
                    </option>
                <?php } ?>
            </select>

            <textarea name="diet" class="form-control mb-3"
                placeholder="Enter diet plan..." required></textarea>

            <button name="upload" class="btn btn-success w-100 rounded-pill">
                Upload Diet
            </button>

        </form>

    </div>
</div>

<?php include("../includes/footer.php"); ?>