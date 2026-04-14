<?php
include("db.php");

$id = $_GET['id'];

$q = mysqli_query($conn,"SELECT current_price FROM cars WHERE id=$id");
$row = mysqli_fetch_assoc($q);

echo $row['current_price'];
?>