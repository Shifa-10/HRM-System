<?php
session_start();
include("../config/db.php");

if($_SESSION['role'] != 'hr'){
    header("Location: ../login.php");
    exit;
}

$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));

// Handle Accept
if(isset($_GET['accept'])){
    $id = $_GET['accept'];
    
    // Get application details
    $result = mysqli_query($conn, "SELECT * FROM job_applications WHERE id=$id");
    $app = mysqli_fetch_assoc($result);

    // EMAIL VALIDATION (must start with letter)
    if(!preg_match("/^[a-zA-Z][a-zA-Z0-9._%+-]*@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $app['email'])){
        echo "<script>alert('Invalid Email! Email must start with a letter.'); window.location='job_applications.php';</script>";
        exit;
    }
    
    // Generate temporary password
    $temp_pass = 'Temp' . rand(1000, 9999);
    $hashed_pass = password_hash($temp_pass, PASSWORD_DEFAULT);
    
    // Create employee account
    $name = $app['full_name'];
    $email = $app['email'];
    $phone = $app['phone'];
    $address = $app['city'];
    $designation = $app['position'];
    $date_of_joining = date('Y-m-d');

    // Check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('An employee account with this email already exists.'); window.location='job_applications.php';</script>";
        exit;
    }
    
    $insert = "INSERT INTO users (name, email, password, address, phone, gender, role, department, designation, salary, date_of_joining, temp_password) 
               VALUES ('$name', '$email', '$hashed_pass', '$address', '$phone', 'Other', 'Employee', 'IT', '$designation', 0, '$date_of_joining', 1)";
    
    if(mysqli_query($conn, $insert)){
        // Update application status
        mysqli_query($conn, "UPDATE job_applications SET status='Accepted' WHERE id=$id");
        echo "<script>alert('Application Accepted!\\nEmployee Email: $email\\nTemporary Password: $temp_pass\\n\\nPlease share these credentials with the employee.'); window.location='job_applications.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle Reject
if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    mysqli_query($conn, "UPDATE job_applications SET status='Rejected' WHERE id=$id");
    echo "<script>alert('Application Rejected'); window.location='job_applications.php';</script>";
}

$applications = mysqli_query($conn, "SELECT * FROM job_applications ORDER BY applied_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Job Applications - HR Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f5f7fa;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
    overflow-y:auto;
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
.badge-pending{background:#ffc107;}
.badge-accepted{background:#28a745;}
.badge-rejected{background:#dc3545;}
</style>
</head>
<body>

<div class="sidebar">
<h4 class="text-center p-3">HR PANEL</h4>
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
<div class="container-fluid mt-4">
<h2>📋 Job Applications</h2>
<div class="card mt-4">
<div class="card-body">
<table class="table table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>City</th>
<th>Qualification</th>
<th>Position</th>
<th>Resume</th>
<th>Status</th>
<th>Applied Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($applications)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['full_name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['city']; ?></td>
<td><?php echo $row['qualification']; ?></td>
<td><?php echo $row['position']; ?></td>
<td><a href="../uploads/<?php echo $row['resume']; ?>" target="_blank" class="btn btn-sm btn-info">View Resume</a></td>
<td>
    <?php 
    $status = $row['status'];
    $badge_class = $status == 'Pending' ? 'badge-pending' : ($status == 'Accepted' ? 'badge-accepted' : 'badge-rejected');
    echo "<span class='badge $badge_class'>$status</span>";
    ?>
</td>
<td><?php echo date('d-M-Y', strtotime($row['applied_date'])); ?></td>
<td>
    <?php if($row['status'] == 'Pending'){ ?>
    <a href="?accept=<?php echo $row['id']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Accept this application?')">Accept</a>
    <a href="?reject=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Reject this application?')">Reject</a>
    <?php } else { ?>
    <span class="text-muted">No Action</span>
    <?php } ?>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>
</div>
</div>

</body>
</html>