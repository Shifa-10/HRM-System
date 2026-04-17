<?php
session_start();
include("../config/db.php");

// Admin Auth Check
if(!isset($_SESSION['admin_id'])){
    header("Location: HR/login.php");
    exit();
}

// Fetch Dashboard Stats
$users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"));
$emp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users WHERE role='employee'"));
$hr = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users WHERE role='hr'"));

// Fetch month-wise user growth data for last 6 months
$monthlyData = [];
$monthLabels = [];
for($i = 5; $i >= 0; $i--){
    $month = date('Y-m', strtotime("-$i months"));
    $monthLabel = date('M', strtotime("-$i months"));
    $count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE DATE_FORMAT(date_of_joining, '%Y-%m') = '$month'"));
    $monthlyData[] = $count['total'];
    $monthLabels[] = $monthLabel;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ultimate Admin Dashboard</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}

/* Sidebar */
.sidebar{
 width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;
}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover,.sidebar .active{background:#2563eb;color:#fff;}
.sidebar .submenu{padding-left:20px;display:none;}
.sidebar .submenu a{font-size:14px;padding:8px 12px;}
.sidebar .submenu.show{display:block;}
.logout{color:#ff4d4d;}

/* Content */
.content{margin-left:280px;padding:20px;}
.topbar{background:#fff;padding:15px;border-radius:10px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 5px 15px rgba(0,0,0,0.05);}
.profile{border-radius:50%;width:40px;}

/* Cards */
.stat-card{border-left:5px solid #2563eb;padding:20px;border-radius:12px;background:#fff;box-shadow:0 8px 20px rgba(0,0,0,0.06);} 
.stat-card h3{font-size:28px;font-weight:700;}
.card-box{background:#fff;padding:20px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.06);} 

/* Dark Mode */
.dark-mode{background:#111827;color:white;}
.dark-mode .sidebar{background:#000;}
.dark-mode .topbar,.dark-mode .card-box,.dark-mode .stat-card{background:#1f2937;color:white;}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#" onclick="toggleSubmenu(event, 'reports')"><i class="bi bi-file-earmark-text"></i> Reports <i class="bi bi-chevron-down float-end"></i></a>
    <div class="submenu" id="reports">
        <a href="reports.php?type=employee"><i class="bi bi-people"></i> Employee Report</a>
        <a href="reports.php?type=attendance"><i class="bi bi-clock-history"></i> Attendance Report</a>
        <a href="reports.php?type=leave"><i class="bi bi-calendar-x"></i> Leave Report</a>
        <a href="reports.php?type=task"><i class="bi bi-list-check"></i> Task Report</a>
        <a href="reports.php?type=salary"><i class="bi bi-cash-stack"></i> Salary Report</a>
        <a href="reports.php?type=meeting"><i class="bi bi-calendar-event"></i> Meeting Report</a>
    </div>
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="content">

<!-- Top Bar -->
<div class="topbar">
    <h4>Welcome Admin 👋</h4>
    <div>
        <button id="darkMode" class="btn btn-sm btn-dark">🌙 Dark Mode</button>
        <!-- <img src="https://i.pravatar.cc/40" class="profile ms-3"> -->
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mt-3">
    <div class="col-md-3"><div class="stat-card"><h6>Total Users</h6><h3><?php echo $users['total']; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><h6>Employees</h6><h3><?php echo $emp['total']; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><h6>HR Accounts</h6><h3><?php echo $hr['total']; ?></h3></div></div>
    <div class="col-md-3"><div class="stat-card"><h6>Tasks</h6><h3>120</h3></div></div>
</div>

<!-- Employees Section -->
<div class="row g-4 mt-4">
    <div class="col-md-12">
        <h5 class="mb-3">👥 Employees</h5>
    </div>
    <div class="col-md-3">
        <a href="add_employee.php" style="text-decoration:none;">
            <div class="card-box text-center" style="cursor:pointer;transition:transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <i class="bi bi-person-plus-fill" style="font-size:48px;color:#2563eb;"></i>
                <h6 class="mt-3">Add Employee</h6>
                <p class="text-muted">Click to add new employee</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="edit_employee.php" style="text-decoration:none;">
            <div class="card-box text-center" style="cursor:pointer;transition:transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <i class="bi bi-pencil-square" style="font-size:48px;color:#28a745;"></i>
                <h6 class="mt-3">Edit Employee</h6>
                <p class="text-muted">Click to edit employee</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="delete_employee.php" style="text-decoration:none;">
            <div class="card-box text-center" style="cursor:pointer;transition:transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <i class="bi bi-trash-fill" style="font-size:48px;color:#dc3545;"></i>
                <h6 class="mt-3">Delete Employee</h6>
                <p class="text-muted">Click to delete employee</p>
            </div>
        </a>
    </div>
</div>


<!-- Charts -->
<div class="row g-4 mt-4">
    <div class="col-md-8">
        <div class="card-box">
            <h6>User Growth Analytics</h6>
            <canvas id="lineChart"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-box">
            <h6>Role Distribution</h6>
            <canvas id="pieChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Users Table -->
<div class="card-box mt-4">
<h6>Recent Users</h6>
<table class="table table-hover">
<thead>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>
</thead>
<tbody>
<?php
$recent = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC LIMIT 5");
while($r = mysqli_fetch_assoc($recent)){
 echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['email']}</td><td><span class='badge bg-primary'>{$r['role']}</span></td></tr>";
}
?>
</tbody>
</table>
</div>

</div>

<!-- Chart JS -->
<script>
new Chart(document.getElementById('lineChart'),{
 type:'line',
 data:{labels:<?php echo json_encode($monthLabels); ?>,datasets:[{label:'Users',data:<?php echo json_encode($monthlyData); ?>,borderWidth:2,borderColor:'#2563eb',backgroundColor:'rgba(37,99,235,0.1)',tension:0.4}]},
 options:{responsive:true,plugins:{legend:{display:true}}}
});

new Chart(document.getElementById('pieChart'),{
 type:'doughnut',
 data:{labels:['Employees','HR','Admin'],datasets:[{data:[<?php echo $emp['total']; ?>,<?php echo $hr['total']; ?>,1]}]}
});
</script>

<!-- Dark Mode Script -->
<script>
document.getElementById('darkMode').onclick=function(){
 document.body.classList.toggle('dark-mode');
}

function toggleSubmenu(e, id){
 e.preventDefault();
 document.getElementById(id).classList.toggle('show');
}
</script>

</body>
</html>
