<?php
$host = 'localhost:3307';
$user = 'root';
$password = '';
$dbname = 'attendance_mg';

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die('Cannot connect to server: ' . mysqli_connect_error());
}
