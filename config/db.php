<?php
// MySQL Workbench connection settings
$host = "localhost";
$username = "root";
$password = "shifa123"; // Change this if your MySQL Workbench has different password
$database = "hrms";
$port = 3306; // Default MySQL port

$conn = mysqli_connect($host, $username, $password, $database, $port);

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>
