<?php
session_start();
include("config/db.php");

// Agar already login hai to redirect
if(isset($_SESSION['user_id'])){
    if($_SESSION['role'] == 'hr'){
        header("Location: HR/admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];
    
    // Password validation
    if(strlen($password) < 6){
        $error = "Password must be at least 6 characters long!";
    } else {
        // User fetch
        $query = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){

            $row = mysqli_fetch_assoc($result);

            // password verify
            if(password_verify($password, $row['password'])){

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name']    = $row['name'];
                $_SESSION['email']   = $row['email'];
                $_SESSION['role']    = $row['role'];

                // Remember Me functionality
                if(isset($_POST['remember'])){
                    setcookie('user_email', $email, time() + (7 * 24 * 60 * 60), '/');
                    setcookie('user_password', $password, time() + (7 * 24 * 60 * 60), '/');
                } else {
                    setcookie('user_email', '', time() - 3600, '/');
                    setcookie('user_password', '', time() - 3600, '/');
                }

                // Check if temp password
                if($row['temp_password'] == 1){
                    header("Location: force_password_change.php");
                    exit();
                }

                if($row['role'] == 'hr'){
                    header("Location: HR/admin_dashboard.php");
                }else{
                    header("Location: dashboard.php");
                }
                exit();

            } else {
                $error = "Wrong Password!";
            }

        } else {
            $error = "User not found!";
        }
    }
}

// Get saved cookies
$saved_email = isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : '';
$saved_password = isset($_COOKIE['user_password']) ? $_COOKIE['user_password'] : '';
$is_checked = ($saved_email != '') ? 'checked' : '';
?>
<!DOCTYPE html>
<html>
<head>
<title>Employee Login</title>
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
    color:#333;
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
input:focus{outline:none;border-color:#4CAF50;}
.remember{display:flex;align-items:center;margin:15px 0;font-size:14px;color:#666;}
.remember input{width:auto;margin:0 8px 0 0;}
button{
    width:100%;
    padding:14px;
    background:#4CAF50;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}
button:hover{background:#45a049;}
.error{background:#ffebee;color:#c62828;padding:12px;border-radius:6px;margin-bottom:15px;text-align:center;font-size:14px;}
.back{text-align:center;margin-top:20px;}
.back a{color:#4CAF50;text-decoration:none;font-size:14px;}
.back a:hover{text-decoration:underline;}
@media(max-width:480px){
    .login-box{width:90%;padding:30px;}
}
</style>
</head>
<body>

<div class="login-box">
<div class="logo">
<i class="fa-solid fa-users"></i>
<h2>Employee Login</h2>
</div>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">
<input type="email" name="email" placeholder="Email ID" value="<?php echo $saved_email; ?>" required>
<input type="password" name="password" placeholder="••••••••" value="<?php echo $saved_password; ?>" minlength="6" required>

<!-- <label class="remember">
<input type="checkbox" name="remember" <?php echo $is_checked; ?>> Remember Me
</label> -->

<button type="submit" name="login">LOG IN</button>
</form>

<div class="back">
<a href="index.php">← Back to Home</a>
</div>
</div>

<!-- <script>
// Auto-fill from cookies on page load
window.onload = function() {
    const email = getCookie('user_email');
    const password = getCookie('user_password');
    
    if(email && password) {
        document.querySelector('input[name="email"]').value = email;
        document.querySelector('input[name="password"]').value = password;
        document.querySelector('input[name="remember"]').checked = true;
    }
};

function getCookie(name) {
    const value = `; ${document.cookie}`;
    const parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
    return '';
}
</script> -->

</body>
</html>