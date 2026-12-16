<?php
session_start();
$config = require_once __DIR__ . '/config.php';

$conn = new mysqli($config['db_host'], $config['db_user'], $config['db_password'], $config['db_name']);
$conn->set_charset("utf8mb4");

if($conn->connect_error){
    die("Ошибка: " . $conn->connect_error);
}
?>