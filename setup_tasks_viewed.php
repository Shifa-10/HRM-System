<?php
include "config/db.php";

$sql1 = "ALTER TABLE task_assign ADD COLUMN viewed TINYINT(1) DEFAULT 0";
$sql2 = "ALTER TABLE task_assignments ADD COLUMN viewed TINYINT(1) DEFAULT 0";

if(mysqli_query($conn, $sql1)){
    echo "✓ Column 'viewed' added to task_assign table<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

if(mysqli_query($conn, $sql2)){
    echo "✓ Column 'viewed' added to task_assignments table<br>";
} else {
    echo "✗ Error: " . mysqli_error($conn) . "<br>";
}

echo "<br><b>Setup completed!</b>";
?>
