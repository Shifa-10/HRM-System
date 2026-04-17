<?php
include "config/db.php";

$sql = "ALTER TABLE meetings ADD COLUMN employee_id INT NULL AFTER meeting_time";

if(mysqli_query($conn, $sql)){
    echo "✓ Column 'employee_id' added to meetings table successfully!";
} else {
    echo "✗ Error: " . mysqli_error($conn);
}
?>
