<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

// Get attendance data for last 7 days
$dates = [];
$hrAttendance = [];
$empAttendance = [];

for($i = 6; $i >= 0; $i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('M d', strtotime("-$i days"));
    
    // HR attendance count
    $hrCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as total FROM attendance WHERE date='$date' AND user_id IN (SELECT id FROM users WHERE role='hr')"));
    $hrAttendance[] = $hrCount['total'];
    
    // Employee attendance count
    $empCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as total FROM attendance WHERE date='$date' AND user_id IN (SELECT id FROM users WHERE role='Employee')"));
    $empAttendance[] = $empCount['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.sidebar{width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover,.sidebar .active{background:#2563eb;color:#fff;}
.content{margin-left:280px;padding:20px;}
.card-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.06);margin-bottom:20px;}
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
    <a href="attendance.php" class="active"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" style="color:#ff4d4d;"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <h4 class="mb-4">📊 Attendance Overview</h4>
    
    <div class="card-box">
        <h6>Last 7 Days Attendance</h6>
        <canvas id="attendanceChart"></canvas>
    </div>
</div>

<script>
new Chart(document.getElementById('attendanceChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [
            {
                label: 'HR Attendance',
                data: <?php echo json_encode($hrAttendance); ?>,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.1)',
                borderWidth: 2,
                tension: 0.4
            },
            {
                label: 'Employee Attendance',
                data: <?php echo json_encode($empAttendance); ?>,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.1)',
                borderWidth: 2,
                tension: 0.4
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

</body>
</html>
