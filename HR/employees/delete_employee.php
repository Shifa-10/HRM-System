<?php
session_start();
include("../../config/db.php");

// Check HR login
if($_SESSION['role'] != 'hr'){
    header("Location: ../../login.php");
    exit;
}

// Handle delete action (soft delete)
if(isset($_GET['id']) && isset($_GET['confirm'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $delete = "UPDATE users SET deleted_at = NOW() WHERE id = '$id' AND role='Employee'";
    if(mysqli_query($conn, $delete)){
        echo "<script>
                alert('Employee Deleted Successfully!');
                window.location='delete_employee.php';
              </script>";
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
    exit;
}

// Fetch all employees (exclude soft deleted)
$query = "SELECT * FROM users WHERE role = 'Employee' AND deleted_at IS NULL";
$employees = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Delete Employee</title>
<style>
body{
    background:#f4f6f9;
    font-family: Arial, sans-serif;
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

.list-container{
    width:80%;
    margin:50px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#333;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    background:#2c3e50;
    color:#fff;
    padding:12px;
    text-align:left;
}

table td{
    padding:12px;
    border-bottom:1px solid #e0e0e0;
}

table tr:hover{
    background:#f5f5f5;
}

table a{
    background:#dc3545;
    color:#fff;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
}

table a:hover{
    background:#c82333;
}
</style>
</head>
<body>

<div class="sidebar">
<h4 class="text-center p-3" style="padding:15px;">HR PANEL</h4>
<a href="../hr_db.php">Dashboard</a>
<a href="../employees.php">Employees</a>
<a href="../projects.php">Projects</a>
<a href="../meetings.php">Upcoming Meetings</a>
<a href="../leaves.php">Leave Requests</a>
<a href="../tasks.php">Assign Tasks</a>
<a href="../admin_salary.php">Salary Management</a>
<a href="../logout.php">Logout</a>
</div>

<div class="main">
<div class="list-container">
<h2>🗑️ Select Employee to Delete</h2>
<a href="../employees.php" style="display:inline-block;margin-bottom:15px;padding:10px 20px;background:#6c757d;color:white;text-decoration:none;border-radius:5px;">Back</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while($emp = mysqli_fetch_assoc($employees)){ ?>
        <tr>
            <td><?php echo $emp['id']; ?></td>
            <td><?php echo $emp['name']; ?></td>
            <td><?php echo $emp['email']; ?></td>
            <td><?php echo $emp['department']; ?></td>
            <td><?php echo $emp['designation']; ?></td>
            <td>
                <a href="delete_employee.php?id=<?php echo $emp['id']; ?>&confirm=1" onclick="return confirm('Are you sure you want to delete this employee?')">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
</div>

</body>
</html>
