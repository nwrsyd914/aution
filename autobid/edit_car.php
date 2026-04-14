<?php
include("db.php");

$id = $_GET['id'];

$q = mysqli_query($conn,"SELECT * FROM cars WHERE id=$id");
$row = mysqli_fetch_assoc($q);
?>

<form action="update_car.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input name="name" value="<?php echo $row['name']; ?>"><br>
<input name="price" value="<?php echo $row['current_price']; ?>"><br>
<input name="image" value="<?php echo $row['image']; ?>"><br>

<button>Update</button>
</form>