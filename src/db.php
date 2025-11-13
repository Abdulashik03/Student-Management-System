<?php
$host = 'mysql';          // Docker service name
$user = 'smsuser';
$password = 'Ashik@25';
$dbname = 'studentmsdb';

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully!";
}
?>

