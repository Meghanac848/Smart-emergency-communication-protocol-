<?php
session_start();

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
}
?>

<h2>Welcome <?php echo 
$_SESSION['name']; ?></h2>

<a href="panic_alert.php">Send Panic Alert</a><br><br>
<a href="receive_alert.php">View Alerts</a><br><br>
<a href="logout.php">Logout</a>