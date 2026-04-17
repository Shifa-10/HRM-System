<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr'){
    header("Location: ../login.php");
    exit;
}

$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));

// Add project
if(isset($_POST['add_project'])){
    $project_name = mysqli_real_escape_string($conn, $_POST['project_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    mysqli_query($conn, "INSERT INTO projects (project_name, description, start_date, end_date, status) VALUES ('$project_name', '$description', '$start_date', '$end_date', '$status')");
    header("Location: projects.php?success=1");
    exit;
}

// Update project status
if(isset($_GET['update_status'])){
    $id = $_GET['id'];
    $status = $_GET['status'];
    mysqli_query($conn, "UPDATE projects SET status='$status' WHERE id='$id'");
    header("Location: projects.php");
    exit;
}

// Delete project
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM projects WHERE id='$id'");
    header("Location: projects.php");
    exit;
}

$projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Projects</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f5f7fa;
    font-family: Arial;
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
<a href="admin_salary.php">Salary Management</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h2>📁 Project Management</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success">Project added successfully!</div>
<?php } ?>

<div class="card mb-4">
<div class="card-header"><h5>Add New Project</h5></div>
<div class="card-body">
<form method="POST">
<div class="row">
<div class="col-md-6 mb-3">
<label>Project Name</label>
<input type="text" name="project_name" class="form-control" pattern="[A-Za-z\s]+" title="Only letters and spaces are allowed" required>
</div>
<div class="col-md-6 mb-3">
<label>Status</label>
<select name="status" class="form-control" required>
<option value="Active" selected>Active</option>
<!-- <option value="Completed">Completed</option>
<option value="On Hold">On Hold</option> -->
</select>
</div>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control" rows="3" required></textarea>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Start Date</label>
<input type="date" name="start_date" class="form-control" required>
</div>
<div class="col-md-6 mb-3">
<label>End Date</label>
<input type="date" name="end_date" class="form-control" required>
</div>
</div>

<button name="add_project" class="btn btn-primary">Add Project</button>
</form>
</div>
</div>

<h5>All Projects</h5>
<table class="table table-striped">
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Start Date</th>
<th>End Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($p = mysqli_fetch_assoc($projects)){ ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['project_name'] ?></td></td>
<td><?= $p['description'] ?></td>
<td><?= $p['start_date'] ?></td>
<td><?= $p['end_date'] ?></td>
<td><span class="badge bg-<?= $p['status']=='Active'?'success':($p['status']=='Completed'?'primary':'warning') ?>"><?= $p['status'] ?></span></td>
<td>
<!-- <?php if($p['status'] != 'On Hold'){ ?>
<a href="?update_status=1&id=<?= $p['id'] ?>&status=On Hold" class="btn btn-sm btn-warning">On Hold</a>
<?php } ?> -->
<?php if($p['status'] != 'Completed'){ ?>
<a href="?update_status=1&id=<?= $p['id'] ?>&status=Completed" class="btn btn-sm btn-primary">Completed</a>
<?php } ?>
<a href="?delete=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this project?')">Delete</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>

</body>
</html>
