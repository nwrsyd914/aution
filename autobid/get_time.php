<?php
include("db.php");

$id = intval($_GET['id']);

$q = mysqli_query($conn,"SELECT end_time FROM cars WHERE id=$id");
$row = mysqli_fetch_assoc($q);

$time_left = strtotime($row['end_time']) - time();

echo ($time_left > 0) ? $time_left : 0;
?>