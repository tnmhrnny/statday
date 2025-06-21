<?php
session_start();

$host = 'localhost';
$dbname = 'statday';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

function generateId($prefix) {
    return $prefix . strtoupper(substr(md5(uniqid()), 0, 3));
}
?>