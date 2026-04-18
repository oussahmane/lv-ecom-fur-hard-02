<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'ecommerce_furniture_hardware_01_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS test_connection (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255))");
    echo "Table 'test_connection' created successfully.\n";
    
    $pdo->exec("DROP TABLE test_connection");
    echo "Table 'test_connection' dropped successfully.\n";
    
    echo "Raw database connection and execution successful!\n";
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
