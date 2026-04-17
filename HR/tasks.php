<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr'){
    header("Location: ../login.php");
    exit;
}

$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));

// Assign task
if(isset($_POST['assign'])){
    $task_title = mysqli_real_escape_string($conn, $_POST['title']);
    $task_description = mysqli_real_escape_string($conn, $_POST['description']);
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    $employees = $_POST['employees'];
    $status = 'Pending';

    // Insert task into tasks table
    $stmt = $conn->prepare("INSERT INTO tasks (task_title, task_description, deadline, status, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssss", $task_title, $task_description, $deadline, $status);
    $stmt->execute();
    $task_id = $conn->insert_id;

    // Assign task to selected employees
    foreach($employees as $emp){
        $stmt2 = $conn->prepare("INSERT INTO task_assign (task_id, employee_id, status) VALUES (?, ?, ?)");
        $stmt2->bind_param("iis", $task_id, $emp, $status);
        $stmt2->execute();
    }

    header("Location: tasks.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Task Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
.badge{font-size:12px;}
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
<h2>Task Management</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success">Task assigned successfully!</div>
<?php } ?>

<!-- Assign Task Card -->
<div class="card mb-4">
<div class="card-header"><h5>Assign Task</h5></div>
<div class="card-body">
<form method="POST">
<div class="mb-3">
<label>Task Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control" rows="3" required></textarea>
</div>

<div class="mb-3">
<label>Deadline</label>
<input type="date" name="deadline" class="form-control" required>
</div>

<div class="mb-3">
<label>Select Employees</label>
<div class="dropdown">
<button class="btn btn-secondary dropdown-toggle w-100" type="button" id="employeeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
Select Employees
</button>
<ul class="dropdown-menu w-100" aria-labelledby="employeeDropdown" style="max-height:300px;overflow-y:auto;">
<?php
$emp = mysqli_query($conn,"SELECT * FROM users WHERE role='employee' AND deleted_at IS NULL");
while($e=mysqli_fetch_assoc($emp)){
    echo "<li class='dropdown-item'>";
    echo "<div class='form-check'>";
    echo "<input class='form-check-input' type='checkbox' name='employees[]' value='{$e['id']}' id='emp{$e['id']}'>";
    echo "<label class='form-check-label' for='emp{$e['id']}'>{$e['name']}</label>";
    echo "</div>";
    echo "</li>";
}
?>
</ul>
</div>
</div>

<button name="assign" class="btn btn-primary">Assign Task</button>
</form>
</div>
</div>

<hr>

<h5>Task Status</h5>
<table class="table table-striped">
<thead>
<tr>
<th>Task</th>
<th>Description</th>
<th>Deadline</th>
<th>Employee</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php
$q=mysqli_query($conn,"
SELECT users.name, tasks.task_title, tasks.task_description, tasks.deadline, task_assign.status
FROM task_assign
JOIN users ON users.id=task_assign.employee_id
JOIN tasks ON tasks.id=task_assign.task_id
ORDER BY tasks.id DESC
");

while($r=mysqli_fetch_assoc($q)){
    $status = trim($r['status']);
    $badge = $status=='Completed' ? 'bg-success' : ($status=='In Progress' ? 'bg-warning text-dark' : 'bg-secondary');
?>
<tr>
<td><?= htmlspecialchars($r['task_title']) ?></td>
<td><?= htmlspecialchars($r['task_description']) ?></td>
<td><?= htmlspecialchars($r['deadline']) ?></td>
<td><?= htmlspecialchars($r['name']) ?></td>
<td><span class="badge <?= $badge ?>"><?= htmlspecialchars($status) ?></span></td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Prevent dropdown from closing when clicking checkboxes
document.querySelectorAll('.dropdown-menu').forEach(function(element){
    element.addEventListener('click', function(e){
        e.stopPropagation();
    });
});
</script>
</html>
