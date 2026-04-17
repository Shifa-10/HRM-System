<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$email = $_SESSION['email'];
$today = date("Y-m-d");

// Punch In
if(isset($_POST['punch_in'])){
    $check = mysqli_query($conn,"SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'");
    if(mysqli_num_rows($check)==0){
        mysqli_query($conn,"INSERT INTO attendance(user_id,date,punch_in) VALUES('$user_id','$today',NOW())");
    }
}

// Today Attendance
$today_att = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'"));

// Punch Out
if(isset($_POST['punch_out'])){
    if($today_att){
        $punch_in_time = strtotime($today_att['punch_in']);
        $punch_out_time = time();
        $total_seconds = $punch_out_time - $punch_in_time;
        $total_hours = $total_seconds / 3600;
        $overtime_hours = max(0, $total_hours - 8);
        
        mysqli_query($conn,"UPDATE attendance SET punch_out=NOW(), overtime_hours='$overtime_hours' WHERE user_id='$user_id' AND date='$today'");
        $today_att = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM attendance WHERE user_id='$user_id' AND date='$today'"));
    }
}

// Clear Attendance History
if(isset($_POST['clear_history'])){
    mysqli_query($conn,"DELETE FROM attendance WHERE user_id='$user_id'");
    $today_att = null;
}

// Employee Data
$emp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));

// Update Profile
if(isset($_POST['update_profile'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    mysqli_query($conn,"UPDATE users SET name='$name', email='$email', address='$address', phone='$phone' WHERE id='$user_id'");
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    $emp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));
}

// Count unviewed projects
$project_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM projects WHERE id NOT IN (SELECT project_id FROM project_views WHERE user_id='$user_id')"));

// Count pending tasks (from both HR and Admin)
$task_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM task_assign WHERE employee_id='$user_id' AND status='Pending' AND (viewed IS NULL OR viewed=0)")) + mysqli_num_rows(mysqli_query($conn,"SELECT * FROM task_assignments WHERE employee_id='$user_id' AND (viewed IS NULL OR viewed=0)"));

// Count upcoming meetings
$meeting_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM meetings WHERE employee_id='$user_id' AND meeting_date >= CURDATE() AND (viewed IS NULL OR viewed=0)"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f4f6f9;font-family:Arial;}
.sidebar{
 width:220px;height:100vh;background:#2c3e50;position:fixed;left:0;top:0;color:white;
}
.sidebar a{
 display:block;padding:12px;color:white;text-decoration:none;border-left:4px solid transparent;
}
.sidebar a:hover,.sidebar a.active{background:#34495e;border-left:4px solid #3498db;}
.main{margin-left:230px;padding:20px;}
.card-box{display:none;background:white;padding:20px;border-radius:10px;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.card-box.active{display:block;}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
<h4 class="text-center p-3">Employee Panel</h4>
<a href="#profile" class="active">Profile</a>
<a href="#attendance">Attendance</a>
<a href="#todo">To-Do Tasks <?php if($task_count > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $task_count ?></span><?php } ?></a>
<a href="#meetings">Meetings <?php if($meeting_count > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $meeting_count ?></span><?php } ?></a>
<a href="#projects">Projects <?php if($project_count > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $project_count ?></span><?php } ?></a>
<a href="#leave">Apply Leave</a>
<a href="#salary">Salary Summary</a>
<a href="#password">Reset Password</a>
<a href="logout.php">Logout</a>
</div>

<!-- Main -->
<div class="main">
<h3>Welcome, <?php echo $name; ?></h3>
<hr>

<!-- PROFILE -->
<!-- <div class="card-box<?php echo (!isset($_POST['punch_in']) && !isset($_POST['punch_out'])) ? ' active' : ''; ?>" id="profile">
<div style="display:flex;justify-content:space-between;align-items:center;">
<h4>👤 Profile</h4>
<button class="btn btn-sm btn-primary" onclick="toggleEdit()">✏️ Edit Profile</button>
</div>

<div id="viewProfile">
<table class="table">
<tr><th>Name</th><td><?php echo $emp['name']; ?></td></tr>
<tr><th>Email</th><td><?php echo $emp['email']; ?></td></tr>
<tr><th>Address</th><td><?php echo $emp['address'] ?? 'N/A'; ?></td></tr>
<tr><th>Gender</th><td><?php echo $emp['gender'] ?? 'N/A'; ?></td></tr>
<tr><th>Department</th><td><?php echo $emp['department'] ?? 'N/A'; ?></td></tr>
<tr><th>Designation</th><td><?php echo $emp['designation'] ?? 'N/A'; ?></td></tr>
<tr><th>Phone</th><td><?php echo $emp['phone'] ?? 'N/A'; ?></td></tr>
<tr><th>Salary</th><td><?php echo $emp['salary'] ?? 'N/A'; ?></td></tr>
</table>
</div>

<div id="editProfile" style="display:none;">
<form method="POST">
<input type="text" name="name" class="form-control mb-2" placeholder="Name" value="<?php echo $emp['name']; ?>" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email" value="<?php echo $emp['email']; ?>" required>
<input type="text" name="address" class="form-control mb-2" placeholder="Address" value="<?php echo $emp['address'] ?? ''; ?>">
<input type="text" name="phone" class="form-control mb-2" placeholder="Phone" value="<?php echo $emp['phone'] ?? ''; ?>">
<button type="submit" name="update_profile" class="btn btn-success">Save Changes</button>
<button type="button" class="btn btn-secondary" onclick="toggleEdit()">Cancel</button>
</form>
</div>
</div> -->

<!-- PROFILE -->
<div class="card-box<?php echo (!isset($_POST['punch_in']) && !isset($_POST['punch_out']) && !isset($_POST['clear_history'])) ? ' active' : ''; ?>" id="profile">

<!-- Profile Header -->
<div style="background:linear-gradient(135deg,#3498db,#2c3e50);color:white;padding:25px;border-radius:10px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
    
    <div style="display:flex;align-items:center;">
        <div style="width:80px;height:80px;border-radius:50%;background:white;color:#2c3e50;
        display:flex;align-items:center;justify-content:center;font-size:30px;font-weight:bold;margin-right:20px;">
            <?php echo strtoupper(substr($emp['name'],0,1)); ?>
        </div>
        
        <div>
            <h4 style="margin:0;"><?php echo $emp['name']; ?></h4>
            <small>
                <?php echo $emp['designation'] ?? 'Employee'; ?> |
                <?php echo $emp['department'] ?? 'Department'; ?>
            </small>
            <br>
            <span class="badge bg-success mt-2">Active</span>
        </div>
    </div>

    <button class="btn btn-light btn-sm" onclick="toggleEdit()">✏️ Edit Profile</button>
</div>


<!-- VIEW PROFILE -->
<div id="viewProfile">

<div class="row">
    
    <!-- Personal Info Card -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <h5 class="mb-3">Personal Information</h5>
                
                <div class="row mb-2">
                    <div class="col-4 text-muted">Email</div>
                    <div class="col-8"><?php echo $emp['email']; ?></div>
                </div>

                <div class="row mb-2">
                    <div class="col-4 text-muted">Phone</div>
                    <div class="col-8"><?php echo $emp['phone'] ?? 'N/A'; ?></div>
                </div>

                <div class="row mb-2">
                    <div class="col-4 text-muted">Address</div>
                    <div class="col-8"><?php echo $emp['address'] ?? 'N/A'; ?></div>
                </div>

                <div class="row mb-2">
                    <div class="col-4 text-muted">Gender</div>
                    <div class="col-8"><?php echo $emp['gender'] ?? 'N/A'; ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Salary Card -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 text-center" style="background:#f8f9fa;">
            <div class="card-body">
                <h6 class="text-muted">Monthly Salary</h6>
                <h3 style="color:#2c3e50;">₹<?php echo $emp['salary'] ?? '0'; ?></h3>
            </div>
        </div>
    </div>

</div>

</div>


<!-- EDIT PROFILE -->
<div id="editProfile" style="display:none;">
<div class="card shadow-sm border-0">
<div class="card-body">

<h5 class="mb-3">Edit Profile</h5>

<form method="POST">
<div class="row">
<div class="col-md-6 mb-2">
<input type="text" name="name" class="form-control" placeholder="Name"
value="<?php echo $emp['name']; ?>" required>
</div>

<div class="col-md-6 mb-2">
<input type="email" name="email" class="form-control" placeholder="Email"
value="<?php echo $emp['email']; ?>" required>
</div>

<div class="col-md-6 mb-2">
<input type="text" name="phone" class="form-control" placeholder="Phone"
value="<?php echo $emp['phone'] ?? ''; ?>">
</div>

<div class="col-md-6 mb-2">
<input type="text" name="address" class="form-control" placeholder="Address"
value="<?php echo $emp['address'] ?? ''; ?>">
</div>
</div>

<button type="submit" name="update_profile" class="btn btn-success">Save Changes</button>
<button type="button" class="btn btn-secondary" onclick="toggleEdit()">Cancel</button>

</form>
</div>
</div>
</div>

</div>

<!-- ATTENDANCE -->
<div class="card-box<?php echo (isset($_POST['punch_in']) || isset($_POST['punch_out']) || isset($_POST['clear_history'])) ? ' active' : ''; ?>" id="attendance">
<h4>📅 Mark Attendance</h4>

<?php if(!$today_att){ ?>
<form method="POST">
<button name="punch_in" class="btn btn-success">Punch In</button>
</form>
<?php } else { ?>
<p>Punch In: <b><?php echo $today_att['punch_in']; ?></b></p>

<div style="margin:20px 0;padding:15px;background:#f8f9fa;border-radius:8px;">
<h5>⏱️ Work Timer</h5>
<div style="font-size:24px;font-weight:bold;color:#2c3e50;margin:10px 0;" id="workTimer">00:00:00</div>
<div id="overtimeSection" style="display:none;margin-top:15px;">
<h6 style="color:#e74c3c;">⚠️ Overtime</h6>
<div style="font-size:20px;font-weight:bold;color:#e74c3c;" id="overtimeTimer">00:00:00</div>
</div>
</div>

<?php if(!$today_att['punch_out']){ ?>
<form method="POST">
<button name="punch_out" class="btn btn-danger">Punch Out</button>
</form>
<?php } else { ?>
<p>Punch Out: <b><?php echo $today_att['punch_out']; ?></b></p>
<p>Status: ✅ Completed</p>
<?php } } ?>

<hr>

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:15px;">
<div style="display:flex;align-items:center;">
<input type="checkbox" id="showHistory" style="width:20px;height:20px;margin-right:10px;cursor:pointer;" onchange="toggleHistory()">
<h5 style="margin:0;">Attendance History</h5>
</div>
<form method="POST" onsubmit="return confirm('Are you sure you want to clear all attendance history?');">
<button type="submit" name="clear_history" class="btn btn-sm btn-danger">Clear</button>
</form>
</div>

<div id="attendanceHistory" style="display:none;">
<table class="table table-bordered">
<tr><th>Date</th><th>In</th><th>Out</th><th>Overtime</th><th>Status</th></tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM attendance WHERE user_id='$user_id' ORDER BY date DESC");
while($row=mysqli_fetch_assoc($res)){
$status = "Pending";
if($row['punch_out']){
    $punch_in = strtotime($row['punch_in']);
    $punch_out = strtotime($row['punch_out']);
    $hours_worked = ($punch_out - $punch_in) / 3600;
    
    if($hours_worked < 4){
        $status = "Absent";
    } elseif($hours_worked >= 4 && $hours_worked < 8){
        $status = "Half Day";
    } else {
        $status = "Complete";
    }
}

// Check if late (after 9:00 AM)
$punch_in_time = date('H:i', strtotime($row['punch_in']));
if($punch_in_time > '09:00'){
    $status .= " / Late";
}

// Convert overtime hours to HH:MM:SS format for display
if($row['punch_out']){
    $punch_in = strtotime($row['punch_in']);
    $punch_out = strtotime($row['punch_out']);
    $total_seconds = $punch_out - $punch_in;
    $overtime_seconds = max(0, $total_seconds - (8 * 3600));
    
    if($overtime_seconds > 0){
        $ot_hours = floor($overtime_seconds / 3600);
        $ot_minutes = floor(($overtime_seconds % 3600) / 60);
        $ot_secs = $overtime_seconds % 60;
        $overtime = sprintf("%02d:%02d:%02d", $ot_hours, $ot_minutes, $ot_secs);
    } else {
        $overtime = '-';
    }
} else {
    $overtime = '-';
}
echo "<tr>
<td>{$row['date']}</td>
<td>{$row['punch_in']}</td>
<td>".($row['punch_out'] ?? 'N/A')."</td>
<td>$overtime</td>
<td>$status</td>
</tr>";
}
?>
</table>
</div>
</div>


<!-- TO DO TASKS -->
<div class="card-box" id="todo">
<h4>📌 My Tasks</h4>

<?php
// Mark tasks as viewed
if(isset($_GET['view_tasks'])){
    mysqli_query($conn, "UPDATE task_assign SET viewed=1 WHERE employee_id='$user_id'");
    mysqli_query($conn, "UPDATE task_assignments SET viewed=1 WHERE employee_id='$user_id'");
}
?>

<div id="task-success-msg" class="alert alert-success" style="display:none;">✅ Task status updated successfully!</div>

<table class="table table-bordered">
<tr>
<th>Task</th><th>Description</th><th>Deadline</th><th>Status</th><th>Update</th>
</tr>

<?php
$task_res = mysqli_query($conn,"SELECT tasks.*, task_assign.status, task_assign.id as assign_id 
FROM task_assign 
JOIN tasks ON tasks.id=task_assign.task_id 
WHERE task_assign.employee_id='$user_id' 
ORDER BY tasks.id DESC");

if($task_res && mysqli_num_rows($task_res) > 0){
while($task=mysqli_fetch_assoc($task_res)){
    $title = $task['title'] ?? $task['task_title'] ?? $task['task_name'] ?? 'N/A';
    $desc = $task['description'] ?? $task['task_description'] ?? $task['desc'] ?? 'N/A';
    $deadline = $task['deadline'] ?? $task['due_date'] ?? 'N/A';
?>
<tr id="task-row-<?= $task['assign_id'] ?>">
<td><?= htmlspecialchars($title) ?></td>
<td><?= htmlspecialchars($desc) ?></td>
<td><?= htmlspecialchars($deadline) ?></td>
<td><b><span id="status-<?= $task['assign_id'] ?>"><?= $task['status'] ?></span></b></td>

<td>
<form onsubmit="updateTask(event, <?= $task['assign_id'] ?>)">
<input type="hidden" name="status" id="select-<?= $task['assign_id'] ?>" value="Completed">
<button type="submit" class="btn btn-sm btn-success mt-1">Completed</button>
</form>
</td>

</tr>
<?php }} else { ?>
<tr><td colspan="5" class="text-center">No tasks assigned yet</td></tr>
<?php } ?>
</table>
</div>


<!-- PROJECTS -->
<div class="card-box" id="projects">
<h4>📁 All Projects</h4>

<?php
// Mark all projects as viewed when this section is opened
if(isset($_GET['view_projects'])){
    $all_projects = mysqli_query($conn, "SELECT id FROM projects");
    while($proj = mysqli_fetch_assoc($all_projects)){
        mysqli_query($conn, "INSERT IGNORE INTO project_views (user_id, project_id) VALUES ('$user_id', '{$proj['id']}')");
    }
}

$projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
if(mysqli_num_rows($projects) > 0){
while($p = mysqli_fetch_assoc($projects)){
?>
<div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:15px;border-left:4px solid #2c3e50;">
<h5 style="margin:0 0 10px 0;color:#2c3e50;"><?= htmlspecialchars($p['project_name']) ?></h5>
<p style="margin:5px 0;"><strong>Description:</strong> <?= htmlspecialchars($p['description']) ?></p>
<p style="margin:5px 0;"><strong>Deadline:</strong> <?= $p['end_date'] ?></p>
<p style="margin:5px 0;"><strong>Status:</strong> <span class="badge bg-<?= $p['status']=='Active'?'success':($p['status']=='Completed'?'primary':'warning') ?>"><?= $p['status'] ?></span></p>
</div>
<?php }} else { ?>
<div class="alert alert-info">No projects available yet.</div>
<?php } ?>
</div>


<!-- MEETINGS -->
<div class="card-box" id="meetings">
<h4>📅 My Meetings</h4>

<?php
// Mark meetings as viewed
if(isset($_GET['view_meetings'])){
    mysqli_query($conn, "UPDATE meetings SET viewed=1 WHERE employee_id='$user_id'");
}

$meetings = mysqli_query($conn, "SELECT * FROM meetings WHERE employee_id='$user_id' ORDER BY meeting_date DESC, meeting_time DESC");
if(mysqli_num_rows($meetings) > 0){
?>
<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>Title</th>
<th>Description</th>
<th>Date</th>
<th>Time</th>
</tr>
</thead>
<tbody>
<?php while($m = mysqli_fetch_assoc($meetings)){ ?>
<tr>
<td><?= htmlspecialchars($m['meeting_title']) ?></td>
<td><?= htmlspecialchars($m['meeting_description']) ?></td>
<td><?= date('d-M-Y', strtotime($m['meeting_date'])) ?></td>
<td><?= date('h:i A', strtotime($m['meeting_time'])) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
<?php } else { ?>
<div class="alert alert-info">No upcoming meetings scheduled.</div>
<?php } ?>
</div>


<!-- LEAVE -->
<div class="card-box" id="leave">
<h4>📝 Apply Leave</h4>
<?php if(isset($_GET['leave']) && $_GET['leave']=='success'){ ?>
<div class="alert alert-success">✅ Leave request successfully sent to HR</div>
<?php } elseif(isset($_GET['leave']) && $_GET['leave']=='error'){ ?>
<div class="alert alert-danger">❌ Reason must contain letters only</div>
<?php } ?>
<form method="POST" action="apply_leave.php">
<textarea name="reason" class="form-control mb-2" placeholder="Reason" maxlength="500" rows="4" required></textarea>
<input type="date" name="from_date" class="form-control mb-2" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
<input type="date" name="to_date" class="form-control mb-2" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
<button class="btn btn-primary">Apply</button>
</form>

<hr>
<h5>Leave History</h5>
<table class="table table-bordered">
<tr><th>From</th><th>To</th><th>Reason</th><th>Status</th></tr>
<?php
$leave_res = mysqli_query($conn,"SELECT * FROM leaves WHERE user_id='$user_id' ORDER BY id DESC");
while($leave=mysqli_fetch_assoc($leave_res)){
echo "<tr>
<td>{$leave['from_date']}</td>
<td>{$leave['to_date']}</td>
<td>{$leave['reason']}</td>
<td>".($leave['status'] ?? 'Pending')."</td>
</tr>";
}
?>
</table>
</div> 

<!-- SALARY SUMMARY -->
<div class="card-box" id="salary">
<h4>💰 Salary Summary</h4>

<h5>Salary History</h5>
<div id="salaryList" style="margin-bottom:20px;">
<?php
$all_salaries = mysqli_query($conn,"SELECT * FROM salary WHERE user_id='$user_id' ORDER BY id DESC");
if(mysqli_num_rows($all_salaries) > 0){
    while($sal_item = mysqli_fetch_assoc($all_salaries)){
        echo "<div style='padding:12px;margin:8px 0;background:#f8f9fa;border-left:4px solid #3498db;cursor:pointer;border-radius:5px;' onclick='showSalaryDetail({$sal_item['id']})'>
        <strong>{$sal_item['month']} Salary Credited</strong> ✅
        </div>";
    }
} else {
    echo "<p>No salary records found.</p>";
}
?>
</div>

<hr>

<div id="salaryDetail" style="display:none;">
<button class="btn btn-sm btn-secondary mb-3" onclick="document.getElementById('salaryDetail').style.display='none';document.getElementById('salaryList').style.display='block';">← Back to History</button>

<div id="salaryContent"></div>
</div>

</div>




<!-- PASSWORD -->
<div class="card-box" id="password">
<h4>🔑 Reset Password</h4>
<?php if(isset($_GET['password'])){ 
if($_GET['password']=='success'){ ?>
<div class="alert alert-success">✅ Password successfully changed</div>
<?php } elseif($_GET['password']=='mismatch'){ ?>
<div class="alert alert-danger">❌ Passwords do not match</div>
<?php } elseif($_GET['password']=='incorrect'){ ?>
<div class="alert alert-danger">❌ Current password is incorrect</div>
<?php }} ?>
<form method="POST" action="change_password.php">
<input type="password" name="current_password" class="form-control mb-2" placeholder="Old Password" minlength="6" required>
<input type="password" name="new_password" class="form-control mb-2" placeholder="New Password" minlength="6" required>
<input type="password" name="confirm_password" class="form-control mb-2" placeholder="Confirm Password" minlength="6" required>
<button name="reset_password" class="btn btn-warning">Change</button>
</form>
</div>

</div>

<!-- JS -->
<script>
document.querySelectorAll(".sidebar a").forEach(link=>{
 link.onclick = function(e){
   if(this.href.includes("logout")) return;
   e.preventDefault();
   document.querySelectorAll(".card-box").forEach(c=>c.classList.remove("active"));
   document.querySelectorAll(".sidebar a").forEach(a=>a.classList.remove("active"));
   let id = this.getAttribute("href").replace("#","");
   document.getElementById(id).classList.add("active");
   this.classList.add("active");
   
   // Mark tasks as viewed when To-Do link is clicked
   if(id === 'todo'){
       fetch('dashboard.php?view_tasks=1');
       // Remove badge count
       const badge = this.querySelector('span');
       if(badge) badge.remove();
   }
   
   // Mark projects as viewed when Projects link is clicked
   if(id === 'projects'){
       fetch('dashboard.php?view_projects=1');
       // Remove badge count
       const badge = this.querySelector('span');
       if(badge) badge.remove();
   }
   
   // Mark meetings as viewed when Meetings link is clicked
   if(id === 'meetings'){
       fetch('dashboard.php?view_meetings=1');
       // Remove badge count
       const badge = this.querySelector('span');
       if(badge) badge.remove();
   }
 };
});

<?php if(isset($_POST['punch_in']) || isset($_POST['punch_out']) || isset($_POST['clear_history'])){ ?>
document.querySelector('.sidebar a[href="#attendance"]').classList.add('active');
<?php } ?>

if(window.location.search.includes('leave=success')){
  document.querySelectorAll(".card-box").forEach(c=>c.classList.remove("active"));
  document.querySelectorAll(".sidebar a").forEach(a=>a.classList.remove("active"));
  document.getElementById('leave').classList.add('active');
  document.querySelector('.sidebar a[href="#leave"]').classList.add('active');
}

if(window.location.search.includes('password=')){
  document.querySelectorAll(".card-box").forEach(c=>c.classList.remove("active"));
  document.querySelectorAll(".sidebar a").forEach(a=>a.classList.remove("active"));
  document.getElementById('password').classList.add('active');
  document.querySelector('.sidebar a[href="#password"]').classList.add('active');
}

function updateTask(e, assignId){
  e.preventDefault();
  const status = document.getElementById('select-'+assignId).value;
  
  fetch('update_task.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'assign_id='+assignId+'&status='+encodeURIComponent(status)
  })
  .then(response => response.text())
  .then(data => {
    document.getElementById('status-'+assignId).textContent = status;
    const msg = document.getElementById('task-success-msg');
    msg.style.display = 'block';
    setTimeout(() => msg.style.display = 'none', 3000);
    
    // Remove badge count
    const todoLink = document.querySelector('.sidebar a[href="#todo"]');
    const badge = todoLink.querySelector('span');
    if(badge){
      const count = parseInt(badge.textContent) - 1;
      if(count > 0){
        badge.textContent = count;
      } else {
        badge.remove();
      }
    }
  });
}

// Timer functionality
<?php if($today_att && !$today_att['punch_out']){ ?>
const punchInTime = new Date('<?php echo date("Y-m-d H:i:s", strtotime($today_att["punch_in"])); ?>').getTime();
const EIGHT_HOURS = 8 * 60 * 60 * 1000;

function updateTimers(){
  const now = new Date().getTime();
  const elapsed = now - punchInTime;
  const remaining = EIGHT_HOURS - elapsed;
  
  if(remaining > 0){
    const hours = Math.floor(remaining / (1000 * 60 * 60));
    const minutes = Math.floor((remaining % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((remaining % (1000 * 60)) / 1000);
    document.getElementById('workTimer').textContent = 
      String(hours).padStart(2,'0')+':'+String(minutes).padStart(2,'0')+':'+String(seconds).padStart(2,'0');
  } else {
    document.getElementById('workTimer').textContent = '00:00:00';
    document.getElementById('overtimeSection').style.display = 'block';
    
    const overtime = elapsed - EIGHT_HOURS;
    const otHours = Math.floor(overtime / (1000 * 60 * 60));
    const otMinutes = Math.floor((overtime % (1000 * 60 * 60)) / (1000 * 60));
    const otSeconds = Math.floor((overtime % (1000 * 60)) / 1000);
    document.getElementById('overtimeTimer').textContent = 
      String(otHours).padStart(2,'0')+':'+String(otMinutes).padStart(2,'0')+':'+String(otSeconds).padStart(2,'0');
  }
}

updateTimers();
setInterval(updateTimers, 1000);
<?php } ?>

function toggleEdit(){
  document.getElementById('viewProfile').style.display = 
    document.getElementById('viewProfile').style.display === 'none' ? 'block' : 'none';
  document.getElementById('editProfile').style.display = 
    document.getElementById('editProfile').style.display === 'none' ? 'block' : 'none';
}

function showSalaryDetail(salaryId){
  fetch('get_salary_detail.php?id=' + salaryId)
  .then(response => response.text())
  .then(data => {
    document.getElementById('salaryContent').innerHTML = data;
    document.getElementById('salaryList').style.display = 'none';
    document.getElementById('salaryDetail').style.display = 'block';
  });
}

function toggleHistory(){
  const checkbox = document.getElementById('showHistory');
  const history = document.getElementById('attendanceHistory');
  history.style.display = checkbox.checked ? 'block' : 'none';
}
</script>

</body>
</html>
