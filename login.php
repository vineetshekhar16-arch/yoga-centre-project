<?php
session_start();
include("config/db.php");

if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user['email'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "❌ Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Yoga Centre</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: linear-gradient(to right, #74ebd5, #9face6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 380px;
        }

        .card {
            border-radius: 18px;
        }
    </style>
</head>

<body>

<!-- BACK BUTTON -->
<a href="index.php" class="btn btn-light position-absolute top-0 start-0 m-3">
    ⬅ Back to Home
</a>

<div class="login-box">
    <div class="card shadow p-4">

        <h3 class="text-center mb-4 fw-bold">
            🧘 Login
        </h3>

        <?php if(isset($error)){ ?>
            <div class="alert alert-danger text-center">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <button name="login" class="btn btn-primary w-100 rounded-pill">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </button>

        </form>

        <p class="text-center mt-3">
            Don't have an account? <a href="signup.php">Signup</a>
        </p>

    </div>
</div>

</body>
</html>