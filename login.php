<?php
session_start();
include 'config/db.php';

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);
$_SESSION['user_id']=$row['id'];
$_SESSION['name']=$row['name'];

header("Location: dashboard.php");

}else{
echo "Invalid Login";
}
}
?>

<form method="POST">
<input type="email" name="email" placeholder="Email"><br><br>
<input type="password" name="password" placeholder="Password"><br><br>
<button type="submit" name="login">Login</button>
</form>