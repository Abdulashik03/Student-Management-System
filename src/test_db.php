<?php
$servername = "db";        // MySQL service name from docker-compose.yml
$username = "smsuser";     // MySQL user
$password = "Ashik@25"; // MySQL password
$database = "studentmsdb";       // database name

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected to MySQL successfully!";
?>
