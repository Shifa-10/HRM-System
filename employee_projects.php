<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$projects = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Projects</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;font-family:Arial;}
.sidebar{
 width:220px;height:100vh;background:#2c3e50;position:fixed;left:0;top:0;color:white;
}
.sidebar a{
 display:block;padding:12px;color:white;text-decoration:none;border-left:4px solid transparent;
}
.sidebar a:hover,.sidebar a.active{background:#34495e;border-left:4px solid #3498db;}
.main{margin-left:230px;padding:20px;}
.project-card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
    margin-bottom:20px;
}
</style>
</head>
<body>

<div class="sidebar">
<h4 class="text-center p-3">Employee Panel</h4>
<a href="dashboard.php">Profile</a>
<a href="employee_projects.php" class="active">Projects</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">
<h3>📁 All Projects</h3>
<hr>

<?php if(mysqli_num_rows($projects) > 0){ ?>
    <?php while($p = mysqli_fetch_assoc($projects)){ ?>
    <div class="project-card">
        <h5><?= htmlspecialchars($p['project_name']) ?></h5>
        <p><strong>Description:</strong> <?= htmlspecialchars($p['description']) ?></p>
        <p><strong>Start Date:</strong> <?= $p['start_date'] ?> | <strong>End Date:</strong> <?= $p['end_date'] ?></p>
        <p><strong>Status:</strong> <span class="badge bg-<?= $p['status']=='Active'?'success':($p['status']=='Completed'?'primary':'warning') ?>"><?= $p['status'] ?></span></p>
    </div>
    <?php } ?>
<?php } else { ?>
    <div class="alert alert-info">No projects available yet.</div>
<?php } ?>

</div>

</body>
</html>
