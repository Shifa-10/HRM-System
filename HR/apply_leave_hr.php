<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr') header("Location: ../login.php");

if(isset($_POST['apply_leave'])){
    $hr_id = $_SESSION['hr_id'];
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    $from_date = mysqli_real_escape_string($conn, $_POST['from_date']);
    $to_date = mysqli_real_escape_string($conn, $_POST['to_date']);
    
    mysqli_query($conn,"INSERT INTO leaves(user_id,reason,from_date,to_date,status) 
    VALUES('$hr_id','$reason','$from_date','$to_date','Pending')");
    
    header("Location: apply_leave_hr.php?success=1");
    exit;
}

$hr_id = $_SESSION['hr_id'];
$pending_applications = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM job_applications WHERE status='Pending'"));
$leave_history = mysqli_query($conn,"SELECT * FROM leaves WHERE user_id='$hr_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Apply Leave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;overflow-y:auto;}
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
<a href="#" onclick="toggleLeaveMenu(event)" style="display:flex;justify-content:space-between;align-items:center;">Leave Requests <span id="leaveArrow">▼</span></a>
<div id="leaveSubmenu" style="display:block;background:#1a252f;">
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
<h2>📝 Apply Leave to Admin</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success">Leave request sent to Admin successfully!</div>
<?php } ?>

<div class="card col-md-6 mt-3">
<div class="card-body">
<form method="POST">
<div class="mb-3">
<label>Reason</label>
<textarea name="reason" class="form-control" rows="3" required></textarea>
</div>

<div class="mb-3">
<label>From Date</label>
<input type="date" name="from_date" class="form-control" required>
</div>

<div class="mb-3">
<label>To Date</label>
<input type="date" name="to_date" class="form-control" required>
</div>

<button name="apply_leave" class="btn btn-primary">Apply Leave</button>
</form>
</div>
</div>

<h4 class="mt-4">My Leave History</h4>
<table class="table table-bordered">
<thead>
<tr><th>From</th><th>To</th><th>Reason</th><th>Status</th></tr>
</thead>
<tbody>
<?php while($l=mysqli_fetch_assoc($leave_history)){ ?>
<tr>
<td><?= $l['from_date'] ?></td>
<td><?= $l['to_date'] ?></td>
<td><?= $l['reason'] ?></td>
<td><span class="badge bg-<?= $l['status']=='Approved'?'success':($l['status']=='Rejected'?'danger':'warning') ?>"><?= $l['status'] ?></span></td>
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
