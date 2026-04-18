<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'ecommerce_furniture_hardware_01_db';

try {
    $pdo = new PDO("mysql:host=$host;port=3306", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Total Wipe
    $pdo->exec("DROP DATABASE IF EXISTS `$db` ");
    $pdo->exec("CREATE DATABASE `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "Database '$db' dropped and recreated successfully.\n";
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
