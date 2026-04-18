<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'ecommerce_furniture_hardware_01_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Updating schema for guest checkouts...\n";
    // Modifying orders table to remove user dependency and add guest info
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    
    // Check if user_id exists in orders, drop foreign key or column
    try {
        $pdo->exec("ALTER TABLE orders DROP FOREIGN KEY orders_user_id_foreign");
    } catch (Exception $e) {}
    
    try {
        $pdo->exec("ALTER TABLE orders 
            DROP COLUMN user_id,
            ADD COLUMN customer_name VARCHAR(255) NOT NULL AFTER id,
            ADD COLUMN customer_email VARCHAR(255) NOT NULL AFTER customer_name,
            ADD COLUMN customer_phone VARCHAR(255) NOT NULL AFTER customer_email,
            ADD COLUMN shipping_address VARCHAR(255) NOT NULL AFTER customer_phone,
            ADD COLUMN city VARCHAR(255) NOT NULL AFTER shipping_address
        ");
    } catch (Exception $e) {}

    // Drop carts as guest checkout uses local storage
    $pdo->exec("DROP TABLE IF EXISTS cart_items;");
    $pdo->exec("DROP TABLE IF EXISTS carts;");
    
    // We can also drop addresses table since we moved it to orders
    $pdo->exec("DROP TABLE IF EXISTS addresses;");

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "Fetching products...\n";
    $products = $pdo->query("SELECT id, price FROM products")->fetchAll(PDO::FETCH_ASSOC);

    if (empty($products)) {
        die("Missing products to create orders.");
    }

    echo "Emptying existing orders...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE order_items;");
    $pdo->exec("TRUNCATE TABLE orders;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    $statuses = ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'];
    $cities = ['Algiers', 'Oran', 'Constantine', 'Annaba', 'Blida'];

    echo "Generating 30 Guest Orders...\n";

    $insertOrder = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, shipping_address, city, total_price, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    $insertOrderItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");

    for ($i = 0; $i < 30; $i++) {
        // Randomize 1-4 products for this order
        $orderProductsKeys = (array) array_rand($products, rand(1, 4));
        
        $totalPrice = 0;
        $itemsToInsert = [];
        
        foreach ($orderProductsKeys as $key) {
            $product = $products[$key];
            $qty = rand(1, 5);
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
        $city = $cities[array_rand($cities)];
        $insertOrder->execute([
            "Guest Customer $i", 
            "guest$i@example.com", 
            "+213" . rand(500000000, 799999999), 
            rand(1, 150) . ' Hardware Ave', 
            $city, 
            $totalPrice, 
            $status
        ]);
        
        $orderId = $pdo->lastInsertId();

        // Insert Order Items
        foreach ($itemsToInsert as $item) {
            $insertOrderItem->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        }
    }

    $ordersCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $orderItemsCount = $pdo->query("SELECT COUNT(*) FROM order_items")->fetchColumn();

    echo "\nGUEST ORDERS POPULATED SUCCESSFULLY!\n";
    echo "- Orders created: $ordersCount\n";
    echo "- Order Items created: $orderItemsCount\n";

} catch (PDOException $e) {
    die("FATAL DB ERROR: " . $e->getMessage() . "\n");
}
