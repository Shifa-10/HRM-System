<?php
session_start();
include "../../config/db.php";

// Fetch all employees (exclude soft deleted)
$query = "SELECT * FROM users WHERE role = 'Employee' AND deleted_at IS NULL";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee List</title>
    <style>
        /* General page styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
            margin: 0;
            padding: 0;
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

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: 600;
        }

        /* Table container */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Table headers */
        table th {
            background-color: #2c3e50;
            color: #fff;
            text-align: left;
            padding: 12px 15px;
            font-weight: 600;
            font-size: 14px;
        }

        /* Table rows */
        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        /* Alternate row colors */
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Hover effect for rows */
        table tr:hover {
            background-color: #dce1e7;
            transition: background-color 0.3s ease;
        }

        /* Links (Edit/Delete) */
        table a {
            text-decoration: none;
            padding: 6px 12px;
            margin-right: 5px;
            border-radius: 4px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }

        /* Edit button style */
        table a[href*="edit_employee.php"] {
            background-color: #3498db;
        }
        table a[href*="edit_employee.php"]:hover {
            background-color: #2980b9;
        }

        /* Delete button style */
        table a[href*="delete_employee.php"] {
            background-color: #e74c3c;
        }
        table a[href*="delete_employee.php"]:hover {
            background-color: #c0392b;
        }

        /* Responsive table */
        @media screen and (max-width: 768px) {
            table thead {
                display: none;
            }
            table, table tbody, table tr, table td {
                display: block;
                width: 100%;
            }
            table tr {
                margin-bottom: 15px;
                border-bottom: 2px solid #ddd;
            }
            table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                padding-left: 15px;
                font-weight: 600;
                text-align: left;
            }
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
<h1>👥 Employee List</h1>
<a href="../employees.php" style="display:inline-block;margin-bottom:15px;padding:10px 20px;background:#6c757d;color:white;text-decoration:none;border-radius:5px;">Back</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Role</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Salary</th>
            <th>Date of Joining</th>
            <!-- <th>Actions</th> -->
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td data-label="ID"><?php echo $row['id']; ?></td>
            <td data-label="Name"><?php echo $row['name']; ?></td>
            <td data-label="Email"><?php echo $row['email']; ?></td>
            <td data-label="Password"><?php echo $row['password']; ?></td>
            <td data-label="Address"><?php echo $row['address']; ?></td>
            <td data-label="Phone"><?php echo $row['phone']; ?></td>
            <td data-label="Gender"><?php echo $row['gender']; ?></td>
            <td data-label="Role"><?php echo $row['role']; ?></td>
            <td data-label="Department"><?php echo $row['department']; ?></td>
            <td data-label="Designation"><?php echo $row['designation']; ?></td>
            <td data-label="Salary"><?php echo $row['salary']; ?></td>
            <td data-label="Date of Joining"><?php echo $row['date_of_joining']; ?></td>
            <!-- <td data-label="Actions">
                <a href="edit_employee.php?id=<?php echo $row['id']; ?>">Edit</a>
                <a href="delete_employee.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td> -->
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

</body>
</html>
