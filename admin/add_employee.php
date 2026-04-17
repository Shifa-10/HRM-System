<?php
include "../config/db.php";

if(isset($_POST['add_employee'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $role = $_POST['Role'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $date_of_joining = $_POST['date_of_joining'];

    // Use prepared statement to avoid SQL errors
    $stmt = $conn->prepare("INSERT INTO users (name,email,password,address,phone,gender,role,department,designation,salary,date_of_joining)
                            VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("sssssssssds", $name, $email, $password, $address, $phone, $gender, $role, $department, $designation, $salary, $date_of_joining);

    if($stmt->execute()){
        echo "<script>alert('Employee Added Successfully'); window.location='view_employee.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Employee</title>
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

.container{
    width:500px;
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

input, select{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:14px;
}

input:focus, select:focus{
    outline:none;
    border-color:#007bff;
}

button{
    width:100%;
    padding:12px;
    background:#007bff;
    border:none;
    color:white;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <!-- <a href="add_employee.php"><i class="bi bi-person-badge"></i> Employees</a> -->
    <!-- <a href="tasks.php"><i class="bi bi-list-task"></i> Tasks</a> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>


<div class="main">
<div class="container">
<h2>➕ Add Employee</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Employee Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="number" name="phone" placeholder="Phone" required>

    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option> 
        <option>Other</option>
    </select>

    <select name="Role" required>
        <option value="">Select Role</option>
        <option value="Employee">Employee</option>
        <option value="hr">HR</option>
    </select>

    <select name="department" required>
        <option value="">Select Department</option>
        <option>IT</option>
        <option>Accounts</option>
        <option>Marketing</option>
        <option>Sales</option>
    </select>

    <input type="text" name="designation" placeholder="Designation" required>
    <input type="number" name="salary" placeholder="Salary" required>
    <input type="date" name="date_of_joining" required>

    <button type="submit" name="add_employee">Add Employee</button>
    <a href="dashboard.php" style="display:block;text-align:center;margin-top:10px;padding:12px;background:#6c757d;color:white;text-decoration:none;border-radius:5px;">Back to Dashboard</a>
</form>
</div>
</div>

</body>
</html>
