<?php
session_start();
include("db.php");

if(!isset($_SESSION['user'])){
    exit("Login first");
}

$id = intval($_POST['id']);
$bid = intval($_POST['bid']);
$user = $_SESSION['user'];

$q = mysqli_query($conn,"SELECT * FROM cars WHERE id=$id");
$car = mysqli_fetch_assoc($q);

$time_left = strtotime($car['end_time']) - time();

if($time_left <= 0){
    exit("⛔ Auction انتهى");
}

if($bid <= $car['current_price']){
    exit("❌ لازم تزود السعر");
}

mysqli_query($conn,"
UPDATE cars 
SET current_price='$bid', highest_bidder='$user'
WHERE id=$id
");

/* ⏱️ زيادة الوقت */
if($time_left <= 10){
    $new_time = date("Y-m-d H:i:s", strtotime("+10 seconds"));
    mysqli_query($conn,"UPDATE cars SET end_time='$new_time' WHERE id=$id");
}

echo "✅ Bid Accepted";
?>