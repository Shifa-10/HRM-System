<?php
include("config/db.php");

// Add viewed column to leaves table
$sql = "ALTER TABLE leaves ADD COLUMN viewed TINYINT(1) DEFAULT 0";
if(mysqli_query($conn, $sql)){
    echo "Column 'viewed' added successfully to leaves table";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
