<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

$tasks = mysqli_query($conn, "SELECT * FROM tasks WHERE status='pending'");
$employees = mysqli_query($conn, "SELECT * FROM users WHERE role='employee'");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $task_id = mysqli_real_escape_string($conn, $_POST['task_id']);
    $user_ids = isset($_POST['user_id']) ? $_POST['user_id'] : [];
    
    foreach($user_ids as $user_id){
        $user_id = mysqli_real_escape_string($conn, $user_id);
        $sql = "INSERT INTO task_assignments (task_id, employee_id, assigned_date) VALUES ('$task_id', '$user_id', NOW())";
        mysqli_query($conn, $sql);
    }
    
    mysqli_query($conn, "UPDATE tasks SET status='assigned' WHERE id='$task_id'");
    $success = "Task assigned successfully to selected employees!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Assign Task</title>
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
        <a href="add_task.php"><i class="bi bi-plus-circle"></i> Add Task</a>
        <a href="assign_task.php" class="active"><i class="bi bi-person-check"></i> Assign Task</a>
    </div> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <h4 class="mb-4">👤 Assign Task to Employee</h4>
    
    <?php if(isset($success)): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    <?php if(isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="card-box">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Select Task</label>
                <select name="task_id" class="form-select" required>
                    <option value="">Choose a task...</option>
                    <?php while($task = mysqli_fetch_assoc($tasks)): ?>
                    <option value="<?php echo $task['id']; ?>"><?php echo $task['task_title'];?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Assign to Employee(s)</label>
                <div style="border:1px solid #dee2e6;padding:15px;border-radius:8px;max-height:250px;overflow-y:auto;background:#f8f9fa;">
                    <?php mysqli_data_seek($employees, 0); while($emp = mysqli_fetch_assoc($employees)): ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="user_id[]" value="<?php echo $emp['id']; ?>" id="emp<?php echo $emp['id']; ?>">
                        <label class="form-check-label" for="emp<?php echo $emp['id']; ?>">
                            <?php echo $emp['name']; ?> (<?php echo $emp['email']; ?>)
                        </label>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Assign Task</button>
            <a href="tasks.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
