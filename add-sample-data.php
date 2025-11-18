<?php
// add-sample-data.php
include 'config.php';

echo "<h3>Adding Sample Data to Database...</h3>";

try {
    // 1. Add Categories
    echo "📦 Adding Categories...<br>";
    $categories = [
        ['Mountain Bikes', 'Best bikes for mountain adventures'],
        ['Road Bikes', 'Speed bikes for road racing'],
        ['Hybrid Bikes', 'Perfect for city and light trails'],
        ['Kids Bikes', 'Bikes for children of all ages'],
        ['Electric Bikes', 'Modern e-bikes for easy commuting']
    ];
    
    $cat_stmt = $pdo->prepare("INSERT IGNORE INTO categories (name, description) VALUES (?, ?)");
    foreach ($categories as $category) {
        $cat_stmt->execute($category);
    }
    echo "✅ Categories added!<br>";
    
    // 2. Add Products
    echo "🚴 Adding Products...<br>";
    $products = [
        // Mountain Bikes (category_id = 1)
        ['Mountain Pro X1', 'Professional mountain bike with full suspension', 899.99, 799.99, 1, 'Trek', 15, 'Full Suspension,21 Gears,Disc Brakes'],
        ['Trail Blazer', 'Durable mountain bike for trail adventures', 749.99, 699.99, 1, 'Scott', 12, 'Front Suspension,24 Gears,All-Terrain Tires'],
        
        // Road Bikes (category_id = 2)
        ['Road Racer 2000', 'Lightweight carbon fiber road bike', 699.99, NULL, 2, 'Specialized', 10, 'Carbon Frame,18 Gears,Lightweight'],
        ['Speed Master', 'Professional racing bike', 1199.99, 1099.99, 2, 'Cannondale', 6, 'Carbon Fiber,22 Gears,Aero Design'],
        
        // Hybrid Bikes (category_id = 3)
        ['City Cruiser', 'Comfortable hybrid bike for city commuting', 449.99, 399.99, 3, 'Giant', 20, 'Comfort Seat,7 Gears,Basket Included'],
        ['Urban Commuter', 'Stylish hybrid bike for city living', 399.99, 349.99, 3, 'Schwinn', 18, 'Fenders,Rear Rack,LED Lights'],
        
        // Kids Bikes (category_id = 4)
        ['Kids Explorer', 'Safe and colorful bike for children', 199.99, NULL, 4, 'BMX', 25, 'Training Wheels,Safety Pads,Colorful Design'],
        ['Junior Rider', 'Perfect first bike for kids', 159.99, NULL, 4, 'Huffy', 30, 'Training Wheels,Handlebar Pads,Bright Colors'],
        
        // Electric Bikes (category_id = 5)
        ['E-Bike Pro', 'Advanced electric bike with 50km range', 1299.99, 1199.99, 5, 'Tesla', 8, 'Electric Motor,LCD Display,50km Range'],
        ['City E-Rider', 'Electric bike for urban commuting', 899.99, 799.99, 5, 'Rad Power', 12, '250W Motor,40km Range,Comfortable']
    ];
    
    $prod_stmt = $pdo->prepare("INSERT IGNORE INTO products (name, description, price, sale_price, category_id, brand, stock_quantity, features) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $product) {
        $prod_stmt->execute($product);
    }
    echo "✅ Products added!<br>";
    
    // 3. Verify Data
    echo "🔍 Verifying Data...<br>";
    $categories_count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    
    echo "✅ Total Categories: $categories_count<br>";
    echo "✅ Total Products: $products_count<br>";
    
    echo "<h3 style='color: green;'>🎉 Sample Data Added Successfully!</h3>";
    echo '<a href="products.php" class="btn btn-primary">View Products Page</a>';
    
} catch (Exception $e) {
    echo "<h3 style='color: red;'>❌ Error: " . $e->getMessage() . "</h3>";
}
?>