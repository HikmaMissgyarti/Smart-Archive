<?php
// Salin file ini menjadi config.php lalu isi sesuai konfigurasi MySQL lokal.
$host = 'localhost';
$db = 'nama_database';
$user = 'nama_user';
$pass = 'ganti_dengan_password';

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
