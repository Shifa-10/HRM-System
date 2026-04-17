<?php
include "../config/db.php";

// Delete employee if ID is provided (soft delete)
if(isset($_GET['delete_id'])){
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $delete = mysqli_query($conn, "UPDATE users SET deleted_at = NOW() WHERE id=$delete_id");
    if($delete){
        echo "<script>alert('Employee Deleted Successfully'); window.location='delete_employee.php';</script>";
    }
}

$employees = mysqli_query($conn, "SELECT id, name, email, department FROM users WHERE role='Employee' AND deleted_at IS NULL ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
<title>Delete Employee</title>
<style>
body{background:#f4f6f9;font-family:Arial;margin:0;}
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
.container{max-width:600px;margin:50px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 0 10px rgba(0,0,0,0.1);}
.emp-card{padding:15px;margin:10px 0;border:1px solid #ddd;border-radius:8px;display:flex;justify-content:space-between;align-items:center;}
.emp-card:hover{background:#ffe6e6;}
.delete-btn{background:#dc3545;color:white;border:none;padding:8px 15px;border-radius:5px;cursor:pointer;}
.delete-btn:hover{background:#c82333;}
h2{text-align:center;color:#333;margin-bottom:30px;}
</style>
</head>
<body>

<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <!-- <a href="add_employee.php"><i class="bi bi-person-badge"></i> Employees</a> -->
    <!-- <a href="tasks.php"><i class="bi bi-list-task"></i> Tasks</a> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="main">
<div class="container">
<h2>🗑️ Delete Employee</h2>
<a href="dashboard.php" style="display:inline-block;margin-bottom:20px;padding:10px 20px;background:#6c757d;color:white;text-decoration:none;border-radius:5px;">Back to Dashboard</a>

<?php
while($emp = mysqli_fetch_assoc($employees)){
    echo "<div class='emp-card'>
        <div>
            <strong>{$emp['name']}</strong><br>
            <small>{$emp['email']} | {$emp['department']}</small>
        </div>
        <button class='delete-btn' onclick=\"if(confirm('Are you sure you want to delete this employee?')) location.href='delete_employee.php?delete_id={$emp['id']}'\">Delete</button>
    </div>";
}
?>

</div>
</div>

</body>
</html>
