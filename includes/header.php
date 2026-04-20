<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// FIXED BASE PATH (best practice)
$base = "/yoga-centre/";
?>
<?php
$notiCount = 0;

if(isset($_SESSION['user'])){
    $email = $_SESSION['user'];

    $noti = mysqli_query($conn,
    "SELECT COUNT(*) as total FROM notifications 
     WHERE user_email='$email' AND is_read=0");

    $row = mysqli_fetch_assoc($noti);
    $notiCount = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Yoga Centre</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 shadow">
    <a class="navbar-brand fw-bold" href="<?php echo $base; ?>index.php">
        Yoga Centre 🧘
    </a>

    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="nav">

        <div class="d-flex gap-2 align-items-center">

            <!-- Home -->
            <a href="<?php echo $base; ?>index.php" class="btn btn-light btn-sm">Home</a>

            <?php if(isset($_SESSION['admin'])){ ?>

                <!-- ADMIN -->
                <a href="<?php echo $base; ?>admin/admin_dashboard.php" class="btn btn-warning btn-sm">
                    Admin Panel
                </a>

                <a href="<?php echo $base; ?>admin/logout.php" class="btn btn-danger btn-sm">
                    Logout
                </a>

            <?php } elseif(isset($_SESSION['user'])){ ?>

                <!-- USER -->
                <a href="<?php echo $base; ?>dashboard.php" class="btn btn-success btn-sm">
                    Dashboard
                </a>

                <span class="badge bg-secondary">
                    👤 <?php echo $_SESSION['user']; ?>
                </span>

                <a href="<?php echo $base; ?>logout.php" class="btn btn-danger btn-sm">
                    Logout
                </a>
                <a href="notifications.php" class="btn btn-light position-relative"> 🔔<?php if($notiCount > 0){ ?>
                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                <?php echo $notiCount; ?>
                </span>
                <?php } ?>

                </a>

            <?php } else { ?>

                <!-- GUEST -->
                <a href="<?php echo $base; ?>login.php" class="btn btn-primary btn-sm">
                    Login
                </a>

                <a href="<?php echo $base; ?>signup.php" class="btn btn-success btn-sm">
                    Signup
                </a>

                <a href="<?php echo $base; ?>admin/admin_login.php" class="btn btn-warning btn-sm">
                    Admin
                </a>

            <?php } ?>

        </div>

    </div>
</nav>