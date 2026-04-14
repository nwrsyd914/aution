<?php 
session_start();
include("db.php"); 
?>

<!DOCTYPE html>
<html>
<head>
<title>AutoBid</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <h2>🚗 AutoBid</h2>

    <div>
        <?php if(isset($_SESSION['user'])){ ?>
            <span>👋 <?php echo $_SESSION['user']; ?></span>
            <a href="dashboard.php">Dashboard</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
        <?php } ?>
    </div>
</nav>

<div class="container">
<h1>Live Car Auctions 🔥</h1>

<?php
$result = mysqli_query($conn,"SELECT * FROM cars");

while($row = mysqli_fetch_assoc($result)){
?>

<div class="card">
    <img src="images/<?php echo $row['image']; ?>" width="200">
    <h3><?php echo $row['name']; ?></h3>
    <p>💰 <?php echo $row['current_price']; ?></p>

    <a href="auction.php?id=<?php echo $row['id']; ?>">
        <button>Join Auction</button>
    </a>
</div>

<?php }
 ?>

</div>

</body>
</html>