<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    echo "error";
    exit;
}

if(isset($_POST['assign_id'])){
    $assign_id = mysqli_real_escape_string($conn, $_POST['assign_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    mysqli_query($conn,"UPDATE task_assign SET status='$status' WHERE id='$assign_id'");
    
    echo "success";
    exit;
}
?>
