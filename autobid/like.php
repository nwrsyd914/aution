<?php
include("db.php");

$id = $_GET['id'];

mysqli_query($conn,"UPDATE cars SET likes = likes + 1 WHERE id=$id");

$q = mysqli_query($conn,"SELECT likes FROM cars WHERE id=$id");
$row = mysqli_fetch_assoc($q);

echo $row['likes'];
?>