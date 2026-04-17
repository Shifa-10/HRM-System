<?php
session_start();
include("../config/db.php"); // FIXED PATH

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND role='hr'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){ // verify hashed password

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Wrong Password!";
        }
    } else {
        $error = "HR not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>HR Login</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    width:380px;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 25px rgba(0,0,0,0.4);
}

.login-box h2{
    text-align:center;
    margin-bottom:20px;
    color:#2a5298;
}

.login-box input{
    width:100%;
    padding:12px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:14px;
}

.login-box button{
    width:100%;
    padding:12px;
    background:#2a5298;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

.login-box button:hover{
    background:#1e3c72;
}

.error{
    background:#ffdddd;
    color:red;
    padding:8px;
    margin-bottom:10px;
    border-radius:5px;
    text-align:center;
}
</style>
</head>

<body>

<div class="login-box">
<h2>🔐 HR Login</h2>

<?php if(isset($error)){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">
<input type="email" name="email" placeholder="HR Email" required>
<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>
</form>
</div>

</body>
</html>
