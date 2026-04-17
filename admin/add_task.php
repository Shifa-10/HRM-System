<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    
    $sql = "INSERT INTO tasks (task_title, task_description, deadline, status) VALUES ('$title', '$description', '$deadline', 'Pending')";
    
    if(mysqli_query($conn, $sql)){
        $success = "Task added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Task</title>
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
        <a href="tasks.php"><i class="bi bi-eye"></i> View Tasks</a>
        <a href="add_task.php" class="active"><i class="bi bi-plus-circle"></i> Add Task</a>
        <a href="assign_task.php"><i class="bi bi-person-check"></i> Assign Task</a>
    </div> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <h4 class="mb-4">➕ Add New Task</h4>
    
    <?php if(isset($success)): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="card-box">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Task Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Priority</label>
                <select name="priority" class="form-select" required>
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Deadline</label>
                <input type="date" name="deadline" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Task</button>
            <a href="tasks.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
