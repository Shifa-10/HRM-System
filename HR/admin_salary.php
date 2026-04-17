<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr') header("Location: ../login.php");

$pending_leaves = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM leaves WHERE status='Pending' AND (viewed IS NULL OR viewed=0)"));
$pending_applications = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM job_applications WHERE status='Pending'"));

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
        header("Location: admin_salary.php?error=future");
        exit;
    }
    
    // Check for duplicate salary distribution
    $check = mysqli_query($conn, "SELECT * FROM salary WHERE user_id='$user_id' AND month='$month'");
    if(mysqli_num_rows($check) > 0){
        header("Location: admin_salary.php?error=duplicate");
        exit;
    }
    
    mysqli_query($conn,"INSERT INTO salary(user_id,basic_salary,hra,da,pf,tax,month,status)
    VALUES('$user_id','$basic','$hra','$da','$pf','$tax','$month','Paid')");
    
    header("Location: admin_salary.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Salary Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.sidebar{width:220px;height:100vh;background:#2c3e50;position:fixed;color:white;}
.sidebar a{display:block;padding:12px;color:white;text-decoration:none;}
.sidebar a:hover{background:#34495e;}
.main{margin-left:230px;padding:20px;}
.calc-box{background:#f8f9fa;padding:15px;border-radius:8px;margin-top:15px;}
</style>
</head>
<body>

<div class="sidebar">
<h4 class="p-3">HR PANEL</h4>
<a href="hr_db.php">Dashboard</a>
<a href="employees.php">Employees</a>
<a href="job_applications.php">Job Applications <?php if($pending_applications > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $pending_applications ?></span><?php } ?></a>
<a href="projects.php">Projects</a>
<a href="meetings.php">Upcoming Meetings</a>
<a href="leaves.php">Leave Requests <?php if($pending_leaves > 0){ ?><span style="background:#e74c3c;color:white;padding:2px 8px;border-radius:50%;font-size:12px;margin-left:5px;"><?= $pending_leaves ?></span><?php } ?></a>
<a href="tasks.php">Assign Tasks</a>
<a href="#" onclick="toggleSalaryMenu(event)" style="display:flex;justify-content:space-between;align-items:center;">Salary Management <span id="salaryArrow">▼</span></a>
<div id="salarySubmenu" style="display:none;background:#1a252f;">
<a href="admin_salary.php" style="padding-left:30px;">Manage Salary</a>
<a href="view_salary.php" style="padding-left:30px;">View My Salary</a>
</div>
<a href="logout.php">Logout</a>
</div>

<div class="main">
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
<label>Select Employee</label>
<select name="user_id" class="form-control" onchange="loadSalary(this.value)" required>
<option value="">-- Select Employee --</option>
<?php
$emp = mysqli_query($conn,"SELECT id,name,salary FROM users WHERE role='employee'");
while($e=mysqli_fetch_assoc($emp)){
    echo "<option value='{$e['id']}' data-salary='{$e['salary']}'>{$e['name']}</option>";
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
</script>

<script>
function toggleSalaryMenu(e){
    e.preventDefault();
    const submenu = document.getElementById('salarySubmenu');
    const arrow = document.getElementById('salaryArrow');
    if(submenu.style.display === 'none'){
        submenu.style.display = 'block';
        arrow.textContent = '▲';
    } else {
        submenu.style.display = 'none';
        arrow.textContent = '▼';
    }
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
