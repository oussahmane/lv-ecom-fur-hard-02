<?php
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'ecommerce_furniture_hardware_01_db';

try {
    $pdo = new PDO("mysql:host=$host;port=3306;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Emptying existing sample data...\n";
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE addresses;");
    $pdo->exec("TRUNCATE TABLE order_items;");
    $pdo->exec("TRUNCATE TABLE orders;");
    $pdo->exec("TRUNCATE TABLE cart_items;");
    $pdo->exec("TRUNCATE TABLE carts;");
    $pdo->exec("TRUNCATE TABLE product_images;");
    $pdo->exec("TRUNCATE TABLE products;");
    $pdo->exec("TRUNCATE TABLE categories;");
    $pdo->exec("TRUNCATE TABLE users;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    echo "Filling database with hardware catalog data (French)...\n";
    
    // 1. Categories
    $categories = [
        ['Charnières', 'charnieres', 'https://images.unsplash.com/photo-1581092160607-ee24621dd184?auto=format&fit=crop&w=800&q=80'],
        ['Coulisses de Tiroir', 'coulisses-de-tiroir', 'https://images.unsplash.com/photo-1558444452-20510978b27d?auto=format&fit=crop&w=800&q=80'],
        ['Poignées et Boutons', 'poignees-et-boutons', 'https://images.unsplash.com/photo-1622396481328-9b1b78cdd9fd?auto=format&fit=crop&w=800&q=80'],
        ['Systèmes d\'Étagères', 'systemes-d-etageres', 'https://images.unsplash.com/photo-1588854337236-6889d631faa8?auto=format&fit=crop&w=800&q=80']
    ];

    foreach ($categories as $cat) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, image, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
        $stmt->execute($cat);
    }
    
    $stmt = $pdo->query("SELECT id, name FROM categories");
    $cats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $catHinges = array_search('Charnières', $cats);
    $catSlides = array_search('Coulisses de Tiroir', $cats);
    $catHandles = array_search('Poignées et Boutons', $cats);
    $catShelves = array_search('Systèmes d\'Étagères', $cats);

    echo "Inserting Premium Products...\n";
    $products = [
        // Charnières
        ['Charnière Invisible 110° avec Amortisseur', 'charniere-invisible-110', 'Charnière clipsable haut de gamme avec système de fermeture douce intégré. Finition acier nickelé.', 450.00, 1500, $catHinges],
        ['Charnière Piano 1800mm INOX', 'charniere-piano-1800', 'Charnière continue en acier inoxydable, idéale pour les coffres et les grandes portes.', 2800.00, 120, $catHinges],
        ['Charnière Pivot pour Porte en Verre', 'charniere-pivot-verre', 'Design élégant pour vitrines sans cadre. Finition chrome brillant.', 1250.00, 300, $catHinges],
        
        // Coulisses
        ['Coulisse à Billes Extraction Totale 450mm', 'coulisse-billes-450', 'Glissière robuste avec amortisseur silencieux. Capacité de charge 45kg.', 3200.00, 500, $catSlides],
        ['Coulisse Invisible Undermount 500mm', 'coulisse-invisible-500', 'Système de guidage invisible pour un design épuré. Fermeture synchronisée.', 4500.00, 250, $catSlides],
        
        // Poignées
        ['Poignée Pont Laiton Brossé 160mm', 'poignee-pont-laiton', 'Poignée contemporaine élégante pour cuisines de luxe.', 850.00, 800, $catHandles],
        ['Bouton de Meuble Noir Mat T-Bar', 'bouton-noir-mat', 'Style industriel minimaliste en alliage de zinc.', 450.00, 1200, $catHandles],
        ['Poignée Coquille Vintage Bronze', 'poignee-coquille-vintage', 'Idéal pour les meubles de style classique ou champêtre.', 650.00, 400, $catHandles],
        
        // Etagères
        ['Support d\'Étagère Invisible', 'support-etagere-invisible', 'Console robuste pour étagères flottantes en bois.', 1100.00, 600, $catShelves],
        ['Crémaillère Double Perforation 2000mm', 'cremaillere-double-2000', 'Système modulable pour rangement garage ou dressing. Acier laqué blanc.', 1800.00, 200, $catShelves]
    ];

    foreach ($products as $prod) {
        $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, price, stock_quantity, category_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->execute($prod);
    }

    // 3. User
    $adminPassword = '$2y$12$R.S8g6j3k4m5n6p7q8r9s0tuVwXyZaBcDeFgHiJkLmNoPqRsTuVw'; // 'password'
    $pdo->exec("INSERT INTO users (name, email, role, password, created_at, updated_at) VALUES 
        ('Admin Master', 'admin@hardware.com', 'admin', '$adminPassword', NOW(), NOW()),
        ('John Doe', 'john@example.com', 'customer', '$adminPassword', NOW(), NOW())
    ");

    echo "Creating Product Images (Hardware Visuals)...\n";
    $stmt = $pdo->query("SELECT id, slug FROM products");
    $dbProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $images = [
        'charniere-invisible-110' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=800&q=80',
        'charniere-piano-1800' => 'https://images.unsplash.com/photo-1590659664531-92576cc09569?auto=format&fit=crop&w=800&q=80',
        'charniere-pivot-verre' => 'https://images.unsplash.com/photo-1517646281044-ad2e37963660?auto=format&fit=crop&w=800&q=80',
        
        'coulisse-billes-450' => 'https://images.unsplash.com/photo-1520699049698-acd2fccb8cc8?auto=format&fit=crop&w=800&q=80',
        'coulisse-invisible-500' => 'https://images.unsplash.com/photo-1534073828943-f801091bb18c?auto=format&fit=crop&w=800&q=80',
        
        'poignee-pont-laiton' => 'https://images.unsplash.com/photo-1622396481328-9b1b78cdd9fd?auto=format&fit=crop&w=800&q=80',
        'bouton-noir-mat' => 'https://images.unsplash.com/photo-1562664348-18e404b90be8?auto=format&fit=crop&w=800&q=80',
        'poignee-coquille-vintage' => 'https://images.unsplash.com/photo-1591825729269-caeb344f6df2?auto=format&fit=crop&w=800&q=80',
        
        'support-etagere-invisible' => 'https://images.unsplash.com/photo-1588854337221-4cfb30536c4b?auto=format&fit=crop&w=800&q=80',
        'cremaillere-double-2000' => 'https://images.unsplash.com/photo-1624623277684-2f22b826f5d1?auto=format&fit=crop&w=800&q=80'
    ];

    foreach ($dbProducts as $p) {
        if (isset($images[$p['slug']])) {
            $pdo->exec("INSERT INTO product_images (product_id, image_path, is_primary, created_at, updated_at) VALUES 
                ({$p['id']}, '{$images[$p['slug']]}', 1, NOW(), NOW())");
        }
    }


    $productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $catCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();

    echo "\nDATABASE POPULATED SUCCESSFULLY!\n";
    echo "- Categories: $catCount (with images)\n";
    echo "- Products: $productCount (with images)\n";
    
} catch (PDOException $e) {
    die("FATAL DB ERROR: " . $e->getMessage() . "\n");
}
