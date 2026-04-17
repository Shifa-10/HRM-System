<?php
session_start();
include("../config/db.php");

if($_SESSION['role']!='hr'){
    header("Location: ../login.php");
}

// save task
if(isset($_POST['assign'])){

    $title = $_POST['title'];
    $desc = $_POST['description'];
    $employees = $_POST['employees']; // array

    // insert task
    mysqli_query($conn,"INSERT INTO tasks(title,description) VALUES('$title','$desc')");
    $task_id = mysqli_insert_id($conn);

    // assign multiple employees
    foreach($employees as $emp){
        mysqli_query($conn,"INSERT INTO task_assign(task_id,employee_id) VALUES('$task_id','$emp')");
    }

    echo "<script>alert('Task Assigned Successfully');</script>";
}
?>

<h2>Assign Task</h2>

<form method="POST">
Title:<br>
<input type="text" name="title" required><br><br>

Description:<br>
<textarea name="description" required></textarea><br><br>

Select Employees:<br>

<?php
$emp = mysqli_query($conn,"SELECT * FROM users WHERE role='employee'");
while($e=mysqli_fetch_assoc($emp)){
    echo "<input type='checkbox' name='employees[]' value='{$e['id']}'> {$e['name']}<br>";
}
?>

<br>
<button name="assign">Assign Task</button>
</form>