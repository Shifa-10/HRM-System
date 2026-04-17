<?php
include "../../config/db.php";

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

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    
    if($check->num_rows > 0){
        echo "<script>alert('Email already exists!'); window.history.back();</script>";
        exit;
    }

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
<div class="container">
<h2>➕ Add Employee</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Employee Name" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed" required>
    <input type="email" name="email" placeholder="Email" pattern="[A-Za-z][A-Za-z0-9._-]*@[A-Za-z0-9.-]+\.[A-Za-z]{2,}" title="Email must start with a letter (e.g., shifa@gmail.com or shifa12@gmail.com)" required>
    <input type="password" name="password" placeholder="Password" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="phone" placeholder="Phone" pattern="[0-9]{10}" title="Phone number must be exactly 10 digits" required>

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

    <input type="text" name="designation" placeholder="Designation" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed" required>
    <input type="number" name="salary" placeholder="Salary" required>
    <input type="date" name="date_of_joining" required>

    <button type="submit" name="add_employee">Add Employee</button>
    <a href="../employees.php" style="display:block;text-align:center;margin-top:10px;padding:12px;background:#6c757d;color:white;text-decoration:none;border-radius:5px;">Back</a>
</form>
</div>
</div>

</body>
</html>
