<?php
include "config/db.php";

$sql = file_get_contents('create_job_applications_table.sql');
$queries = explode(';', $sql);

foreach($queries as $query){
    $query = trim($query);
    if(!empty($query)){
        if(mysqli_query($conn, $query)){
            echo "✓ Query executed successfully<br>";
        } else {
            echo "✗ Error: " . mysqli_error($conn) . "<br>";
        }
    }
}

echo "<br><b>Job Applications setup completed!</b>";
?>
