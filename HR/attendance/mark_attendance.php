<?php
session_start();
include("../../config/db.php");

// ✅ Timezone FIRST (very important)
date_default_timezone_set('Asia/Kolkata');

if($_SESSION['role'] != 'hr'){
    header("Location: ../../login.php");
    exit;
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : $_SESSION['hr_id'];
$today = date('Y-m-d');

// Check attendance
$check = mysqli_query($conn, "SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
$attendance = mysqli_fetch_assoc($check);

// ✅ Punch In
if(isset($_POST['punch_in'])){
    if(!$attendance){
        $time = date('H:i:s');
        mysqli_query($conn, "INSERT INTO attendance (user_id, date, punch_in) VALUES ('$user_id', '$today', '$time')");
        header("Location: mark_attendance.php");
        exit;
    }
}

// ✅ Punch Out
if(isset($_POST['punch_out'])){
    if($attendance && !$attendance['punch_out']){
        $time = date('H:i:s');
        mysqli_query($conn, "UPDATE attendance SET punch_out='$time' WHERE user_id='$user_id' AND date='$today'");
        header("Location: mark_attendance.php");
        exit;
    }
}

// Refresh
$check = mysqli_query($conn, "SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
$attendance = mysqli_fetch_assoc($check);
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f5f7fa;font-family:Arial;margin:0;}
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
.attendance-card{background:#fff;padding:40px;border-radius:15px;box-shadow:0 0 20px rgba(0,0,0,0.1);max-width:600px;margin:50px auto;text-align:center;}
.time-display{font-size:48px;font-weight:bold;color:#2c3e50;margin:20px 0;}
.status-badge{display:inline-block;padding:10px 20px;border-radius:20px;font-weight:bold;margin:10px 0;}
.status-in{background:#d4edda;color:#155724;}
.status-out{background:#f8d7da;color:#721c24;}
</style>
</head>

<body>

<div class="sidebar">
<h4 class="text-center p-3">HR PANEL</h4>
<a href="../hr_db.php">Dashboard</a>
<a href="../employees.php">Employees</a>
<a href="job_applications.php">Job Applications</a>
<a href="../projects.php">Projects</a>
<a href="../meetings.php">Upcoming Meetings</a>
<a href="../leaves.php">Leave Requests</a>
<a href="../tasks.php">Assign Tasks</a>
<a href="../admin_salary.php">Salary Management</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">
<div class="attendance-card">

<h2>📍 Mark Your Attendance</h2>
<p class="text-muted">Date: <?php echo date('d M Y'); ?></p>

<!-- ✅ Time Display -->
<?php if($attendance && $attendance['punch_in']){ ?>
    <div class="time-display"><?php echo $attendance['punch_in']; ?></div>
<?php } else { ?>
    <div class="time-display" id="currentTime"></div>
<?php } ?>

<!-- ✅ Status -->
<?php if(!$attendance){ ?>
    <div class="status-badge status-out">Not Marked</div>
    <form method="POST" class="mt-4">
        <button type="submit" name="punch_in" class="btn btn-success btn-lg">Punch In</button>
    </form>

<?php } elseif($attendance && !$attendance['punch_out']){ ?>
    <div class="status-badge status-in">Punched In at <?php echo $attendance['punch_in']; ?></div>
    <form method="POST" class="mt-4">
        <button type="submit" name="punch_out" class="btn btn-danger btn-lg">Punch Out</button>
    </form>

<?php } else { ?>
    <div class="status-badge status-in">Punch In: <?php echo $attendance['punch_in']; ?></div>
    <div class="status-badge status-out">Punch Out: <?php echo $attendance['punch_out']; ?></div>
    <p class="mt-3 text-success">✓ Attendance marked for today</p>
<?php } ?>

<a href="../hr_db.php" class="btn btn-secondary mt-3">Back to Dashboard</a>

</div>
</div>

<!-- ✅ Live Clock JS -->
<script>
function updateClock() {
    var el = document.getElementById("currentTime");
    if(!el) return; // important fix

    var now = new Date();

    var hours = String(now.getHours()).padStart(2, '0');
    var minutes = String(now.getMinutes()).padStart(2, '0');
    var seconds = String(now.getSeconds()).padStart(2, '0');

    el.innerHTML = hours + ":" + minutes + ":" + seconds;
}

setInterval(updateClock, 1000);
updateClock();
</script>

</body>
</html>