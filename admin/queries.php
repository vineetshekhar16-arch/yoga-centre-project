<?php
session_start();
include("../config/db.php");

// admin check
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// reply logic
if(isset($_POST['reply'])){
    $id = intval($_POST['id']); // secure
    $reply = mysqli_real_escape_string($conn, $_POST['reply_text']);

    $update = mysqli_query($conn, "UPDATE queries SET reply='$reply', status='resolved' WHERE id='$id'");
    // user email fetch 
    $getUser = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT user_email FROM queries WHERE id='$id'")
    );

$user_email = $getUser['user_email'];

// notification insert
mysqli_query($conn,
"INSERT INTO notifications(user_email, message)
 VALUES('$user_email','Your query has been answered!')");

    if($update){
        $msg = "✅ Reply sent successfully!";
    } else {
        $msg = "❌ Failed to send reply!";
    }
}

// fetch queries
$result = mysqli_query($conn, "SELECT * FROM queries ORDER BY id DESC");
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-5">

    <h2 class="text-center fw-bold mb-4">
        💬 User Queries
    </h2>

    <?php if(isset($msg)){ ?>
        <div class="alert alert-info text-center"><?php echo $msg; ?></div>
    <?php } ?>

    <div class="row g-4">

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <div class="col-md-6">
            <div class="card shadow border-0 p-4 h-100">

                <h5 class="fw-bold mb-2">
                    👤 <?php echo !empty($row['name']) ? $row['name'] : "User"; ?>
                </h5>

                <p class="text-muted">
                    <?php echo $row['message']; ?>
                </p>

                <?php if(!empty($row['reply'])){ ?>
                    <div class="alert alert-success py-2">
                        <strong>Reply:</strong> <?php echo $row['reply']; ?>
                    </div>
                <?php } ?>

                <form method="POST" class="mt-2">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <textarea name="reply_text" class="form-control mb-2"
                        placeholder="Type your reply..." required></textarea>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill" name="reply">
                        <i class="fa-solid fa-paper-plane"></i> Send Reply
                    </button>
                </form>

            </div>
        </div>

        <?php } ?>

    </div>

    <div class="text-center mt-4">
        <a href="admin_dashboard.php" class="btn btn-secondary rounded-pill px-4">
            ⬅ Back to Dashboard
        </a>
    </div>

</div>

<?php include("../includes/footer.php"); ?>