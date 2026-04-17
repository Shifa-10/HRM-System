<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$type = isset($_GET['type']) ? $_GET['type'] : 'employee';
?>
<!DOCTYPE html>
<html>
<head>
<title>Reports - Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.sidebar{width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;overflow-y:auto;}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover,.sidebar .active{background:#2563eb;color:#fff;}
.sidebar .submenu{padding-left:20px;display:block;}
.sidebar .submenu a{font-size:14px;padding:8px 12px;}
.logout{color:#ff4d4d;}
.content{margin-left:280px;padding:20px;}
.card-box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.06);}
@media print{
.sidebar{display:none;}
.content{margin-left:0;}
button{display:none;}
#search{display:none;}
}
</style>
</head>
<body>

<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#" onclick="toggleSubmenu(event, 'reports')"><i class="bi bi-file-earmark-text"></i> Reports <i class="bi bi-chevron-down float-end"></i></a>
    <div class="submenu" id="reports">
        <a href="reports.php?type=employee" class="<?= $type=='employee'?'active':'' ?>"><i class="bi bi-people"></i> Employee Report</a>
        <a href="reports.php?type=attendance" class="<?= $type=='attendance'?'active':'' ?>"><i class="bi bi-clock-history"></i> Attendance Report</a>
        <a href="reports.php?type=leave" class="<?= $type=='leave'?'active':'' ?>"><i class="bi bi-calendar-x"></i> Leave Report</a>
        <a href="reports.php?type=task" class="<?= $type=='task'?'active':'' ?>"><i class="bi bi-list-check"></i> Task Report</a>
        <a href="reports.php?type=salary" class="<?= $type=='salary'?'active':'' ?>"><i class="bi bi-cash-stack"></i> Salary Report</a>
        <a href="reports.php?type=meeting" class="<?= $type=='meeting'?'active':'' ?>"><i class="bi bi-calendar-event"></i> Meeting Report</a>
    </div>
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php"><i class="bi bi-cash"></i> Salary</a>
    <a href="logout.php" class="logout"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
    <div class="card-box">
        
<?php if($type == 'employee'): ?>
    <h4><i class="bi bi-people"></i> Employee Report</h4>
    <hr>
    <input type="text" id="search" class="form-control mb-3" placeholder="Search employees...">
    <table class="table table-striped" id="reportTable">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Joining Date</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM users WHERE role='Employee' AND deleted_at IS NULL ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>".($row['department']??'N/A')."</td>
                <td>".($row['designation']??'N/A')."</td>
                <td>".($row['date_of_joining']??'N/A')."</td>
            </tr>";
        }
        ?>
        </tbody>
    </table>

<?php elseif($type == 'attendance'): ?>
    <h4><i class="bi bi-clock-history"></i> Attendance Report</h4>
    <hr>
    <input type="text" id="search" class="form-control mb-3" placeholder="Search attendance...">
    <table class="table table-striped" id="reportTable">
        <thead class="table-dark">
            <tr>
                <th>Employee</th>
                <th>Date</th>
                <th>Punch In</th>
                <th>Punch Out</th>
                <th>Working Hours</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT a.*, u.name FROM attendance a JOIN users u ON a.user_id=u.id ORDER BY a.date DESC LIMIT 100");
        while($row = mysqli_fetch_assoc($result)){
            $hours = 'N/A';
            $status = 'Pending';
            if($row['punch_out']){
                $diff = strtotime($row['punch_out']) - strtotime($row['punch_in']);
                $hours = round($diff/3600, 2).' hrs';
                $status = $diff >= 28800 ? 'Complete' : 'Incomplete';
            }
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['date']}</td>
                <td>{$row['punch_in']}</td>
                <td>".($row['punch_out']??'N/A')."</td>
                <td>$hours</td>
                <td><span class='badge bg-".($status=='Complete'?'success':'warning')."'>$status</span></td>
            </tr>";
        }
        ?>
        </tbody>
    </table>

<?php elseif($type == 'leave'): ?>
    <h4><i class="bi bi-calendar-x"></i> Leave Report</h4>
    <hr>
    <input type="text" id="search" class="form-control mb-3" placeholder="Search leaves...">
    <table class="table table-striped" id="reportTable">
        <thead class="table-dark">
            <tr>
                <th>Employee</th>
                <th>From Date</th>
                <th>To Date</th>
                <th>Reason</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT l.*, u.name FROM leaves l JOIN users u ON l.user_id=u.id ORDER BY l.id DESC");
        while($row = mysqli_fetch_assoc($result)){
            $status = $row['status'] ?? 'Pending';
            $badge = $status=='Approved'?'success':($status=='Rejected'?'danger':'warning');
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['from_date']}</td>
                <td>{$row['to_date']}</td>
                <td>{$row['reason']}</td>
                <td><span class='badge bg-$badge'>$status</span></td>
            </tr>";
        }
        ?>
        </tbody>
    </table>

<?php elseif($type == 'task'): ?>
    <h4><i class="bi bi-list-check"></i> Task Report</h4>
    <hr>
    <input type="text" id="search" class="form-control mb-3" placeholder="Search tasks...">
    <table class="table table-striped" id="reportTable">
        <thead class="table-dark">
            <tr>
                <th>Task Title</th>
                <th>Employee</th>
                <th>Deadline</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT t.*, ta.status, u.name FROM task_assign ta JOIN tasks t ON ta.task_id=t.id JOIN users u ON ta.employee_id=u.id ORDER BY t.id DESC");
        while($row = mysqli_fetch_assoc($result)){
            $status = $row['status'] ?? 'Pending';
            $badge = $status=='Completed'?'success':'warning';
            echo "<tr>
                <td>".($row['title']??$row['task_title'])."</td>
                <td>{$row['name']}</td>
                <td>".($row['deadline']??'N/A')."</td>
                <td><span class='badge bg-$badge'>$status</span></td>
            </tr>";
        }
        ?>
        </tbody>
    </table>

<?php elseif($type == 'salary'): ?>
    <h4><i class="bi bi-cash-stack"></i> Salary Report</h4>
    <hr>
    <input type="text" id="search" class="form-control mb-3" placeholder="Search salary...">
    <table class="table table-striped" id="reportTable">
        <thead class="table-dark">
            <tr>
                <th>Employee</th>
                <th>Month</th>
                <th>Basic Salary</th>
                <th>Allowances</th>
                <th>Deductions</th>
                <th>Net Salary</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT s.*, u.name FROM salary s JOIN users u ON s.user_id=u.id ORDER BY s.id DESC");
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['month']}</td>
                <td>₹".($row['basic_salary']??0)."</td>
                <td>₹".($row['allowances']??0)."</td>
                <td>₹".($row['deductions']??0)."</td>
                <td>₹".($row['net_salary']??0)."</td>
            </tr>";
        }
        ?>
        </tbody>
    </table>

<?php elseif($type == 'meeting'): ?>
    <h4><i class="bi bi-calendar-event"></i> Meeting Report</h4>
    <hr>
    <input type="text" id="search" class="form-control mb-3" placeholder="Search meetings...">
    <table class="table table-striped" id="reportTable">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Employee</th>
                <th>Date</th>
                <th>Time</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT m.*, u.name FROM meetings m LEFT JOIN users u ON m.employee_id=u.id ORDER BY m.meeting_date DESC");
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                <td>{$row['meeting_title']}</td>
                <td>".($row['name']??'N/A')."</td>
                <td>{$row['meeting_date']}</td>
                <td>{$row['meeting_time']}</td>
                <td>{$row['meeting_description']}</td>
            </tr>";
        }
        ?>
        </tbody>
    </table>

<?php endif; ?>

    <div class="mt-3">
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> Print Report</button>
        <button onclick="exportToExcel()" class="btn btn-success"><i class="bi bi-file-excel"></i> Export to Excel</button>
    </div>

    </div>
</div>

<script>
// Search functionality
document.getElementById('search').addEventListener('keyup', function(){
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#reportTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Export to Excel
function exportToExcel(){
    const table = document.getElementById('reportTable');
    let html = table.outerHTML;
    const url = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'report.xls';
    link.click();
}

function toggleSubmenu(e, id){
    e.preventDefault();
    document.getElementById(id).style.display = document.getElementById(id).style.display === 'none' ? 'block' : 'none';
}
</script>

</body>
</html>
