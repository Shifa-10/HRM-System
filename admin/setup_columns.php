<?php
include("../config/db.php");

$queries = [
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS address VARCHAR(255) AFTER email",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS phone VARCHAR(20) AFTER address",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS gender VARCHAR(10) AFTER phone",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS department VARCHAR(100) AFTER role",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS designation VARCHAR(100) AFTER department",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS salary DECIMAL(10,2) AFTER designation",
    "ALTER TABLE users ADD COLUMN IF NOT EXISTS joining_date DATE AFTER salary"
];

foreach($queries as $query){
    if(mysqli_query($conn, $query)){
        echo "✓ Column added successfully<br>";
    } else {
        echo "✗ Error: " . mysqli_error($conn) . "<br>";
    }
}

echo "<br><a href='users.php'>Go to Users Page</a>";
?>
