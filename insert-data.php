<?php
// insert-data.php - Run this file once to insert all data
echo "<h3>Inserting Sample Data...</h3>";

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'ilyasbrandedcyclestore';

try {
    // Create connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Connected to database successfully!<br><br>";
    
    // 1. Insert Categories
    echo "📦 Inserting Categories...<br>";
    $categories_sql = "INSERT IGNORE INTO categories (name, description) VALUES 
        ('Mountain Bikes', 'Best bikes for mountain adventures'),
        ('Road Bikes', 'Speed bikes for road racing'),
        ('Hybrid Bikes', 'Perfect for city and light trails'),
        ('Kids Bikes', 'Bikes for children of all ages'),
        ('Electric Bikes', 'Modern e-bikes for easy commuting')";
    
    $pdo->exec($categories_sql);
    echo "✅ Categories inserted successfully!<br>";
    
    // 2. Insert Admin User
    echo "👤 Inserting Admin User...<br>";
    $users_sql = "INSERT IGNORE INTO users (name, email, password, user_type) VALUES 
        ('Admin User', 'admin@ilyascycles.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')";
    
    $pdo->exec($users_sql);
    echo "✅ Admin user inserted successfully!<br>";
    
    // 3. Insert Products
    echo "🚴 Inserting Products...<br>";
    $products_sql = "INSERT IGNORE INTO products (name, description, price, sale_price, category_id, brand, stock_quantity, features) VALUES 
        ('Mountain Pro X1', 'Professional mountain bike with full suspension', 899.99, 799.99, 1, 'Trek', 15, 'Full Suspension,21 Gears,Disc Brakes'),
        ('Road Racer 2000', 'Lightweight road bike for speed enthusiasts', 699.99, NULL, 2, 'Specialized', 10, 'Carbon Frame,18 Gears,Lightweight'),
        ('City Cruiser', 'Comfortable hybrid bike for city commuting', 449.99, 399.99, 3, 'Giant', 20, 'Comfort Seat,7 Gears,Basket Included'),
        ('Kids Explorer', 'Safe and fun bike for children', 199.99, NULL, 4, 'BMX', 25, 'Training Wheels,Safety Pads,Colorful Design'),
        ('E-Bike Pro', 'Electric bike with 50km range', 1299.99, 1199.99, 5, 'Tesla', 8, 'Electric Motor,LCD Display,50km Range')";
    
    $pdo->exec($products_sql);
    echo "✅ Products inserted successfully!<br><br>";
    
    // 4. Verify Data
    echo "🔍 Verifying Data...<br>";
    
    $categories_count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $users_count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    
    echo "✅ Categories: $categories_count<br>";
    echo "✅ Users: $users_count<br>";
    echo "✅ Products: $products_count<br><br>";
    
    echo "<h3 style='color: green;'>🎉 DATA INSERTION COMPLETED SUCCESSFULLY!</h3>";
    echo "<p><strong>🔑 Admin Login:</strong> admin@ilyascycles.com / password</p>";
    echo "<p><strong>🌐 Website:</strong> <a href='index.php'>Go to Ilyas Branded Cycle Store</a></p>";
    
} catch (PDOException $e) {
    echo "<h3 style='color: red;'>❌ Error: " . $e->getMessage() . "</h3>";
    echo "<p>Please check your database connection and try again.</p>";
}
?>