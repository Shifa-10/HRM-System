<?php
include("config/db.php");

// Add soft delete column
$sql = "ALTER TABLE users ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL";

if(mysqli_query($conn, $sql)){
    echo "Soft delete column added successfully!";
} else {
    if(mysqli_errno($conn) == 1060){
        echo "Column already exists!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
