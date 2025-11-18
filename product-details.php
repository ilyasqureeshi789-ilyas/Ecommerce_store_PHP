<?php
include 'config.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('products.php');
}

$product_id = intval($_GET['id']);

// Get product details
$stmt = $pdo->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.id = ? AND p.status = 'active'
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

// Get related products
$related_products = $pdo->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE p.category_id = ? AND p.id != ? AND p.status = 'active' 
    LIMIT 4
");
$related_products->execute([$product['category_id'], $product_id]);
$related_products = $related_products->fetchAll();

$page_title = $product['name'] . " - " . SITE_NAME;
include 'header.php';

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = 'product-details.php?id=' . $product_id;
        redirect('login.php');
    }
    
    $quantity = intval($_POST['quantity']);
    $user_id = $_SESSION['user_id'];
    
    // Check if item already in cart
    $check_stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $check_stmt->execute([$user_id, $product_id]);
    $existing_item = $check_stmt->fetch();
    
    if ($existing_item) {
        // Update quantity
        $new_quantity = $existing_item['quantity'] + $quantity;
        $update_stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update_stmt->execute([$new_quantity, $existing_item['id']]);
    } else {
        // Add new item
        $insert_stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $insert_stmt->execute([$user_id, $product_id, $quantity]);
    }
    
    $success = "Product added to cart successfully!";
}
?>

<!-- Product Details -->
<section class="py-5">
    <div class="container">
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php" class="text-decoration-none">Products</a></li>
                <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_id']; ?>" class="text-decoration-none"><?php echo $product['category_name']; ?></a></li>
                <li class="breadcrumb-item active"><?php echo $product['name']; ?></li>
            </ol>
        </nav>

        <div class="row">
            <!-- Product Images -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <img src="https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=500&h=400&fit=crop&q=80" 
                             class="img-fluid rounded" 
                             alt="<?php echo $product['name']; ?>"
                             style="max-height: 400px; object-fit: cover;">
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="badge bg-secondary mb-2"><?php echo $product['category_name']; ?></span>
                        
                        <h1 class="display-5 fw-bold text-dark mb-3"><?php echo $product['name']; ?></h1>
                        
                        <div class="mb-3">
                            <span class="h4 text-primary fw-bold">
                                <?php if ($product['sale_price']): ?>
                                    PKR<?php echo number_format($product['sale_price'], 2); ?>
                                    <span class="h6 text-muted text-decoration-line-through ms-2">$<?php echo number_format($product['price'], 2); ?></span>
                                    <span class="badge bg-danger ms-2">Save PKR<?php echo number_format($product['price'] - $product['sale_price'], 2); ?></span>
                                <?php else: ?>
                                    PKR<?php echo number_format($product['price'], 2); ?>
                                <?php endif; ?>
                            </span>
                        </div>

                        <div class="mb-4">
                            <p class="text-muted lead"><?php echo $product['description']; ?></p>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold">Brand: <span class="text-primary"><?php echo $product['brand']; ?></span></h5>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold">Availability:</h5>
                            <?php if ($product['stock_quantity'] > 0): ?>
                                <span class="badge bg-success fs-6">
                                    <i class="fas fa-check me-1"></i>In Stock (<?php echo $product['stock_quantity']; ?> available)
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger fs-6">
                                    <i class="fas fa-times me-1"></i>Out of Stock
                                </span>
                            <?php endif; ?>
                        </div>

                        <?php if ($product['features']): ?>
                        <div class="mb-4">
                            <h5 class="fw-bold">Key Features:</h5>
                            <ul class="list-unstyled">
                                <?php 
                                $features = explode(',', $product['features']);
                                foreach ($features as $feature): 
                                    if (trim($feature)): 
                                ?>
                                <li class="mb-1">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <?php echo trim($feature); ?>
                                </li>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <!-- Add to Cart Form -->
                        <?php if ($product['stock_quantity'] > 0): ?>
                        <form method="POST" class="mb-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-auto">
                                    <label for="quantity" class="form-label fw-bold">Quantity:</label>
                                </div>
                                <div class="col-auto">
                                    <input type="number" name="quantity" id="quantity" 
                                           value="1" min="1" max="<?php echo $product['stock_quantity']; ?>"
                                           class="form-control" style="width: 100px;">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </form>
                        <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            This product is currently out of stock. Please check back later.
                        </div>
                        <?php endif; ?>

                        <!-- Quick Actions -->
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="products.php?category=<?php echo $product['category_id']; ?>" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Category
                            </a>
                            <a href="products.php" class="btn btn-outline-secondary">
                                <i class="fas fa-bicycle me-2"></i>View All Products
                            </a>
                            <button class="btn btn-outline-danger">
                                <i class="fas fa-heart me-2"></i>Add to Wishlist
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Related Products</h3>
                <div class="row g-4">
                    <?php foreach ($related_products as $related): 
                        $discount = ($related['sale_price'] && $related['sale_price'] < $related['price']) 
                            ? round((($related['price'] - $related['sale_price']) / $related['price']) * 100) 
                            : 0;
                    ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <?php if ($discount > 0): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">-<?php echo $discount; ?>%</span>
                            <?php endif; ?>
                            
                            <div class="card-body text-center">
                                <img src="https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=300&h=200&fit=crop&q=80" 
                                     class="img-fluid rounded mb-3" 
                                     alt="<?php echo $related['name']; ?>"
                                     style="height: 150px; object-fit: cover;">
                                
                                <h6 class="card-title"><?php echo $related['name']; ?></h6>
                                <p class="text-muted small"><?php echo $related['brand']; ?></p>
                                
                                <div class="mb-3">
                                    <?php if ($related['sale_price']): ?>
                                        <span class="h6 text-primary fw-bold">$<?php echo number_format($related['sale_price'], 2); ?></span>
                                        <span class="text-muted text-decoration-line-through small ms-2">$<?php echo number_format($related['price'], 2); ?></span>
                                    <?php else: ?>
                                        <span class="h6 text-primary fw-bold">$<?php echo number_format($related['price'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <a href="product-details.php?id=<?php echo $related['id']; ?>" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>