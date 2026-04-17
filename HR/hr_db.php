<?php
session_start();
include("../config/db.php");

if($_SESSION['role'] != 'hr'){
    header("Location: ../login.php");
    exit;
}

// Dynamic counts
$emp = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='Employee' AND deleted_at IS NULL"));
$projects = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM projects"));
$meetings = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM meetings"));
$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));

// Today's attendance
$today = date('Y-m-d');
$present = mysqli_num_rows(mysqli_query($conn, "SELECT a.* FROM attendance a INNER JOIN users u ON a.user_id = u.id WHERE a.date='$today' AND a.punch_in IS NOT NULL AND u.role='Employee' AND u.deleted_at IS NULL"));
$absent = $emp - $present;
?>
<!DOCTYPE html>
<html>
<head>
<title>HR Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin:0;
}
.sidebar{
    width:220px;
    height:100vh;
    background:#2c3e50;
    position:fixed;
    left:0;
    top:0;
    color:white;
    overflow-y:auto;
}
.sidebar a{
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
    border-left:4px solid transparent;
}
.sidebar a:hover{
    background:#34495e;
    border-left:4px solid #3498db;
}
.main{
    margin-left:230px;
    padding:20px;
}
.welcome-box{
    background:#2c3e50;
    color:white;
    padding:30px;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(44,62,80,0.3);
}
.welcome-box h2{
    font-size:28px;
    font-weight:600;
    margin-bottom:10px;
}
.welcome-box p{
    font-size:16px;
    opacity:0.95;
    margin:0;
}
.dashboard-card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    text-align:center;
    transition:transform 0.3s ease, box-shadow 0.3s ease;
    border-left:4px solid #2c3e50;
}
.dashboard-card:hover{
    transform:translateY(-5px);
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
}
.dashboard-card h5{
    color:#7f8c8d;
    font-size:14px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:0.5px;
    margin-bottom:15px;
}
.dashboard-card h2{
    font-size:36px;
    font-weight:700;
    color:#2c3e50;
    margin:0;
}
.company-box{
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    height:100%;
    font-family: Georgia, serif;
    
}
.company-box h3{
    color:#2c3e50;
    font-size:36px;
    font-weight:600;
    margin-bottom:20px;
    border-bottom:3px solid #2c3e50;
    padding-bottom:10px;
}
.company-box p{
    color:#555;
    line-height:1.8;
    font-size:15px;
}

</style>
</head>

<body>

<div class="sidebar">
<h4 class="text-center p-3" style="padding:15px;">HR PANEL</h4>
<a href="hr_db.php">Dashboard</a>
<a href="employees.php">Employees</a>
<a href="job_applications.php">Job Applications <?php if($pending_applications > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $pending_applications ?></span><?php } ?></a>
<a href="projects.php">Projects</a>
<a href="meetings.php">Upcoming Meetings</a>
<a href="leaves.php">Leave Requests <?php if($pending_leaves > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $pending_leaves ?></span><?php } ?></a>
<a href="tasks.php">Assign Tasks</a>
<a href="#" onclick="toggleSalaryMenu(event)" style="display:flex;justify-content:space-between;align-items:center;">Salary Management <span id="salaryArrow">▼</span></a>
<div id="salarySubmenu" style="display:none;background:#1a252f;">
<a href="admin_salary.php" style="padding-left:30px;">Manage Salary</a>
<a href="view_salary.php" style="padding-left:30px;">View My Salary</a>
</div>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<div class="container mt-4">

<!-- ================= WELCOME MESSAGE ================= -->
<div class="welcome-box">
<h2>👋 Welcome, <?php echo $_SESSION['hr_name']; ?> </h2>
<p>Manage employees, projects, meetings and company analytics from this HR dashboard.</p>
<a href="attendance/mark_attendance.php" class="btn btn-light mt-3">📍 Mark My Attendance</a>
</div>



<!-- ================= STAT CARDS ================= -->
<div class="row">

<div class="col-md-3">
<div class="dashboard-card">
<h5>Total Employees</h5>
<h2><?php echo $emp; ?></h2>
</div>
</div>

<div class="col-md-3">
<a href="attendance/view_attendance.php?filter=present" style="text-decoration:none;">
<div class="dashboard-card" style="border-left-color:#27ae60;cursor:pointer;">
<h5>Present Today</h5>
<h2 style="color:#27ae60;"><?php echo $present; ?></h2>
</div>
</a>
</div>

<div class="col-md-3">
<a href="attendance/view_attendance.php?filter=absent" style="text-decoration:none;">
<div class="dashboard-card" style="border-left-color:#e74c3c;cursor:pointer;">
<h5>Absent Today</h5>
<h2 style="color:#e74c3c;"><?php echo $absent; ?></h2>
</div>
</a>
</div>

<div class="col-md-3">
<div class="dashboard-card" style="border-left-color:#3498db;">
<h5>Active Projects</h5>
<h2 style="color:#3498db;"><?php echo $projects; ?></h2>
</div>
</div>

</div>

<!-- ================= ATTENDANCE CHART ================= -->
<div class="row mt-4">
<div class="col-md-6">
<div class="company-box">
<h5 style="text-align:center;margin-bottom:20px;color:#2c3e50;font-size:18px;">📊 Today's Attendance</h5>
<canvas id="attendanceChart" style="max-height:300px;"></canvas>
</div>
</div>

<div class="col-md-6">
<div class="company-box">
<h5 style="text-align:center;margin-bottom:20px;color:#2c3e50;font-size:18px;">👥 Employee Overview</h5>
<canvas id="employeeChart" style="max-height:300px;"></canvas>
</div>
</div>
</div>

<!-- ================= COMPANY INTRO SECTION ================= -->
<!-- <div class="row mt-4">

<div class="col-md-12">
<div class="company-box">
<h3>🏢 About Our Company</h3>
<p>
TechNova Solutions Pvt. Ltd. is a leading IT and software development company that specializes in web development, mobile applications, and enterprise software solutions.  
The company focuses on innovation, employee growth, and digital transformation for global clients.
</p>

<p>
Our HR department ensures efficient workforce management, payroll processing, employee engagement, and performance monitoring using a modern HRMS system.
</p>
</div>
</div>



</div>

</div>
</div> -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Attendance Pie Chart
const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
new Chart(attendanceCtx, {
    type: 'pie',
    data: {
        labels: ['Present', 'Absent'],
        datasets: [{
            data: [<?php echo $present; ?>, <?php echo $absent; ?>],
            backgroundColor: ['#27ae60', '#e74c3c'],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Employee Bar Chart
const employeeCtx = document.getElementById('employeeChart').getContext('2d');
new Chart(employeeCtx, {
    type: 'bar',
    data: {
        labels: ['Total', 'Present', 'Absent'],
        datasets: [{
            label: 'Employees',
            data: [<?php echo $emp; ?>, <?php echo $present; ?>, <?php echo $absent; ?>],
            backgroundColor: ['#2c3e50', '#27ae60', '#e74c3c'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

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
