<?php
include("../config/db.php");

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

mysqli_query($conn, "DELETE FROM admins"); // optional reset

mysqli_query($conn, "INSERT INTO admins(username,password) 
VALUES('$username','$password')");

echo "Admin Created!";
?>