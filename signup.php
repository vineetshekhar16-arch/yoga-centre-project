<?php
$selected_plan = isset($_GET['plan']) ? $_GET['plan'] : "";

include("config/db.php");

if(isset($_POST['signup'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $plan = $_POST['plan'];

    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $aim = $_POST['aim'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    // ---------------- VALIDATION ----------------

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email format!";
    }
    elseif(strlen($password) < 6){
        $error = "Password must be at least 6 characters!";
    }
    else{

        // check if user exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){
            $error = "Email already registered!";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users
            (name,email,password,plan,age,gender,aim,height,weight)
            VALUES
            ('$name','$email','$hashed','$plan','$age','$gender','$aim','$height','$weight')";

            if(mysqli_query($conn, $query)){
                $success = "Registration successful! Please login.";
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup - Yoga Centre</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(to right, #74ebd5, #9face6);
        }

        .signup-box {
            max-width: 450px;
            margin: auto;
            margin-top: 40px;
        }

        .card {
            border-radius: 15px;
        }
    </style>
</head>

<body>

<a href="index.php" class="btn btn-light position-absolute top-0 start-0 m-3">
    ⬅ Back
</a>

<div class="signup-box">
<div class="card shadow p-4">

<h3 class="text-center mb-4">🧘 Signup</h3>

<?php if(isset($success)){ ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<?php if(isset($error)){ ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Name" required>

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<select name="plan" class="form-control mb-2">
<option value="Basic" <?php if($selected_plan=="Basic") echo "selected"; ?>>Basic</option>
<option value="Premium" <?php if($selected_plan=="Premium") echo "selected"; ?>>Premium</option>
<option value="Pro" <?php if($selected_plan=="Pro") echo "selected"; ?>>Pro</option>
</select>

<input type="number" name="age" class="form-control mb-2" placeholder="Age" required>

<select name="gender" class="form-control mb-2">
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>

<select name="aim" class="form-control mb-2">
<option>Weight Loss</option>
<option>Muscle Gain</option>
<option>Maintain Fitness</option>
<option>Flexibility</option>
</select>

<input type="number" name="height" class="form-control mb-2" placeholder="Height (cm)" required>

<input type="number" name="weight" class="form-control mb-3" placeholder="Weight (kg)" required>

<button class="btn btn-success w-100 rounded-pill" name="signup">
    <i class="fa-solid fa-user-plus"></i> Signup
</button>

</form>

<p class="text-center mt-3">
Already have an account? <a href="login.php">Login</a>
</p>

</div>
</div>

</body>
</html>