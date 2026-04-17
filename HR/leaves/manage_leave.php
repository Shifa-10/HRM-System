<?php
include("../config/db.php");

if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    mysqli_query($conn,"UPDATE leaves SET status='Approved' WHERE id='$id'");
}

if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    mysqli_query($conn,"UPDATE leaves SET status='Rejected' WHERE id='$id'");
}

$res = mysqli_query($conn,"SELECT leaves.*, users.name FROM leaves JOIN users ON leaves.user_id=users.id");
?>

<h2>Leave Requests</h2>

<table border="1">
<tr>
<th>Employee</th><th>Type</th><th>From</th><th>To</th><th>Reason</th><th>Status</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
<td><?= $row['name'] ?></td>
<td><?= $row['leave_type'] ?></td>
<td><?= $row['from_date'] ?></td>
<td><?= $row['to_date'] ?></td>
<td><?= $row['reason'] ?></td>
<td><b><?= $row['status'] ?></b></td>
<td>
<a href="?approve=<?= $row['id'] ?>">Approve</a> |
<a href="?reject=<?= $row['id'] ?>">Reject</a>
</td>
</tr>
<?php } ?>
</table>
