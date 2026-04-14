<?php
include("db.php");

$id = intval($_GET['id']);

$q = mysqli_query($conn,"
SELECT * FROM chat 
WHERE car_id=$id 
ORDER BY id ASC
");

while($row = mysqli_fetch_assoc($q)){
    echo "<p style='color:white'>
    <b>".$row['user']."</b>: ".$row['message']."
    <br><small>".$row['created_at']."</small>
    </p>";
}
?>