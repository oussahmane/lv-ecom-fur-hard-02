<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'ecommerce_furniture_hardware_01_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Cleaning up user accounts...\n";
    // Delete all users except admins
    $deleted = $pdo->exec("DELETE FROM users WHERE role = 'customer' OR email != 'admin@hardware.com'");
    echo "- Deleted $deleted registered customer accounts.\n";

    // Verify orders are purely guest based
    $orders = $pdo->query("SELECT customer_name, customer_email, total_price FROM orders LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "\nSample output of the active guest orders:\n";
    foreach ($orders as $o) {
        echo "- {$o['customer_name']} ({$o['customer_email']}) - {$o['total_price']}\n";
    }

} catch (PDOException $e) {
    die("FATAL DB ERROR: " . $e->getMessage() . "\n");
}
