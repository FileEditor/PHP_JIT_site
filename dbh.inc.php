<?php
// USE THIS EXACT CONNECTION FOR XAMPP/MariaDB
$socket = '/opt/lampp/var/mysql/mysql.sock';
$conn = new mysqli('localhost', 'root', 'Dragan12345!', 'lab_2', null, $socket);

if ($conn->connect_error) {
    // Fallback to TCP
    $conn = new mysqli('127.0.0.1', 'root', 'Dragan12345!', 'lab_2', 3306);
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>