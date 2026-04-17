<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']) || !isset($_GET['id'])){
    exit("Invalid request");
}

$user_id = $_SESSION['user_id'];
$salary_id = mysqli_real_escape_string($conn, $_GET['id']);

$sal = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM salary WHERE id='$salary_id' AND user_id='$user_id'"));

if($sal){
    $total_earn = $sal['basic_salary'] + $sal['hra'] + $sal['da'];
    $total_deduct = $sal['pf'] + $sal['tax'];
    $net_salary = $total_earn - $total_deduct;
?>

<table class="table table-bordered">
<tr><th colspan="2">Earnings</th></tr>
<tr><td>Basic Salary</td><td>₹<?= $sal['basic_salary'] ?></td></tr>
<tr><td>HRA</td><td>₹<?= $sal['hra'] ?></td></tr>
<tr><td>DA</td><td>₹<?= $sal['da'] ?></td></tr>

<tr><th colspan="2">Deductions</th></tr>
<tr><td>PF</td><td>₹<?= $sal['pf'] ?></td></tr>
<tr><td>Tax</td><td>₹<?= $sal['tax'] ?></td></tr>

<tr class="table-success">
<th>Net Salary</th>
<th>₹<?= $net_salary ?></th>
</tr>
</table>

<p><b>Month:</b> <?= $sal['month'] ?></p>

<button onclick="window.print()" class="btn btn-primary">Print Salary Slip</button>

<?php } else {
    echo "<p>Salary record not found.</p>";
}
?>
