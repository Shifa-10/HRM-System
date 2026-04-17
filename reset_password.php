<?php
include "config/db.php";

// Reset passwords for existing users
$users = [
    ['email' => 'shifa@gmail.com', 'password' => '123456'],
    ['email' => 'zaid@gmail.com', 'password' => '123456']
];

foreach($users as $user){
    $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
    $query = "UPDATE users SET password='$hashed' WHERE email='{$user['email']}'";
    if(mysqli_query($conn, $query)){
        echo "Password reset for {$user['email']} to {$user['password']}<br>";
    }
}

echo "<br><a href='login.php'>Go to Login</a>";
?>
