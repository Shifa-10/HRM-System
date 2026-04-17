<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";

if(isset($_POST['change_password'])){
    $user_id = $_SESSION['user_id'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if(strlen($new_password) < 6){
        $error = "Password must be at least 6 characters long!";
    } elseif($new_password != $confirm_password){
        $error = "Passwords do not match!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET password='$hashed_password', temp_password=0 WHERE id='$user_id'";
        
        if(mysqli_query($conn, $update_query)){
            $success = "Password changed successfully! Redirecting to dashboard...";
            echo "<script>setTimeout(function(){ window.location='dashboard.php'; }, 2000);</script>";
        } else {
            $error = "Error updating password!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Change Password - First Login</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
body{
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
    background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
.container{
    background:white;
    padding:40px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    width:400px;
}
h2{
    text-align:center;
    color:#333;
    margin-bottom:10px;
}
.info{
    background:#fff3cd;
    color:#856404;
    padding:12px;
    border-radius:5px;
    margin-bottom:20px;
    text-align:center;
    font-size:14px;
}
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:5px;
    font-size:14px;
}
input:focus{outline:none;border-color:#667eea;}
button{
    width:100%;
    padding:14px;
    background:#667eea;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
    margin-top:10px;
}
button:hover{background:#5568d3;}
.error{background:#ffebee;color:#c62828;padding:12px;border-radius:5px;margin-bottom:15px;text-align:center;}
.success{background:#e8f5e9;color:#2e7d32;padding:12px;border-radius:5px;margin-bottom:15px;text-align:center;}
</style>
</head>
<body>

<div class="container">
<h2>🔒 Change Password</h2>
<div class="info">
⚠️ You are using a temporary password. Please change it to continue.
</div>

<?php if($error != ""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<?php if($success != ""){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST">
<input type="password" name="new_password" placeholder="New Password (min 6 characters)" minlength="6" required>
<input type="password" name="confirm_password" placeholder="Confirm New Password" minlength="6" required>
<button type="submit" name="change_password">Change Password</button>
</form>
</div>

</body>
</html>
