<?php
include("config/db.php");

$query = "SELECT id, email, role, LEFT(password, 60) as password_hash FROM users WHERE role='admin'";
$result = mysqli_query($conn, $query);

echo "<h3>Admin Users in Database:</h3>";
while($row = mysqli_fetch_assoc($result)){
    echo "ID: " . $row['id'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Role: " . $row['role'] . "<br>";
    echo "Password Hash: " . $row['password_hash'] . "<br><br>";
}
?>
