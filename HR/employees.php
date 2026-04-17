<?php
session_start();
include("../config/db.php");
if($_SESSION['role']!='hr') header("Location: ../login.php");

$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Employees</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
.card-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:25px;}
.card{background:#fff;border-radius:15px;padding:35px 25px;text-align:center;cursor:pointer;box-shadow:0 4px 15px rgba(0,0,0,0.08);transition:all 0.3s ease;border:2px solid transparent;}
.card:hover{transform:translateY(-8px);box-shadow:0 8px 25px rgba(0,0,0,0.15);}
.card-add:hover{border-color:#28a745;}
.card-edit:hover{border-color:#ffc107;}
.card-delete:hover{border-color:#dc3545;}
.card-view:hover{border-color:#007bff;}
.icon{font-size:48px;margin-bottom:15px;}
.card h2{color:#2c3e50;font-size:20px;margin:15px 0 10px;font-weight:600;}
.card p{color:#7f8c8d;font-size:14px;margin:0;}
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
<a href="admin_salary.php">Salary Management</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h1>👥 Employee Management</h1><br></br>

<div class="card-container">
    <div class="card card-add" onclick="window.location='employees/add_employee.php'">
        <div class="icon">➕</div>
        <h2>Add Employee</h2>
        <p>Create new employee record</p>
    </div>

    <div class="card card-edit" onclick="window.location='employees/edit_employee.php'">
        <div class="icon">✏️</div>
        <h2>Edit Employee</h2>
        <p>Update employee information</p>
    </div>

    <div class="card card-delete" onclick="window.location='employees/delete_employee.php'">
        <div class="icon">🗑️</div>
        <h2>Delete Employee</h2>
        <p>Remove employee from system</p>
    </div>

    <div class="card card-view" onclick="window.location='employees/view_employee.php'">
        <div class="icon">👁️</div>
        <h2>View Employees</h2>
        <p>Browse all employee records</p>
    </div>
</div>
</div>

</body>
</html>
