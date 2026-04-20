<?php
include("../config/db.php");

$email = $_GET['email'];

// current status check
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT status FROM users WHERE email='$email'")
);

$newStatus = ($user['status'] == 'active') ? 'blocked' : 'active';

mysqli_query($conn,
"UPDATE users SET status='$newStatus' WHERE email='$email'");

header("Location: user_details.php");
?>

<h2>Block Users</h2>

<table border="1">
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="?block=<?php echo $row['id']; ?>">Block</a>
    </td>
</tr>
<?php } ?>
</table>