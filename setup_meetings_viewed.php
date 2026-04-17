<?php
include "config/db.php";

$sql = "ALTER TABLE meetings ADD COLUMN viewed TINYINT(1) DEFAULT 0";

if(mysqli_query($conn, $sql)){
    echo "✓ Column 'viewed' added to meetings table successfully!";
} else {
    echo "✗ Error: " . mysqli_error($conn);
}
?>
