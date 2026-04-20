<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['user'];

// user ka naam DB se lao
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT name FROM users WHERE email='$email'")
);

$name = $user['name'];

if(isset($_POST['send'])){
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn,
        "INSERT INTO queries(name, message, user_email)
         VALUES('$name','$message','$email')"
    );

    $success = "Query sent successfully!";
}
?>

<?php include("includes/header.php"); ?>

<div class="container mt-5">
    <div class="card p-4 shadow col-md-6 mx-auto">

        <h4 class="text-center mb-3">💬 Ask a Question</h4>

        <?php if(isset($success)){ ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <form method="POST">

            <textarea name="message" class="form-control mb-3"
                placeholder="Type your question..." required></textarea>

            <button class="btn btn-primary w-100 rounded-pill" name="send">
                Send
            </button>

        </form>

    </div>
</div>

<?php include("includes/footer.php"); ?>