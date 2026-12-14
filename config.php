<?php
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "landing_fajar";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8'));
}

$conn->set_charset("utf8mb4");