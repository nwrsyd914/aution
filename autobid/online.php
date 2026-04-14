<?php
include("db.php");

$time = time() - 10;

$q = mysqli_query($conn,"
SELECT username FROM users 
WHERE last_active > $time
");

while($row = mysqli_fetch_assoc($q)){
    echo "<p>🟢 ".$row['username']."</p>";
}