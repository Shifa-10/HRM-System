<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr') header("Location: ../login.php");

if(isset($_GET['approve'])){
$id=$_GET['approve'];
mysqli_query($conn,"UPDATE leaves SET status='Approved' WHERE id='$id'");
}

if(isset($_GET['reject'])){
$id=$_GET['reject'];
mysqli_query($conn,"UPDATE leaves SET status='Rejected' WHERE id='$id'");
}

// Mark leaves as viewed
if(!isset($_GET['approve']) && !isset($_GET['reject'])){
    mysqli_query($conn,"UPDATE leaves SET viewed=1 WHERE status='Pending'");
}

$res = mysqli_query($conn,"SELECT leaves.*, users.name FROM leaves JOIN users ON leaves.user_id=users.id WHERE users.role='Employee'");

// Count pending leave requests that are not viewed
$pending_leaves = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Leave Requests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
</style>
</head>
<body>

<div class="sidebar">
<h4 class="p-3">HR PANEL</h4>
<a href="hr_db.php">Dashboard</a>
<a href="employees.php">Employees</a>
<a href="job_applications.php">Job Applications <?php if($pending_applications > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $pending_applications ?></span><?php } ?></a>
<a href="projects.php">Projects</a>
<a href="meetings.php">Upcoming Meetings</a>
<a href="#" onclick="toggleLeaveMenu(event)" style="display:flex;justify-content:space-between;align-items:center;">Leave Requests <?php if($pending_leaves > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $pending_leaves ?></span><?php } ?> <span id="leaveArrow">▼</span></a>
<div id="leaveSubmenu" style="display:none;background:#1a252f;">
<a href="leaves.php" style="padding-left:30px;">Approve Leave</a>
<a href="apply_leave_hr.php" style="padding-left:30px;">Apply Leave</a>
</div>
<a href="tasks.php">Assign Tasks</a>
<a href="#" onclick="toggleSalaryMenu(event)" style="display:flex;justify-content:space-between;align-items:center;">Salary Management <span id="salaryArrow">▼</span></a>
<div id="salarySubmenu" style="display:none;background:#1a252f;">
<a href="admin_salary.php" style="padding-left:30px;">Manage Salary</a>
<a href="view_salary.php" style="padding-left:30px;">View My Salary</a>
</div>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>Leave Requests</h2>
<table class="table table-striped">
<thead>
<tr>
<th>Name</th><th>From</th><th>To</th><th>Reason</th><th>Status</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php while($l=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $l['name'] ?></td>
<!-- <td><?= $l['leave_type'] ?></td> -->
<td><?= $l['from_date'] ?></td>
<td><?= $l['to_date'] ?></td>
<td><?= $l['reason'] ?></td>
<td><?= $l['status'] ?></td>
<td>
<?php if($l['status'] == 'Pending'){ ?>
<a href="?approve=<?= $l['id'] ?>" class="btn btn-sm btn-success">Approve</a>
<a href="?reject=<?= $l['id'] ?>" class="btn btn-sm btn-danger">Reject</a>
<?php } else { ?>
No Action
<?php } ?>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<script>
function toggleLeaveMenu(e){
    e.preventDefault();
    const submenu = document.getElementById('leaveSubmenu');
    const arrow = document.getElementById('leaveArrow');
    if(submenu.style.display === 'none'){
        submenu.style.display = 'block';
        arrow.textContent = '▲';
    } else {
        submenu.style.display = 'none';
        arrow.textContent = '▼';
    }
}

function toggleSalaryMenu(e){
    e.preventDefault();
    const submenu = document.getElementById('salarySubmenu');
    const arrow = document.getElementById('salaryArrow');
    if(submenu.style.display === 'none'){
        submenu.style.display = 'block';
        arrow.textContent = '▲';
    } else {
        submenu.style.display = 'none';
        arrow.textContent = '▼';
    }
}
</script>

</body>
</html>
