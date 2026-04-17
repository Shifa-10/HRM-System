<?php
session_start();
include("../../config/db.php");

if($_SESSION['role'] != 'hr'){
    header("Location: ../../login.php");
    exit;
}

$today = date('Y-m-d');
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

if($filter == 'present'){
    $query = "SELECT u.*, a.punch_in, a.punch_out FROM users u 
              INNER JOIN attendance a ON u.id = a.user_id 
              WHERE a.date='$today' AND u.role='Employee' AND u.deleted_at IS NULL
              ORDER BY u.name";
    $title = "Present Employees Today";
} elseif($filter == 'absent'){
    $query = "SELECT u.* FROM users u 
              WHERE u.role='Employee' AND u.deleted_at IS NULL 
              AND u.id NOT IN (SELECT user_id FROM attendance WHERE date='$today')
              ORDER BY u.name";
    $title = "Absent Employees Today";
} else {
    $query = "SELECT u.*, a.punch_in, a.punch_out FROM users u 
              LEFT JOIN attendance a ON u.id = a.user_id AND a.date='$today'
              WHERE u.role='Employee' AND u.deleted_at IS NULL
              ORDER BY u.name";
    $title = "All Employees Attendance";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
<title>View Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f5f7fa;font-family:Arial;margin:0;}
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
.card-box{background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
.present{color:#27ae60;font-weight:bold;}
.absent{color:#e74c3c;font-weight:bold;}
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
<div class="card-box">
<h4><?php echo $title; ?> - <?php echo date('d M Y'); ?></h4>
<a href="../hr_db.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Department</th>
<th>Punch In</th>
<th>Punch Out</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['department']; ?></td>
<td><?php echo isset($row['punch_in']) ? $row['punch_in'] : '-'; ?></td>
<td><?php echo isset($row['punch_out']) ? $row['punch_out'] : '-'; ?></td>
<td><?php echo isset($row['punch_in']) && $row['punch_in'] ? '<span class="present">Present</span>' : '<span class="absent">Absent</span>'; ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

</body>
</html>
