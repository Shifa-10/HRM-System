<?php
include("../../config/db.php");

// Handle form submission
if(isset($_POST['update_employee'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $role = $_POST['role'];
    $department = $_POST['department'];
    $designation = $_POST['designation'];
    $salary = $_POST['salary'];
    $date_of_joining = $_POST['date_of_joining'];
    
    $update_query = "UPDATE users SET name='$name', email='$email', address='$address', phone='$phone', gender='$gender', role='$role', department='$department', designation='$designation', salary='$salary', date_of_joining='$date_of_joining' WHERE id=$id";
    
    if(mysqli_query($conn, $update_query)){
        echo "<script>alert('Employee Updated Successfully'); window.location='view_employee.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Check if ID is passed
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "SELECT * FROM users WHERE id=$id";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        $showForm = true;
    } else {
        echo "Employee not found!";
        exit();
    }
} else {
    // Show employee list to select
    $showForm = false;
    $query = "SELECT * FROM users WHERE role = 'Employee'";
    $employees = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Employee</title>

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
    width:450px;
    margin:50px auto;
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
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
    background:#28a745;
    border:none;
    color:white;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#218838;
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
    background:#ffc107;
    color:#fff;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
}

table a:hover{
    background:#e0a800;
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
<?php if($showForm){ ?>
<div class="container">
<h2>✏️ Edit Employee</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    
    <input type="text" name="name" value="<?php echo $row['name']; ?>" placeholder="Employee Name" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed" required>
    
    <input type="email" name="email" value="<?php echo $row['email']; ?>" placeholder="Email" pattern="[A-Za-z][A-Za-z0-9._-]*@[A-Za-z0-9.-]+\.[A-Za-z]{2,}" title="Email must start with a letter (e.g., shifa@gmail.com or shifa12@gmail.com)" required>
    
    <input type="text" name="address" value="<?php echo $row['address']; ?>" placeholder="Address" required>
    
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>" placeholder="Phone" pattern="[0-9]{10}" title="Phone number must be exactly 10 digits" required>
    
    <select name="gender" required>
        <option value="<?php echo $row['gender']; ?>"><?php echo $row['gender']; ?></option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select>
    
    <select name="role" required>
        <option value="<?php echo $row['role']; ?>"><?php echo $row['role']; ?></option>
        <option value="Employee">Employee</option>
        <option value="HR">HR</option>
    </select>

    <select name="department" required>
        <option value="<?php echo $row['department']; ?>"><?php echo $row['department']; ?></option>
        <option value="IT">IT</option>
        <option value="Accounts">Accounts</option>
        <option value="Marketing">Marketing</option>
        <option value="Sales">Sales</option>
    </select>
    
    <input type="text" name="designation" value="<?php echo $row['designation']; ?>" placeholder="Designation" pattern="[A-Za-z\s]+" title="Only letters and spaces allowed" required>
    
    <input type="number" name="salary" value="<?php echo $row['salary']; ?>" placeholder="Salary" required>
    
    <input type="date" name="date_of_joining" value="<?php echo $row['date_of_joining']; ?>" required>
    
    <button type="submit" name="update_employee">Update Employee</button>
    <a href="../employees.php" style="display:block;text-align:center;margin-top:10px;padding:12px;background:#6c757d;color:white;text-decoration:none;border-radius:5px;">Back</a>
</form>
</div>
<?php } else { ?>
<div class="list-container">
<h2>✏️ Select Employee to Edit</h2>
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
                <a href="edit_employee.php?id=<?php echo $emp['id']; ?>">Edit</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
<?php } ?>
</div>

</body>
</html>
