<?php
include "../config/db.php";

// Fetch all salary records
$result = mysqli_query($conn, "SELECT * FROM salary");

$updated = 0;
while($row = mysqli_fetch_assoc($result)){
    $id = $row['id'];
    $basic = $row['basic_salary'] ?? 0;
    
    // Calculate allowances (10% of basic salary)
    $allowances = round($basic * 0.10, 2);
    
    // Calculate deductions (6.5% of basic salary for tax/PF)
    $deductions = round($basic * 0.065, 2);
    
    // Calculate net salary
    $net_salary = $basic + $allowances - $deductions;
    
    // Update the record
    $update = "UPDATE salary SET 
               allowances = $allowances, 
               deductions = $deductions, 
               net_salary = $net_salary 
               WHERE id = $id";
    
    if(mysqli_query($conn, $update)){
        $updated++;
        echo "✓ Updated salary record ID: $id (Basic: ₹$basic, Allowances: ₹$allowances, Deductions: ₹$deductions, Net: ₹$net_salary)<br>";
    }
}

echo "<br><b>Total $updated salary records updated successfully!</b><br>";
echo "<a href='reports.php?type=salary'>View Salary Report</a>";
?>
