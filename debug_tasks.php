<?php
include("config/db.php");

// Check tasks table structure
$result = mysqli_query($conn, "DESCRIBE tasks");
echo "<h3>Tasks Table Structure:</h3>";
echo "<table border='1'><tr><th>Field</th><th>Type</th></tr>";
while($row = mysqli_fetch_assoc($result)){
    echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td></tr>";
}
echo "</table>";

// Check sample data
$result2 = mysqli_query($conn, "SELECT * FROM tasks LIMIT 1");
echo "<h3>Sample Task Data:</h3>";
if($row2 = mysqli_fetch_assoc($result2)){
    echo "<pre>";
    print_r($row2);
    echo "</pre>";
} else {
    echo "No tasks found";
}
?>
