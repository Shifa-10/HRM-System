<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr'){
 header("Location: ../login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>HR Dashboard</title>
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
<a href="#hr_db.php">Dashboard</a>
<a href="employees.php">Employees</a>
<a href="leaves.php">Leave Requests</a>
<!-- <a href="tasks.php">Assign Tasks</a> -->
<a href="assign_task.php">Assign Tasks</a>
<a href="view_tasks.php">View Tasks</a>
<a href="salary.php">Salary Management</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>Welcome HR 👩‍💼</h2>




</div>

</body>
</html>
