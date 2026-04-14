<?php
session_start();
include("db.php");

// 🔒 حماية
if($_SESSION['user'] != "admin"){
    echo "Access Denied";
    exit();
}
?>

<h1>👑 Admin Panel</h1>

<h2>🚗 Cars</h2>

<?php
$q = mysqli_query($conn,"SELECT * FROM cars");

while($row = mysqli_fetch_assoc($q)){
    echo "
    <div style='border:1px solid #ccc;padding:10px;margin:10px'>
        <h3>".$row['name']."</h3>
        <p>💰 ".$row['current_price']."</p>
        <p>🏆 ".$row['winner']."</p>
        <p>⏳ ".$row['end_time']."</p>
    </div>
    ";
}
?>