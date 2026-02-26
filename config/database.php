<?php
$host = 'localhost';
$username = 'root';
$password = 'root';
$database = 'quilldb';

$connect = mysqli_connect($host, $username, $password, $database);

if (!$connect) {
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed: ' . mysqli_connect_error()
    ]));
}
?>