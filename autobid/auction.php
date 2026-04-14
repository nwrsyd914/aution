<?php
session_start();
include("db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);

/* 🟢 تحديث حالة الأونلاين */
mysqli_query($conn,"
UPDATE users 
SET last_active=".time()." 
WHERE username='".$_SESSION['user']."'
");

$q = mysqli_query($conn,"SELECT * FROM cars WHERE id=$id");
$car = mysqli_fetch_assoc($q);

/* 🔥 إصلاح التايمر */
if(!$car['end_time'] || strtotime($car['end_time']) < time()){
    $end = date("Y-m-d H:i:s", strtotime("+60 seconds"));
    mysqli_query($conn,"UPDATE cars SET end_time='$end' WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Auction</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav>
    <h2>🚗 AutoBid</h2>
    <a href="index.php">Home</a>
</nav>

<div class="container">

<h1>🚗 <?php echo $car['name']; ?></h1>

<img src="images/<?php echo $car['image']; ?>" width="300">

<h2 id="price">💰 <?php echo $car['current_price']; ?></h2>

<h3>🏆 Highest Bidder: <span id="winner">...</span></h3>
<h2 id="winnerBox"></h2>

<h3>❤️ Likes: <span id="likes"><?php echo $car['likes']; ?></span></h3>
<button onclick="like()">👍 Like</button>

<h3>⏳ Time Left: <span id="timer">--</span> sec</h3>

<br>

<input type="number" id="bid" placeholder="Enter your bid">
<button id="btn" onclick="sendBid()">Place Bid</button>

<hr>

<h3>💬 Live Chat</h3>

<div id="chat" style="background:#222;padding:10px;border-radius:10px;height:150px;overflow:auto;"></div>

<input id="msg" placeholder="Write message">
<button onclick="sendMsg()">Send</button>

<hr>

<h3>👥 Online Users</h3>
<div id="online"></div>

</div>

<!-- 🔊 صوت -->
<audio id="sound" src="bid.mp3"></audio>

<script>

/* ⏳ TIMER */
function loadTime(){
    fetch("get_time.php?id=<?php echo $id; ?>")
    .then(res => res.text())
    .then(t => {
        t = parseInt(t);
        document.getElementById("timer").innerText = t;

        if(t <= 0){
            document.getElementById("btn").disabled = true;

            document.getElementById("winnerBox").innerText =
                "🏆 Winner: " + document.getElementById("winner").innerText;
        }
    });
}
setInterval(loadTime,1000);
loadTime();

/* 💰 السعر */
setInterval(()=>{
    fetch("get_price.php?id=<?php echo $id; ?>")
    .then(r=>r.text())
    .then(p=>{
        document.getElementById("price").innerText = "💰 " + p;
    });
},2000);

/* 🏆 الفائز */
setInterval(()=>{
    fetch("get_winner.php?id=<?php echo $id; ?>")
    .then(r=>r.text())
    .then(w=>{
        document.getElementById("winner").innerText = w;
    });
},2000);

/* ❤️ لايك */
function like(){
    fetch("like.php?id=<?php echo $id; ?>")
    .then(r=>r.text())
    .then(l=>{
        document.getElementById("likes").innerText = l;
    });
}

/* 🚀 مزايدة */
function sendBid(){
    let bid = document.getElementById("bid").value;

    fetch("bid.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "id=<?php echo $id; ?>&bid=" + bid
    })
    .then(res => res.text())
    .then(data => {
        alert(data);
        document.getElementById("sound").play(); // 🔊 صوت
    });
}

/* 💬 الشات */
function loadChat(){
    fetch("get_chat.php?id=<?php echo $id; ?>")
    .then(res => res.text())
    .then(data=>{
        let chatBox = document.getElementById("chat");
        chatBox.innerHTML = data;
        chatBox.scrollTop = chatBox.scrollHeight;
    });
}
setInterval(loadChat,1000);
loadChat();

function sendMsg(){
    let msg = document.getElementById("msg").value;

    if(msg.trim() == "") return;

    fetch("chat.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"msg="+msg+"&id=<?php echo $id; ?>"
    });

    document.getElementById("msg").value="";
}

/* 👥 Online Users */
function loadOnline(){
    fetch("get_online.php")
    .then(r=>r.text())
    .then(data=>{
        document.getElementById("online").innerHTML = data;
    });
}
setInterval(loadOnline,3000);
loadOnline();

</script>

</body>
</html>