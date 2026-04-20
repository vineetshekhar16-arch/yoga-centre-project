<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$query = "SELECT * FROM users WHERE 1";

if($search){
    $query .= " AND (name LIKE '%$search%' OR email LIKE '%$search%')";
}

if($status){
    $query .= " AND status='$status'";
}

$result = mysqli_query($conn, $query);
?>

<?php include("../includes/header.php"); ?>

<div class="container mt-5">

<h2 class="text-center fw-bold mb-4">👤 User Details</h2>

<!-- SEARCH -->
<form class="row g-2 mb-4">
<input type="text" name="search" class="form-control col" placeholder="Search user...">

<select name="status" class="form-control col">
<option value="">All</option>
<option value="active">Active</option>
<option value="blocked">Blocked</option>
</select>

<button class="btn btn-primary col-auto">Search</button>
</form>

<div class="row g-4">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="col-md-6">
<div class="card p-4 shadow">

<div class="d-flex justify-content-between">
<h5><?php echo $row['name'] ?? 'User'; ?></h5>

<span class="badge 
<?php echo (($row['status'] ?? 'active')=='active') ? 'bg-success':'bg-danger'; ?>">
<?php echo ucfirst($row['status'] ?? 'active'); ?>
</span>

</div>

<hr>

<p><b>Email:</b> <?php echo $row['email'] ?? 'N/A'; ?></p>
<p><b>Age:</b> <?php echo $row['age'] ?? 'N/A'; ?></p>
<p><b>Goal:</b> <?php echo $row['aim'] ?? 'N/A'; ?></p>

<div class="d-flex justify-content-between mt-2">
<a href="view_user_profile.php?email=<?php echo $row['email']; ?>" class="btn btn-sm btn-primary">View</a>
<a href="block_users.php?email=<?php echo $row['email']; ?>" class="btn btn-sm btn-danger">Block</a>
</div>

</div>
</div>

<?php } ?>

</div>

</div>

<?php include("../includes/footer.php"); ?>