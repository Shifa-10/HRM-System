<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$today = date("Y-m-d");

// Check today attendance
$check = mysqli_query($conn,"SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
$data = mysqli_fetch_assoc($check);

// Punch In
if(isset($_POST['punch_in'])){
    mysqli_query($conn,"INSERT INTO attendance(user_id,date,punch_in) VALUES('$user_id','$today',NOW())");
    header("Location: mark_attendance.php");
}

// Punch Out
if(isset($_POST['punch_out'])){
    mysqli_query($conn,"UPDATE attendance SET punch_out=NOW() WHERE user_id='$user_id' AND date='$today'");
    header("Location: mark_attendance.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:20px;}
.box{background:white;padding:20px;border-radius:10px;width:400px;margin:auto;box-shadow:0 0 10px #ccc;}
button{padding:10px 20px;border:none;border-radius:5px;background:#667eea;color:white;font-size:16px;cursor:pointer;}
button:hover{background:#764ba2;}
</style>
</head>
<body>

<div class="box">
<h2>📅 Today's Attendance</h2>

<?php if(!$data){ ?>
<form method="POST">
    <button name="punch_in">Punch In</button>
</form>
<?php } else { ?>

<p>Punch In: <b><?php echo $data['punch_in']; ?></b></p>

<?php if(!$data['punch_out']){ ?>
<form method="POST">
    <button name="punch_out">Punch Out</button>
</form>
<?php } else { ?>
<p>Punch Out: <b><?php echo $data['punch_out']; ?></b></p>
<p>Status: ✅ Completed</p>
<?php } ?>

<?php } ?>

<br>
<a href="history.php">📜 View Attendance History</a>
</div>

</body>
</html>
