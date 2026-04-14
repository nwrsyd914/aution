<?php
include("db.php");

$id = $_GET['id'];

$end = date("Y-m-d H:i:s", strtotime("+60 seconds"));

mysqli_query($conn,"
UPDATE cars 
SET current_price=0, winner='', end_time='$end'
WHERE id=$id
");

echo "Reset Done";