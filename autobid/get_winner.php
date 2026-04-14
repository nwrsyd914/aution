<?php
include("db.php");

$id = $_GET['id'];

$q = mysqli_query($conn,"SELECT highest_bidder FROM cars WHERE id=$id");
$row = mysqli_fetch_assoc($q);

if(empty($row['highest_bidder'])){
    echo "No bids yet";
} else {
    echo $row['highest_bidder'];
}
?>