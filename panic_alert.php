<?php
session_start();
include 'config/db.php';

$user_id = $_SESSION['user_id'];

$query = "INSERT INTO alerts(user_id,message)
VALUES('$user_id','Emergency Help Needed!')";

mysqli_query($conn,$query);

echo "Alert Sent Successfully!";
?>

<a href="dashboard.php">Back</a>