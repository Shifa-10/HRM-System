<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: ../HR/login.php");
    exit();
}

if(isset($_POST['add_salary'])){
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $basic = floatval($_POST['basic']);
    $hra = floatval($_POST['hra']);
    $da = floatval($_POST['da']);
    $pf = floatval($_POST['pf']);
    $tax = floatval($_POST['tax']);
    $month = mysqli_real_escape_string($conn, $_POST['month']);
    
    // Validate month - prevent future months
    $current_month = date('Y-m');
    if($month > $current_month){
        header("Location: salary.php?error=future");
        exit;
    }
    
    // Check for duplicate salary distribution
    $check = mysqli_query($conn, "SELECT * FROM salary WHERE user_id='$user_id' AND month='$month'");
    if(mysqli_num_rows($check) > 0){
        header("Location: salary.php?error=duplicate");
        exit;
    }
    
    mysqli_query($conn,"INSERT INTO salary(user_id,basic_salary,hra,da,pf,tax,month,status)
    VALUES('$user_id','$basic','$hra','$da','$pf','$tax','$month','Paid')");
    
    header("Location: salary.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Salary Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body{font-family:Segoe UI;background:#f4f6f9;margin:0;}
.sidebar{width:260px;height:100vh;position:fixed;background:#111827;padding:20px;color:#fff;}
.sidebar h4{font-weight:bold;margin-bottom:20px;}
.sidebar a{display:block;color:#9ca3af;text-decoration:none;padding:12px;border-radius:8px;margin:6px 0;font-size:15px;}
.sidebar a:hover,.sidebar .active{background:#2563eb;color:#fff;}
.content{margin-left:280px;padding:20px;}
.calc-box{background:#f8f9fa;padding:15px;border-radius:8px;margin-top:15px;}
</style>
</head>
<body>

<div class="sidebar">
    <h4>🏢 Company Admin</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
     <a href="#" onclick="toggleSubmenu(event, 'reports')"><i class="bi bi-file-earmark-text"></i> Reports <i class="bi bi-chevron-down float-end"></i></a>
    <!--<div class="submenu" id="reports">
        <a href="reports.php?type=employee"><i class="bi bi-people"></i> Employee Report</a>
        <a href="reports.php?type=attendance"><i class="bi bi-clock-history"></i> Attendance Report</a>
        <a href="reports.php?type=leave"><i class="bi bi-calendar-x"></i> Leave Report</a>
        <a href="reports.php?type=task"><i class="bi bi-list-check"></i> Task Report</a>
        <a href="reports.php?type=salary"><i class="bi bi-cash-stack"></i> Salary Report</a>
        <a href="reports.php?type=meeting"><i class="bi bi-calendar-event"></i> Meeting Report</a>
    </div> -->
    <!-- <a href="tasks.php"><i class="bi bi-list-task"></i> Tasks</a> -->
    <a href="attendance.php"><i class="bi bi-clock"></i> Attendance</a>
    <a href="approve_leave.php"><i class="bi bi-calendar-check"></i> Approve Leave</a>
    <a href="salary.php" class="active"><i class="bi bi-cash"></i> Salary</a>
    <!-- <a href="settings.php"><i class="bi bi-gear"></i> Settings</a> -->
    <a href="logout.php" style="color:#ff4d4d;"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="content">
<h2>Salary Management</h2>

<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success" id="alertMsg">Salary added successfully!</div>
<?php } ?>

<?php if(isset($_GET['error']) && $_GET['error']=='future'){ ?>
<div class="alert alert-danger" id="alertMsg">Salary cannot be processed for future months.</div>
<?php } ?>

<?php if(isset($_GET['error']) && $_GET['error']=='duplicate'){ ?>
<div class="alert alert-danger" id="alertMsg">Salary for this employee has already been distributed for the selected month.</div>
<?php } ?>

<div class="card col-md-8">
<div class="card-body">
<form method="POST">
<div class="mb-3">
<label>Select HR</label>
<select name="user_id" class="form-control" onchange="loadSalary(this.value)" required>
<option value="">-- Select HR --</option>
<?php
$hr = mysqli_query($conn,"SELECT id,name,salary FROM users WHERE role='hr' AND deleted_at IS NULL");
while($h=mysqli_fetch_assoc($hr)){
    echo "<option value='{$h['id']}' data-salary='{$h['salary']}'>{$h['name']}</option>";
}
?>
</select>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Basic Salary</label>
<input type="number" name="basic" id="basic" class="form-control" oninput="calc()" required>
</div>
<div class="col-md-6 mb-3">
<label>HRA (%)</label>
<input type="number" id="hra_per" class="form-control" value="20" oninput="calc()">
<input type="hidden" name="hra" id="hra">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>DA (%)</label>
<input type="number" id="da_per" class="form-control" value="10" oninput="calc()">
<input type="hidden" name="da" id="da">
</div>
<div class="col-md-6 mb-3">
<label>PF (%)</label>
<input type="number" id="pf_per" class="form-control" value="12" oninput="calc()">
<input type="hidden" name="pf" id="pf">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label>Tax (%)</label>
<input type="number" id="tax_per" class="form-control" value="5" oninput="calc()">
<input type="hidden" name="tax" id="tax">
</div>
<div class="col-md-6 mb-3">
<label>Month</label>
<input type="month" name="month" class="form-control" max="<?php echo date('Y-m'); ?>" required>
</div>
</div>

<div class="calc-box">
<h5>Salary Breakdown</h5>
<table class="table table-sm">
<tr><td>Basic Salary:</td><td>₹<span id="show_basic">0</span></td></tr>
<tr><td>HRA:</td><td>₹<span id="show_hra">0</span></td></tr>
<tr><td>DA:</td><td>₹<span id="show_da">0</span></td></tr>
<tr class="table-success"><th>Gross Salary:</th><th>₹<span id="gross">0</span></th></tr>
<tr><td>PF Deduction:</td><td>₹<span id="show_pf">0</span></td></tr>
<tr><td>Tax Deduction:</td><td>₹<span id="show_tax">0</span></td></tr>
<tr class="table-info"><th>Net Salary:</th><th>₹<span id="net">0</span></th></tr>
</table>
</div>

<button name="add_salary" class="btn btn-primary mt-3">Add Salary</button>
</form>
</div>
</div>

</div>

<script>
function loadSalary(userId){
    if(userId){
        const select = document.querySelector('select[name="user_id"]');
        const salary = select.options[select.selectedIndex].getAttribute('data-salary');
        document.getElementById('basic').value = salary || 0;
        calc();
    } else {
        document.getElementById('basic').value = '';
        calc();
    }
}

function calc(){
    let basic = parseFloat(document.getElementById('basic').value) || 0;
    let hra_per = parseFloat(document.getElementById('hra_per').value) || 0;
    let da_per = parseFloat(document.getElementById('da_per').value) || 0;
    let pf_per = parseFloat(document.getElementById('pf_per').value) || 0;
    let tax_per = parseFloat(document.getElementById('tax_per').value) || 0;
    
    let hra = (basic * hra_per) / 100;
    let da = (basic * da_per) / 100;
    let gross = basic + hra + da;
    let pf = (basic * pf_per) / 100;
    let tax = (gross * tax_per) / 100;
    let net = gross - pf - tax;
    
    document.getElementById('show_basic').textContent = basic.toFixed(2);
    document.getElementById('show_hra').textContent = hra.toFixed(2);
    document.getElementById('show_da').textContent = da.toFixed(2);
    document.getElementById('gross').textContent = gross.toFixed(2);
    document.getElementById('show_pf').textContent = pf.toFixed(2);
    document.getElementById('show_tax').textContent = tax.toFixed(2);
    document.getElementById('net').textContent = net.toFixed(2);
    
    document.getElementById('hra').value = hra.toFixed(2);
    document.getElementById('da').value = da.toFixed(2);
    document.getElementById('pf').value = pf.toFixed(2);
    document.getElementById('tax').value = tax.toFixed(2);
}

const alertMsg = document.getElementById('alertMsg');
if(alertMsg){
    setTimeout(() => {
        alertMsg.style.display = 'none';
    }, 10000);
}
</script>

</body>
</html>
