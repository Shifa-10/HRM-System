<?php
session_start();
include("../config/db.php");

/* ===== AUTO CREATE ADMIN (RUN ONLY FIRST TIME) ===== */
$check = mysqli_query($conn, "SELECT * FROM users WHERE email='admin@gmail.com'");
if(mysqli_num_rows($check) == 0){
    $hashedPass = password_hash("admin123", PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(name,email,password,role)
            VALUES('Admin','admin@gmail.com','$hashedPass','admin')";
    mysqli_query($conn, $sql);
}
/* ===== END ADMIN CREATE ===== */


// LOGIN CODE
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if($row && password_verify($pass, $row['password'])){
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['role'] = 'admin';

        header("Location: dashboard.php");
        exit();
    } 
    else {
        $error = "Invalid Admin Email or Password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;}
body{
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:100vh;
    background:url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1920') center/cover no-repeat fixed;
    position:relative;
}
body::before{
    content:'';
    position:absolute;
    top:0;left:0;right:0;bottom:0;
    background:rgba(0,0,0,0.4);
}
.login-box{
    background:white;
    width:380px;
    padding:40px;
    border-radius:12px;
    box-shadow:0 10px 40px rgba(0,0,0,0.3);
    position:relative;
    z-index:1;
}
.logo{
    text-align:center;
    margin-bottom:30px;
}
.logo i{
    font-size:60px;
    color:#1e3a8a;
}
.logo h2{
    margin-top:15px;
    color:#333;
    font-size:24px;
    font-weight:600;
}
input[type="email"],input[type="password"]{
    width:100%;
    padding:12px 15px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:6px;
    font-size:14px;
    transition:0.3s;
}
input:focus{outline:none;border-color:#1e3a8a;}
button{
    width:100%;
    padding:14px;
    background:#1e3a8a;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}
button:hover{background:#1e40af;}
.error{background:#ffebee;color:#c62828;padding:12px;border-radius:6px;margin-bottom:15px;text-align:center;font-size:14px;}
.back{text-align:center;margin-top:20px;}
.back a{color:#1e3a8a;text-decoration:none;font-size:14px;}
.back a:hover{text-decoration:underline;}
@media(max-width:480px){
    .login-box{width:90%;padding:30px;}
}
</style>
</head>
<body>

<div class="login-box">
<div class="logo">
<i class="fa-solid fa-user-shield"></i>
<h2>Admin Login</h2>
</div>

<?php if(isset($error)) { ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">
<input type="email" name="email" placeholder="admin@gmail.com" required>
<input type="password" name="password" placeholder="••••••••" required>

<button type="submit" name="login">LOG IN</button>
</form>

<div class="back">
<a href="../index.php">← Back to Index</a>
</div>
</div>

</body>
</html>