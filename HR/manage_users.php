<?php
include("../config/db.php");
$res = mysqli_query($conn,"SELECT * FROM users");
?>

<table border="1" width="100%">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Change Role</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['role'] ?></td>

<td>
<form method="POST" action="change_role.php">
<input type="hidden" name="user_id" value="<?= $row['id'] ?>">

<select name="role">
<option value="employee">Employee</option>
<option value="hr">HR</option>
<option value="admin">Admin</option>
</select>

<button name="update_role">Update</button>
</form>
</td>
</tr>
<?php } ?>
</table>
