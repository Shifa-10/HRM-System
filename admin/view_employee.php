<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

$employees = mysqli_query($conn, "SELECT * FROM users WHERE role='Employee' AND deleted_at IS NULL ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Employees</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.sidebar{width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover{background:#2563eb;color:#fff;}
.content{margin-left:280px;padding:20px;}
.card-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.06);}
</style>
</head>
<body>

<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <!-- <a href="tasks.php"><i class="bi bi-list-task"></i> Tasks</a> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" style="color:#ff4d4d;"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <h4 class="mb-4">👥 All Employees</h4>
    
    <div class="card-box">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Designation</th>
                    <th>Phone</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody>
                <?php while($emp = mysqli_fetch_assoc($employees)){ ?>
                <tr>
                    <td><?php echo $emp['id']; ?></td>
                    <td><?php echo $emp['name']; ?></td>
                    <td><?php echo $emp['email']; ?></td>
                    <td><?php echo $emp['department']; ?></td>
                    <td><?php echo $emp['designation']; ?></td>
                    <td><?php echo $emp['phone']; ?></td>
                    <td>₹<?php echo number_format($emp['salary']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
