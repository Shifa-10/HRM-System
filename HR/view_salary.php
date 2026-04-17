<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr') header("Location: ../login.php");

$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));

$hr_id = $_SESSION['hr_id'];
$salary = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM salary WHERE user_id='$hr_id' ORDER BY id DESC LIMIT 1"));
?>
<!DOCTYPE html>
<html>
<head>
<title>View My Salary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
@media print {
    .sidebar, button { display: none; }
    .main { margin-left: 0; }
}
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
<a href="leaves.php">Leave Requests <?php if($pending_leaves > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $pending_leaves ?></span><?php } ?></a>
<a href="tasks.php">Assign Tasks</a>
<a href="#" onclick="toggleSalaryMenu(event)" style="display:flex;justify-content:space-between;align-items:center;">Salary Management <span id="salaryArrow">▼</span></a>
<div id="salarySubmenu" style="display:block;background:#1a252f;">
<a href="admin_salary.php" style="padding-left:30px;">Manage Salary</a>
<a href="view_salary.php" style="padding-left:30px;">View My Salary</a>
</div>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>💰 My Salary Details</h2>

<?php if($salary){ 
$gross = $salary['basic_salary'] + $salary['hra'] + $salary['da'];
$net = $gross - $salary['pf'] - $salary['tax'];
?>

<div class="card col-md-6 mt-4">
<div class="card-body">
<h5 class="card-title">Salary Summary - <?= $salary['month'] ?></h5>
<hr>

<table class="table table-bordered">
<tr><th colspan="2" class="table-success">Earnings</th></tr>
<tr><td>Basic Salary</td><td>₹<?= number_format($salary['basic_salary'], 2) ?></td></tr>
<tr><td>HRA</td><td>₹<?= number_format($salary['hra'], 2) ?></td></tr>
<tr><td>DA</td><td>₹<?= number_format($salary['da'], 2) ?></td></tr>
<tr class="table-info"><th>Gross Salary</th><th>₹<?= number_format($gross, 2) ?></th></tr>

<tr><th colspan="2" class="table-warning">Deductions</th></tr>
<tr><td>PF</td><td>₹<?= number_format($salary['pf'], 2) ?></td></tr>
<tr><td>Tax</td><td>₹<?= number_format($salary['tax'], 2) ?></td></tr>

<tr class="table-primary"><th>Net Salary</th><th>₹<?= number_format($net, 2) ?></th></tr>
</table>

<p class="text-muted"><small>Note: You cannot edit your salary. Contact Admin for changes.</small></p>
<button onclick="window.print()" class="btn btn-success mt-2">🖨️ Print Receipt</button>
</div>
</div>

<?php } else { ?>
<div class="alert alert-info mt-4">No salary record found. Contact Admin.</div>
<?php } ?>

</div>

<script>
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
