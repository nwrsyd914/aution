<?php
include("db.php");

$data = $_POST['cars'];
$lines = explode("\n", $data);

foreach($lines as $line){
    $parts = explode(",", $line);

    if(count($parts) == 3){
        $name = trim($parts[0]);
        $price = trim($parts[1]);
        $image = trim($parts[2]);

        mysqli_query($conn,"INSERT INTO cars (name,current_price,image)
        VALUES ('$name','$price','$image')");
    }
}

header("Location: dashboard.php");

$end = date("Y-m-d H:i:s", strtotime("+60 seconds"));

mysqli_query($conn,"
UPDATE cars 
SET end_time='$end'
WHERE id=$id
");
?>