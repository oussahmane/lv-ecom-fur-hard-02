<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'ecommerce_furniture_hardware_01_db';

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Creating dummy users for orders...\n";
    $password = '$2y$12$R.S8g6j3k4m5n6p7q8r9s0tuVwXyZaBcDeFgHiJkLmNoPqRsTuVw'; // 'password'
    
    // Create 10 dummy customers
    $stmt = $pdo->prepare("INSERT INTO users (name, email, role, password, created_at, updated_at) VALUES (?, ?, 'customer', ?, NOW(), NOW())");
    for ($i = 1; $i <= 10; $i++) {
        $email = "customer{$i}@hardware.com";
        // Check if exists
        $check = $pdo->query("SELECT id FROM users WHERE email = '$email'")->fetchColumn();
        if (!$check) {
            $stmt->execute(["Customer $i", $email, $password]);
        }
    }

    echo "Fetching users and products...\n";
    $users = $pdo->query("SELECT id FROM users WHERE role = 'customer'")->fetchAll(PDO::FETCH_COLUMN);
    $products = $pdo->query("SELECT id, price FROM products")->fetchAll(PDO::FETCH_ASSOC);

    if (empty($users) || empty($products)) {
        die("Missing users or products to create orders.");
    }

    echo "Emptying existing orders...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE addresses;");
    $pdo->exec("TRUNCATE TABLE order_items;");
    $pdo->exec("TRUNCATE TABLE orders;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    $statuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];

    echo "Generating 50 orders along with order items and addresses...\n";

    $insertAddress = $pdo->prepare("INSERT INTO addresses (user_id, name, phone, address_line, city, postal_code, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $insertOrder = $pdo->prepare("INSERT INTO orders (user_id, total_price, status, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
    $insertOrderItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");

    for ($i = 0; $i < 50; $i++) {
        $userId = $users[array_rand($users)];
        
        // Randomize 1-4 products for this order
        $orderProductsKeys = (array) array_rand($products, rand(1, 4));
        
        $totalPrice = 0;
        $itemsToInsert = [];
        
        foreach ($orderProductsKeys as $key) {
            $product = $products[$key];
            $qty = rand(1, 10);
            $price = $product['price'];
            $totalPrice += ($qty * $price);
            
            $itemsToInsert[] = [
                'product_id' => $product['id'],
                'quantity' => $qty,
                'price' => $price
            ];
        }

        // Insert Order
        $status = $statuses[array_rand($statuses)];
        $insertOrder->execute([$userId, $totalPrice, $status]);
        $orderId = $pdo->lastInsertId();

        // Insert Order Items
        foreach ($itemsToInsert as $item) {
            $insertOrderItem->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        }
        
        // Insert a shipping address for the user (could be duplicate but that's fine for dummy data)
        $city = ['Algiers', 'Oran', 'Constantine', 'Annaba', 'Blida'][rand(0, 4)];
        $insertAddress->execute([$userId, 'Home Address', '+213' . rand(500000000, 799999999), rand(1,100) . ' Hardware St', $city, '16000']);
    }

    $ordersCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $orderItemsCount = $pdo->query("SELECT COUNT(*) FROM order_items")->fetchColumn();
    $addressesCount = $pdo->query("SELECT COUNT(*) FROM addresses")->fetchColumn();

    echo "\nORDERS POPULATED SUCCESSFULLY!\n";
    echo "- Orders created: $ordersCount\n";
    echo "- Order Items created: $orderItemsCount\n";
    echo "- Addresses created: $addressesCount\n";

} catch (PDOException $e) {
    die("FATAL DB ERROR: " . $e->getMessage() . "\n");
}
