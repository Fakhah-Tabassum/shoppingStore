<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

echo "Initializing E-Shopper Database...\n";

try {
    $db = new Database();
    $auth = new Auth();
    
    // Create admin user
    echo "Creating admin user...\n";
    $adminResult = $auth->register(
        'Admin User',
        'admin@eshopper.com',
        'admin123',
        '+1234567890',
        '123 Admin Street, Admin City, AC 12345'
    );
    
    if ($adminResult['success']) {
        echo "Admin user created successfully!\n";
        
        // Update admin role
        $users = $db->getCollection('users');
        $users->updateOne(
            ['email' => 'admin@eshopper.com'],
            ['$set' => ['role' => 'admin']]
        );
        echo "Admin role assigned!\n";
    } else {
        echo "Admin user creation failed: " . $adminResult['message'] . "\n";
    }
    
    // Create sample products
    echo "Creating sample products...\n";
    $products = $db->getCollection('products');
    
    $sampleProducts = [
        [
            'name' => 'Wireless Bluetooth Headphones',
            'description' => 'High-quality wireless headphones with noise cancellation and long battery life. Perfect for music lovers and professionals.',
            'price' => 89.99,
            'category' => 'electronics',
            'image' => 'product-1.jpg',
            'stock' => 50,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ],
        [
            'name' => 'Smart Fitness Watch',
            'description' => 'Track your fitness goals with this advanced smartwatch featuring heart rate monitoring, GPS, and activity tracking.',
            'price' => 199.99,
            'category' => 'electronics',
            'image' => 'product-2.jpg',
            'stock' => 30,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ],
        [
            'name' => 'Casual Denim Jacket',
            'description' => 'Classic denim jacket perfect for any casual occasion. Comfortable fit and durable material.',
            'price' => 59.99,
            'category' => 'fashion',
            'image' => 'product-3.jpg',
            'stock' => 25,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ],
        [
            'name' => 'Running Shoes',
            'description' => 'Professional running shoes with superior comfort and support. Ideal for both casual jogging and competitive running.',
            'price' => 129.99,
            'category' => 'fashion',
            'image' => 'product-4.jpg',
            'stock' => 40,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ],
        [
            'name' => 'Coffee Maker',
            'description' => 'Automatic coffee maker with programmable timer and multiple brewing options. Start your day with perfect coffee.',
            'price' => 79.99,
            'category' => 'home',
            'image' => 'product-5.jpg',
            'stock' => 35,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ],
        [
            'name' => 'Garden Tool Set',
            'description' => 'Complete set of essential garden tools for maintaining your outdoor space. Includes shovel, rake, and pruning shears.',
            'price' => 45.99,
            'category' => 'home',
            'image' => 'product-6.jpg',
            'stock' => 20,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ],
        [
            'name' => 'Yoga Mat',
            'description' => 'Premium yoga mat with excellent grip and cushioning. Perfect for yoga, pilates, and other fitness activities.',
            'price' => 29.99,
            'category' => 'sports',
            'image' => 'product-7.jpg',
            'stock' => 60,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ],
        [
            'name' => 'Basketball',
            'description' => 'Official size basketball perfect for indoor and outdoor play. Great for practice and games.',
            'price' => 34.99,
            'category' => 'sports',
            'image' => 'product-8.jpg',
            'stock' => 45,
            'admin_id' => 'admin',
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'status' => 'active'
        ]
    ];
    
    foreach ($sampleProducts as $product) {
        $result = $products->insertOne($product);
        if ($result->getInsertedCount() > 0) {
            echo "Product '{$product['name']}' created successfully!\n";
        } else {
            echo "Failed to create product '{$product['name']}'\n";
        }
    }
    
    echo "\nDatabase initialization completed!\n";
    echo "Admin credentials:\n";
    echo "Email: admin@eshopper.com\n";
    echo "Password: admin123\n";
    echo "\nYou can now login and start using the system!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
