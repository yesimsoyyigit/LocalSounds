<?php

$host = 'localhost';
$dbname = 'DATABASE_NAME';
$username = 'DATABASE_USERNAME';
$password = 'DATABASE_PASSWORD';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası.");
}
