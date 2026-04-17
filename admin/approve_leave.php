<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

// Handle approve/reject
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'Approved' : 'Rejected';
    
    mysqli_query($conn, "UPDATE leaves SET status='$status' WHERE id='$id'");
    header("Location: approve_leave.php");
    exit();
}

// Fetch HR leave requests
$leaves = mysqli_query($conn, "SELECT l.*, u.name, u.email FROM leaves l JOIN users u ON l.user_id = u.id WHERE u.role='hr' ORDER BY l.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Approve Leave</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.sidebar{width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover,.sidebar .active{background:#2563eb;color:#fff;}
.content{margin-left:280px;padding:20px;}
.card-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.06);}
.badge{font-size:13px;padding:6px 12px;}
</style>
</head>
<body>

<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#" onclick="toggleSubmenu(event, 'reports')"><i class="bi bi-file-earmark-text"></i> Reports <i class="bi bi-chevron-down float-end"></i></a>
    <!-- <div class="submenu" id="reports">
        <a href="reports.php?type=employee"><i class="bi bi-people"></i> Employee Report</a>
        <a href="reports.php?type=attendance"><i class="bi bi-clock-history"></i> Attendance Report</a>
        <a href="reports.php?type=leave"><i class="bi bi-calendar-x"></i> Leave Report</a>
        <a href="reports.php?type=task"><i class="bi bi-list-check"></i> Task Report</a>
        <a href="reports.php?type=salary"><i class="bi bi-cash-stack"></i> Salary Report</a>
        <a href="reports.php?type=meeting"><i class="bi bi-calendar-event"></i> Meeting Report</a>
    </div> -->
    <!-- <a href="tasks.php"><i class="bi bi-list-task"></i> Tasks</a> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php" class="active"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" style="color:#ff4d4d;"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <h4 class="mb-4">📋 HR Leave Requests</h4>
    
    <div class="card-box">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>HR Name</th>
                    <th>Email</th>
                    <th>Leave Type</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Reason</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($leave = mysqli_fetch_assoc($leaves)){ ?>
                <tr>
                    <td><?php echo $leave['id']; ?></td>
                    <td><?php echo $leave['name']; ?></td>
                    <td><?php echo $leave['email']; ?></td>
                    <td><?php echo $leave['leave_type']; ?></td>
                    <td><?php echo $leave['from_date']; ?></td>
                    <td><?php echo $leave['to_date']; ?></td>
                    <td><?php echo $leave['reason']; ?></td>
                    <td>
                        <?php 
                        $status = $leave['status'];
                        $badge = $status=='Approved' ? 'bg-success' : ($status=='Rejected' ? 'bg-danger' : 'bg-warning');
                        echo "<span class='badge $badge'>$status</span>";
                        ?>
                    </td>
                    <td>
                        <?php if($leave['status'] == 'Pending'){ ?>
                        <a href="approve_leave.php?action=approve&id=<?php echo $leave['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                        <a href="approve_leave.php?action=reject&id=<?php echo $leave['id']; ?>" class="btn btn-sm btn-danger">Reject</a>
                        <?php } else { ?>
                        <span class="text-muted">-</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
