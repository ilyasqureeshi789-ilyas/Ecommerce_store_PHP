<?php 
// Include config
include 'config.php';
$page_title = "Home - " . SITE_NAME;
include 'header.php';

// Get featured products from database
try {
    $featured_products = $pdo->query("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'active' 
        ORDER BY p.created_at DESC 
        LIMIT 8
    ")->fetchAll();

    // Get categories from database
    $categories = $pdo->query("SELECT * FROM categories WHERE status = 'active' LIMIT 6")->fetchAll();
    
    // Get statistics
    $total_products = $pdo->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetchColumn();
    $total_categories = $pdo->query("SELECT COUNT(*) FROM categories WHERE status='active'")->fetchColumn();
    
} catch(Exception $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!-- Hero Section with Dynamic Stats -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Welcome to Ilyas Branded Cycle Store</h1>
                <p class="lead mb-4">Discover <?php echo $total_products; ?>+ premium bicycles across <?php echo $total_categories; ?> categories. Quality guaranteed with best prices in town.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn btn-light btn-lg">Shop Now</a>
                    <a href="#products" class="btn btn-outline-light btn-lg">View Products</a>
                </div>
                
                <!-- Dynamic Stats -->
                <div class="row mt-5 text-center">
                    <div class="col-4">
                        <h3 class="fw-bold"><?php echo $total_products; ?><small>+</small></h3>
                        <p class="mb-0">Products</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold"><?php echo $total_categories; ?></h3>
                        <p class="mb-0">Categories</p>
                    </div>
                    <div class="col-4">
                        <h3 class="fw-bold">100%</h3>
                        <p class="mb-0">Quality</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3" 
                     alt="Bicycle" class="img-fluid rounded" style="max-height: 400px;">
            </div>
        </div>
    </div>
</section>

<!-- Dynamic Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Shop by Category</h2>
            <p class="lead text-muted">Explore our <?php echo count($categories); ?> product categories</p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): 
                    // Count products in this category
                    $product_count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND status='active'");
                    $product_count->execute([$category['id']]);
                    $count = $product_count->fetchColumn();
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card category-card h-100 text-center border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="category-icon mb-3">
                                <i class="fas fa-bicycle fa-3x text-primary"></i>
                            </div>
                            <h5 class="card-title fw-bold"><?php echo $category['name']; ?></h5>
                            <p class="card-text text-muted"><?php echo $category['description']; ?></p>
                            <div class="mb-3">
                                <span class="badge bg-primary"><?php echo $count; ?> Products</span>
                            </div>
                            <a href="products.php?category=<?php echo $category['id']; ?>" class="btn btn-outline-primary btn-sm">Explore Category</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        No categories found in database. Please add categories.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<!-- Dynamic Featured Products with WORKING Images -->
<section id="products" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Featured Products</h2>
            <p class="lead text-muted">Discover our <?php echo count($featured_products); ?> featured bicycles</p>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $product): 
                    $discount = ($product['sale_price'] && $product['sale_price'] < $product['price']) 
                        ? round((($product['price'] - $product['sale_price']) / $product['price']) * 100) 
                        : 0;
                    
                    // FIXED: Working product images with proper dimensions
                    $product_images = [
                        1 => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=400&h=300&fit=crop&q=80', // Mountain
                        2 => 'https://images.unsplash.com/photo-1532298229144-0ec0c57515c7?w=400&h=300&fit=crop&q=80', // Road
                        3 => 'https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?w=400&h=300&fit=crop&q=80', // Hybrid
                        4 => 'https://images.unsplash.com/photo-1511994298241-608e28f14fde?w=400&h=300&fit=crop&q=80', // Kids
                        5 => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=400&h=300&fit=crop&q=80'  // Electric
                    ];
                    
                    $product_image = $product_images[$product['category_id']] ?? 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=400&h=300&fit=crop&q=80';
                ?>
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card product-card h-100 border-0 shadow-sm overflow-hidden">
                        <?php if ($discount > 0): ?>
                            <span class="badge bg-danger position-absolute top-0 end-0 m-2 px-3 py-2">
                                -<?php echo $discount; ?>% OFF
                            </span>
                        <?php endif; ?>
                        
                        <div class="product-image-container" style="height: 200px; overflow: hidden; background: #f8f9fa;">
                            <img src="<?php echo $product_image; ?>" 
                                 class="card-img-top h-100 w-100" 
                                 alt="<?php echo $product['name']; ?>"
                                 style="object-fit: cover; transition: transform 0.3s;"
                                 onerror="this.src='https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=400&h=300&fit=crop&q=80'">
                        </div>
                        
                        <div class="card-body d-flex flex-column p-4">
                            <div class="mb-2">
                                <span class="badge bg-secondary"><?php echo $product['category_name']; ?></span>
                            </div>
                            
                            <h5 class="card-title text-dark fw-bold"><?php echo $product['name']; ?></h5>
                            <p class="card-text text-muted small mb-2">
                                <i class="fas fa-tag me-1"></i><?php echo $product['brand']; ?>
                            </p>
                            
                            <div class="mb-3">
                                <?php if ($product['sale_price']): ?>
                                    <span class="h5 text-primary fw-bold">$<?php echo number_format($product['sale_price'], 2); ?></span>
                                    <span class="text-muted text-decoration-line-through ms-2 small">$<?php echo number_format($product['price'], 2); ?></span>
                                <?php else: ?>
                                    <span class="h5 text-primary fw-bold">$<?php echo number_format($product['price'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <small class="text-muted">
                                    <i class="fas fa-box me-1"></i>
                                    <?php echo $product['stock_quantity']; ?> in stock
                                </small>
                            </div>
                            
                            <?php if ($product['features']): ?>
                                <div class="mb-3">
                                    <small class="text-success">
                                        <i class="fas fa-star me-1"></i>
                                        <?php echo explode(',', $product['features'])[0]; ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                            
                            <div class="mt-auto">
                                <div class="d-grid gap-2">
                                    <a href="product-details.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                    <button class="btn btn-primary btn-sm add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                                        <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No products found in database. 
                        <a href="#" class="alert-link">Add some products</a> to see them here.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($featured_products)): ?>
        <div class="text-center mt-5">
            <a href="products.php" class="btn btn-primary btn-lg px-5">
                <i class="fas fa-bicycle me-2"></i>View All Products (<?php echo $total_products; ?>)
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>