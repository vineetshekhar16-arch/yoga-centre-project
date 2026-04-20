<?php
session_start();
include("../config/db.php");

if(isset($_POST['create'])){
    $title = $_POST['title'];
    $link = $_POST['link'];
    $time = $_POST['time'];
    $plan = $_POST['plan'];

    mysqli_query($conn, "INSERT INTO sessions(title, session_link, session_time, plan)
    VALUES('$title','$link','$time','$plan')");
}
?>

<h2>Create Session</h2>

<form method="POST">
    <input name="title" placeholder="Title"><br><br>
    <input name="link" placeholder="Zoom/Meet Link"><br><br>
    <input type="datetime-local" name="time"><br><br>

    <select name="plan">
        <option>Basic</option>
        <option>Premium</option>
        <option>Pro</option>
    </select><br><br>

    <button name="create">Create</button>
</form>