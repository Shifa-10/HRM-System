<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr'){
    header("Location: ../login.php");
    exit;
}

$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));

// Add meeting
if(isset($_POST['add_meeting'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $meeting_date = mysqli_real_escape_string($conn, $_POST['meeting_date']);
    $meeting_time = mysqli_real_escape_string($conn, $_POST['meeting_time']);
    $employee_ids = isset($_POST['employee_id']) ? $_POST['employee_id'] : [];
    
    foreach($employee_ids as $emp_id){
        $emp_id = mysqli_real_escape_string($conn, $emp_id);
        mysqli_query($conn, "INSERT INTO meetings (meeting_title, meeting_description, meeting_date, meeting_time, employee_id) VALUES ('$title', '$description', '$meeting_date', '$meeting_time', '$emp_id')");
    }
    header("Location: meetings.php?success=1");
    exit;
}

// Delete meeting
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM meetings WHERE id='$id'");
    header("Location: meetings.php");
    exit;
}

// Fetch employees for dropdown
$employees = mysqli_query($conn, "SELECT id, name FROM users WHERE role='Employee' AND deleted_at IS NULL ORDER BY name");

$meetings = mysqli_query($conn, "SELECT m.*, u.name as employee_name FROM meetings m LEFT JOIN users u ON m.employee_id = u.id ORDER BY m.meeting_date DESC, m.meeting_time DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Meetings</title>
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
<h2>📅 Upcoming Meetings</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success">Meeting added successfully!</div>
<?php } ?>

<div class="card mb-4">
<div class="card-header"><h5>Schedule New Meeting</h5></div>
<div class="card-body">
<form method="POST">
<div class="mb-3">
<label>Meeting Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control" rows="3" required></textarea>
</div>

<div class="mb-3">
<label>Select Employee(s)</label>
<div style="border:1px solid #ddd;padding:10px;border-radius:5px;max-height:200px;overflow-y:auto;">
<?php 
mysqli_data_seek($employees, 0);
while($emp = mysqli_fetch_assoc($employees)){ ?>
<div class="form-check">
<input class="form-check-input" type="checkbox" name="employee_id[]" value="<?= $emp['id'] ?>" id="emp<?= $emp['id'] ?>">
<label class="form-check-label" for="emp<?= $emp['id'] ?>">
<?= $emp['name'] ?>
</label>
</div>
<?php } ?>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Meeting Date</label>
<input type="date" name="meeting_date" id="meeting_date" class="form-control" required>
</div>
<div class="col-md-6 mb-3">
<label>Meeting Time</label>
<input type="time" name="meeting_time" class="form-control" required>
</div>
</div>

<button name="add_meeting" class="btn btn-primary">Schedule Meeting</button>
</form>
</div>
</div>

<h5>All Meetings</h5>
<table class="table table-striped">
<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Employee</th>
<th>Date</th>
<th>Time</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($m = mysqli_fetch_assoc($meetings)){ ?>
<tr>
<td><?= $m['id'] ?></td>
<td><?= $m['meeting_title'] ?></td>
<td><?= $m['meeting_description'] ?></td>
<td><?= $m['employee_name'] ?? 'N/A' ?></td>
<td><?= $m['meeting_date'] ?></td>
<td><?= $m['meeting_time'] ?></td>
<td>
<a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this meeting?')">Delete</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>

<script>
// Set minimum date to today for meeting date
const meetingDateInput = document.getElementById('meeting_date');
const today = new Date().toISOString().split('T')[0];
meetingDateInput.setAttribute('min', today);
</script>

</body>
</html>
