<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn,"SELECT * FROM attendance WHERE user_id='$user_id' ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance History</title>
<style>
body{font-family:Arial;background:#f4f6f9;padding:20px;}
table{width:100%;border-collapse:collapse;background:white;}
th,td{padding:10px;border:1px solid #ccc;text-align:center;}
th{background:#667eea;color:white;}
</style>
</head>
<body>

<h2>📜 Attendance History</h2>

<table>
<tr>
<th>Date</th>
<th>Punch In</th>
<th>Punch Out</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['punch_in']; ?></td>
<td><?php echo $row['punch_out']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="attendance.php">⬅ Back</a>

</body>
</html>
