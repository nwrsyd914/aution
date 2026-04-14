<?php
$conn = mysqli_connect("localhost","root","","auction");

if(!$conn){
    die("DB Error: " . mysqli_connect_error());
}
?>