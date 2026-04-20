<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// fetch users
$users = mysqli_query($conn, "SELECT email FROM users");

if(isset($_POST['add'])){
    $title = $_POST['title'];
    $url = $_POST['url'];
    $user_email = $_POST['user_email'];

    mysqli_query($conn, "INSERT INTO videos(title, video_url, user_email)
    VALUES('$title','$url','$user_email')");

    $msg = "✅ Video assigned successfully!";
}
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow p-4">

                <h3 class="text-center mb-4 fw-bold">
                    🎥 Add Video for User
                </h3>

                <?php if(isset($msg)){ ?>
                    <div class="alert alert-success text-center"><?php echo $msg; ?></div>
                <?php } ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Video Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">YouTube Embed URL</label>
                        <input type="text" name="url" class="form-control" placeholder="https://www.youtube.com/embed/..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select User</label>
                        <select name="user_email" class="form-control" required>
                            <option value="">-- Select User --</option>

                            <?php while($u = mysqli_fetch_assoc($users)){ ?>
                                <option value="<?php echo $u['email']; ?>">
                                    <?php echo $u['email']; ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <button class="btn btn-dark w-100 rounded-pill" name="add">
                        Upload Video
                    </button>

                </form>

            </div>

            <a href="admin_dashboard.php" class="btn btn-secondary mt-3">
                ⬅ Back to Dashboard
            </a>

        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>