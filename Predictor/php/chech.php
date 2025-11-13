<?php
$servername = "localhost";
$username = "root";
$password = "Rajkumar-2005";
$dbname = "colleges";
$port = 3306; 
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";
?>
