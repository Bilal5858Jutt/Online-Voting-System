<?php
$conn=mysqli_connect("localhost","root","root","vote_db");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
