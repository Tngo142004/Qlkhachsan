<?php
$server="localhost";
$username="root";
$password="";
$database="qlks"; // Changed to match the database used in other files
$conn=mysqli_connect($server,$username,$password,$database);
mysqli_query($conn,'set names"utf8"');
?>
