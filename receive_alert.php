<?php
include 'config/db.php';

$result = mysqli_query($conn,"SELECT * FROM alerts");

while($row=mysqli_fetch_assoc($result)){
echo $row['message']."<br>";
}
?>