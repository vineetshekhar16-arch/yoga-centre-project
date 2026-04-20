<?php
session_start();
include("../config/db.php");

// Already logged in? redirect
if(isset($_SESSION['admin'])){
    header("Location: admin_dashboard.php");
    exit();
}

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // basic validation
    if(empty($username) || empty($password)){
        $error = "Please fill all fields!";
    } else {

        // escape input (basic security)
        $username = mysqli_real_escape_string($conn, $username);

        $query = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username'");
        $admin = mysqli_fetch_assoc($query);

        if($admin && password_verify($password, $admin['password'])){
            
            // secure session
            session_regenerate_id(true);

            $_SESSION['admin'] = $admin['username'];

            header("Location: admin_dashboard.php");
            exit();

        } else {
            $error = "Invalid Username or Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Yoga Centre</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(to right, #74ebd5, #9face6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 100%;
            max-width: 400px;
        }

        .card {
            border-radius: 15px;
        }

        .btn:hover {
            transform: scale(1.05);
            transition: 0.3s;
        }
    </style>
</head>

<body>

<!-- Back Button -->
<a href="../index.php" class="btn btn-light position-absolute top-0 start-0 m-3 shadow">
    ⬅ Back
</a>

<div class="login-box">
    <div class="card shadow p-4">

        <h3 class="text-center mb-3">
            <i class="fa-solid fa-user-shield"></i> Admin Login
        </h3>

        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

        <form method="POST">

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <button name="login" class="btn btn-dark w-100 rounded-pill">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </button>

        </form>

    </div>
</div>

</body>
</html>