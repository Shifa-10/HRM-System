<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['reset_password'])){
    $user_id = $_SESSION['user_id'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch current password
    $query = "SELECT password FROM users WHERE id='$user_id'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    // Verify current password
    if(password_verify($current_password, $user['password'])){
        if($new_password == $confirm_password){
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET password='$hashed_password' WHERE id='$user_id'";
            
            if(mysqli_query($conn, $update_query)){
                header("Location: dashboard.php?password=success");
                exit();
            }
        } else {
            header("Location: dashboard.php?password=mismatch");
            exit();
        }
    } else {
        header("Location: dashboard.php?password=incorrect");
        exit();
    }
}
?>
