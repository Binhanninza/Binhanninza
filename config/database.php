<?php
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

$servername = "localhost";
$username = "vietrust_Hosting"; // Thay bằng user thật 
$password = "vietrust_Hosting";     // Thay bằng pass thật
$dbname = "vietrust_Hosting";     // Thay bằng db name thật

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

// --- THÊM DÒNG NÀY ĐỂ LOAD CẤU HÌNH ---
require_once __DIR__ . '/settings.php';
?>
