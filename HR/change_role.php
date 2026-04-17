<?php
include("../config/db.php");

if(isset($_POST['update_role'])){
    $user_id = $_POST['user_id'];
    $role = $_POST['role'];

    $query = "UPDATE users SET role='$role' WHERE id='$user_id'";
    mysqli_query($conn, $query);

    echo "<script>alert('Role Updated Successfully');window.location.href='manage_users.php';</script>";
}
?>
