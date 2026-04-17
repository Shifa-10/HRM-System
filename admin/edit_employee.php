<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

// Handle edit form submission
if(isset($_POST['update_employee'])){
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    
    $update = "UPDATE users SET name='$name', email='$email', address='$address', phone='$phone', gender='$gender', department='$department', designation='$designation', salary='$salary' WHERE id='$id'";
    
    if(mysqli_query($conn, $update)){
        echo "<script>alert('Employee Updated Successfully'); window.location='edit_employee.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Get employee data if ID is provided
$employee = null;
if(isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id' AND role='Employee' AND deleted_at IS NULL");
    $employee = mysqli_fetch_assoc($result);
}

$employees = mysqli_query($conn, "SELECT id, name, email, department FROM users WHERE role='Employee' AND deleted_at IS NULL ORDER BY name");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.sidebar{width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover{background:#2563eb;color:#fff;}
.content{margin-left:280px;padding:20px;}
.card-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.06);margin-bottom:20px;}
.emp-card{padding:15px;margin:10px 0;border:1px solid #ddd;border-radius:8px;display:flex;justify-content:space-between;align-items:center;}
.emp-card:hover{background:#e3f2fd;}
</style>
</head>
<body>

<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <!-- <a href="tasks.php"><i class="bi bi-list-task"></i> Tasks</a> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a> 
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" style="color:#ff4d4d;"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <?php if($employee): ?>
    <h4 class="mb-4">✏️ Edit Employee</h4>
    <div class="card-box">
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $employee['id']; ?>">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $employee['name']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo $employee['email']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?php echo $employee['address']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="<?php echo $employee['phone']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select" required>
                    <option value="Male" <?php echo $employee['gender']=='Male'?'selected':''; ?>>Male</option>
                    <option value="Female" <?php echo $employee['gender']=='Female'?'selected':''; ?>>Female</option>
                    <option value="Other" <?php echo $employee['gender']=='Other'?'selected':''; ?>>Other</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Department</label>
                <select name="department" class="form-select" required>
                    <option value="IT" <?php echo $employee['department']=='IT'?'selected':''; ?>>IT</option>
                    <option value="Accounts" <?php echo $employee['department']=='Accounts'?'selected':''; ?>>Accounts</option>
                    <option value="Marketing" <?php echo $employee['department']=='Marketing'?'selected':''; ?>>Marketing</option>
                    <option value="Sales" <?php echo $employee['department']=='Sales'?'selected':''; ?>>Sales</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Designation</label>
                <input type="text" name="designation" class="form-control" value="<?php echo $employee['designation']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Salary</label>
                <input type="number" name="salary" class="form-control" value="<?php echo $employee['salary']; ?>" required>
            </div>
            <button type="submit" name="update_employee" class="btn btn-success">Update Employee</button>
            <a href="edit_employee.php" class="btn btn-secondary">Cancel</a>
            <a href="dashboard.php" class="btn btn-dark">Back to Dashboard</a>
        </form>
    </div>
    <?php else: ?>
    <h4 class="mb-4">✏️ Select Employee to Edit</h4>
    <div class="card-box">
        <a href="dashboard.php" class="btn btn-dark mb-3">Back to Dashboard</a>
        <?php while($emp = mysqli_fetch_assoc($employees)){ ?>
        <div class="emp-card">
            <div>
                <strong><?php echo $emp['name']; ?></strong><br>
                <small><?php echo $emp['email']; ?> | <?php echo $emp['department']; ?></small>
            </div>
            <a href="edit_employee.php?id=<?php echo $emp['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
        </div>
        <?php } ?>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
