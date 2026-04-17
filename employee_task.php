<?php
session_start();
include("config/db.php");

$uid = $_SESSION['user_id'];

// mark complete
if(isset($_GET['complete'])){
    $id=$_GET['complete'];
    mysqli_query($conn,"UPDATE task_assign SET status='Completed' WHERE id='$id'");
}

// fetch tasks
$q=mysqli_query($conn,"
SELECT task_assign.id, tasks.title, tasks.description, task_assign.status
FROM task_assign
JOIN tasks ON tasks.id = task_assign.task_id
WHERE employee_id='$uid'
");
?>

<h2>My Tasks</h2>

<table border="1" cellpadding="10">
<tr>
<th>Title</th>
<th>Description</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($t=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $t['title'] ?></td>
<td><?= $t['description'] ?></td>
<td><?= $t['status'] ?></td>
<td>
<?php if($t['status']=='Pending'){ ?>
<a href="?complete=<?= $t['id'] ?>">Mark Complete</a>
<?php } ?>
</td>
</tr>
<?php } ?>
</table>