<?php
session_start();
include("db.php");

$username = $_POST['username'];
$password = $_POST['password'];

/* 🔎 نبحث عن المستخدم */
$q = mysqli_query($conn,"
SELECT * FROM users 
WHERE username='$username' AND password='$password'
");

/* ✅ لو موجود */
if(mysqli_num_rows($q) > 0){

    $user = mysqli_fetch_assoc($q);

    /* 🧠 نحفظه في session */
    $_SESSION['user'] = $user['username'];

    /* 🔀 تحويل حسب النوع */
    if($user['role'] == 'admin'){
        header("Location: dashboard.php");
    } else {
        header("Location: index.php");
    }

} else {
    echo "❌ Wrong username or password";
}
?>