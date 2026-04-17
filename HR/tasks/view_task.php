<?php
session_start();
include("../config/db.php");

$q=mysqli_query($conn,"
SELECT users.name,tasks.title,task_assign.status
FROM task_assign
JOIN users ON users.id=task_assign.employee_id
JOIN tasks ON tasks.id=task_assign.task_id
ORDER BY tasks.id DESC
");
?>

<h2>All Task Status</h2>

<table border="1" cellpadding="10">
<tr>
<th>Employee</th>
<th>Task</th>
<th>Status</th>
</tr>

<?php while($r=mysqli_fetch_assoc($q)){ ?>
<tr>
<td><?= $r['name'] ?></td>
<td><?= $r['title'] ?></td>
<td><?= $r['status'] ?></td>
</tr>
<?php } ?>
</table>