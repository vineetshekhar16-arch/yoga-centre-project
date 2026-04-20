<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// Update plan
if(isset($_POST['update'])){
    $id = $_POST['user_id'];
    $plan = $_POST['plan'];

    mysqli_query($conn, "UPDATE users SET plan='$plan' WHERE id='$id'");
}

// Fetch users
$result = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #f8f9fa;
        }

        .card {
            border-radius: 15px;
        }

        table {
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <h2 class="mb-4"><i class="fa-solid fa-users"></i> All Users</h2>

    <div class="card shadow p-3">

        <div class="table-responsive">
            <table class="table table-hover text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Plan</th>
                        <th>Change Plan</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                while($row = mysqli_fetch_assoc($result)){
                ?>

                    <tr>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <span class="badge bg-info text-dark">
                                <?php echo $row['plan']; ?>
                            </span>
                        </td>

                        <td>
                            <form method="POST" class="d-flex justify-content-center gap-2">

                                <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">

                                <select name="plan" class="form-select w-auto">
                                    <option <?php if($row['plan']=="Basic") echo "selected"; ?>>Basic</option>
                                    <option <?php if($row['plan']=="Premium") echo "selected"; ?>>Premium</option>
                                    <option <?php if($row['plan']=="Pro") echo "selected"; ?>>Pro</option>
                                </select>

                                <button class="btn btn-success btn-sm" name="update">
                                    <i class="fa-solid fa-pen"></i>
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

    <a href="admin_dashboard.php" class="btn btn-secondary mt-3">
        ⬅ Back
    </a>

</div>

</body>
</html>