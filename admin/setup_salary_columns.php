<?php
include "../config/db.php";

$sql1 = "ALTER TABLE salary ADD COLUMN allowances DECIMAL(10,2) DEFAULT 0 AFTER basic_salary";
$sql2 = "ALTER TABLE salary ADD COLUMN deductions DECIMAL(10,2) DEFAULT 0 AFTER allowances";
$sql3 = "ALTER TABLE salary ADD COLUMN net_salary DECIMAL(10,2) DEFAULT 0 AFTER deductions";

if(mysqli_query($conn, $sql1)){
    echo "✓ Column 'allowances' added<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

if(mysqli_query($conn, $sql2)){
    echo "✓ Column 'deductions' added<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

if(mysqli_query($conn, $sql3)){
    echo "✓ Column 'net_salary' added<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

echo "<br><b>Setup completed! Now update salary records with allowances, deductions, and net_salary values.</b>";
?>
