<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

$tasks = mysqli_query($conn, "SELECT * FROM tasks ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>View Tasks</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.sidebar{width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover,.sidebar .active{background:#2563eb;color:#fff;}
.sidebar .submenu{padding-left:20px;display:block;}
.sidebar .submenu a{font-size:14px;padding:8px 12px;}
.logout{color:#ff4d4d;}
.content{margin-left:280px;padding:20px;}
.card-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.06);}
</style>
</head>
<body>

<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-list-task"></i> Tasks</a>
    <!-- <div class="submenu">
        <a href="tasks.php" class="active"><i class="bi bi-eye"></i> View Tasks</a>
        <a href="add_task.php"><i class="bi bi-plus-circle"></i> Add Task</a>
        <a href="assign_task.php"><i class="bi bi-person-check"></i> Assign Task</a>
    </div> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>📋 All Tasks</h4>
        <a href="add_task.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Task</a>
    </div>
    
    <div class="card-box">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <!-- <th>Priority</th> -->
                    <th>Status</th>
                    <th>Deadline</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($task = mysqli_fetch_assoc($tasks)): ?>
                <tr>
                    <td><?php echo $task['id']; ?></td>
                    <td><?php echo $task['task_title']; ?></td>
                    <td>
                        <!-- <?php 
                        // $color = $task['priority'] == 'high' ? 'danger' : ($task['priority'] == 'medium' ? 'warning' : 'info');
                        echo "<span class='badge bg-$color'>{$task['priority']}</span>";
                        ?> -->
                    </td>
                    <td><span class='badge bg-secondary'><?php echo $task['status']; ?></span></td>
                    <td><?php echo date('M d, Y', strtotime($task['deadline'])); ?></td>
                    <td>
                        <a href="assign_task.php?task_id=<?php echo $task['id']; ?>" class="btn btn-sm btn-success">Assign</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
