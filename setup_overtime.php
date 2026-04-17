<?php
// Setup script to add overtime_hours column
include("config/db.php");

// Check if column exists
$check = mysqli_query($conn, "SHOW COLUMNS FROM attendance LIKE 'overtime_hours'");

if(mysqli_num_rows($check) == 0){
    $sql = "ALTER TABLE attendance ADD COLUMN overtime_hours DECIMAL(5,2) DEFAULT 0.00";
    if(mysqli_query($conn, $sql)){
        echo "✅ Overtime column added successfully!";
    } else {
        echo "❌ Error: " . mysqli_error($conn);
    }
} else {
    echo "✅ Overtime column already exists!";
}
?>
