<?php
require_once 'config/db.php';

echo "<h2>Database Connection Test</h2>";

if($conn){
    echo "<p style='color: green;'>✓ Successfully connected to MySQL database!</p>";
    
    // Test query
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
    if($result){
        $row = mysqli_fetch_assoc($result);
        echo "<p>✓ Database 'hrms' is accessible</p>";
        echo "<p>✓ Found " . $row['count'] . " users in the database</p>";
    }
    
    echo "<p><strong>Connection Details:</strong></p>";
    echo "<ul>";
    echo "<li>Host: localhost</li>";
    echo "<li>Database: hrms</li>";
    echo "<li>Status: Connected</li>";
    echo "</ul>";
    
    mysqli_close($conn);
} else {
    echo "<p style='color: red;'>✗ Connection failed!</p>";
}
?>
