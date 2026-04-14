
<?php

session_start();
include("db.php");

/* 🔒 التأكد من تسجيل الدخول */
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

/* 🔎 جلب بيانات المستخدم بشكل آمن */
$username = $_SESSION['user'];

$q = mysqli_query($conn,"SELECT * FROM users WHERE username='$username'");

if(!$q || mysqli_num_rows($q) == 0){
    echo "⛔ User not found in database";
    exit();
}

$user = mysqli_fetch_assoc($q);

/* 🔐 التأكد إنه Admin */
if(!isset($user['role']) || $user['role'] != 'admin'){
    echo "⛔ Access Denied";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>📊 Admin Dashboard</h1>

<!-- ➕ إضافة عربيات -->
<h2>➕ Add Cars</h2>

<form action="add_car.php" method="POST">
    <textarea name="cars" placeholder="BMW,500000,bmw.jpg"></textarea><br>
    <button type="submit">Add</button>
</form>

<hr>

<!-- 🚗 عرض العربيات -->
<h2>🚗 All Cars</h2>

<?php
$q = mysqli_query($conn,"SELECT * FROM cars");

while($row = mysqli_fetch_assoc($q)){
?>

<div class="card">

    <img src="images/<?php echo $row['image']; ?>" width="150">

    <h3><?php echo $row['name']; ?></h3>

    <p>💰 <?php echo $row['current_price']; ?></p>

    <p>🏆 <?php echo $row['highest_bidder']; ?></p>

    <p>❤️ <?php echo $row['likes']; ?></p>

    <a href="auction.php?id=<?php echo $row['id']; ?>">👀 View</a> |
    <a href="edit_car.php?id=<?php echo $row['id']; ?>">✏️ Edit</a> |
    <a href="delete_car.php?id=<?php echo $row['id']; ?>">❌ Delete</a>

</div>

<?php } ?>

</body>
</html>