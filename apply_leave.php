<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['reason'])){

    $user_id = $_SESSION['user_id'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = $_POST['reason'];
    
    // Validate reason contains only letters and spaces
    if(!preg_match('/^[A-Za-z\s]+$/', $reason)){
        header("Location: dashboard.php?leave=error");
        exit();
    }
    
    // Validate dates are in the future
    $today = date('Y-m-d');
    if($from_date <= $today || $to_date <= $today){
        header("Location: dashboard.php?leave=error");
        exit();
    }

    $query = "INSERT INTO leaves (user_id, from_date, to_date, reason)
              VALUES ('$user_id','$from_date','$to_date','$reason')";

    if(mysqli_query($conn, $query)){
        header("Location: dashboard.php?leave=success");
        exit();
    } 
    else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
