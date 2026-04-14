<?php
session_start();
include("db.php");

if(!isset($_SESSION['user'])){
    exit("no user");
}

if(isset($_POST['msg']) && isset($_POST['id'])){

    $msg = $_POST['msg'];
    $user = $_SESSION['user'];
    $car_id = intval($_POST['id']);

    mysqli_query($conn,"
        INSERT INTO chat (user, message, car_id)
        VALUES ('$user','$msg','$car_id')
    ");

    echo "ok";
}
?>